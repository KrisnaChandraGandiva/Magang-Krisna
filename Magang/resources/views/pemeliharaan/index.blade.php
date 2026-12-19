@extends('layouts.app')
@section('title', 'Pemeliharaan')
@section('page-title', 'Pemeliharaan Barang')

@section('content')
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <p class="text-sm text-gray-500">Catatan perbaikan dan pemeliharaan aset barang.</p>
        <a href="{{ route('pemeliharaan.create') }}" class="inline-flex items-center gap-2 bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium px-4 py-2.5 rounded-lg transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Pemeliharaan
        </a>
    </div>

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-6 py-3.5 text-left font-semibold text-gray-600">Tanggal</th>
                    <th class="px-6 py-3.5 text-left font-semibold text-gray-600">Barang</th>
                    <th class="px-6 py-3.5 text-left font-semibold text-gray-600">Kerusakan</th>
                    <th class="px-6 py-3.5 text-center font-semibold text-gray-600">Jumlah</th>
                    <th class="px-6 py-3.5 text-center font-semibold text-gray-600">Status</th>
                    <th class="px-6 py-3.5 text-center font-semibold text-gray-600">Biaya</th>
                    <th class="px-6 py-3.5 text-center font-semibold text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($pemeliharaans as $pemeliharaan)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-6 py-4 text-gray-600">{{ \Illuminate\Support\Carbon::parse($pemeliharaan->tanggal)->translatedFormat('d M Y') }}</td>
                    <td class="px-6 py-4 font-medium text-gray-800">{{ $pemeliharaan->barang->nama_barang ?? '-' }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ Str::limit($pemeliharaan->deskripsi_kerusakan, 60) }}</td>
                    <td class="px-6 py-4 text-center text-gray-700">{{ $pemeliharaan->jumlah }}</td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $pemeliharaan->status === 'Sudah Diperbaiki' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-700' }}">
                            {{ $pemeliharaan->status }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center text-gray-700">{{ number_format($pemeliharaan->biaya ?? 0, 0, ',', '.') }}</td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex flex-wrap items-center justify-center gap-x-3 gap-y-2">
                            <a href="{{ route('pemeliharaan.show', $pemeliharaan) }}" class="whitespace-nowrap text-blue-600 hover:text-blue-800 text-xs font-medium hover:underline">Detail</a>
                            @if($pemeliharaan->status === 'Dalam Perbaikan')
                            <a href="{{ route('pemeliharaan.edit', $pemeliharaan) }}" class="whitespace-nowrap text-blue-600 hover:text-blue-800 text-xs font-medium hover:underline">Edit</a>
                            <form action="{{ route('pemeliharaan.complete', $pemeliharaan) }}" method="POST"
                                data-confirm-title="Barang sudah diperbaiki?"
                                data-confirm-message="Stok sebanyak {{ $pemeliharaan->jumlah }} unit akan ditambahkan kembali ke gudang dan dicatat di Stok Masuk."
                                data-confirm-label="Sudah Diperbaiki"
                                data-confirm-tone="success"
                                class="shrink-0">
                                @csrf
                                <button class="whitespace-nowrap text-green-700 hover:text-green-900 text-xs font-semibold hover:underline">Sudah Diperbaiki</button>
                            </form>
                            @if(auth()->user()->isAdminUtama())
                            <form action="{{ route('pemeliharaan.destroy', $pemeliharaan) }}" method="POST"
                                data-confirm-title="Hapus pemeliharaan?"
                                data-confirm-message="Hapus pemeliharaan ini?"
                                data-confirm-label="Hapus"
                                data-confirm-tone="danger">
                                @csrf @method('DELETE')
                                <button class="text-red-500 hover:text-red-700 text-xs font-medium hover:underline">Hapus</button>
                            </form>
                            @endif
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-6 py-12 text-center text-gray-400">Belum ada data pemeliharaan.</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($pemeliharaans->hasPages())
        <div class="px-6 py-4 border-t border-gray-100">{{ $pemeliharaans->links() }}</div>
        @endif
    </div>
</div>
@endsection
