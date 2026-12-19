@extends('layouts.app')

@section('title', 'Prediksi Kebutuhan Stok (ROP & Moving Average)')
@section('page-title', 'Dashboard Prediksi Kebutuhan Stok')

@section('content')
<div class="space-y-6">

    <!-- Header Banner -->
    <div class="bg-gradient-to-r from-emerald-900 via-teal-900 to-slate-900 rounded-2xl p-6 text-white shadow-xl flex flex-col md:flex-row items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <span class="bg-emerald-400 text-slate-900 text-xs font-black uppercase px-2.5 py-1 rounded-md tracking-wider">Metode Akademis Skripsi</span>
                <span class="bg-white/20 text-white text-xs font-semibold px-2 py-0.5 rounded">ROP + SMA</span>
            </div>
            <h2 class="text-2xl font-bold mt-2">Perhitungan Reorder Point (ROP) & Moving Average</h2>
            <p class="text-emerald-100 text-sm mt-1">
                Kalkulasi batas aman pemesanan kembali ($\text{ROP} = (d \times L) + SS$) dan proyeksi rata-rata bergerak kebutuhan barang bulan depan.
            </p>
        </div>
        <div class="shrink-0 flex items-center gap-2">
            <form method="GET" action="{{ route('prediksi.index') }}" class="flex items-center gap-2 bg-white/10 p-2 rounded-xl border border-white/20">
                <select name="kategori_id" onchange="this.form.submit()" class="bg-slate-800 text-white text-xs rounded-lg border-white/20 focus:ring-emerald-400">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoris as $kat)
                        <option value="{{ $kat->id }}" {{ $kategoriId == $kat->id ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                    @endforeach
                </select>
                <select name="periode" onchange="this.form.submit()" class="bg-slate-800 text-white text-xs rounded-lg border-white/20 focus:ring-emerald-400">
                    <option value="3" {{ $periodeMonths == 3 ? 'selected' : '' }}>SMA 3 Bulan</option>
                    <option value="6" {{ $periodeMonths == 6 ? 'selected' : '' }}>SMA 6 Bulan</option>
                </select>
            </form>
        </div>
    </div>

    <!-- Summary Metrics Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-gray-200 shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Total Item Dianalisis</span>
                <div class="w-9 h-9 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
            </div>
            <p class="text-2xl font-black text-slate-800 mt-2">{{ number_format($summary['total_items']) }}</p>
            <p class="text-xs text-gray-500 mt-1">Item barang dalam inventaris</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-amber-200 shadow-sm bg-amber-50/30">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-amber-700 uppercase tracking-wider">Status Waspada (Reorder)</span>
                <div class="w-9 h-9 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-black text-amber-800 mt-2">{{ number_format($summary['warning_items']) }}</p>
            <p class="text-xs text-amber-700 mt-1">Stok &le; Batas ROP (Perlu Pengadaan)</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-red-200 shadow-sm bg-red-50/30">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-red-700 uppercase tracking-wider">Status Bahaya (Kritis)</span>
                <div class="w-9 h-9 rounded-xl bg-red-100 text-red-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-black text-red-800 mt-2">{{ number_format($summary['critical_items']) }}</p>
            <p class="text-xs text-red-700 mt-1">Stok &le; Safety Stock (Bisa Habis)</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-emerald-200 shadow-sm bg-emerald-50/30">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-emerald-700 uppercase tracking-wider">Proyeksi Kebutuhan</span>
                <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                </div>
            </div>
            <p class="text-2xl font-black text-emerald-800 mt-2">{{ number_format($summary['total_predicted_demand']) }} <span class="text-xs font-normal text-emerald-600">unit</span></p>
            <p class="text-xs text-emerald-700 mt-1">Estimasi keluar bulan depan (SMA)</p>
        </div>
    </div>

    <!-- Chart Visualization Section -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-200">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h3 class="font-bold text-gray-800 text-base">Grafik Perbandingan Stok Akhir vs ROP vs Proyeksi Moving Average</h3>
                <p class="text-xs text-gray-400">Visualisasi 10 barang teratas untuk mendeteksi potensi kelangkaan barang lebih dini.</p>
            </div>
        </div>
        <div class="relative w-full h-[320px]">
            <canvas id="ropChart"></canvas>
        </div>
    </div>

    <!-- Data Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="p-5 border-b border-gray-100 flex items-center justify-between">
            <h3 class="font-bold text-gray-800">Tabel Perhitungan Detail ROP & Moving Average per Barang</h3>
            <span class="text-xs text-gray-400">Lead Time Default: 7 Hari</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs divide-y divide-gray-200">
                <thead class="bg-slate-50 text-slate-700 font-bold uppercase tracking-wider">
                    <tr>
                        <th class="px-4 py-3.5">Kode / Barang</th>
                        <th class="px-4 py-3.5">Kategori</th>
                        <th class="px-4 py-3.5 text-center">Stok Akhir</th>
                        <th class="px-4 py-3.5 text-center">Rata² Penggunaan/Hari ($d$)</th>
                        <th class="px-4 py-3.5 text-center">Lead Time ($L$)</th>
                        <th class="px-4 py-3.5 text-center">Safety Stock ($SS$)</th>
                        <th class="px-4 py-3.5 text-center bg-amber-50 text-amber-900">Batas ROP</th>
                        <th class="px-4 py-3.5 text-center bg-emerald-50 text-emerald-900">Proyeksi SMA (Bln Depan)</th>
                        <th class="px-4 py-3.5 text-center">Status Stok</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 font-medium text-gray-700">
                    @forelse($predictions as $item)
                        @php
                            $b = $item['barang'];
                            $rop = $item['rop'];
                            $sma = $item['sma'];
                        @endphp
                        <tr class="hover:bg-gray-50/80 transition">
                            <td class="px-4 py-3">
                                <a href="{{ route('master.barang.show', $b->id) }}" class="font-bold text-sky-700 hover:underline block">
                                    {{ $b->nama_barang }}
                                </a>
                                <span class="font-mono text-[10px] text-gray-400">{{ $b->kode_barang }}</span>
                            </td>
                            <td class="px-4 py-3 text-gray-500">{{ $b->kategori->nama_kategori ?? '-' }}</td>
                            <td class="px-4 py-3 text-center font-bold text-slate-900 text-sm">
                                {{ number_format($b->stok_akhir) }} <span class="text-[10px] font-normal text-gray-400">{{ $b->satuan->nama_satuan ?? '' }}</span>
                            </td>
                            <td class="px-4 py-3 text-center text-gray-600">{{ $rop['daily_demand'] }} / hari</td>
                            <td class="px-4 py-3 text-center text-gray-600">{{ $rop['lead_time'] }} hari</td>
                            <td class="px-4 py-3 text-center text-gray-600">{{ number_format($rop['safety_stock']) }}</td>
                            <td class="px-4 py-3 text-center font-black bg-amber-50/50 text-amber-900 text-sm">
                                {{ number_format($rop['rop']) }}
                            </td>
                            <td class="px-4 py-3 text-center font-bold bg-emerald-50/50 text-emerald-900 text-sm">
                                {{ number_format($sma['predicted_demand']) }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                @if(str_contains($rop['status'], 'Bahaya'))
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-red-100 text-red-800">
                                        &bull; {{ $rop['status'] }}
                                    </span>
                                @elseif(str_contains($rop['status'], 'Waspada'))
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">
                                        &bull; {{ $rop['status'] }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                        &bull; {{ $rop['status'] }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-8 text-center text-gray-400">
                                Tidak ada data barang yang dapat dihitung.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('ropChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($chartLabels) !!},
            datasets: [
                {
                    label: 'Stok Akhir Saat Ini',
                    data: {!! json_encode($chartStokAkhir) !!},
                    backgroundColor: 'rgba(15, 76, 129, 0.85)',
                    borderRadius: 6
                },
                {
                    label: 'Batas ROP (Reorder Point)',
                    data: {!! json_encode($chartRop) !!},
                    backgroundColor: 'rgba(245, 158, 11, 0.85)',
                    borderRadius: 6
                },
                {
                    label: 'Proyeksi SMA Bulan Depan',
                    data: {!! json_encode($chartMovingAvg) !!},
                    backgroundColor: 'rgba(16, 185, 129, 0.85)',
                    borderRadius: 6
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'top' },
                tooltip: { mode: 'index', intersect: false }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
});
</script>
@endsection
