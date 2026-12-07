
<?php

use App\Http\Controllers\DashboardBendaharaController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Dashboard berdasarkan peran pengguna
Route::middleware(['auth'])->group(function () {

    // Dashboard utama
    Route::get('/dashboard', function () {
        if (auth()->user()->peran === 'bendahara') {
            return redirect()->route('bendahara.dashboard');
        }

        return redirect()->route('warga.dashboard');
    })->name('dashboard');

    // Halaman Bendahara
    Route::middleware('peran:bendahara')->group(function () {
        Route::get(
            '/bendahara/dashboard',
            [DashboardBendaharaController::class, 'index']
        )->name('bendahara.dashboard');
    });

    // Halaman Warga
    Route::middleware('peran:warga')->group(function () {
        Route::get('/warga/dashboard', function () {
            $warga = \App\Models\Resident::where('user_id', auth()->id())->first();

            $hitung = fn (string $status) => $warga
                ? \App\Models\Payment::where('resident_id', $warga->id)->where('status', $status)->count()
                : 0;

            return view('warga.dashboard', [
                'jumlahLunas'    => $hitung('lunas'),
                'jumlahMenunggu' => $hitung('menunggu_verifikasi'),
            ]);
        })->name('warga.dashboard');
    });

    // Profil pengguna
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

// File route lainnya
require __DIR__.'/auth.php';
require __DIR__.'/warga_iuran.php';
require __DIR__.'/ani.php';
require __DIR__.'/nabila.php';
require __DIR__.'/aghni.php';
require __DIR__.'/jadwal_tunai.php';