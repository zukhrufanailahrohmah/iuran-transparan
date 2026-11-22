<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Resident;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class KuitansiController extends Controller
{
    public function unduh(Request $request, Payment $payment)
    {
        $user = $request->user();

        // Warga hanya boleh mengunduh miliknya; bendahara boleh semua.
        if ($user->peran !== 'bendahara') {
            $resident = Resident::where('user_id', $user->id)->first();
            abort_unless($resident && $resident->id === $payment->resident_id, 403);
        }

        // Kuitansi hanya untuk pembayaran lunas.
        abort_unless($payment->status === 'lunas', 403, 'Kuitansi hanya tersedia untuk pembayaran yang sudah lunas.');

        $payment->load(['resident', 'contributionType', 'verifikator']);
        $nomor = 'KWT-'.str_pad($payment->id, 6, '0', STR_PAD_LEFT);

        return Pdf::loadView('pdf.kuitansi', compact('payment', 'nomor'))
            ->setPaper('a5', 'landscape')
            ->download($nomor.'.pdf');
    }
}