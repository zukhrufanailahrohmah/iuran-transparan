<?php

namespace Tests\Feature;

use App\Models\Expense;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Tes modul Nabila: pengeluaran.
 * B1 sampai B3 adalah skenario dari daftar tugas. Tes lain melengkapi.
 */
class NabilaTest extends TestCase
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

    private function dataValid(array $ganti = []): array
    {
        return array_merge([
            'tanggal'    => now()->toDateString(),
            'kategori'   => 'Kebersihan',
            'keterangan' => 'Pembelian sapu dan pengki',
            'jumlah'     => 50000,
        ], $ganti);
    }

    // ---------------------------------------------------------------- B1 sampai B3

    public function test_b1_pengeluaran_dengan_jumlah_kosong_atau_negatif_ditolak(): void
    {
        $bendahara = $this->bendahara();

        $this->actingAs($bendahara)
            ->post(route('pengeluaran.store'), $this->dataValid(['jumlah' => '']))
            ->assertSessionHasErrors('jumlah');

        $this->actingAs($bendahara)
            ->post(route('pengeluaran.store'), $this->dataValid(['jumlah' => -5000]))
            ->assertSessionHasErrors('jumlah');

        $this->assertDatabaseCount('expenses', 0);
    }

    public function test_b3_warga_biasa_membuka_halaman_input_pengeluaran_ditolak(): void
    {
        $warga = $this->warga();

        $this->actingAs($warga)->get(route('pengeluaran.create'))->assertForbidden();
        $this->actingAs($warga)->post(route('pengeluaran.store'), $this->dataValid())->assertForbidden();

        $this->assertDatabaseCount('expenses', 0);
    }

    // ---------------------------------------------------------------- Mencatat dan mengubah

    public function test_e1_bendahara_berhasil_mencatat_pengeluaran(): void
    {
        $bendahara = $this->bendahara();

        $this->actingAs($bendahara)
            ->post(route('pengeluaran.store'), $this->dataValid())
            ->assertRedirect();

        $this->assertDatabaseHas('expenses', [
            'keterangan'   => 'Pembelian sapu dan pengki',
            'jumlah'       => 50000,
            'status'       => 'aktif',
            'dicatat_oleh' => $bendahara->id,
        ]);
    }

    public function test_e2_nota_dengan_format_salah_ditolak(): void
    {
        Storage::fake('public');

        $this->actingAs($this->bendahara())
            ->post(route('pengeluaran.store'), $this->dataValid([
                'nota' => UploadedFile::fake()->create('nota.exe', 100),
            ]))
            ->assertSessionHasErrors('nota');

        $this->assertDatabaseCount('expenses', 0);
    }

    public function test_e3_nota_pdf_yang_valid_tersimpan(): void
    {
        Storage::fake('public');

        $this->actingAs($this->bendahara())
            ->post(route('pengeluaran.store'), $this->dataValid([
                'nota' => UploadedFile::fake()->create('nota.pdf', 100),
            ]))
            ->assertSessionHasNoErrors();

        $expense = Expense::firstOrFail();
        $this->assertNotNull($expense->nota);
        Storage::disk('public')->assertExists($expense->nota);
    }

    public function test_e4_kategori_di_luar_daftar_ditolak(): void
    {
        $this->actingAs($this->bendahara())
            ->post(route('pengeluaran.store'), $this->dataValid(['kategori' => 'Judi Online']))
            ->assertSessionHasErrors('kategori');
    }

    public function test_e5_tanggal_masa_depan_ditolak(): void
    {
        $this->actingAs($this->bendahara())
            ->post(route('pengeluaran.store'), $this->dataValid(['tanggal' => now()->addDays(3)->toDateString()]))
            ->assertSessionHasErrors('tanggal');
    }

    public function test_e6_bendahara_bisa_mengubah_pengeluaran(): void
    {
        $expense = Expense::factory()->create(['keterangan' => 'Lama', 'jumlah' => 10000]);

        $this->actingAs($this->bendahara())
            ->put(route('pengeluaran.update', $expense), $this->dataValid([
                'keterangan' => 'Baru',
                'jumlah'     => 25000,
            ]))
            ->assertRedirect(route('pengeluaran.show', $expense));

        $this->assertDatabaseHas('expenses', ['id' => $expense->id, 'keterangan' => 'Baru', 'jumlah' => 25000]);
    }

    // ---------------------------------------------------------------- Pembatalan

    public function test_c1_batalkan_dengan_alasan_data_tidak_dihapus(): void
    {
        $bendahara = $this->bendahara();
        $expense   = Expense::factory()->create();

        $this->actingAs($bendahara)
            ->post(route('pengeluaran.batalkan', $expense), ['alasan' => 'Salah input nominal'])
            ->assertRedirect(route('pengeluaran.show', $expense));

        $this->assertDatabaseHas('expenses', [
            'id'                 => $expense->id,
            'status'             => 'dibatalkan',
            'catatan_pembatalan' => 'Salah input nominal',
            'dibatalkan_oleh'    => $bendahara->id,
        ]);
    }

    public function test_c2_batalkan_tanpa_alasan_ditolak(): void
    {
        $expense = Expense::factory()->create();

        $this->actingAs($this->bendahara())
            ->post(route('pengeluaran.batalkan', $expense), ['alasan' => ''])
            ->assertSessionHasErrors('alasan');

        $this->assertSame('aktif', $expense->fresh()->status);
    }

    public function test_c3_pengeluaran_yang_sudah_dibatalkan_tidak_bisa_diubah(): void
    {
        $expense = Expense::factory()->dibatalkan()->create(['jumlah' => 75000]);

        $this->actingAs($this->bendahara())
            ->put(route('pengeluaran.update', $expense), $this->dataValid(['jumlah' => 999000]))
            ->assertSessionHas('error');

        $this->assertSame(75000, $expense->fresh()->jumlah);
    }

    public function test_c4_warga_tidak_bisa_membatalkan_pengeluaran(): void
    {
        $expense = Expense::factory()->create();

        $this->actingAs($this->warga())
            ->post(route('pengeluaran.batalkan', $expense), ['alasan' => 'Iseng saja'])
            ->assertForbidden();

        $this->assertSame('aktif', $expense->fresh()->status);
    }

    // ---------------------------------------------------------------- Halaman detail

    public function test_d1_bendahara_bisa_membuka_detail_pengeluaran(): void
    {
        $expense = Expense::factory()->create(['keterangan' => 'Perbaikan lampu jalan Blok B']);

        $this->actingAs($this->bendahara())
            ->get(route('pengeluaran.show', $expense))
            ->assertOk()
            ->assertSee('Perbaikan lampu jalan Blok B');
    }

    public function test_d2_warga_bisa_melihat_detail_pengeluaran_aktif(): void
    {
        $expense = Expense::factory()->create(['keterangan' => 'Konsumsi kerja bakti']);

        $this->actingAs($this->warga())
            ->get(route('pengeluaran.show', $expense))
            ->assertOk()
            ->assertSee('Konsumsi kerja bakti');
    }

    public function test_d3_warga_tidak_bisa_melihat_detail_pengeluaran_yang_dibatalkan(): void
    {
        $expense = Expense::factory()->dibatalkan()->create();

        $this->actingAs($this->warga())
            ->get(route('pengeluaran.show', $expense))
            ->assertNotFound();
    }

    // ---------------------------------------------------------------- Daftar, filter, Kas RT

    public function test_i1_daftar_bisa_difilter_per_bulan_dan_dicari(): void
    {
        Expense::factory()->create(['tanggal' => '2026-10-15', 'keterangan' => 'Honor Oktober']);
        Expense::factory()->create(['tanggal' => '2026-09-15', 'keterangan' => 'Honor September']);

        $bendahara = $this->bendahara();

        $this->actingAs($bendahara)
            ->get(route('pengeluaran.index', ['periode' => '2026-10']))
            ->assertSee('Honor Oktober')
            ->assertDontSee('Honor September');

        $this->actingAs($bendahara)
            ->get(route('pengeluaran.index', ['q' => 'September']))
            ->assertSee('Honor September')
            ->assertDontSee('Honor Oktober');
    }

    public function test_i2_total_hanya_menghitung_pengeluaran_aktif(): void
    {
        Expense::factory()->create(['jumlah' => 100000]);
        Expense::factory()->create(['jumlah' => 50000]);
        Expense::factory()->dibatalkan()->create(['jumlah' => 500000]);

        $this->actingAs($this->bendahara())
            ->get(route('pengeluaran.index'))
            ->assertSee('Rp 150.000');
    }

    public function test_i3_filter_periode_dengan_format_salah_ditolak(): void
    {
        $this->actingAs($this->bendahara())
            ->get(route('pengeluaran.index', ['periode' => 'oktober']))
            ->assertSessionHasErrors('periode');
    }

    public function test_k1_kas_rt_untuk_warga_hanya_menampilkan_pengeluaran_aktif(): void
    {
        Expense::factory()->create(['keterangan' => 'Pembelian sapu baru']);
        Expense::factory()->dibatalkan()->create(['keterangan' => 'Pembelian tenda salah input']);

        $this->actingAs($this->warga())
            ->get(route('pengeluaran.kas-rt'))
            ->assertOk()
            ->assertSee('Pembelian sapu baru')
            ->assertDontSee('Pembelian tenda salah input');
    }

    public function test_k2_tamu_diarahkan_ke_halaman_login(): void
    {
        $this->get(route('pengeluaran.kas-rt'))->assertRedirect(route('login'));
    }

    public function test_m1_filter_periode_mencakup_hari_terakhir_bulan(): void
    {
        Expense::factory()->create(['tanggal' => '2026-10-31', 'keterangan' => 'Akhir Oktober']);
        Expense::factory()->create(['tanggal' => '2026-11-01', 'keterangan' => 'Awal November']);

        $hasil = Expense::padaPeriode('2026-10')->pluck('keterangan')->all();

        $this->assertSame(['Akhir Oktober'], $hasil);
    }
}
