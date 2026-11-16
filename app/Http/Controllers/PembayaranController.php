<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePembayaranTunaiRequest;
use App\Http\Requests\StorePembayaranTransferRequest;
use App\Models\ContributionType;   // sesuaikan
use App\Models\Payment;
use App\Models\Resident;     // sesuaikan
use App\Http\Requests\BatalkanPembayaranRequest;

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

    public function createTransfer()
    {
    return view('pembayaran.create-transfer', [
        'jenisIuran' => ContributionType::orderBy('nama')->get(),
    ]);
    }

    public function storeTransfer(StorePembayaranTransferRequest $request)
    {
    $resident = Resident::where('user_id', $request->user()->id)->firstOrFail();
    $path = $request->file('bukti_transfer')->store('bukti-transfer', 'public');

    Payment::create([
        'resident_id'          => $resident->id,
        'contribution_type_id' => $request->contribution_type_id,
        'periode'              => $request->periode,
        'jumlah'               => $request->jumlah,
        'metode'               => 'transfer_manual',
        'status'               => 'menunggu_verifikasi',
        'bukti_transfer'       => $path,
        'dibayar_pada'         => now(),
    ]);

    return redirect()->route('pembayaran.create-transfer')
        ->with('success', 'Bukti terkirim. Menunggu verifikasi bendahara.');
    }

    public function index() 
    {
    $payments = Payment::with(['resident', 'contributionType'])
        ->where('status', 'lunas')
        ->latest()
        ->paginate(10);

    return view('pembayaran.index', compact('payments'));
    }

    public function batalkan(BatalkanPembayaranRequest $request, Payment $payment)
    {
    if ($payment->status !== 'lunas') {
        return back()->with('error', 'Hanya pembayaran berstatus lunas yang bisa dibatalkan.');
    }

    $payment->update([
        'status'             => 'dibatalkan',
        'catatan_verifikasi' => $request->catatan_verifikasi,
    ]);

    return back()->with('success', 'Pembayaran dibatalkan. Datanya tetap tersimpan.');
    }
}
