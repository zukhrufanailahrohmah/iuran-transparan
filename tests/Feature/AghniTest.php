<?php

namespace Tests\Feature;

use App\Models\ArisanPayment;
use App\Models\ArisanRound;
use App\Models\Resident;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Tes modul arisan (Aghni): G1-G3 sesuai pembagian tugas, G4-G9 tambahan.
 */
class AghniTest extends TestCase
{
    use RefreshDatabase;

    private function bendahara(): User
    {
        return User::factory()->create(['peran' => 'bendahara']);
    }

    private function pesertaSetor(ArisanRound $round, string $status = 'lunas'): Resident
    {
        $peserta = Resident::factory()->create(['ikut_arisan' => true]);
        ArisanPayment::factory()->create([
            'arisan_round_id' => $round->id,
            'resident_id'     => $peserta->id,
            'status'          => $status,
        ]);

        return $peserta;
    }

    // ---------------------------------------------------------------
    // G1-G3: aturan undian
    // ---------------------------------------------------------------

    public function test_g1_undian_dua_kali_di_putaran_yang_sama_ditolak(): void
    {
        $admin = $this->bendahara();
        $round = ArisanRound::factory()->create();
        $this->pesertaSetor($round);
        $this->pesertaSetor($round);

        $this->actingAs($admin)->post(route('arisan.undi', $round))->assertRedirect();

        $round->refresh();
        $this->assertEquals('selesai', $round->status);
        $pemenangPertama = $round->pemenang_id;
        $this->assertNotNull($pemenangPertama);

        $this->actingAs($admin)->post(route('arisan.undi', $round))->assertSessionHas('error');

        $this->assertEquals($pemenangPertama, $round->fresh()->pemenang_id);
    }

    public function test_g2_pemenang_lama_tidak_ikut_undian_berikutnya(): void
    {
        $admin = $this->bendahara();

        // Putaran 1 sudah selesai; pemenangnya tetap menyetor di putaran 2.
        $pemenangLama = Resident::factory()->create(['ikut_arisan' => true]);
        ArisanRound::factory()->selesai($pemenangLama)->create();

        $putaran2 = ArisanRound::factory()->create();
        ArisanPayment::factory()->create([
            'arisan_round_id' => $putaran2->id,
            'resident_id'     => $pemenangLama->id,
        ]);
        $calonBaru = $this->pesertaSetor($putaran2);

        $this->actingAs($admin)->post(route('arisan.undi', $putaran2))->assertRedirect();

        $this->assertEquals($calonBaru->id, $putaran2->fresh()->pemenang_id);
    }

    public function test_g3_peserta_yang_belum_setor_tidak_ikut_diundi(): void
    {
        $admin = $this->bendahara();
        $round = ArisanRound::factory()->create();

        $sudahSetor = $this->pesertaSetor($round);
        $this->pesertaSetor($round, 'menunggu_verifikasi'); // belum lunas, tidak dihitung
        Resident::factory()->create(['ikut_arisan' => true]); // tidak menyetor sama sekali

        $this->actingAs($admin)->post(route('arisan.undi', $round))->assertRedirect();

        $this->assertEquals($sudahSetor->id, $round->fresh()->pemenang_id);
    }

    // ---------------------------------------------------------------
    // Tambahan: validasi form, akses, setoran, dan halaman detail
    // ---------------------------------------------------------------

    public function test_g4_undian_tanpa_peserta_yang_memenuhi_syarat_ditolak(): void
    {
        $round = ArisanRound::factory()->create();
        Resident::factory()->create(['ikut_arisan' => true]);

        $this->actingAs($this->bendahara())
            ->post(route('arisan.undi', $round))
            ->assertSessionHas('error');

        $this->assertEquals('berjalan', $round->fresh()->status);
        $this->assertNull($round->fresh()->pemenang_id);
    }

    public function test_g5_buat_putaran_dengan_nominal_kosong_atau_negatif_ditolak(): void
    {
        $admin = $this->bendahara();

        $this->actingAs($admin)
            ->post(route('arisan.store'), ['nomor' => 1, 'tanggal' => '2026-12-01', 'nominal' => ''])
            ->assertSessionHasErrors('nominal');

        $this->actingAs($admin)
            ->post(route('arisan.store'), ['nomor' => 1, 'tanggal' => '2026-12-01', 'nominal' => -5000])
            ->assertSessionHasErrors('nominal');

        $this->assertDatabaseCount('arisan_rounds', 0);
    }

    public function test_g6_nomor_putaran_tidak_boleh_kosong_atau_kembar(): void
    {
        $admin = $this->bendahara();
        ArisanRound::factory()->create(['nomor' => 3]);

        $this->actingAs($admin)
            ->post(route('arisan.store'), ['nomor' => '', 'tanggal' => '2026-12-01', 'nominal' => 50000])
            ->assertSessionHasErrors('nomor');

        $this->actingAs($admin)
            ->post(route('arisan.store'), ['nomor' => 3, 'tanggal' => '2026-12-01', 'nominal' => 50000])
            ->assertSessionHasErrors('nomor');

        $this->assertDatabaseCount('arisan_rounds', 1);
    }

    public function test_g7_bendahara_membuat_putaran_baru_berstatus_berjalan(): void
    {
        $this->actingAs($this->bendahara())
            ->post(route('arisan.store'), ['nomor' => 1, 'tanggal' => '2026-12-01', 'nominal' => 50000])
            ->assertRedirect();

        $this->assertDatabaseHas('arisan_rounds', ['nomor' => 1, 'nominal' => 50000, 'status' => 'berjalan']);
    }

    public function test_g8_setoran_tunai_langsung_lunas_dan_tidak_boleh_ganda(): void
    {
        $admin = $this->bendahara();
        $round = ArisanRound::factory()->create(['nominal' => 75000]);
        $peserta = Resident::factory()->create(['ikut_arisan' => true]);

        $this->actingAs($admin)
            ->post(route('arisan.setoran.tunai', $round), ['resident_id' => $peserta->id])
            ->assertRedirect();

        $this->assertDatabaseHas('arisan_payments', [
            'arisan_round_id' => $round->id,
            'resident_id'     => $peserta->id,
            'jumlah'          => 75000,
            'metode'          => 'tunai',
            'status'          => 'lunas',
        ]);

        $this->actingAs($admin)
            ->post(route('arisan.setoran.tunai', $round), ['resident_id' => $peserta->id])
            ->assertSessionHasErrors('resident_id');

        $this->assertDatabaseCount('arisan_payments', 1);
    }

    public function test_g9_setoran_tunai_warga_yang_bukan_peserta_ditolak(): void
    {
        $round = ArisanRound::factory()->create();
        $bukanPeserta = Resident::factory()->create(['ikut_arisan' => false]);

        $this->actingAs($this->bendahara())
            ->post(route('arisan.setoran.tunai', $round), ['resident_id' => $bukanPeserta->id])
            ->assertSessionHasErrors('resident_id');

        $this->assertDatabaseCount('arisan_payments', 0);
    }

    public function test_g10_warga_upload_bukti_menunggu_verifikasi_lalu_disetujui(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['peran' => 'warga']);
        $warga = Resident::factory()->create(['user_id' => $user->id, 'ikut_arisan' => true]);
        $round = ArisanRound::factory()->create(['nominal' => 40000]);

        $this->actingAs($user)->post(route('arisan.setoran.transfer', $round), [
            'bukti_transfer' => UploadedFile::fake()->create('bukti.jpg', 100, 'image/jpeg'),
        ])->assertRedirect(route('arisan.saya'));

        $setoran = ArisanPayment::firstOrFail();
        $this->assertEquals('menunggu_verifikasi', $setoran->status);
        $this->assertEquals($warga->id, $setoran->resident_id);
        $this->assertEquals(40000, $setoran->jumlah);
        Storage::disk('public')->assertExists($setoran->bukti_transfer);

        $admin = $this->bendahara();
        $this->actingAs($admin)->post(route('arisan.setoran.setujui', $setoran))->assertRedirect();

        $this->assertDatabaseHas('arisan_payments', [
            'id'                => $setoran->id,
            'status'            => 'lunas',
            'diverifikasi_oleh' => $admin->id,
        ]);
    }

    public function test_g11_upload_bukti_dengan_format_salah_ditolak(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['peran' => 'warga']);
        Resident::factory()->create(['user_id' => $user->id, 'ikut_arisan' => true]);
        $round = ArisanRound::factory()->create();

        $this->actingAs($user)->post(route('arisan.setoran.transfer', $round), [
            'bukti_transfer' => UploadedFile::fake()->create('bukti.exe', 100),
        ])->assertSessionHasErrors('bukti_transfer');

        $this->assertDatabaseCount('arisan_payments', 0);
    }

    public function test_g12_tolak_setoran_wajib_alasan(): void
    {
        $admin = $this->bendahara();
        $setoran = ArisanPayment::factory()->menungguVerifikasi()->create();

        $this->actingAs($admin)
            ->post(route('arisan.setoran.tolak', $setoran), ['catatan_verifikasi' => ''])
            ->assertSessionHasErrors('catatan_verifikasi');
        $this->assertEquals('menunggu_verifikasi', $setoran->fresh()->status);

        $this->actingAs($admin)
            ->post(route('arisan.setoran.tolak', $setoran), ['catatan_verifikasi' => 'Bukti tidak terbaca'])
            ->assertRedirect();
        $this->assertDatabaseHas('arisan_payments', [
            'id'                 => $setoran->id,
            'status'             => 'ditolak',
            'catatan_verifikasi' => 'Bukti tidak terbaca',
        ]);
    }

    public function test_g13_warga_tidak_bisa_membuka_halaman_atau_aksi_bendahara(): void
    {
        $warga = User::factory()->create(['peran' => 'warga']);
        $round = ArisanRound::factory()->create();
        $this->pesertaSetor($round);

        $this->actingAs($warga)->get(route('arisan.index'))->assertForbidden();
        $this->actingAs($warga)->post(route('arisan.undi', $round))->assertForbidden();

        $this->assertEquals('berjalan', $round->fresh()->status);
    }

    public function test_g14_bendahara_tidak_bisa_membuka_arisan_saya(): void
    {
        $this->actingAs($this->bendahara())->get(route('arisan.saya'))->assertForbidden();
    }

    public function test_g15_halaman_detail_putaran_menampilkan_setoran_dan_pemenang(): void
    {
        $pemenang = Resident::factory()->create(['ikut_arisan' => true, 'nama' => 'Siti Pemenang']);
        $round = ArisanRound::factory()->selesai($pemenang)->create(['nomor' => 7]);
        ArisanPayment::factory()->create([
            'arisan_round_id' => $round->id,
            'resident_id'     => $pemenang->id,
        ]);

        $this->actingAs($this->bendahara())
            ->get(route('arisan.show', $round))
            ->assertOk()
            ->assertSee('Putaran Arisan #7')
            ->assertSee('Siti Pemenang');

        $warga = User::factory()->create(['peran' => 'warga']);
        $this->actingAs($warga)->get(route('arisan.show', $round))->assertOk();
    }

    public function test_g16_halaman_detail_putaran_yang_tidak_ada_mengembalikan_404(): void
    {
        $this->actingAs($this->bendahara())->get('/arisan/putaran/9999')->assertNotFound();
    }

    public function test_g17_arisan_saya_hanya_menampilkan_setoran_sendiri(): void
    {
        $user = User::factory()->create(['peran' => 'warga']);
        $warga = Resident::factory()->create(['user_id' => $user->id, 'ikut_arisan' => true]);
        $round = ArisanRound::factory()->create(['nomor' => 5]);

        ArisanPayment::factory()->create([
            'arisan_round_id' => $round->id,
            'resident_id'     => $warga->id,
            'jumlah'          => 12345,
        ]);
        ArisanPayment::factory()->create(['arisan_round_id' => $round->id, 'jumlah' => 77777]);

        $this->actingAs($user)
            ->get(route('arisan.saya'))
            ->assertOk()
            ->assertSee('12.345')
            ->assertDontSee('77.777');
    }

    public function test_g18_warga_yang_bukan_peserta_tidak_bisa_setor(): void
    {
        Storage::fake('public');

        $user = User::factory()->create(['peran' => 'warga']);
        Resident::factory()->create(['user_id' => $user->id, 'ikut_arisan' => false]);
        $round = ArisanRound::factory()->create();

        $this->actingAs($user)->post(route('arisan.setoran.transfer', $round), [
            'bukti_transfer' => UploadedFile::fake()->create('bukti.jpg', 100, 'image/jpeg'),
        ])->assertSessionHasErrors('bukti_transfer');

        $this->assertDatabaseCount('arisan_payments', 0);
    }
}
