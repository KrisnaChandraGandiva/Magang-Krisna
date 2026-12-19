@extends('layouts.app')
@section('title', 'Edit Pengguna')
@section('page-title', 'Edit Pengguna')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">Form Edit Pengguna</h2>
                <p class="text-sm text-gray-500">Perbarui data akun pengguna yang dipilih.</p>
            </div>
            <a href="{{ route('admin.users.index') }}" class="text-sm font-medium text-gray-600 hover:text-gray-800">Kembali</a>
        </div>

        <div class="flex items-center gap-4 mb-6 rounded-lg bg-gray-50 p-4">
            @if($user->profile_photo)
                <img src="{{ asset('storage/' . $user->profile_photo) }}" alt="Foto profil {{ $user->name }}" class="h-20 w-20 rounded-full object-cover border-4 border-white shadow-sm">
            @else
                <div class="h-20 w-20 rounded-full bg-blue-700 text-white flex items-center justify-center text-2xl font-bold">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
            @endif
            <div>
                <p class="font-semibold text-gray-800">{{ $user->name }}</p>
                <p class="text-sm text-gray-500">Perbarui data akun pengguna ini.</p>
            </div>
        </div>

        <form action="{{ route('admin.users.update', $user) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1.5">Nama Lengkap</label>
                <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" class="w-full border border-gray-200 rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('name') border-red-300 @enderror" required>
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" class="w-full border border-gray-200 rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('email') border-red-300 @enderror" required>
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            @if(auth()->user()->isAdminUtama())
            <div>
                <label for="division_id" class="block text-sm font-medium text-gray-700 mb-1.5">Divisi / Bidang</label>
                <select id="division_id" name="division_id" class="w-full border border-gray-200 rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('division_id') border-red-300 @enderror">
                    <option value="">Tanpa divisi (Admin Utama)</option>
                    @foreach($divisions as $division)
                    <option value="{{ $division->id }}" {{ (string) old('division_id', $user->division_id) === (string) $division->id ? 'selected' : '' }}>
                        {{ $division->name }}
                    </option>
                    @endforeach
                </select>
                <p class="mt-1 text-xs text-gray-500">Wajib dipilih untuk role selain Admin Utama.</p>
                @error('division_id')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            @else
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Divisi / Bidang</label>
                <input type="text" value="{{ $user->division?->name ?? 'Belum ditentukan' }}" disabled class="w-full bg-gray-50 border border-gray-200 rounded-lg px-3 py-2.5 text-sm text-gray-600 cursor-not-allowed">
                <p class="mt-1 text-xs text-gray-500">Divisi akun ini hanya dapat diubah oleh Admin Utama.</p>
            </div>
            @endif

            <div class="grid md:grid-cols-2 gap-5">
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-1.5">Nomor Telepon</label>
                    <input id="phone" name="phone" type="text" value="{{ old('phone', $user->phone) }}" class="w-full border border-gray-200 rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('phone') border-red-300 @enderror" placeholder="08xxxxxxxxxx">
                    @error('phone')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="profile_photo" class="block text-sm font-medium text-gray-700 mb-1.5">Foto Profil</label>
                    <input id="profile_photo" name="profile_photo" type="file" accept="image/jpeg,image/png,image/webp" class="w-full rounded-lg border border-gray-200 text-sm text-gray-600 file:mr-4 file:border-0 file:bg-gray-100 file:px-4 file:py-2 file:text-sm file:font-medium">
                    <p class="mt-1 text-xs text-gray-500">JPG, PNG, atau WEBP. Maksimal 2 MB.</p>
                    @error('profile_photo')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="address" class="block text-sm font-medium text-gray-700 mb-1.5">Alamat</label>
                <textarea id="address" name="address" rows="3" class="w-full border border-gray-200 rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('address') border-red-300 @enderror" placeholder="Masukkan alamat lengkap">{{ old('address', $user->address) }}</textarea>
                @error('address')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid md:grid-cols-2 gap-5">
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1.5">Password Baru</label>
                    <input id="password" name="password" type="password" class="w-full border border-gray-200 rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('password') border-red-300 @enderror" placeholder="Kosongkan jika tidak diubah">
                    @error('password')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1.5">Konfirmasi Password Baru</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" class="w-full border border-gray-200 rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Ulangi password baru">
                </div>
            </div>

            @if(auth()->user()->isAdminUtama())
            <div>
                <label for="role" class="block text-sm font-medium text-gray-700 mb-1.5">Role</label>
                <select id="role" name="role" class="w-full border border-gray-200 rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 @error('role') border-red-300 @enderror" required>
                    @foreach($roles as $role)
                    <option value="{{ $role->slug }}" data-global="{{ $role->is_global ? 'true' : 'false' }}" {{ old('role', $user->roleRelation?->slug ?? $user->role) === $role->slug ? 'selected' : '' }}>{{ $role->name }}</option>
                    @endforeach
                </select>
                @error('role')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            @else
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1.5">Role</label>
                <input type="text" value="{{ $user->roleRelation?->name ?? ucfirst(str_replace('_', ' ', $user->role)) }}" disabled class="w-full bg-gray-50 border border-gray-200 rounded-lg px-3 py-2.5 text-sm text-gray-600 cursor-not-allowed">
                <p class="mt-1 text-xs text-gray-500">Pengelola dapat memperbarui data akun tanpa mengubah role.</p>
            </div>
            @endif

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                <a href="{{ route('admin.users.index') }}" class="px-4 py-2.5 rounded-lg border border-gray-200 text-gray-700 hover:bg-gray-50 text-sm font-medium">Batal</a>
                <button type="submit" class="px-4 py-2.5 rounded-lg bg-blue-700 hover:bg-blue-800 text-white text-sm font-medium">Perbarui Pengguna</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
@if(auth()->user()->isAdminUtama())
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const roleSelect = document.getElementById('role');
        const divisionSelect = document.getElementById('division_id');

        const syncDivisionRequirement = () => {
            const selectedRole = roleSelect.selectedOptions[0];
            divisionSelect.required = selectedRole?.dataset.global !== 'true';
        };

        roleSelect.addEventListener('change', syncDivisionRequirement);
        syncDivisionRequirement();
    });
</script>
@endif
@endsection
