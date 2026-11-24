<?php

namespace Database\Factories;

use App\Models\ArisanRound;
use App\Models\Resident;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ArisanRound>
 */
class ArisanRoundFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nomor'       => fake()->unique()->numberBetween(1, 100000),
            'tanggal'     => fake()->dateTimeBetween('-2 months', '+1 month')->format('Y-m-d'),
            'nominal'     => 50000,
            'status'      => ArisanRound::STATUS_BERJALAN,
            'pemenang_id' => null,
            'diundi_pada' => null,
        ];
    }

    /**
     * State: putaran sudah diundi.
     */
    public function selesai(?Resident $pemenang = null): static
    {
        return $this->state(fn () => [
            'status'      => ArisanRound::STATUS_SELESAI,
            'pemenang_id' => ($pemenang ?? Resident::factory()->create(['ikut_arisan' => true]))->id,
            'diundi_pada' => now(),
        ]);
    }
}
