<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Satuan;
use Illuminate\Http\Request;

class SatuanController extends Controller
{
    public function index()
    {
        $satuans = Satuan::withCount('barangs')->latest()->paginate(10);

        return view('master.satuan.index', compact('satuans'));
    }

    public function create()
    {
        return view('master.satuan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_satuan' => 'required|string|max:100|unique:satuans,nama_satuan',
        ]);

        Satuan::create($request->only('nama_satuan'));

        return redirect()->route('master.satuan.index')
            ->with('success', 'Satuan berhasil ditambahkan.');
    }

    public function show(Satuan $satuan)
    {
        $satuan->loadCount('barangs')->load('barangs.kategori');

        return view('master.satuan.show', compact('satuan'));
    }

    public function edit(Satuan $satuan)
    {
        return view('master.satuan.edit', compact('satuan'));
    }

    public function update(Request $request, Satuan $satuan)
    {
        $request->validate([
            'nama_satuan' => 'required|string|max:100|unique:satuans,nama_satuan,'.$satuan->id,
        ]);

        $satuan->update($request->only('nama_satuan'));

        return redirect()->route('master.satuan.index')
            ->with('success', 'Satuan berhasil diperbarui.');
    }

    public function destroy(Satuan $satuan)
    {
        if ($satuan->barangs()->count() > 0) {
            return redirect()->route('master.satuan.index')
                ->with('error', 'Satuan tidak bisa dihapus karena masih digunakan oleh data barang.');
        }

        $satuan->delete();

        return redirect()->route('master.satuan.index')
            ->with('success', 'Satuan berhasil dihapus.');
    }
}
