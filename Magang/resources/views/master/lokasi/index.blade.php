@extends('layouts.app')
@section('title', 'Lokasi Gudang')
@section('page-title', 'Lokasi Gudang')

@section('content')
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <p class="text-sm text-gray-500">Daftar lokasi penyimpanan barang di gudang.</p>
        @if(auth()->user()->role === 'admin' || auth()->user()->role === 'petugas_gudang')
        <a href="{{ route('master.lokasi.create') }}" class="inline-flex items-center gap-2 bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium px-4 py-2.5 rounded-lg transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Lokasi
        </a>
        @endif
    </div>

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-6 py-3.5 text-left font-semibold text-gray-600">Nama Gudang</th>
                    <th class="px-6 py-3.5 text-left font-semibold text-gray-600">Rak</th>
                    <th class="px-6 py-3.5 text-left font-semibold text-gray-600">Keterangan</th>
                    <th class="px-6 py-3.5 text-center font-semibold text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($lokasis as $lokasi)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-6 py-4 font-medium text-gray-800">{{ $lokasi->nama_gudang }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $lokasi->nama_rak ?? '-' }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $lokasi->keterangan ?? '-' }}</td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('master.lokasi.show', $lokasi) }}" class="text-indigo-600 hover:text-indigo-800 text-xs font-medium hover:underline">Detail</a>
                            <a href="{{ route('master.lokasi.edit', $lokasi) }}" class="text-blue-600 hover:text-blue-800 text-xs font-medium hover:underline">Edit</a>
                            <form action="{{ route('master.lokasi.destroy', $lokasi) }}" method="POST"
                                data-confirm-title="Hapus lokasi gudang?"
                                data-confirm-message="Apakah Anda yakin ingin menghapus lokasi gudang ini? Data yang dihapus tidak dapat dikembalikan dan dapat memengaruhi tata letak serta penelusuran stok barang."
                                data-confirm-label="Hapus"
                                data-confirm-tone="danger">
                                @csrf @method('DELETE')
                                <button class="text-red-500 hover:text-red-700 text-xs font-medium hover:underline">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-6 py-12 text-center text-gray-400">Belum ada data lokasi gudang.</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($lokasis->hasPages())
        <div class="px-6 py-4 border-t border-gray-100">{{ $lokasis->links() }}</div>
        @endif
    </div>
</div>
@endsection
