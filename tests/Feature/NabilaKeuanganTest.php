<?php

namespace Tests\Feature;

use App\Models\ContributionType;
use App\Models\Expense;
use App\Models\Payment;
use App\Models\Resident;
use App\Models\User;
use App\Services\KeuanganService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Tes modul Nabila: tunggakan, riwayat, dan laporan bulanan.
 * B2 adalah skenario dari daftar tugas. Tes lain melengkapi rumus saldo dan akses.
 */
class NabilaKeuanganTest extends TestCase
{
    use RefreshDatabase;

    private function bendahara(): User
    {
        return User::factory()->create(['peran' => 'bendahara']);
    }

    private function warga(): User
    {
        return User::factory()->create(['peran' => 'warga']);
    }

    private function jenis(string $nama = 'Iuran Kebersihan', int $nominal = 15000): ContributionType
    {
        return ContributionType::factory()->create(['nama' => $nama, 'nominal' => $nominal]);
    }

    private function wargaAktif(string $nama, string $mulai = '2025-01-01'): Resident
    {
        return Resident::factory()->create(['nama' => $nama, 'tanggal_mulai_tinggal' => $mulai]);
    }

    private function bayar(Resident $warga, ContributionType $jenis, string $status = 'lunas', string $periode = '2026-10', array $ganti = []): Payment
    {
        return Payment::factory()->create(array_merge([
            'resident_id'          => $warga->id,
            'contribution_type_id' => $jenis->id,
            'periode'              => $periode,
            'jumlah'               => $jenis->nominal,
            'status'               => $status,
            'dibayar_pada'         => $periode . '-05 10:00:00',
        ], $ganti));
    }

    private function keuangan(): KeuanganService
    {
        return app(KeuanganService::class);
    }

    // ------------------------------------------------------------------- B2

    public function test_b2_warga_yang_sudah_lunas_tidak_muncul_di_daftar_tunggakan(): void
    {
        $jenis = $this->jenis();
        $lunas = $this->wargaAktif('Budi Sudah Lunas');
        $belum = $this->wargaAktif('Siti Belum Bayar');
        $this->bayar($lunas, $jenis);

        $this->actingAs($this->bendahara())
            ->get(route('tunggakan.index', ['periode' => '2026-10']))
            ->assertOk()
            ->assertSee('Siti Belum Bayar')
            ->assertDontSee('Budi Sudah Lunas');

        $nama = $this->keuangan()->daftarPenunggak('2026-10')->map(fn ($b) => $b['resident']->nama)->all();
        $this->assertSame(['Siti Belum Bayar'], $nama);
    }

    // ------------------------------------------------------------- Tunggakan

    public function test_t1_pembayaran_belum_lunas_tidak_menghapus_tunggakan(): void
    {
        $jenis = $this->jenis();
        $this->bayar($this->wargaAktif('Menunggu Verifikasi'), $jenis, 'menunggu_verifikasi');
        $this->bayar($this->wargaAktif('Ditolak Bendahara'), $jenis, 'ditolak');
        $this->bayar($this->wargaAktif('Sudah Dibatalkan'), $jenis, 'dibatalkan');

        $this->assertSame(3, $this->keuangan()->jumlahPenunggak('2026-10'));
    }

    public function test_t2_warga_nonaktif_dan_warga_baru_tidak_ditagih(): void
    {
        $this->jenis();
        $this->wargaAktif('Warga Lama');
        Resident::factory()->nonaktif()->create(['nama' => 'Warga Pindah', 'tanggal_mulai_tinggal' => '2025-01-01']);
        $this->wargaAktif('Warga Baru Nov', '2026-11-15');

        $nama = $this->keuangan()->daftarPenunggak('2026-10')->map(fn ($b) => $b['resident']->nama)->all();

        $this->assertSame(['Warga Lama'], $nama);
    }

    public function test_t3_total_tunggakan_per_warga_dijumlahkan(): void
    {
        $kebersihan = $this->jenis('Iuran Kebersihan', 15000);
        $keamanan   = $this->jenis('Iuran Keamanan', 10000);
        $warga      = $this->wargaAktif('Warga Dua Iuran');
        $this->bayar($warga, $kebersihan, 'lunas', '2026-09');   // periode lain, tidak berpengaruh

        $baris = $this->keuangan()->daftarPenunggak('2026-10')->first();

        $this->assertSame(25000, $baris['total']);
        $this->assertCount(2, $baris['iuran']);
    }

    public function test_t4_filter_jenis_iuran_hanya_menghitung_jenis_itu(): void
    {
        $kebersihan = $this->jenis('Iuran Kebersihan', 15000);
        $keamanan   = $this->jenis('Iuran Keamanan', 10000);
        $warga      = $this->wargaAktif('Warga Satu');
        $this->bayar($warga, $kebersihan);   // kebersihan lunas, keamanan belum

        $semua = $this->keuangan()->daftarPenunggak('2026-10');
        $hanyaKebersihan = $this->keuangan()->daftarPenunggak('2026-10', $kebersihan->id);

        $this->assertCount(1, $semua);
        $this->assertSame(10000, $semua->first()['total']);
        $this->assertCount(0, $hanyaKebersihan);
    }

    public function test_t5_warga_biasa_tidak_bisa_membuka_halaman_tunggakan(): void
    {
        $this->actingAs($this->warga())->get(route('tunggakan.index'))->assertForbidden();
    }

    public function test_t6_periode_tunggakan_dengan_format_salah_ditolak(): void
    {
        $this->actingAs($this->bendahara())
            ->get(route('tunggakan.index', ['periode' => 'oktober']))
            ->assertSessionHasErrors('periode');
    }

    // ---------------------------------------------------------------- Laporan

    public function test_l1_rumus_saldo_awal_pemasukan_pengeluaran_dan_saldo_akhir(): void
    {
        $jenis = $this->jenis('Iuran Kas RT', 20000);
        $warga = $this->wargaAktif('Warga Laporan');

        // Sebelum Oktober: pemasukan 100.000, pengeluaran 30.000 => saldo awal 70.000
        $this->bayar($warga, $jenis, 'lunas', '2026-09', ['jumlah' => 100000, 'dibayar_pada' => '2026-09-10 08:00:00']);
        Expense::factory()->create(['tanggal' => '2026-09-20', 'jumlah' => 30000]);

        // Oktober: yang dihitung
        $this->bayar($warga, $jenis, 'lunas', '2026-10', ['jumlah' => 50000, 'metode' => 'tunai']);
        Expense::factory()->create(['tanggal' => '2026-10-10', 'jumlah' => 20000, 'kategori' => 'Keamanan']);

        // Oktober: yang TIDAK boleh dihitung
        $this->bayar($warga, $jenis, 'menunggu_verifikasi', '2026-10', ['jumlah' => 777777]);
        Expense::factory()->dibatalkan()->create(['tanggal' => '2026-10-11', 'jumlah' => 999999]);

        $laporan = $this->keuangan()->laporanBulanan('2026-10');

        $this->assertSame(70000, $laporan['saldo_awal']);
        $this->assertSame(50000, $laporan['pemasukan']);
        $this->assertSame(20000, $laporan['pengeluaran']);
        $this->assertSame(100000, $laporan['saldo_akhir']);
        $this->assertSame(['Iuran Kas RT' => 50000], $laporan['pemasukan_per_jenis']->all());
        $this->assertSame(['Tunai' => 50000], $laporan['pemasukan_per_metode']->all());
        $this->assertSame(['Keamanan' => 20000], $laporan['pengeluaran_per_kategori']->all());
    }

    public function test_l2_batas_bulan_dihitung_dengan_benar(): void
    {
        $jenis = $this->jenis();
        $warga = $this->wargaAktif('Warga Batas');
        $this->bayar($warga, $jenis, 'lunas', '2026-10', ['jumlah' => 10000, 'dibayar_pada' => '2026-10-31 23:30:00']);
        $this->bayar($warga, $jenis, 'lunas', '2026-11', ['jumlah' => 20000, 'dibayar_pada' => '2026-11-01 00:10:00']);

        $this->assertSame(10000, $this->keuangan()->laporanBulanan('2026-10')['pemasukan']);
        $this->assertSame(20000, $this->keuangan()->laporanBulanan('2026-11')['pemasukan']);
        $this->assertSame(10000, $this->keuangan()->laporanBulanan('2026-11')['saldo_awal']);
    }

    public function test_l3_laporan_bisa_dibuka_warga_tetapi_nama_penunggak_tersembunyi(): void
    {
        $this->jenis();
        $this->wargaAktif('Nama Penunggak Rahasia');

        $this->actingAs($this->warga())
            ->get(route('laporan.bulanan', ['periode' => '2026-10']))
            ->assertOk()
            ->assertSee('Saldo akhir')
            ->assertDontSee('Nama Penunggak Rahasia');

        $this->actingAs($this->bendahara())
            ->get(route('laporan.bulanan', ['periode' => '2026-10']))
            ->assertOk()
            ->assertSee('Nama Penunggak Rahasia');
    }

    public function test_l4_periode_laporan_dengan_format_salah_ditolak(): void
    {
        $this->actingAs($this->bendahara())
            ->get(route('laporan.bulanan', ['periode' => '10-2026']))
            ->assertSessionHasErrors('periode');
    }

    public function test_l5_saldo_kas_total_untuk_dashboard(): void
    {
        $jenis = $this->jenis();
        $warga = $this->wargaAktif('Warga Saldo');
        $this->bayar($warga, $jenis, 'lunas', '2026-10', ['jumlah' => 80000]);
        $this->bayar($warga, $jenis, 'ditolak', '2026-10', ['jumlah' => 500000]);
        Expense::factory()->create(['jumlah' => 30000]);
        Expense::factory()->dibatalkan()->create(['jumlah' => 900000]);

        $this->assertSame(80000, $this->keuangan()->totalPemasukan());
        $this->assertSame(30000, $this->keuangan()->totalPengeluaran());
        $this->assertSame(50000, $this->keuangan()->saldoKas());
    }

    // ----------------------------------------------------------------- Riwayat

    public function test_r1_riwayat_menggabungkan_uang_masuk_dan_keluar_tanpa_data_batal(): void
    {
        $jenis = $this->jenis();
        $warga = $this->wargaAktif('Warga Riwayat');
        $this->bayar($warga, $jenis, 'lunas');
        $this->bayar($warga, $jenis, 'ditolak', '2026-10', ['jumlah' => 111111]);
        Expense::factory()->create(['tanggal' => '2026-10-12', 'keterangan' => 'Beli kapur semut']);
        Expense::factory()->dibatalkan()->create(['tanggal' => '2026-10-13', 'keterangan' => 'Pengeluaran salah ketik']);

        $this->actingAs($this->bendahara())
            ->get(route('riwayat.index'))
            ->assertOk()
            ->assertSee('Warga Riwayat')
            ->assertSee('Beli kapur semut')
            ->assertDontSee('Pengeluaran salah ketik')
            ->assertDontSee('111.111');
    }

    public function test_r2_riwayat_bisa_difilter_jenis_transaksi_dan_dicari(): void
    {
        $jenis = $this->jenis();
        $warga = $this->wargaAktif('Warga Masuk Saja');
        $this->bayar($warga, $jenis, 'lunas');
        Expense::factory()->create(['tanggal' => '2026-10-12', 'keterangan' => 'Beli lampu taman']);

        $bendahara = $this->bendahara();

        $this->actingAs($bendahara)
            ->get(route('riwayat.index', ['tipe' => 'keluar']))
            ->assertSee('Beli lampu taman')
            ->assertDontSee('Warga Masuk Saja');

        $this->actingAs($bendahara)
            ->get(route('riwayat.index', ['q' => 'lampu']))
            ->assertSee('Beli lampu taman')
            ->assertDontSee('Warga Masuk Saja');
    }

    public function test_r3_warga_biasa_tidak_bisa_membuka_riwayat(): void
    {
        $this->actingAs($this->warga())->get(route('riwayat.index'))->assertForbidden();
    }
}
