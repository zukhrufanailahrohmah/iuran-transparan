
<?php

use App\Http\Controllers\ContributionTypeController;
use App\Http\Controllers\ResidentController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    // Data warga: URL /warga, nama route residents.*
    Route::resource('warga', ResidentController::class)
        ->parameters(['warga' => 'resident'])
        ->names('residents')
        ->except(['destroy']);

    // Mengaktifkan atau menonaktifkan warga
    Route::patch('warga/{resident}/status', [ResidentController::class, 'ubahStatus'])
        ->name('residents.status');

    /*
    // Jenis iuran: URL /jenis-iuran, nama route contribution-types.*
    Route::resource('jenis-iuran', ContributionTypeController::class)
        ->parameters(['jenis-iuran' => 'contribution_type'])
        ->names('contribution-types')
        ->except(['show', 'destroy']);

    Route::patch('jenis-iuran/{contribution_type}/status', [ContributionTypeController::class, 'ubahStatus'])
        ->name('contribution-types.status');
    */
});
