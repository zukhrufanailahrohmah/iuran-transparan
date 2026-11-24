<?php

namespace Tests\Feature;

use App\Models\ArisanPayment;
use App\Models\ArisanPeriod;
use App\Models\ArisanRegistration;
use App\Models\ArisanRound;
use App\Models\Resident;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Tes modul arisan (Aghni): G1-G3 sesuai pembagian tugas, G4 dan seterusnya tambahan
 * (pendaftaran peserta, periode 1 tahun, arsip, dan roda undian).
 */
class AghniTest extends TestCase
{
    use RefreshDatabase;

    // ---------------------------------------------------------------
    // Pembantu
    // ---------------------------------------------------------------

    private function bendahara(): User
    {
        return User::factory()->create(['peran' => 'bendahara']);
    }

    private function periode(): ArisanPeriod
    {
        return ArisanPeriod::factory()->create();
    }

    private function putaran(ArisanPeriod $periode, array $ganti = []): ArisanRound
    {
        return ArisanRound::factory()->create(array_merge(['arisan_period_id' => $periode->id], $ganti));
    }

    /** Warga yang pendaftarannya sudah disetujui pada periode itu. */
    private function peserta(ArisanPeriod $periode): Resident
    {
        $warga = Resident::factory()->create();
        ArisanRegistration::factory()->create([
            'arisan_period_id' => $periode->id,
            'resident_id'      => $warga->id,
        ]);

        return $warga;
    }

    private function setor(ArisanRound $round, Resident $warga, string $status = 'lunas'): ArisanPayment
    {
        return ArisanPayment::factory()->create([
            'arisan_round_id' => $round->id,
            'resident_id'     => $warga->id,
            'status'          => $status,
        ]);
    }

    /** Akun warga + data warga. $periode diisi kalau akun itu sudah menjadi peserta. */
    private function akunWarga(?ArisanPeriod $periode = null): array
    {
        $user = User::factory()->create(['peran' => 'warga']);
        $warga = Resident::factory()->create(['user_id' => $user->id]);

        if ($periode) {
            ArisanRegistration::factory()->create([
                'arisan_period_id' => $periode->id,
                'resident_id'      => $warga->id,
            ]);
        }

        return [$user, $warga];
    }

    // ---------------------------------------------------------------
    // G1-G3: aturan undian
    // ---------------------------------------------------------------

    public function test_g1_undian_dua_kali_di_putaran_yang_sama_ditolak(): void
    {
        $admin = $this->bendahara();
        $periode = $this->periode();
        $round = $this->putaran($periode);
        $this->setor($round, $this->peserta($periode));
        $this->setor($round, $this->peserta($periode));

        $this->actingAs($admin)->post(route('arisan.undi', $round))->assertRedirect();

        $round->refresh();
        $this->assertSame('selesai', $round->status);
        $pemenangPertama = $round->pemenang_id;
        $this->assertNotNull($pemenangPertama);

        $this->actingAs($admin)->post(route('arisan.undi', $round))->assertSessionHas('error');

        $this->assertEquals($pemenangPertama, $round->fresh()->pemenang_id);
    }

    public function test_g2_pemenang_lama_tidak_ikut_undian_berikutnya(): void
    {
        $admin = $this->bendahara();
        $periode = $this->periode();

        // Putaran 1 sudah selesai; pemenangnya tetap menyetor di putaran 2.
        $pemenangLama = $this->peserta($periode);
        ArisanRound::factory()->selesai($pemenangLama)->create(['arisan_period_id' => $periode->id, 'nomor' => 1]);

        $putaran2 = $this->putaran($periode, ['nomor' => 2]);
        $this->setor($putaran2, $pemenangLama);
        $calonBaru = $this->peserta($periode);
        $this->setor($putaran2, $calonBaru);

        $this->actingAs($admin)->post(route('arisan.undi', $putaran2))->assertRedirect();

        $this->assertEquals($calonBaru->id, $putaran2->fresh()->pemenang_id);
    }

    public function test_g3_peserta_yang_belum_setor_tidak_ikut_diundi(): void
    {
        $admin = $this->bendahara();
        $periode = $this->periode();
        $round = $this->putaran($periode);

        $sudahSetor = $this->peserta($periode);
        $this->setor($round, $sudahSetor);
        $this->setor($round, $this->peserta($periode), 'menunggu_verifikasi'); // belum lunas, tidak dihitung
        $this->peserta($periode); // terdaftar tetapi tidak menyetor sama sekali

        $this->actingAs($admin)->post(route('arisan.undi', $round))->assertRedirect();

        $this->assertEquals($sudahSetor->id, $round->fresh()->pemenang_id);
    }

    // ---------------------------------------------------------------
    // Undian dan putaran
    // ---------------------------------------------------------------

    public function test_g4_undian_tanpa_peserta_yang_memenuhi_syarat_ditolak(): void
    {
        $periode = $this->periode();
        $round = $this->putaran($periode);
        $this->peserta($periode); // terdaftar, belum setor

        $this->actingAs($this->bendahara())
            ->post(route('arisan.undi', $round))
            ->assertSessionHas('error');

        $this->assertSame('berjalan', $round->fresh()->status);
        $this->assertNull($round->fresh()->pemenang_id);
    }

    public function test_g5_buat_putaran_dengan_nominal_kosong_atau_negatif_ditolak(): void
    {
        $admin = $this->bendahara();
        $this->periode();

        $this->actingAs($admin)
            ->post(route('arisan.store'), ['nomor' => 1, 'tanggal' => '2026-12-01', 'nominal' => ''])
            ->assertSessionHasErrors('nominal');

        $this->actingAs($admin)
            ->post(route('arisan.store'), ['nomor' => 1, 'tanggal' => '2026-12-01', 'nominal' => -5000])
            ->assertSessionHasErrors('nominal');

        $this->assertDatabaseCount('arisan_rounds', 0);
    }

    public function test_g6_nomor_putaran_tidak_boleh_kosong_atau_kembar_di_periode_yang_sama(): void
    {
        $admin = $this->bendahara();
        $periode = $this->periode();
        $this->putaran($periode, ['nomor' => 3]);

        $this->actingAs($admin)
            ->post(route('arisan.store'), ['nomor' => '', 'tanggal' => '2026-12-01', 'nominal' => 50000])
            ->assertSessionHasErrors('nomor');

        $this->actingAs($admin)
            ->post(route('arisan.store'), ['nomor' => 3, 'tanggal' => '2026-12-01', 'nominal' => 50000])
            ->assertSessionHasErrors('nomor');

        $this->assertDatabaseCount('arisan_rounds', 1);
    }

    public function test_g7_bendahara_membuat_putaran_pada_periode_berjalan(): void
    {
        $periode = $this->periode();

        $this->actingAs($this->bendahara())
            ->post(route('arisan.store'), ['nomor' => 1, 'tanggal' => '2026-12-01', 'nominal' => 50000])
            ->assertRedirect();

        $this->assertDatabaseHas('arisan_rounds', [
            'arisan_period_id' => $periode->id,
            'nomor'            => 1,
            'nominal'          => 50000,
            'status'           => 'berjalan',
        ]);
    }

    public function test_g8_nomor_putaran_boleh_sama_di_periode_yang_berbeda(): void
    {
        $lama = ArisanPeriod::factory()->selesai()->create();
        $this->putaran($lama, ['nomor' => 1, 'status' => 'selesai']);
        $this->periode();

        $this->actingAs($this->bendahara())
            ->post(route('arisan.store'), ['nomor' => 1, 'tanggal' => '2026-12-01', 'nominal' => 50000])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('arisan_rounds', 2);
    }

    // ---------------------------------------------------------------
    // Setoran
    // ---------------------------------------------------------------

    public function test_g9_setoran_tunai_langsung_lunas_dan_tidak_boleh_ganda(): void
    {
        $admin = $this->bendahara();
        $periode = $this->periode();
        $round = $this->putaran($periode, ['nominal' => 75000]);
        $peserta = $this->peserta($periode);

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

    public function test_g10_setoran_tunai_warga_yang_belum_disetujui_sebagai_peserta_ditolak(): void
    {
        $periode = $this->periode();
        $round = $this->putaran($periode);

        $belumDaftar = Resident::factory()->create();
        $masihMenunggu = Resident::factory()->create();
        ArisanRegistration::factory()->menunggu()->create([
            'arisan_period_id' => $periode->id,
            'resident_id'      => $masihMenunggu->id,
        ]);

        $admin = $this->bendahara();
        $this->actingAs($admin)
            ->post(route('arisan.setoran.tunai', $round), ['resident_id' => $belumDaftar->id])
            ->assertSessionHasErrors('resident_id');
        $this->actingAs($admin)
            ->post(route('arisan.setoran.tunai', $round), ['resident_id' => $masihMenunggu->id])
            ->assertSessionHasErrors('resident_id');

        $this->assertDatabaseCount('arisan_payments', 0);
    }

    public function test_g11_warga_upload_bukti_menunggu_verifikasi_lalu_disetujui(): void
    {
        Storage::fake('public');

        $periode = $this->periode();
        [$user, $warga] = $this->akunWarga($periode);
        $round = $this->putaran($periode, ['nominal' => 40000]);

        $this->actingAs($user)->post(route('arisan.setoran.transfer', $round), [
            'bukti_transfer' => UploadedFile::fake()->create('bukti.jpg', 100, 'image/jpeg'),
        ])->assertRedirect(route('arisan.saya'));

        $setoran = ArisanPayment::firstOrFail();
        $this->assertSame('menunggu_verifikasi', $setoran->status);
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

    public function test_g12_upload_bukti_dengan_format_salah_ditolak(): void
    {
        Storage::fake('public');

        $periode = $this->periode();
        [$user] = $this->akunWarga($periode);
        $round = $this->putaran($periode);

        $this->actingAs($user)->post(route('arisan.setoran.transfer', $round), [
            'bukti_transfer' => UploadedFile::fake()->create('bukti.exe', 100),
        ])->assertSessionHasErrors('bukti_transfer');

        $this->assertDatabaseCount('arisan_payments', 0);
    }

    public function test_g13_tolak_setoran_wajib_alasan(): void
    {
        $admin = $this->bendahara();
        $setoran = ArisanPayment::factory()->menungguVerifikasi()->create();

        $this->actingAs($admin)
            ->post(route('arisan.setoran.tolak', $setoran), ['catatan_verifikasi' => ''])
            ->assertSessionHasErrors('catatan_verifikasi');
        $this->assertSame('menunggu_verifikasi', $setoran->fresh()->status);

        $this->actingAs($admin)
            ->post(route('arisan.setoran.tolak', $setoran), ['catatan_verifikasi' => 'Bukti tidak terbaca'])
            ->assertRedirect();
        $this->assertDatabaseHas('arisan_payments', [
            'id'                 => $setoran->id,
            'status'             => 'ditolak',
            'catatan_verifikasi' => 'Bukti tidak terbaca',
        ]);
    }

    public function test_g14_warga_yang_belum_peserta_tidak_bisa_setor(): void
    {
        Storage::fake('public');

        $periode = $this->periode();
        [$user] = $this->akunWarga(); // belum mendaftar
        $round = $this->putaran($periode);

        $this->actingAs($user)->post(route('arisan.setoran.transfer', $round), [
            'bukti_transfer' => UploadedFile::fake()->create('bukti.jpg', 100, 'image/jpeg'),
        ])->assertSessionHasErrors('bukti_transfer');

        $this->assertDatabaseCount('arisan_payments', 0);
    }

    public function test_g15_putaran_yang_sudah_selesai_tidak_menerima_setoran_baru(): void
    {
        $periode = $this->periode();
        $round = $this->putaran($periode, ['status' => 'selesai']);
        $peserta = $this->peserta($periode);

        $this->actingAs($this->bendahara())
            ->post(route('arisan.setoran.tunai', $round), ['resident_id' => $peserta->id])
            ->assertSessionHasErrors('resident_id');

        $this->assertDatabaseCount('arisan_payments', 0);
    }

    // ---------------------------------------------------------------
    // Akses dan halaman
    // ---------------------------------------------------------------

    public function test_g16_warga_tidak_bisa_membuka_halaman_atau_aksi_bendahara(): void
    {
        $periode = $this->periode();
        $round = $this->putaran($periode);
        $this->setor($round, $this->peserta($periode));
        $warga = User::factory()->create(['peran' => 'warga']);

        $this->actingAs($warga)->get(route('arisan.index'))->assertForbidden();
        $this->actingAs($warga)->get(route('arisan.pendaftaran.index'))->assertForbidden();
        $this->actingAs($warga)->post(route('arisan.undi', $round))->assertForbidden();
        $this->actingAs($warga)->post(route('arisan.periode.tutup'))->assertForbidden();

        $this->assertSame('berjalan', $round->fresh()->status);
    }

    public function test_g17_bendahara_tidak_bisa_membuka_arisan_saya(): void
    {
        $this->actingAs($this->bendahara())->get(route('arisan.saya'))->assertForbidden();
    }

    public function test_g18_halaman_detail_putaran_menampilkan_setoran_dan_pemenang(): void
    {
        $periode = $this->periode();
        $pemenang = Resident::factory()->create(['nama' => 'Siti Pemenang']);
        ArisanRegistration::factory()->create(['arisan_period_id' => $periode->id, 'resident_id' => $pemenang->id]);
        $round = ArisanRound::factory()->selesai($pemenang)->create(['arisan_period_id' => $periode->id, 'nomor' => 7]);
        $this->setor($round, $pemenang);

        $this->actingAs($this->bendahara())
            ->get(route('arisan.show', $round))
            ->assertOk()
            ->assertSee('Putaran Arisan #7')
            ->assertSee('Siti Pemenang');

        $warga = User::factory()->create(['peran' => 'warga']);
        $this->actingAs($warga)->get(route('arisan.show', $round))->assertOk();
    }

    public function test_g19_halaman_detail_putaran_yang_tidak_ada_mengembalikan_404(): void
    {
        $this->actingAs($this->bendahara())->get('/arisan/putaran/9999')->assertNotFound();
    }

    public function test_g20_arisan_saya_hanya_menampilkan_setoran_sendiri(): void
    {
        $periode = $this->periode();
        [$user, $warga] = $this->akunWarga($periode);
        $round = $this->putaran($periode, ['nomor' => 5]);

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

    // ---------------------------------------------------------------
    // Pendaftaran peserta (warga mendaftar, bendahara memverifikasi)
    // ---------------------------------------------------------------

    public function test_g21_warga_mendaftar_arisan_menunggu_verifikasi(): void
    {
        $periode = $this->periode();
        [$user, $warga] = $this->akunWarga();

        $this->actingAs($user)->post(route('arisan.daftar'), [
            'setuju'  => '1',
            'catatan' => 'Ingin ikut tahun ini',
        ])->assertRedirect(route('arisan.saya'));

        $this->assertDatabaseHas('arisan_registrations', [
            'arisan_period_id' => $periode->id,
            'resident_id'      => $warga->id,
            'status'           => 'menunggu_verifikasi',
            'catatan'          => 'Ingin ikut tahun ini',
        ]);
    }

    public function test_g22_pendaftaran_tanpa_centang_persetujuan_ditolak(): void
    {
        $this->periode();
        [$user] = $this->akunWarga();

        $this->actingAs($user)->post(route('arisan.daftar'), ['catatan' => 'halo'])
            ->assertSessionHasErrors('setuju');

        $this->assertDatabaseCount('arisan_registrations', 0);
    }

    public function test_g23_pendaftaran_ganda_pada_periode_yang_sama_ditolak(): void
    {
        $this->periode();
        [$user] = $this->akunWarga();

        $this->actingAs($user)->post(route('arisan.daftar'), ['setuju' => '1'])->assertRedirect();
        $this->actingAs($user)->post(route('arisan.daftar'), ['setuju' => '1'])->assertSessionHasErrors('setuju');

        $this->assertDatabaseCount('arisan_registrations', 1);
    }

    public function test_g24_pendaftaran_tanpa_periode_berjalan_ditolak(): void
    {
        [$user] = $this->akunWarga();

        $this->actingAs($user)->post(route('arisan.daftar'), ['setuju' => '1'])
            ->assertSessionHasErrors('setuju');

        $this->assertDatabaseCount('arisan_registrations', 0);
    }

    public function test_g25_bendahara_menyetujui_pendaftaran_dan_warga_menjadi_peserta(): void
    {
        $admin = $this->bendahara();
        $periode = $this->periode();
        $warga = Resident::factory()->create();
        $daftar = ArisanRegistration::factory()->menunggu()->create([
            'arisan_period_id' => $periode->id,
            'resident_id'      => $warga->id,
        ]);

        $this->assertFalse($periode->queryPeserta()->whereKey($warga->id)->exists());

        $this->actingAs($admin)->post(route('arisan.pendaftaran.setujui', $daftar))->assertRedirect();

        $this->assertDatabaseHas('arisan_registrations', [
            'id'                => $daftar->id,
            'status'            => 'disetujui',
            'diverifikasi_oleh' => $admin->id,
        ]);
        $this->assertTrue($periode->queryPeserta()->whereKey($warga->id)->exists());
    }

    public function test_g26_tolak_pendaftaran_wajib_alasan(): void
    {
        $admin = $this->bendahara();
        $daftar = ArisanRegistration::factory()->menunggu()->create();

        $this->actingAs($admin)
            ->post(route('arisan.pendaftaran.tolak', $daftar), ['catatan_verifikasi' => ''])
            ->assertSessionHasErrors('catatan_verifikasi');
        $this->assertSame('menunggu_verifikasi', $daftar->fresh()->status);

        $this->actingAs($admin)
            ->post(route('arisan.pendaftaran.tolak', $daftar), ['catatan_verifikasi' => 'Data belum lengkap'])
            ->assertRedirect();
        $this->assertDatabaseHas('arisan_registrations', [
            'id'                 => $daftar->id,
            'status'             => 'ditolak',
            'catatan_verifikasi' => 'Data belum lengkap',
        ]);
    }

    public function test_g27_warga_yang_ditolak_boleh_mendaftar_ulang(): void
    {
        $periode = $this->periode();
        [$user, $warga] = $this->akunWarga();
        ArisanRegistration::factory()->ditolak()->create([
            'arisan_period_id' => $periode->id,
            'resident_id'      => $warga->id,
        ]);

        $this->actingAs($user)->post(route('arisan.daftar'), ['setuju' => '1'])->assertRedirect();

        $this->assertDatabaseCount('arisan_registrations', 1);
        $this->assertDatabaseHas('arisan_registrations', [
            'resident_id'        => $warga->id,
            'status'             => 'menunggu_verifikasi',
            'catatan_verifikasi' => null,
        ]);
    }

    public function test_g28_warga_tidak_bisa_memverifikasi_pendaftaran(): void
    {
        $warga = User::factory()->create(['peran' => 'warga']);
        $daftar = ArisanRegistration::factory()->menunggu()->create();

        $this->actingAs($warga)->post(route('arisan.pendaftaran.setujui', $daftar))->assertForbidden();

        $this->assertSame('menunggu_verifikasi', $daftar->fresh()->status);
    }

    // ---------------------------------------------------------------
    // Periode 1 tahun dan arsip
    // ---------------------------------------------------------------

    public function test_g29_periode_yang_lewat_satu_tahun_ditutup_dan_diganti_periode_baru(): void
    {
        $lama = ArisanPeriod::factory()->kedaluwarsa()->create();
        $round = $this->putaran($lama);

        $this->actingAs($this->bendahara())->get(route('arisan.index'))->assertOk();

        $lama->refresh();
        $this->assertSame('selesai', $lama->status);
        $this->assertNotNull($lama->ditutup_pada);
        $this->assertSame('selesai', $round->fresh()->status);
        $this->assertNull($round->fresh()->pemenang_id);

        $baru = ArisanPeriod::aktif();
        $this->assertNotNull($baru);
        $this->assertNotEquals($lama->id, $baru->id);
        $this->assertSame(
            $lama->tanggal_selesai->copy()->addDay()->toDateString(),
            $baru->tanggal_mulai->toDateString()
        );
        $this->assertSame(
            $baru->tanggal_mulai->copy()->addYear()->subDay()->toDateString(),
            $baru->tanggal_selesai->toDateString()
        );
    }

    public function test_g30_perintah_artisan_memperbarui_periode(): void
    {
        $lama = ArisanPeriod::factory()->kedaluwarsa()->create();

        $this->artisan('arisan:perbarui-periode')->assertSuccessful();

        $this->assertSame('selesai', $lama->fresh()->status);
        $this->assertSame(2, ArisanPeriod::count());
        $this->assertNotNull(ArisanPeriod::aktif());
    }

    public function test_g31_pemenang_periode_lama_boleh_menang_lagi_di_periode_baru(): void
    {
        $admin = $this->bendahara();

        $lama = ArisanPeriod::factory()->selesai()->create();
        $pemenangLama = Resident::factory()->create();
        ArisanRound::factory()->selesai($pemenangLama)->create(['arisan_period_id' => $lama->id, 'nomor' => 1]);

        // Di periode baru, pemenang lama mendaftar ulang dan menyetor; ia satu-satunya kandidat.
        $baru = $this->periode();
        ArisanRegistration::factory()->create(['arisan_period_id' => $baru->id, 'resident_id' => $pemenangLama->id]);
        $round = $this->putaran($baru, ['nomor' => 1]);
        $this->setor($round, $pemenangLama);

        $this->actingAs($admin)->post(route('arisan.undi', $round))->assertRedirect();

        $this->assertEquals($pemenangLama->id, $round->fresh()->pemenang_id);
    }

    public function test_g32_bendahara_membuka_periode_pertama_selama_satu_tahun(): void
    {
        $admin = $this->bendahara();

        $this->actingAs($admin)
            ->post(route('arisan.periode.buka'), ['tanggal_mulai' => '2026-12-01'])
            ->assertRedirect(route('arisan.index'));

        $periode = ArisanPeriod::firstOrFail();
        $this->assertSame('berjalan', $periode->status);
        $this->assertSame('2026-12-01', $periode->tanggal_mulai->toDateString());
        $this->assertSame('2027-11-30', $periode->tanggal_selesai->toDateString());

        // Selama periode berjalan, periode baru tidak bisa dibuka lagi.
        $this->actingAs($admin)
            ->post(route('arisan.periode.buka'), ['tanggal_mulai' => '2027-01-01'])
            ->assertSessionHasErrors('tanggal_mulai');
        $this->assertDatabaseCount('arisan_periods', 1);
    }

    public function test_g33_tutup_periode_manual_masuk_arsip_dan_membuka_periode_baru(): void
    {
        $periode = $this->periode();
        $round = $this->putaran($periode);

        $this->actingAs($this->bendahara())
            ->post(route('arisan.periode.tutup'))
            ->assertRedirect(route('arisan.index'));

        $this->assertSame('selesai', $periode->fresh()->status);
        $this->assertTrue($round->fresh()->tanpaUndian());
        $this->assertSame(2, ArisanPeriod::count());
        $this->assertNotEquals($periode->id, ArisanPeriod::aktif()->id);
    }

    public function test_g34_arsip_menampilkan_periode_yang_sudah_ditutup(): void
    {
        $lama = ArisanPeriod::factory()->selesai()->create(['nama' => 'Periode Arsip Uji']);
        $aktif = $this->periode();

        $this->actingAs($this->bendahara())
            ->get(route('arisan.arsip.index'))
            ->assertOk()
            ->assertSee('Periode Arsip Uji');

        $this->actingAs($this->bendahara())->get(route('arisan.arsip.show', $lama))->assertOk();

        // Periode yang masih berjalan bukan arsip.
        $this->actingAs($this->bendahara())->get(route('arisan.arsip.show', $aktif))->assertNotFound();

        $warga = User::factory()->create(['peran' => 'warga']);
        $this->actingAs($warga)->get(route('arisan.arsip.show', $lama))->assertOk();
    }

    public function test_g35_dokumen_arsip_bisa_diunduh_sebagai_pdf(): void
    {
        $lama = ArisanPeriod::factory()->selesai()->create();
        $peserta = $this->peserta($lama);
        $round = ArisanRound::factory()->selesai($peserta)->create(['arisan_period_id' => $lama->id, 'nomor' => 1]);
        $this->setor($round, $peserta);

        $this->actingAs($this->bendahara())
            ->get(route('arisan.arsip.pdf', $lama))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    // ---------------------------------------------------------------
    // Roda undian (JSON)
    // ---------------------------------------------------------------

    public function test_g36_roda_undian_mengembalikan_pemenang_dan_daftar_kandidat(): void
    {
        $admin = $this->bendahara();
        $periode = $this->periode();
        $round = $this->putaran($periode);
        $a = $this->peserta($periode);
        $b = $this->peserta($periode);
        $this->setor($round, $a);
        $this->setor($round, $b);

        $respons = $this->actingAs($admin)->postJson(route('arisan.undi', $round))
            ->assertOk()
            ->assertJsonStructure(['pesan', 'pemenang' => ['id', 'nama'], 'kandidat' => ['*' => ['id', 'nama']]]);

        $this->assertCount(2, $respons->json('kandidat'));
        $this->assertContains($respons->json('pemenang.id'), [$a->id, $b->id]);
        $this->assertEquals($respons->json('pemenang.id'), $round->fresh()->pemenang_id);

        // Memutar roda lagi di putaran yang sama ditolak.
        $this->actingAs($admin)->postJson(route('arisan.undi', $round))
            ->assertStatus(422)
            ->assertJsonStructure(['pesan']);
    }
}
