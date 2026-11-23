<?php

namespace App\Services;

use App\Models\Payment;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use RuntimeException;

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
    public function buatSnapToken(Payment $payment): string
    {
        if ($payment->snap_token) {
            return $payment->snap_token;
        }

        $payment->loadMissing(['resident', 'contributionType']);

        $payload = [
            'transaction_details' => [
                'order_id'     => $payment->order_id,
                'gross_amount' => (int) $payment->jumlah,
            ],
            'item_details' => [[
                'id'       => 'IURAN-'.$payment->contribution_type_id,
                'price'    => (int) $payment->jumlah,
                'quantity' => 1,
                'name'     => Str::limit($payment->contributionType->nama.' '.$payment->periode, 50, ''),
            ]],
            'customer_details' => [
                'first_name' => Str::limit($payment->resident->nama, 50, ''),
            ],
        ];

        $enabled = config('payment.enabled_payments')[$payment->metode] ?? [];
        if ($enabled) {
            $payload['enabled_payments'] = $enabled;
        }

        $res = Http::withBasicAuth(config('payment.server_key'), '')
            ->acceptJson()
            ->timeout(15)
            ->post(config('payment.snap_url'), $payload);

        if (! $res->successful() || ! $res->json('token')) {
            throw new RuntimeException('Midtrans menolak transaksi (HTTP '.$res->status().'): '.$res->body());
        }

        $payment->update(['snap_token' => $res->json('token')]);

        return $res->json('token');
    }

    // Tanya langsung ke Midtrans, lalu proses lewat aturan yang sama dengan notifikasi.
    public function cekStatus(Payment $payment): string
    {
        if ($this->simulasi() || ! $payment->order_id) {
            return 'simulasi';
        }

        try {
            $res = Http::withBasicAuth(config('payment.server_key'), '')
                ->acceptJson()
                ->timeout(15)
                ->get(config('payment.api_url').'/v2/'.$payment->order_id.'/status');
        } catch (\Throwable $e) {
            return 'gagal_menghubungi';
        }

        $data = $res->json();

        // Transaksi Snap yang belum dibayar bisa dijawab 404 (HTTP atau di dalam body).
        if ($res->status() === 404 || (is_array($data) && ($data['status_code'] ?? null) === '404')) {
            return 'belum_dibayar';
        }

        if (! $res->successful() || ! is_array($data)) {
            return 'gagal_menghubungi';
        }

        return $this->terapkanNotifikasi($data);
    }
}