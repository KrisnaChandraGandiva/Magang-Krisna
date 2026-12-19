@extends('layouts.app')

@section('title', 'Transfer Barang Antar Divisi')
@section('page-title', 'Transfer Barang')

@section('content')
<div class="space-y-5">

    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-xl font-bold text-gray-800">Riwayat Mutasi Antar Divisi</h2>
            <p class="text-gray-500 text-sm">Catatan resmi pengalihan dan perpindahan kepemilikan aset/barang antar bidang</p>
        </div>
        @if(auth()->user()->isAdminUtama())
        <a href="{{ route('transfers.create') }}"
           class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold shadow-sm transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
            Transfer Barang Baru
        </a>
        @endif
    </div>

    {{-- Filter (Admin Utama) --}}
    @if(auth()->user()->isAdminUtama() && $divisions->count() > 0)
    <form method="GET" class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 flex flex-wrap gap-3 items-end">
        <div class="min-w-56">
            <label class="block text-xs font-semibold text-gray-500 mb-1">Filter Divisi Terkait</label>
            <select name="division_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                <option value="">Semua Divisi</option>
                @foreach($divisions as $div)
                    <option value="{{ $div->id }}" {{ request('division_id') == $div->id ? 'selected' : '' }}>
                        {{ $div->name }} ({{ $div->code }})
                    </option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">
            Terapkan Filter
        </button>
        <a href="{{ route('transfers.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-semibold transition">
            Reset
        </a>
    </form>
    @endif

    {{-- Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table style="min-width:auto;table-layout:auto" class="w-full text-sm divide-y divide-gray-100">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Waktu</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Barang</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Alur Pemindahan</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Jumlah</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Eksekutor</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Catatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($transfers as $tf)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 text-xs text-gray-500 whitespace-nowrap">
                            {{ $tf->created_at->setTimezone('Asia/Makassar')->format('d/m/Y H:i') }}
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-gray-900">{{ $tf->barang?->nama_barang ?? '–' }}</p>
                            <p class="font-mono text-xs text-gray-400">{{ $tf->barang?->kode_barang ?? '–' }}</p>
                        </td>
                        <td class="px-4 py-3 text-xs text-gray-700">
                            <span class="inline-block px-2 py-0.5 rounded bg-amber-50 text-amber-800 border border-amber-200 font-medium">
                                {{ $tf->fromDivision?->name ?? $tf->from_division_name ?? '–' }}
                            </span>
                            <span class="text-blue-500 font-bold mx-1.5">➔</span>
                            <span class="inline-block px-2 py-0.5 rounded bg-blue-50 text-blue-800 border border-blue-200 font-medium">
                                {{ $tf->toDivision?->name ?? $tf->to_division_name ?? '–' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 font-bold text-blue-600">
                            {{ number_format($tf->quantity) }} unit
                        </td>
                        <td class="px-4 py-3 text-xs text-gray-600">
                            {{ $tf->user?->name ?? 'Sistem' }}
                        </td>
                        <td class="px-4 py-3 text-xs text-gray-500 max-w-xs truncate" title="{{ $tf->notes }}">
                            {{ $tf->notes ?: '-' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-12 text-center text-gray-400">
                            <svg class="w-10 h-10 mx-auto text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                            Belum ada riwayat pemindahan barang antar divisi.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($transfers->hasPages())
        <div class="px-4 py-3 border-t border-gray-100 bg-gray-50">
            {{ $transfers->links() }}
        </div>
        @endif
    </div>

</div>
@endsection
