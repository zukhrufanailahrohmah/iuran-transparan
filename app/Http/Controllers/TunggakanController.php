<?php

namespace App\Http\Controllers;

use App\Models\ContributionType;
use App\Services\KeuanganService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

/**
 * Daftar tunggakan per periode dan jenis iuran (bendahara): halaman web dan PDF.
 * Dihitung otomatis oleh KeuanganService, tidak disimpan di tabel sendiri.
 */
class TunggakanController extends Controller
{
    public function index(Request $request, KeuanganService $keuangan): View
    {
        [$periode, $jenisId] = $this->filter($request);

        $penunggak = $keuangan->daftarPenunggak($periode, $jenisId);

        return view('tunggakan.index', [
            'periode'   => $periode,
            'label'     => $keuangan->labelPeriode($periode),
            'jenisId'   => $jenisId,
            'jenisList' => ContributionType::aktif()->orderBy('nama')->get(),
            'penunggak' => $penunggak,
            'jumlah'    => $penunggak->count(),
            'total'     => (int) $penunggak->sum('total'),
        ]);
    }

    public function pdf(Request $request, KeuanganService $keuangan): Response
    {
        [$periode, $jenisId] = $this->filter($request);

        $penunggak = $keuangan->daftarPenunggak($periode, $jenisId);

        $pdf = Pdf::loadView('pdf.daftar-tunggakan', [
            'label'     => $keuangan->labelPeriode($periode),
            'namaJenis' => $jenisId ? ContributionType::find($jenisId)?->nama : null,
            'penunggak' => $penunggak,
            'jumlah'    => $penunggak->count(),
            'total'     => (int) $penunggak->sum('total'),
            'dicetak'   => now(),
        ])->setPaper('a4');

        return $pdf->download("daftar-tunggakan-{$periode}.pdf");
    }

    /** @return array{0: string, 1: int|null} */
    private function filter(Request $request): array
    {
        $request->validate([
            'periode' => ['nullable', 'date_format:Y-m'],
            'jenis'   => ['nullable', 'integer', 'exists:contribution_types,id'],
        ], [
            'periode.date_format' => 'Periode harus berformat tahun-bulan, contoh 2026-10.',
            'jenis.integer'       => 'Jenis iuran tidak valid.',
            'jenis.exists'        => 'Jenis iuran yang dipilih tidak ditemukan.',
        ]);

        return [
            $request->query('periode') ?: now()->format('Y-m'),
            $request->query('jenis') ? (int) $request->query('jenis') : null,
        ];
    }
}
