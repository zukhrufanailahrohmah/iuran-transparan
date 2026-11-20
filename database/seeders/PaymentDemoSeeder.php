<?php

namespace Database\Seeders;

use App\Models\ContributionType;
use App\Models\Payment;
use App\Models\Resident;
use Illuminate\Database\Seeder;

// Data contoh pembayaran supaya tunggakan, riwayat, dan laporan bisa dicoba (modul Nabila).
// Jalankan setelah ResidentSeeder dan ContributionTypeSeeder.
class PaymentDemoSeeder extends Seeder
{
    public function run(): void
    {
        $warga = Resident::aktif()->orderBy('id')->get();
        $jenis = ContributionType::aktif()->orderBy('id')->get();

        foreach (['2026-08', '2026-09', '2026-10'] as $periode) {
            foreach ($jenis as $j) {
                foreach ($warga as $indeks => $w) {
                    // Sebagian warga sengaja tidak membayar supaya muncul sebagai penunggak.
                    // Pola dibuat tetap (bukan acak) supaya hasil demo selalu sama.
                    if (($indeks + $j->id) % 3 === 0) {
                        continue;
                    }

                    $tunai = ($indeks % 2 === 0);

                    Payment::create([
                        'resident_id'          => $w->id,
                        'contribution_type_id' => $j->id,
                        'periode'              => $periode,
                        'jumlah'               => $j->nominal,
                        'metode'               => $tunai ? 'tunai' : 'transfer_manual',
                        'status'               => 'lunas',
                        'dibayar_pada'         => $periode . '-10 10:00:00',
                    ]);
                }
            }
        }

        // Beberapa pembayaran yang TIDAK boleh dihitung (menunggu verifikasi, ditolak, dibatalkan).
        $lain = Resident::aktif()->orderByDesc('id')->take(3)->get();
        $iuran = $jenis->first();

        if ($iuran && $lain->count() === 3) {
            foreach ([['menunggu_verifikasi', $lain[0]], ['ditolak', $lain[1]], ['dibatalkan', $lain[2]]] as [$status, $w]) {
                Payment::create([
                    'resident_id'          => $w->id,
                    'contribution_type_id' => $iuran->id,
                    'periode'              => '2026-11',
                    'jumlah'               => $iuran->nominal,
                    'metode'               => 'transfer_manual',
                    'status'               => $status,
                ]);
            }
        }
    }
}
