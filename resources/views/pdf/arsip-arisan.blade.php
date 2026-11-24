<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Arsip Arisan {{ $periode->nama }}</title>
    <style>
        @page { margin: 32px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111; }
        h1 { font-size: 16px; margin: 0 0 2px; text-align: center; letter-spacing: 1px; }
        h2 { font-size: 12px; margin: 16px 0 6px; }
        .sub { text-align: center; color: #555; margin-bottom: 14px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 5px 6px; border: 1px solid #bbb; text-align: left; vertical-align: top; }
        th { background: #eee; }
        table.info td { border: none; border-bottom: 1px solid #ddd; }
        table.info td.label { width: 28%; color: #555; }
        .kanan { text-align: right; }
        table.ttd { margin-top: 28px; }
        table.ttd td { border: none; text-align: center; width: 50%; }
    </style>
</head>
<body>
    <h1>REKAP ARISAN WARGA</h1>
    <div class="sub">{{ $periode->nama }} &middot; Kas RT &middot; IuranTransparan</div>

    <table class="info">
        <tr><td class="label">Masa berlaku</td><td>{{ $periode->tanggal_mulai->format('d-m-Y') }} s.d. {{ $periode->tanggal_selesai->format('d-m-Y') }}</td></tr>
        <tr><td class="label">Ditutup pada</td><td>{{ $periode->ditutup_pada?->format('d-m-Y H:i') ?? '-' }}</td></tr>
        <tr><td class="label">Jumlah peserta</td><td>{{ $peserta->count() }} orang</td></tr>
        <tr><td class="label">Jumlah putaran</td><td>{{ $putaran->count() }} putaran ({{ $jumlahPemenang }} sudah diundi)</td></tr>
        <tr><td class="label">Total setoran lunas</td><td>Rp {{ number_format($totalSetoran, 0, ',', '.') }}</td></tr>
    </table>

    <h2>Putaran dan pemenang</h2>
    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Tanggal</th>
                <th>Setoran lunas</th>
                <th class="kanan">Terkumpul</th>
                <th>Pemenang</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($putaran as $r)
                <tr>
                    <td>{{ $r->nomor }}</td>
                    <td>{{ $r->tanggal->format('d-m-Y') }}</td>
                    <td>{{ $r->setoran_lunas_count }} dari {{ $peserta->count() }}</td>
                    <td class="kanan">Rp {{ number_format((int) $r->total_setoran, 0, ',', '.') }}</td>
                    <td>{{ $r->pemenang?->nama ?? 'Tanpa undian' }}</td>
                </tr>
            @empty
                <tr><td colspan="5">Tidak ada putaran pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h2>Daftar peserta</h2>
    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Menang</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($peserta as $i => $d)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $d->resident->nama }}</td>
                    <td>{{ $d->resident->alamat }}</td>
                    <td>{{ $menangDi->has($d->resident_id) ? 'Putaran #'.$menangDi[$d->resident_id] : '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="4">Tidak ada peserta.</td></tr>
            @endforelse
        </tbody>
    </table>

    <table class="ttd">
        <tr>
            <td></td>
            <td>
                Bendahara,<br><br><br><br>
                ( ............................ )
            </td>
        </tr>
    </table>
</body>
</html>
