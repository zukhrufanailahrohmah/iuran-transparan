<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('resident_id')->constrained();
            $table->foreignId('contribution_type_id')->constrained();
            $table->string('periode', 7);
            $table->unsignedInteger('jumlah');
            $table->string('metode', 20);
            $table->string('status', 25)->index();
            $table->string('bukti_transfer')->nullable();
            $table->foreignId('diverifikasi_oleh')->nullable()->constrained('pengguna');
            $table->timestamp('diverifikasi_pada')->nullable();
            $table->text('catatan_verifikasi')->nullable();
            $table->string('order_id')->nullable();
            $table->string('gateway_ref')->nullable();
            $table->string('snap_token')->nullable();
            $table->string('status_gateway')->nullable();
            $table->timestamp('dibayar_pada')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};