<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Barang;
use App\Models\BarangTransfer;
use App\Models\Division;
use App\Models\StokKeluar;
use App\Models\StokMasuk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BarangTransferController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        $query = BarangTransfer::with('barang', 'fromDivision', 'toDivision', 'user')->latest();

        if (! $user->isAdminUtama()) {
            $query->where(function ($q) use ($user) {
                $q->where('from_division_id', $user->division_id)
                    ->orWhere('to_division_id', $user->division_id);
            });
        }

        if ($request->division_id && $user->isAdminUtama()) {
            $query->where(function ($q) use ($request) {
                $q->where('from_division_id', $request->division_id)
                    ->orWhere('to_division_id', $request->division_id);
            });
        }

        $transfers = $query->paginate(15)->withQueryString();
        $divisions = $user->isAdminUtama() ? Division::where('is_active', true)->get() : collect();

        return view('transfers.index', compact('transfers', 'divisions'));
    }

    public function create(): View
    {
        $user = Auth::user();

        if (! $user->isAdminUtama()) {
            abort(403, 'Hanya Admin Utama yang dapat memindahkan barang antar divisi.');
        }

        $divisions = Division::where('is_active', true)->get();
        $barangs = Barang::with('division')->get();

        return view('transfers.create', compact('divisions', 'barangs'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if (! $user->isAdminUtama()) {
            abort(403);
        }

        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'from_division_id' => 'required|exists:divisions,id',
            'to_division_id' => 'required|exists:divisions,id|different:from_division_id',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:500',
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        if ((int) $barang->division_id !== (int) $request->from_division_id) {
            return back()->withErrors(['barang_id' => 'Barang ini tidak berada di divisi asal yang dipilih.']);
        }

        if ($barang->stok_akhir < $request->quantity) {
            return back()->withErrors(['quantity' => "Stok tidak cukup. Stok saat ini: {$barang->stok_akhir}"]);
        }

        DB::transaction(function () use ($request, $barang, $user) {
            $oldDivisionId = $barang->division_id;
            $oldStok = $barang->stok_akhir;
            $fromDivision = Division::findOrFail($request->from_division_id);
            $toDivision = Division::findOrFail($request->to_division_id);

            $barang->decrement('stok_akhir', $request->quantity);

            // Find or create item in target division
            $destBarang = Barang::where('division_id', $request->to_division_id)
                ->where('kode_barang', $barang->kode_barang)
                ->first();

            if ($destBarang) {
                $destBarang->increment('stok_akhir', $request->quantity);
            } else {
                $destBarang = Barang::create([
                    'kode_barang' => $barang->kode_barang,
                    'nama_barang' => $barang->nama_barang,
                    'kategori_id' => $barang->kategori_id,
                    'satuan_id' => $barang->satuan_id,
                    'merek' => $barang->merek,
                    'harga_beli' => $barang->harga_beli,
                    'stok_minimum' => $barang->stok_minimum,
                    'stok_akhir' => $request->quantity,
                    'kondisi' => $barang->kondisi,
                    'status' => $barang->status,
                    'lokasi_gudang_id' => $barang->lokasi_gudang_id,
                    'deskripsi' => $barang->deskripsi,
                    'division_id' => $request->to_division_id,
                ]);
            }

            $transfer = BarangTransfer::create([
                'barang_id' => $barang->id,
                'from_division_id' => $request->from_division_id,
                'to_division_id' => $request->to_division_id,
                'from_division_name' => $fromDivision->name,
                'to_division_name' => $toDivision->name,
                'quantity' => $request->quantity,
                'user_id' => $user->id,
                'notes' => $request->notes,
            ]);

            $transferDescription = "Transfer antar divisi #{$transfer->id}: {$barang->nama_barang} dari Divisi {$fromDivision->name} ke Divisi {$toDivision->name}.";

            StokKeluar::create([
                'barang_id' => $barang->id,
                'jumlah' => $request->quantity,
                'alasan_keluar' => 'lainnya',
                'tanggal_keluar' => now()->toDateString(),
                'petugas_id' => $user->id,
                'keterangan' => $transferDescription,
            ]);

            StokMasuk::create([
                'barang_id' => $destBarang->id,
                'jumlah' => $request->quantity,
                'tanggal_masuk' => now()->toDateString(),
                'user_id' => $user->id,
                'keterangan' => $transferDescription,
            ]);

            ActivityLog::record(
                'barang_transferred',
                "Barang \"{$barang->nama_barang}\" (qty: {$request->quantity}) dipindah dari Divisi {$fromDivision->name} ke Divisi {$toDivision->name}",
                ['stok_akhir' => $oldStok, 'division_id' => $oldDivisionId, 'division_name' => $fromDivision->name],
                ['stok_akhir' => $barang->fresh()->stok_akhir, 'division_id' => $request->to_division_id, 'division_name' => $toDivision->name],
            );
        });

        return redirect()->route('transfers.index')
            ->with('success', 'Barang berhasil dipindah antar divisi.');
    }
}
