@extends('layouts.app')
@section('title', 'Tambah Stok Masuk')
@section('page-title', 'Tambah Stok Masuk')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <form action="{{ route('transaksi.masuk.store') }}" method="POST" class="space-y-5">
            @csrf

            <div class="grid md:grid-cols-2 gap-5">
                <div>
                    <label for="barang_id" class="block text-sm font-medium text-gray-700 mb-1">Barang</label>
                    <select id="barang_id" name="barang_id" class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('barang_id') border-red-300 @enderror" required>
                        <option value="">Pilih barang</option>
                        @foreach($barangs as $barang)
                            <option value="{{ $barang->id }}" {{ old('barang_id', request()->integer('barang_id')) == $barang->id ? 'selected' : '' }}>{{ $barang->nama_barang }} ({{ $barang->kode_barang }})</option>
                        @endforeach
                    </select>
                    @error('barang_id')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="supplier_id" class="block text-sm font-medium text-gray-700 mb-1">Supplier</label>
                    <select id="supplier_id" name="supplier_id" class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('supplier_id') border-red-300 @enderror">
                        <option value="">Tanpa supplier</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>{{ $supplier->nama_supplier }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="jumlah" class="block text-sm font-medium text-gray-700 mb-1">Jumlah</label>
                    <input id="jumlah" name="jumlah" type="number" min="1" value="{{ old('jumlah') }}" class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('jumlah') border-red-300 @enderror" required>
                    @error('jumlah')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="harga_beli_saat_itu" class="block text-sm font-medium text-gray-700 mb-1">Harga Beli Saat Ini</label>
                    <input id="harga_beli_saat_itu" name="harga_beli_saat_itu" type="number" min="0" step="0.01" value="{{ old('harga_beli_saat_itu') }}" class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('harga_beli_saat_itu') border-red-300 @enderror" required>
                    @error('harga_beli_saat_itu')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="tanggal_masuk" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Masuk</label>
                    <input id="tanggal_masuk" name="tanggal_masuk" type="date" value="{{ old('tanggal_masuk') ?? now()->format('Y-m-d') }}" class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('tanggal_masuk') border-red-300 @enderror" required>
                    @error('tanggal_masuk')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="no_bast" class="block text-sm font-medium text-gray-700 mb-1">No. BAST</label>
                    <input id="no_bast" name="no_bast" type="text" value="{{ old('no_bast') }}" class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('no_bast') border-red-300 @enderror">
                </div>

                <div>
                    <label for="sumber_dana" class="block text-sm font-medium text-gray-700 mb-1">Sumber Dana</label>
                    <input id="sumber_dana" name="sumber_dana" type="text" value="{{ old('sumber_dana') }}" class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('sumber_dana') border-red-300 @enderror">
                </div>

                <div class="md:col-span-2">
                    <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-1">Keterangan</label>
                    <textarea id="keterangan" name="keterangan" rows="4" class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('keterangan') border-red-300 @enderror">{{ old('keterangan') }}</textarea>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('transaksi.masuk.index') }}" class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-gray-800">Batal</a>
                <button type="submit" class="bg-blue-700 hover:bg-blue-800 text-white px-4 py-2.5 rounded-lg text-sm font-medium">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
