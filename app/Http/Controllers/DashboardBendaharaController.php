<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Resident;
use Illuminate\View\View;

class DashboardBendaharaController extends Controller
{
    public function index(): View
    {
        // Total pemasukan dari pembayaran yang sudah lunas.
        $totalPemasukan = Payment::where('status', 'lunas')
            ->sum('jumlah');

        // Total warga yang masih aktif.
        $totalWarga = Resident::aktif()->count();

        // Jumlah pembayaran yang menunggu verifikasi.
        $menungguVerifikasi = Payment::where(
            'status',
            'menunggu_verifikasi'
        )->count();

        // Aktivitas pembayaran terbaru.
        $aktivitasTerbaru = Payment::with([
            'resident',
            'contributionType',
        ])
            ->latest()
            ->take(5)
            ->get();

        return view('bendahara.dashboard', compact(
            'totalPemasukan',
            'totalWarga',
            'menungguVerifikasi',
            'aktivitasTerbaru'
        ));
    }
}
