<?php

namespace Database\Factories;

use App\Models\ContributionType;
use App\Models\Resident;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'resident_id' => Resident::factory(),
            'contribution_type_id' => ContributionType::factory(),
            'periode' => '2026-10',
            'jumlah' => 50000,
            'metode' => 'tunai',
            'status' => 'lunas',
        ];
    }
}