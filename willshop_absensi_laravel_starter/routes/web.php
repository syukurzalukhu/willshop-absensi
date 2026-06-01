<?php

use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/karyawan', [AdminController::class, 'karyawanIndex'])->name('karyawan.index');
    Route::get('/karyawan/create', [AdminController::class, 'karyawanCreate'])->name('karyawan.create');
    Route::post('/karyawan', [AdminController::class, 'karyawanStore'])->name('karyawan.store');
    Route::get('/karyawan/{user}/edit', [AdminController::class, 'karyawanEdit'])->name('karyawan.edit');
    Route::put('/karyawan/{user}', [AdminController::class, 'karyawanUpdate'])->name('karyawan.update');
    Route::patch('/karyawan/{user}/toggle-status', [AdminController::class, 'toggleStatus'])->name('karyawan.toggle-status');
    Route::patch('/karyawan/{user}/reset-password', [AdminController::class, 'resetPassword'])->name('karyawan.reset-password');

    Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');

    Route::get('/rekap-absensi', [AdminController::class, 'rekap'])->name('rekap');
    Route::get('/rekap-absensi/export/excel', [ExportController::class, 'absensiExcel'])->name('rekap.export.excel');
    Route::get('/rekap-absensi/export/pdf', [ExportController::class, 'absensiPdf'])->name('rekap.export.pdf');
    Route::get('/absensi/{absensi}/edit', [AdminController::class, 'editAbsensi'])->name('absensi.edit');
    Route::put('/absensi/{absensi}', [AdminController::class, 'updateAbsensi'])->name('absensi.update');

    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
    Route::get('/activity-logs/export/excel', [ExportController::class, 'activityLogsExcel'])->name('activity-logs.export.excel');
});

Route::middleware(['auth', 'role:karyawan'])->prefix('karyawan')->name('karyawan.')->group(function () {
    Route::get('/dashboard', [KaryawanController::class, 'dashboard'])->name('dashboard');

    Route::get('/absensi/masuk', [AbsensiController::class, 'masuk'])->name('absensi.masuk');
    Route::post('/absensi/masuk', [AbsensiController::class, 'storeMasuk'])->middleware('throttle:1,5')->name('absensi.masuk.store');
    Route::get('/absensi/pulang', [AbsensiController::class, 'pulang'])->name('absensi.pulang');
    Route::post('/absensi/pulang', [AbsensiController::class, 'storePulang'])->middleware('throttle:1,5')->name('absensi.pulang.store');

    Route::get('/riwayat', [KaryawanController::class, 'riwayat'])->name('riwayat');
    Route::get('/riwayat/pdf', [ExportController::class, 'riwayatPribadiPdf'])->name('riwayat.pdf');

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
});
