@php $rp = fn ($angka) => 'Rp ' . number_format($angka, 0, ',', '.'); @endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Kas RT {{ $laporan['label'] }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
        h1 { font-size: 18px; margin: 0 0 2px 0; }
        h2 { font-size: 13px; margin: 18px 0 6px 0; padding-bottom: 3px; border-bottom: 1px solid #94a3b8; }
        .muted { color: #64748b; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #cbd5e1; padding: 5px 7px; text-align: left; }
        th { background-color: #f1f5f9; }
        .right { text-align: right; }
        .total td { font-weight: bold; background-color: #f8fafc; }
        .kop { border-bottom: 2px solid #1e3a8a; padding-bottom: 8px; margin-bottom: 14px; }
        .footer { margin-top: 24px; font-size: 9px; color: #64748b; }
    </style>
</head>
<body>
    <div class="kop">
        <h1>Laporan Kas RT</h1>
        <div class="muted">IuranTransparan - Sistem Informasi Kas RT</div>
        <div>Periode: <strong>{{ $laporan['label'] }}</strong></div>
    </div>

    <h2>Ringkasan</h2>
    <table>
        <tr><td>Saldo awal</td><td class="right">{{ $rp($laporan['saldo_awal']) }}</td></tr>
        <tr><td>Pemasukan</td><td class="right">{{ $rp($laporan['pemasukan']) }}</td></tr>
        <tr><td>Pengeluaran</td><td class="right">{{ $rp($laporan['pengeluaran']) }}</td></tr>
        <tr class="total"><td>Saldo akhir</td><td class="right">{{ $rp($laporan['saldo_akhir']) }}</td></tr>
    </table>
    <div class="muted" style="margin-top:4px;">
        Saldo akhir = saldo awal + pemasukan - pengeluaran. Hanya pembayaran lunas dan pengeluaran aktif yang dihitung.
    </div>

    <h2>Pemasukan per jenis iuran</h2>
    <table>
        @forelse ($laporan['pemasukan_per_jenis'] as $nama => $jumlah)
            <tr><td>{{ $nama }}</td><td class="right">{{ $rp($jumlah) }}</td></tr>
        @empty
            <tr><td class="muted">Belum ada pemasukan.</td></tr>
        @endforelse
    </table>

    <h2>Pemasukan per metode</h2>
    <table>
        @forelse ($laporan['pemasukan_per_metode'] as $metode => $jumlah)
            <tr><td>{{ $metode }}</td><td class="right">{{ $rp($jumlah) }}</td></tr>
        @empty
            <tr><td class="muted">Belum ada pemasukan.</td></tr>
        @endforelse
    </table>

    <h2>Pengeluaran per kategori</h2>
    <table>
        @forelse ($laporan['pengeluaran_per_kategori'] as $kategori => $jumlah)
            <tr><td>{{ $kategori }}</td><td class="right">{{ $rp($jumlah) }}</td></tr>
        @empty
            <tr><td class="muted">Belum ada pengeluaran.</td></tr>
        @endforelse
    </table>

    <h2>Penunggak periode {{ $laporan['label'] }}</h2>
    <p>{{ $laporan['jumlah_penunggak'] }} warga, total tunggakan {{ $rp($laporan['total_tunggakan']) }}.</p>

    @if ($bendahara && $laporan['penunggak']->isNotEmpty())
        <table>
            <thead>
                <tr><th>Warga</th><th>Iuran belum lunas</th><th class="right">Total</th></tr>
            </thead>
            <tbody>
                @foreach ($laporan['penunggak'] as $baris)
                    <tr>
                        <td>{{ $baris['resident']->nama }}</td>
                        <td>{{ $baris['iuran']->pluck('nama')->join(', ') }}</td>
                        <td class="right">{{ $rp($baris['total']) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="footer">Dicetak pada {{ $dicetak->format('d/m/Y H:i') }}</div>
</body>
</html>
