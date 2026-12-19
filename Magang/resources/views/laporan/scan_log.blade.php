@extends('layouts.app')

@section('title', 'Laporan Riwayat Scan Barcode')
@section('page-title', 'Laporan Riwayat Pemindaian Barcode')

@section('content')
<div class="space-y-6">

    <!-- Header Banner -->
    <div class="bg-gradient-to-r from-slate-900 via-amber-900 to-sky-900 rounded-2xl p-6 text-white shadow-xl flex flex-col md:flex-row items-center justify-between gap-4">
        <div>
            <span class="bg-amber-400 text-slate-900 text-xs font-black uppercase px-2.5 py-1 rounded-md tracking-wider">Materi Pengujian BAB IV</span>
            <h2 class="text-2xl font-bold mt-2">Laporan Riwayat Scan Barcode</h2>
            <p class="text-amber-100 text-sm mt-1">Rekapitulasi log aktivitas pemindaian kamera barcode/QR code barang untuk bukti pengujian fungsionalitas sistem.</p>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-200">
        <form method="GET" action="{{ route('laporan.scan-log') }}" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-3">
            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">Cari Barcode / Nama Barang</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari..." class="w-full text-xs border-gray-300 rounded-xl focus:ring-sky-500 focus:border-sky-500">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">Jenis Pemindaian</label>
                <select name="scan_type" class="w-full text-xs border-gray-300 rounded-xl focus:ring-sky-500 focus:border-sky-500">
                    <option value="">Semua Jenis</option>
                    <option value="quick_scan" {{ request('scan_type') == 'quick_scan' ? 'selected' : '' }}>Quick Scan / Lookup</option>
                    <option value="stok_masuk" {{ request('scan_type') == 'stok_masuk' ? 'selected' : '' }}>Form Stok Masuk</option>
                    <option value="stok_keluar" {{ request('scan_type') == 'stok_keluar' ? 'selected' : '' }}>Form Stok Keluar</option>
                    <option value="detail_barang" {{ request('scan_type') == 'detail_barang' ? 'selected' : '' }}>Detail Barang</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">Dari Tanggal</label>
                <input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}" class="w-full text-xs border-gray-300 rounded-xl focus:ring-sky-500 focus:border-sky-500">
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-semibold py-2 px-4 rounded-xl text-xs transition">
                    Filter
                </button>
                <a href="{{ route('laporan.scan-log') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2 px-3 rounded-xl text-xs transition">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs divide-y divide-gray-200">
                <thead class="bg-slate-50 text-slate-700 font-bold uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-3.5">Waktu Scan</th>
                        <th class="px-4 py-3.5">Barang</th>
                        <th class="px-4 py-3.5 text-center">Barcode Scanned</th>
                        <th class="px-4 py-3.5 text-center">Jenis Transaksi</th>
                        <th class="px-4 py-3.5">Petugas Pemindai</th>
                        <th class="px-4 py-3.5">IP Address Perangkat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 font-medium text-gray-700">
                    @forelse($scanLogs as $log)
                        <tr class="hover:bg-gray-50/80 transition">
                            <td class="px-4 py-3 whitespace-nowrap text-gray-500">
                                {{ $log->created_at->format('d/m/Y H:i:s') }}
                            </td>
                            <td class="px-4 py-3">
                                <a href="{{ route('master.barang.show', $log->barang->id) }}" class="font-bold text-sky-700 hover:underline block">
                                    {{ $log->barang->nama_barang }}
                                </a>
                                <span class="text-[10px] text-gray-400 font-mono">{{ $log->barang->kode_barang }}</span>
                            </td>
                            <td class="px-4 py-3 text-center font-mono font-bold text-slate-800">
                                {{ $log->barcode_scanned }}
                            </td>
                            <td class="px-4 py-3 text-center whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-900 uppercase">
                                    {{ str_replace('_', ' ', $log->scan_type) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 font-semibold text-slate-800">
                                {{ $log->user->name ?? '-' }}
                            </td>
                            <td class="px-4 py-3 font-mono text-[11px] text-gray-500">
                                {{ $log->ip_address ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-400">
                                Belum ada riwayat pemindaian barcode yang tersimpan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-100">
            {{ $scanLogs->links() }}
        </div>
    </div>
</div>
@endsection
