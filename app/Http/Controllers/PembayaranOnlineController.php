<?php

namespace App\Http\Controllers;

use App\Models\ContributionType;
use App\Models\Payment;
use App\Models\Resident;
use App\Services\PaymentGateway;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PembayaranOnlineController extends Controller
{
    public function create()
    {
        return view('pembayaran.online-buat', [
            'jenisIuran' => ContributionType::aktif()->orderBy('nama')->get(),
            'metode'     => config('payment.metode'),
        ]);
    }

    public function store(Request $request, PaymentGateway $gateway)
    {
        $data = $request->validate([
            'contribution_type_id' => ['required', Rule::exists('contribution_types', 'id')->where('status', 'aktif')],
            'periode'              => ['required', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/'],
            'metode'               => ['required', Rule::in(array_keys(config('payment.metode')))],
        ]);

        $resident = Resident::where('user_id', $request->user()->id)->first();
        if (! $resident) {
            return back()->withInput()->withErrors(['periode' => 'Akun ini belum terhubung dengan data warga.']);
        }

        $iuran = ContributionType::findOrFail($data['contribution_type_id']);

        $sudahAda = Payment::where('resident_id', $resident->id)
            ->where('contribution_type_id', $iuran->id)
            ->where('periode', $data['periode'])
            ->whereIn('status', ['lunas', 'menunggu_verifikasi'])
            ->exists();

        if ($sudahAda) {
            return back()->withInput()->withErrors(['periode' => 'Iuran periode ini sudah lunas atau sedang menunggu verifikasi.']);
        }

        // Kalau masih ada pembayaran pending untuk iuran dan periode yang sama, pakai lagi.
        $payment = Payment::where('resident_id', $resident->id)
            ->where('contribution_type_id', $iuran->id)
            ->where('periode', $data['periode'])
            ->where('status', 'pending')
            ->latest('id')
            ->first();

        if ($payment) {
            if ($payment->metode !== $data['metode']) {
                $payment->update([
                    'metode'     => $data['metode'],
                    'order_id'   => $gateway->buatOrderId($payment),
                    'snap_token' => null,
                ]);
            }
        } else {
            $payment = Payment::create([
                'resident_id'          => $resident->id,
                'contribution_type_id' => $iuran->id,
                'periode'              => $data['periode'],
                'jumlah'               => $iuran->nominal, // dari jenis iuran, bukan input warga
                'metode'               => $data['metode'],
                'status'               => 'pending',
            ]);
            $payment->update(['order_id' => $gateway->buatOrderId($payment)]);
        }

        return redirect()->route('pembayaran.online.bayar', $payment);
    }

    public function bayar(Request $request, Payment $payment, PaymentGateway $gateway)
    {
        $this->pastikanMilik($request, $payment);
        $payment->load('contributionType');

        $snapToken = null;
        $error = null;

        if (! $gateway->simulasi() && $payment->status === 'pending') {
            try {
                $snapToken = $gateway->buatSnapToken($payment);
            } catch (\Throwable $e) {
                report($e);
                $error = 'Pembayaran Midtrans belum bisa disiapkan. Coba lagi sebentar.';
            }
        }

        return view('pembayaran.online-bayar', [
            'payment'   => $payment,
            'simulasi'  => $gateway->simulasi(),
            'snapToken' => $snapToken,
            'clientKey' => config('payment.client_key'),
            'snapJs'    => config('payment.snap_js'),
            'error'     => $error,
        ]);
    }

    public function simulasi(Request $request, Payment $payment, PaymentGateway $gateway)
    {
        abort_unless($gateway->simulasi(), 404);
        $this->pastikanMilik($request, $payment);

        $request->validate(['hasil' => ['required', 'in:berhasil,gagal']]);

        if ($payment->status !== 'pending') {
            return back()->with('error', 'Pembayaran ini sudah diproses.');
        }

        $gateway->kirimNotifikasiSimulasi($payment, $request->hasil === 'berhasil');

        return redirect()->route('pembayaran.online.bayar', $payment)
            ->with('success', $request->hasil === 'berhasil'
                ? 'Pembayaran berhasil. Menunggu verifikasi bendahara.'
                : 'Pembayaran gagal.');
    }

    public function cekStatus(Request $request, Payment $payment, PaymentGateway $gateway)
    {
        $this->pastikanMilik($request, $payment);

        $hasil = $gateway->cekStatus($payment);
        $payment->refresh();

        $pesan = match ($hasil) {
            'belum_dibayar'     => 'Belum ada pembayaran yang tercatat di Midtrans.',
            'gagal_menghubungi' => 'Belum bisa menghubungi Midtrans. Coba lagi sebentar.',
            'signature', 'jumlah', 'tidak_ditemukan' => 'Data dari Midtrans tidak valid dan diabaikan.',
            default             => 'Status terbaru: '.$payment->status,
        };

        return back()->with('success', $pesan);
    }

    private function pastikanMilik(Request $request, Payment $payment): void
    {
        $resident = Resident::where('user_id', $request->user()->id)->first();

        abort_unless($resident && $resident->id === $payment->resident_id, 403);
        abort_unless(array_key_exists($payment->metode, config('payment.metode')), 404);
    }
}