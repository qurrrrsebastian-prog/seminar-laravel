<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_tiket', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_id')->constrained('tb_pendaftaran')->cascadeOnDelete();
            $table->string('kode_qr', 50)->unique();
            $table->dateTime('tanggal_terbit')->nullable();
            $table->enum('status', ['AKTIF', 'DIGUNAKAN', 'BATAL'])->default('AKTIF');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_tiket');
    }
};
