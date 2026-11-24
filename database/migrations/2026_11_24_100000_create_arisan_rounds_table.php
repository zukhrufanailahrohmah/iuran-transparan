<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Tabel putaran arisan (Aghni).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('arisan_rounds', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('nomor')->unique();
            $table->date('tanggal');
            $table->unsignedInteger('nominal');

            // berjalan atau selesai
            $table->string('status', 10)->default('berjalan')->index();

            // Pemenang diisi saat undian dan tidak pernah diubah lagi.
            $table->foreignId('pemenang_id')->nullable()->constrained('residents');
            $table->timestamp('diundi_pada')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arisan_rounds');
    }
};
