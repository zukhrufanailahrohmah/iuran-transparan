<?php

use App\Http\Controllers\ArisanController;
use App\Http\Controllers\ArisanPendaftaranController;
use App\Http\Controllers\ArisanPeriodeController;
use Illuminate\Support\Facades\Route;

// 1. Hanya bendahara: kelola periode, verifikasi pendaftaran dan setoran, putaran, dan undian.
Route::middleware(['auth', 'peran:bendahara'])->group(function () {
    Route::get('/arisan', [ArisanController::class, 'index'])->name('arisan.index');

    // Periode (1 periode = 1 tahun)
    Route::post('/arisan/periode', [ArisanPeriodeController::class, 'buka'])->name('arisan.periode.buka');
    Route::post('/arisan/periode/tutup', [ArisanPeriodeController::class, 'tutup'])->name('arisan.periode.tutup');

    // Verifikasi pendaftaran peserta
    Route::get('/arisan/pendaftaran', [ArisanPendaftaranController::class, 'index'])->name('arisan.pendaftaran.index');
    Route::post('/arisan/pendaftaran/{registration}/setujui', [ArisanPendaftaranController::class, 'setujui'])
        ->whereNumber('registration')->name('arisan.pendaftaran.setujui');
    Route::post('/arisan/pendaftaran/{registration}/tolak', [ArisanPendaftaranController::class, 'tolak'])
        ->whereNumber('registration')->name('arisan.pendaftaran.tolak');

    // Putaran, setoran, dan undian
    Route::get('/arisan/putaran/buat', [ArisanController::class, 'create'])->name('arisan.create');
    Route::post('/arisan/putaran', [ArisanController::class, 'store'])->name('arisan.store');
    Route::post('/arisan/putaran/{round}/setoran/tunai', [ArisanController::class, 'storeTunai'])
        ->whereNumber('round')->name('arisan.setoran.tunai');
    Route::post('/arisan/putaran/{round}/undi', [ArisanController::class, 'undi'])
        ->whereNumber('round')->name('arisan.undi');
    Route::post('/arisan/setoran/{payment}/setujui', [ArisanController::class, 'setujui'])
        ->whereNumber('payment')->name('arisan.setoran.setujui');
    Route::post('/arisan/setoran/{payment}/tolak', [ArisanController::class, 'tolak'])
        ->whereNumber('payment')->name('arisan.setoran.tolak');
});

// 2. Hanya warga: Arisan Saya, pendaftaran, dan upload bukti transfer.
Route::middleware(['auth', 'peran:warga'])->group(function () {
    Route::get('/arisan-saya', [ArisanController::class, 'saya'])->name('arisan.saya');
    Route::post('/arisan-saya/daftar', [ArisanPendaftaranController::class, 'store'])->name('arisan.daftar');
    Route::post('/arisan-saya/putaran/{round}/setoran', [ArisanController::class, 'storeTransfer'])
        ->whereNumber('round')->name('arisan.setoran.transfer');
});

// 3. Semua yang sudah login: halaman detail (URI dinamis) dan arsip.
Route::middleware('auth')->group(function () {
    Route::get('/arisan/putaran/{round}', [ArisanController::class, 'show'])
        ->whereNumber('round')->name('arisan.show');

    Route::get('/arisan/arsip', [ArisanPeriodeController::class, 'arsipIndex'])->name('arisan.arsip.index');
    Route::get('/arisan/arsip/{period}', [ArisanPeriodeController::class, 'arsipShow'])
        ->whereNumber('period')->name('arisan.arsip.show');
    Route::get('/arisan/arsip/{period}/pdf', [ArisanPeriodeController::class, 'arsipPdf'])
        ->whereNumber('period')->name('arisan.arsip.pdf');
});
