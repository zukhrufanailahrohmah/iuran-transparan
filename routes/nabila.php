<?php

use App\Http\Controllers\ExpenseController;
use Illuminate\Support\Facades\Route;

// 1. Hanya bendahara: mencatat, mengubah, dan membatalkan pengeluaran.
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
});

// 2. Semua pengguna yang sudah login (bendahara dan warga).
Route::middleware('auth')->group(function () {
    Route::get('/kas-rt', [ExpenseController::class, 'kasRt'])->name('pengeluaran.kas-rt');
    Route::get('/pengeluaran/{expense}', [ExpenseController::class, 'show'])
        ->whereNumber('expense')->name('pengeluaran.show');
});
