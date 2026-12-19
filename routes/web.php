<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomepageController;
use App\Http\Controllers\InformasiWebController;
use App\Http\Controllers\KalenderController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\PenyewaAuthController;
use App\Http\Controllers\ReservasiController;
use Illuminate\Support\Facades\Route;

// ============================================================
// === ROUTE PUBLIK — BERANDA & INFORMASI ===
// ============================================================

Route::get('/', [HomepageController::class, 'index'])->name('home');
Route::get('/tentang-kami', [HomepageController::class, 'tentang'])->name('public.tentang');
Route::get('/rumah-fasilitas', [HomepageController::class, 'rumahFasilitas'])->name('public.rumah');
Route::get('/faq', [HomepageController::class, 'faq'])->name('public.faq');
Route::get('/kontak', [HomepageController::class, 'kontak'])->name('public.kontak');

// ============================================================
// === ROUTE ADMIN — AUTH, DASHBOARD & INFORMASI WEBSITE ===
// ============================================================

// Admin Auth — public (tidak butuh login)
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->middleware('throttle:5,1')->name('admin.login.submit');
Route::get('/admin/lupa-password', [AdminAuthController::class, 'showForgotPassword'])->name('admin.password.request');
Route::post('/admin/lupa-password', [AdminAuthController::class, 'verifyAccount'])->middleware('throttle:5,1')->name('admin.password.verify');
Route::post('/admin/reset-password', [AdminAuthController::class, 'resetPassword'])->middleware('throttle:5,1')->name('admin.password.update');

// Admin Protected — butuh login admin
Route::middleware(['auth:admin', 'throttle:60,1'])->group(function (): void {
    Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    Route::prefix('admin')->name('admin.')->group(function (): void {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Sub-halaman 1: Beranda & Lokasi
        Route::get('/informasi-website', [InformasiWebController::class, 'index'])->name('informasi.index');
        Route::put('/informasi-website', [InformasiWebController::class, 'update'])->name('informasi.update');

        // Sub-halaman 2: Tentang Kami
        Route::get('/informasi-website/tentang-kami', [InformasiWebController::class, 'tentang'])->name('informasi.tentang');
        Route::put('/informasi-website/tentang-kami', [InformasiWebController::class, 'updateTentang'])->name('informasi.tentang.update');

        // Sub-halaman 3: Rumah, Fasilitas & Galeri Foto
        Route::get('/informasi-website/rumah', [InformasiWebController::class, 'rumahIndex'])->name('informasi.rumah.index');
        Route::get('/informasi-website/rumah/create', [InformasiWebController::class, 'createRumah'])->name('informasi.rumah.create');
        Route::post('/informasi-website/rumah', [InformasiWebController::class, 'storeRumah'])->name('informasi.rumah.store');
        Route::get('/informasi-website/rumah/{id_rumah}/edit', [InformasiWebController::class, 'editRumah'])->name('informasi.rumah.edit');
        Route::put('/informasi-website/rumah/{id_rumah}', [InformasiWebController::class, 'updateRumah'])->name('informasi.rumah.update');
        Route::post('/informasi-website/rumah/{id_rumah}/foto', [InformasiWebController::class, 'storeFotoRumah'])->name('informasi.rumah.foto.store');
        Route::delete('/informasi-website/rumah/{id_rumah}/foto/{id_foto}', [InformasiWebController::class, 'destroyFotoRumah'])->name('informasi.rumah.foto.destroy');
    });
});

// ============================================================
// === ROUTE ARIF — KELOLA KALENDER ADMIN ===
// ============================================================

Route::prefix('admin')->name('admin.')->middleware(['auth:admin', 'throttle:60,1'])->group(function () {
    Route::get('/kalender', [KalenderController::class, 'index'])->name('kalender.index');
    Route::post('/kalender/blokir', [KalenderController::class, 'store'])->name('kalender.store');
    Route::delete('/kalender/blokir/{id_blokir}', [KalenderController::class, 'destroy'])->name('kalender.destroy');
});

// ============================================================
// === ROUTE PUBLIK PENYEWA ===
// ============================================================

// Auth penyewa (Google OAuth)
Route::get('/login', [PenyewaAuthController::class, 'showLogin'])->name('penyewa.login');
Route::get('/auth/google', [PenyewaAuthController::class, 'redirectGoogle'])->name('penyewa.google.redirect');
Route::get('/auth/google/callback', [PenyewaAuthController::class, 'handleGoogleCallback'])->name('penyewa.google.callback');
Route::get('/login/berhasil', [PenyewaAuthController::class, 'loginSuccess'])->name('penyewa.login.success');
Route::post('/logout-penyewa', [PenyewaAuthController::class, 'logout'])->name('penyewa.logout');

// Reservasi & Pembayaran — wajib login Google (guard: penyewa)
Route::middleware('auth:penyewa')->group(function () {
    Route::get('/reservasi', [ReservasiController::class, 'index'])->name('reservasi.index');
    Route::get('/reservasi/kalender-data', [ReservasiController::class, 'kalenderData'])->name('reservasi.kalender-data');
    Route::post('/reservasi/cek-diskon', [ReservasiController::class, 'cekDiskon'])->middleware('throttle:20,1')->name('reservasi.cek-diskon');
    Route::post('/reservasi', [ReservasiController::class, 'store'])->middleware('throttle:15,1')->name('reservasi.store');

    Route::middleware('throttle:30,1')->group(function () {
        Route::get('/pembayaran/{kode_booking}', [PembayaranController::class, 'show'])->name('pembayaran.show');
        Route::get('/pembayaran/{kode_booking}/sukses', [PembayaranController::class, 'sukses'])->name('pembayaran.sukses');
    });

    Route::middleware('throttle:10,1')->group(function () {
        Route::get('/pembayaran/{kode_booking}/cek-status', [PembayaranController::class, 'cekStatus'])->name('pembayaran.cek-status');
        Route::post('/pembayaran/{kode_booking}/retry', [PembayaranController::class, 'retry'])->name('pembayaran.retry');
    });
});

// ============================================================
// === ROUTE FARUQ — RESERVASI ADMIN & LOG MIDTRANS ===
// ============================================================

Route::prefix('admin')->name('admin.')->middleware(['auth:admin', 'throttle:60,1'])->group(function () {
    Route::get('/reservasi', [PemesananController::class, 'index'])->name('reservasi.index');
    Route::get('/reservasi/export', [PemesananController::class, 'export'])->name('reservasi.export');
    Route::get('/reservasi/{id_reservasi}', [PemesananController::class, 'show'])->name('reservasi.show');
    Route::patch('/reservasi/{id_reservasi}/status', [PemesananController::class, 'updateStatus'])->name('reservasi.update-status');

    Route::get('/log-midtrans', [PemesananController::class, 'logMidtrans'])->name('log-midtrans.index');
    Route::post('/log-midtrans/sinkron', [PemesananController::class, 'sinkronMidtrans'])->name('log-midtrans.sinkron');
    Route::get('/log-midtrans/{id_log}', [PemesananController::class, 'showLogMidtrans'])->name('log-midtrans.show');
});

// ============================================================
// === MIDTRANS WEBHOOK ===
// ============================================================

Route::post('/midtrans/webhook', [MidtransWebhookController::class, 'handle'])
    ->middleware('throttle:60,1')
    ->name('midtrans.webhook');