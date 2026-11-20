<?php

namespace Database\Factories;

use App\Models\Expense;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Expense>
 */
class ExpenseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'tanggal'      => fake()->dateTimeBetween('-2 months', 'now')->format('Y-m-d'),
            'kategori'     => fake()->randomElement(Expense::KATEGORI),
            'keterangan'   => fake()->randomElement([
                'Pembelian perlengkapan kebersihan',
                'Honor petugas kebersihan',
                'Perbaikan lampu jalan',
                'Konsumsi kerja bakti',
                'Fotokopi dan alat tulis',
            ]),
            'jumlah'       => fake()->randomElement([25000, 50000, 75000, 100000, 150000, 200000]),
            'nota'         => null,
            'status'       => Expense::STATUS_AKTIF,
            'dicatat_oleh' => null,
        ];
    }

    /**
     * State: pengeluaran sudah dibatalkan beserta alasannya.
     */
    public function dibatalkan(): static
    {
        return $this->state(fn () => [
            'status'             => Expense::STATUS_DIBATALKAN,
            'catatan_pembatalan' => 'Salah input nominal',
            'dibatalkan_pada'    => now(),
        ]);
    }
}
