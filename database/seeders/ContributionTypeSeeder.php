<?php

namespace Database\Seeders;

use App\Models\ContributionType;
use Illuminate\Database\Seeder;

class ContributionTypeSeeder extends Seeder
{
    public function run(): void
    {
        $jenisIuran = [
            [
                'nama' => 'Iuran Kebersihan',
                'nominal' => 15000,
                'periode' => 'bulanan',
                'status' => 'aktif',
            ],
            [
                'nama' => 'Iuran Keamanan',
                'nominal' => 10000,
                'periode' => 'bulanan',
                'status' => 'aktif',
            ],
            [
                'nama' => 'Iuran Kas RT',
                'nominal' => 20000,
                'periode' => 'bulanan',
                'status' => 'aktif',
            ],
        ];

        foreach ($jenisIuran as $data) {
            ContributionType::updateOrCreate(
                ['nama' => $data['nama']],
                $data
            );
        }
    }
}
