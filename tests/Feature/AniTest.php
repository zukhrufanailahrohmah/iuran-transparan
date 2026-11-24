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
use App\Services\PaymentGateway;
use Illuminate\Support\Facades\Http;

class AniTest extends TestCase
{
    use RefreshDatabase;

    public function test_a3_tunai_oleh_bendahara_langsung_lunas(): void
    {
        $admin = User::factory()->create(['peran' => 'bendahara']);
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
        $admin = User::factory()->create(['peran' => 'bendahara']);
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

    $user = User::factory()->create(['peran' => 'warga']);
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
    $admin = User::factory()->create(['peran' => 'bendahara']);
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
    $admin = User::factory()->create(['peran' => 'bendahara']);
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
    $admin = User::factory()->create(['peran' => 'bendahara']);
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
    $warga = User::factory()->create(['peran' => 'warga']);

    $this->actingAs($warga)
        ->get(route('pembayaran.verifikasi'))
        ->assertForbidden();
    }

    public function test_c1_batalkan_lunas_dengan_alasan_data_tetap_ada(): void
    {
    $admin = User::factory()->create(['peran' => 'bendahara']);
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
    $admin = User::factory()->create(['peran' => 'bendahara']);
    $payment = Payment::factory()->create(['status' => 'lunas']);

    $this->actingAs($admin)
        ->post(route('pembayaran.batalkan', $payment), ['catatan_verifikasi' => ''])
        ->assertSessionHasErrors('catatan_verifikasi');

    $this->assertDatabaseHas('payments', ['id' => $payment->id, 'status' => 'lunas']);
    }

    public function test_c3_pembayaran_belum_lunas_tidak_bisa_dibatalkan(): void
    {
    $admin = User::factory()->create(['peran' => 'bendahara']);
    $payment = Payment::factory()->create(['status' => 'menunggu_verifikasi']);

    $this->actingAs($admin)
        ->post(route('pembayaran.batalkan', $payment), ['catatan_verifikasi' => 'Coba batalkan'])
        ->assertSessionHas('error');

    $this->assertDatabaseHas('payments', ['id' => $payment->id, 'status' => 'menunggu_verifikasi']);
    }

    public function test_c4_warga_tidak_bisa_membatalkan_pembayaran(): void
    {
    $warga = User::factory()->create(['peran' => 'warga']);
    $payment = Payment::factory()->create(['status' => 'lunas']);

    $this->actingAs($warga)
        ->post(route('pembayaran.batalkan', $payment), ['catatan_verifikasi' => 'Coba batalkan'])
        ->assertForbidden();

    $this->assertDatabaseHas('payments', ['id' => $payment->id, 'status' => 'lunas']);
    }

    public function test_d1_bendahara_bisa_membuka_detail_pembayaran(): void
    {
    $admin = User::factory()->create(['peran' => 'bendahara']);
    $payment = Payment::factory()->create();

    $this->actingAs($admin)
        ->get(route('pembayaran.show', $payment))
        ->assertOk()
        ->assertSee($payment->resident->nama);
    }

    public function test_d2_warga_bisa_membuka_detail_pembayaran_miliknya(): void
    {
    $user = User::factory()->create(['peran' => 'warga']);
    $resident = Resident::factory()->create(['user_id' => $user->id]);
    $payment = Payment::factory()->create(['resident_id' => $resident->id]);

    $this->actingAs($user)
        ->get(route('pembayaran.show', $payment))
        ->assertOk();
    }

    public function test_d3_warga_tidak_bisa_membuka_detail_milik_warga_lain(): void
    {
    $user = User::factory()->create(['peran' => 'warga']);
    Resident::factory()->create(['user_id' => $user->id]);
    $milikOrangLain = Payment::factory()->create();

    $this->actingAs($user)
        ->get(route('pembayaran.show', $milikOrangLain))
        ->assertForbidden();
    }

    public function test_s1_iuran_saya_menampilkan_status_menunggu_verifikasi(): void
    {
    $user = User::factory()->create(['peran' => 'warga']);
    $resident = Resident::factory()->create(['user_id' => $user->id]);
    Payment::factory()->create([
        'resident_id' => $resident->id,
        'metode'      => 'transfer_manual',
        'status'      => 'menunggu_verifikasi',
        'periode'     => now()->format('Y-m'),
    ]);

    $this->actingAs($user)
        ->get(route('pembayaran.saya'))
        ->assertOk()
        ->assertSee('menunggu verifikasi bendahara');   
    }

    public function test_s2_riwayat_pembayaran_hanya_menampilkan_pembayaran_sendiri(): void
    {
        $user = User::factory()->create(['peran' => 'warga']);
        $resident = Resident::factory()->create(['user_id' => $user->id]);

        Payment::factory()->create([
            'resident_id' => $resident->id,
            'jumlah' => 12345,
        ]);

        Payment::factory()->create([
            'jumlah' => 77777,
        ]);

        $this->actingAs($user)
            ->get(route('pembayaran.riwayat'))
            ->assertOk()
            ->assertSee('12.345')
            ->assertDontSee('77.777');
    }
    
    public function test_s3_bendahara_tidak_bisa_membuka_iuran_saya(): void
    {
    $admin = User::factory()->create(['peran' => 'bendahara']);

    $this->actingAs($admin)
        ->get(route('pembayaran.saya'))
        ->assertForbidden();
    }

    private function dataIuran(array $ganti = []): array
    {
    return array_merge([
        'nama'    => 'Iuran Kebersihan',
        'nominal' => 15000,
        'periode' => 'bulanan',
        'status'  => 'aktif',
    ], $ganti);
    }

    public function test_j1_bendahara_bisa_menambah_jenis_iuran(): void
    {
    $admin = User::factory()->create(['peran' => 'bendahara']);

    $this->actingAs($admin)->post(route('iuran.store'), $this->dataIuran())
        ->assertRedirect(route('iuran.index'));

    $this->assertDatabaseHas('contribution_types', ['nama' => 'Iuran Kebersihan', 'nominal' => 15000]);
    }

    public function test_j2_nominal_negatif_atau_bukan_angka_ditolak(): void
    {
    $admin = User::factory()->create(['peran' => 'bendahara']);

    $this->actingAs($admin)->post(route('iuran.store'), $this->dataIuran(['nominal' => -100]))
        ->assertSessionHasErrors('nominal');
    $this->actingAs($admin)->post(route('iuran.store'), $this->dataIuran(['nominal' => 'lima ribu']))
        ->assertSessionHasErrors('nominal');

    $this->assertDatabaseCount('contribution_types', 0);
    }

    public function test_j3_nama_iuran_tidak_boleh_kembar(): void
    {
    $admin = User::factory()->create(['peran' => 'bendahara']);
    ContributionType::factory()->create(['nama' => 'Kas RT']);

    $this->actingAs($admin)->post(route('iuran.store'), $this->dataIuran(['nama' => 'Kas RT']))
        ->assertSessionHasErrors('nama');
    }

    public function test_j4_ubah_nominal_berhasil(): void
    {
    $admin = User::factory()->create(['peran' => 'bendahara']);
    $jenis = ContributionType::factory()->create(['nama' => 'Kas RT', 'nominal' => 10000]);

    $this->actingAs($admin)
        ->put(route('iuran.update', $jenis), $this->dataIuran(['nama' => 'Kas RT', 'nominal' => 12000]))
        ->assertRedirect(route('iuran.index'));

    $this->assertDatabaseHas('contribution_types', ['id' => $jenis->id, 'nominal' => 12000]);
    }

    public function test_j5_nonaktifkan_tidak_menghapus_data(): void
    {
    $admin = User::factory()->create(['peran' => 'bendahara']);
    $jenis = ContributionType::factory()->create();

    $this->actingAs($admin)->patch(route('iuran.status', $jenis))->assertRedirect();

    $this->assertDatabaseHas('contribution_types', ['id' => $jenis->id, 'status' => 'nonaktif']);
    $this->assertDatabaseCount('contribution_types', 1);
    }

    public function test_j6_warga_tidak_bisa_membuka_halaman_jenis_iuran(): void
    {
    $warga = User::factory()->create(['peran' => 'warga']);

    $this->actingAs($warga)->get(route('iuran.index'))->assertForbidden();
    }

    public function test_f1_halaman_form_tunai_bisa_dibuka_bendahara(): void
    {
    $admin = User::factory()->create(['peran' => 'bendahara']);

    $this->actingAs($admin)
        ->get(route('pembayaran.create-tunai'))
        ->assertOk();
    }

    public function test_f2_halaman_form_transfer_bisa_dibuka_warga(): void
    {
    $warga = User::factory()->create(['peran' => 'warga']);

    $this->actingAs($warga)
        ->get(route('pembayaran.create-transfer'))
        ->assertOk();
    }

    public function test_d4_detail_pembayaran_yang_sudah_diverifikasi_bisa_dibuka(): void
    {
    $admin = User::factory()->create(['peran' => 'bendahara']);
    $payment = Payment::factory()->create([
        'status'            => 'lunas',
        'diverifikasi_oleh' => $admin->id,
        'diverifikasi_pada' => now(),
    ]);

    $this->actingAs($admin)
        ->get(route('pembayaran.show', $payment))
        ->assertOk();
    }

    public function test_k1_bendahara_bisa_unduh_kuitansi_pembayaran_lunas(): void
    {
    $admin = User::factory()->create(['peran' => 'bendahara']);
    $payment = Payment::factory()->create([
        'status'            => 'lunas',
        'diverifikasi_oleh' => $admin->id,
        'diverifikasi_pada' => now(),
    ]);

    $this->actingAs($admin)
        ->get(route('pembayaran.kuitansi', $payment))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');
    }

    public function test_k2_warga_bisa_unduh_kuitansi_miliknya(): void
    {
    $user = User::factory()->create(['peran' => 'warga']);
    $resident = Resident::factory()->create(['user_id' => $user->id]);
    $payment = Payment::factory()->create(['resident_id' => $resident->id, 'status' => 'lunas']);

    $this->actingAs($user)
        ->get(route('pembayaran.kuitansi', $payment))
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');
    }

    public function test_a6_kuitansi_pembayaran_belum_lunas_ditolak(): void
    {
    $user = User::factory()->create(['peran' => 'warga']);
    $resident = Resident::factory()->create(['user_id' => $user->id]);
    $payment = Payment::factory()->create([
        'resident_id' => $resident->id,
        'status'      => 'menunggu_verifikasi',
    ]);
    $admin = User::factory()->create(['peran' => 'bendahara']);

    $this->actingAs($user)->get(route('pembayaran.kuitansi', $payment))->assertForbidden();
    $this->actingAs($admin)->get(route('pembayaran.kuitansi', $payment))->assertForbidden();
    }

    public function test_a6_kuitansi_milik_warga_lain_ditolak(): void
    {
    $user = User::factory()->create(['peran' => 'warga']);
    Resident::factory()->create(['user_id' => $user->id]);
    $milikOrangLain = Payment::factory()->create(['status' => 'lunas']);

    $this->actingAs($user)
        ->get(route('pembayaran.kuitansi', $milikOrangLain))
        ->assertForbidden();
    }

    protected function setUp(): void
    {
    parent::setUp();
    config(['payment.driver' => 'simulasi', 'payment.server_key' => 'kunci-tes']);
            Http::preventStrayRequests();
    }

    private function notifikasi(Payment $p, string $status = 'settlement', ?string $signature = null, ?string $gross = null): array
    {
    $gross ??= number_format($p->jumlah, 2, '.', '');
    $kode = '200';

    return [
        'order_id'           => $p->order_id,
        'status_code'        => $kode,
        'gross_amount'       => $gross,
        'transaction_status' => $status,
        'signature_key'      => $signature ?? app(PaymentGateway::class)->signature($p->order_id, $kode, $gross),
    ];
    }

    private function paymentPending(array $ganti = []): Payment
    {
    return Payment::factory()->create(array_merge([
        'status'   => 'pending',
        'metode'   => 'qris',
        'order_id' => 'IT-1-AAAAAA',
        'jumlah'   => 50000,
    ], $ganti));
    }

        public function test_a5_notifikasi_sukses_jadi_menunggu_verifikasi_bukan_lunas(): void
    {
        $p = $this->paymentPending();

        $this->postJson(route('pembayaran.notifikasi'), $this->notifikasi($p))->assertOk();

        $this->assertDatabaseHas('payments', ['id' => $p->id, 'status' => 'menunggu_verifikasi']);
        $this->assertDatabaseMissing('payments', ['id' => $p->id, 'status' => 'lunas']);
    }

    public function test_a4_notifikasi_signature_palsu_ditolak_status_tidak_berubah(): void
    {
        $p = $this->paymentPending();

        $this->postJson(route('pembayaran.notifikasi'), $this->notifikasi($p, 'settlement', 'signature-palsu'))
            ->assertForbidden();

        $this->assertDatabaseHas('payments', ['id' => $p->id, 'status' => 'pending']);
    }

    public function test_o1_notifikasi_gagal_dan_kedaluwarsa(): void
    {
        $gagal = $this->paymentPending(['order_id' => 'IT-2-BBBBBB']);
        $habis = $this->paymentPending(['order_id' => 'IT-3-CCCCCC']);

        $this->postJson(route('pembayaran.notifikasi'), $this->notifikasi($gagal, 'deny'))->assertOk();
        $this->postJson(route('pembayaran.notifikasi'), $this->notifikasi($habis, 'expire'))->assertOk();

        $this->assertDatabaseHas('payments', ['id' => $gagal->id, 'status' => 'gagal']);
        $this->assertDatabaseHas('payments', ['id' => $habis->id, 'status' => 'kedaluwarsa']);
    }

    public function test_o2_notifikasi_tidak_mengubah_pembayaran_yang_sudah_lunas(): void
    {
        $p = $this->paymentPending(['status' => 'lunas']);

        $this->postJson(route('pembayaran.notifikasi'), $this->notifikasi($p, 'deny'))->assertOk();

        $this->assertDatabaseHas('payments', ['id' => $p->id, 'status' => 'lunas']);
    }

    public function test_o3_jumlah_notifikasi_tidak_cocok_ditolak(): void
    {
        $p = $this->paymentPending();

        $this->postJson(route('pembayaran.notifikasi'), $this->notifikasi($p, 'settlement', null, '10000.00'))
            ->assertStatus(422);

        $this->assertDatabaseHas('payments', ['id' => $p->id, 'status' => 'pending']);
    }

    public function test_o4_warga_memulai_pembayaran_online_jadi_pending_dengan_nominal_iuran(): void
    {
        $user = User::factory()->create(['peran' => 'warga']);
        $resident = Resident::factory()->create(['user_id' => $user->id]);
        $iuran = ContributionType::factory()->create(['nominal' => 25000, 'status' => 'aktif']);

        $this->actingAs($user)->post(route('pembayaran.online.store'), [
            'contribution_type_id' => $iuran->id,
            'periode'              => '2026-10',
            'metode'               => 'qris',
        ])->assertRedirect();

        $this->assertDatabaseHas('payments', [
            'resident_id' => $resident->id,
            'status'      => 'pending',
            'metode'      => 'qris',
            'jumlah'      => 25000,
        ]);
        $this->assertNotNull(Payment::first()->order_id);
    }

    public function test_o5_simulasi_berhasil_jadi_menunggu_verifikasi(): void
    {
        $user = User::factory()->create(['peran' => 'warga']);
        $resident = Resident::factory()->create(['user_id' => $user->id]);
        $p = $this->paymentPending(['resident_id' => $resident->id, 'metode' => 'bank']);

        $this->actingAs($user)
            ->post(route('pembayaran.online.simulasi', $p), ['hasil' => 'berhasil'])
            ->assertRedirect();

        $this->assertDatabaseHas('payments', ['id' => $p->id, 'status' => 'menunggu_verifikasi']);
    }

    public function test_o6_pembayaran_online_milik_warga_lain_ditolak(): void
    {
        $user = User::factory()->create(['peran' => 'warga']);
        Resident::factory()->create(['user_id' => $user->id]);
        $milikOrangLain = $this->paymentPending();

        $this->actingAs($user)
            ->post(route('pembayaran.online.simulasi', $milikOrangLain), ['hasil' => 'berhasil'])
            ->assertForbidden();

        $this->assertDatabaseHas('payments', ['id' => $milikOrangLain->id, 'status' => 'pending']);
    }

    public function test_o7_sudah_lunas_tidak_bisa_memulai_pembayaran_online_lagi(): void
    {
        $user = User::factory()->create(['peran' => 'warga']);
        $resident = Resident::factory()->create(['user_id' => $user->id]);
        $iuran = ContributionType::factory()->create(['status' => 'aktif']);
        Payment::factory()->create([
            'resident_id'          => $resident->id,
            'contribution_type_id' => $iuran->id,
            'periode'              => '2026-10',
            'status'               => 'lunas',
        ]);

        $this->actingAs($user)->post(route('pembayaran.online.store'), [
            'contribution_type_id' => $iuran->id,
            'periode'              => '2026-10',
            'metode'               => 'qris',
        ])->assertSessionHasErrors('periode');

        $this->assertDatabaseCount('payments', 1);
    }

    public function test_o8_tombol_simulasi_mati_kalau_driver_midtrans(): void
    {
        config(['payment.driver' => 'midtrans']);
        $user = User::factory()->create(['peran' => 'warga']);
        $resident = Resident::factory()->create(['user_id' => $user->id]);
        $p = $this->paymentPending(['resident_id' => $resident->id]);

        $this->actingAs($user)
            ->post(route('pembayaran.online.simulasi', $p), ['hasil' => 'berhasil'])
            ->assertNotFound();

        $this->assertDatabaseHas('payments', ['id' => $p->id, 'status' => 'pending']);
    }

        public function test_m1_halaman_bayar_membuat_snap_token_saat_driver_midtrans(): void
    {
        config(['payment.driver' => 'midtrans', 'payment.client_key' => 'SB-Mid-client-tes']);
        Http::fake(['app.sandbox.midtrans.com/*' => Http::response(['token' => 'tok-123', 'redirect_url' => 'https://contoh'], 201)]);

        $user = User::factory()->create(['peran' => 'warga']);
        $resident = Resident::factory()->create(['user_id' => $user->id]);
        $p = $this->paymentPending(['resident_id' => $resident->id, 'metode' => 'qris']);

        $this->actingAs($user)->get(route('pembayaran.online.bayar', $p))
            ->assertOk()
            ->assertSee('tok-123');

        $this->assertDatabaseHas('payments', ['id' => $p->id, 'snap_token' => 'tok-123']);
    }

    public function test_m2_cek_status_settlement_jadi_menunggu_verifikasi(): void
    {
        config(['payment.driver' => 'midtrans']);
        $user = User::factory()->create(['peran' => 'warga']);
        $resident = Resident::factory()->create(['user_id' => $user->id]);
        $p = $this->paymentPending(['resident_id' => $resident->id, 'metode' => 'bank']);
        $gross = '50000.00';

        Http::fake(['api.sandbox.midtrans.com/*' => Http::response([
            'order_id'           => $p->order_id,
            'status_code'        => '200',
            'gross_amount'       => $gross,
            'transaction_status' => 'settlement',
            'signature_key'      => app(PaymentGateway::class)->signature($p->order_id, '200', $gross),
        ], 200)]);

        $this->actingAs($user)->post(route('pembayaran.online.cek', $p))->assertRedirect();

        $this->assertDatabaseHas('payments', ['id' => $p->id, 'status' => 'menunggu_verifikasi']);
    }

    public function test_m3_cek_status_404_berarti_belum_dibayar_status_tetap_pending(): void
    {
        config(['payment.driver' => 'midtrans']);
        $user = User::factory()->create(['peran' => 'warga']);
        $resident = Resident::factory()->create(['user_id' => $user->id]);
        $p = $this->paymentPending(['resident_id' => $resident->id]);

        Http::fake(['api.sandbox.midtrans.com/*' => Http::response(['status_code' => '404', 'status_message' => 'Transaction doesn\'t exist.'], 200)]);

        $this->actingAs($user)->post(route('pembayaran.online.cek', $p))->assertRedirect();

        $this->assertDatabaseHas('payments', ['id' => $p->id, 'status' => 'pending']);
    }

    public function test_m4_cek_status_dengan_signature_palsu_diabaikan(): void
    {
        config(['payment.driver' => 'midtrans']);
        $user = User::factory()->create(['peran' => 'warga']);
        $resident = Resident::factory()->create(['user_id' => $user->id]);
        $p = $this->paymentPending(['resident_id' => $resident->id]);

        Http::fake(['api.sandbox.midtrans.com/*' => Http::response([
            'order_id'           => $p->order_id,
            'status_code'        => '200',
            'gross_amount'       => '50000.00',
            'transaction_status' => 'settlement',
            'signature_key'      => 'signature-palsu',
        ], 200)]);

        $this->actingAs($user)->post(route('pembayaran.online.cek', $p))->assertRedirect();

        $this->assertDatabaseHas('payments', ['id' => $p->id, 'status' => 'pending']);
    }

    public function test_s2_riwayat_hanya_menampilkan_pembayaran_sendiri(): void
    {
        $user = User::factory()->create(['peran' => 'warga']);
        $resident = Resident::factory()->create(['user_id' => $user->id]);
        Payment::factory()->create(['resident_id' => $resident->id, 'jumlah' => 12345]);
        Payment::factory()->create(['jumlah' => 77777]); // milik warga lain

        $this->actingAs($user)
            ->get(route('pembayaran.riwayat'))
            ->assertOk()
            ->assertSee('12.345')
            ->assertDontSee('77.777');
    }

        public function test_s4_bendahara_tidak_bisa_membuka_riwayat_warga(): void
    {
        $admin = User::factory()->create(['peran' => 'bendahara']);

        $this->actingAs($admin)->get(route('pembayaran.riwayat'))->assertForbidden();
    }
}