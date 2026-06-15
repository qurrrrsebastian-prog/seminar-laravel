<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_sertifikat', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_id')->constrained('tb_pendaftaran')->cascadeOnDelete();
            $table->string('nomor_sertifikat', 100)->unique();
            $table->dateTime('tanggal_terbit')->nullable();
            $table->string('file_pdf', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_sertifikat');
    }
};
