@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="overflow-hidden rounded-3xl bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 shadow-2xl">
                <div class="p-6 sm:p-10">
                    <div class="sm:flex sm:items-start sm:justify-between">
                        <div>
                            <p class="text-sm font-semibold uppercase tracking-[0.35em] text-sky-300">Dashboard Sekolah</p>
                            <h1 class="mt-4 text-3xl font-bold text-white sm:text-4xl">Halo, {{ Auth::user()->name }}!</h1>
                            <p class="mt-4 max-w-2xl text-sm text-slate-300 sm:text-base">Data siswa, jurusan, dan mata pelajaran dapat Anda pantau dengan cepat di sini.</p>
                        </div>
                        <div class="mt-6 sm:mt-0">
                            <div class="inline-flex items-center rounded-full bg-white/10 px-4 py-2 text-sm font-semibold text-white ring-1 ring-white/10 backdrop-blur">
                                <span class="mr-2 h-2.5 w-2.5 rounded-full bg-emerald-400"></span>
                                Sistem Aktif
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                        <div class="rounded-3xl border border-white/10 bg-white/5 p-6 text-white shadow-xl backdrop-blur">
                            <p class="text-sm font-medium uppercase tracking-[0.3em] text-slate-300">Total Siswa</p>
                            <p class="mt-4 text-4xl font-semibold">{{ \App\Models\Siswa::where('user_id', Auth::id())->count() }}</p>
                            <p class="mt-2 text-sm text-slate-400">Semua siswa terdaftar</p>
                        </div>
                        <div class="rounded-3xl border border-white/10 bg-gradient-to-br from-orange-500 to-orange-600 p-6 text-white shadow-xl">
                            <p class="text-sm font-medium uppercase tracking-[0.3em] text-orange-100">Jurusan</p>
                            <p class="mt-4 text-4xl font-semibold">{{ \App\Models\Jurusan::where('user_id', Auth::id())->count() }}</p>
                            <p class="mt-2 text-sm text-orange-100/80">Total jurusan aktif</p>
                        </div>
                        <div class="rounded-3xl border border-white/10 bg-gradient-to-br from-pink-500 to-pink-600 p-6 text-white shadow-xl">
                            <p class="text-sm font-medium uppercase tracking-[0.3em] text-pink-100">Mata Pelajaran</p>
                            <p class="mt-4 text-4xl font-semibold">{{ \App\Models\MataPelajaran::where('user_id', Auth::id())->count() }}</p>
                            <p class="mt-2 text-sm text-pink-100/80">Mapel yang tersedia</p>
                        </div>
                        <div class="rounded-3xl border border-white/10 bg-gradient-to-br from-emerald-500 to-emerald-600 p-6 text-white shadow-xl">
                            <p class="text-sm font-medium uppercase tracking-[0.3em] text-emerald-100">Siswa Terdaftar</p>
                            <p class="mt-4 text-4xl font-semibold">{{ \App\Models\Siswa::where('user_id', Auth::id())->count() }}</p>
                            <p class="mt-2 text-sm text-emerald-100/80">Total siswa terdaftar</p>
                        </div>
                    </div>
                </div>
            </div>
            

            <div class="grid gap-6 xl:grid-cols-[1.6fr_0.9fr]">
                <div class="rounded-3xl bg-white dark:bg-slate-900 shadow-xl border border-slate-200/80 dark:border-slate-800 overflow-hidden">

                    <div class="border-b border-slate-200/80 dark:border-slate-800 px-6 py-5">

                        <!-- ✅ TAMBAHAN (TIDAK MENGHAPUS APAPUN) -->
                        <div class="flex flex-wrap justify-end gap-3 mb-3">
                            <a href="{{ route('export.siswa') }}"
                               class="inline-flex items-center gap-2 rounded-xl bg-emerald-500 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-600 shadow">

                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M12 4v12m0 0l-3-3m3 3l3-3m-9 5h12" />
                                </svg>

                                Export Excel
                            </a>

                            <a href="{{ route('export.siswa.pdf') }}"
                               class="inline-flex items-center gap-2 rounded-xl bg-rose-500 px-4 py-2 text-sm font-semibold text-white hover:bg-rose-600 shadow">

                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M7 3h8l5 5v12a1 1 0 01-1 1H7a2 2 0 01-2-2V5a2 2 0 012-2zm8 1v4h4" />
                                </svg>

                                Export PDF
                            </a>
                        </div>
                        <!-- ✅ END TAMBAHAN -->

                        <h2 class="text-lg font-semibold text-slate-900 dark:text-slate-100">Siswa Terbaru</h2>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Data siswa terakhir yang ditambahkan.</p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-800">
                            <thead class="bg-slate-50 dark:bg-slate-950">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Nama</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Jurusan</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Status</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Daftar</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 dark:divide-slate-800 bg-white dark:bg-slate-900">
                                @forelse(\App\Models\Siswa::where('user_id', Auth::id())->latest()->take(8)->get() as $siswa)
                                <tr class="hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-sky-500 text-white">{{ strtoupper(substr($siswa->nama, 0, 1)) }}</div>
                                            <div>
                                                <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">{{ $siswa->nama }}</p>
                                                <p class="text-xs text-slate-500 dark:text-slate-400">{{ $siswa->nis ?? 'NIS belum ada' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-slate-600 dark:text-slate-300">{{ $siswa->jurusan?->nama_jurusan ?? '-' }}</td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold text-emerald-800 bg-emerald-100 dark:bg-emerald-900 dark:text-emerald-200">Aktif</span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-slate-500 dark:text-slate-400">{{ $siswa->created_at?->format('d M Y') ?? '-' }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-sm text-slate-500 dark:text-slate-400">Belum ada data siswa terbaru.</td>
                                </tr>
                                @endforelse
                            </tbody>
                       </table>
                    </div>
                </div>

                <!-- SISI KANAN (TIDAK DIUBAH SAMA SEKALI) -->
                <div class="space-y-6">
                    <div class="rounded-3xl bg-white dark:bg-slate-900 shadow-xl border border-slate-200/80 dark:border-slate-800 p-6">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <h2 class="text-lg font-semibold text-slate-900 dark:text-slate-100">Ringkasan Performa</h2>
                                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Pantau tingkat aktivitas dalam sistem.</p>
                            </div>
                            <span class="rounded-full bg-sky-100 px-3 py-1 text-xs font-semibold text-sky-700 dark:bg-sky-900 dark:text-sky-200">Stabil</span>
                        </div>
                        <div class="mt-6 space-y-5">
                            <div>
                                <div class="flex items-center justify-between text-sm font-medium text-slate-700 dark:text-slate-300">
                                    <span>Input Siswa</span>
                                    <span>{{ min(100, \App\Models\Siswa::where('user_id', Auth::id())->count() * 2) }}%</span>
                                </div>
                                <div class="mt-2 h-2.5 rounded-full bg-slate-200 dark:bg-slate-800">
                                    <div class="h-full rounded-full bg-sky-500" style="width: {{ min(100, \App\Models\Siswa::where('user_id', Auth::id())->count() * 2) }}%"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex items-center justify-between text-sm font-medium text-slate-700 dark:text-slate-300">
                                    <span>Update Jurusan</span>
                                    <span>{{ min(100, \App\Models\Jurusan::where('user_id', Auth::id())->count() * 15) }}%</span>
                                </div>
                                <div class="mt-2 h-2.5 rounded-full bg-slate-200 dark:bg-slate-800">
                                    <div class="h-full rounded-full bg-orange-500" style="width: {{ min(100, \App\Models\Jurusan::where('user_id', Auth::id())->count() * 15) }}%"></div>
                                </div>
                            </div>
                            <div>
                                <div class="flex items-center justify-between text-sm font-medium text-slate-700 dark:text-slate-300">
                                    <span>Mapel Baru</span>
                                    <span>{{ min(100, \App\Models\MataPelajaran::where('user_id', Auth::id())->count() * 12) }}%</span>
                                </div>
                                <div class="mt-2 h-2.5 rounded-full bg-slate-200 dark:bg-slate-800">
                                    <div class="h-full rounded-full bg-pink-500" style="width: {{ min(100, \App\Models\MataPelajaran::where('user_id', Auth::id())->count() * 12) }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-3xl bg-white dark:bg-slate-900 shadow-xl border border-slate-200/80 dark:border-slate-800 p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-lg font-semibold text-slate-900 dark:text-slate-100">Aksi Cepat</h2>
                                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Buka halaman pengelolaan instan.</p>
                            </div>
                        </div>
                        <div class="mt-6 grid gap-4">
                            <a href="{{ route('siswas.index') }}" class="block rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-slate-50 dark:bg-slate-950 px-4 py-4 hover:border-sky-400 hover:bg-slate-100 dark:hover:border-sky-500 transition">
                                <p class="font-semibold text-slate-900 dark:text-slate-100">Kelola Siswa</p>
                                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Kelola semua data siswa.</p>
                            </a>
                            <a href="{{ route('jurusans.index') }}" class="block rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-slate-50 dark:bg-slate-950 px-4 py-4 hover:border-orange-400 hover:bg-slate-100 dark:hover:border-orange-500 transition">
                                <p class="font-semibold text-slate-900 dark:text-slate-100">Kelola Jurusan</p>
                                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Atur jurusan dan program akademik.</p>
                            </a>
                            <a href="{{ route('mata_pelajarans.index') }}" class="block rounded-2xl border border-slate-200/80 dark:border-slate-800 bg-slate-50 dark:bg-slate-950 px-4 py-4 hover:border-pink-400 hover:bg-slate-100 dark:hover:border-pink-500 transition">
                                <p class="font-semibold text-slate-900 dark:text-slate-100">Mata Pelajaran</p>
                                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Kelola daftar mata pelajaran.</p>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
