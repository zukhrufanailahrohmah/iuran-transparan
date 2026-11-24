<?php

namespace Database\Seeders;

use App\Models\ArisanPayment;
use App\Models\ArisanRound;
use App\Models\Resident;
use App\Models\User;
use Illuminate\Database\Seeder;

// Data contoh arisan untuk uji coba dan demo (dijalankan setelah ResidentSeeder).
class ArisanSeeder extends Seeder
{
    public function run(): void
    {
        // Tandai 10 warga aktif sebagai peserta, termasuk akun "Warga Contoh".
        $contoh = Resident::where('nama', 'Warga Contoh')->first();
        $peserta = Resident::aktif()
            ->when($contoh, fn ($q) => $q->where('id', '!=', $contoh->id))
            ->orderBy('id')
            ->limit($contoh ? 9 : 10)
            ->get();
        if ($contoh) {
            $peserta->push($contoh);
        }
        $peserta->each->update(['ikut_arisan' => true]);

        $bendahara = User::where('peran', 'bendahara')->first();

        // Putaran 1: sudah selesai, semua peserta setor, pemenang peserta pertama.
        $putaran1 = ArisanRound::factory()->create([
            'nomor'   => 1,
            'tanggal' => now()->subMonth()->toDateString(),
            'nominal' => 50000,
        ]);
        foreach ($peserta as $warga) {
            ArisanPayment::factory()->create([
                'arisan_round_id'   => $putaran1->id,
                'resident_id'       => $warga->id,
                'jumlah'            => 50000,
                'diverifikasi_oleh' => $bendahara?->id,
                'diverifikasi_pada' => now()->subMonth(),
            ]);
        }
        $putaran1->update([
            'status'      => ArisanRound::STATUS_SELESAI,
            'pemenang_id' => $peserta->first()->id,
            'diundi_pada' => now()->subMonth(),
        ]);

        // Putaran 2: masih berjalan, sebagian sudah setor, satu menunggu verifikasi.
        $putaran2 = ArisanRound::factory()->create([
            'nomor'   => 2,
            'tanggal' => now()->addWeek()->toDateString(),
            'nominal' => 50000,
        ]);
        foreach ($peserta->slice(1, 5) as $warga) {
            ArisanPayment::factory()->create([
                'arisan_round_id' => $putaran2->id,
                'resident_id'     => $warga->id,
                'jumlah'          => 50000,
            ]);
        }
        ArisanPayment::factory()->menungguVerifikasi()->create([
            'arisan_round_id' => $putaran2->id,
            'resident_id'     => $peserta->get(6)->id,
            'jumlah'          => 50000,
        ]);
    }
}
