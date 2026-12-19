@extends('layouts.app')

@section('title', 'Audit Trail / Log Aktivitas System')
@section('page-title', 'Audit Trail / Log Aktivitas System')

@section('content')
<div class="space-y-6">

    <!-- Header Banner -->
    <div class="bg-slate-900 rounded-2xl p-6 text-white shadow-xl flex flex-col md:flex-row items-center justify-between gap-4">
        <div>
            <span class="bg-cyan-400 text-slate-900 text-xs font-black uppercase px-2.5 py-1 rounded-md tracking-wider">Keamanan & Auditing</span>
            <h2 class="text-2xl font-bold mt-2">Audit Trail / Activity Log</h2>
            <p class="text-slate-300 text-sm mt-1">Mencatat seluruh rekam jejak aktivitas perubahan data pengguna untuk pengujian keandalan sistem pada BAB IV Skripsi.</p>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-200">
        <form method="GET" action="{{ route('admin.activity-logs.index') }}" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-3">
            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">Cari Keterangan / IP</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kata kunci..." class="w-full text-xs border-gray-300 rounded-xl focus:ring-sky-500 focus:border-sky-500">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">Aksi</label>
                <select name="action" class="w-full text-xs border-gray-300 rounded-xl focus:ring-sky-500 focus:border-sky-500">
                    <option value="">Semua Aksi</option>
                    @foreach($actions as $act)
                        <option value="{{ $act }}" {{ request('action') == $act ? 'selected' : '' }}>{{ $act }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">Modul</label>
                <select name="module" class="w-full text-xs border-gray-300 rounded-xl focus:ring-sky-500 focus:border-sky-500">
                    <option value="">Semua Modul</option>
                    @foreach($modules as $mod)
                        <option value="{{ $mod }}" {{ request('module') == $mod ? 'selected' : '' }}>{{ $mod }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-500 mb-1">Dari Tanggal</label>
                <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}" class="w-full text-xs border-gray-300 rounded-xl focus:ring-sky-500 focus:border-sky-500">
            </div>

            <div class="flex items-end gap-2">
                <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-semibold py-2 px-4 rounded-xl text-xs transition">
                    Filter
                </button>
                <a href="{{ route('admin.activity-logs.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2 px-3 rounded-xl text-xs transition">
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
                        <th class="px-4 py-3.5">Waktu</th>
                        <th class="px-4 py-3.5">Pengguna</th>
                        <th class="px-4 py-3.5 text-center">Aksi</th>
                        <th class="px-4 py-3.5">Modul</th>
                        <th class="px-4 py-3.5">Deskripsi Aktivitas</th>
                        <th class="px-4 py-3.5">IP Address</th>
                        <th class="px-4 py-3.5 text-center">Detail</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 font-medium text-gray-700">
                    @forelse($logs as $log)
                        <tr class="hover:bg-gray-50/80 transition">
                            <td class="px-4 py-3 whitespace-nowrap text-gray-500">
                                {{ $log->created_at->format('d/m/Y H:i:s') }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="font-bold text-slate-800 block">{{ $log->user->name ?? 'System' }}</span>
                                <span class="text-[10px] text-gray-400 capitalize">{{ str_replace('_', ' ', $log->user->role ?? '-') }}</span>
                            </td>
                            <td class="px-4 py-3 text-center whitespace-nowrap">
                                @if($log->action === 'CREATE')
                                    <span class="px-2 py-0.5 rounded-full font-black text-[10px] bg-emerald-100 text-emerald-800">CREATE</span>
                                @elseif($log->action === 'UPDATE')
                                    <span class="px-2 py-0.5 rounded-full font-black text-[10px] bg-blue-100 text-blue-800">UPDATE</span>
                                @elseif($log->action === 'DELETE')
                                    <span class="px-2 py-0.5 rounded-full font-black text-[10px] bg-red-100 text-red-800">DELETE</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full font-black text-[10px] bg-gray-100 text-gray-800">{{ $log->action }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 font-semibold text-slate-700">{{ $log->module }}</td>
                            <td class="px-4 py-3 text-gray-800">{{ $log->description }}</td>
                            <td class="px-4 py-3 font-mono text-[11px] text-gray-500">{{ $log->ip_address ?? '-' }}</td>
                            <td class="px-4 py-3 text-center whitespace-nowrap">
                                <a href="{{ route('admin.activity-logs.show', $log->id) }}" class="text-sky-600 hover:text-sky-800 font-bold hover:underline">
                                    Inspeksi &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-400">
                                Belum ada log aktivitas yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-gray-100">
            {{ $logs->links() }}
        </div>
    </div>
</div>
@endsection
