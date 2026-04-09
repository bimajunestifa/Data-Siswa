@extends('layouts.admin')

@section('title', 'Profile')

@section('content')
<div class="py-10">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        {{-- Update Profile --}}
        <div class="bg-white dark:bg-gray-800 shadow rounded-2xl p-6">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">
                Informasi Profil
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">
                Perbarui informasi akun dan alamat email Anda.
            </p>

            @include('profile.partials.update-profile-information-form')
        </div>

        {{-- Update Password --}}
        <div class="bg-white dark:bg-gray-800 shadow rounded-2xl p-6">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">
                Ubah Password
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">
                Gunakan password yang kuat untuk menjaga keamanan akun Anda.
            </p>

            @include('profile.partials.update-password-form')
        </div>

        {{-- Delete Account --}}
        <div class="bg-white dark:bg-gray-800 shadow rounded-2xl p-6 border border-red-200 dark:border-red-700">
            <h2 class="text-lg font-semibold text-red-600 dark:text-red-400 mb-4">
                Hapus Akun
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">
                Setelah akun dihapus, semua data akan hilang permanen.
            </p>

            @include('profile.partials.delete-user-form')
        </div>

    </div>
</div>
@endsection