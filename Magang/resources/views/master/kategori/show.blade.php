@extends('layouts.app')
@section('title', 'Detail Kategori')
@section('page-title', 'Detail Kategori Barang')

@section('content')
<div class="space-y-4">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <p class="text-xs uppercase tracking-wide text-gray-400">Kategori</p>
                <h2 class="text-2xl font-bold text-gray-800">{{ $kategori->nama_kategori }}</h2>
            </div>
            <a href="{{ route('master.kategori.index') }}" class="text-sm text-blue-600 hover:text-blue-800">Kembali</a>
        </div>

        <div class="grid md:grid-cols-2 gap-4 text-sm">
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-gray-500">Jumlah Barang</p>
                <p class="font-semibold text-gray-800">{{ $kategori->barangs_count }} item</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-gray-500">Status</p>
                <p class="font-semibold text-gray-800">{{ $kategori->barangs_count > 0 ? 'Aktif' : 'Belum dipakai' }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-800">Daftar Barang dalam Kategori</h3>
            <span class="text-xs text-gray-500">{{ $kategori->barangs->count() }} data</span>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-6 py-3.5 text-left font-semibold text-gray-600">Kode</th>
                    <th class="px-6 py-3.5 text-left font-semibold text-gray-600">Nama Barang</th>
                    <th class="px-6 py-3.5 text-center font-semibold text-gray-600">Stok</th>
                    <th class="px-6 py-3.5 text-center font-semibold text-gray-600">Kondisi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($kategori->barangs as $barang)
                <tr>
                    <td class="px-6 py-4 text-gray-600">{{ $barang->kode_barang }}</td>
                    <td class="px-6 py-4 font-medium text-gray-800">{{ $barang->nama_barang }}</td>
                    <td class="px-6 py-4 text-center text-gray-700">{{ $barang->stok_akhir }}</td>
                    <td class="px-6 py-4 text-center text-gray-700">{{ $barang->kondisi }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-6 py-12 text-center text-gray-400">Belum ada barang pada kategori ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
