<?php

use App\Http\Controllers\PembayaranController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VerifikasiController;

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/pembayaran/tunai/buat', [PembayaranController::class, 'createTunai'])->name('pembayaran.create-tunai');
    Route::post('/pembayaran/tunai', [PembayaranController::class, 'storeTunai'])->name('pembayaran.store-tunai');
    Route::get('/verifikasi', [VerifikasiController::class, 'index'])->name('pembayaran.verifikasi');
    Route::post('/pembayaran/{payment}/setujui', [VerifikasiController::class, 'setujui'])->name('pembayaran.setujui');
    Route::post('/pembayaran/{payment}/tolak', [VerifikasiController::class, 'tolak'])->name('pembayaran.tolak');
    Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::post('/pembayaran/{payment}/batalkan', [PembayaranController::class, 'batalkan'])->name('pembayaran.batalkan');
});

Route::middleware(['auth', 'role:warga'])->group(function () {
    Route::get('/iuran-saya/transfer/buat', [PembayaranController::class, 'createTransfer'])->name('pembayaran.create-transfer');
    Route::post('/iuran-saya/transfer', [PembayaranController::class, 'storeTransfer'])->name('pembayaran.store-transfer');
});