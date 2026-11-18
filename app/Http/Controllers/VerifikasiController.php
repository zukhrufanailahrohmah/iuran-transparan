<?php

namespace App\Http\Controllers;

use App\Http\Requests\TolakPembayaranRequest;
use App\Models\Payment;

class VerifikasiController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['resident', 'contributionType'])
            ->where('status', 'menunggu_verifikasi')
            ->oldest()
            ->paginate(10);

        return view('pembayaran.verifikasi', compact('payments'));
    }

    public function setujui(Payment $payment)
    {
        if ($payment->status !== 'menunggu_verifikasi') {
            return back()->with('error', 'Pembayaran ini sudah diproses.');
        }

        // Aturan: satu warga + iuran + periode hanya boleh lunas sekali.
        $sudahLunas = Payment::where('resident_id', $payment->resident_id)
            ->where('contribution_type_id', $payment->contribution_type_id)
            ->where('periode', $payment->periode)
            ->where('status', 'lunas')
            ->exists();

        if ($sudahLunas) {
            return back()->with('error', 'Warga ini sudah lunas untuk iuran dan periode tersebut.');
        }

        $payment->update([
            'status'            => 'lunas',
            'diverifikasi_oleh' => auth()->id(),
            'diverifikasi_pada' => now(),
        ]);

        return back()->with('success', 'Pembayaran disetujui dan berstatus lunas.');
    }

    public function tolak(TolakPembayaranRequest $request, Payment $payment)
    {
        if ($payment->status !== 'menunggu_verifikasi') {
            return back()->with('error', 'Pembayaran ini sudah diproses.');
        }

        $payment->update([
            'status'             => 'ditolak',
            'catatan_verifikasi' => $request->catatan_verifikasi,
            'diverifikasi_oleh'  => auth()->id(),
            'diverifikasi_pada'  => now(),
        ]);

        return back()->with('success', 'Pembayaran ditolak.');
    }
}