<?php

namespace App\Http\Controllers;

use App\Services\KeuanganService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Riwayat transaksi: uang masuk dan uang keluar digabung (bendahara).
 */
class RiwayatController extends Controller
{
    private const PER_HALAMAN = 15;

    public function index(Request $request, KeuanganService $keuangan): View
    {
        $request->validate([
            'tipe'    => ['nullable', Rule::in(['masuk', 'keluar'])],
            'periode' => ['nullable', 'date_format:Y-m'],
            'q'       => ['nullable', 'string', 'max:100'],
        ], [
            'tipe.in'             => 'Jenis transaksi tidak valid.',
            'periode.date_format' => 'Periode harus berformat tahun-bulan, contoh 2026-10.',
            'q.max'               => 'Kata pencarian maksimal 100 karakter.',
        ]);

        $semua = $keuangan->riwayat(
            $request->query('tipe'),
            $request->query('periode'),
            $request->query('q'),
        );

        $halaman = max(1, (int) $request->query('page', 1));

        $riwayat = new LengthAwarePaginator(
            $semua->forPage($halaman, self::PER_HALAMAN)->values(),
            $semua->count(),
            self::PER_HALAMAN,
            $halaman,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('riwayat.index', [
            'riwayat'       => $riwayat,
            'totalMasuk'    => (int) $semua->where('tipe', 'masuk')->sum('jumlah'),
            'totalKeluar'   => (int) $semua->where('tipe', 'keluar')->sum('jumlah'),
        ]);
    }
}
