<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\LokasiGudang;
use Illuminate\Http\Request;

class LokasiGudangController extends Controller
{
    public function index()
    {
        $lokasis = LokasiGudang::withCount('barangs')->latest()->paginate(10);

        return view('master.lokasi.index', compact('lokasis'));
    }

    public function create()
    {
        return view('master.lokasi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_gudang' => 'required|string|max:255',
            'nama_rak' => 'nullable|string|max:100',
            'keterangan' => 'nullable|string',
        ]);

        LokasiGudang::create($request->only('nama_gudang', 'nama_rak', 'keterangan'));

        return redirect()->route('master.lokasi.index')
            ->with('success', 'Lokasi gudang berhasil ditambahkan.');
    }

    public function show(LokasiGudang $lokasi)
    {
        $lokasi->loadCount('barangs')->load('barangs.kategori');

        return view('master.lokasi.show', compact('lokasi'));
    }

    public function edit(LokasiGudang $lokasi)
    {
        return view('master.lokasi.edit', compact('lokasi'));
    }

    public function update(Request $request, LokasiGudang $lokasi)
    {
        $request->validate([
            'nama_gudang' => 'required|string|max:255',
            'nama_rak' => 'nullable|string|max:100',
            'keterangan' => 'nullable|string',
        ]);

        $lokasi->update($request->only('nama_gudang', 'nama_rak', 'keterangan'));

        return redirect()->route('master.lokasi.index')
            ->with('success', 'Lokasi gudang berhasil diperbarui.');
    }

    public function destroy(LokasiGudang $lokasi)
    {
        if ($lokasi->barangs()->count() > 0) {
            return redirect()->route('master.lokasi.index')
                ->with('error', 'Lokasi tidak bisa dihapus karena masih memiliki barang.');
        }

        $lokasi->delete();

        return redirect()->route('master.lokasi.index')
            ->with('success', 'Lokasi gudang berhasil dihapus.');
    }
}
