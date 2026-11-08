<?php

namespace Tests\Feature;

use App\Models\Resident;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ResidentTest extends TestCase
{
    use RefreshDatabase;

    private function dataValid(array $ganti = []): array
    {
        return array_merge([
            'nama' => 'Budi Santoso',
            'alamat' => 'Blok A No. 5',
            'no_hp' => '081234567890',
            'tanggal_mulai_tinggal' => '2025-01-15',
            'status' => 'aktif',
            'user_id' => null,
        ], $ganti);
    }

    public function test_tamu_diarahkan_ke_halaman_login(): void
    {
        $this->get(route('residents.index'))->assertRedirect(route('login'));
    }

    public function test_daftar_warga_tampil(): void
    {
        $user = User::factory()->create();
        Resident::factory()->create(['nama' => 'Budi Santoso']);

        $this->actingAs($user)->get(route('residents.index'))
            ->assertOk()
            ->assertSee('Budi Santoso');
    }

    public function test_pencarian_dan_filter_status_bekerja(): void
    {
        $user = User::factory()->create();
        Resident::factory()->create(['nama' => 'Budi Santoso']);
        Resident::factory()->create(['nama' => 'Siti Aminah']);
        Resident::factory()->nonaktif()->create(['nama' => 'Joko Pindahan']);

        $this->actingAs($user)->get(route('residents.index', ['q' => 'Budi']))
            ->assertSee('Budi Santoso')
            ->assertDontSee('Siti Aminah');

        $this->actingAs($user)->get(route('residents.index', ['status' => 'nonaktif']))
            ->assertSee('Joko Pindahan')
            ->assertDontSee('Budi Santoso');
    }

    public function test_bisa_menambah_warga(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('residents.store'), $this->dataValid())
            ->assertRedirect(route('residents.index'));

        $this->assertDatabaseHas('residents', ['nama' => 'Budi Santoso', 'status' => 'aktif']);
    }

    public function test_input_tidak_valid_ditolak(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('residents.store'), $this->dataValid([
            'nama' => '',
            'no_hp' => 'abc123',
            'tanggal_mulai_tinggal' => now()->addDay()->format('Y-m-d'),
        ]))->assertSessionHasErrors(['nama', 'no_hp', 'tanggal_mulai_tinggal']);

        $this->assertDatabaseCount('residents', 0);
    }

    public function test_satu_akun_tidak_boleh_terhubung_ke_dua_warga(): void
    {
        $user = User::factory()->create();
        $akun = User::factory()->create();
        Resident::factory()->create(['user_id' => $akun->id]);

        $this->actingAs($user)->post(route('residents.store'), $this->dataValid(['user_id' => $akun->id]))
            ->assertSessionHasErrors('user_id');
    }

    public function test_bisa_mengubah_warga(): void
    {
        $user = User::factory()->create();
        $warga = Resident::factory()->create(['nama' => 'Nama Lama']);

        $this->actingAs($user)->put(route('residents.update', $warga), $this->dataValid(['nama' => 'Nama Baru']))
            ->assertRedirect(route('residents.index'));

        $this->assertDatabaseHas('residents', ['id' => $warga->id, 'nama' => 'Nama Baru']);
    }

    public function test_menonaktifkan_warga_tidak_menghapus_data(): void
    {
        $user = User::factory()->create();
        $warga = Resident::factory()->create();

        $this->actingAs($user)->patch(route('residents.status', $warga))->assertRedirect();

        $this->assertDatabaseHas('residents', ['id' => $warga->id, 'status' => 'nonaktif']);
        $this->assertDatabaseCount('residents', 1);

        // Dipanggil lagi = diaktifkan kembali.
        $this->actingAs($user)->patch(route('residents.status', $warga));
        $this->assertDatabaseHas('residents', ['id' => $warga->id, 'status' => 'aktif']);
    }
}
