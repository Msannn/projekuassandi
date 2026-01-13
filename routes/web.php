<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProdiController;
use App\Http\Controllers\GelombangController;
use App\Http\Controllers\PMB\CalonMahasiswaController;

// Controller Admin
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;

// Controller Pendaftar
use App\Http\Controllers\Pendaftar\DashboardController as PendaftarDashboardController;

/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

/*
|--------------------------------------------------------------------------
| AUTH (LOGIN & REGISTER)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('/login', [AuthenticatedSessionController::class, 'store']);

    Route::get('/register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('/register', [RegisteredUserController::class, 'store']);
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('prodi', ProdiController::class);
        Route::resource('gelombang', GelombangController::class);
    });

/*
|--------------------------------------------------------------------------
| PENDAFTAR
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:pendaftar'])
    ->prefix('pendaftar')
    ->name('pendaftar.')
    ->group(function () {

        // Menampilkan Dashboard Pendaftar
        Route::get('/dashboard', [PendaftarDashboardController::class, 'index'])
            ->name('dashboard');

        // Menyimpan Data Pendaftaran (Submit Form)
        Route::post('/daftar', [PendaftarDashboardController::class, 'store'])
            ->name('daftar');

        // ✅ KARTU PENDAFTARAN (Route Baru)
        Route::get(
            '/kartu-pendaftaran/{calon_mahasiswa}',
            [\App\Http\Controllers\Pendaftar\KartuPendaftaranController::class, 'show']
        )->name('kartu');

    });

/*
|--------------------------------------------------------------------------
| PMB (ADMIN)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])
    ->prefix('pmb')
    ->name('pmb.')
    ->group(function () {

        // Route untuk Export Excel
        Route::get(
            'calon-mahasiswa/export/excel',
            [CalonMahasiswaController::class, 'exportExcel']
        )->name('calon-mahasiswa.export-excel');

        // Route untuk Export PDF
        Route::get(
            'calon-mahasiswa/export/pdf',
            [CalonMahasiswaController::class, 'exportPdf']
        )->name('calon-mahasiswa.export-pdf');

        // Route untuk Update Status (PATCH) - Menggunakan ID
        Route::patch(
            'calon-mahasiswa/{id}/status',
            [CalonMahasiswaController::class, 'updateStatus']
        )->name('calon-mahasiswa.update-status');

        // ✅ VERIFIKASI STATUS
        Route::patch(
            'calon-mahasiswa/{calon_mahasiswa}/verifikasi',
            [CalonMahasiswaController::class, 'verifikasi']
        )->name('calon-mahasiswa.verifikasi');

        // Resource Route (Harus paling bawah dalam grup ini agar tidak menimpa custom route lain)
        Route::resource(
            'calon-mahasiswa',
            CalonMahasiswaController::class
        );
    });

/*
|--------------------------------------------------------------------------
| PROFILE
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});