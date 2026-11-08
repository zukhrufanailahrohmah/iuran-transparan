<?php

namespace Database\Seeders;

use App\Models\ContributionType;
use Illuminate\Database\Seeder;

class ContributionTypeSeeder extends Seeder
{
    public function run(): void
    {
        $daftar = [
            ['nama' => 'Iuran Kebersihan', 'nominal' => 15000],
            ['nama' => 'Iuran Keamanan', 'nominal' => 20000],
            ['nama' => 'Kas RT', 'nominal' => 10000],
        ];

        foreach ($daftar as $jenis) {
            ContributionType::updateOrCreate(
                ['nama' => $jenis['nama']],
                ['nominal' => $jenis['nominal'], 'periode' => 'bulanan', 'status' => 'aktif'],
            );
        }
    }
}
