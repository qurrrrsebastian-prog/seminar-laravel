<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_absensi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_id')->constrained('tb_pendaftaran')->cascadeOnDelete();
            $table->dateTime('tanggal_hadir');
            $table->boolean('status_kehadiran')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_absensi');
    }
};
