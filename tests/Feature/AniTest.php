<?php

namespace Tests\Feature;

use App\Models\ContributionType;
use App\Models\Payment;
use App\Models\Resident;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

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

    public function test_a2_upload_bukti_format_salah_ditolak(): void
    {
    Storage::fake('public');

    $user = User::factory()->create(['role' => 'warga']);
    Resident::factory()->create(['user_id' => $user->id]);
    $iuran = ContributionType::factory()->create();

    $this->actingAs($user)->post(route('pembayaran.store-transfer'), [
        'contribution_type_id' => $iuran->id,
        'periode'              => '2026-10',
        'jumlah'               => 50000,
        'bukti_transfer'       => UploadedFile::fake()->create('bukti.exe', 100),
    ])->assertSessionHasErrors('bukti_transfer');

    $this->assertDatabaseCount('payments', 0);
    }

    public function test_v1_bendahara_setujui_pembayaran_jadi_lunas(): void
    {
    $admin = User::factory()->create(['role' => 'admin']);
    $payment = Payment::factory()->create([
        'metode' => 'transfer_manual',
        'status' => 'menunggu_verifikasi',
    ]);

    $this->actingAs($admin)
        ->post(route('pembayaran.setujui', $payment))
        ->assertRedirect();

    $this->assertDatabaseHas('payments', [
        'id'                => $payment->id,
        'status'            => 'lunas',
        'diverifikasi_oleh' => $admin->id,
    ]);
    }

    public function test_v2_tolak_tanpa_alasan_ditolak(): void
    {
    $admin = User::factory()->create(['role' => 'admin']);
    $payment = Payment::factory()->create(['status' => 'menunggu_verifikasi']);

    $this->actingAs($admin)
        ->post(route('pembayaran.tolak', $payment), ['catatan_verifikasi' => ''])
        ->assertSessionHasErrors('catatan_verifikasi');

    $this->assertDatabaseHas('payments', [
        'id'     => $payment->id,
        'status' => 'menunggu_verifikasi',
    ]);
    }

    public function test_v3_tolak_dengan_alasan_jadi_ditolak(): void
    {
    $admin = User::factory()->create(['role' => 'admin']);
    $payment = Payment::factory()->create(['status' => 'menunggu_verifikasi']);

    $this->actingAs($admin)
        ->post(route('pembayaran.tolak', $payment), ['catatan_verifikasi' => 'Bukti transfer tidak terbaca'])
        ->assertRedirect();

    $this->assertDatabaseHas('payments', [
        'id'                 => $payment->id,
        'status'             => 'ditolak',
        'catatan_verifikasi' => 'Bukti transfer tidak terbaca',
    ]);
    }

    public function test_v4_warga_tidak_bisa_membuka_antrian_verifikasi(): void
    {
    $warga = User::factory()->create(['role' => 'warga']);

    $this->actingAs($warga)
        ->get(route('pembayaran.verifikasi'))
        ->assertForbidden();
    }

    public function test_c1_batalkan_lunas_dengan_alasan_data_tetap_ada(): void
    {
    $admin = User::factory()->create(['role' => 'admin']);
    $payment = Payment::factory()->create(['status' => 'lunas']);

    $this->actingAs($admin)
        ->post(route('pembayaran.batalkan', $payment), ['catatan_verifikasi' => 'Salah input nominal'])
        ->assertRedirect();

    $this->assertDatabaseHas('payments', [
        'id'                 => $payment->id,
        'status'             => 'dibatalkan',
        'catatan_verifikasi' => 'Salah input nominal',
    ]);
    $this->assertDatabaseCount('payments', 1);
    }

    public function test_c2_batalkan_tanpa_alasan_ditolak(): void
    {
    $admin = User::factory()->create(['role' => 'admin']);
    $payment = Payment::factory()->create(['status' => 'lunas']);

    $this->actingAs($admin)
        ->post(route('pembayaran.batalkan', $payment), ['catatan_verifikasi' => ''])
        ->assertSessionHasErrors('catatan_verifikasi');

    $this->assertDatabaseHas('payments', ['id' => $payment->id, 'status' => 'lunas']);
    }

    public function test_c3_pembayaran_belum_lunas_tidak_bisa_dibatalkan(): void
    {
    $admin = User::factory()->create(['role' => 'admin']);
    $payment = Payment::factory()->create(['status' => 'menunggu_verifikasi']);

    $this->actingAs($admin)
        ->post(route('pembayaran.batalkan', $payment), ['catatan_verifikasi' => 'Coba batalkan'])
        ->assertSessionHas('error');

    $this->assertDatabaseHas('payments', ['id' => $payment->id, 'status' => 'menunggu_verifikasi']);
    }

    public function test_c4_warga_tidak_bisa_membatalkan_pembayaran(): void
    {
    $warga = User::factory()->create(['role' => 'warga']);
    $payment = Payment::factory()->create(['status' => 'lunas']);

    $this->actingAs($warga)
        ->post(route('pembayaran.batalkan', $payment), ['catatan_verifikasi' => 'Coba batalkan'])
        ->assertForbidden();

    $this->assertDatabaseHas('payments', ['id' => $payment->id, 'status' => 'lunas']);
    }
}