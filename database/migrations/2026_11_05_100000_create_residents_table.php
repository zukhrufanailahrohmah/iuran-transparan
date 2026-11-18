
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration untuk membuat tabel warga.
return new class extends Migration
{
    /**
     * Membuat tabel warga.
     */
    public function up(): void
    {
        Schema::create('residents', function (Blueprint $table) {
            $table->id();

            // Keterkaitan dengan akun login.
            // Satu akun hanya dapat terhubung ke satu warga.
            // Akun boleh kosong jika warga belum memiliki akun.
            $table->foreignId('user_id')
                ->nullable()
                ->unique()
                ->constrained('pengguna')
                ->nullOnDelete();

            $table->string('nama', 100);
            $table->string('alamat', 150);
            $table->string('no_hp', 20);

            // Warga yang pindah dinonaktifkan, bukan dihapus.
            $table->string('status', 10)->default('aktif')->index();

            // Tanggal mulai warga tinggal.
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
