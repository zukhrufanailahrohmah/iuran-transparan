<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePembayaranTunaiRequest;
use App\Http\Requests\StorePembayaranTransferRequest;
use App\Models\ContributionType;   // sesuaikan
use App\Models\Payment;
use App\Models\Resident;     // sesuaikan
use App\Http\Requests\BatalkanPembayaranRequest;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function createTunai()
    {
        return view('pembayaran.create-tunai', [
            'residents'  => Resident::orderBy('nama')->get(),
            'jenisIuran' => ContributionType::orderBy('nama')->get(),
        ]);
    }

    public function storeTunai(StorePembayaranTunaiRequest $request)
    {
    $payment = Payment::create([
        ...$request->validated(),
        'metode'            => 'tunai',
        'status'            => 'lunas',
        'diverifikasi_oleh' => auth()->id(),
        'diverifikasi_pada' => now(),
        'dibayar_pada'      => now(),
    ]);

    return redirect()->route('pembayaran.show', $payment)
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

    return redirect()->route('pembayaran.saya')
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

    public function show(Request $request, Payment $payment)
    {
    $user = $request->user();

    if ($user->peran !== 'bendahara') {
        $resident = Resident::where('user_id', $user->id)->first();
        abort_unless($resident && $resident->id === $payment->resident_id, 403);
    }

    $payment->load(['resident', 'contributionType']);

    return view('pembayaran.show', compact('payment'));
    }

    public function saya(Request $request)
    {
        $resident = Resident::where('user_id', $request->user()->id)->first();
        $periode = now()->format('Y-m');

        $paymentsBulanIni = $resident
            ? Payment::where('resident_id', $resident->id)->where('periode', $periode)->get()
            : collect();

        // Satu baris per iuran aktif: pilih lunas dulu, lalu menunggu verifikasi, lalu yang terbaru.
        $statusPerIuran = ContributionType::aktif()->orderBy('nama')->get()
            ->map(function ($iuran) use ($paymentsBulanIni) {
                $milik = $paymentsBulanIni->where('contribution_type_id', $iuran->id);
                $dipilih = $milik->firstWhere('status', 'lunas')
                    ?? $milik->firstWhere('status', 'menunggu_verifikasi')
                    ?? $milik->sortByDesc('id')->first();

                return ['iuran' => $iuran, 'payment' => $dipilih];
            });

        return view('pembayaran.saya', compact('resident', 'periode', 'statusPerIuran'));
    }

    public function riwayat(Request $request)
    {
        $resident = Resident::where('user_id', $request->user()->id)->first();

        $riwayat = $resident
            ? Payment::with('contributionType')->where('resident_id', $resident->id)->latest()->paginate(10)
            : null;

        return view('pembayaran.riwayat', compact('resident', 'riwayat'));
    }
}