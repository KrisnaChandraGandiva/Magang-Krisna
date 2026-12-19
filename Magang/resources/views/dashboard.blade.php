@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="space-y-6">

    {{-- HEADER & DIVISION SWITCHER --}}
    <div class="bg-gradient-to-r from-blue-900 via-indigo-900 to-slate-900 rounded-2xl p-6 text-white shadow-lg flex flex-wrap items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold uppercase tracking-wider bg-amber-400 text-slate-900">
                    {{ auth()->user()->formatted_role }}
                </span>
                @if($selectedDivision)
                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-500/30 text-blue-200 border border-blue-400/30">
                    Filter: {{ $selectedDivision->name }}
                </span>
                @endif
            </div>
            <h2 class="text-2xl font-bold">Selamat Datang, {{ auth()->user()->name }}</h2>
            <p class="text-blue-200 text-sm mt-0.5">
                @if(auth()->user()->isAdminUtama())
                    @if($selectedDivision)
                        Menampilkan ringkasan data inventaris untuk <strong>Divisi {{ $selectedDivision->name }}</strong>.
                    @else
                        Menampilkan ringkasan data inventaris seluruh bidang Dinas Perhubungan.
                    @endif
                @else
                    Sistem Manajemen Inventaris & Mutasi Barang Dinas Perhubungan Kota Banjarmasin.
                @endif
            </p>
        </div>

        @if(auth()->user()->isAdminUtama() && $divisions->count() > 0)
        <form method="GET" action="{{ route('dashboard') }}" class="flex items-center gap-2 bg-white/10 backdrop-blur-md p-2 rounded-xl border border-white/20">
            <label for="dash_div" class="text-xs text-blue-200 font-medium whitespace-nowrap pl-2">Filter Bidang:</label>
            <select id="dash_div" name="division_id" onchange="this.form.submit()"
                    class="bg-slate-900/80 text-white text-xs font-semibold rounded-lg px-3 py-2 border border-white/20 focus:outline-none focus:ring-2 focus:ring-amber-400">
                <option value="">Semua Divisi (Global)</option>
                @foreach($divisions as $d)
                    <option value="{{ $d->id }}" {{ request('division_id') == $d->id ? 'selected' : '' }}>
                        {{ $d->name }} ({{ $d->code }})
                    </option>
                @endforeach
            </select>
            @if(request('division_id'))
            <a href="{{ route('dashboard') }}" class="p-1.5 hover:bg-white/20 rounded-lg text-white" title="Reset filter">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </a>
            @endif
        </form>
        @endif
    </div>

    {{-- ACTION BANNERS (PENDING APPROVALS & REQUESTS) --}}
    @if($pendingApprovalsCount > 0 || $pendingRequestsCount > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @if($pendingApprovalsCount > 0)
        <div class="bg-amber-50 border border-amber-300 rounded-xl p-4 flex items-center justify-between shadow-sm">
            <div class="flex items-center gap-3">
                <div class="p-2.5 bg-amber-100 rounded-xl text-amber-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                </div>
                <div>
                    <h4 class="font-bold text-amber-900 text-sm">Persetujuan Akun Menunggu</h4>
                    <p class="text-xs text-amber-700 mt-0.5">Ada <strong>{{ $pendingApprovalsCount }} akun</strong> pendaftar baru yang perlu diverifikasi.</p>
                </div>
            </div>
            <a href="{{ route('admin.approvals.index') }}" class="px-3.5 py-2 bg-amber-600 hover:bg-amber-700 text-white rounded-lg text-xs font-bold transition shadow-sm">
                Proses Sekarang
            </a>
        </div>
        @endif

        @if($pendingRequestsCount > 0)
        <div class="bg-blue-50 border border-blue-300 rounded-xl p-4 flex items-center justify-between shadow-sm">
            <div class="flex items-center gap-3">
                <div class="p-2.5 bg-blue-100 rounded-xl text-blue-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                </div>
                <div>
                    <h4 class="font-bold text-blue-900 text-sm">Permintaan Barang Antar Divisi</h4>
                    <p class="text-xs text-blue-700 mt-0.5">Ada <strong>{{ $pendingRequestsCount }} permohonan</strong> barang masuk/keluar yang menunggu tanggapan.</p>
                </div>
            </div>
            <a href="{{ route('requests.index', ['status' => 'Menunggu']) }}" class="px-3.5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-bold transition shadow-sm">
                Lihat Permintaan
            </a>
        </div>
        @endif
    </div>
    @endif

    {{-- STAT CARDS --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        {{-- Total Jenis Barang --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 flex items-center gap-4">
            <div class="rounded-xl p-3" style="background:#eff6ff">
                <svg class="w-7 h-7" style="color:#1d4ed8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">Total Jenis Barang</p>
                <p class="text-3xl font-bold text-gray-800">{{ number_format($totalJenisBarang) }}</p>
            </div>
        </div>
        {{-- Total Nilai Stok --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 flex items-center gap-4">
            <div class="rounded-xl p-3" style="background:#f0fdf4">
                <svg class="w-7 h-7" style="color:#16a34a" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">Total Nilai Stok</p>
                <p class="text-2xl font-bold text-gray-800">Rp {{ number_format($totalNilaiStok, 0, ',', '.') }}</p>
            </div>
        </div>
        {{-- Stok di Bawah Minimum --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 flex items-center gap-4 {{ $totalBawahStokMin > 0 ? 'border-l-4 border-l-orange-400' : '' }}">
            <div class="rounded-xl p-3" style="background:#fff7ed">
                <svg class="w-7 h-7" style="color:#ea580c" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">Di Bawah Stok Min</p>
                <p class="text-3xl font-bold {{ $totalBawahStokMin > 0 ? 'text-orange-600' : 'text-gray-800' }}">{{ $totalBawahStokMin }}</p>
            </div>
        </div>
        {{-- Mendekati Expired --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 flex items-center gap-4 {{ ($totalMendekatiExpired + $totalExpired) > 0 ? 'border-l-4 border-l-red-400' : '' }}">
            <div class="rounded-xl p-3" style="background:#fef2f2">
                <svg class="w-7 h-7" style="color:#dc2626" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-medium">Mendekati Expired</p>
                <p class="text-3xl font-bold {{ ($totalMendekatiExpired + $totalExpired) > 0 ? 'text-red-600' : 'text-gray-800' }}">{{ $totalMendekatiExpired + $totalExpired }}</p>
            </div>
        </div>
    </div>

    {{-- DIVISION CARDS (FOR ADMIN UTAMA) --}}
    @if(auth()->user()->isAdminUtama() && !request('division_id') && $divisions->count() > 0)
    <div class="space-y-3">
        <h3 class="text-base font-bold text-gray-800 flex items-center gap-2">
            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
            Ikhtisar Inventaris per Bidang / Divisi
        </h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($divisions as $div)
            <div class="bg-white rounded-xl border border-gray-200 p-4 hover:shadow-md transition">
                <div class="flex items-start justify-between">
                    <div>
                        <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-blue-100 text-blue-800 mb-1">
                            {{ $div->code }}
                        </span>
                        <h4 class="font-bold text-gray-900 text-sm">{{ $div->name }}</h4>
                    </div>
                    <span class="text-xs font-bold text-blue-600 bg-blue-50 px-2 py-1 rounded-lg">
                        {{ $div->barangs_count }} Barang
                    </span>
                </div>
                <p class="text-xs text-gray-500 mt-2 line-clamp-1">{{ $div->description ?: 'Tidak ada deskripsi' }}</p>
                <div class="mt-3 pt-3 border-t border-gray-100 flex items-center justify-between">
                    <a href="{{ route('dashboard', ['division_id' => $div->id]) }}" class="text-xs text-blue-600 hover:text-blue-800 font-semibold inline-flex items-center gap-1">
                        Filter Dashboard
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                    <a href="{{ route('master.barang.index', ['division_id' => $div->id]) }}" class="text-xs text-gray-400 hover:text-gray-600 font-medium">
                        Lihat Data
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- ALERT PANELS --}}
    @if($barangBawahStokMin->count() > 0)
    <div class="bg-orange-50 border border-orange-200 rounded-xl p-4">
        <div class="flex items-center gap-2 mb-3">
            <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            <h3 class="font-semibold text-orange-800 text-sm">Peringatan Stok Minimum — {{ $barangBawahStokMin->count() }} barang perlu reorder</h3>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2">
            @foreach($barangBawahStokMin->take(6) as $brg)
            <div class="bg-white rounded-lg px-3 py-2 flex items-center justify-between text-sm border border-orange-100">
                <div>
                    <p class="font-medium text-gray-800">{{ $brg->nama_barang }}</p>
                    <p class="text-xs text-gray-500">{{ $brg->kode_barang }} {{ $brg->division ? '• ' . $brg->division->name : '' }}</p>
                </div>
                <div class="text-right">
                    <span class="font-bold text-orange-600">{{ $brg->stok_akhir }}</span>
                    <span class="text-gray-400">/{{ $brg->stok_minimum }} {{ $brg->satuan->nama_satuan ?? '' }}</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    @if($barangMendekatiExpired->count() > 0)
    <div class="bg-red-50 border border-red-200 rounded-xl p-4">
        <div class="flex items-center gap-2 mb-3">
            <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            <h3 class="font-semibold text-red-800 text-sm">Peringatan Kedaluwarsa — {{ $barangMendekatiExpired->count() }} barang</h3>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2">
            @foreach($barangMendekatiExpired as $brg)
            <div class="bg-white rounded-lg px-3 py-2 flex items-center justify-between text-sm border border-red-100">
                <div>
                    <p class="font-medium text-gray-800">{{ $brg->nama_barang }}</p>
                    <p class="text-xs text-gray-500">{{ $brg->kode_barang }} {{ $brg->division ? '• ' . $brg->division->name : '' }}</p>
                </div>
                <span class="text-xs font-semibold px-2 py-1 rounded-full {{ now()->gt($brg->tanggal_expired) ? 'bg-red-100 text-red-700' : 'bg-yellow-100 text-yellow-700' }}">
                    {{ now()->gt($brg->tanggal_expired) ? 'EXPIRED' : \Carbon\Carbon::parse($brg->tanggal_expired)->diffForHumans() }}
                </span>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- CHARTS --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        {{-- Stok Masuk vs Keluar --}}
        <div class="lg:col-span-2 bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <h3 class="font-semibold text-gray-800 mb-4">Stok Masuk vs Keluar (6 Bulan Terakhir)</h3>
            <canvas id="stokChart" height="100"></canvas>
        </div>
        {{-- Barang per Kategori --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center justify-between gap-3 mb-4">
                <h3 class="font-semibold text-gray-800">Barang per Kategori</h3>
                <a href="{{ route('master.kategori.create') }}" class="inline-flex items-center gap-2 bg-blue-700 hover:bg-blue-800 text-white text-xs font-medium px-3 py-2 rounded-lg transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Tambah Kategori
                </a>
            </div>
            <canvas id="kategoriChart"></canvas>
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
const stokCtx = document.getElementById('stokChart').getContext('2d');
new Chart(stokCtx, {
    type: 'bar',
    data: {
        labels: @json($labelBulan),
        datasets: [
            {
                label: 'Stok Masuk',
                data: @json($masukPerBulan),
                backgroundColor: 'rgba(29,78,216,0.75)',
                borderRadius: 6,
            },
            {
                label: 'Stok Keluar',
                data: @json($keluarPerBulan),
                backgroundColor: 'rgba(239,68,68,0.75)',
                borderRadius: 6,
            }
        ]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'top' } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});

const kategoriCtx = document.getElementById('kategoriChart').getContext('2d');
new Chart(kategoriCtx, {
    type: 'doughnut',
    data: {
        labels: @json($kategoriData->pluck('nama_kategori')),
        datasets: [{
            data: @json($kategoriData->pluck('barangs_count')),
            backgroundColor: ['#1d4ed8','#16a34a','#ea580c','#dc2626','#7c3aed','#0891b2','#d97706'],
            borderWidth: 2,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom', labels: { font: { size: 11 } } } }
    }
});
</script>
@endsection
