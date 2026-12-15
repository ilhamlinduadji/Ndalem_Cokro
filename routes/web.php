<?php

use App\Http\Controllers\HomepageController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\PenyewaAuthController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\KalenderController;

// === ROUTE ILHAM ===
Route::get('/', [HomepageController::class, 'index'])->name('home');

// === ROUTE ARIF ===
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

// === ROUTE FARUQ (ADMIN KELOLA PEMESANAN & LOG MIDTRANS) ===
Route::prefix('admin')->name('admin.')->middleware(['auth:admin', 'throttle:60,1'])->group(function () {
    Route::get('/reservasi', [PemesananController::class, 'index'])->name('reservasi.index');
    Route::patch('/reservasi/{id_reservasi}/status', [PemesananController::class, 'updateStatus'])->name('reservasi.update-status');
    Route::get('/reservasi/export', [PemesananController::class, 'export'])->name('reservasi.export');

    Route::get('/log-midtrans', [PemesananController::class, 'logMidtrans'])->name('log-midtrans.index');
    Route::post('/log-midtrans/sinkron', [PemesananController::class, 'sinkronMidtrans'])->name('log-midtrans.sinkron');
});

Route::prefix('admin')->name('admin.')->middleware(['auth:admin', 'throttle:60,1'])->group(function () {
    Route::get('/reservasi', [PemesananController::class, 'index'])->name('reservasi.index');
    Route::get('/reservasi/export', [PemesananController::class, 'export'])->name('reservasi.export');
    Route::get('/reservasi/{id_reservasi}', [PemesananController::class, 'show'])->name('reservasi.show');
    Route::patch('/reservasi/{id_reservasi}/status', [PemesananController::class, 'updateStatus'])->name('reservasi.update-status');

    Route::get('/log-midtrans', [PemesananController::class, 'logMidtrans'])->name('log-midtrans.index');
    Route::post('/log-midtrans/sinkron', [PemesananController::class, 'sinkronMidtrans'])->name('log-midtrans.sinkron');
    Route::get('/log-midtrans/{id_log}', [PemesananController::class, 'showLogMidtrans'])->name('log-midtrans.show');
});

Route::middleware('throttle:30,1')->group(function () {
    Route::get('/pembayaran/{kode_booking}', [PembayaranController::class, 'show'])->name('pembayaran.show');
    Route::get('/pembayaran/{kode_booking}/sukses', [PembayaranController::class, 'sukses'])->name('pembayaran.sukses');
});

Route::middleware('throttle:10,1')->group(function () {
    Route::get('/pembayaran/{kode_booking}/cek-status', [PembayaranController::class, 'cekStatus'])->name('pembayaran.cek-status');
    Route::post('/pembayaran/{kode_booking}/retry', [PembayaranController::class, 'retry'])->name('pembayaran.retry');
});

// Webhook dari server Midtrans (tanpa CSRF & throttle lebih longgar)
Route::post('/midtrans/webhook', [MidtransWebhookController::class, 'handle'])
    ->middleware('throttle:60,1')
    ->name('midtrans.webhook');

// HAPUS SETELAH ILHAM MERGE LOGIN ADMIN (Hanya aktif di APP_ENV=local)
if (app()->environment('local')) {
    Route::get('/dev/login-admin', function () {
        $admin = \App\Models\Admin::firstOrFail();
        auth('admin')->login($admin);
        request()->session()->regenerate();
        return redirect()->route('admin.reservasi.index');
    });
}