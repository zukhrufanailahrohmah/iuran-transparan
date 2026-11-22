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
 * Tes PDF modul Nabila. B4 adalah skenario dari daftar tugas.
 * Butuh paket barryvdh/laravel-dompdf.
 */
class NabilaPdfTest extends TestCase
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

    // ------------------------------------------------------------------- B4

    public function test_b4_unduhan_laporan_bulanan_mengembalikan_file_pdf(): void
    {
        $this->actingAs($this->bendahara())
            ->get(route('laporan.bulanan.pdf', ['periode' => '2026-10']))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    // ---------------------------------------------------------- Tes tambahan

    public function test_p1_warga_juga_bisa_mengunduh_laporan_pdf(): void
    {
        $this->actingAs($this->warga())
            ->get(route('laporan.bulanan.pdf', ['periode' => '2026-10']))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_p2_tamu_diarahkan_ke_halaman_login(): void
    {
        $this->get(route('laporan.bulanan.pdf'))->assertRedirect(route('login'));
    }

    public function test_p3_periode_pdf_dengan_format_salah_ditolak(): void
    {
        $this->actingAs($this->bendahara())
            ->get(route('laporan.bulanan.pdf', ['periode' => 'oktober']))
            ->assertSessionHasErrors('periode');
    }

    public function test_p4_bendahara_bisa_mengunduh_daftar_tunggakan_pdf(): void
    {
        $this->actingAs($this->bendahara())
            ->get(route('tunggakan.pdf', ['periode' => '2026-10']))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_p5_warga_tidak_bisa_mengunduh_daftar_tunggakan_pdf(): void
    {
        $this->actingAs($this->warga())
            ->get(route('tunggakan.pdf'))
            ->assertForbidden();
    }

    public function test_p6_angka_di_pdf_sama_dengan_halaman_web(): void
    {
        $jenis = ContributionType::factory()->create(['nama' => 'Iuran Kas RT', 'nominal' => 20000]);
        $warga = Resident::factory()->create(['nama' => 'Warga Pdf', 'tanggal_mulai_tinggal' => '2025-01-01']);

        Payment::factory()->create([
            'resident_id'          => $warga->id,
            'contribution_type_id' => $jenis->id,
            'periode'              => '2026-10',
            'jumlah'               => 50000,
            'status'               => 'lunas',
            'dibayar_pada'         => '2026-10-05 10:00:00',
        ]);
        Expense::factory()->create(['tanggal' => '2026-10-10', 'jumlah' => 20000, 'kategori' => 'Keamanan']);

        $laporan = app(KeuanganService::class)->laporanBulanan('2026-10');

        $html = view('pdf.laporan-bulanan', [
            'laporan'   => $laporan,
            'bendahara' => true,
            'dicetak'   => now(),
        ])->render();

        // Saldo akhir 50.000 - 20.000 = 30.000, tampil sama di PDF dan halaman web.
        $this->assertSame(30000, $laporan['saldo_akhir']);
        $this->assertStringContainsString('Rp 30.000', $html);
        $this->assertStringContainsString('Iuran Kas RT', $html);
        $this->assertStringContainsString('Keamanan', $html);

        $this->actingAs($this->bendahara())
            ->get(route('laporan.bulanan', ['periode' => '2026-10']))
            ->assertSee('Rp 30.000');
    }
}
