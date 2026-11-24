<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Tabel setoran peserta arisan (Aghni).
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('arisan_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('arisan_round_id')->constrained('arisan_rounds');
            $table->foreignId('resident_id')->constrained();
            $table->unsignedInteger('jumlah');

            // tunai atau transfer_manual
            $table->string('metode', 20);

            // sama dengan payments.status: menunggu_verifikasi, lunas, ditolak, dibatalkan, ...
            $table->string('status', 25)->index();

            $table->string('bukti_transfer')->nullable();
            $table->foreignId('diverifikasi_oleh')->nullable()->constrained('pengguna');
            $table->timestamp('diverifikasi_pada')->nullable();
            $table->text('catatan_verifikasi')->nullable();
            $table->timestamp('dibayar_pada')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arisan_payments');
    }
};
