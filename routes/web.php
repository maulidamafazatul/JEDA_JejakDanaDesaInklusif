<?php

use App\Http\Controllers\AdminAkunController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthKelurahanController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\FotoController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PetaController;
use App\Http\Controllers\ProyekController;
use App\Http\Middleware\AdminOnly;
use App\Http\Middleware\BukanAdmin;
use Illuminate\Support\Facades\Route;

// ===== PUBLIK (warga, tanpa login) =====
Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/proyek', [ProyekController::class, 'index'])->name('proyek.index');
Route::get('/proyek/{proyek}', [ProyekController::class, 'show'])->name('proyek.show');
Route::get('/peta', PetaController::class)->name('peta');

Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');

// Foto bukti warga. Publik hanya untuk laporan terverifikasi/ditindaklanjuti;
// laporan menunggu/ditolak hanya bisa dilihat staf yang login (dicek di FotoController).
Route::get('/foto/{laporan}', FotoController::class)->whereNumber('laporan')->name('laporan.foto');

// Kirim laporan: hanya warga. Admin dialihkan ke daftar verifikasi.
Route::middleware(BukanAdmin::class)->group(function () {
    Route::get('/lapor', [LaporanController::class, 'create'])->name('laporan.create');
    Route::post('/lapor', [LaporanController::class, 'store'])->middleware('throttle:5,1')->name('laporan.store');
});

Route::view('/metodologi', 'metodologi')->name('metodologi');

// ===== ADMIN KELURAHAN =====
Route::prefix('admin')->name('admin.')->group(function () {
    // Login staf: username + kata sandi bersama (disimpan di database)
    Route::get('/masuk', [AuthKelurahanController::class, 'showLoginForm'])->name('login');
    Route::post('/masuk', [AuthKelurahanController::class, 'login'])->middleware('throttle:5,1')->name('login.post');

    // Pendaftaran staf: akun menunggu persetujuan staf aktif
    Route::get('/daftar', [AuthKelurahanController::class, 'showRegisterForm'])->name('register');
    Route::post('/daftar', [AuthKelurahanController::class, 'register'])->middleware('throttle:5,1')->name('register.post');

    // Wajib login admin
    Route::middleware(AdminOnly::class)->group(function () {
        Route::post('/keluar', [AuthKelurahanController::class, 'logout'])->name('logout');

        Route::get('/', [AdminController::class, 'index'])->name('index');
        Route::get('/laporan', [AdminController::class, 'laporan'])->name('laporan');
        Route::patch('/laporan/{laporan}', [AdminController::class, 'laporanUpdate'])->name('laporan.update');
        Route::get('/proyek/baru', [AdminController::class, 'proyekCreate'])->name('proyek.create');
        Route::post('/proyek', [AdminController::class, 'proyekStore'])->name('proyek.store');
        Route::get('/proyek/{proyek}', [AdminController::class, 'proyek'])->name('proyek');
        Route::patch('/proyek/{proyek}', [AdminController::class, 'proyekUpdate'])->name('proyek.update');
        Route::delete('/proyek/{proyek}', [AdminController::class, 'proyekDestroy'])->name('proyek.destroy');
        Route::post('/proyek/{proyek}/dokumen', [AdminController::class, 'dokumenStore'])->name('dokumen.store');
        Route::post('/proyek/{proyek}/termin', [AdminController::class, 'terminStore'])->name('termin.store');
        Route::patch('/proyek/{proyek}/termin/{termin}', [AdminController::class, 'terminUpdate'])->name('termin.update');
        Route::post('/proyek/{proyek}/maju', [AdminController::class, 'tahapMaju'])->name('tahap.maju');

        // Akun admin
        Route::get('/akun', [AdminAkunController::class, 'index'])->name('akun');
        Route::patch('/akun/password', [AdminAkunController::class, 'ubahPassword'])->name('akun.password');
        Route::post('/akun', [AdminAkunController::class, 'tambah'])->name('akun.store');
        Route::post('/akun/{admin}/setujui', [AdminAkunController::class, 'setujui'])->name('akun.setujui');
        Route::delete('/akun/{admin}', [AdminAkunController::class, 'hapus'])->name('akun.destroy');
    });
});