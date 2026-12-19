@extends('layouts.app')
@section('title', 'Detail Stok Keluar')
@section('page-title', 'Detail Stok Keluar')

@section('content')
<div class="space-y-4">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <div class="flex items-center justify-between mb-5">
            <div>
                <p class="text-xs uppercase tracking-wide text-gray-400">Transaksi Keluar</p>
                <h2 class="text-2xl font-bold text-gray-800">{{ $keluar->barang->nama_barang ?? '-' }}</h2>
            </div>
            <a href="{{ route('transaksi.keluar.index') }}" class="text-sm text-blue-600 hover:text-blue-800">Kembali</a>
        </div>

        <div class="grid md:grid-cols-2 gap-4 text-sm">
            <div class="bg-gray-50 rounded-lg p-4"><p class="text-gray-500">Tanggal</p><p class="font-semibold text-gray-800">{{ \Illuminate\Support\Carbon::parse($keluar->tanggal_keluar)->translatedFormat('d M Y') }}</p></div>
            <div class="bg-gray-50 rounded-lg p-4"><p class="text-gray-500">Petugas</p><p class="font-semibold text-gray-800">{{ $keluar->petugas->name ?? '-' }}</p></div>
            <div class="bg-gray-50 rounded-lg p-4"><p class="text-gray-500">Jumlah</p><p class="font-semibold text-gray-800">{{ $keluar->jumlah }} unit</p></div>
            <div class="bg-gray-50 rounded-lg p-4"><p class="text-gray-500">Alasan</p><p class="font-semibold text-gray-800">{{ ucfirst($keluar->alasan_keluar ?? '-') }}</p></div>
            <div class="bg-gray-50 rounded-lg p-4"><p class="text-gray-500">Lokasi Pemasangan</p><p class="font-semibold text-gray-800">{{ $keluar->lokasi_pemasangan ?? '-' }}</p></div>
            <div class="bg-gray-50 rounded-lg p-4"><p class="text-gray-500">Dikeluarkan Ke</p><p class="font-semibold text-gray-800">{{ $keluar->lokasi_pemasangan ?? '-' }}</p></div>
            <div class="md:col-span-2 bg-gray-50 rounded-lg p-4"><p class="text-gray-500">Keterangan</p><p class="font-semibold text-gray-800">{{ $keluar->keterangan ?? '-' }}</p></div>
        </div>
    </div>
</div>
@endsection
