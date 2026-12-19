@extends('layouts.app')
@section('title', 'Stok Keluar')
@section('page-title', 'Stok Keluar')

@section('content')
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <p class="text-sm text-gray-500">Catatan pengeluaran stok barang dari gudang.</p>
        <a href="{{ route('transaksi.keluar.create') }}" class="inline-flex items-center gap-2 bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium px-4 py-2.5 rounded-lg transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Stok Keluar
        </a>
    </div>

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-6 py-3.5 text-left font-semibold text-gray-600">Tanggal</th>
                    <th class="px-6 py-3.5 text-left font-semibold text-gray-600">Barang</th>
                    <th class="px-6 py-3.5 text-left font-semibold text-gray-600">Alasan</th>
                    <th class="px-6 py-3.5 text-center font-semibold text-gray-600">Jumlah</th>
                    <th class="px-6 py-3.5 text-left font-semibold text-gray-600">Keterangan</th>
                    @if(auth()->user()->role === 'admin')
                    <th class="px-6 py-3.5 text-left font-semibold text-gray-600">Pelaksana</th>
                    @endif
                    <th class="px-6 py-3.5 text-center font-semibold text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($stokKeluars as $stok)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-6 py-4 text-gray-600">{{ \Illuminate\Support\Carbon::parse($stok->tanggal_keluar)->translatedFormat('d M Y') }}</td>
                    <td class="px-6 py-4 font-medium text-gray-800">{{ $stok->barang->nama_barang ?? '-' }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ ucfirst($stok->alasan_keluar ?? '-') }}</td>
                    <td class="px-6 py-4 text-center text-gray-700">{{ $stok->jumlah }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $stok->keterangan ?? '-' }}</td>
                    @if(auth()->user()->role === 'admin')
                    <td class="px-6 py-4 text-gray-600">{{ $stok->petugas->name ?? 'Akun tidak ditemukan' }}</td>
                    @endif
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('transaksi.keluar.show', $stok) }}" class="text-blue-600 hover:text-blue-800 text-xs font-medium hover:underline">Detail</a>
                            @if(auth()->user()->role === 'admin')
                            <form action="{{ route('transaksi.keluar.destroy', $stok) }}" method="POST"
                                data-confirm-title="Hapus stok keluar?"
                                data-confirm-message="Hapus stok keluar ini?"
                                data-confirm-label="Hapus"
                                data-confirm-tone="danger">
                                @csrf @method('DELETE')
                                <button class="text-red-500 hover:text-red-700 text-xs font-medium hover:underline">Hapus</button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="{{ auth()->user()->role === 'admin' ? 7 : 6 }}" class="px-6 py-12 text-center text-gray-400">Belum ada data stok keluar.</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($stokKeluars->hasPages())
        <div class="px-6 py-4 border-t border-gray-100">{{ $stokKeluars->links() }}</div>
        @endif
    </div>
</div>
@endsection
