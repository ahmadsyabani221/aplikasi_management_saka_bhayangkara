<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SuratController;
use App\Http\Controllers\PengajuanSuratController;
use App\Http\Controllers\KasController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\KegiatanController;
use App\Http\Controllers\IzinKegiatanController;
use App\Http\Controllers\AbsensiKegiatanController;

/*
|--------------------------------------------------------------------------
| ROUTE PUBLIK (Landing Page dan Galeri Umum)
|--------------------------------------------------------------------------
*/
Route::get('/', [DashboardController::class, 'landing'])->name('home');
Route::get('/galeri', [GaleriController::class, 'galeriPublik'])->name('galeri.publik');

/*
|--------------------------------------------------------------------------
| ROUTE DASHBOARD UMUM (Redirect Otomatis)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| ROUTE YANG MEMBUTUHKAN LOGIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // DASHBOARD BERDASARKAN ROLE
    Route::get('/dashboard/super-admin', fn () => view('dashboard.super_admin'))->name('dashboard.superadmin');
    Route::get('/dashboard/admin', fn () => view('dashboard.admin'))->name('dashboard.admin');
    Route::get('/dashboard/sekretaris', fn () => view('dashboard.sekretaris'))->name('dashboard.sekretaris');
    Route::get('/dashboard/bendahara', fn () => view('dashboard.bendahara'))->name('dashboard.bendahara');
    Route::get('/dashboard/user', fn () => view('dashboard.user'))->name('dashboard.user');

    // PROFIL USER & DATA ANGGOTA
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/profile/anggota', [ProfileController::class, 'show'])->name('profile.anggota');
    Route::put('/profile/anggota', [ProfileController::class, 'updateAnggota'])->name('profile.anggota.update');

    // MODUL ANGGOTA
    Route::resource('anggota', AnggotaController::class)->parameters(['anggota' => 'anggota']);
    Route::get('/search-anggota', [AnggotaController::class, 'search'])->name('anggota.search');

    // MODUL KEGIATAN
    Route::resource('kegiatan', KegiatanController::class)->parameters(['kegiatan' => 'kegiatan']);

    // MODUL IZIN KEGIATAN
    Route::resource('izin_kegiatan', \App\Http\Controllers\IzinKegiatanController::class);

    // MODUL ABSENSI KEGIATAN
    Route::prefix('absensi_kegiatan')->group(function () {
        Route::get('/', [AbsensiKegiatanController::class, 'index'])->name('absensi_kegiatan.index');
        Route::get('/create', [AbsensiKegiatanController::class, 'create'])->name('absensi_kegiatan.create');
        Route::post('/', [AbsensiKegiatanController::class, 'store'])->name('absensi_kegiatan.store');
        Route::get('/{absensi}/edit', [AbsensiKegiatanController::class, 'edit'])->name('absensi_kegiatan.edit');
        Route::put('/{absensi}', [AbsensiKegiatanController::class, 'update'])->name('absensi_kegiatan.update');
        Route::delete('/{absensi}', [AbsensiKegiatanController::class, 'destroy'])->name('absensi_kegiatan.destroy');
    });

    // MODUL SURAT
    Route::prefix('surat')->group(function () {
        Route::get('/', [SuratController::class, 'index'])->name('surat.index');
        Route::get('/create', [SuratController::class, 'create'])->name('surat.create');
        Route::post('/', [SuratController::class, 'store'])->name('surat.store');
        Route::get('/{surat}', [SuratController::class, 'show'])->name('surat.show');
    });

    // MODUL PENGAJUAN SURAT
    Route::prefix('pengajuan-surat')->group(function () {
        Route::get('/', [PengajuanSuratController::class, 'index'])->name('pengajuan-surat.index');
        Route::get('/create', [PengajuanSuratController::class, 'create'])->name('pengajuan-surat.create');
        Route::post('/', [PengajuanSuratController::class, 'store'])->name('pengajuan-surat.store');
        Route::get('/{pengajuan}', [PengajuanSuratController::class, 'show'])->name('pengajuan-surat.show');
        Route::post('/{id}/status', [PengajuanSuratController::class, 'updateStatus'])->name('pengajuan-surat.updateStatus');
    });

    // MODUL KAS
    Route::prefix('kas')->group(function () {
        Route::get('/', [KasController::class, 'index'])->name('kas.index');
        Route::get('/create', [KasController::class, 'create'])->name('kas.create');
        Route::post('/', [KasController::class, 'store'])->name('kas.store');
        Route::get('/{kas}/edit', [KasController::class, 'edit'])->name('kas.edit');
        Route::put('/{kas}', [KasController::class, 'update'])->name('kas.update');
        Route::delete('/{kas}', [KasController::class, 'destroy'])->name('kas.destroy');
    });

    // MODUL GALERI
    Route::prefix('dashboard/galeri')->name('galeri.')->group(function () {
        Route::get('/', [GaleriController::class, 'index'])->name('index');
        Route::get('/create', [GaleriController::class, 'create'])->name('create');
        Route::post('/', [GaleriController::class, 'store'])->name('store');
        Route::get('/{galeri}/edit', [GaleriController::class, 'edit'])->name('edit');
        Route::put('/{galeri}', [GaleriController::class, 'update'])->name('update');
        Route::delete('/{galeri}', [GaleriController::class, 'destroy'])->name('destroy');
    });

    // MANAJEMEN USER (KHUSUS SUPER_ADMIN)
    Route::resource('users', UserController::class)->only(['index', 'edit', 'update', 'destroy']);
});

/*
|--------------------------------------------------------------------------
| ROUTE AUTHENTIKASI DARI LARAVEL BREEZE
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';
