<!DOCTYPE html>
<html lang="id" class="h-full bg-gray-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistem Informasi Manajemen Stok Barang - Dinas Perhubungan Kota Banjarmasin Bidang Lalu Lintas">
    <title>@yield('title', 'Dashboard') - SIM Stok Dishub Banjarmasin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        dishub: { DEFAULT: '#0f4c81', dark: '#0a3560', light: '#1a6bb5' }
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .sidebar-link {
            display:flex;
            align-items:center;
            gap:0.75rem;
            padding:0.625rem 1rem;
            border-radius:0.75rem;
            color:#dfeaf8;
            transition:all 0.2s ease;
            font-size:0.875rem;
            font-weight:600;
        }
        .sidebar-link:hover {
            background:rgba(255, 255, 255, 0.08);
            color:#ffffff;
            transform:translateX(2px);
        }
        .sidebar-link.active {
            background:linear-gradient(90deg, rgba(244, 185, 66, 0.22), rgba(26, 107, 181, 0.32));
            color:#ffffff;
            box-shadow:inset 0 0 0 1px rgba(244, 185, 66, 0.35);
        }
        .sidebar-section {
            font-size:0.62rem;
            font-weight:800;
            color:#f4c75d;
            text-transform:uppercase;
            letter-spacing:0.12em;
            padding:0 1rem;
            margin-bottom:0.5rem;
            margin-top:1.25rem;
        }
        .dishub-sidebar {
            background:linear-gradient(180deg, #0a2341 0%, #0f3f6f 42%, #0d2f58 100%);
        }
        .dishub-accent {
            background:linear-gradient(135deg, #f4c75d 0%, #e0a73a 100%);
        }
        .dishub-soft-text { color:#cfe1f5; }
        .dishub-subtle-text { color:#9fbddc; }
        .sortable-header {
            display:inline-flex;
            align-items:center;
            gap:0.35rem;
            cursor:pointer;
            user-select:none;
        }
        .sortable-header:hover { color:#1d4ed8; }
        .sort-arrows {
            display:inline-flex;
            flex-direction:column;
            line-height:0.55;
            font-size:0.65rem;
            color:#94a3b8;
        }
        .sort-arrows .active { color:#1d4ed8; }
        table {
            width:100%;
            min-width:760px;
            table-layout:fixed;
        }
        table th,
        table td {
            vertical-align:middle;
            overflow-wrap:anywhere;
            word-break:normal;
        }
        table th {
            height:3.25rem;
        }
        table td {
            min-height:3.5rem;
        }
        table td .sortable-header {
            width:100%;
            justify-content:inherit;
            text-align:inherit;
            white-space:normal;
        }
        .report-filter-form > div,
        .report-filter-form select,
        .report-filter-form input,
        .report-filter-form details {
            min-width:0;
        }
        .report-filter-form label {
            white-space:nowrap;
        }
    </style>
    @yield('styles')
</head>
<body class="h-full" x-data="{ sidebarOpen: true }">
<div class="flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <aside class="dishub-sidebar flex flex-col min-h-screen shrink-0 transition-all duration-300 overflow-hidden" :style="sidebarOpen ? 'width:256px' : 'width:0px'">
        <!-- Logo -->
        <div class="flex items-center gap-3 px-5 py-5 border-b border-white/10 whitespace-nowrap">
            <img src="{{ asset('images/Kota_Banjarmasin.webp') }}" alt="Logo Kota Banjarmasin Kayuh Baimbai" class="w-11 h-11 object-contain rounded-lg shrink-0 shadow-md bg-white">
            <div>
                <p class="text-white font-bold text-sm leading-tight">Kayuh Baimbai</p>
                <p class="dishub-subtle-text text-xs">Dishub Banjarmasin</p>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 py-4 px-3 overflow-y-auto space-y-1" style="min-width:220px">
            <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span>Dashboard</span>
            </a>

            @if(auth()->user()->hasPermission('barang.view'))
            <p class="sidebar-section">Master Data</p>
            <a href="{{ route('master.barang.index') }}" class="sidebar-link {{ request()->routeIs('master.barang.*') ? 'active' : '' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                <span>Data Barang</span>
            </a>
            <a href="{{ route('scan.index') }}" class="sidebar-link {{ request()->routeIs('scan.*') ? 'active' : '' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7V5a2 2 0 012-2h2m10 0h2a2 2 0 012 2v2m0 10v2a2 2 0 01-2 2h-2M7 21H5a2 2 0 01-2-2v-2m4-5h10M7 9h2m6 6h2"/></svg>
                <span>Scan QR / Barcode</span>
            </a>
            @if(auth()->user()->isAdminUtama() || auth()->user()->isPengelola())
            <a href="{{ route('master.kategori.index') }}" class="sidebar-link {{ request()->routeIs('master.kategori.*') ? 'active' : '' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                <span>Kategori Barang</span>
            </a>
            <a href="{{ route('master.satuan.index') }}" class="sidebar-link {{ request()->routeIs('master.satuan.*') ? 'active' : '' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                <span>Satuan (UOM)</span>
            </a>
            <a href="{{ route('master.supplier.index') }}" class="sidebar-link {{ request()->routeIs('master.supplier.*') ? 'active' : '' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                <span>Supplier/Rekanan</span>
            </a>
            <a href="{{ route('master.lokasi.index') }}" class="sidebar-link {{ request()->routeIs('master.lokasi.*') ? 'active' : '' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span>Lokasi Gudang</span>
            </a>
            @endif
            @endif

            @if(auth()->user()->hasPermission('stok.masuk') || auth()->user()->hasPermission('stok.keluar') || auth()->user()->hasPermission('pemeliharaan.manage'))
            <p class="sidebar-section">Transaksi Stok</p>
            @if(auth()->user()->hasPermission('stok.masuk'))
            <a href="{{ route('transaksi.masuk.index') }}" class="sidebar-link {{ request()->routeIs('transaksi.masuk.*') ? 'active' : '' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/></svg>
                <span>Stok Masuk</span>
            </a>
            @endif
            @if(auth()->user()->hasPermission('stok.keluar'))
            <a href="{{ route('transaksi.keluar.index') }}" class="sidebar-link {{ request()->routeIs('transaksi.keluar.*') ? 'active' : '' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                <span>Stok Keluar</span>
            </a>
            @endif
            @if(auth()->user()->hasPermission('pemeliharaan.manage'))
            <a href="{{ route('pemeliharaan.index') }}" class="sidebar-link {{ request()->routeIs('pemeliharaan.*') ? 'active' : '' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span>Pemeliharaan</span>
            </a>
            @endif
            @endif

            @if(auth()->user()->hasPermission('request.view') || auth()->user()->hasPermission('barang.transfer'))
            <p class="sidebar-section">Inter-Divisi</p>
            @if(auth()->user()->hasPermission('request.view'))
            <a href="{{ route('requests.index') }}" class="sidebar-link {{ request()->routeIs('requests.*') ? 'active' : '' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                <span>Permintaan Barang</span>
            </a>
            @endif
            @if(auth()->user()->isAdminUtama() || auth()->user()->hasPermission('barang.transfer'))
            <a href="{{ route('transfers.index') }}" class="sidebar-link {{ request()->routeIs('transfers.*') ? 'active' : '' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                <span>Transfer Barang</span>
            </a>
            @endif
            @endif

            @if(auth()->user()->hasPermission('user.view') || auth()->user()->hasPermission('account_approval.manage') || auth()->user()->isAdminUtama())
            <p class="sidebar-section">Administrasi</p>
            @if(auth()->user()->hasPermission('user.view'))
            <a href="{{ route('admin.users.index') }}" class="sidebar-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                <span>Manajemen Pengguna</span>
            </a>
            @endif
            @if(auth()->user()->hasPermission('account_approval.manage'))
            <a href="{{ route('admin.approvals.index') }}" class="sidebar-link {{ request()->routeIs('admin.approvals.*') ? 'active' : '' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                <span>Persetujuan Akun</span>
            </a>
            @endif
            @if(auth()->user()->isAdminUtama())
            <a href="{{ route('admin.divisions.index') }}" class="sidebar-link {{ request()->routeIs('admin.divisions.*') ? 'active' : '' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                <span>Kelola Divisi</span>
            </a>
            <a href="{{ route('admin.roles.index') }}" class="sidebar-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
                <span>Role & Hak Akses</span>
            </a>
            <a href="{{ route('admin.activity_logs.index') }}" class="sidebar-link {{ request()->routeIs('admin.activity_logs.*') ? 'active' : '' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>Log Aktivitas</span>
            </a>
            @endif
            @endif

            @if(auth()->user()->hasPermission('laporan.view'))
            <p class="sidebar-section">Laporan</p>
            <a href="{{ route('laporan.index') }}" class="sidebar-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Laporan & Ekspor</span>
            </a>
            @endif
        </nav>

        <!-- User Info -->
        <div class="border-t border-white/10 p-4" style="min-width:220px">
            <div class="flex items-center gap-3">
                <a href="{{ route('profile.edit') }}" class="shrink-0" title="Edit profil">
                    @if(auth()->user()->profile_photo)
                        <img src="{{ asset('storage/' . auth()->user()->profile_photo) }}" alt="Foto profil {{ auth()->user()->name }}" class="h-9 w-9 rounded-full object-cover border border-white/30">
                    @else
                        <div class="dishub-accent w-9 h-9 rounded-full flex items-center justify-center text-slate-900 font-bold text-sm shadow-sm">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    @endif
                </a>
                <a href="{{ route('profile.edit') }}" class="flex-1 min-w-0" title="Edit profil">
                    <p class="text-white text-sm font-semibold truncate">{{ auth()->user()->name }}</p>
                    <div class="flex items-center gap-1.5 flex-wrap mt-0.5">
                        <span class="inline-block text-[10px] uppercase font-bold px-1.5 py-0.2 rounded bg-white/10 text-amber-300">
                            {{ auth()->user()->roleRelation ? auth()->user()->roleRelation->name : ucfirst(str_replace('_', ' ', auth()->user()->role)) }}
                        </span>
                        @if(auth()->user()->division)
                        <span class="text-[10px] text-blue-200 truncate">
                            {{ auth()->user()->division->code }}
                        </span>
                        @else
                        <span class="text-[10px] text-blue-200">
                            Global
                        </span>
                        @endif
                    </div>
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="hover:text-white transition-colors dishub-subtle-text" title="Logout">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <!-- Top Bar -->
        <header class="bg-white border-b border-gray-200 px-6 py-3.5 flex items-center justify-between shrink-0 shadow-sm" x-data="headerNotifications()">
            <div class="flex items-center gap-4">
                <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 hover:text-gray-700 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <div>
                    <h1 class="text-lg font-semibold text-gray-800">@yield('page-title', 'Dashboard')</h1>
                    <p class="text-xs text-gray-500 flex items-center gap-1.5 flex-wrap">
                        <span>Dinas Perhubungan Kota Banjarmasin</span>
                        <span class="text-gray-300">&bull;</span>
                        <span class="font-semibold text-blue-700 bg-blue-50 px-2 py-0.5 rounded text-[11px] border border-blue-100">
                            {{ auth()->user()->division?->name ?? (auth()->user()->isAdminUtama() ? 'Semua Bidang (Admin Utama)' : 'Global') }}
                        </span>
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <div class="hidden sm:flex items-center gap-2 text-sm text-gray-500 whitespace-nowrap">
                    <span>{{ now()->setTimezone('Asia/Makassar')->locale('id')->translatedFormat('d F Y') }}</span>
                    <span class="text-gray-300" aria-hidden="true">|</span>
                    <time id="wita-clock" class="font-mono text-xs tabular-nums" aria-label="Waktu WITA">
                        {{ now()->setTimezone('Asia/Makassar')->format('H:i:s') }} WITA
                    </time>
                </div>

                {{-- Notification Bell Dropdown --}}
                <div class="relative" @click.away="open = false">
                    <button @click="open = !open; if(open) fetchNotifications()"
                            class="relative p-2 text-gray-500 hover:text-blue-600 hover:bg-gray-100 rounded-lg transition" title="Notifikasi">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        <span x-show="totalBadge > 0" x-cloak
                              class="absolute top-1 right-1 min-w-4 h-4 px-1 bg-red-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center animate-pulse"
                              x-text="totalBadge > 9 ? '9+' : totalBadge"></span>
                    </button>

                    <div x-show="open" x-cloak
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 transform scale-95"
                         x-transition:enter-end="opacity-100 transform scale-100"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 transform scale-100"
                         x-transition:leave-end="opacity-0 transform scale-95"
                         class="absolute right-0 mt-2 w-80 sm:w-96 bg-white rounded-xl shadow-xl border border-gray-200 z-50 overflow-hidden">
                        <div class="px-4 py-3 bg-gray-50 border-b border-gray-100 flex items-center justify-between">
                            <span class="text-sm font-bold text-gray-800">Pemberitahuan Sistem</span>
                            <button @click="markAllAsRead()" x-show="unreadCount > 0" class="text-xs text-blue-600 hover:text-blue-800 font-semibold">
                                Tandai Dibaca
                            </button>
                        </div>

                        <div class="max-h-80 overflow-y-auto divide-y divide-gray-100">
                            {{-- Pending Approval Alert --}}
                            <template x-for="(registration, index) in pendingRegistrations" :key="`registration-${index}`">
                                <a href="{{ route('admin.approvals.index') }}" class="block p-3.5 bg-amber-50 hover:bg-amber-100/70 transition border-l-4 border-amber-500">
                                    <div class="flex items-start gap-2.5">
                                        <div class="w-2 h-2 rounded-full bg-amber-500 mt-1.5 shrink-0"></div>
                                        <div class="min-w-0">
                                            <p class="text-xs font-bold text-amber-900">Pendaftaran Akun Baru</p>
                                            <p class="text-xs text-amber-700 mt-0.5"><span class="font-semibold" x-text="registration.name"></span> mendaftar di Divisi <span class="font-semibold" x-text="registration.division"></span> dan memerlukan persetujuan.</p>
                                        </div>
                                    </div>
                                </a>
                            </template>

                            <template x-if="pendingRequestsCount > 0">
                                <a href="{{ route('requests.index') }}" class="block p-3.5 bg-amber-50 hover:bg-amber-100/70 transition border-l-4 border-amber-500">
                                    <div class="flex items-start gap-2.5">
                                        <div class="w-2 h-2 rounded-full bg-amber-500 mt-1.5 shrink-0"></div>
                                        <div>
                                            <p class="text-xs font-bold text-amber-900">Permintaan Barang Menunggu Persetujuan</p>
                                            <p class="text-xs text-amber-700 mt-0.5">Ada <span class="font-bold" x-text="pendingRequestsCount"></span> permintaan barang yang perlu diproses.</p>
                                        </div>
                                    </div>
                                </a>
                            </template>

                            <template x-for="item in notifications" :key="item.id">
                                <a :href="item.link || '#'" class="block p-3.5 hover:bg-gray-50 transition" :class="{'bg-blue-50/40': !item.is_read}">
                                    <div class="flex items-start gap-2.5">
                                        <div class="w-2 h-2 rounded-full mt-1.5 shrink-0" :class="item.is_read ? 'bg-gray-300' : 'bg-blue-600'"></div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-xs font-bold text-gray-800 truncate" x-text="item.title"></p>
                                            <p class="text-xs text-gray-600 mt-0.5 line-clamp-2" x-text="item.message"></p>
                                            <p class="text-[10px] text-gray-400 mt-1" x-text="item.created_at ? new Date(item.created_at).toLocaleString('id-ID') : ''"></p>
                                        </div>
                                    </div>
                                </a>
                            </template>

                            <div x-show="notifications.length === 0 && pendingRegistrations.length === 0 && pendingRequestsCount === 0" class="p-6 text-center text-xs text-gray-400">
                                Tidak ada notifikasi baru.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Flash Messages -->
        <div class="px-6 pt-4">
            @if(session('success'))
            <div class="flex items-center gap-3 bg-green-50 border border-green-200 text-green-800 rounded-lg px-4 py-3 mb-2 text-sm" x-data x-init="setTimeout(() => $el.remove(), 5000)">
                <svg class="w-5 h-5 text-green-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session('success') }}
            </div>
            @endif
            @if(session('error'))
            <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-800 rounded-lg px-4 py-3 mb-2 text-sm" x-data x-init="setTimeout(() => $el.remove(), 5000)">
                <svg class="w-5 h-5 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session('error') }}
            </div>
            @endif
        </div>

        <!-- Page Content -->
        <main class="flex-1 overflow-y-auto px-6 py-4 pb-8">
            @yield('content')
        </main>
    </div>
</div>

<x-confirmation-dialog />

<script>
function headerNotifications() {
    return {
        open: false,
        notifications: [],
        unreadCount: 0,
        pendingCount: 0,
        pendingRegistrations: [],
        pendingRequestsCount: 0,
        get totalBadge() {
            return this.unreadCount;
        },
        init() {
            this.fetchCounts();
            // Poll every 30 seconds
            setInterval(() => {
                this.fetchCounts();
            }, 30000);
        },
        fetchCounts() {
            fetch('{{ route('notifications.pending_count') }}')
                .then(r => r.json())
                .then(d => {
                    this.pendingCount = d.count || 0;
                    this.pendingRegistrations = d.registrations || [];
                    this.pendingRequestsCount = d.requests_count || 0;
                })
                .catch(() => {});

            fetch('{{ route('notifications.index') }}')
                .then(r => r.json())
                .then(d => {
                    this.unreadCount = d.unread_count || 0;
                    this.notifications = d.notifications || [];
                })
                .catch(() => {});
        },
        fetchNotifications() {
            fetch('{{ route('notifications.index') }}')
                .then(r => r.json())
                .then(d => {
                    this.notifications = d.notifications || [];
                    this.unreadCount = d.unread_count || 0;
                })
                .catch(() => {});
        },
        markAllAsRead() {
            fetch('{{ route('notifications.read') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Gagal menandai notifikasi sebagai dibaca.');
                }

                return response.json();
            })
            .then(data => {
                if (!data.success) {
                    throw new Error('Gagal menandai notifikasi sebagai dibaca.');
                }

                this.unreadCount = 0;
                this.notifications.forEach(n => n.is_read = true);
            })
            .catch(error => console.error(error));
        }
    }
}
</script>

@yield('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const clock = document.getElementById('wita-clock');
        if (clock) {
            const updateClock = () => {
                const timeParts = new Intl.DateTimeFormat('en-GB', {
                    timeZone: 'Asia/Makassar',
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hourCycle: 'h23',
                }).formatToParts(new Date());
                const values = Object.fromEntries(timeParts.map((part) => [part.type, part.value]));
                clock.textContent = `${values.hour}:${values.minute}:${values.second} WITA`;
            };

            updateClock();
            window.setInterval(updateClock, 1000);
        }

        const monthNames = {
            januari: 0, februari: 1, maret: 2, april: 3, mei: 4, juni: 5,
            juli: 6, agustus: 7, september: 8, oktober: 9, november: 10, desember: 11,
        };

        const parseValue = (value) => {
            const normalized = value.trim().toLowerCase().replace(/\s+/g, ' ');
            const dateParts = normalized.match(/^(\d{1,2}) ([a-z]+) (\d{4})$/);
            if (dateParts && monthNames[dateParts[2]] !== undefined) {
                return { type: 'date', value: new Date(Number(dateParts[3]), monthNames[dateParts[2]], Number(dateParts[1])).getTime() };
            }

            const numeric = normalized.replace(/[^0-9,-]/g, '').replace(/\./g, '').replace(',', '.');
            if (numeric && /^-?\d+(\.\d+)?$/.test(numeric)) {
                return { type: 'number', value: Number(numeric) };
            }

            return { type: 'text', value: normalized };
        };

        document.querySelectorAll('table').forEach((table) => {
            const headers = Array.from(table.querySelectorAll('thead th'));
            const body = table.querySelector('tbody');

            if (!body || headers.length === 0) {
                return;
            }

            const originalRows = Array.from(body.querySelectorAll('tr'));

            headers.forEach((header, columnIndex) => {
                const label = header.textContent.trim();
                if (!label || label === '#' || label.toLowerCase() === 'aksi') {
                    return;
                }

                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'sortable-header';
                button.innerHTML = `<span>${label}</span><span class="sort-arrows" aria-hidden="true"><span data-direction="asc">&#9650;</span><span data-direction="desc">&#9660;</span></span>`;
                button.setAttribute('aria-label', `Urutkan berdasarkan ${label}`);
                header.textContent = '';
                header.appendChild(button);

                let direction = null;
                button.addEventListener('click', () => {
                    direction = direction === null ? 'desc' : direction === 'desc' ? 'asc' : null;
                    const rows = Array.from(body.querySelectorAll('tr')).filter((row) => row.children.length > columnIndex);

                    if (direction === null) {
                        originalRows.forEach((row) => body.appendChild(row));
                    } else {
                        rows.sort((firstRow, secondRow) => {
                            const first = parseValue(firstRow.children[columnIndex].textContent);
                            const second = parseValue(secondRow.children[columnIndex].textContent);
                            const result = first.type === second.type && first.type !== 'text'
                                ? first.value - second.value
                                : String(first.value).localeCompare(String(second.value), 'id', { numeric: true, sensitivity: 'base' });

                            return direction === 'asc' ? result : -result;
                        });

                        rows.forEach((row) => body.appendChild(row));
                    }

                    headers.forEach((item) => item.querySelectorAll('.sort-arrows span').forEach((arrow) => arrow.classList.remove('active')));
                    if (direction !== null) {
                        button.querySelector(`[data-direction="${direction}"]`).classList.add('active');
                    }
                });
            });
        });
    });
</script>
</body>
</html>
