<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_id')->constrained('tb_pendaftaran')->cascadeOnDelete();
            $table->integer('jumlah');
            $table->string('metode', 50)->default('TRANSFER');
            $table->dateTime('tanggal_bayar')->nullable();
            $table->enum('status', ['PENDING', 'SUKSES', 'GAGAL'])->default('PENDING');
            $table->string('bukti_bayar', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_pembayaran');
    }
};
