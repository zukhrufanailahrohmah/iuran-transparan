<?php

namespace Database\Factories;

use App\Models\ArisanPeriod;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ArisanPeriod>
 */
class ArisanPeriodFactory extends Factory
{
    public function definition(): array
    {
        $mulai = now()->startOfDay()->subMonths(2);

        return [
            'nama'            => 'Periode ' . $mulai->year,
            'tanggal_mulai'   => $mulai->toDateString(),
            'tanggal_selesai' => ArisanPeriod::selesaiDari($mulai)->toDateString(),
            'status'          => ArisanPeriod::STATUS_BERJALAN,
            'ditutup_pada'    => null,
        ];
    }

    /**
     * State: periode yang sudah lewat satu tahun tetapi belum ditutup.
     */
    public function kedaluwarsa(): static
    {
        return $this->state(function () {
            $mulai = now()->startOfDay()->subYear()->subDays(10);

            return [
                'tanggal_mulai'   => $mulai->toDateString(),
                'tanggal_selesai' => ArisanPeriod::selesaiDari($mulai)->toDateString(),
            ];
        });
    }

    /**
     * State: periode lama yang sudah ditutup (masuk arsip).
     */
    public function selesai(): static
    {
        return $this->state(function () {
            $mulai = now()->startOfDay()->subYears(2);
            $selesai = ArisanPeriod::selesaiDari($mulai);

            return [
                'nama'            => 'Periode ' . $mulai->year,
                'tanggal_mulai'   => $mulai->toDateString(),
                'tanggal_selesai' => $selesai->toDateString(),
                'status'          => ArisanPeriod::STATUS_SELESAI,
                'ditutup_pada'    => $selesai,
            ];
        });
    }
}
