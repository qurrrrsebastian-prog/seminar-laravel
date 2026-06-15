<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_pendaftaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('tb_mahasiswa')->cascadeOnDelete();
            $table->foreignId('seminar_id')->constrained('tb_seminar')->cascadeOnDelete();
            $table->dateTime('tanggal_daftar');
            $table->enum('status', ['MENUNGGU', 'VALID', 'BATAL'])->default('MENUNGGU');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_pendaftaran');
    }
};
