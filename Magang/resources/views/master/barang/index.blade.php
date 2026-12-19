@extends('layouts.app')
@section('title', 'Data Barang')
@section('page-title', 'Data Barang Inventaris')

@section('content')
<div class="space-y-4">
    {{-- Filter + Actions --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4">
        <form method="GET" class="flex flex-wrap gap-3 items-end">
            <div class="flex-1 min-w-40">
                <label class="block text-xs font-medium text-gray-500 mb-1">Cari Barang</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama / kode barang..." class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            @if(auth()->user()->isAdminUtama() && $divisions->count() > 0)
            <div class="min-w-44">
                <label class="block text-xs font-medium text-gray-500 mb-1">Divisi / Bidang</label>
                <select name="division_id" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Divisi</option>
                    @foreach($divisions as $d)
                    <option value="{{ $d->id }}" {{ request('division_id') == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                    @endforeach
                </select>
            </div>
            @endif

            <div class="min-w-40">
                <label class="block text-xs font-medium text-gray-500 mb-1">Kategori</label>
                <select name="kategori_id" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoris as $k)
                    <option value="{{ $k->id }}" {{ request('kategori_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div class="min-w-32">
                <label class="block text-xs font-medium text-gray-500 mb-1">Kondisi</label>
                <select name="kondisi" class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Semua</option>
                    @foreach(['Baik','Rusak Ringan','Rusak Berat','Hilang'] as $k)
                    <option value="{{ $k }}" {{ request('kondisi') == $k ? 'selected' : '' }}>{{ $k }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="bg-blue-700 hover:bg-blue-800 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">Filter</button>
                <a href="{{ route('master.barang.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium transition-colors">Reset</a>
            </div>

            @if(auth()->user()->hasPermission('barang.create'))
            <a href="{{ route('master.barang.create') }}" class="ml-auto bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors flex items-center gap-1.5 shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Barang
            </a>
            @endif
        </form>
    </div>

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-4 py-3.5 text-left font-semibold text-gray-600">Kode</th>
                    <th class="px-4 py-3.5 text-left font-semibold text-gray-600">Nama Barang</th>
                    @if(auth()->user()->isAdminUtama())
                    <th class="px-4 py-3.5 text-left font-semibold text-gray-600">Divisi</th>
                    @endif
                    <th class="px-4 py-3.5 text-left font-semibold text-gray-600">Kategori</th>
                    <th class="px-4 py-3.5 text-center font-semibold text-gray-600">Stok</th>
                    <th class="px-4 py-3.5 text-center font-semibold text-gray-600">Kondisi</th>
                    <th class="px-4 py-3.5 text-center font-semibold text-gray-600">Status</th>
                    <th class="px-4 py-3.5 text-center font-semibold text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($barangs as $b)
                @php
                    $stokBahaya = $b->stok_akhir <= $b->stok_minimum;
                @endphp
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-4 py-3.5">
                        <span class="font-mono text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded">{{ $b->kode_barang }}</span>
                    </td>
                    <td class="px-4 py-3.5">
                        <p class="font-medium text-gray-800">{{ $b->nama_barang }}</p>
                        <p class="text-xs text-gray-400">{{ $b->merek ?? '-' }} &bull; {{ $b->satuan->nama_satuan ?? '-' }}</p>
                    </td>
                    @if(auth()->user()->isAdminUtama())
                    <td class="px-4 py-3.5">
                        <span class="inline-block px-2 py-0.5 rounded text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-100">
                            {{ $b->division?->name ?? '–' }}
                        </span>
                    </td>
                    @endif
                    <td class="px-4 py-3.5 text-gray-600">{{ $b->kategori->nama_kategori ?? '-' }}</td>
                    <td class="px-4 py-3.5 text-center">
                        <span class="font-bold text-lg {{ $stokBahaya ? 'text-red-600' : 'text-gray-800' }}">{{ $b->stok_akhir }}</span>
                        @if($stokBahaya)<br><span class="text-xs text-red-400">min: {{ $b->stok_minimum }}</span>@endif
                    </td>
                    <td class="px-4 py-3.5 text-center">
                        @php
                        $kBadge = ['Baik'=>'bg-green-100 text-green-700','Rusak Ringan'=>'bg-yellow-100 text-yellow-700','Rusak Berat'=>'bg-red-100 text-red-700','Hilang'=>'bg-gray-100 text-gray-600'];
                        @endphp
                        <span class="text-xs px-2.5 py-0.5 rounded-full font-medium {{ $kBadge[$b->kondisi] ?? 'bg-gray-100 text-gray-700' }}">{{ $b->kondisi }}</span>
                    </td>
                    <td class="px-4 py-3.5 text-center">
                        @php
                        $sBadge = ['Di Gudang'=>'bg-blue-100 text-blue-700','Terpasang'=>'bg-purple-100 text-purple-700','Dalam Perbaikan'=>'bg-orange-100 text-orange-700','Dihapuskan'=>'bg-gray-100 text-gray-600'];
                        @endphp
                        <span class="text-xs px-2.5 py-0.5 rounded-full font-medium {{ $sBadge[$b->status] ?? 'bg-gray-100' }}">{{ $b->status }}</span>
                    </td>
                    <td class="px-4 py-3.5 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('master.barang.show', $b) }}" class="text-blue-600 hover:text-blue-800 text-xs font-medium hover:underline">Detail</a>
                            <a href="{{ route('master.barang.show', $b) }}#qr-code" class="text-emerald-700 hover:text-emerald-900 text-xs font-medium hover:underline">QR</a>
                            @if(auth()->user()->hasPermission('barang.edit'))
                            <a href="{{ route('master.barang.edit', $b) }}" class="text-gray-600 hover:text-gray-800 text-xs font-medium hover:underline">Edit</a>
                            @endif
                            @if(auth()->user()->hasPermission('barang.delete'))
                            <form action="{{ route('master.barang.destroy', $b) }}" method="POST"
                                data-confirm-title="Hapus barang?"
                                data-confirm-message="Hapus barang ini?"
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
                <tr><td colspan="{{ auth()->user()->isAdminUtama() ? 8 : 7 }}" class="px-4 py-12 text-center text-gray-400">Belum ada data barang.</td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
        @if($barangs->hasPages())
        <div class="px-6 py-4 border-t border-gray-100">{{ $barangs->links() }}</div>
        @endif
    </div>
</div>
@endsection
