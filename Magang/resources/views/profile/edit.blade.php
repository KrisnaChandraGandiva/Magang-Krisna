@extends('layouts.app')
@section('title', 'Edit Profil')
@section('page-title', 'Edit Profil')

@section('content')
<div class="max-w-4xl space-y-4">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <div class="flex items-center gap-4 mb-6">
            @if($user->profile_photo)
                <img src="{{ asset('storage/' . $user->profile_photo) }}" alt="Foto profil {{ $user->name }}" class="h-20 w-20 rounded-full object-cover border-4 border-blue-50">
            @else
                <div class="h-20 w-20 rounded-full bg-blue-700 text-white flex items-center justify-center text-2xl font-bold">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
            @endif
            <div>
                <h2 class="text-xl font-semibold text-gray-800">Informasi Profil</h2>
                <p class="text-sm text-gray-500">Perbarui identitas dan informasi kontak akun Anda.</p>
            </div>
        </div>

        @include('profile.partials.update-profile-information-form')
    </div>

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        @include('profile.partials.update-password-form')
    </div>

    <div class="bg-white rounded-xl border border-red-100 shadow-sm p-6">
        @include('profile.partials.delete-user-form')
    </div>
</div>
@endsection
