<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Periode arisan (1 periode = 1 tahun). Semua putaran dan pendaftaran ada di dalam satu periode.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('arisan_periods', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 60);
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');

            // berjalan atau selesai (selesai = masuk arsip)
            $table->string('status', 10)->default('berjalan')->index();
            $table->timestamp('ditutup_pada')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arisan_periods');
    }
};
