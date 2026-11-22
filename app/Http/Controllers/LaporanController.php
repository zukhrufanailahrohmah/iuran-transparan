<?php

namespace App\Http\Controllers;

use App\Services\KeuanganService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

/**
 * Laporan bulanan: halaman web dan PDF. Terbuka untuk semua pengguna login;
 * daftar nama penunggak hanya ditampilkan kepada bendahara.
 * Web dan PDF memakai data yang sama dari KeuanganService, jadi angkanya selalu konsisten.
 */
class LaporanController extends Controller
{
    public function bulanan(Request $request, KeuanganService $keuangan): View
    {
        $periode = $this->periode($request);

        return view('laporan.bulanan', [
            'laporan' => $keuangan->laporanBulanan($periode),
        ]);
    }

    public function bulananPdf(Request $request, KeuanganService $keuangan): Response
    {
        $periode = $this->periode($request);

        $pdf = Pdf::loadView('pdf.laporan-bulanan', [
            'laporan'   => $keuangan->laporanBulanan($periode),
            'bendahara' => $request->user()->peran === 'bendahara',
            'dicetak'   => now(),
        ])->setPaper('a4');

        return $pdf->download("laporan-kas-rt-{$periode}.pdf");
    }

    /** Validasi dan ambil periode (YYYY-MM). Kosong = bulan berjalan. */
    private function periode(Request $request): string
    {
        $request->validate([
            'periode' => ['nullable', 'date_format:Y-m'],
        ], [
            'periode.date_format' => 'Periode harus berformat tahun-bulan, contoh 2026-10.',
        ]);

        return $request->query('periode') ?: now()->format('Y-m');
    }
}
