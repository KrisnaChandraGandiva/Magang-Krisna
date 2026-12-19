<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\KategoriBarang;
use Illuminate\Http\Request;

class KategoriBarangController extends Controller
{
    public function index()
    {
        $kategoris = KategoriBarang::withCount('barangs')->latest()->paginate(10);

        return view('master.kategori.index', compact('kategoris'));
    }

    public function create()
    {
        return view('master.kategori.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategori_barangs,nama_kategori',
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique' => 'Nama kategori sudah ada.',
        ]);

        KategoriBarang::create($request->only('nama_kategori'));

        return redirect()->route('master.kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function show(KategoriBarang $kategori)
    {
        $kategori->loadCount('barangs')->load('barangs');

        return view('master.kategori.show', compact('kategori'));
    }

    public function edit(KategoriBarang $kategori)
    {
        return view('master.kategori.edit', compact('kategori'));
    }

    public function update(Request $request, KategoriBarang $kategori)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategori_barangs,nama_kategori,'.$kategori->id,
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique' => 'Nama kategori sudah ada.',
        ]);

        $kategori->update($request->only('nama_kategori'));

        return redirect()->route('master.kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(KategoriBarang $kategori)
    {
        if ($kategori->barangs()->count() > 0) {
            return redirect()->route('master.kategori.index')
                ->with('error', 'Kategori tidak bisa dihapus karena masih memiliki data barang.');
        }

        $kategori->delete();

        return redirect()->route('master.kategori.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
