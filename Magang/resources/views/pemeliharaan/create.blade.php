@extends('layouts.app')
@section('title', 'Tambah Pemeliharaan')
@section('page-title', 'Tambah Pemeliharaan')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <form action="{{ route('pemeliharaan.store') }}" method="POST" class="space-y-5"
            x-data="{ itemSource: @js(old('item_source', 'existing')) }">
            @csrf

            <div class="grid md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <p class="block text-sm font-medium text-gray-700 mb-2">Sumber Barang</p>
                    <div class="flex flex-wrap gap-4">
                        <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                            <input type="radio" name="item_source" value="existing" x-model="itemSource">
                            Barang yang sudah terdaftar
                        </label>
                        <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                            <input type="radio" name="item_source" value="external" x-model="itemSource">
                            Barang dari luar / belum terdaftar
                        </label>
                    </div>
                    @error('item_source')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2" x-show="itemSource === 'existing'">
                    <label for="barang_id" class="block text-sm font-medium text-gray-700 mb-1">Barang</label>
                    <select id="barang_id" name="barang_id" :required="itemSource === 'existing'"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('barang_id') border-red-300 @enderror">
                        <option value="">Pilih barang</option>
                        @foreach($barangs as $barang)
                            <option value="{{ $barang->id }}" {{ old('barang_id', $selectedBarang?->id) == $barang->id ? 'selected' : '' }}>
                                {{ $barang->nama_barang }} ({{ $barang->kode_barang }}) - Stok {{ $barang->stok_akhir }}
                            </option>
                        @endforeach
                    </select>
                    <p class="mt-1 text-xs text-amber-700">Saat disimpan, jumlah barang otomatis dicatat sebagai Stok Keluar karena rusak. Jika barang sudah terpasang atau tidak ada dalam stok gudang, pilih sumber barang dari luar.</p>
                    @error('barang_id')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2 grid md:grid-cols-2 gap-5" x-show="itemSource === 'external'" x-cloak>
                    <div class="md:col-span-2">
                        <label for="nama_barang" class="block text-sm font-medium text-gray-700 mb-1">Nama Barang dari Luar</label>
                        <input id="nama_barang" name="nama_barang" type="text" value="{{ old('nama_barang') }}"
                            :required="itemSource === 'external'"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nama_barang') border-red-300 @enderror"
                            placeholder="Contoh: Lampu Merah Simpang A">
                        @error('nama_barang')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    @if(auth()->user()->isAdminUtama())
                    <div>
                        <label for="division_id" class="block text-sm font-medium text-gray-700 mb-1">Divisi Pemilik</label>
                        <select id="division_id" name="division_id" :required="itemSource === 'external'"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('division_id') border-red-300 @enderror">
                            <option value="">Pilih divisi</option>
                            @foreach($divisions as $division)
                                <option value="{{ $division->id }}" {{ old('division_id') == $division->id ? 'selected' : '' }}>{{ $division->name }}</option>
                            @endforeach
                        </select>
                        @error('division_id')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    @endif

                    <div>
                        <label for="kategori_id" class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                        <select id="kategori_id" name="kategori_id" :required="itemSource === 'external'"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('kategori_id') border-red-300 @enderror">
                            <option value="">Pilih kategori</option>
                            @foreach($kategoris as $kategori)
                                <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>{{ $kategori->nama_kategori }}</option>
                            @endforeach
                        </select>
                        @error('kategori_id')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="satuan_id" class="block text-sm font-medium text-gray-700 mb-1">Satuan</label>
                        <select id="satuan_id" name="satuan_id" :required="itemSource === 'external'"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('satuan_id') border-red-300 @enderror">
                            <option value="">Pilih satuan</option>
                            @foreach($satuans as $satuan)
                                <option value="{{ $satuan->id }}" {{ old('satuan_id') == $satuan->id ? 'selected' : '' }}>{{ $satuan->nama_satuan }}</option>
                            @endforeach
                        </select>
                        @error('satuan_id')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <p class="md:col-span-2 text-xs text-blue-700">Barang akan dibuat di data master dengan stok 0. Stok baru bertambah setelah tombol “Sudah Diperbaiki” ditekan.</p>
                </div>

                <div>
                    <label for="jumlah" class="block text-sm font-medium text-gray-700 mb-1">Jumlah Diperbaiki</label>
                    <input id="jumlah" name="jumlah" type="number" min="1" value="{{ old('jumlah', 1) }}"
                        class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('jumlah') border-red-300 @enderror" required>
                    @error('jumlah')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="tanggal" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Masuk Pemeliharaan</label>
                    <input id="tanggal" name="tanggal" type="date" value="{{ old('tanggal') ?? now()->format('Y-m-d') }}" class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('tanggal') border-red-300 @enderror" required>
                    @error('tanggal')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="biaya" class="block text-sm font-medium text-gray-700 mb-1">Biaya</label>
                    <input id="biaya" name="biaya" type="number" min="0" step="0.01" value="{{ old('biaya', 0) }}" class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('biaya') border-red-300 @enderror" required>
                    @error('biaya')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="petugas_id" class="block text-sm font-medium text-gray-700 mb-1">Petugas</label>
                    <select id="petugas_id" name="petugas_id" class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('petugas_id') border-red-300 @enderror" required>
                        <option value="">Pilih petugas</option>
                        @foreach($petugas as $petugasItem)
                            <option value="{{ $petugasItem->id }}" {{ old('petugas_id') == $petugasItem->id ? 'selected' : '' }}>{{ $petugasItem->name }}</option>
                        @endforeach
                    </select>
                    @error('petugas_id')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="deskripsi_kerusakan" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Kerusakan</label>
                    <textarea id="deskripsi_kerusakan" name="deskripsi_kerusakan" rows="4" class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('deskripsi_kerusakan') border-red-300 @enderror" required>{{ old('deskripsi_kerusakan') }}</textarea>
                    @error('deskripsi_kerusakan')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="md:col-span-2">
                    <label for="tindakan" class="block text-sm font-medium text-gray-700 mb-1">Tindakan</label>
                    <textarea id="tindakan" name="tindakan" rows="4" class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('tindakan') border-red-300 @enderror">{{ old('tindakan') }}</textarea>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('pemeliharaan.index') }}" class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-gray-800">Batal</a>
                <button type="submit" class="bg-blue-700 hover:bg-blue-800 text-white px-4 py-2.5 rounded-lg text-sm font-medium">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
