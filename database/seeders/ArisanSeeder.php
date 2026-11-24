<?php

namespace Database\Seeders;

use App\Models\ArisanPayment;
use App\Models\ArisanPeriod;
use App\Models\ArisanRegistration;
use App\Models\ArisanRound;
use App\Models\Resident;
use App\Models\User;
use Illuminate\Database\Seeder;

// Data contoh arisan untuk uji coba dan demo (jalankan setelah ResidentSeeder).
class ArisanSeeder extends Seeder
{
    public function run(): void
    {
        $bendahara = User::where('peran', 'bendahara')->first();

        // "Warga Contoh" sengaja tidak didaftarkan, supaya alur pendaftaran bisa dicoba dari akun warga.
        $warga = Resident::aktif()
            ->where('nama', '!=', 'Warga Contoh')
            ->orderBy('id')
            ->limit(13)
            ->get();

        // ---------------------------------------------------------------
        // Periode lama (sudah ditutup, masuk arsip): 6 peserta, 3 putaran.
        // ---------------------------------------------------------------
        $mulaiLama = now()->startOfDay()->subYear()->subMonths(3);
        $periodeLama = ArisanPeriod::create([
            'nama'            => 'Periode 1 (' . $mulaiLama->format('Y') . '/' . ArisanPeriod::selesaiDari($mulaiLama)->format('Y') . ')',
            'tanggal_mulai'   => $mulaiLama,
            'tanggal_selesai' => ArisanPeriod::selesaiDari($mulaiLama),
            'status'          => ArisanPeriod::STATUS_SELESAI,
            'ditutup_pada'    => ArisanPeriod::selesaiDari($mulaiLama),
        ]);

        $pesertaLama = $warga->take(6)->values();
        foreach ($pesertaLama as $w) {
            ArisanRegistration::create([
                'arisan_period_id'  => $periodeLama->id,
                'resident_id'       => $w->id,
                'status'            => ArisanRegistration::STATUS_DISETUJUI,
                'diverifikasi_oleh' => $bendahara?->id,
                'diverifikasi_pada' => $mulaiLama,
            ]);
        }

        foreach ([1, 2, 3] as $nomor) {
            $tanggal = $mulaiLama->copy()->addMonths($nomor * 3);
            $putaran = ArisanRound::create([
                'arisan_period_id' => $periodeLama->id,
                'nomor'            => $nomor,
                'tanggal'          => $tanggal,
                'nominal'          => 40000,
                'status'           => ArisanRound::STATUS_SELESAI,
                'pemenang_id'      => $pesertaLama[$nomor - 1]->id,
                'diundi_pada'      => $tanggal,
            ]);

            foreach ($pesertaLama as $w) {
                ArisanPayment::create([
                    'arisan_round_id'   => $putaran->id,
                    'resident_id'       => $w->id,
                    'jumlah'            => 40000,
                    'metode'            => 'tunai',
                    'status'            => ArisanPayment::STATUS_LUNAS,
                    'diverifikasi_oleh' => $bendahara?->id,
                    'diverifikasi_pada' => $tanggal,
                    'dibayar_pada'      => $tanggal,
                ]);
            }
        }

        // ---------------------------------------------------------------
        // Periode berjalan: 10 peserta disetujui, 2 menunggu, 1 ditolak.
        // ---------------------------------------------------------------
        $mulai = ArisanPeriod::selesaiDari($mulaiLama)->addDay();
        $periode = ArisanPeriod::create([
            'nama'            => 'Periode 2 (' . $mulai->format('Y') . '/' . ArisanPeriod::selesaiDari($mulai)->format('Y') . ')',
            'tanggal_mulai'   => $mulai,
            'tanggal_selesai' => ArisanPeriod::selesaiDari($mulai),
            'status'          => ArisanPeriod::STATUS_BERJALAN,
        ]);

        $peserta = $warga->take(10)->values();
        foreach ($peserta as $w) {
            ArisanRegistration::create([
                'arisan_period_id'  => $periode->id,
                'resident_id'       => $w->id,
                'status'            => ArisanRegistration::STATUS_DISETUJUI,
                'diverifikasi_oleh' => $bendahara?->id,
                'diverifikasi_pada' => $mulai,
            ]);
        }

        foreach ($warga->slice(10, 2) as $w) {
            ArisanRegistration::create([
                'arisan_period_id' => $periode->id,
                'resident_id'      => $w->id,
                'status'           => ArisanRegistration::STATUS_MENUNGGU,
                'catatan'          => 'Ingin ikut arisan tahun ini',
            ]);
        }

        ArisanRegistration::create([
            'arisan_period_id'   => $periode->id,
            'resident_id'        => $warga[12]->id,
            'status'             => ArisanRegistration::STATUS_DITOLAK,
            'catatan_verifikasi' => 'Data warga belum lengkap, silakan daftar ulang',
            'diverifikasi_oleh'  => $bendahara?->id,
            'diverifikasi_pada'  => $mulai,
        ]);

        // Putaran 1: sudah diundi, semua peserta setor, pemenang peserta pertama.
        $tanggal1 = $mulai->copy()->addMonth();
        $putaran1 = ArisanRound::create([
            'arisan_period_id' => $periode->id,
            'nomor'            => 1,
            'tanggal'          => $tanggal1,
            'nominal'          => 50000,
            'status'           => ArisanRound::STATUS_SELESAI,
            'pemenang_id'      => $peserta[0]->id,
            'diundi_pada'      => $tanggal1,
        ]);
        foreach ($peserta as $w) {
            ArisanPayment::create([
                'arisan_round_id'   => $putaran1->id,
                'resident_id'       => $w->id,
                'jumlah'            => 50000,
                'metode'            => 'tunai',
                'status'            => ArisanPayment::STATUS_LUNAS,
                'diverifikasi_oleh' => $bendahara?->id,
                'diverifikasi_pada' => $tanggal1,
                'dibayar_pada'      => $tanggal1,
            ]);
        }

        // Putaran 2: masih berjalan, 5 peserta sudah setor, 1 menunggu verifikasi.
        $putaran2 = ArisanRound::create([
            'arisan_period_id' => $periode->id,
            'nomor'            => 2,
            'tanggal'          => now()->addWeek(),
            'nominal'          => 50000,
            'status'           => ArisanRound::STATUS_BERJALAN,
        ]);
        foreach ($peserta->slice(1, 5) as $w) {
            ArisanPayment::create([
                'arisan_round_id'   => $putaran2->id,
                'resident_id'       => $w->id,
                'jumlah'            => 50000,
                'metode'            => 'tunai',
                'status'            => ArisanPayment::STATUS_LUNAS,
                'diverifikasi_oleh' => $bendahara?->id,
                'diverifikasi_pada' => now(),
                'dibayar_pada'      => now(),
            ]);
        }
        ArisanPayment::create([
            'arisan_round_id' => $putaran2->id,
            'resident_id'     => $peserta[6]->id,
            'jumlah'          => 50000,
            'metode'          => 'transfer_manual',
            'status'          => ArisanPayment::STATUS_MENUNGGU,
            'bukti_transfer'  => 'bukti-arisan/contoh.jpg',
            'dibayar_pada'    => now(),
        ]);
    }
}
