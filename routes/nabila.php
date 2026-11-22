<?php

use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\TunggakanController;
use Illuminate\Support\Facades\Route;

// 1. Hanya bendahara: pengeluaran, tunggakan, dan riwayat transaksi.
Route::middleware(['auth', 'peran:bendahara'])->group(function () {
    Route::get('/pengeluaran', [ExpenseController::class, 'index'])->name('pengeluaran.index');
    Route::get('/pengeluaran/buat', [ExpenseController::class, 'create'])->name('pengeluaran.create');
    Route::post('/pengeluaran', [ExpenseController::class, 'store'])->name('pengeluaran.store');
    Route::get('/pengeluaran/{expense}/ubah', [ExpenseController::class, 'edit'])
        ->whereNumber('expense')->name('pengeluaran.edit');
    Route::put('/pengeluaran/{expense}', [ExpenseController::class, 'update'])
        ->whereNumber('expense')->name('pengeluaran.update');
    Route::post('/pengeluaran/{expense}/batalkan', [ExpenseController::class, 'batalkan'])
        ->whereNumber('expense')->name('pengeluaran.batalkan');

    Route::get('/tunggakan', [TunggakanController::class, 'index'])->name('tunggakan.index');
    Route::get('/tunggakan/pdf', [TunggakanController::class, 'pdf'])->name('tunggakan.pdf');
    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');
});

// 2. Semua pengguna yang sudah login (bendahara dan warga).
Route::middleware('auth')->group(function () {
    Route::get('/kas-rt', [ExpenseController::class, 'kasRt'])->name('pengeluaran.kas-rt');
    Route::get('/pengeluaran/{expense}', [ExpenseController::class, 'show'])
        ->whereNumber('expense')->name('pengeluaran.show');
    Route::get('/laporan/bulanan', [LaporanController::class, 'bulanan'])->name('laporan.bulanan');
    Route::get('/laporan/bulanan/pdf', [LaporanController::class, 'bulananPdf'])->name('laporan.bulanan.pdf');
});
