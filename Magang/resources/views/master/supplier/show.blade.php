@extends('layouts.app')
@section('title', 'Detail Supplier')
@section('page-title', 'Detail Supplier')

@section('content')
<div class="space-y-4">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <p class="text-xs uppercase tracking-wide text-gray-400">Supplier</p>
                <h2 class="text-2xl font-bold text-gray-800">{{ $supplier->nama_supplier }}</h2>
            </div>
            <a href="{{ route('master.supplier.index') }}" class="text-sm text-blue-600 hover:text-blue-800">Kembali</a>
        </div>

        <div class="grid md:grid-cols-2 gap-4 text-sm">
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-gray-500">Kontak</p>
                <p class="font-semibold text-gray-800">{{ $supplier->kontak ?? '-' }}</p>
            </div>
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-gray-500">Alamat</p>
                <p class="font-semibold text-gray-800">{{ $supplier->alamat ?? '-' }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <h3 class="text-lg font-semibold text-gray-800">Riwayat Pembelian</h3>
        </div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-6 py-3.5 text-left font-semibold text-gray-600">Tanggal</th>
                    <th class="px-6 py-3.5 text-left font-semibold text-gray-600">Barang</th>
                    <th class="px-6 py-3.5 text-center font-semibold text-gray-600">Jumlah</th>
                    <th class="px-6 py-3.5 text-right font-semibold text-gray-600">Harga</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($supplier->stokMasuks as $stok)
                <tr>
                    <td class="px-6 py-4 text-gray-600">{{ $stok->tanggal_masuk ? \Illuminate\Support\Carbon::parse($stok->tanggal_masuk)->translatedFormat('d M Y') : '-' }}</td>
                    <td class="px-6 py-4 font-medium text-gray-800">{{ $stok->barang->nama_barang ?? '-' }}</td>
                    <td class="px-6 py-4 text-center text-gray-700">{{ $stok->jumlah }}</td>
                    <td class="px-6 py-4 text-right text-gray-700">{{ number_format($stok->harga_beli_saat_itu ?? 0, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-6 py-12 text-center text-gray-400">Belum ada riwayat pembelian.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
