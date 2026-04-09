@extends('layouts.admin')

@section('title', 'Edit Jurusan')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Page Header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h1 class="text-2xl font-bold leading-7 text-gray-900 dark:text-white sm:truncate sm:text-3xl sm:tracking-tight">
                    Edit Jurusan
                </h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Perbarui informasi jurusan.
                </p>
            </div>
            <div class="mt-4 flex md:mt-0 md:ml-4">
                <a href="{{ route('jurusans.index') }}"
                   class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <svg class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali
                </a>
            </div>
        </div>

        <!-- Form Card -->
        <div class="mt-8">
            <div class="bg-white dark:bg-gray-800 shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <form action="{{ route('jurusans.update', $jurusan->id) }}" method="POST" novalidate>
                        @csrf
                        @method('PUT')

                        <!-- Error Messages -->
                        @if ($errors->any())
                            <div class="mb-6 bg-red-50 dark:bg-red-900 border border-red-200 dark:border-red-700 rounded-md p-4">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <h3 class="text-sm font-medium text-red-800 dark:text-red-200">Terjadi kesalahan validasi:</h3>
                                        <div class="mt-2 text-sm text-red-700 dark:text-red-300">
                                            <ul role="list" class="list-disc pl-5 space-y-1">
                                                @foreach ($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">

                            <!-- Nama Jurusan -->
                            <div class="sm:col-span-4">
                                <label for="nama_jurusan" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Nama Jurusan <span class="text-red-500">*</span>
                                </label>
                                <div class="mt-1">
                                    <input type="text"
                                           name="nama_jurusan"
                                           id="nama_jurusan"
                                           value="{{ old('nama_jurusan', $jurusan->nama_jurusan) }}"
                                           class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-white @error('nama_jurusan') border-red-300 text-red-900 placeholder-red-300 focus:outline-none focus:ring-red-500 focus:border-red-500 @enderror"
                                           placeholder="Masukkan nama jurusan"
                                           required>
                                    @error('nama_jurusan')
                                        <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <!-- Deskripsi -->
                            <div class="sm:col-span-6">
                                <label for="deskripsi" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Deskripsi
                                </label>
                                <div class="mt-1">
                                    <textarea name="deskripsi"
                                              id="deskripsi"
                                              rows="4"
                                              class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-white @error('deskripsi') border-red-300 text-red-900 placeholder-red-300 focus:outline-none focus:ring-red-500 focus:border-red-500 @enderror"
                                              placeholder="Masukkan deskripsi jurusan">{{ old('deskripsi', $jurusan->deskripsi) }}</textarea>
                                    @error('deskripsi')
                                        <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <!-- Status Aktif -->
                            <div class="sm:col-span-6">
                                <fieldset>
                                    <legend class="text-sm font-medium text-gray-700 dark:text-gray-300">Status Jurusan</legend>
                                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Pilih apakah jurusan aktif atau tidak.</p>
                                    <div class="mt-4 space-y-3">
                                        <label class="flex items-center gap-3">
                                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $jurusan->is_active) ? 'checked' : '' }} class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500" />
                                            <span class="text-sm text-gray-700 dark:text-gray-300">Aktif</span>
                                        </label>
                                    </div>
                                    @error('is_active')
                                        <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                    @enderror
                                </fieldset>
                            </div>

                            <!-- Mata Pelajaran -->
                            <div class="sm:col-span-6">
                                <label for="mata_pelajaran_ids" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Mata Pelajaran
                                </label>
                                <div class="mt-1">
                                    <select name="mata_pelajaran_ids[]"
                                            id="mata_pelajaran_ids"
                                            multiple
                                            class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-white @error('mata_pelajaran_ids') border-red-300 text-red-900 focus:outline-none focus:ring-red-500 focus:border-red-500 @enderror">
                                        @foreach ($mata_pelajarans as $mp)
                                            <option value="{{ $mp->id }}"
                                                {{ in_array($mp->id, old('mata_pelajaran_ids', $jurusan->mata_pelajarans->pluck('id')->toArray())) ? 'selected' : '' }}>
                                                {{ $mp->nama_pelajaran }} - {{ $mp->nama_guru }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                                        Tahan <kbd class="px-1 py-0.5 text-xs font-semibold text-gray-800 dark:text-gray-200 bg-gray-100 dark:bg-gray-600 border border-gray-300 dark:border-gray-500 rounded">Ctrl</kbd> (Windows) atau <kbd class="px-1 py-0.5 text-xs font-semibold text-gray-800 dark:text-gray-200 bg-gray-100 dark:bg-gray-600 border border-gray-300 dark:border-gray-500 rounded">Cmd</kbd> (Mac) untuk memilih lebih dari satu mata pelajaran.
                                    </p>
                                    @error('mata_pelajaran_ids')
                                        <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                        </div>

                        <!-- Form Actions -->
                        <div class="pt-5">
                            <div class="flex justify-end">
                                <a href="{{ route('jurusans.index') }}"
                                   class="bg-white dark:bg-gray-800 py-2 px-4 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    Batal
                                </a>
                                <button type="submit"
                                        class="ml-3 inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                    <svg class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Update
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
