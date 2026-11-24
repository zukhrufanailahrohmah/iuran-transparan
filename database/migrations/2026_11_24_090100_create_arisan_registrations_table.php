<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Pendaftaran warga sebagai peserta arisan pada satu periode, diverifikasi bendahara.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('arisan_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('arisan_period_id')->constrained('arisan_periods');
            $table->foreignId('resident_id')->constrained();

            // menunggu_verifikasi, disetujui, atau ditolak
            $table->string('status', 25)->index();

            // Catatan dari warga saat mendaftar (boleh kosong).
            $table->string('catatan')->nullable();

            $table->text('catatan_verifikasi')->nullable();
            $table->foreignId('diverifikasi_oleh')->nullable()->constrained('pengguna');
            $table->timestamp('diverifikasi_pada')->nullable();

            $table->timestamps();

            // Satu warga hanya punya satu pendaftaran per periode (daftar ulang memperbarui baris yang sama).
            $table->unique(['arisan_period_id', 'resident_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arisan_registrations');
    }
};
