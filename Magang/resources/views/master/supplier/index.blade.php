@extends('layouts.app')
@section('title', 'Supplier')
@section('page-title', 'Supplier / Rekanan')

@section('content')
<div class="space-y-4">
    <div class="flex items-center justify-between">
        <p class="text-sm text-gray-500">Daftar supplier dan rekanan untuk pembelian barang.</p>
        @if(auth()->user()->role === 'admin' || auth()->user()->role === 'petugas_gudang')
        <a href="{{ route('master.supplier.create') }}" class="inline-flex items-center gap-2 bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium px-4 py-2.5 rounded-lg transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Supplier
        </a>
        @endif
    </div>

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="px-6 py-3.5 text-left font-semibold text-gray-600">Nama Supplier</th>
                    <th class="px-6 py-3.5 text-left font-semibold text-gray-600">Kontak</th>
                    <th class="px-6 py-3.5 text-left font-semibold text-gray-600">Alamat</th>
                    <th class="px-6 py-3.5 text-center font-semibold text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @forelse($suppliers as $supplier)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-6 py-4 font-medium text-gray-800">{{ $supplier->nama_supplier }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $supplier->kontak ?? '-' }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $supplier->alamat ?? '-' }}</td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('master.supplier.show', $supplier) }}" class="text-blue-600 hover:text-blue-800 text-xs font-medium hover:underline">Detail</a>
                            <a href="{{ route('master.supplier.edit', $supplier) }}" class="text-blue-600 hover:text-blue-800 text-xs font-medium hover:underline">Edit</a>
                            <form action="{{ route('master.supplier.destroy', $supplier) }}" method="POST"
                                data-confirm-title="Hapus supplier?"
                                data-confirm-message="Hapus supplier ini?"
                                data-confirm-label="Hapus"
                                data-confirm-tone="danger">
                                @csrf @method('DELETE')
                                <button class="text-red-500 hover:text-red-700 text-xs font-medium hover:underline">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-6 py-12 text-center text-gray-400">Belum ada data supplier.</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($suppliers->hasPages())
        <div class="px-6 py-4 border-t border-gray-100">{{ $suppliers->links() }}</div>
        @endif
    </div>
</div>
@endsection
