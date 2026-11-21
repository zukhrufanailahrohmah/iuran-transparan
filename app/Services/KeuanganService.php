<?php

namespace App\Services;

use App\Models\ContributionType;
use App\Models\Expense;
use App\Models\Payment;
use App\Models\Resident;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Perhitungan keuangan RT (modul Nabila): tunggakan, saldo, riwayat, dan laporan bulanan.
 *
 * Aturan utama:
 * - Hanya pembayaran berstatus "lunas" yang dihitung sebagai pemasukan.
 * - Hanya pengeluaran berstatus "aktif" yang dihitung sebagai pengeluaran.
 * - Tanggal pemasukan = dibayar_pada (jika kosong memakai created_at).
 * - Tunggakan dihitung otomatis, tidak disimpan di tabel sendiri.
 *
 * Pemakaian di dashboard (Naila):
 *   $keuangan = app(\App\Services\KeuanganService::class);
 *   $keuangan->saldoKas();  $keuangan->totalPemasukan();  $keuangan->totalPengeluaran();
 *   $keuangan->jumlahPenunggak();   // periode berjalan, atau jumlahPenunggak('2026-10')
 */
class KeuanganService
{
    public const METODE = [
        'tunai'           => 'Tunai',
        'transfer_manual' => 'Transfer manual',
        'bank'            => 'Bank (Virtual Account)',
        'ewallet'         => 'E-wallet',
        'qris'            => 'QRIS',
    ];

    private const BULAN = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
        7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    // ------------------------------------------------------------------ Label

    /** Contoh: "2026-10" menjadi "Oktober 2026". */
    public function labelPeriode(string $periode): string
    {
        $tanggal = Carbon::createFromFormat('!Y-m', $periode);

        return self::BULAN[$tanggal->month] . ' ' . $tanggal->year;
    }

    public function labelMetode(?string $metode): string
    {
        return self::METODE[$metode] ?? ($metode ?: '-');
    }

    // --------------------------------------------------------------- Tunggakan

    /**
     * Daftar penunggak untuk satu periode (YYYY-MM).
     * Warga aktif yang sudah tinggal pada periode itu, dikurangi yang sudah punya
     * pembayaran lunas untuk jenis iuran tersebut. Hasil dikelompokkan per warga.
     *
     * @return Collection<int, array{resident: Resident, iuran: Collection, total: int}>
     */
    public function daftarPenunggak(string $periode, ?int $jenisId = null): Collection
    {
        $akhirBulan = Carbon::createFromFormat('!Y-m', $periode)->endOfMonth();

        $jenis = ContributionType::aktif()
            ->when($jenisId, fn (Builder $q, int $id) => $q->where('id', $id))
            ->orderBy('nama')
            ->get();

        if ($jenis->isEmpty()) {
            return collect();
        }

        // Warga baru tidak ditagih untuk bulan sebelum ia tinggal.
        $warga = Resident::aktif()
            ->where('tanggal_mulai_tinggal', '<=', $akhirBulan)
            ->orderBy('nama')
            ->get();

        // resident_id => daftar contribution_type_id yang sudah lunas pada periode ini
        $sudahLunas = Payment::where('periode', $periode)
            ->where('status', 'lunas')
            ->whereIn('contribution_type_id', $jenis->pluck('id'))
            ->get(['resident_id', 'contribution_type_id'])
            ->groupBy('resident_id')
            ->map(fn (Collection $grup) => $grup->pluck('contribution_type_id')->all());

        return $warga
            ->map(function (Resident $w) use ($jenis, $sudahLunas) {
                $lunas = $sudahLunas[$w->id] ?? [];
                $belum = $jenis->reject(fn ($j) => in_array($j->id, $lunas))->values();

                return ['resident' => $w, 'iuran' => $belum, 'total' => (int) $belum->sum('nominal')];
            })
            ->filter(fn (array $baris) => $baris['iuran']->isNotEmpty())
            ->values();
    }

    /** Jumlah warga yang menunggak. Periode kosong = bulan berjalan. Dipakai dashboard. */
    public function jumlahPenunggak(?string $periode = null): int
    {
        return $this->daftarPenunggak($periode ?: now()->format('Y-m'))->count();
    }

    // ------------------------------------------------------------- Saldo kas

    public function totalPemasukan(): int
    {
        return (int) $this->pemasukanQuery(null, null)->sum('jumlah');
    }

    public function totalPengeluaran(): int
    {
        return (int) Expense::aktif()->sum('jumlah');
    }

    public function saldoKas(): int
    {
        return $this->totalPemasukan() - $this->totalPengeluaran();
    }

    // --------------------------------------------------------- Laporan bulanan

    /**
     * Laporan satu bulan. Rumus:
     *   saldo awal  = pemasukan lunas sebelum bulan ini - pengeluaran aktif sebelum bulan ini
     *   saldo akhir = saldo awal + pemasukan bulan ini - pengeluaran bulan ini
     * Angka yang sama dipakai halaman web dan PDF supaya selalu konsisten.
     */
    public function laporanBulanan(string $periode): array
    {
        $awal  = Carbon::createFromFormat('!Y-m', $periode)->startOfMonth();
        $akhir = $awal->copy()->endOfMonth();

        $saldoAwal = (int) $this->pemasukanQuery(null, $awal->copy()->subSecond())->sum('jumlah')
            - (int) Expense::aktif()->where('tanggal', '<', $awal)->sum('jumlah');

        $pembayaran = $this->pemasukanQuery($awal, $akhir)->with('contributionType')->get();
        $pengeluaran = Expense::aktif()->whereBetween('tanggal', [$awal, $akhir])->get();

        $totalMasuk  = (int) $pembayaran->sum('jumlah');
        $totalKeluar = (int) $pengeluaran->sum('jumlah');

        $penunggak = $this->daftarPenunggak($periode);

        return [
            'periode'                  => $periode,
            'label'                    => $this->labelPeriode($periode),
            'saldo_awal'               => $saldoAwal,
            'pemasukan'                => $totalMasuk,
            'pengeluaran'              => $totalKeluar,
            'saldo_akhir'              => $saldoAwal + $totalMasuk - $totalKeluar,
            'pemasukan_per_jenis'      => $pembayaran
                ->groupBy(fn (Payment $p) => $p->contributionType?->nama ?? 'Tanpa jenis')
                ->map(fn (Collection $grup) => (int) $grup->sum('jumlah'))
                ->sortKeys(),
            'pemasukan_per_metode'     => $pembayaran
                ->groupBy(fn (Payment $p) => $this->labelMetode($p->metode))
                ->map(fn (Collection $grup) => (int) $grup->sum('jumlah'))
                ->sortKeys(),
            'pengeluaran_per_kategori' => $pengeluaran
                ->groupBy('kategori')
                ->map(fn (Collection $grup) => (int) $grup->sum('jumlah'))
                ->sortKeys(),
            'penunggak'                => $penunggak,
            'jumlah_penunggak'         => $penunggak->count(),
            'total_tunggakan'          => (int) $penunggak->sum('total'),
        ];
    }

    // ----------------------------------------------------------------- Riwayat

    /**
     * Riwayat transaksi: uang masuk (pembayaran lunas) dan uang keluar (pengeluaran aktif)
     * digabung, terbaru di atas.
     *
     * @param  string|null  $tipe     masuk | keluar | kosong (semua)
     * @param  string|null  $periode  YYYY-MM, kosong = semua bulan
     * @param  string|null  $kata     pencarian pada uraian dan kategori
     */
    public function riwayat(?string $tipe = null, ?string $periode = null, ?string $kata = null): Collection
    {
        $baris = collect();

        if ($tipe !== 'keluar') {
            $awal  = $periode ? Carbon::createFromFormat('!Y-m', $periode)->startOfMonth() : null;
            $akhir = $awal?->copy()->endOfMonth();

            $this->pemasukanQuery($awal, $akhir)
                ->with(['resident', 'contributionType'])
                ->get()
                ->each(function (Payment $p) use ($baris) {
                    $baris->push([
                        'tanggal'  => $p->dibayar_pada ?? $p->created_at,
                        'tipe'     => 'masuk',
                        'uraian'   => ($p->resident?->nama ?? '-') . ' - ' . ($p->contributionType?->nama ?? '-') . ' (' . $p->periode . ')',
                        'kategori' => $this->labelMetode($p->metode),
                        'jumlah'   => (int) $p->jumlah,
                        'url'      => route('pembayaran.show', $p),
                        'id'       => $p->id,
                    ]);
                });
        }

        if ($tipe !== 'masuk') {
            Expense::aktif()
                ->padaPeriode($periode)
                ->get()
                ->each(function (Expense $e) use ($baris) {
                    $baris->push([
                        'tanggal'  => $e->tanggal,
                        'tipe'     => 'keluar',
                        'uraian'   => $e->keterangan,
                        'kategori' => $e->kategori,
                        'jumlah'   => (int) $e->jumlah,
                        'url'      => route('pengeluaran.show', $e),
                        'id'       => $e->id,
                    ]);
                });
        }

        if ($kata) {
            $baris = $baris->filter(fn (array $b) => mb_stripos($b['uraian'] . ' ' . $b['kategori'], $kata) !== false);
        }

        return $baris
            ->sortByDesc(fn (array $b) => $b['tanggal']->timestamp)
            ->values();
    }

    // ---------------------------------------------------------------- Internal

    /**
     * Pembayaran lunas, opsional dibatasi tanggal bayar (dibayar_pada, cadangan created_at).
     */
    private function pemasukanQuery(?Carbon $awal, ?Carbon $akhir): Builder
    {
        $query = Payment::query()->where('payments.status', 'lunas');

        if ($awal) {
            $query->whereRaw('COALESCE(payments.dibayar_pada, payments.created_at) >= ?', [$awal->toDateTimeString()]);
        }

        if ($akhir) {
            $query->whereRaw('COALESCE(payments.dibayar_pada, payments.created_at) <= ?', [$akhir->toDateTimeString()]);
        }

        return $query;
    }
}
