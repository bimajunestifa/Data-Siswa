<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\JurusanController;
use App\Http\Controllers\MataPelajaranController;
use App\Exports\SiswaExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

// ===============================
// Homepage
// ===============================
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// ===============================
// Dashboard
// ===============================
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// ===============================
// Group Route yang butuh login
// ===============================
Route::middleware('auth')->group(function () {

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // CRUD Siswa
    Route::resource('siswas', SiswaController::class);

    // CRUD Jurusan
    Route::resource('jurusans', JurusanController::class);

    // CRUD Mata Pelajaran
    Route::resource('mata_pelajarans', MataPelajaranController::class);

    // API Jurusan
    Route::get('/api/jurusans', function () {
        return response()->json(\App\Models\Jurusan::where('user_id', Auth::id())->get());
    })->name('api.jurusans');

    // API Mata Pelajaran
    Route::get('/api/mata_pelajarans', function () {
        return response()->json(\App\Models\MataPelajaran::where('user_id', Auth::id())->get());
    })->name('api.mata_pelajarans');

    // ===============================
    // Export Excel Siswa
    // ===============================
    Route::get('/export-siswa', function () {
        return Excel::download(new SiswaExport(Auth::id()), 'data_siswa.xlsx');
    })->name('export.siswa');

    // ===============================
    // Export PDF Siswa
    // ===============================
    Route::get('/export-siswa-pdf', function () {
        $siswas = \App\Models\Siswa::with(['jurusan', 'mataPelajarans'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        $pdf = Pdf::loadView('exports.siswa-pdf', [
            'siswas' => $siswas,
            'user' => Auth::user(),
            'exportedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('data_siswa.pdf');
    })->name('export.siswa.pdf');

});

// ===============================
// Auth bawaan Laravel
// ===============================
require __DIR__.'/auth.php';
