<?php

namespace App\Http\Controllers;

use App\Services\KeuanganService;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Laporan bulanan di halaman web. Terbuka untuk semua pengguna login;
 * daftar nama penunggak hanya ditampilkan kepada bendahara.
 */
class LaporanController extends Controller
{
    public function bulanan(Request $request, KeuanganService $keuangan): View
    {
        $request->validate([
            'periode' => ['nullable', 'date_format:Y-m'],
        ], [
            'periode.date_format' => 'Periode harus berformat tahun-bulan, contoh 2026-10.',
        ]);

        $periode = $request->query('periode') ?: now()->format('Y-m');

        return view('laporan.bulanan', [
            'laporan' => $keuangan->laporanBulanan($periode),
        ]);
    }
}
