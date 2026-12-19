@extends('layouts.app')
@section('title', 'Kategori Barang')
@section('page-title', 'Kategori Barang')

@section('content')
<div class="space-y-4">
    <div class="flex items-center justify-between gap-4">
        <p class="text-sm text-gray-500">Daftar seluruh kategori barang inventaris Dishub.</p>
        @auth
        <a href="{{ route('master.kategori.create') }}" class="inline-flex items-center gap-2 bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium px-4 py-2.5 rounded-lg transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Kategori
        </a>
        @endauth
    </div>

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-6 py-3.5 text-left font-semibold text-gray-600 w-10">#</th>
                    <th class="px-6 py-3.5 text-left font-semibold text-gray-600">Nama Kategori</th>
                    <th class="px-6 py-3.5 text-center font-semibold text-gray-600">Jumlah Barang</th>
                    <th class="px-6 py-3.5 text-center font-semibold text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($kategoris as $k)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-6 py-4 text-gray-400">{{ $kategoris->firstItem() + $loop->index }}</td>
                    <td class="px-6 py-4 font-medium text-gray-800">{{ $k->nama_kategori }}</td>
                    <td class="px-6 py-4 text-center">
                        <span class="bg-blue-100 text-blue-700 px-2.5 py-0.5 rounded-full text-xs font-semibold">{{ $k->barangs_count }} item</span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('master.kategori.show', $k) }}" class="text-indigo-600 hover:text-indigo-800 text-xs font-medium hover:underline">Detail</a>
                            <a href="{{ route('master.kategori.edit', $k) }}" class="text-blue-600 hover:text-blue-800 text-xs font-medium hover:underline">Edit</a>
                            @if(auth()->user()->role === 'admin' || auth()->user()->role === 'petugas_gudang')
                            <form action="{{ route('master.kategori.destroy', $k) }}" method="POST"
                                data-confirm-title="Hapus kategori?"
                                data-confirm-message="Apakah Anda yakin ingin menghapus data kategori ini? Tindakan ini bersifat permanen dan dapat memengaruhi data inventaris serta laporan operasional."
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
                <tr><td colspan="4" class="px-6 py-12 text-center text-gray-400">Belum ada data kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($kategoris->hasPages())
        <div class="px-6 py-4 border-t border-gray-100">{{ $kategoris->links() }}</div>
        @endif
    </div>
</div>
@endsection
