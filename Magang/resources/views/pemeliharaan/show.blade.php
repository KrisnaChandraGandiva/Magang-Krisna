@extends('layouts.app')
@section('title', 'Detail Pemeliharaan')
@section('page-title', 'Detail Pemeliharaan')

@section('content')
<div class="space-y-4">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <div class="flex items-center justify-between mb-5">
            <div>
                <p class="text-xs uppercase tracking-wide text-gray-400">Pemeliharaan</p>
                <h2 class="text-2xl font-bold text-gray-800">{{ $pemeliharaan->barang->nama_barang ?? '-' }}</h2>
            </div>
            <a href="{{ route('pemeliharaan.index') }}" class="text-sm text-blue-600 hover:text-blue-800">Kembali</a>
        </div>

        <div class="grid md:grid-cols-2 gap-4 text-sm">
            <div class="bg-gray-50 rounded-lg p-4"><p class="text-gray-500">Tanggal</p><p class="font-semibold text-gray-800">{{ \Illuminate\Support\Carbon::parse($pemeliharaan->tanggal)->translatedFormat('d M Y') }}</p></div>
            <div class="bg-gray-50 rounded-lg p-4"><p class="text-gray-500">Petugas</p><p class="font-semibold text-gray-800">{{ $pemeliharaan->petugas->name ?? '-' }}</p></div>
            <div class="bg-gray-50 rounded-lg p-4"><p class="text-gray-500">Biaya</p><p class="font-semibold text-gray-800">{{ number_format($pemeliharaan->biaya ?? 0, 0, ',', '.') }}</p></div>
            <div class="bg-gray-50 rounded-lg p-4"><p class="text-gray-500">Barang</p><p class="font-semibold text-gray-800">{{ $pemeliharaan->barang->kode_barang ?? '-' }}</p></div>
            <div class="bg-gray-50 rounded-lg p-4"><p class="text-gray-500">Jumlah</p><p class="font-semibold text-gray-800">{{ $pemeliharaan->jumlah }}</p></div>
            <div class="bg-gray-50 rounded-lg p-4"><p class="text-gray-500">Status</p><p class="font-semibold text-gray-800">{{ $pemeliharaan->status }}</p></div>
            @if($pemeliharaan->repaired_at)
            <div class="bg-gray-50 rounded-lg p-4"><p class="text-gray-500">Tanggal Selesai</p><p class="font-semibold text-gray-800">{{ $pemeliharaan->repaired_at->translatedFormat('d M Y H:i') }}</p></div>
            @endif
            <div class="md:col-span-2 bg-gray-50 rounded-lg p-4"><p class="text-gray-500">Deskripsi Kerusakan</p><p class="font-semibold text-gray-800">{{ $pemeliharaan->deskripsi_kerusakan ?? '-' }}</p></div>
            <div class="md:col-span-2 bg-gray-50 rounded-lg p-4"><p class="text-gray-500">Tindakan</p><p class="font-semibold text-gray-800">{{ $pemeliharaan->tindakan ?? '-' }}</p></div>
        </div>
    </div>
</div>
@endsection
