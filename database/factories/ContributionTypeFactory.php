<?php

namespace Database\Factories;

use App\Models\ContributionType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ContributionType>
 */
class ContributionTypeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nama' => 'Iuran ' . ucfirst(fake()->unique()->word()),
            'nominal' => fake()->randomElement([5000, 10000, 15000, 20000, 25000]),
            'periode' => 'bulanan',
            'status' => ContributionType::STATUS_AKTIF,
        ];
    }

    public function nonaktif(): static
    {
        return $this->state(fn () => ['status' => ContributionType::STATUS_NONAKTIF]);
    }
}
