@extends('layouts.app')

@section('title', 'Manajemen Divisi')
@section('page-title', 'Manajemen Divisi')

@section('content')
<div class="space-y-5">

    {{-- Add Division Form --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5" x-data="{ open: false }">
        <button @click="open = !open" class="flex items-center gap-2 text-sm font-semibold text-blue-600 hover:text-blue-800">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Tambah Divisi Baru
        </button>
        <div x-show="open" x-transition class="mt-4">
            <form action="{{ route('admin.divisions.store') }}" method="POST" class="grid grid-cols-2 gap-3">
                @csrf
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Nama Divisi <span class="text-red-500">*</span></label>
                    <input name="name" type="text" required placeholder="Contoh: Keselamatan Jalan" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                    @error('name')<p class="text-red-500 text-xs mt-0.5">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Kode (huruf kapital, tanpa spasi) <span class="text-red-500">*</span></label>
                    <input name="code" type="text" required placeholder="Contoh: SELAMAT" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm uppercase">
                    @error('code')<p class="text-red-500 text-xs mt-0.5">{{ $message }}</p>@enderror
                </div>
                <div class="col-span-2">
                    <label class="block text-xs text-gray-500 mb-1">Deskripsi</label>
                    <input name="description" type="text" placeholder="Keterangan singkat divisi" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                </div>
                <div class="col-span-2">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold">Tambah Divisi</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Divisions Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-5 py-3 border-b border-gray-100">
            <h3 class="font-semibold text-gray-700">Daftar Divisi / Bidang</h3>
        </div>
        <div class="overflow-x-auto">
            <table style="min-width:auto" class="w-full text-sm divide-y divide-gray-100">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Nama Divisi</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Kode</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Deskripsi</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Pengguna</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Barang</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($divisions as $div)
                    <tr class="hover:bg-gray-50" x-data="{ edit: false }">
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $div->name }}</td>
                        <td class="px-4 py-3 font-mono text-xs text-gray-500 font-semibold">{{ $div->code }}</td>
                        <td class="px-4 py-3 text-gray-500 text-xs max-w-xs truncate">{{ $div->description ?? '–' }}</td>
                        <td class="px-4 py-3 text-gray-700">{{ $div->users_count }}</td>
                        <td class="px-4 py-3 text-gray-700">{{ $div->barangs_count }}</td>
                        <td class="px-4 py-3">
                            @if($div->is_active)
                                <span class="inline-block px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-700">Aktif</span>
                            @else
                                <span class="inline-block px-2 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-500">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex gap-2 flex-wrap">
                                <button @click="edit = !edit" class="text-xs text-blue-600 hover:text-blue-800 font-medium">Edit</button>
                                <form action="{{ route('admin.divisions.destroy', $div) }}" method="POST"
                                    data-confirm-title="Hapus divisi?"
                                    data-confirm-message="Hapus divisi ini beserta seluruh akun di dalamnya? Stok dan riwayat transaksi akan tetap disimpan."
                                    data-confirm-label="Hapus"
                                    data-confirm-tone="danger">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs text-red-500 hover:text-red-700 font-medium">Hapus</button>
                                </form>
                            </div>
                            <div x-show="edit" x-transition class="mt-3">
                                <form action="{{ route('admin.divisions.update', $div) }}" method="POST" class="space-y-2">
                                    @csrf @method('PUT')
                                    <input name="name" value="{{ $div->name }}" required class="w-full border border-gray-300 rounded px-2.5 py-1.5 text-xs">
                                    <input name="code" value="{{ $div->code }}" required class="w-full border border-gray-300 rounded px-2.5 py-1.5 text-xs uppercase">
                                    <input name="description" value="{{ $div->description }}" placeholder="Deskripsi" class="w-full border border-gray-300 rounded px-2.5 py-1.5 text-xs">
                                    <label class="flex items-center gap-2 text-xs text-gray-600">
                                        <input type="checkbox" name="is_active" value="1" {{ $div->is_active ? 'checked' : '' }} class="rounded"> Aktif
                                    </label>
                                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-xs px-3 py-1.5 rounded font-semibold">Simpan Perubahan</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
