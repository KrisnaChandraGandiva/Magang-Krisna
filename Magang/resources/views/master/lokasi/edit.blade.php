@extends('layouts.app')
@section('title', 'Edit Lokasi')
@section('page-title', 'Edit Lokasi Gudang')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <form action="{{ route('master.lokasi.update', $lokasi) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="nama_gudang" class="block text-sm font-medium text-gray-700 mb-1">Nama Gudang</label>
                <input id="nama_gudang" name="nama_gudang" type="text" value="{{ old('nama_gudang', $lokasi->nama_gudang) }}" class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nama_gudang') border-red-300 @enderror" required>
                @error('nama_gudang')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="nama_rak" class="block text-sm font-medium text-gray-700 mb-1">Nama Rak</label>
                <input id="nama_rak" name="nama_rak" type="text" value="{{ old('nama_rak', $lokasi->nama_rak) }}" class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nama_rak') border-red-300 @enderror">
            </div>

            <div>
                <label for="keterangan" class="block text-sm font-medium text-gray-700 mb-1">Keterangan</label>
                <textarea id="keterangan" name="keterangan" rows="4" class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('keterangan') border-red-300 @enderror">{{ old('keterangan', $lokasi->keterangan) }}</textarea>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('master.lokasi.index') }}" class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-gray-800">Batal</a>
                <button type="submit" class="bg-blue-700 hover:bg-blue-800 text-white px-4 py-2.5 rounded-lg text-sm font-medium">Perbarui</button>
            </div>
        </form>
    </div>
</div>
@endsection
