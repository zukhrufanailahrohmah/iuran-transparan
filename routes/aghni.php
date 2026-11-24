<?php

use App\Http\Controllers\ArisanController;
use Illuminate\Support\Facades\Route;

// 1. Hanya bendahara: kelola putaran, setoran tunai, verifikasi, dan undian.
Route::middleware(['auth', 'peran:bendahara'])->group(function () {
    Route::get('/arisan', [ArisanController::class, 'index'])->name('arisan.index');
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

// 2. Hanya warga: Arisan Saya dan upload bukti transfer.
Route::middleware(['auth', 'peran:warga'])->group(function () {
    Route::get('/arisan-saya', [ArisanController::class, 'saya'])->name('arisan.saya');
    Route::post('/arisan-saya/putaran/{round}/setoran', [ArisanController::class, 'storeTransfer'])
        ->whereNumber('round')->name('arisan.setoran.transfer');
});

// 3. Semua yang sudah login: halaman detail putaran (URI dinamis).
Route::middleware('auth')->group(function () {
    Route::get('/arisan/putaran/{round}', [ArisanController::class, 'show'])
        ->whereNumber('round')->name('arisan.show');
});
