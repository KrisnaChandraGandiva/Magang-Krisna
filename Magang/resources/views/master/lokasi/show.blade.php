@extends('layouts.app')
@section('title', 'Detail Lokasi Gudang')
@section('page-title', 'Detail Lokasi Gudang')

@section('content')
<div class="space-y-4">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <p class="text-xs uppercase tracking-wide text-gray-400">Lokasi</p>
                <h2 class="text-2xl font-bold text-gray-800">{{ $lokasi->nama_gudang }}</h2>
            </div>
            <a href="{{ route('master.lokasi.index') }}" class="text-sm text-blue-600 hover:text-blue-800">Kembali</a>
        </div>

        <div class="grid md:grid-cols-3 gap-4 text-sm">
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-gray-500">Rak</p>
                <p class="font-semibold text-gray-800">{{ $lokasi->nama_rak ?? '-' }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-gray-500">Jumlah Barang</p>
                <p class="font-semibold text-gray-800">{{ $lokasi->barangs_count }} item</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-gray-500">Keterangan</p>
                <p class="font-semibold text-gray-800">{{ $lokasi->keterangan ?? '-' }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-800">Daftar Barang di Lokasi Ini</h3>
            <span class="text-xs text-gray-500">{{ $lokasi->barangs->count() }} data</span>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-6 py-3.5 text-left font-semibold text-gray-600">Kode</th>
                    <th class="px-6 py-3.5 text-left font-semibold text-gray-600">Nama Barang</th>
                    <th class="px-6 py-3.5 text-left font-semibold text-gray-600">Kategori</th>
                    <th class="px-6 py-3.5 text-center font-semibold text-gray-600">Stok</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($lokasi->barangs as $barang)
                <tr>
                    <td class="px-6 py-4 text-gray-600">{{ $barang->kode_barang }}</td>
                    <td class="px-6 py-4 font-medium text-gray-800">{{ $barang->nama_barang }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $barang->kategori->nama_kategori ?? '-' }}</td>
                    <td class="px-6 py-4 text-center text-gray-700">{{ $barang->stok_akhir }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-6 py-12 text-center text-gray-400">Belum ada barang di lokasi ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
