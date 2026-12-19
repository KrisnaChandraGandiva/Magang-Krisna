@extends('layouts.app')
@section('title', 'Detail Barang')
@section('page-title', 'Detail Data Barang')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
            <div>
                <p class="text-xs uppercase tracking-[0.2em] text-gray-400">Inventaris</p>
                <h2 class="text-2xl font-bold text-gray-800">{{ $barang->nama_barang }}</h2>
            </div>
            <div class="flex gap-2">
                @if(auth()->user()->hasPermission('stok.masuk'))
                    <a href="{{ route('transaksi.masuk.create', ['barang_id' => $barang->id]) }}" class="inline-flex items-center px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm font-medium hover:bg-emerald-700 transition-colors">+ Stok Masuk</a>
                @endif
                @if(auth()->user()->hasPermission('stok.keluar'))
                    <a href="{{ route('transaksi.keluar.create', ['barang_id' => $barang->id]) }}" class="inline-flex items-center px-4 py-2 rounded-lg bg-amber-600 text-white text-sm font-medium hover:bg-amber-700 transition-colors">- Stok Keluar</a>
                @endif
                @if(auth()->user()->hasPermission('barang.edit'))
                    <a href="{{ route('master.barang.edit', $barang) }}" class="inline-flex items-center px-4 py-2 rounded-lg bg-blue-700 text-white text-sm font-medium hover:bg-blue-800 transition-colors">Edit</a>
                @endif
                <a href="{{ route('master.barang.index') }}" class="inline-flex items-center px-4 py-2 rounded-lg bg-gray-100 text-gray-700 text-sm font-medium hover:bg-gray-200 transition-colors">Kembali</a>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-[220px_minmax(0,1fr)] gap-6">
            <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 flex items-center justify-center min-h-[220px]">
                @if($barang->foto)
                    <img src="{{ asset('storage/' . $barang->foto) }}" alt="{{ $barang->nama_barang }}" class="max-h-52 object-contain rounded-lg shadow-sm">
                @else
                    <div class="text-center text-gray-400">
                        <svg class="w-16 h-16 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <p class="text-sm font-medium">Tidak ada foto</p>
                    </div>
                @endif
            </div>

            <div class="grid md:grid-cols-2 gap-4 text-sm">
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-gray-500">Kode Barang</p>
                    <p class="font-semibold text-gray-800 mt-1">{{ $barang->kode_barang }}</p>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-gray-500">Kategori</p>
                    <p class="font-semibold text-gray-800 mt-1">{{ $barang->kategori->nama_kategori ?? '-' }}</p>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-gray-500">Satuan</p>
                    <p class="font-semibold text-gray-800 mt-1">{{ $barang->satuan->nama_satuan ?? '-' }}</p>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-gray-500">Merek</p>
                    <p class="font-semibold text-gray-800 mt-1">{{ $barang->merek ?? '-' }}</p>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-gray-500">Harga Beli</p>
                    <p class="font-semibold text-gray-800 mt-1">{{ number_format($barang->harga_beli ?? 0, 0, ',', '.') }}</p>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-gray-500">Lokasi Gudang</p>
                    <p class="font-semibold text-gray-800 mt-1">{{ $barang->lokasiGudang ? $barang->lokasiGudang->nama_gudang . ' / ' . ($barang->lokasiGudang->nama_rak ?? '-') : '-' }}</p>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-gray-500">Stok Saat Ini</p>
                    <p class="font-semibold text-gray-800 mt-1">{{ $barang->stok_akhir }} unit</p>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-gray-500">Stok Minimum</p>
                    <p class="font-semibold text-gray-800 mt-1">{{ $barang->stok_minimum }} unit</p>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-gray-500">Kondisi</p>
                    <p class="font-semibold text-gray-800 mt-1">{{ $barang->kondisi }}</p>
                </div>
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-gray-500">Status</p>
                    <p class="font-semibold text-gray-800 mt-1">{{ $barang->status }}</p>
                </div>
                <div class="bg-gray-50 rounded-lg p-4 md:col-span-2">
                    <p class="text-gray-500">Tanggal Kedaluwarsa</p>
                    <p class="font-semibold text-gray-800 mt-1">{{ $barang->tanggal_expired ? \Illuminate\Support\Carbon::parse($barang->tanggal_expired)->translatedFormat('d M Y') : '-' }}</p>
                </div>
                <div class="bg-gray-50 rounded-lg p-4 md:col-span-2">
                    <p class="text-gray-500">Deskripsi</p>
                    <p class="font-semibold text-gray-800 mt-1 whitespace-pre-line">{{ $barang->deskripsi ?: '-' }}</p>
                </div>
            </div>
        </div>
    </div>

    <div id="qr-code" class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <div class="flex flex-col sm:flex-row sm:items-center gap-6">
            <div class="w-56 h-56 shrink-0 rounded-xl border border-gray-200 bg-white p-3 flex items-center justify-center">
                <img id="barang-qr" data-qr-value="{{ route('master.barang.show', $barang->id) }}" alt="QR {{ $barang->nama_barang }}" class="hidden max-w-full">
                <p id="qr-status" class="hidden text-center text-sm text-red-600">QR code gagal dibuat. Muat ulang halaman untuk mencoba kembali.</p>
            </div>
            <div>
                <p class="text-xs uppercase tracking-[0.2em] text-gray-400">QR Barang #{{ $barang->id }}</p>
                <h3 class="text-lg font-semibold text-gray-800 mt-1">QR menuju rincian barang</h3>
                <p class="text-sm text-gray-500 mt-1">QR ini berisi tautan website berdasarkan ID barang. Scan untuk membuka nama, stok, kategori, satuan, lokasi, dan aksi stok.</p>
                <p class="font-mono text-xs text-gray-500 mt-3 break-all">{{ route('master.barang.show', $barang->id) }}</p>
                <a id="download-barang-qr" href="#" download="qr-barang-{{ $barang->id }}.gif" aria-disabled="true" class="inline-flex mt-4 px-4 py-2 rounded-lg bg-slate-900 text-white text-sm font-medium opacity-50 pointer-events-none">
                    Unduh QR
                </a>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800">Riwayat Stok dan Pemeliharaan</h3>
        </div>
        <div class="grid md:grid-cols-3 gap-4 p-6">
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-500">Stok Masuk</p>
                <p class="mt-2 text-2xl font-bold text-gray-800">{{ $barang->stokMasuks->count() }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-500">Stok Keluar</p>
                <p class="mt-2 text-2xl font-bold text-gray-800">{{ $barang->stokKeluars->count() }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-500">Pemeliharaan</p>
                <p class="mt-2 text-2xl font-bold text-gray-800">{{ $barang->pemeliharaans->count() }}</p>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const qrImage = document.getElementById('barang-qr');
    const downloadLink = document.getElementById('download-barang-qr');
    const status = document.getElementById('qr-status');

    if (typeof qrcode !== 'function') {
        status.classList.remove('hidden');
        console.error('QR code generator library failed to load.');
        return;
    }

    try {
        const qr = qrcode(0, 'M');
        qr.addData(qrImage.dataset.qrValue);
        qr.make();
        const qrDataUrl = qr.createDataURL(6, 4);

        qrImage.src = qrDataUrl;
        qrImage.classList.remove('hidden');
        downloadLink.href = qrDataUrl;
        downloadLink.removeAttribute('aria-disabled');
        downloadLink.classList.remove('opacity-50', 'pointer-events-none');
    } catch (error) {
        status.classList.remove('hidden');
        console.error('QR code generation failed.', error);
    }
});
</script>
@endsection
