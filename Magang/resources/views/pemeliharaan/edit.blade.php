@extends('layouts.app')
@section('title', 'Edit Pemeliharaan')
@section('page-title', 'Edit Pemeliharaan')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <form action="{{ route('pemeliharaan.update', $pemeliharaan) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <p class="block text-sm font-medium text-gray-700 mb-1">Barang</p>
                    <p class="rounded-lg bg-gray-50 px-3 py-2.5 text-sm text-gray-800">{{ $pemeliharaan->barang->nama_barang }} ({{ $pemeliharaan->barang->kode_barang }})</p>
                </div>

                <div>
                    <label for="jumlah" class="block text-sm font-medium text-gray-700 mb-1">Jumlah Diperbaiki</label>
                    <input id="jumlah" name="jumlah" type="number" min="1" value="{{ old('jumlah', $pemeliharaan->jumlah) }}" class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('jumlah') border-red-300 @enderror" required>
                    @error('jumlah')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="tanggal" class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                    <input id="tanggal" name="tanggal" type="date" value="{{ old('tanggal', $pemeliharaan->tanggal->format('Y-m-d')) }}" class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('tanggal') border-red-300 @enderror" required>
                </div>

                <div>
                    <label for="biaya" class="block text-sm font-medium text-gray-700 mb-1">Biaya</label>
                    <input id="biaya" name="biaya" type="number" min="0" step="0.01" value="{{ old('biaya', $pemeliharaan->biaya) }}" class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('biaya') border-red-300 @enderror" required>
                </div>

                <div>
                    <label for="petugas_id" class="block text-sm font-medium text-gray-700 mb-1">Petugas</label>
                    <select id="petugas_id" name="petugas_id" class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('petugas_id') border-red-300 @enderror" required>
                        @foreach($petugas as $petugasItem)
                            <option value="{{ $petugasItem->id }}" {{ old('petugas_id', $pemeliharaan->petugas_id) == $petugasItem->id ? 'selected' : '' }}>{{ $petugasItem->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label for="deskripsi_kerusakan" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Kerusakan</label>
                    <textarea id="deskripsi_kerusakan" name="deskripsi_kerusakan" rows="4" class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('deskripsi_kerusakan') border-red-300 @enderror" required>{{ old('deskripsi_kerusakan', $pemeliharaan->deskripsi_kerusakan) }}</textarea>
                </div>

                <div class="md:col-span-2">
                    <label for="tindakan" class="block text-sm font-medium text-gray-700 mb-1">Tindakan</label>
                    <textarea id="tindakan" name="tindakan" rows="4" class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 @error('tindakan') border-red-300 @enderror">{{ old('tindakan', $pemeliharaan->tindakan) }}</textarea>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('pemeliharaan.index') }}" class="px-4 py-2 text-sm font-medium text-gray-600 hover:text-gray-800">Batal</a>
                <button type="submit" class="bg-blue-700 hover:bg-blue-800 text-white px-4 py-2.5 rounded-lg text-sm font-medium">Perbarui</button>
            </div>
        </form>
    </div>
</div>
@endsection
