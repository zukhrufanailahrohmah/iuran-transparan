<?php

use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\VerifikasiController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContributionTypeController;
use App\Http\Controllers\KuitansiController;
use App\Http\Controllers\MidtransNotifikasiController;
use App\Http\Controllers\PembayaranOnlineController;

// 1. Hanya bendahara
Route::middleware(['auth', 'peran:bendahara'])->group(function () {
    Route::get('/pembayaran/tunai/buat', [PembayaranController::class, 'createTunai'])->name('pembayaran.create-tunai');
    Route::post('/pembayaran/tunai', [PembayaranController::class, 'storeTunai'])->name('pembayaran.store-tunai');
    Route::get('/verifikasi', [VerifikasiController::class, 'index'])->name('pembayaran.verifikasi');
    Route::post('/pembayaran/{payment}/setujui', [VerifikasiController::class, 'setujui'])->name('pembayaran.setujui');
    Route::post('/pembayaran/{payment}/tolak', [VerifikasiController::class, 'tolak'])->name('pembayaran.tolak');
    Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::post('/pembayaran/{payment}/batalkan', [PembayaranController::class, 'batalkan'])->name('pembayaran.batalkan');
    Route::resource('jenis-iuran', ContributionTypeController::class)
    ->parameters(['jenis-iuran' => 'contribution_type'])
    ->names('iuran')
    ->except(['show', 'destroy']);
    Route::patch('jenis-iuran/{contribution_type}/status', [ContributionTypeController::class, 'ubahStatus'])
    ->name('iuran.status');
});

// 2. Hanya warga
Route::middleware(['auth', 'peran:warga'])->group(function () {
    Route::get('/iuran-saya', [PembayaranController::class, 'saya'])->name('pembayaran.saya');
    Route::get('/riwayat-pembayaran', [PembayaranController::class, 'riwayat'])
    ->name('pembayaran.riwayat');
    Route::get('/iuran-saya/transfer/buat', [PembayaranController::class, 'createTransfer'])->name('pembayaran.create-transfer');
    Route::post('/iuran-saya/transfer', [PembayaranController::class, 'storeTransfer'])->name('pembayaran.store-transfer');
    Route::get('/iuran-saya/online/buat', [PembayaranOnlineController::class, 'create'])->name('pembayaran.online.buat');
    Route::post('/iuran-saya/online', [PembayaranOnlineController::class, 'store'])->name('pembayaran.online.store');
    Route::get('/iuran-saya/online/{payment}', [PembayaranOnlineController::class, 'bayar'])->whereNumber('payment')->name('pembayaran.online.bayar');
    Route::post('/iuran-saya/online/{payment}/simulasi', [PembayaranOnlineController::class, 'simulasi'])->whereNumber('payment')->name('pembayaran.online.simulasi');
    Route::post('/iuran-saya/online/{payment}/cek', [PembayaranOnlineController::class, 'cekStatus'])->whereNumber('payment')->name('pembayaran.online.cek');
    Route::get('/iuran-saya/riwayat', [PembayaranController::class, 'riwayat'])->name('pembayaran.riwayat');
});

// 3. Semua yang sudah login (bendahara dan warga); pembatasan di controller
Route::middleware('auth')->group(function () {
    Route::get('/pembayaran/{payment}', [PembayaranController::class, 'show'])
        ->whereNumber('payment')
        ->name('pembayaran.show');
        Route::get('/pembayaran/{payment}/kuitansi', [KuitansiController::class, 'unduh'])
        ->whereNumber('payment')
        ->name('pembayaran.kuitansi');
});

// 4. Midtrans notifikasi (tidak perlu login)
Route::post('/midtrans/notifikasi', MidtransNotifikasiController::class)->name('pembayaran.notifikasi');