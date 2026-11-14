<?php

namespace Tests\Feature;

use App\Models\ContributionType;
use App\Models\Payment;
use App\Models\Resident;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AniTest extends TestCase
{
    use RefreshDatabase;

    public function test_a3_tunai_oleh_bendahara_langsung_lunas(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $resident = Resident::factory()->create();
        $iuran = ContributionType::factory()->create();

        $this->actingAs($admin)->post(route('pembayaran.store-tunai'), [
            'resident_id'    => $resident->id,
            'contribution_type_id' => $iuran->id,
            'periode'        => '2026-10',
            'jumlah'         => 50000,
        ])->assertRedirect();

        $this->assertDatabaseHas('payments', [
            'resident_id' => $resident->id,
            'metode'      => 'tunai',
            'status'      => 'lunas',
        ]);
    }

    public function test_a1_bayar_dua_kali_periode_sama_ditolak(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $payment = Payment::factory()->create(['status' => 'lunas', 'periode' => '2026-10']);

        $this->actingAs($admin)->post(route('pembayaran.store-tunai'), [
            'resident_id'    => $payment->resident_id,
            'contribution_type_id' => $payment->contribution_type_id,
            'periode'        => '2026-10',
            'jumlah'         => 50000,
        ])->assertSessionHasErrors('periode');

        $this->assertDatabaseCount('payments', 1);
    }
}