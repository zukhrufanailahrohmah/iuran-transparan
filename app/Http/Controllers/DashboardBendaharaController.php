<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Resident;
use App\Services\KeuanganService;
use Illuminate\View\View;

class DashboardBendaharaController extends Controller
{
    public function index(KeuanganService $keuangan): View
    {
        $totalPemasukan = $keuangan->totalPemasukan();
        $totalPengeluaran = $keuangan->totalPengeluaran();
        $saldoKas = $keuangan->saldoKas();
        $jumlahPenunggak = $keuangan->jumlahPenunggak();

        $totalWarga = Resident::aktif()->count();

        $menungguVerifikasi = Payment::where(
            'status',
            'menunggu_verifikasi'
        )->count();

        $aktivitasTerbaru = Payment::with([
            'resident',
            'contributionType'
        ])
            ->latest()
            ->take(5)
            ->get();

        return view('bendahara.dashboard', compact(
            'totalPemasukan',
            'totalPengeluaran',
            'saldoKas',
            'jumlahPenunggak',
            'totalWarga',
            'menungguVerifikasi',
            'aktivitasTerbaru'
        ));
    }
}
