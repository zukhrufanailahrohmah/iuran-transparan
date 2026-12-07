<?php

namespace Tests\Feature\Auth;

use App\Models\Resident;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    private function dataPendaftar(array $ubah = []): array
    {
        return array_merge([
            'name'                  => 'Test User',
            'alamat'                => 'Blok A No. 1',
            'no_hp'                 => '081234567890',
            'email'                 => 'test@example.com',
            'password'              => 'password',
            'password_confirmation' => 'password',
        ], $ubah);
    }

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', $this->dataPendaftar());

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_registration_creates_warga_account_with_resident_data(): void
    {
        $this->post('/register', $this->dataPendaftar());

        $user = User::where('email', 'test@example.com')->firstOrFail();

        $this->assertSame('warga', $user->peran);
        $this->assertDatabaseHas('residents', [
            'user_id' => $user->id,
            'nama'    => 'Test User',
            'alamat'  => 'Blok A No. 1',
            'status'  => 'aktif',
        ]);
    }

    public function test_registration_cannot_choose_own_role(): void
    {
        $this->post('/register', $this->dataPendaftar(['peran' => 'bendahara']));

        $this->assertSame('warga', User::where('email', 'test@example.com')->firstOrFail()->peran);
    }

    public function test_registration_links_existing_resident_with_same_name_and_phone(): void
    {
        $warga = Resident::create([
            'user_id'               => null,
            'nama'                  => 'Budi Santoso',
            'alamat'                => 'Blok B No. 3',
            'no_hp'                 => '081234567890',
            'status'                => 'aktif',
            'ikut_arisan'           => false,
            'tanggal_mulai_tinggal' => '2026-01-01',
        ]);

        // Huruf besar kecil dan format nomor (+62) tidak jadi masalah.
        $this->post('/register', $this->dataPendaftar([
            'name'  => 'budi santoso',
            'no_hp' => '+6281234567890',
        ]));

        $this->assertDatabaseCount('residents', 1);
        $this->assertNotNull($warga->fresh()->user_id);
    }

    public function test_registration_requires_valid_phone_number(): void
    {
        $response = $this->post('/register', $this->dataPendaftar(['no_hp' => '12345']));

        $response->assertSessionHasErrors('no_hp');
        $this->assertGuest();
    }
}
