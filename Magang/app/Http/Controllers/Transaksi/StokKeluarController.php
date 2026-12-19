<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Barang;
use App\Models\Division;
use App\Models\StokKeluar;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StokKeluarController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = StokKeluar::with('barang.division', 'petugas');

        if (! $user->isAdminUtama()) {
            $query->whereHas('barang', fn ($q) => $q->where('division_id', $user->division_id));
        } elseif ($request->filled('division_id')) {
            $query->whereHas('barang', fn ($q) => $q->where('division_id', $request->division_id));
        }

        if ($request->search) {
            $query->whereHas('barang', function ($q) use ($request) {
                $q->where('nama_barang', 'like', '%'.$request->search.'%')
                    ->orWhere('kode_barang', 'like', '%'.$request->search.'%');
            });
        }

        if ($request->tanggal_dari) {
            $query->where('tanggal_keluar', '>=', $request->tanggal_dari);
        }

        if ($request->tanggal_sampai) {
            $query->where('tanggal_keluar', '<=', $request->tanggal_sampai);
        }

        $stokKeluars = $query->latest()->paginate(15)->withQueryString();
        $divisions = $user->isAdminUtama() ? Division::where('is_active', true)->get() : collect();

        return view('transaksi.keluar.index', compact('stokKeluars', 'divisions'));
    }

    public function create()
    {
        $user = Auth::user();

        $barangQuery = Barang::where('stok_akhir', '>', 0)->orderBy('nama_barang');
        $petugasQuery = User::whereIn('role', ['admin', 'petugas_gudang', 'pengelola']);

        if (! $user->isAdminUtama()) {
            $barangQuery->where('division_id', $user->division_id);
            $petugasQuery->where('division_id', $user->division_id);
        }

        $barangs = $barangQuery->get();
        $petugas = $petugasQuery->get();

        return view('transaksi.keluar.create', compact('barangs', 'petugas'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $rules = [
            'barang_id' => 'required|exists:barangs,id',
            'jumlah' => 'required|integer|min:1',
            'alasan_keluar' => 'required|in:rusak,expired,dipasang,lainnya',
            'lokasi_pemasangan' => 'nullable|string|max:255',
            'tanggal_keluar' => 'required|date',
            'keterangan' => 'nullable|string',
        ];

        if ($user->isAdminUtama()) {
            $rules['petugas_id'] = 'required|exists:users,id';
        }

        $validated = $request->validate($rules);
        $validated['petugas_id'] = $user->isAdminUtama()
            ? $request->integer('petugas_id')
            : $user->id;

        $barang = Barang::findOrFail($request->barang_id);

        if (! $user->isAdminUtama() && (int) $barang->division_id !== (int) $user->division_id) {
            abort(403, 'Anda tidak memiliki hak untuk mengeluarkan stok barang divisi lain.');
        }

        // Validasi stok tidak melebihi tersedia
        if ($request->jumlah > $barang->stok_akhir) {
            return redirect()->back()->withInput()->withErrors([
                'jumlah' => 'Jumlah keluar ('.$request->jumlah.') melebihi stok tersedia ('.$barang->stok_akhir.' unit).',
            ]);
        }

        $oldStok = $barang->stok_akhir;
        StokKeluar::create($validated);

        // Update stok_akhir barang
        $barang->decrement('stok_akhir', $request->jumlah);

        // Update status jika stok habis
        if ($barang->fresh()->stok_akhir == 0 && $request->alasan_keluar === 'dipasang') {
            $barang->update(['status' => 'Terpasang']);
        }

        ActivityLog::record(
            'stok_keluar',
            "Pengeluaran stok {$request->jumlah} unit untuk barang \"{$barang->nama_barang}\" (Alasan: {$request->alasan_keluar})",
            ['stok_akhir' => $oldStok],
            ['stok_akhir' => $barang->fresh()->stok_akhir]
        );

        return redirect()->route('transaksi.keluar.index')
            ->with('success', 'Stok keluar berhasil dicatat. Stok '.$barang->nama_barang.' berkurang '.$request->jumlah.' unit.');
    }

    public function show(StokKeluar $keluar)
    {
        $user = Auth::user();
        $keluar->load('barang.division', 'petugas');

        if (! $user->isAdminUtama() && (int) $keluar->barang?->division_id !== (int) $user->division_id) {
            abort(403);
        }

        return view('transaksi.keluar.show', compact('keluar'));
    }

    public function destroy(StokKeluar $keluar)
    {
        $user = Auth::user();

        if (! $user->isAdminUtama() && (int) $keluar->barang?->division_id !== (int) $user->division_id) {
            abort(403);
        }

        $barang = $keluar->barang;
        $oldStok = $barang->stok_akhir;

        // Kembalikan stok
        $barang->increment('stok_akhir', $keluar->jumlah);
        $keluar->delete();

        ActivityLog::record(
            'stok_keluar_deleted',
            "Pembatalan pengeluaran stok {$keluar->jumlah} unit untuk barang \"{$barang->nama_barang}\"",
            ['stok_akhir' => $oldStok],
            ['stok_akhir' => $barang->fresh()->stok_akhir]
        );

        return redirect()->route('transaksi.keluar.index')
            ->with('success', 'Data stok keluar berhasil dihapus dan stok telah dikembalikan.');
    }
}
