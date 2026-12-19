@extends('layouts.app')
@section('title', 'Detail Stok Masuk')
@section('page-title', 'Detail Stok Masuk')

@section('content')
<div class="space-y-4">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <div class="flex items-center justify-between mb-5">
            <div>
                <p class="text-xs uppercase tracking-wide text-gray-400">Transaksi Masuk</p>
                <h2 class="text-2xl font-bold text-gray-800">{{ $masuk->barang->nama_barang ?? '-' }}</h2>
            </div>
            <a href="{{ route('transaksi.masuk.index') }}" class="text-sm text-blue-600 hover:text-blue-800">Kembali</a>
        </div>

        <div class="grid md:grid-cols-2 gap-4 text-sm">
            <div class="bg-gray-50 rounded-lg p-4"><p class="text-gray-500">Tanggal</p><p class="font-semibold text-gray-800">{{ \Illuminate\Support\Carbon::parse($masuk->tanggal_masuk)->translatedFormat('d M Y') }}</p></div>
            <div class="bg-gray-50 rounded-lg p-4"><p class="text-gray-500">Supplier</p><p class="font-semibold text-gray-800">{{ $masuk->supplier->nama_supplier ?? '-' }}</p></div>
            <div class="bg-gray-50 rounded-lg p-4"><p class="text-gray-500">Jumlah</p><p class="font-semibold text-gray-800">{{ $masuk->jumlah }} unit</p></div>
            <div class="bg-gray-50 rounded-lg p-4"><p class="text-gray-500">Harga Beli</p><p class="font-semibold text-gray-800">{{ number_format($masuk->harga_beli_saat_itu ?? 0, 0, ',', '.') }}</p></div>
            <div class="bg-gray-50 rounded-lg p-4"><p class="text-gray-500">No. BAST</p><p class="font-semibold text-gray-800">{{ $masuk->no_bast ?? '-' }}</p></div>
            <div class="bg-gray-50 rounded-lg p-4"><p class="text-gray-500">Sumber Dana</p><p class="font-semibold text-gray-800">{{ $masuk->sumber_dana ?? '-' }}</p></div>
            <div class="md:col-span-2 bg-gray-50 rounded-lg p-4"><p class="text-gray-500">Keterangan</p><p class="font-semibold text-gray-800">{{ $masuk->keterangan ?? '-' }}</p></div>
        </div>
    </div>
</div>
@endsection
