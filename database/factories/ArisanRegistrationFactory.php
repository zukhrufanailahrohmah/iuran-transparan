<?php

namespace Database\Factories;

use App\Models\ArisanPeriod;
use App\Models\ArisanRegistration;
use App\Models\Resident;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ArisanRegistration>
 */
class ArisanRegistrationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'arisan_period_id'   => ArisanPeriod::factory(),
            'resident_id'        => Resident::factory(),
            'status'             => ArisanRegistration::STATUS_DISETUJUI,
            'catatan'            => null,
            'catatan_verifikasi' => null,
        ];
    }

    public function menunggu(): static
    {
        return $this->state(fn () => ['status' => ArisanRegistration::STATUS_MENUNGGU]);
    }

    public function ditolak(string $alasan = 'Data belum lengkap'): static
    {
        return $this->state(fn () => [
            'status'             => ArisanRegistration::STATUS_DITOLAK,
            'catatan_verifikasi' => $alasan,
        ]);
    }
}
