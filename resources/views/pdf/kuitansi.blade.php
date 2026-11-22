@php
    $metode = [
        'tunai' => 'Tunai',
        'transfer_manual' => 'Transfer manual',
        'bank' => 'Bank (Virtual Account)',
        'ewallet' => 'E-wallet',
        'qris' => 'QRIS',
    ][$payment->metode] ?? $payment->metode;
    $tanggal = $payment->diverifikasi_pada ?? $payment->dibayar_pada ?? $payment->created_at;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Kuitansi {{ $nomor }}</title>
    <style>
        @page { margin: 24px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111; }
        h1 { font-size: 16px; margin: 0 0 4px; text-align: center; letter-spacing: 2px; }
        .sub { text-align: center; color: #555; margin-bottom: 14px; }
        table.detail { width: 100%; border-collapse: collapse; }
        table.detail td { padding: 5px 4px; vertical-align: top; border-bottom: 1px solid #ddd; }
        td.label { width: 32%; color: #555; }
        .total { margin-top: 12px; padding: 8px; border: 1px solid #111; font-size: 14px; font-weight: bold; text-align: center; }
        table.ttd { width: 100%; margin-top: 22px; }
        table.ttd td { width: 50%; text-align: center; }
        .lunas { color: #15803d; font-weight: bold; border: 2px solid #15803d; padding: 2px 10px; }
    </style>
</head>
<body>
    <h1>KUITANSI PEMBAYARAN IURAN</h1>
    <div class="sub">Kas RT &middot; IuranTransparan</div>

    <table class="detail">
        <tr><td class="label">Nomor transaksi</td><td>{{ $nomor }}</td></tr>
        <tr><td class="label">Telah diterima dari</td><td>{{ $payment->resident->nama }}</td></tr>
        <tr><td class="label">Untuk pembayaran</td><td>{{ $payment->contributionType->nama }}</td></tr>
        <tr><td class="label">Periode</td><td>{{ $payment->periode }}</td></tr>
        <tr><td class="label">Metode</td><td>{{ $metode }}</td></tr>
        <tr><td class="label">Tanggal</td><td>{{ $tanggal->format('d-m-Y') }}</td></tr>
        <tr><td class="label">Status</td><td><span class="lunas">LUNAS</span></td></tr>
    </table>

    <div class="total">Jumlah: Rp {{ number_format($payment->jumlah, 0, ',', '.') }}</div>

    <table class="ttd">
        <tr>
            <td></td>
            <td>
                Bendahara,<br><br><br><br>
                <strong>{{ $payment->verifikator->name ?? '-' }}</strong>
            </td>
        </tr>
    </table>
</body>
</html>