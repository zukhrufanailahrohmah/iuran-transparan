@php $rp = fn ($angka) => 'Rp ' . number_format($angka, 0, ',', '.'); @endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Daftar Tunggakan {{ $label }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
        h1 { font-size: 18px; margin: 0 0 2px 0; }
        .muted { color: #64748b; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #cbd5e1; padding: 5px 7px; text-align: left; vertical-align: top; }
        th { background-color: #f1f5f9; }
        .right { text-align: right; }
        .total td { font-weight: bold; background-color: #f8fafc; }
        .kop { border-bottom: 2px solid #1e3a8a; padding-bottom: 8px; margin-bottom: 14px; }
        .footer { margin-top: 24px; font-size: 9px; color: #64748b; }
    </style>
</head>
<body>
    <div class="kop">
        <h1>Daftar Tunggakan Iuran</h1>
        <div class="muted">IuranTransparan - Sistem Informasi Kas RT</div>
        <div>Periode: <strong>{{ $label }}</strong>@if ($namaJenis) | Jenis iuran: <strong>{{ $namaJenis }}</strong>@endif</div>
        <div>{{ $jumlah }} warga menunggak, total {{ $rp($total) }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Warga</th>
                <th>Alamat</th>
                <th>Nomor HP</th>
                <th>Iuran belum lunas</th>
                <th class="right">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($penunggak as $baris)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $baris['resident']->nama }}</td>
                    <td>{{ $baris['resident']->alamat }}</td>
                    <td>{{ $baris['resident']->no_hp }}</td>
                    <td>{{ $baris['iuran']->pluck('nama')->join(', ') }}</td>
                    <td class="right">{{ $rp($baris['total']) }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="muted">Tidak ada tunggakan pada periode ini.</td></tr>
            @endforelse
            @if ($penunggak->isNotEmpty())
                <tr class="total">
                    <td colspan="5">Total tunggakan</td>
                    <td class="right">{{ $rp($total) }}</td>
                </tr>
            @endif
        </tbody>
    </table>

    <div class="footer">Dicetak pada {{ $dicetak->format('d/m/Y H:i') }}</div>
</body>
</html>
