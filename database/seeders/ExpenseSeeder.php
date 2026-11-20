<?php

namespace Database\Seeders;

use App\Models\Expense;
use App\Models\User;
use Illuminate\Database\Seeder;

// Seeder pengeluaran (modul Nabila).
class ExpenseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun bendahara contoh supaya halaman bendahara bisa dicoba.
        // Jika Naila sudah menyediakan akun bendahara di seeder-nya, bagian ini boleh dihapus.
        $bendahara = User::firstOrCreate(
            ['email' => 'bendahara@example.com'],
            ['name' => 'Bendahara Contoh', 'password' => 'password', 'peran' => 'bendahara']
        );

        $data = [
            ['2026-08-05', 'Kebersihan',          'Pembelian sapu, pengki, dan kantong sampah',   85000],
            ['2026-08-12', 'Keamanan',            'Honor satpam bulan Agustus',                  250000],
            ['2026-08-24', 'Kegiatan Warga',      'Konsumsi kerja bakti 17 Agustus',             180000],
            ['2026-09-03', 'Perbaikan Fasilitas', 'Ganti lampu jalan Blok B',                    120000],
            ['2026-09-10', 'Keamanan',            'Honor satpam bulan September',                250000],
            ['2026-09-21', 'Administrasi',        'Fotokopi dan alat tulis pengurus RT',          45000],
            ['2026-10-02', 'Kebersihan',          'Honor petugas kebersihan bulan Oktober',      150000],
            ['2026-10-09', 'Keamanan',            'Honor satpam bulan Oktober',                  250000],
            ['2026-10-18', 'Perbaikan Fasilitas', 'Perbaikan saluran air depan Blok A',          175000],
            ['2026-11-04', 'Kegiatan Warga',      'Konsumsi rapat warga November',                90000],
        ];

        foreach ($data as [$tanggal, $kategori, $keterangan, $jumlah]) {
            Expense::create([
                'tanggal'      => $tanggal,
                'kategori'     => $kategori,
                'keterangan'   => $keterangan,
                'jumlah'       => $jumlah,
                'status'       => Expense::STATUS_AKTIF,
                'dicatat_oleh' => $bendahara->id,
            ]);
        }

        // Satu pengeluaran yang sudah dibatalkan, untuk menguji bahwa data batal tidak dihitung.
        Expense::create([
            'tanggal'            => '2026-10-15',
            'kategori'           => 'Lainnya',
            'keterangan'         => 'Pembelian tenda (salah input)',
            'jumlah'             => 500000,
            'status'             => Expense::STATUS_DIBATALKAN,
            'dicatat_oleh'       => $bendahara->id,
            'catatan_pembatalan' => 'Salah input, pembelian dibatalkan',
            'dibatalkan_oleh'    => $bendahara->id,
            'dibatalkan_pada'    => now(),
        ]);
    }
}
