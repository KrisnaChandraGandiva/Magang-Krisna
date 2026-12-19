@extends('layouts.app')

@section('title', 'Cetak Label Barcode Massal')
@section('page-title', 'Cetak Label Barcode / QR Code Massal')

@section('content')
<div class="space-y-6">

    <!-- Header Banner -->
    <div class="bg-gradient-to-r from-sky-900 to-slate-900 rounded-2xl p-6 text-white shadow-xl flex flex-col md:flex-row items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold">Cetak Label Stiker Barcode Massal</h2>
            <p class="text-sky-200 text-sm mt-1">Pilih kategori atau daftar barang yang ingin dicetak stiker label barcode/QR code-nya secara kolektif.</p>
        </div>
        <form method="GET" action="{{ route('master.barang.cetak-label-massal') }}" target="_blank">
            <input type="hidden" name="kategori_id" value="{{ request('kategori_id') }}">
            <input type="hidden" name="print" value="1">
            <button type="submit" class="bg-amber-400 hover:bg-amber-500 text-slate-900 font-bold px-5 py-2.5 rounded-xl text-xs shadow-lg transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Buka Halaman Siap Cetak (Printable) &rarr;
            </button>
        </form>
    </div>

    <!-- Filter Form -->
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-200">
        <form method="GET" action="{{ route('master.barang.cetak-label-massal') }}" class="flex items-center gap-4">
            <div class="flex-1 max-w-xs">
                <label class="block text-xs font-semibold text-gray-500 mb-1">Filter Kategori Barang</label>
                <select name="kategori_id" onchange="this.form.submit()" class="w-full text-xs border-gray-300 rounded-xl focus:ring-sky-500 focus:border-sky-500">
                    <option value="">Semua Kategori ({{ $barangs->count() }} Item)</option>
                    @foreach($kategoris as $kat)
                        <option value="{{ $kat->id }}" {{ request('kategori_id') == $kat->id ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div class="text-xs text-gray-400 self-end pb-2">
                Menampilkan <strong>{{ $barangs->count() }}</strong> label stiker siap cetak.
            </div>
        </form>
    </div>

    <!-- Preview Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
        @foreach($barangs as $barang)
        <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm flex flex-col items-center text-center space-y-2">
            <span class="text-[10px] font-bold text-sky-700 bg-sky-50 px-2 py-0.5 rounded uppercase">Dishub Banjarmasin</span>
            <h4 class="font-bold text-xs text-gray-800 line-clamp-1" title="{{ $barang->nama_barang }}">{{ $barang->nama_barang }}</h4>

            <div class="my-2">
                @if($barang->barcode_base64)
                    <img src="{{ $barang->barcode_base64 }}" class="h-10 mx-auto" alt="Barcode">
                @endif
            </div>

            <span class="font-mono text-xs font-bold text-gray-700">{{ $barang->barcode ?? $barang->kode_barang }}</span>
            <a href="{{ route('master.barang.cetak-label', $barang->id) }}" target="_blank" class="text-[10px] text-sky-600 hover:underline font-semibold">
                Cetak Tunggal &rarr;
            </a>
        </div>
        @endforeach
    </div>
</div>
@endsection
