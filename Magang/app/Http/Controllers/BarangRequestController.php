<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Barang;
use App\Models\BarangRequest;
use App\Models\Division;
use App\Models\Notification as AppNotification;
use App\Models\StokKeluar;
use App\Models\StokMasuk;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BarangRequestController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        $query = BarangRequest::with('barang', 'fromDivision', 'toDivision', 'requester', 'responder')->latest();

        if (! $user->isAdminUtama()) {
            $query->where(function ($q) use ($user) {
                $q->where('from_division_id', $user->division_id)
                    ->orWhere('to_division_id', $user->division_id);
            });
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->division_id && $user->isAdminUtama()) {
            $query->where(function ($q) use ($request) {
                $q->where('from_division_id', $request->division_id)
                    ->orWhere('to_division_id', $request->division_id);
            });
        }

        $requests = $query->paginate(15)->withQueryString();
        $divisions = $user->isAdminUtama() ? Division::where('is_active', true)->get() : collect();

        return view('requests.index', compact('requests', 'divisions'));
    }

    public function create(): View
    {
        $user = Auth::user();

        if ($user->isAdminUtama() || ! $user->hasPermission('request.create')) {
            abort(403);
        }

        $targetDivisions = Division::where('is_active', true)
            ->where('id', '!=', $user->division_id)
            ->get();

        return view('requests.create', compact('targetDivisions'));
    }

    public function getBarangByDivision(Request $request): JsonResponse
    {
        $user = Auth::user();

        if ($user->isAdminUtama() || ! $user->hasPermission('request.create')) {
            abort(403);
        }

        $validated = $request->validate([
            'division_id' => [
                'required',
                'integer',
                Rule::exists('divisions', 'id')->where('is_active', true),
            ],
        ]);
        $targetDivisionId = (int) $validated['division_id'];

        if ($targetDivisionId === (int) $user->division_id) {
            abort(403, 'Pilih divisi tujuan yang berbeda dari divisi Anda.');
        }

        $barangs = Barang::where('division_id', $targetDivisionId)
            ->where('stok_akhir', '>', 0)
            ->select('id', 'nama_barang', 'kode_barang', 'stok_akhir')
            ->orderBy('nama_barang')
            ->get();

        return response()->json($barangs);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if ($user->isAdminUtama() || ! $user->hasPermission('request.create')) {
            abort(403);
        }

        $request->validate([
            'to_division_id' => [
                'required',
                'integer',
                Rule::exists('divisions', 'id')->where('is_active', true),
                Rule::notIn([(int) ($user->division_id ?? 0)]),
            ],
            'barang_id' => 'required|exists:barangs,id',
            'quantity' => 'required|integer|min:1',
            'reason' => 'required|string|max:1000',
        ]);

        $targetBarang = Barang::findOrFail($request->barang_id);

        if ((int) $targetBarang->division_id !== (int) $request->to_division_id) {
            return back()->withErrors(['barang_id' => 'Barang tidak berada di divisi tujuan yang dipilih.']);
        }

        if ($targetBarang->stok_akhir < $request->quantity) {
            return back()->withErrors(['quantity' => "Stok divisi tujuan tidak cukup. Tersedia: {$targetBarang->stok_akhir}"]);
        }

        $reqNumber = 'REQ-'.now()->format('Ymd').'-'.strtoupper(substr(uniqid(), -5));
        $toDivision = Division::find($request->to_division_id);

        $barangRequest = BarangRequest::create([
            'request_number' => $reqNumber,
            'from_division_id' => $user->division_id,
            'to_division_id' => $request->to_division_id,
            'from_division_name' => $user->division?->name,
            'to_division_name' => $toDivision?->name,
            'barang_id' => $request->barang_id,
            'quantity' => $request->quantity,
            'reason' => $request->reason,
            'status' => 'Menunggu',
            'requester_id' => $user->id,
        ]);

        AppNotification::send(null, $request->to_division_id, 'Permintaan Barang Masuk', "{$user->name} dari Divisi {$user->division?->name} meminta barang \"{$targetBarang->nama_barang}\" (qty: {$request->quantity}).", route('requests.index'));

        ActivityLog::record(
            'request_created',
            "Permintaan barang \"{$targetBarang->nama_barang}\" (qty: {$request->quantity}) ke Divisi {$toDivision?->name} oleh {$user->name}",
            null,
            $barangRequest->toArray(),
        );

        return redirect()->route('requests.index')
            ->with('success', 'Permintaan barang berhasil diajukan.');
    }

    public function show(BarangRequest $barangRequest): View
    {
        $user = Auth::user();
        $this->authorizeView($user, $barangRequest);

        $barangRequest->load('barang', 'fromDivision', 'toDivision', 'requester', 'responder');

        return view('requests.show', compact('barangRequest'));
    }

    public function approve(BarangRequest $barangRequest): RedirectResponse
    {
        $user = Auth::user();

        if ($user->isAdminUtama()) {
            abort(403, 'Admin utama tidak dapat menyetujui permintaan barang.');
        }

        $this->authorizeProcess($user, $barangRequest);

        $result = DB::transaction(function () use ($barangRequest, $user) {
            $lockedRequest = BarangRequest::query()->lockForUpdate()->findOrFail($barangRequest->id);
            if ($lockedRequest->status !== 'Menunggu') {
                return 'already_processed';
            }

            $barang = Barang::query()->lockForUpdate()->findOrFail($lockedRequest->barang_id);
            if ($barang->stok_akhir < $lockedRequest->quantity) {
                return 'insufficient_stock';
            }

            $oldStock = $barang->stok_akhir;
            $barang->decrement('stok_akhir', $lockedRequest->quantity);
            StokKeluar::create([
                'barang_id' => $barang->id,
                'jumlah' => $lockedRequest->quantity,
                'alasan_keluar' => 'lainnya',
                'tanggal_keluar' => now()->toDateString(),
                'petugas_id' => $user->id,
                'keterangan' => "Pengeluaran untuk permintaan #{$lockedRequest->request_number} ke Divisi {$lockedRequest->from_division_name}.",
            ]);

            $lockedRequest->update([
                'status' => 'Disetujui',
                'responder_id' => $user->id,
                'responded_at' => now(),
            ]);

            AppNotification::send($lockedRequest->requester_id, null, 'Permintaan Barang Disetujui', "Permintaan #{$lockedRequest->request_number} untuk barang \"{$barang->nama_barang}\" telah disetujui. Barang menunggu konfirmasi penerimaan.", route('requests.show', $lockedRequest));

            ActivityLog::record(
                'request_approved',
                "Permintaan #{$lockedRequest->request_number} disetujui; {$lockedRequest->quantity} unit \"{$barang->nama_barang}\" keluar dari Divisi {$lockedRequest->to_division_name} dan menunggu diterima Divisi {$lockedRequest->from_division_name}.",
                ['stok_akhir' => $oldStock, 'status' => 'Menunggu'],
                ['stok_akhir' => $barang->fresh()->stok_akhir, 'status' => 'Disetujui'],
                $user,
            );
        });

        if ($result === 'already_processed') {
            return back()->with('error', 'Permintaan ini sudah diproses sebelumnya.');
        }
        if ($result === 'insufficient_stock') {
            return back()->with('error', 'Stok tidak cukup lagi untuk memenuhi permintaan.');
        }

        return redirect()->route('requests.show', $barangRequest)->with('success', 'Permintaan berhasil disetujui.');
    }

    public function receive(BarangRequest $barangRequest): RedirectResponse
    {
        $user = Auth::user();
        $this->authorizeReceive($user, $barangRequest);

        $received = DB::transaction(function () use ($barangRequest, $user) {
            $lockedRequest = BarangRequest::query()->lockForUpdate()->findOrFail($barangRequest->id);
            if ($lockedRequest->status !== 'Disetujui' || $lockedRequest->received_at !== null) {
                return false;
            }

            $sourceBarang = Barang::findOrFail($lockedRequest->barang_id);
            $targetBarang = Barang::query()
                ->where('division_id', $lockedRequest->from_division_id)
                ->where('kode_barang', $sourceBarang->kode_barang)
                ->lockForUpdate()
                ->first();

            if ($targetBarang) {
                $targetBarang->increment('stok_akhir', $lockedRequest->quantity);
            } else {
                $targetBarang = Barang::create([
                    'kode_barang' => $sourceBarang->kode_barang,
                    'nama_barang' => $sourceBarang->nama_barang,
                    'kategori_id' => $sourceBarang->kategori_id,
                    'satuan_id' => $sourceBarang->satuan_id,
                    'merek' => $sourceBarang->merek,
                    'harga_beli' => $sourceBarang->harga_beli,
                    'stok_minimum' => $sourceBarang->stok_minimum,
                    'stok_akhir' => $lockedRequest->quantity,
                    'kondisi' => $sourceBarang->kondisi,
                    'status' => $sourceBarang->status,
                    'lokasi_gudang_id' => $sourceBarang->lokasi_gudang_id,
                    'deskripsi' => $sourceBarang->deskripsi,
                    'division_id' => $lockedRequest->from_division_id,
                ]);
            }

            StokMasuk::create([
                'barang_id' => $targetBarang->id,
                'jumlah' => $lockedRequest->quantity,
                'tanggal_masuk' => now()->toDateString(),
                'user_id' => $user->id,
                'keterangan' => "Penerimaan permintaan {$lockedRequest->request_number} dari Divisi {$lockedRequest->to_division_name}.",
            ]);

            $lockedRequest->update([
                'status' => 'Selesai',
                'target_barang_id' => $targetBarang->id,
                'received_at' => now(),
            ]);

            AppNotification::send(null, $lockedRequest->to_division_id, 'Barang Telah Diterima', "Permintaan #{$lockedRequest->request_number} telah diterima oleh Divisi {$lockedRequest->from_division_name}.", route('requests.show', $lockedRequest));

            ActivityLog::record(
                'request_received',
                "Permintaan #{$lockedRequest->request_number} diterima oleh Divisi {$lockedRequest->from_division_name} dari Divisi {$lockedRequest->to_division_name}.",
                ['stok_akhir' => $targetBarang->stok_akhir - $lockedRequest->quantity, 'status' => 'Disetujui'],
                ['stok_akhir' => $targetBarang->fresh()->stok_akhir, 'status' => 'Selesai'],
                $user,
            );

            return true;
        });

        if (! $received) {
            return back()->with('error', 'Barang hanya dapat diterima setelah permintaan disetujui dan belum pernah diterima.');
        }

        return redirect()->route('requests.show', $barangRequest)->with('success', 'Penerimaan barang berhasil dicatat sebagai stok masuk.');
    }

    public function reject(Request $request, BarangRequest $barangRequest): RedirectResponse
    {
        $user = Auth::user();
        $this->authorizeProcess($user, $barangRequest);

        if ($barangRequest->status !== 'Menunggu') {
            return back()->with('error', 'Permintaan ini sudah diproses sebelumnya.');
        }

        $request->validate([
            'rejection_reason' => 'nullable|string|max:1000',
        ]);

        $barangRequest->update([
            'status' => 'Ditolak',
            'responder_id' => $user->id,
            'responded_at' => now(),
            'rejection_reason' => $request->rejection_reason,
        ]);

        AppNotification::send($barangRequest->requester_id, null, 'Permintaan Barang Ditolak', "Permintaan #{$barangRequest->request_number} untuk \"{$barangRequest->barang?->nama_barang}\" ditolak. Alasan: ".($request->rejection_reason ?? '-'), route('requests.show', $barangRequest));

        ActivityLog::record('request_rejected', "Permintaan #{$barangRequest->request_number} ditolak. Alasan: ".($request->rejection_reason ?? '-'));

        return redirect()->route('requests.show', $barangRequest)->with('success', 'Permintaan berhasil ditolak.');
    }

    public function cancel(BarangRequest $barangRequest): RedirectResponse
    {
        $user = Auth::user();

        if ($user->isAdminUtama() || $barangRequest->requester_id !== $user->id) {
            abort(403);
        }

        if ($barangRequest->status !== 'Menunggu') {
            return back()->with('error', 'Hanya permintaan berstatus Menunggu yang dapat dibatalkan.');
        }

        $barangRequest->update(['status' => 'Dibatalkan']);
        ActivityLog::record('request_cancelled', "Permintaan #{$barangRequest->request_number} dibatalkan");

        return back()->with('success', 'Permintaan berhasil dibatalkan.');
    }

    private function authorizeView(User $user, BarangRequest $req): void
    {
        if ($user->isAdminUtama()) {
            return;
        }

        if ((int) $req->from_division_id !== (int) $user->division_id && (int) $req->to_division_id !== (int) $user->division_id) {
            abort(403);
        }
    }

    private function authorizeProcess(User $user, BarangRequest $req): void
    {
        if (! $user->hasPermission('request.approve')) {
            abort(403);
        }

        if (! $user->isAdminUtama() && (int) $req->to_division_id !== (int) $user->division_id) {
            abort(403, 'Anda hanya dapat memproses permintaan yang ditujukan ke divisi Anda.');
        }
    }

    private function authorizeReceive(User $user, BarangRequest $req): void
    {
        if ($user->isAdminUtama()) {
            return;
        }

        if ((int) $req->from_division_id !== (int) $user->division_id
            || ($req->requester_id !== $user->id && ! $user->hasPermission('request.create'))) {
            abort(403, 'Barang hanya dapat diterima oleh pemohon atau pengguna yang berwenang di divisi pemohon.');
        }
    }
}
