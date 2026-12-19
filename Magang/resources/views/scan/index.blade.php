@extends('layouts.app')

@section('title', 'Pemindaian Barcode / QR Code')
@section('page-title', 'Scan Barcode / QR Code Kamera')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Header Banner -->
    <div class="bg-gradient-to-r from-slate-900 via-sky-900 to-blue-900 rounded-2xl p-6 text-white shadow-xl flex flex-col md:flex-row items-center justify-between gap-4">
        <div>
            <span class="bg-amber-400 text-slate-900 text-xs font-black uppercase px-2.5 py-1 rounded-md tracking-wider">Fitur Skripsi</span>
            <h2 class="text-2xl font-bold mt-2">Pemindai Barcode / QR Code Kamera</h2>
            <p class="text-sky-200 text-sm mt-1">Arahkan kamera perangkat ke stiker barcode/QR code barang untuk pencarian instan & transaksi otomatis.</p>
        </div>
        <div class="shrink-0 flex gap-2">
            <a href="{{ route('master.barang.index') }}" class="bg-white/10 hover:bg-white/20 text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition border border-white/20">
                Lihat Semua Barang
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-12 gap-6">

        <!-- Scanner Box -->
        <div class="md:col-span-7 bg-white rounded-2xl p-6 shadow-sm border border-gray-200 flex flex-col items-center">
            <div class="w-full flex items-center justify-between mb-4">
                <h3 class="font-bold text-gray-800 flex items-center gap-2">
                    <svg class="w-5 h-5 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h0.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Kamera Scanner Active
                </h3>
                <span id="scan-status" class="bg-amber-100 text-amber-800 text-xs font-semibold px-2.5 py-1 rounded-full">Siap Memindai</span>
            </div>

            <div id="reader" class="w-full bg-slate-900 rounded-xl overflow-hidden shadow-inner border border-slate-700 min-h-[280px]"></div>

            <div class="w-full mt-4 flex items-center gap-3">
                <input type="text" id="manual-barcode-input" placeholder="Atau ketik/paste kode barcode manual..." class="flex-1 text-sm border-gray-300 rounded-xl focus:ring-sky-500 focus:border-sky-500">
                <button type="button" id="btn-manual-submit" class="bg-sky-600 hover:bg-sky-700 text-white px-4 py-2 rounded-xl text-sm font-semibold transition">
                    Cari
                </button>
            </div>
        </div>

        <!-- Result Box / Live Card -->
        <div class="md:col-span-5 bg-white rounded-2xl p-6 shadow-sm border border-gray-200 flex flex-col justify-between">
            <div>
                <h3 class="font-bold text-gray-800 border-b border-gray-100 pb-3 mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Hasil Pemindaian Terakhir
                </h3>

                <div id="scan-result-empty" class="text-center py-12 text-gray-400">
                    <svg class="w-16 h-16 mx-auto mb-3 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                    <p class="text-sm font-medium">Belum ada barang yang di-scan.</p>
                    <p class="text-xs text-gray-400 mt-1">Gunakan kamera atau input manual untuk menampilkan data.</p>
                </div>

                <div id="scan-result-card" class="hidden space-y-4">
                    <div class="flex items-center justify-between">
                        <span id="res-kode" class="font-mono text-xs bg-slate-100 text-slate-700 px-2.5 py-1 rounded-md font-bold"></span>
                        <span id="res-status" class="text-xs font-semibold px-2.5 py-1 rounded-full bg-blue-100 text-blue-700"></span>
                    </div>

                    <div>
                        <h4 id="res-nama" class="text-lg font-bold text-gray-900 leading-tight"></h4>
                        <p id="res-kategori-satuan" class="text-xs text-gray-500 mt-0.5"></p>
                    </div>

                    <div class="grid grid-cols-2 gap-3 bg-gray-50 p-3 rounded-xl border border-gray-100 text-xs">
                        <div>
                            <span class="text-gray-400 block">Stok Akhir Saat Ini</span>
                            <span id="res-stok" class="font-bold text-slate-800 text-sm"></span>
                        </div>
                        <div>
                            <span class="text-gray-400 block">Lokasi Gudang</span>
                            <span id="res-lokasi" class="font-bold text-slate-800"></span>
                        </div>
                        <div>
                            <span class="text-gray-400 block">Harga Beli</span>
                            <span id="res-harga" class="font-medium text-slate-700"></span>
                        </div>
                        <div>
                            <span class="text-gray-400 block">Stok Minimum</span>
                            <span id="res-minimum" class="font-semibold text-slate-700"></span>
                        </div>
                    </div>

                    <div class="pt-2 flex flex-col gap-2">
                        <a id="res-btn-detail" href="#" class="w-full bg-slate-900 hover:bg-slate-800 text-white py-2.5 text-center rounded-xl text-xs font-bold transition flex items-center justify-center gap-2 shadow-sm">
                            Lihat Detail Lengkap Barang &rarr;
                        </a>
                        @if(auth()->user()->hasPermission('stok.masuk') || auth()->user()->hasPermission('stok.keluar'))
                        <div class="grid grid-cols-2 gap-2">
                            @if(auth()->user()->hasPermission('stok.masuk'))
                            <a id="res-btn-masuk" href="{{ route('transaksi.masuk.create') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white py-2 text-center rounded-xl text-xs font-semibold transition">
                                + Stok Masuk
                            </a>
                            @endif
                            @if(auth()->user()->hasPermission('stok.keluar'))
                            <a id="res-btn-keluar" href="{{ route('transaksi.keluar.create') }}" class="bg-amber-600 hover:bg-amber-700 text-white py-2 text-center rounded-xl text-xs font-semibold transition">
                                - Stok Keluar
                            </a>
                            @endif
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="mt-4 pt-3 border-t border-gray-100 text-xs text-gray-400 text-center">
                Histori scan otomatis tersimpan di tabel <code class="text-sky-700">scan_logs</code> untuk pengujian BAB IV.
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const html5QrCode = new Html5Qrcode("reader");
    let isProcessing = false;

    function handleDecodedText(decodedText) {
        if (isProcessing) return;
        isProcessing = true;

        document.getElementById('scan-status').textContent = 'Memproses...';
        document.getElementById('scan-status').className = 'bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-1 rounded-full';

        fetch("{{ route('scan.lookup') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                code: decodedText,
                scan_type: 'quick_scan'
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                const item = data.data;
                document.getElementById('scan-result-empty').classList.add('hidden');
                document.getElementById('scan-result-card').classList.remove('hidden');

                document.getElementById('res-kode').textContent = item.kode_barang + ' (' + item.barcode + ')';
                document.getElementById('res-nama').textContent = item.nama_barang;
                document.getElementById('res-kategori-satuan').textContent = item.kategori + ' • Satuan: ' + item.satuan;
                document.getElementById('res-stok').textContent = item.stok_akhir + ' ' + item.satuan;
                document.getElementById('res-lokasi').textContent = item.lokasi;
                document.getElementById('res-harga').textContent = item.formatted_harga;
                document.getElementById('res-minimum').textContent = item.stok_minimum + ' ' + item.satuan;
                document.getElementById('res-btn-detail').href = item.detail_url;
                const stockInButton = document.getElementById('res-btn-masuk');
                const stockOutButton = document.getElementById('res-btn-keluar');
                if (stockInButton) stockInButton.href = item.stock_in_url;
                if (stockOutButton) stockOutButton.href = item.stock_out_url;

                document.getElementById('res-status').textContent = item.status;

                document.getElementById('scan-status').textContent = 'Scan Berhasil';
                document.getElementById('scan-status').className = 'bg-emerald-100 text-emerald-800 text-xs font-semibold px-2.5 py-1 rounded-full';
            } else {
                alert(data.message || 'Barang tidak ditemukan!');
                document.getElementById('scan-status').textContent = 'Tidak Ditemukan';
                document.getElementById('scan-status').className = 'bg-red-100 text-red-800 text-xs font-semibold px-2.5 py-1 rounded-full';
            }
        })
        .catch(err => {
            console.error(err);
            alert('Terjadi kesalahan saat memproses scan.');
        })
        .finally(() => {
            setTimeout(() => {
                isProcessing = false;
                document.getElementById('scan-status').textContent = 'Siap Memindai';
                document.getElementById('scan-status').className = 'bg-amber-100 text-amber-800 text-xs font-semibold px-2.5 py-1 rounded-full';
            }, 2000);
        });
    }

    // Start Camera
    const config = { fps: 10, qrbox: { width: 220, height: 220 } };
    html5QrCode.start({ facingMode: "environment" }, config, handleDecodedText)
        .catch(err => {
            console.warn("Kamera tidak diizinkan atau tidak tersedia: ", err);
            document.getElementById('reader').innerHTML = `
                <div class="p-6 text-center text-slate-300 text-xs">
                    <svg class="w-12 h-12 mx-auto mb-2 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                    Kamera fisik tidak aktif / di-block browser.<br>Silakan gunakan opsi input kode barcode di bawah ini.
                </div>
            `;
        });

    // Manual Input Handler
    document.getElementById('btn-manual-submit').addEventListener('click', function () {
        const val = document.getElementById('manual-barcode-input').value;
        if (val) handleDecodedText(val);
    });

    document.getElementById('manual-barcode-input').addEventListener('keypress', function (e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            const val = this.value;
            if (val) handleDecodedText(val);
        }
    });
});
</script>
@endsection
