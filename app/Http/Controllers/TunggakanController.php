<?php

namespace App\Http\Controllers;

use App\Models\ContributionType;
use App\Services\KeuanganService;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Daftar tunggakan per periode dan jenis iuran (bendahara).
 * Dihitung otomatis oleh KeuanganService, tidak disimpan di tabel sendiri.
 */
class TunggakanController extends Controller
{
    public function index(Request $request, KeuanganService $keuangan): View
    {
        $request->validate([
            'periode' => ['nullable', 'date_format:Y-m'],
            'jenis'   => ['nullable', 'integer', 'exists:contribution_types,id'],
        ], [
            'periode.date_format' => 'Periode harus berformat tahun-bulan, contoh 2026-10.',
            'jenis.integer'       => 'Jenis iuran tidak valid.',
            'jenis.exists'        => 'Jenis iuran yang dipilih tidak ditemukan.',
        ]);

        $periode = $request->query('periode') ?: now()->format('Y-m');
        $jenisId = $request->query('jenis') ? (int) $request->query('jenis') : null;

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
}
