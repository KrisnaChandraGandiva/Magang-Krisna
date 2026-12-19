@extends('layouts.app')
@section('title', 'Tambah Stok Keluar')
@section('page-title', 'Tambah Stok Keluar')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <form action="{{ route('transaksi.keluar.store') }}" method="POST" class="space-y-5">
            @csrf

            <div class="grid md:grid-cols-2 gap-5">
                <div>
                    <label for="barang_id" class="block text-sm font-medium text-gray-700 mb-1">Barang</label>
                    <select id="barang_id" name="barang_id" class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('barang_id') border-red-300 @enderror" required>
                        <option value="">Pilih barang</option>
                        @foreach($barangs as $barang)
                            <option value="{{ $barang->id }}" {{ old('barang_id', request()->integer('barang_id')) == $barang->id ? 'selected' : '' }}>{{ $barang->nama_barang }} (stok: {{ $barang->stok_akhir }})</option>
                        @endforeach
                    </select>
                    @error('barang_id')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="jumlah" class="block text-sm font-medium text-gray-700 mb-1">Jumlah</label>
                    <input id="jumlah" name="jumlah" type="number" min="1" value="{{ old('jumlah') }}" class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('jumlah') border-red-300 @enderror" required>
                    @error('jumlah')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="alasan_keluar" class="block text-sm font-medium text-gray-700 mb-1">Alasan Keluar</label>
                    <select id="alasan_keluar" name="alasan_keluar" class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('alasan_keluar') border-red-300 @enderror" required>
                        <option value="">Pilih alasan</option>
                        @foreach(['rusak','expired','dipasang','lainnya'] as $alasan)
                            <option value="{{ $alasan }}" {{ old('alasan_keluar') == $alasan ? 'selected' : '' }}>{{ ucfirst($alasan) }}</option>
                        @endforeach
                    </select>
                    @error('alasan_keluar')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="lokasi_pemasangan" class="block text-sm font-medium text-gray-700 mb-1">Lokasi Pemasangan</label>
                    <input id="lokasi_pemasangan" name="lokasi_pemasangan" type="text" value="{{ old('lokasi_pemasangan') }}" class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('lokasi_pemasangan') border-red-300 @enderror">
                </div>

                <div>
                    <label for="tanggal_keluar" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Keluar</label>
                    <input id="tanggal_keluar" name="tanggal_keluar" type="date" value="{{ old('tanggal_keluar') ?? now()->format('Y-m-d') }}" class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('tanggal_keluar') border-red-300 @enderror" required>
                    @error('tanggal_keluar')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                @if(auth()->user()->role === 'admin')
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
                @else
                <div class="flex items-center gap-3 rounded-lg bg-blue-50 px-4 py-3 text-sm text-blue-800">
                    <span>Akun pelaksana:</span>
                    <strong>{{ auth()->user()->name }}</strong>
                </div>
                @endif

                <div class="md:col-span-2">
                    <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-1">Keterangan</label>
                    <textarea id="keterangan" name="keterangan" rows="4" class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('keterangan') border-red-300 @enderror">{{ old('keterangan') }}</textarea>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('transaksi.keluar.index') }}" class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-gray-800">Batal</a>
                <button type="submit" class="bg-blue-700 hover:bg-blue-800 text-white px-4 py-2.5 rounded-lg text-sm font-medium">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
