<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Modul Acara VII: Migration.
return new class extends Migration
{
    /**
     * Membuat tabel jenis iuran.
     */
    public function up(): void
    {
        Schema::create('contribution_types', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100)->unique();      // contoh: "Iuran Kebersihan"
            $table->unsignedInteger('nominal');         // dalam rupiah, tanpa desimal
            $table->string('periode', 20)->default('bulanan');   // versi UAS cukup bulanan
            $table->string('status', 10)->default('aktif')->index();   // aktif | nonaktif
            $table->timestamps();
        });
    }

    /**
     * Membatalkan migration.
     */
    public function down(): void
    {
        Schema::dropIfExists('contribution_types');
    }
};
