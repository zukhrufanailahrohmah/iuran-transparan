<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Modul Acara VII: Migration (fungsi up dan down).
return new class extends Migration
{
    /**
     * Membuat tabel warga.
     */
    public function up(): void
    {
        Schema::create('residents', function (Blueprint $table) {
            $table->id();

            // Keterkaitan dengan akun login. Boleh kosong karena tidak semua warga punya akun.
            // unique(): satu akun hanya boleh terhubung ke satu warga.
            $table->foreignId('user_id')->nullable()->unique()->constrained('pengguna')->nullOnDelete();

            $table->string('nama', 100);
            $table->string('alamat', 150);          // alamat atau blok, contoh: "Blok A No. 12"
            $table->string('no_hp', 20);

            // Warga yang pindah dinonaktifkan, bukan dihapus, supaya riwayat pembayarannya tetap utuh.
            $table->string('status', 10)->default('aktif')->index();   // aktif | nonaktif

            // Mencegah warga baru langsung memiliki tunggakan bulan-bulan sebelum ia tinggal.
            $table->date('tanggal_mulai_tinggal');

            $table->timestamps();
        });
    }

    /**
     * Membatalkan migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('residents');
    }
};
