<?php

namespace Tests\Feature;

use App\Models\ContributionType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContributionTypeTest extends TestCase
{
    use RefreshDatabase;

    private function dataValid(array $ganti = []): array
    {
        return array_merge([
            'nama' => 'Iuran Kebersihan',
            'nominal' => 15000,
            'periode' => 'bulanan',
            'status' => 'aktif',
        ], $ganti);
    }

    public function test_tamu_diarahkan_ke_halaman_login(): void
    {
        $this->get(route('contribution-types.index'))->assertRedirect(route('login'));
    }

    public function test_daftar_jenis_iuran_tampil_dengan_format_rupiah(): void
    {
        $user = User::factory()->create();
        ContributionType::factory()->create(['nama' => 'Iuran Keamanan', 'nominal' => 20000]);

        $this->actingAs($user)->get(route('contribution-types.index'))
            ->assertOk()
            ->assertSee('Iuran Keamanan')
            ->assertSee('Rp 20.000');
    }

    public function test_bisa_menambah_jenis_iuran(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('contribution-types.store'), $this->dataValid())
            ->assertRedirect(route('contribution-types.index'));

        $this->assertDatabaseHas('contribution_types', ['nama' => 'Iuran Kebersihan', 'nominal' => 15000]);
    }

    public function test_nominal_negatif_atau_bukan_angka_ditolak(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('contribution-types.store'), $this->dataValid(['nominal' => -100]))
            ->assertSessionHasErrors('nominal');

        $this->actingAs($user)->post(route('contribution-types.store'), $this->dataValid(['nominal' => 'lima ribu']))
            ->assertSessionHasErrors('nominal');

        $this->assertDatabaseCount('contribution_types', 0);
    }

    public function test_nama_iuran_tidak_boleh_kembar(): void
    {
        $user = User::factory()->create();
        ContributionType::factory()->create(['nama' => 'Kas RT']);

        $this->actingAs($user)->post(route('contribution-types.store'), $this->dataValid(['nama' => 'Kas RT']))
            ->assertSessionHasErrors('nama');
    }

    public function test_bisa_mengubah_nominal_tanpa_error_nama_kembar_pada_diri_sendiri(): void
    {
        $user = User::factory()->create();
        $jenis = ContributionType::factory()->create(['nama' => 'Kas RT', 'nominal' => 10000]);

        $this->actingAs($user)->put(route('contribution-types.update', $jenis), $this->dataValid(['nama' => 'Kas RT', 'nominal' => 12000]))
            ->assertRedirect(route('contribution-types.index'));

        $this->assertDatabaseHas('contribution_types', ['id' => $jenis->id, 'nominal' => 12000]);
    }

    public function test_menonaktifkan_jenis_iuran_tidak_menghapus_data(): void
    {
        $user = User::factory()->create();
        $jenis = ContributionType::factory()->create();

        $this->actingAs($user)->patch(route('contribution-types.status', $jenis))->assertRedirect();

        $this->assertDatabaseHas('contribution_types', ['id' => $jenis->id, 'status' => 'nonaktif']);
        $this->assertDatabaseCount('contribution_types', 1);
    }
}
