<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration untuk membuat tabel pengeluaran RT (modul Nabila).
return new class extends Migration
{
    /**
     * Membuat tabel pengeluaran.
     * Pengeluaran tidak dihapus permanen: dibatalkan dengan alasan (status = dibatalkan).
     */
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();

            $table->date('tanggal')->index();
            $table->string('kategori', 50)->index();
            $table->string('keterangan', 255);
            $table->unsignedInteger('jumlah');          // dalam rupiah, tanpa desimal
            $table->string('nota')->nullable();         // path file nota (jpg, png, pdf)

            $table->string('status', 12)->default('aktif')->index();   // aktif | dibatalkan

            // Siapa yang mencatat pengeluaran (bendahara). Boleh kosong untuk data contoh.
            $table->foreignId('dicatat_oleh')
                ->nullable()
                ->constrained('pengguna')
                ->nullOnDelete();

            // Data pembatalan, terisi hanya jika status = dibatalkan.
            $table->text('catatan_pembatalan')->nullable();
            $table->foreignId('dibatalkan_oleh')
                ->nullable()
                ->constrained('pengguna')
                ->nullOnDelete();
            $table->timestamp('dibatalkan_pada')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Membatalkan migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
