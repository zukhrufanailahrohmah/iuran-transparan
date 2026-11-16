<?php

namespace Database\Factories;

use App\Models\Resident;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Modul Acara VIII: Factory untuk data dummy.
 *
 * @extends Factory<Resident>
 */
class ResidentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => null,
            'nama' => fake('id_ID')->name(),
            'alamat' => 'Blok ' . fake()->randomElement(['A', 'B', 'C', 'D']) . ' No. ' . fake()->numberBetween(1, 30),
            'no_hp' => '08' . fake()->numerify('#########'),
            'status' => Resident::STATUS_AKTIF,
            'tanggal_mulai_tinggal' => fake()->dateTimeBetween('-3 years', '-1 month')->format('Y-m-d'),
        ];
    }

    /**
     * State: warga sudah pindah.
     */
    public function nonaktif(): static
    {
        return $this->state(fn () => ['status' => Resident::STATUS_NONAKTIF]);
    }

    /**
     * State: warga punya akun login (membuat User baru otomatis).
     */
    public function denganAkun(): static
    {
        return $this->state(fn () => ['user_id' => User::factory()]);
    }
}
