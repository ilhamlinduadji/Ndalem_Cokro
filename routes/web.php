<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KalenderController;
use App\Http\Controllers\KelolaWebController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PemesananController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/admin/login');

// === ROUTE ILHAM ===
Route::get('/admin/login', [AdminAuthController::class, 'create'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'store'])->middleware('throttle:5,1')->name('admin.login.store');
Route::post('/admin/logout', [AdminAuthController::class, 'destroy'])->middleware('auth:admin')->name('admin.logout');

Route::middleware('auth:admin')->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/informasi-website', [KelolaWebController::class, 'index'])->name('informasi.index');
});

// === ROUTE ARIF ===
Route::middleware('auth:admin')->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/kalender', [KalenderController::class, 'index'])->name('kalender.index');
    Route::post('/kalender/blokir', [KalenderController::class, 'store'])->name('kalender.store');
    Route::delete('/kalender/blokir/{blokirJadwal}', [KalenderController::class, 'destroy'])->name('kalender.destroy');
});

// === ROUTE FARUQ ===
Route::middleware('auth:admin')->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/reservasi', [PemesananController::class, 'index'])->name('reservasi.index');
    Route::get('/reservasi/{reservasi}', [PemesananController::class, 'show'])->name('reservasi.show');
    Route::post('/reservasi/{reservasi}/batal', [PemesananController::class, 'cancel'])->name('reservasi.cancel');
    Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::get('/pembayaran/{pembayaran}', [PembayaranController::class, 'show'])->name('pembayaran.show');
});
