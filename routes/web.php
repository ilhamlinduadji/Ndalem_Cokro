<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// === ROUTE ILHAM ===


// === ROUTE ARIF ===
use App\Http\Controllers\PenyewaAuthController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\KalenderController;

Route::prefix('admin')->name('admin.')->middleware(['auth:admin', 'throttle:60,1'])->group(function () {
    Route::get('/kalender', [KalenderController::class, 'index'])->name('kalender.index');
    Route::post('/kalender/blokir', [KalenderController::class, 'store'])->name('kalender.store');
    Route::delete('/kalender/blokir/{id_blokir}', [KalenderController::class, 'destroy'])->name('kalender.destroy');
});

Route::get('/login', [PenyewaAuthController::class, 'showLogin'])->name('penyewa.login');
Route::get('/auth/google', [PenyewaAuthController::class, 'redirectGoogle'])->name('penyewa.google.redirect');
Route::get('/auth/google/callback', [PenyewaAuthController::class, 'handleGoogleCallback'])->name('penyewa.google.callback');
Route::get('/login/berhasil', [PenyewaAuthController::class, 'loginSuccess'])->name('penyewa.login.success');
Route::post('/logout-penyewa', [PenyewaAuthController::class, 'logout'])->name('penyewa.logout');

Route::get('/reservasi', [ReservasiController::class, 'index'])->name('reservasi.index');
Route::get('/reservasi/kalender-data', [ReservasiController::class, 'kalenderData'])->name('reservasi.kalender-data');
Route::post('/reservasi/cek-diskon', [ReservasiController::class, 'cekDiskon'])->name('reservasi.cek-diskon');
Route::post('/reservasi', [ReservasiController::class, 'store'])->name('reservasi.store');


// === ROUTE FARUQ ===
