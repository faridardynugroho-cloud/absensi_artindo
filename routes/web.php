<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\KelolaAbsensiController;
use App\Http\Controllers\Admin\KelolaKegiatanController;
use App\Http\Controllers\Admin\KelolaKaryawanController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Karyawan\AbsensiController;
use App\Http\Controllers\Karyawan\JadwalKegiatanController;
use App\Http\Controllers\Karyawan\DashboardController as KaryawanDashboardController;
use App\Http\Controllers\ProfileController;

/* ================= AUTH ================= */

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
});

/* ================= ADMIN (khusus role admin) ================= */
Route::middleware(['auth', 'active', 'role:admin', 'prevent-back-history'])->group(function () {

    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::prefix('admin/kelola-absensi')->name('admin.kelola_absensi.')->group(function () {
        Route::get('/', [KelolaAbsensiController::class, 'index'])->name('index');
        Route::get('/export/pdf', [KelolaAbsensiController::class, 'exportPdf'])->name('pdf');
        Route::get('/export/excel', [KelolaAbsensiController::class, 'exportExcel'])->name('excel');
        Route::get('/{absensi}', [KelolaAbsensiController::class, 'detail'])->name('detail');
        Route::post('/{absensi}/approve', [KelolaAbsensiController::class, 'approve'])->name('approve');
        Route::post('/{absensi}/reject', [KelolaAbsensiController::class, 'reject'])->name('reject');
    });

    Route::prefix('admin/kelola-karyawan')->name('admin.kelola_karyawan.')->group(function () {
        Route::get('/', [KelolaKaryawanController::class, 'index'])->name('index');
        Route::get('/create', [KelolaKaryawanController::class, 'create'])->name('create');
        Route::post('/', [KelolaKaryawanController::class, 'store'])->name('store');
        Route::get('/{karyawan}/edit', [KelolaKaryawanController::class, 'edit'])->name('edit');
        Route::put('/{karyawan}', [KelolaKaryawanController::class, 'update'])->name('update');
        Route::delete('/{karyawan}', [KelolaKaryawanController::class, 'destroy'])->name('destroy');
        Route::post('/{karyawan}/reset-password', [KelolaKaryawanController::class, 'resetPassword'])->name('reset-password');
    });

    Route::prefix('admin/kelola-kegiatan')->name('admin.kelola_kegiatan.')->group(function () {
        Route::get('/', [KelolaKegiatanController::class, 'index'])->name('index');
        Route::get('/create', [KelolaKegiatanController::class, 'create'])->name('create');
        Route::post('/', [KelolaKegiatanController::class, 'store'])->name('store');
        Route::get('/{kegiatan}/edit', [KelolaKegiatanController::class, 'edit'])->name('edit');
        Route::put('/{kegiatan}', [KelolaKegiatanController::class, 'update'])->name('update');
        Route::delete('/{kegiatan}', [KelolaKegiatanController::class, 'destroy'])->name('destroy');
        Route::post('/{kegiatan}/assign', [KelolaKegiatanController::class, 'assign'])->name('assign');
        Route::get('/export/pdf', [KelolaKegiatanController::class, 'exportPdf'])->name('pdf');
        Route::get('/export/excel', [KelolaKegiatanController::class, 'exportExcel'])->name('excel');
    });
});

/* ================= KARYAWAN (khusus role karyawan) ================= */
Route::middleware(['auth', 'active', 'role:karyawan', 'prevent-back-history'])->group(function () {
    Route::get('/karyawan', [KaryawanDashboardController::class, 'index'])->name('karyawan.dashboard');

    Route::get('/jadwal-kegiatan', [JadwalKegiatanController::class, 'index'])->name('karyawan.jadwal_kegiatan.index');
    Route::post('/karyawan/jadwal-kegiatan/{id}/absen', [JadwalKegiatanController::class, 'selesai'])
        ->name('karyawan.jadwal_kegiatan.selesai');
});

/* ================= ABSENSI (boleh diakses admin & karyawan) ================= */
Route::middleware(['auth', 'active', 'role:admin,karyawan', 'prevent-back-history'])->group(function () {
    Route::get('/absensi', [AbsensiController::class, 'index'])->name('karyawan.absensi.index');
    Route::post('/absensi', [AbsensiController::class, 'store'])->name('absen.masuk');
    Route::post('/reset-password-akun', [ProfileController::class, 'resetPassword'])->name('profile.reset_password');
});
