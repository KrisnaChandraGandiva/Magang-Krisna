<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::latest()->paginate(10);

        return view('master.supplier.index', compact('suppliers'));
    }

    public function create()
    {
        return view('master.supplier.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_supplier' => 'required|string|max:255|unique:suppliers,nama_supplier',
            'alamat' => 'nullable|string',
            'kontak' => 'nullable|string|max:50',
        ]);

        Supplier::create($request->only('nama_supplier', 'alamat', 'kontak'));

        return redirect()->route('master.supplier.index')
            ->with('success', 'Supplier berhasil ditambahkan.');
    }

    public function show(Supplier $supplier)
    {
        $supplier->load('stokMasuks.barang');

        return view('master.supplier.show', compact('supplier'));
    }

    public function edit(Supplier $supplier)
    {
        return view('master.supplier.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $request->validate([
            'nama_supplier' => 'required|string|max:255|unique:suppliers,nama_supplier,'.$supplier->id,
            'alamat' => 'nullable|string',
            'kontak' => 'nullable|string|max:50',
        ]);

        $supplier->update($request->only('nama_supplier', 'alamat', 'kontak'));

        return redirect()->route('master.supplier.index')
            ->with('success', 'Supplier berhasil diperbarui.');
    }

    public function destroy(Supplier $supplier)
    {
        $supplier->delete();

        return redirect()->route('master.supplier.index')
            ->with('success', 'Supplier berhasil dihapus.');
    }
}
