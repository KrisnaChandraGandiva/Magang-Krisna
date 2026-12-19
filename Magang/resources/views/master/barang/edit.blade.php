@extends('layouts.app')
@section('title', 'Edit Barang')
@section('page-title', 'Edit Data Barang')

@section('content')
<div class="max-w-4xl">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <form action="{{ route('master.barang.update', $barang) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Kode Barang <span class="text-red-500">*</span></label>
                    <input type="text" name="kode_barang" value="{{ old('kode_barang', $barang->kode_barang) }}" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 font-mono @error('kode_barang') border-red-400 @enderror">
                    @error('kode_barang')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Nama Barang <span class="text-red-500">*</span></label>
                    <input type="text" name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nama_barang') border-red-400 @enderror" placeholder="Nama lengkap barang">
                    @error('nama_barang')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                @if(auth()->user()->isAdminUtama())
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Divisi / Bidang <span class="text-red-500">*</span></label>
                    <select name="division_id" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('division_id') border-red-400 @enderror" required>
                        @foreach($divisions as $d)
                        <option value="{{ $d->id }}" {{ old('division_id', $barang->division_id) == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                        @endforeach
                    </select>
                    @error('division_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                @else
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Divisi / Bidang</label>
                    <input type="text" value="{{ $barang->division?->name ?? 'Belum Ditentukan' }}" disabled class="w-full bg-gray-50 border border-gray-200 rounded-lg px-4 py-2.5 text-sm text-gray-600 cursor-not-allowed">
                </div>
                @endif

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Kategori <span class="text-red-500">*</span></label>
                    <select name="kategori_id" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('kategori_id') border-red-400 @enderror">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategoris as $k)
                        <option value="{{ $k->id }}" {{ old('kategori_id', $barang->kategori_id) == $k->id ? 'selected' : '' }}>{{ $k->nama_kategori }}</option>
                        @endforeach
                    </select>
                    @error('kategori_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Satuan (UOM) <span class="text-red-500">*</span></label>
                    <select name="satuan_id" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('satuan_id') border-red-400 @enderror">
                        <option value="">-- Pilih Satuan --</option>
                        @foreach($satuans as $s)
                        <option value="{{ $s->id }}" {{ old('satuan_id', $barang->satuan_id) == $s->id ? 'selected' : '' }}>{{ $s->nama_satuan }}</option>
                        @endforeach
                    </select>
                    @error('satuan_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Merek</label>
                    <input type="text" name="merek" value="{{ old('merek', $barang->merek) }}" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Merek / pabrikan">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Harga Beli (Rp) <span class="text-red-500">*</span></label>
                    <input type="number" name="harga_beli" value="{{ old('harga_beli', $barang->harga_beli) }}" min="0" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('harga_beli') border-red-400 @enderror">
                    @error('harga_beli')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Stok Minimum <span class="text-red-500">*</span></label>
                    <input type="number" name="stok_minimum" value="{{ old('stok_minimum', $barang->stok_minimum) }}" min="0" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Kondisi <span class="text-red-500">*</span></label>
                    <select name="kondisi" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @foreach(['Baik','Rusak Ringan','Rusak Berat','Hilang'] as $k)
                        <option value="{{ $k }}" {{ old('kondisi', $barang->kondisi) == $k ? 'selected' : '' }}>{{ $k }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Status <span class="text-red-500">*</span></label>
                    <select name="status" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @foreach(['Di Gudang','Terpasang','Dalam Perbaikan','Dihapuskan'] as $s)
                        <option value="{{ $s }}" {{ old('status', $barang->status) == $s ? 'selected' : '' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Tanggal Kedaluwarsa</label>
                    <input type="date" name="tanggal_expired" value="{{ old('tanggal_expired', $barang->tanggal_expired?->format('Y-m-d')) }}" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Lokasi Gudang</label>
                    <select name="lokasi_gudang_id" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Tidak Ada / Pilih --</option>
                        @foreach($lokasis as $l)
                        <option value="{{ $l->id }}" {{ old('lokasi_gudang_id', $barang->lokasi_gudang_id) == $l->id ? 'selected' : '' }}>{{ $l->nama_gudang }} - {{ $l->nama_rak }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Foto Barang</label>
                    <input type="file" name="foto" accept="image/*" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @if($barang->foto)
                        <div class="mt-3 rounded-lg border border-gray-200 bg-gray-50 p-3">
                            <p class="text-xs text-gray-500 mb-2">Foto saat ini</p>
                            <img src="{{ asset('storage/' . $barang->foto) }}" alt="Foto barang" class="h-24 object-cover rounded-md">
                        </div>
                    @endif
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Deskripsi / Keterangan</label>
                <textarea name="deskripsi" rows="3" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Keterangan tambahan tentang barang ini...">{{ old('deskripsi', $barang->deskripsi) }}</textarea>
            </div>

            <div class="flex gap-3 pt-2 border-t border-gray-100">
                <button type="submit" class="bg-blue-700 hover:bg-blue-800 text-white font-medium px-6 py-2.5 rounded-lg text-sm transition-colors">Simpan Perubahan</button>
                <a href="{{ route('master.barang.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium px-6 py-2.5 rounded-lg text-sm transition-colors">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
