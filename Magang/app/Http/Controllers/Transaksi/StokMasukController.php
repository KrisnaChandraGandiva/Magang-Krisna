<?php

namespace App\Http\Controllers\Transaksi;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Barang;
use App\Models\Division;
use App\Models\StokMasuk;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StokMasukController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = StokMasuk::with('barang.division', 'supplier', 'user');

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
            $query->where('tanggal_masuk', '>=', $request->tanggal_dari);
        }

        if ($request->tanggal_sampai) {
            $query->where('tanggal_masuk', '<=', $request->tanggal_sampai);
        }

        $stokMasuks = $query->latest()->paginate(15)->withQueryString();
        $divisions = $user->isAdminUtama() ? Division::where('is_active', true)->get() : collect();

        return view('transaksi.masuk.index', compact('stokMasuks', 'divisions'));
    }

    public function create()
    {
        $user = Auth::user();
        $barangQuery = Barang::orderBy('nama_barang');

        if (! $user->isAdminUtama()) {
            $barangQuery->where('division_id', $user->division_id);
        }

        $barangs = $barangQuery->get();
        $suppliers = Supplier::orderBy('nama_supplier')->get();

        return view('transaksi.masuk.create', compact('barangs', 'suppliers'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'barang_id' => 'required|exists:barangs,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'jumlah' => 'required|integer|min:1',
            'harga_beli_saat_itu' => 'required|numeric|min:0',
            'no_bast' => 'nullable|string|max:100',
            'sumber_dana' => 'nullable|string|max:100',
            'tanggal_masuk' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        if (! $user->isAdminUtama() && (int) $barang->division_id !== (int) $user->division_id) {
            abort(403, 'Anda tidak memiliki hak untuk menambah stok barang divisi lain.');
        }

        $data = $request->all();
        $data['user_id'] = $user->id;

        $oldStok = $barang->stok_akhir;
        $transaksi = StokMasuk::create($data);

        // Update stok_akhir barang
        $barang->increment('stok_akhir', $request->jumlah);

        ActivityLog::record(
            'stok_masuk',
            "Pencatatan stok masuk {$request->jumlah} unit untuk barang \"{$barang->nama_barang}\"",
            ['stok_akhir' => $oldStok],
            ['stok_akhir' => $barang->fresh()->stok_akhir]
        );

        return redirect()->route('transaksi.masuk.index')
            ->with('success', 'Stok masuk berhasil dicatat. Stok '.$barang->nama_barang.' bertambah '.$request->jumlah.' unit.');
    }

    public function show(StokMasuk $masuk)
    {
        $user = Auth::user();
        $masuk->load('barang.division', 'supplier', 'user');

        if (! $user->isAdminUtama() && (int) $masuk->barang?->division_id !== (int) $user->division_id) {
            abort(403);
        }

        return view('transaksi.masuk.show', compact('masuk'));
    }

    public function destroy(StokMasuk $masuk)
    {
        $user = Auth::user();

        if (! $user->isAdminUtama() && (int) $masuk->barang?->division_id !== (int) $user->division_id) {
            abort(403);
        }

        $barang = $masuk->barang;
        $oldStok = $barang->stok_akhir;

        // Kembalikan stok
        $barang->decrement('stok_akhir', $masuk->jumlah);
        $masuk->delete();

        ActivityLog::record(
            'stok_masuk_deleted',
            "Pembatalan stok masuk {$masuk->jumlah} unit untuk barang \"{$barang->nama_barang}\"",
            ['stok_akhir' => $oldStok],
            ['stok_akhir' => $barang->fresh()->stok_akhir]
        );

        return redirect()->route('transaksi.masuk.index')
            ->with('success', 'Data stok masuk berhasil dihapus dan stok telah dikembalikan.');
    }
}
