<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat akun dummy untuk pengujian.
        User::factory()->firstOrCreate([
            'email' => 'test@example.com',
        ], [
            'name' => 'Test User',
        ]);

        $this->call([
            ResidentSeeder::class,
            ContributionTypeSeeder::class,
        ]);
    }
}
