<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\ZonaController;
use App\Http\Controllers\Admin\AbsensiController as AdminAbsensiController;

Route::get('/', fn() => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('guru', GuruController::class)->parameters(['guru' => 'guru']);
    Route::get('/zona', [ZonaController::class, 'index'])->name('zona.index');
    Route::post('/zona', [ZonaController::class, 'store'])->name('zona.store');
    Route::get('/absensi/riwayat', [AdminAbsensiController::class, 'index'])->name('absensi.riwayat');
    Route::get('/absensi/riwayat/excel', [AdminAbsensiController::class, 'exportExcel'])->name('absensi.riwayat.excel');
    Route::get('/absensi/riwayat/pdf', [AdminAbsensiController::class, 'exportPdf'])->name('absensi.riwayat.pdf');
});

Route::middleware(['auth', 'role:guru'])->group(function () {
    Route::get('/absensi', [AbsensiController::class, 'index'])->name('guru.absensi');
    Route::get('/absensi/riwayat', [AbsensiController::class, 'riwayat'])->name('guru.riwayat');
    Route::get('/absensi/riwayat/excel', [AbsensiController::class, 'exportRiwayatExcel'])->name('guru.riwayat.excel');
    Route::get('/absensi/riwayat/pdf', [AbsensiController::class, 'exportRiwayatPdf'])->name('guru.riwayat.pdf');
    Route::post('/absensi/masuk', [AbsensiController::class, 'absenMasuk'])->name('absensi.masuk');
    Route::post('/absensi/pulang', [AbsensiController::class, 'absenPulang'])->name('absensi.pulang');
});
