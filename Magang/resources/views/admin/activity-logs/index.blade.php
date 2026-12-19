@extends('layouts.app')

@section('title', 'Log Aktivitas')
@section('page-title', 'Log Aktivitas Sistem')

@section('content')
<div class="space-y-5">

    {{-- Filter --}}
    <form method="GET" class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-40">
            <label class="block text-xs text-gray-500 mb-1">Cari Deskripsi</label>
            <input name="search" value="{{ request('search') }}" type="text" placeholder="Cari teks deskripsi…"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-400">
        </div>
        <div class="min-w-36">
            <label class="block text-xs text-gray-500 mb-1">Pengguna</label>
            <input name="user_name" value="{{ request('user_name') }}" type="text" placeholder="Nama pengguna"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
        </div>
        <div class="min-w-36">
            <label class="block text-xs text-gray-500 mb-1">Divisi</label>
            <input name="division_name" value="{{ request('division_name') }}" type="text" placeholder="Nama divisi"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
        </div>
        <div class="min-w-40">
            <label class="block text-xs text-gray-500 mb-1">Jenis Aksi</label>
            <select name="action_type" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                <option value="">Semua Aksi</option>
                @foreach($actionTypes as $type)
                    <option value="{{ $type }}" {{ request('action_type') === $type ? 'selected' : '' }}>{{ $type }}</option>
                @endforeach
            </select>
        </div>
        <div class="min-w-36">
            <label class="block text-xs text-gray-500 mb-1">Dari Tanggal</label>
            <input name="from_date" value="{{ request('from_date') }}" type="date"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
        </div>
        <div class="min-w-36">
            <label class="block text-xs text-gray-500 mb-1">Sampai Tanggal</label>
            <input name="to_date" value="{{ request('to_date') }}" type="date"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
        </div>
        <div class="flex gap-2">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold">Filter</button>
            <a href="{{ route('admin.activity_logs.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-semibold">Reset</a>
            <a href="{{ route('admin.activity_logs.export_excel') }}?{{ http_build_query(request()->all()) }}"
                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-semibold">↓ Ekspor CSV</a>
        </div>
    </form>

    {{-- Log Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-5 py-3 border-b border-gray-100 flex items-center justify-between">
            <span class="text-sm font-semibold text-gray-700">{{ $logs->total() }} entri log ditemukan</span>
            <span class="text-xs text-gray-400">Semua waktu dalam WITA (Asia/Makassar)</span>
        </div>
        <div class="overflow-x-auto">
            <table style="min-width:auto;table-layout:auto" class="w-full text-sm divide-y divide-gray-100">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase whitespace-nowrap">Waktu (WITA)</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Pengguna</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Role / Divisi</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Jenis Aksi</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Deskripsi</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">IP</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($logs as $log)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 text-xs text-gray-500 whitespace-nowrap">
                            {{ $log->created_at->setTimezone('Asia/Makassar')->format('d/m/Y H:i:s') }}
                        </td>
                        <td class="px-4 py-3 font-medium text-gray-900 text-sm">{{ $log->user_name }}</td>
                        <td class="px-4 py-3 text-xs text-gray-500">
                            <p>{{ $log->role_name ?? '–' }}</p>
                            <p class="text-gray-400">{{ $log->division_name ?? '–' }}</p>
                        </td>
                        <td class="px-4 py-3">
                            @php
                                $badgeClass = match(true) {
                                    str_contains($log->action_type, 'login') => 'bg-blue-100 text-blue-700',
                                    str_contains($log->action_type, 'deleted') || str_contains($log->action_type, 'rejected') => 'bg-red-100 text-red-700',
                                    str_contains($log->action_type, 'created') || str_contains($log->action_type, 'approved') => 'bg-green-100 text-green-700',
                                    str_contains($log->action_type, 'updated') || str_contains($log->action_type, 'transferred') => 'bg-yellow-100 text-yellow-700',
                                    default => 'bg-gray-100 text-gray-600',
                                };
                            @endphp
                            <span class="inline-block px-2 py-0.5 rounded-full text-xs font-semibold {{ $badgeClass }}">
                                {{ $log->action_type }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-gray-700 text-xs max-w-sm">
                            <span class="leading-relaxed">{{ $log->description }}</span>
                            @if($log->old_data || $log->new_data)
                            @php
                                $changedData = $log->display_changes ?? [];
                            @endphp
                            <details class="mt-2" open>
                                <summary class="cursor-pointer list-none inline-flex items-center gap-1 font-semibold text-blue-700 hover:text-blue-900">
                                    <span aria-hidden="true">▤</span>
                                @if(count($changedData))
                                    Lihat perubahan ({{ count($changedData) }} field)
                                @else
                                    Tidak ada perubahan field data yang tercatat
                                @endif
                            </summary>
                            @if(count($changedData))
                            <div class="mt-3 grid grid-cols-1 xl:grid-cols-2 gap-3 w-[min(70vw,48rem)] max-w-full">
                                    <section class="rounded-lg border border-rose-200 bg-white overflow-hidden">
                                        <h4 class="px-3 py-2 border-b border-rose-200 bg-rose-50 text-xs font-bold uppercase text-rose-800">Sebelum</h4>
                                        <dl class="max-h-64 overflow-y-auto divide-y divide-gray-100">
                                            @forelse($changedData as $change)
                                            <div class="px-3 py-2.5">
                                                <dt class="text-[11px] font-semibold text-gray-500">{{ $change['label'] }}</dt>
                                                <dd class="mt-1 break-words rounded bg-rose-50 px-2 py-1 font-medium text-rose-800">
                                                    {{ $change['before'] }}
                                                </dd>
                                            </div>
                                            @empty
                                            <div class="px-3 py-4 text-center italic text-gray-400">Tidak ada perubahan data</div>
                                            @endforelse
                                        </dl>
                                    </section>

                                    <section class="rounded-lg border border-emerald-200 bg-white overflow-hidden">
                                        <h4 class="px-3 py-2 border-b border-emerald-200 bg-emerald-50 text-xs font-bold uppercase text-emerald-800">Sesudah</h4>
                                        <dl class="max-h-64 overflow-y-auto divide-y divide-gray-100">
                                            @forelse($changedData as $change)
                                            <div class="px-3 py-2.5">
                                                <dt class="text-[11px] font-semibold text-gray-500">{{ $change['label'] }}</dt>
                                                <dd class="mt-1 break-words rounded bg-emerald-50 px-2 py-1 font-medium text-emerald-800">
                                                    {{ $change['after'] }}
                                                </dd>
                                            </div>
                                            @empty
                                            <div class="px-3 py-4 text-center italic text-gray-400">Tidak ada perubahan data</div>
                                            @endforelse
                                        </dl>
                                    </section>
                                </div>
                                @else
                                <p class="mt-2 text-xs italic text-gray-500">Perubahan waktu sistem tidak ditampilkan sebagai perubahan data.</p>
                                @endif
                            </details>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-xs text-gray-400 font-mono">{{ $log->ip_address ?? '–' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-gray-400">
                            Tidak ada log aktivitas yang sesuai dengan filter.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-gray-100">{{ $logs->links() }}</div>
    </div>

</div>
@endsection
