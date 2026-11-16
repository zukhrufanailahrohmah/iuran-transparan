<?php

namespace Database\Seeders;

use App\Models\Resident;
use App\Models\User;
use Illuminate\Database\Seeder;

// Modul Acara XI: Seeder.
class ResidentSeeder extends Seeder
{
    public function run(): void
    {
        // Satu akun warga tetap, supaya teman satu tim bisa mencoba tampilan sisi warga.
        $akunWarga = User::factory()->create([
            'name' => 'Warga Contoh',
            'email' => 'warga@example.com',
        ]);
        Resident::factory()->create([
            'user_id' => $akunWarga->id,
            'nama' => 'Warga Contoh',
        ]);

        Resident::factory()->count(15)->create();               // warga aktif tanpa akun
        Resident::factory()->count(5)->denganAkun()->create();  // warga aktif dengan akun
        Resident::factory()->count(3)->nonaktif()->create();    // warga yang sudah pindah
    }
}
