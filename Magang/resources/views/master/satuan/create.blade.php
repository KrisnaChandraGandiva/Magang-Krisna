@extends('layouts.app')
@section('title', 'Tambah Satuan')
@section('page-title', 'Tambah Satuan Baru')

@section('content')
<div class="max-w-xl mx-auto">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <form action="{{ route('master.satuan.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="nama_satuan" class="block text-sm font-medium text-gray-700 mb-1">Nama Satuan</label>
                <input id="nama_satuan" name="nama_satuan" type="text" value="{{ old('nama_satuan') }}" placeholder="Contoh: Unit, Box, Liter" class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('nama_satuan') border-red-300 @enderror" required>
                @error('nama_satuan')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('master.satuan.index') }}" class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-gray-800">Batal</a>
                <button type="submit" class="bg-blue-700 hover:bg-blue-800 text-white px-4 py-2.5 rounded-lg text-sm font-medium">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
