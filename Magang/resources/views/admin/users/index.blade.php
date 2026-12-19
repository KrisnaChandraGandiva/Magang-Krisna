@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('page-title', 'Manajemen Pengguna')

@section('content')
<div class="space-y-5">

    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-gray-500 text-sm">
                {{ $isAdmin ? 'Daftar seluruh pengguna (dikelompokkan per divisi)' : 'Daftar pengguna di divisi Anda' }}
            </p>
        </div>
        <a href="{{ route('admin.users.create') }}"
            class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Pengguna
        </a>
    </div>

    {{-- Filter --}}
    <form method="GET" class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-40">
            <label class="block text-xs text-gray-500 mb-1">Cari Pengguna</label>
            <input name="search" value="{{ $filters['search'] ?? '' }}" type="text" placeholder="Nama, email, NIP…"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-400 focus:border-transparent">
        </div>
        @if($isAdmin)
        <div class="min-w-48">
            <label class="block text-xs text-gray-500 mb-1">Filter Divisi</label>
            <select name="division_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                <option value="">Semua Divisi</option>
                @foreach($divisions as $div)
                    <option value="{{ $div->id }}" {{ ($filters['division_id'] ?? '') == $div->id ? 'selected' : '' }}>
                        {{ $div->name }}
                    </option>
                @endforeach
            </select>
        </div>
        @endif
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">Cari</button>
        <a href="{{ route('admin.users.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-semibold transition">Reset</a>
    </form>

    {{-- Grouped Users --}}
    @forelse($groupedByDivision as $key => $group)
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden" x-data="{ open: true }">
        {{-- Group Header --}}
        <button type="button" @click="open = !open"
            class="w-full flex items-center justify-between px-5 py-3.5 bg-gradient-to-r from-slate-800 to-blue-900 text-white hover:from-slate-700 hover:to-blue-800 transition">
            <div class="flex items-center gap-3">
                <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
                <span class="font-semibold">{{ $group['label'] }}</span>
                <span class="text-xs bg-white/20 text-white px-2 py-0.5 rounded-full">{{ $group['users']->count() }} pengguna</span>
            </div>
            <svg class="w-4 h-4 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </button>

        {{-- Users Table --}}
        <div x-show="open" x-transition>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm" style="min-width:auto">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="px-4 py-3 text-left font-semibold text-gray-600 text-xs uppercase tracking-wide w-8">#</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-600 text-xs uppercase tracking-wide">Pengguna</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-600 text-xs uppercase tracking-wide">Role</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-600 text-xs uppercase tracking-wide">Divisi</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-600 text-xs uppercase tracking-wide">Status</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-600 text-xs uppercase tracking-wide">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($group['users'] as $index => $user)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3 text-gray-400">{{ $loop->iteration }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    @if($user->profile_photo)
                                        <img src="{{ asset('storage/'.$user->profile_photo) }}" class="w-8 h-8 rounded-full object-cover shrink-0">
                                    @else
                                        <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-white font-bold text-xs shrink-0">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-medium text-gray-900">{{ $user->name }}</p>
                                        <p class="text-xs text-gray-400">{{ $user->email }}</p>
                                        @if($user->nip)<p class="text-xs text-gray-400">NIP: {{ $user->nip }}</p>@endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-block px-2 py-0.5 rounded-full text-xs font-semibold
                                    {{ $user->isAdminUtama() ? 'bg-red-100 text-red-700' : ($user->isPengelola() ? 'bg-purple-100 text-purple-700' : ($user->isPimpinan() ? 'bg-blue-100 text-blue-700' : 'bg-green-100 text-green-700')) }}">
                                    {{ $user->roleRelation?->name ?? ucfirst(str_replace('_', ' ', $user->role)) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-gray-600 text-xs">{{ $user->division?->name ?? ($user->isAdminUtama() ? 'Global' : '-') }}</td>
                            <td class="px-4 py-3">
                                @if($user->status === 'pending' && (! $user->division || $user->division->is_active))
                                    <span class="inline-block px-2 py-0.5 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">Menunggu</span>
                                @elseif($user->status === 'rejected')
                                    <span class="inline-block px-2 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-700">Ditolak</span>
                                @elseif($user->division && ! $user->division->is_active)
                                    <span class="inline-block px-2 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">Divisi Nonaktif</span>
                                @elseif(! $user->is_active)
                                    <span class="inline-block px-2 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">Nonaktif</span>
                                @else
                                    <span class="inline-block px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-700">Aktif</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.users.edit', $user) }}"
                                        class="inline-flex items-center gap-1 text-xs text-blue-600 hover:text-blue-800 font-medium transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        Edit
                                    </a>
                                    @if($user->id !== auth()->id())
                                    <form action="{{ route('admin.users.toggle_active', $user) }}" method="POST">
                                        @csrf
                                        @if($user->status === 'approved' && (! $user->division || $user->division->is_active))
                                            <button type="submit" class="text-xs {{ $user->is_active ? 'text-orange-500 hover:text-orange-700' : 'text-green-600 hover:text-green-800' }} font-medium transition">
                                                {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        @elseif($user->status === 'approved' && $user->division && ! $user->division->is_active)
                                            <span class="text-xs text-gray-400">Divisi Nonaktif</span>
                                        @else
                                            <span class="text-xs text-gray-400">Belum disetujui</span>
                                        @endif
                                    </form>
                                    @endif
                                    @if(auth()->user()->isAdminUtama() && $user->id !== auth()->id())
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                        data-confirm-title="Hapus pengguna?"
                                        data-confirm-message="Hapus pengguna {{ $user->name }}? Tindakan ini tidak bisa dibatalkan."
                                        data-confirm-label="Hapus"
                                        data-confirm-tone="danger">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-xs text-red-500 hover:text-red-700 font-medium transition">Hapus</button>
                                    </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @empty
    <div class="text-center py-12 text-gray-400">
        <svg class="w-12 h-12 mx-auto mb-3 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
        </svg>
        <p class="font-medium">Tidak ada pengguna yang sesuai</p>
    </div>
    @endforelse

</div>
@endsection
