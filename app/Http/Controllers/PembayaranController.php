<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePembayaranTunaiRequest;
use App\Models\ContributionType;   // sesuaikan
use App\Models\Payment;
use App\Models\Resident;     // sesuaikan

class PembayaranController extends Controller
{
    public function createTunai()
    {
        return view('pembayaran.create-tunai', [
            'residents'  => Resident::orderBy('nama')->get(),
            'ContributionType' => ContributionType::orderBy('nama')->get(),
        ]);
    }

    public function storeTunai(StorePembayaranTunaiRequest $request)
    {
        Payment::create([
            ...$request->validated(),
            'metode'            => 'tunai',
            'status'            => 'lunas',
            'diverifikasi_oleh' => auth()->id(),
            'diverifikasi_pada' => now(),
            'dibayar_pada'      => now(),
        ]);

        // sementara kembali ke form; nanti diganti ke pembayaran.show
        return redirect()->route('pembayaran.create-tunai')
            ->with('success', 'Pembayaran tunai tercatat dan langsung lunas.');
    }
}