<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Tabel putaran arisan (Aghni). Setiap putaran milik satu periode.
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('arisan_rounds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('arisan_period_id')->constrained('arisan_periods');

            // Nomor putaran dihitung per periode (periode baru mulai lagi dari 1).
            $table->unsignedInteger('nomor');
            $table->date('tanggal');
            $table->unsignedInteger('nominal');

            // berjalan atau selesai
            $table->string('status', 10)->default('berjalan')->index();

            // Pemenang diisi saat undian dan tidak pernah diubah lagi.
            $table->foreignId('pemenang_id')->nullable()->constrained('residents');
            $table->timestamp('diundi_pada')->nullable();

            $table->timestamps();

            $table->unique(['arisan_period_id', 'nomor']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arisan_rounds');
    }
};
