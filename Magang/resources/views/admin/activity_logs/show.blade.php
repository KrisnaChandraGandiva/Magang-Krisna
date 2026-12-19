@extends('layouts.app')

@section('title', 'Detail Audit Trail Log')
@section('page-title', 'Detail Audit Trail / Log Aktivitas')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <a href="{{ route('admin.activity-logs.index') }}" class="text-sm font-bold text-sky-700 hover:underline flex items-center gap-1">
            &larr; Kembali ke Daftar Log Aktivitas
        </a>
        <span class="text-xs text-gray-400">ID Log: #{{ $activityLog->id }}</span>
    </div>

    <!-- Info Card -->
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-200 space-y-4">
        <div class="flex items-center justify-between border-b border-gray-100 pb-4">
            <div>
                <span class="text-xs text-gray-400 font-semibold block">Waktu Aktivitas</span>
                <span class="text-base font-bold text-slate-800">{{ $activityLog->created_at->format('d F Y, H:i:s') }}</span>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider
                {{ $activityLog->action === 'CREATE' ? 'bg-emerald-100 text-emerald-800' : '' }}
                {{ $activityLog->action === 'UPDATE' ? 'bg-blue-100 text-blue-800' : '' }}
                {{ $activityLog->action === 'DELETE' ? 'bg-red-100 text-red-800' : '' }}">
                {{ $activityLog->action }}
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
            <div>
                <span class="text-gray-400 block font-semibold">User Pelaksana</span>
                <span class="font-bold text-slate-900 text-sm">{{ $activityLog->user->name ?? 'System' }}</span>
                <span class="text-gray-500 block capitalize">Role: {{ str_replace('_', ' ', $activityLog->user->role ?? '-') }}</span>
            </div>
            <div>
                <span class="text-gray-400 block font-semibold">Modul Terkait</span>
                <span class="font-bold text-slate-900 text-sm">{{ $activityLog->module }}</span>
            </div>
            <div>
                <span class="text-gray-400 block font-semibold">Informasi Perangkat</span>
                <span class="font-mono text-slate-800 block">IP: {{ $activityLog->ip_address ?? '-' }}</span>
                <span class="text-[10px] text-gray-400 block truncate" title="{{ $activityLog->user_agent }}">{{ $activityLog->user_agent }}</span>
            </div>
        </div>

        <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
            <span class="text-xs font-semibold text-gray-500 block mb-1">Deskripsi Ringkas:</span>
            <p class="text-sm font-medium text-slate-800">{{ $activityLog->description }}</p>
        </div>
    </div>

    <!-- JSON Comparison Card -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Old Values -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-200">
            <h4 class="font-bold text-xs uppercase tracking-wider text-red-600 border-b border-gray-100 pb-2 mb-3">
                Data Lama (Old Values)
            </h4>
            @if($activityLog->old_values)
                <pre class="bg-slate-900 text-emerald-400 p-4 rounded-xl text-[11px] font-mono overflow-x-auto max-h-[300px]"><code>{{ json_encode($activityLog->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</code></pre>
            @else
                <p class="text-xs text-gray-400 italic py-6 text-center">Tidak ada snapshot data lama (Transaksi baru).</p>
            @endif
        </div>

        <!-- New Values -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-200">
            <h4 class="font-bold text-xs uppercase tracking-wider text-emerald-600 border-b border-gray-100 pb-2 mb-3">
                Data Baru (New Values)
            </h4>
            @if($activityLog->new_values)
                <pre class="bg-slate-900 text-sky-300 p-4 rounded-xl text-[11px] font-mono overflow-x-auto max-h-[300px]"><code>{{ json_encode($activityLog->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</code></pre>
            @else
                <p class="text-xs text-gray-400 italic py-6 text-center">Data telah dihapus (Hapus data).</p>
            @endif
        </div>
    </div>
</div>
@endsection
