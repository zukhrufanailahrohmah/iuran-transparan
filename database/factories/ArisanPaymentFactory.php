<?php

namespace Database\Factories;

use App\Models\ArisanPayment;
use App\Models\ArisanRound;
use App\Models\Resident;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ArisanPayment>
 */
class ArisanPaymentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'arisan_round_id' => ArisanRound::factory(),
            'resident_id'     => Resident::factory()->state(['ikut_arisan' => true]),
            'jumlah'          => 50000,
            'metode'          => 'tunai',
            'status'          => ArisanPayment::STATUS_LUNAS,
            'dibayar_pada'    => now(),
        ];
    }

    public function menungguVerifikasi(): static
    {
        return $this->state(fn () => [
            'metode'         => 'transfer_manual',
            'status'         => ArisanPayment::STATUS_MENUNGGU,
            'bukti_transfer' => 'bukti-arisan/contoh.jpg',
        ]);
    }
}
