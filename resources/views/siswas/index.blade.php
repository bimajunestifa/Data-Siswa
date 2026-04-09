@extends('layouts.admin')

@section('title', 'Data Siswa')

@section('content')
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Page Header -->
        <div class="md:flex md:items-center md:justify-between">
            <div class="min-w-0 flex-1">
                <h1 class="text-2xl font-bold leading-7 text-gray-900 dark:text-white sm:truncate sm:text-3xl sm:tracking-tight">
                    Data Siswa
                </h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Kelola data siswa, jurusan, dan mata pelajaran
                </p>
            </div>
            <div class="mt-4 flex md:mt-0 md:ml-4">
                <button type="button" onclick="openCreateModal()"
                   class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <svg class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    Tambah Siswa
                </button>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="mt-8 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-blue-500 rounded-md flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Total Siswa</dt>
                                <dd class="text-lg font-medium text-gray-900 dark:text-white">{{ $stats['total_siswa'] }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-green-500 rounded-md flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Laki-laki</dt>
                                <dd class="text-lg font-medium text-gray-900 dark:text-white">{{ $stats['laki_laki'] }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-pink-500 rounded-md flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Perempuan</dt>
                                <dd class="text-lg font-medium text-gray-900 dark:text-white">{{ $stats['perempuan'] }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow rounded-lg">
                <div class="p-5">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-8 h-8 bg-yellow-500 rounded-md flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                            </div>
                        </div>
                        <div class="ml-5 w-0 flex-1">
                            <dl>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">Jurusan</dt>
                                <dd class="text-lg font-medium text-gray-900 dark:text-white">{{ $stats['jurusan'] }}</dd>
                            </dl>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Alert Messages -->
        @if ($message = Session::get('success'))
            <div class="mt-8 bg-green-50 dark:bg-green-900 border border-green-200 dark:border-green-700 rounded-md p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-green-800 dark:text-green-200">{{ $message }}</p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Data Table -->
        <div class="mt-8 bg-white dark:bg-gray-800 shadow overflow-hidden sm:rounded-md">
            <div class="px-4 py-5 sm:p-6">
                <div class="overflow-x-auto">
                    <table id="siswaTable" data-live-search-table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    No
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    NIS
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    Nama Siswa
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    Jurusan
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    Jenis Kelamin
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    No Telepon
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                    Mata Pelajaran
                                </th>
                                <th scope="col" class="relative px-6 py-3">
                                    <span class="sr-only">Actions</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            @forelse ($siswas as $index => $siswa)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">
                                    {{ $siswas->firstItem() + $index }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                    {{ $siswa->nis }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <div class="h-10 w-10 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center text-white font-bold text-sm">
                                                {{ substr($siswa->nama, 0, 1) }}
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900 dark:text-white">{{ $siswa->nama }}</div>
                                            <div class="text-sm text-gray-500 dark:text-gray-400">{{ $siswa->nis }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                    {{ $siswa->jurusan?->nama_jurusan ?? '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                    {{ $siswa->jenis_kelamin ?? '-' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-white">
                                    {{ $siswa->no_telepon ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900 dark:text-white">
                                    @if ($siswa->mataPelajarans->count())
                                        <div class="flex flex-wrap gap-1">
                                            @foreach ($siswa->mataPelajarans as $mapel)
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                                    {{ $mapel->nama_pelajaran }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex items-center space-x-2">
                                        <button type="button" onclick="openShowModal(this)"
                                                data-id="{{ $siswa->id }}"
                                                data-nis="{{ $siswa->nis }}"
                                                data-nama="{{ $siswa->nama }}"
                                                data-jurusan="{{ $siswa->jurusan?->nama_jurusan ?? '-' }}"
                                                data-jenis-kelamin="{{ $siswa->jenis_kelamin ?? '-' }}"
                                                data-no-telepon="{{ $siswa->no_telepon ?? '-' }}"
                                                data-mata-pelajaran="{{ $siswa->mataPelajarans->pluck('nama_pelajaran')->join('|') }}"
                                                class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </button>
                                        <button type="button" onclick="openEditModal(this)"
                                                data-id="{{ $siswa->id }}"
                                                data-nis="{{ $siswa->nis }}"
                                                data-nama="{{ $siswa->nama }}"
                                                data-jurusan-id="{{ $siswa->jurusan_id ?? '' }}"
                                                data-jenis-kelamin="{{ $siswa->jenis_kelamin ?? '' }}"
                                                data-no-telepon="{{ $siswa->no_telepon ?? '' }}"
                                                data-mata-pelajaran-ids="{{ $siswa->mataPelajarans->pluck('id')->join(',') }}"
                                                class="text-yellow-600 hover:text-yellow-900 dark:text-yellow-400 dark:hover:text-yellow-300">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </button>
                                        <button type="button" onclick="openDeleteModal({{ $siswa->id }}, '{{ $siswa->nama }}')"
                                                class="icon-btn-delete"
                                                title="Hapus {{ $siswa->nama }}"
                                                aria-label="Hapus siswa {{ $siswa->nama }}">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                    <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">Belum ada data siswa</h3>
                                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Mulai dengan menambahkan siswa baru.</p>
                                    <div class="mt-6">
                                        <button type="button" onclick="openCreateModal()"
                                           class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                                            <svg class="-ml-1 mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                            </svg>
                                            Tambah Siswa Baru
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if ($siswas->hasPages())
                    <div class="bg-white dark:bg-gray-800 px-4 py-3 border-t border-gray-200 dark:border-gray-700 sm:px-6">
                        <div class="flex items-center justify-between">
                            <div class="text-sm text-gray-700 dark:text-gray-300">
                                Menampilkan <span class="font-medium">{{ $siswas->firstItem() }}</span> sampai <span class="font-medium">{{ $siswas->lastItem() }}</span> dari <span class="font-medium">{{ $siswas->total() }}</span> hasil
                            </div>
                            <div class="ml-3">
                                {{ $siswas->links() }}
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div id="deleteModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto w-[calc(100%-2rem)] max-w-md rounded-md border bg-white p-5 shadow-lg dark:bg-gray-800">
        <div class="mt-3 text-center">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 dark:bg-red-900">
                <svg class="h-6 w-6 text-red-600 dark:text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                </svg>
            </div>
            <h3 class="text-lg font-medium text-gray-900 dark:text-white mt-4">Hapus Siswa</h3>
            <div class="mt-2 px-7 py-3">
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Apakah Anda yakin ingin menghapus siswa <span id="deleteName" class="font-medium text-gray-900 dark:text-white"></span>?
                    Tindakan ini tidak dapat dibatalkan.
                </p>
            </div>
            <div class="flex items-center px-4 py-3">
                <form id="deleteForm" method="POST" class="w-full">
                    @csrf
                    @method('DELETE')
                    <div class="flex justify-center space-x-3">
                        <button type="button" onclick="closeDeleteModal()" class="btn-cancel">
                            Batal
                        </button>
                        <button type="submit" class="btn-delete">
                            Hapus
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function openCreateModal() {
    document.getElementById('createModal').classList.remove('hidden');
    document.getElementById('createForm').reset();
    filterMataPelajaranByJurusan('create');
}

function openShowModal(button) {
    const item = button.dataset;
    document.getElementById('showName').textContent = item.nama;
    document.getElementById('showNis').textContent = item.nis;
    document.getElementById('showJurusan').textContent = item.jurusan || '-';
    document.getElementById('showGender').textContent = item.jenisKelamin || '-';
    document.getElementById('showTelepon').textContent = item.noTelepon || '-';
    const mapelList = document.getElementById('showMataPelajaran');
    mapelList.innerHTML = '';
    const mataPelajarans = item.mataPelajaran ? item.mataPelajaran.split('|') : [];
    if (mataPelajarans.length && mataPelajarans[0] !== '') {
        mataPelajarans.forEach(mapel => {
            const badge = document.createElement('span');
            badge.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200';
            badge.textContent = mapel;
            mapelList.appendChild(badge);
        });
    } else {
        mapelList.innerHTML = '<span class="text-gray-400">-</span>';
    }
    document.getElementById('showModal').classList.remove('hidden');
}

function openEditModal(button) {
    const item = button.dataset;
    const form = document.getElementById('editForm');
    form.action = '/siswas/' + item.id;
    document.getElementById('edit_nis').value = item.nis;
    document.getElementById('edit_nama').value = item.nama;
    document.getElementById('edit_jurusan_id').value = item.jurusanId || '';
    document.getElementById('edit_no_telepon').value = item.noTelepon || '';
    const gender = item.jenisKelamin || '';
    document.querySelectorAll('#editModal input[name="jenis_kelamin"]').forEach(function(radio) {
        radio.checked = radio.value === gender;
    });
    filterMataPelajaranByJurusan('edit');
    const selectedIds = item.mataPelajaranIds ? item.mataPelajaranIds.split(',').map(Number) : [];
    document.querySelectorAll('#editMataPelajaran input[type=checkbox]').forEach(function(checkbox) {
        checkbox.checked = !checkbox.disabled && selectedIds.includes(parseInt(checkbox.value));
    });
    document.getElementById('editModal').classList.remove('hidden');
}

function closeModal(modalId) {
    document.getElementById(modalId).classList.add('hidden');
}

function filterMataPelajaranByJurusan(mode) {
    const jurusanSelect = document.getElementById(mode + '_jurusan_id');
    const container = document.getElementById(mode + 'MataPelajaran');
    const emptyState = document.getElementById(mode + 'MapelEmptyState');

    if (!jurusanSelect || !container) {
        return;
    }

    const selectedJurusanId = jurusanSelect.value;
    let visibleCount = 0;

    container.querySelectorAll('[data-mapel-item]').forEach(function (item) {
        const checkbox = item.querySelector('input[type="checkbox"]');
        const isMatch = selectedJurusanId !== '' && item.dataset.jurusanId === selectedJurusanId;

        item.classList.toggle('hidden', !isMatch);

        if (!isMatch && checkbox) {
            checkbox.checked = false;
            checkbox.disabled = true;
        }

        if (isMatch && checkbox) {
            checkbox.disabled = false;
            visibleCount++;
        }
    });

    if (emptyState) {
        emptyState.classList.toggle('hidden', visibleCount > 0 || selectedJurusanId === '');
    }
}

function openDeleteModal(id, name) {
    document.getElementById('deleteForm').action = '/siswas/' + id;
    document.getElementById('deleteName').textContent = name;
    document.getElementById('deleteModal').classList.remove('hidden');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
}
</script>

<!-- Create Modal -->
<div id="createModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-10 mx-auto p-5 border w-full max-w-3xl shadow-lg rounded-md bg-white dark:bg-gray-800">
        <div class="flex justify-between items-center">
            <h3 class="text-lg font-medium text-gray-900 dark:text-white">Tambah Siswa</h3>
            <button type="button" onclick="closeModal('createModal')" class="text-gray-500 hover:text-gray-700 dark:text-gray-300">✕</button>
        </div>
        <form id="createForm" action="{{ route('siswas.store') }}" method="POST" class="mt-6 space-y-6">
            @csrf
            <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                <div class="sm:col-span-3">
                    <label for="nis" class="block text-sm font-medium text-gray-700 dark:text-gray-300">NIS</label>
                    <div class="mt-1">
                        <input type="text" name="nis" id="nis" value="{{ old('nis') }}" required class="block w-full border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm dark:bg-gray-700 dark:text-white" placeholder="Nomor Induk Siswa">
                    </div>
                </div>
                <div class="sm:col-span-3">
                    <label for="nama" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Lengkap</label>
                    <div class="mt-1">
                        <input type="text" name="nama" id="nama" value="{{ old('nama') }}" required class="block w-full border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm dark:bg-gray-700 dark:text-white" placeholder="Nama Lengkap Siswa">
                    </div>
                </div>
                <div class="sm:col-span-3">
                    <label for="jurusan_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Jurusan</label>
                    <div class="mt-1">
                        <select name="jurusan_id" id="create_jurusan_id" onchange="filterMataPelajaranByJurusan('create')" required class="block w-full border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm dark:bg-gray-700 dark:text-white">
                            <option value="">-- Pilih Jurusan --</option>
                            @foreach ($jurusans as $jurusan)
                                <option value="{{ $jurusan->id }}" {{ old('jurusan_id') == $jurusan->id ? 'selected' : '' }}>{{ $jurusan->nama_jurusan }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="sm:col-span-3">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Jenis Kelamin</label>
                    <div class="mt-2 flex items-center gap-4">
                        <label class="inline-flex items-center gap-2">
                            <input type="radio" name="jenis_kelamin" value="Laki Laki" class="h-4 w-4 text-blue-600 border-gray-300 dark:border-gray-600" {{ old('jenis_kelamin') === 'Laki Laki' ? 'checked' : '' }}>
                            <span class="text-sm text-gray-700 dark:text-gray-300">Laki Laki</span>
                        </label>
                        <label class="inline-flex items-center gap-2">
                            <input type="radio" name="jenis_kelamin" value="Perempuan" class="h-4 w-4 text-blue-600 border-gray-300 dark:border-gray-600" {{ old('jenis_kelamin') === 'Perempuan' ? 'checked' : '' }}>
                            <span class="text-sm text-gray-700 dark:text-gray-300">Perempuan</span>
                        </label>
                    </div>
                </div>
                <div class="sm:col-span-3">
                    <label for="no_telepon" class="block text-sm font-medium text-gray-700 dark:text-gray-300">No Telepon</label>
                    <div class="mt-1">
                        <input type="text" name="no_telepon" id="no_telepon" value="{{ old('no_telepon') }}" required class="block w-full border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm dark:bg-gray-700 dark:text-white" placeholder="Contoh: 081234567890">
                    </div>
                </div>
                <div class="sm:col-span-6" id="createMataPelajaran">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Mata Pelajaran</label>
                    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($mata_pelajarans as $mapel)
                            <div class="hidden flex items-start" data-mapel-item data-jurusan-id="{{ $mapel->jurusan_id }}">
                                <div class="flex items-center h-5">
                                    <input id="create_mata_pelajaran_{{ $mapel->id }}" name="mata_pelajaran_ids[]" type="checkbox" value="{{ $mapel->id }}" class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300 dark:border-gray-600 rounded">
                                </div>
                                <div class="ml-3 text-sm">
                                    <label for="create_mata_pelajaran_{{ $mapel->id }}" class="font-medium text-gray-700 dark:text-gray-300">{{ $mapel->nama_pelajaran }}</label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <p id="createMapelEmptyState" class="mt-3 hidden text-sm text-gray-500 dark:text-gray-400">
                        Belum ada mata pelajaran untuk jurusan yang dipilih.
                    </p>
                </div>
            </div>
            <div class="pt-5 flex justify-end space-x-3">
                <button type="button" onclick="closeModal('createModal')" class="px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-900 dark:text-gray-100 rounded-md">Batal</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Show Modal -->
<div id="showModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center p-4 overflow-y-auto hidden z-50">
    <div class="mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white dark:bg-gray-800">
        <div class="flex justify-between items-center">
            <h3 class="text-lg font-medium text-gray-900 dark:text-white">Detail Siswa</h3>
            <button type="button" onclick="closeModal('showModal')" class="text-gray-500 hover:text-gray-700 dark:text-gray-300">✕</button>
        </div>
        <div class="mt-6 space-y-4 text-sm text-gray-700 dark:text-gray-300">
            <div><span class="font-semibold">Nama:</span> <span id="showName"></span></div>
            <div><span class="font-semibold">NIS:</span> <span id="showNis"></span></div>
            <div><span class="font-semibold">Jurusan:</span> <span id="showJurusan"></span></div>
            <div><span class="font-semibold">Jenis Kelamin:</span> <span id="showGender"></span></div>
            <div><span class="font-semibold">No Telepon:</span> <span id="showTelepon"></span></div>
            <div>
                <span class="font-semibold">Mata Pelajaran:</span>
                <div id="showMataPelajaran" class="mt-2 flex flex-wrap gap-2"></div>
            </div>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div id="editModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center p-4 overflow-y-auto hidden z-50">
    <div class="mx-auto p-5 border w-full max-w-3xl shadow-lg rounded-md bg-white dark:bg-gray-800">
        <div class="flex justify-between items-center">
            <h3 class="text-lg font-medium text-gray-900 dark:text-white">Edit Siswa</h3>
            <button type="button" onclick="closeModal('editModal')" class="text-gray-500 hover:text-gray-700 dark:text-gray-300">✕</button>
        </div>
        <form id="editForm" method="POST" class="mt-6 space-y-6">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                <div class="sm:col-span-3">
                    <label for="edit_nis" class="block text-sm font-medium text-gray-700 dark:text-gray-300">NIS</label>
                    <div class="mt-1">
                        <input type="text" name="nis" id="edit_nis" required class="block w-full border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm dark:bg-gray-700 dark:text-white">
                    </div>
                </div>
                <div class="sm:col-span-3">
                    <label for="edit_nama" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Lengkap</label>
                    <div class="mt-1">
                        <input type="text" name="nama" id="edit_nama" required class="block w-full border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm dark:bg-gray-700 dark:text-white">
                    </div>
                </div>
                <div class="sm:col-span-3">
                    <label for="edit_jurusan_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Jurusan</label>
                    <div class="mt-1">
                        <select name="jurusan_id" id="edit_jurusan_id" onchange="filterMataPelajaranByJurusan('edit')" required class="block w-full border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm dark:bg-gray-700 dark:text-white">
                            <option value="">-- Pilih Jurusan --</option>
                            @foreach ($jurusans as $jurusan)
                                <option value="{{ $jurusan->id }}">{{ $jurusan->nama_jurusan }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="sm:col-span-3">
                    <label for="edit_no_telepon" class="block text-sm font-medium text-gray-700 dark:text-gray-300">No Telepon</label>
                    <div class="mt-1">
                        <input type="text" name="no_telepon" id="edit_no_telepon" class="block w-full border-gray-300 dark:border-gray-600 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm dark:bg-gray-700 dark:text-white" placeholder="08xxxxxxxxxx">
                    </div>
                </div>
                <div class="sm:col-span-3">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Jenis Kelamin</label>
                    <div class="mt-2 flex items-center gap-4">
                        <label class="inline-flex items-center gap-2">
                            <input type="radio" name="jenis_kelamin" value="Laki Laki" class="h-4 w-4 text-blue-600 border-gray-300 dark:border-gray-600" {{ old('jenis_kelamin') === 'Laki Laki' ? 'checked' : '' }}>
                            <span class="text-sm text-gray-700 dark:text-gray-300">Laki Laki</span>
                        </label>
                        <label class="inline-flex items-center gap-2">
                            <input type="radio" name="jenis_kelamin" value="Perempuan" class="h-4 w-4 text-blue-600 border-gray-300 dark:border-gray-600" {{ old('jenis_kelamin') === 'Perempuan' ? 'checked' : '' }}>
                            <span class="text-sm text-gray-700 dark:text-gray-300">Perempuan</span>
                        </label>
                    </div>
                </div>
                <div class="sm:col-span-6" id="editMataPelajaran">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Mata Pelajaran</label>
                    <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($mata_pelajarans as $mapel)
                            <div class="hidden flex items-start" data-mapel-item data-jurusan-id="{{ $mapel->jurusan_id }}">
                                <div class="flex items-center h-5">
                                    <input id="edit_mata_pelajaran_{{ $mapel->id }}" name="mata_pelajaran_ids[]" type="checkbox" value="{{ $mapel->id }}" class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300 dark:border-gray-600 rounded">
                                </div>
                                <div class="ml-3 text-sm">
                                    <label for="edit_mata_pelajaran_{{ $mapel->id }}" class="font-medium text-gray-700 dark:text-gray-300">{{ $mapel->nama_pelajaran }}</label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <p id="editMapelEmptyState" class="mt-3 hidden text-sm text-gray-500 dark:text-gray-400">
                        Belum ada mata pelajaran untuk jurusan yang dipilih.
                    </p>
                </div>
            </div>
            <div class="pt-5 flex justify-end space-x-3">
                <button type="button" onclick="closeModal('editModal')" class="px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-900 dark:text-gray-100 rounded-md">Batal</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection
