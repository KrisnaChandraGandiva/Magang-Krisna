@extends('layouts.app')

@section('title', 'Manajemen Role & Divisi')
@section('page-title', 'Manajemen Role & Divisi')

@section('content')
<div x-data="{ tab: 'roles' }" class="space-y-5">

    {{-- Tabs --}}
    <div class="flex border-b border-gray-200 bg-white rounded-t-xl shadow-sm overflow-hidden">
        <button @click="tab = 'roles'" :class="tab === 'roles' ? 'border-b-2 border-blue-600 text-blue-600 bg-blue-50' : 'text-gray-500 hover:text-gray-700'"
            class="px-6 py-3 text-sm font-semibold transition flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            Manajemen Role
        </button>
        <button @click="tab = 'divisions'" :class="tab === 'divisions' ? 'border-b-2 border-blue-600 text-blue-600 bg-blue-50' : 'text-gray-500 hover:text-gray-700'"
            class="px-6 py-3 text-sm font-semibold transition flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/></svg>
            Manajemen Divisi
        </button>
    </div>

    {{-- ===== ROLES TAB ===== --}}
    <div x-show="tab === 'roles'" class="space-y-4">

        {{-- Add Role Form --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5" x-data="{ open: false }">
            <button @click="open = !open" class="flex items-center gap-2 text-sm font-semibold text-blue-600 hover:text-blue-800">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah Role Baru
            </button>
            <div x-show="open" x-transition class="mt-4">
                <form action="{{ route('admin.roles.store') }}" method="POST" class="space-y-3">
                    @csrf
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">Nama Role <span class="text-red-500">*</span></label>
                            <input name="name" type="text" required placeholder="Contoh: Auditor" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">Slug (unik, huruf kecil & underscore) <span class="text-red-500">*</span></label>
                            <input name="slug" type="text" required placeholder="Contoh: auditor" pattern="[a-z0-9_]+" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                        </div>
                        <div class="col-span-2">
                            <label class="block text-xs text-gray-500 mb-1">Deskripsi</label>
                            <input name="description" type="text" placeholder="Keterangan singkat role ini" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                        </div>
                        <div class="col-span-2">
                            <label class="flex items-center gap-2 text-sm text-gray-700">
                                <input type="checkbox" name="is_global" value="1" class="rounded"> Role Global (akses semua divisi)
                            </label>
                        </div>
                        <div class="col-span-2">
                            <label class="block text-xs text-gray-500 mb-2">Izin (Permission)</label>
                            @foreach($permissions as $module => $perms)
                            <div class="mb-3">
                                <p class="text-xs font-semibold text-gray-600 mb-1 uppercase">{{ $module }}</p>
                                <div class="flex flex-wrap gap-2">
                                    @foreach($perms as $perm)
                                    <label class="flex items-center gap-1.5 text-xs text-gray-700 bg-gray-50 border border-gray-200 rounded-lg px-2.5 py-1 cursor-pointer hover:bg-blue-50 hover:border-blue-300">
                                        <input type="checkbox" name="permissions[]" value="{{ $perm->id }}" class="rounded"> {{ $perm->name }}
                                    </label>
                                    @endforeach
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">Simpan Role</button>
                </form>
            </div>
        </div>

        {{-- Roles List --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-5 py-3 border-b border-gray-100">
                <h3 class="font-semibold text-gray-700 text-sm">Daftar Role</h3>
            </div>
            <div class="overflow-x-auto">
                <table style="min-width:auto" class="w-full text-sm divide-y divide-gray-100">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Role</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Slug</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Jenis</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Pengguna</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Izin</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($roles as $role)
                        <tr class="hover:bg-gray-50" x-data="{ editRole: false }">
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $role->name }}</td>
                            <td class="px-4 py-3 font-mono text-xs text-gray-500">{{ $role->slug }}</td>
                            <td class="px-4 py-3">
                                @if($role->is_global)
                                    <span class="inline-block px-2 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-700">Global</span>
                                @else
                                    <span class="inline-block px-2 py-0.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">Divisi</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-gray-600">{{ $role->users_count }}</td>
                            <td class="px-4 py-3 text-xs text-gray-500">{{ $role->permissions->pluck('name')->implode(', ') ?: '–' }}</td>
                            <td class="px-4 py-3">
                                <div class="flex gap-2">
                                    <button @click="editRole = !editRole" class="text-xs text-blue-600 hover:text-blue-800 font-medium">Edit</button>
                                    @if($role->users_count === 0)
                                    <form action="{{ route('admin.roles.destroy', $role) }}" method="POST"
                                        data-confirm-title="Hapus role?"
                                        data-confirm-message="Hapus role {{ $role->name }}?"
                                        data-confirm-label="Hapus"
                                        data-confirm-tone="danger">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-xs text-red-500 hover:text-red-700 font-medium">Hapus</button>
                                    </form>
                                    @else
                                    <span class="text-xs text-gray-400" title="Masih digunakan">Tidak bisa dihapus</span>
                                    @endif
                                </div>
                                {{-- Inline Edit --}}
                                <div x-show="editRole" x-transition class="mt-3 p-3 bg-gray-50 rounded-lg border">
                                    <form action="{{ route('admin.roles.update', $role) }}" method="POST" class="space-y-2">
                                        @csrf @method('PUT')
                                        <input name="name" type="text" value="{{ $role->name }}" class="w-full border border-gray-300 rounded px-2 py-1 text-xs">
                                        <input name="slug" type="text" value="{{ $role->slug }}" class="w-full border border-gray-300 rounded px-2 py-1 text-xs font-mono">
                                        <input name="description" type="text" value="{{ $role->description }}" placeholder="Deskripsi" class="w-full border border-gray-300 rounded px-2 py-1 text-xs">
                                        <label class="flex items-center gap-2 text-xs">
                                            <input type="checkbox" name="is_global" value="1" {{ $role->is_global ? 'checked' : '' }}> Global
                                        </label>
                                        <div class="flex flex-wrap gap-1.5">
                                            @foreach($permissions->flatten() as $perm)
                                            <label class="flex items-center gap-1 text-xs text-gray-600 cursor-pointer">
                                                <input type="checkbox" name="permissions[]" value="{{ $perm->id }}"
                                                    {{ $role->permissions->contains($perm) ? 'checked' : '' }}> {{ $perm->name }}
                                            </label>
                                            @endforeach
                                        </div>
                                        <button type="submit" class="bg-blue-600 text-white text-xs px-3 py-1 rounded font-semibold">Simpan</button>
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

    {{-- ===== DIVISIONS TAB ===== --}}
    <div x-show="tab === 'divisions'" class="space-y-4">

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
                    </div>
                    <div>
                        <label class="block text-xs text-gray-500 mb-1">Kode (unik, huruf kapital) <span class="text-red-500">*</span></label>
                        <input name="code" type="text" required placeholder="Contoh: SELAMAT" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm uppercase">
                    </div>
                    <div class="col-span-2">
                        <label class="block text-xs text-gray-500 mb-1">Deskripsi</label>
                        <input name="description" type="text" placeholder="Keterangan singkat divisi" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <div class="col-span-2">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">Tambah Divisi</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Divisions table is rendered by DivisionController index -- we need to pass $divisions --}}
        @if(isset($divisions_list))
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-5 py-3 border-b border-gray-100">
                <h3 class="font-semibold text-gray-700 text-sm">Daftar Divisi</h3>
            </div>
            <div class="overflow-x-auto">
                <table style="min-width:auto" class="w-full text-sm divide-y divide-gray-100">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Nama Divisi</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Kode</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Pengguna</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Barang</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($divisions_list as $div)
                        <tr class="hover:bg-gray-50" x-data="{ editDiv: false }">
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $div->name }}</td>
                            <td class="px-4 py-3 font-mono text-xs text-gray-500">{{ $div->code }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $div->users_count }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $div->barangs_count }}</td>
                            <td class="px-4 py-3">
                                @if($div->is_active)
                                    <span class="inline-block px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-700">Aktif</span>
                                @else
                                    <span class="inline-block px-2 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-500">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex gap-2">
                                    <button @click="editDiv = !editDiv" class="text-xs text-blue-600 font-medium">Edit</button>
                                    @if($div->users_count === 0 && $div->barangs_count === 0)
                                    <form action="{{ route('admin.divisions.destroy', $div) }}" method="POST"
                                        data-confirm-title="Hapus divisi?"
                                        data-confirm-message="Hapus divisi {{ $div->name }}?"
                                        data-confirm-label="Hapus"
                                        data-confirm-tone="danger">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-xs text-red-500 font-medium">Hapus</button>
                                    </form>
                                    @endif
                                </div>
                                <div x-show="editDiv" x-transition class="mt-2 p-3 bg-gray-50 rounded-lg border">
                                    <form action="{{ route('admin.divisions.update', $div) }}" method="POST" class="space-y-2">
                                        @csrf @method('PUT')
                                        <input name="name" value="{{ $div->name }}" class="w-full border rounded px-2 py-1 text-xs">
                                        <input name="code" value="{{ $div->code }}" class="w-full border rounded px-2 py-1 text-xs uppercase">
                                        <input name="description" value="{{ $div->description }}" placeholder="Deskripsi" class="w-full border rounded px-2 py-1 text-xs">
                                        <label class="flex items-center gap-2 text-xs">
                                            <input type="checkbox" name="is_active" value="1" {{ $div->is_active ? 'checked' : '' }}> Aktif
                                        </label>
                                        <button type="submit" class="bg-blue-600 text-white text-xs px-3 py-1 rounded">Simpan</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>

</div>
@endsection
