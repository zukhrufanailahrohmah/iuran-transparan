<?php

namespace App\Services;

use App\Models\Payment;
use Illuminate\Support\Str;

class PaymentGateway
{
    public function driver(): string
    {
        return config('payment.driver');
    }

    public function simulasi(): bool
    {
        return $this->driver() === 'simulasi';
    }

    public function buatOrderId(Payment $payment): string
    {
        return 'IT-'.$payment->id.'-'.Str::upper(Str::random(6));
    }

    // Rumus signature Midtrans: sha512(order_id + status_code + gross_amount + server_key)
    public function signature(string $orderId, string $statusCode, string $grossAmount): string
    {
        return hash('sha512', $orderId.$statusCode.$grossAmount.config('payment.server_key'));
    }

    public function signatureValid(array $data): bool
    {
        $seharusnya = $this->signature(
            (string) ($data['order_id'] ?? ''),
            (string) ($data['status_code'] ?? ''),
            (string) ($data['gross_amount'] ?? ''),
        );

        return hash_equals($seharusnya, (string) ($data['signature_key'] ?? ''));
    }

    /**
     * Terapkan notifikasi (dari Midtrans atau simulasi).
     * Hasil: ok | signature | tidak_ditemukan | jumlah
     */
    public function terapkanNotifikasi(array $data): string
    {
        if (! $this->signatureValid($data)) {
            return 'signature';
        }

        $payment = Payment::where('order_id', $data['order_id'])->first();
        if (! $payment) {
            return 'tidak_ditemukan';
        }

        if ((int) round((float) $data['gross_amount']) !== (int) $payment->jumlah) {
            return 'jumlah';
        }

        // Hanya pembayaran pending yang boleh berubah. Notifikasi ulang tidak mengubah apa pun.
        if ($payment->status !== 'pending') {
            return 'ok';
        }

        $status = $data['transaction_status'] ?? '';
        $baru = match ($status) {
            'settlement' => 'menunggu_verifikasi',
            'capture'    => ($data['fraud_status'] ?? 'accept') === 'accept' ? 'menunggu_verifikasi' : 'gagal',
            'deny', 'cancel', 'failure' => 'gagal',
            'expire'     => 'kedaluwarsa',
            default      => null, // mis. "pending": biarkan
        };

        if ($baru) {
            $payment->update([
                'status'         => $baru,
                'status_gateway' => $status,
                'gateway_ref'    => $data['transaction_id'] ?? $payment->gateway_ref,
                'dibayar_pada'   => $baru === 'menunggu_verifikasi' ? now() : null,
            ]);
        }

        return 'ok';
    }

    // Tombol Berhasil/Gagal di mode simulasi: membuat notifikasi dengan signature yang sah.
    public function kirimNotifikasiSimulasi(Payment $payment, bool $berhasil): string
    {
        $gross = number_format($payment->jumlah, 2, '.', '');
        $kode  = '200';

        return $this->terapkanNotifikasi([
            'order_id'           => $payment->order_id,
            'status_code'        => $kode,
            'gross_amount'       => $gross,
            'transaction_status' => $berhasil ? 'settlement' : 'deny',
            'signature_key'      => $this->signature($payment->order_id, $kode, $gross),
        ]);
    }

    // Mode simulasi: status sudah ada di database. Midtrans menyusul di tahap 2.
    public function cekStatus(Payment $payment): Payment
    {
        return $payment->fresh();
    }
}