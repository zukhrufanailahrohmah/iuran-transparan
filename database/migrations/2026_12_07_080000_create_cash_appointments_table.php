<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jadwal bayar cash: warga membuat janji bertemu bendahara untuk menyerahkan uang iuran.
     */
    public function up(): void
    {
        Schema::create('cash_appointments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resident_id')->constrained();

            // Periode tagihan (YYYY-MM) dan iuran yang akan dibayar.
            $table->string('periode', 7);
            $table->json('iuran_ids');
            $table->unsignedInteger('total');

            // Jadwal bertemu. Tanggal berformat YYYY-MM-DD, jam berformat HH:MM.
            $table->date('tanggal');
            $table->string('jam', 5);
            $table->text('catatan')->nullable();

            // menunggu, disetujui, ditolak, selesai, dibatalkan
            $table->string('status', 20)->default('menunggu')->index();
            $table->text('catatan_bendahara')->nullable();
            $table->foreignId('diproses_oleh')->nullable()->constrained('pengguna');
            $table->timestamp('diproses_pada')->nullable();

            $table->timestamps();

            $table->index(['tanggal', 'jam']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cash_appointments');
    }
};
