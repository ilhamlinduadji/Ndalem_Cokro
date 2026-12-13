<?php

use Illuminate\Support\Facades\Route;
// === ROUTE ARIF ===
use App\Http\Controllers\KalenderController;
use App\Http\Controllers\ReservasiController;

Route::get('/kalender-ketersediaan', [KalenderController::class, 'indexPublik'])->name('kalender.publik');
Route::get('/api/kalender-ketersediaan', [KalenderController::class, 'dataKalenderJson'])->name('kalender.json');

Route::prefix('reservasi')->name('reservasi.')->group(function () {
    Route::get('/', [ReservasiController::class, 'create'])->name('create');
    Route::post('/', [ReservasiController::class, 'store'])->name('store');
    Route::get('/{kode_booking}', [ReservasiController::class, 'show'])->name('show');
});

Route::prefix('admin/kalender')->name('admin.kalender.')->group(function () {
    Route::get('/', [KalenderController::class, 'indexAdmin'])->name('index');
    Route::post('/blokir', [KalenderController::class, 'simpanBlokir'])->name('blokir.simpan');
    Route::delete('/blokir/{idBlokir}', [KalenderController::class, 'hapusBlokir'])->name('blokir.hapus');
});
// === END ROUTE ARIF ===

Route::get('/', function () {
    return view('welcome');
});
