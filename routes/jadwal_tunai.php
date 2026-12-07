<?php

use App\Http\Controllers\JadwalTunaiController;
use Illuminate\Support\Facades\Route;

// Warga: membuat dan membatalkan jadwal bayar cash
Route::middleware(['auth', 'peran:warga'])->group(function () {
    Route::get('/iuran-saya/tunai', [JadwalTunaiController::class, 'create'])->name('jadwal-tunai.create');
    Route::post('/iuran-saya/tunai', [JadwalTunaiController::class, 'store'])->name('jadwal-tunai.store');
    Route::post('/iuran-saya/tunai/{jadwal}/batal', [JadwalTunaiController::class, 'batal'])
        ->whereNumber('jadwal')->name('jadwal-tunai.batal');
});

// Bendahara: mengelola jadwal yang masuk
Route::middleware(['auth', 'peran:bendahara'])->group(function () {
    Route::get('/jadwal-tunai', [JadwalTunaiController::class, 'index'])->name('jadwal-tunai.index');
    Route::post('/jadwal-tunai/{jadwal}/setujui', [JadwalTunaiController::class, 'setujui'])
        ->whereNumber('jadwal')->name('jadwal-tunai.setujui');
    Route::post('/jadwal-tunai/{jadwal}/tolak', [JadwalTunaiController::class, 'tolak'])
        ->whereNumber('jadwal')->name('jadwal-tunai.tolak');
    Route::post('/jadwal-tunai/{jadwal}/selesai', [JadwalTunaiController::class, 'selesai'])
        ->whereNumber('jadwal')->name('jadwal-tunai.selesai');
});
