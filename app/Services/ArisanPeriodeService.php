<?php

namespace App\Services;

use App\Models\ArisanPeriod;
use App\Models\ArisanRound;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Mengelola siklus periode arisan: satu periode berlangsung satu tahun,
 * lalu ditutup (masuk arsip) dan periode baru dibuka otomatis.
 */
class ArisanPeriodeService
{
    /**
     * Periode yang sedang berjalan. Periode yang sudah lewat satu tahun
     * ditutup dulu dan diganti periode baru.
     */
    public function aktif(): ?ArisanPeriod
    {
        $this->perbarui();

        return ArisanPeriod::aktif();
    }

    /**
     * Tutup periode yang sudah melewati tanggal selesainya dan buka periode berikutnya.
     * Mengembalikan periode baru, atau null jika tidak ada yang perlu diganti.
     */
    public function perbarui(): ?ArisanPeriod
    {
        $baru = null;
        $periode = ArisanPeriod::aktif();

        while ($periode && $periode->tanggal_selesai->lt(today())) {
            $baru = $this->tutup($periode);
            $periode = $baru;
        }

        return $baru;
    }

    /**
     * Buka periode baru yang berlangsung satu tahun sejak tanggal mulai.
     */
    public function buka(Carbon $mulai): ArisanPeriod
    {
        $mulai = $mulai->copy()->startOfDay();
        $selesai = ArisanPeriod::selesaiDari($mulai);

        $tahun = $mulai->format('Y') === $selesai->format('Y')
            ? $mulai->format('Y')
            : $mulai->format('Y') . '/' . $selesai->format('Y');

        return ArisanPeriod::create([
            'nama'            => 'Periode ' . (ArisanPeriod::count() + 1) . ' (' . $tahun . ')',
            'tanggal_mulai'   => $mulai,
            'tanggal_selesai' => $selesai,
            'status'          => ArisanPeriod::STATUS_BERJALAN,
        ]);
    }

    /**
     * Tutup satu periode (masuk arsip) dan langsung buka periode berikutnya.
     * Putaran yang belum diundi ikut ditutup tanpa pemenang.
     */
    public function tutup(ArisanPeriod $periode): ArisanPeriod
    {
        return DB::transaction(function () use ($periode) {
            $periode->rounds()
                ->where('status', ArisanRound::STATUS_BERJALAN)
                ->update(['status' => ArisanRound::STATUS_SELESAI]);

            // Ditutup lebih awal: tanggal selesai dimajukan ke hari ini supaya tidak ada periode yang tumpang tindih.
            $selesai = $periode->tanggal_selesai->gt(today()) ? today() : $periode->tanggal_selesai;

            $periode->update([
                'status'          => ArisanPeriod::STATUS_SELESAI,
                'tanggal_selesai' => $selesai,
                'ditutup_pada'    => now(),
            ]);

            return $this->buka($selesai->copy()->addDay());
        });
    }

    /**
     * Data rekap satu periode untuk halaman arsip dan dokumen PDF.
     */
    public function ringkasan(ArisanPeriod $periode): array
    {
        $putaran = $periode->rounds()
            ->with('pemenang')
            ->withCount(['payments as setoran_lunas_count' => fn ($q) => $q->where('status', 'lunas')])
            ->withSum(['payments as total_setoran' => fn ($q) => $q->where('status', 'lunas')], 'jumlah')
            ->orderBy('nomor')
            ->get();

        $peserta = $periode->registrations()
            ->where('status', 'disetujui')
            ->with('resident')
            ->get()
            ->sortBy(fn ($daftar) => $daftar->resident->nama)
            ->values();

        $menangDi = $putaran->whereNotNull('pemenang_id')->pluck('nomor', 'pemenang_id');

        return [
            'putaran'       => $putaran,
            'peserta'       => $peserta,
            'menangDi'      => $menangDi,
            'totalSetoran'  => (int) $putaran->sum('total_setoran'),
            'jumlahPemenang' => $putaran->whereNotNull('pemenang_id')->count(),
        ];
    }
}
