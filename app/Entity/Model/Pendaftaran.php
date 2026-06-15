<?php

namespace App\Entity\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pendaftaran extends Model
{
    protected $table = 'tb_pendaftaran';

    protected $fillable = [
        'mahasiswa_id',
        'seminar_id',
        'tanggal_daftar',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_daftar' => 'datetime',
            'status' => 'string',
        ];
    }

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(Mahasiswa::class, 'mahasiswa_id');
    }

    public function seminar(): BelongsTo
    {
        return $this->belongsTo(Seminar::class, 'seminar_id');
    }

    public function pembayaran(): HasOne
    {
        return $this->hasOne(Pembayaran::class, 'pendaftaran_id');
    }

    public function tiket(): HasOne
    {
        return $this->hasOne(Tiket::class, 'pendaftaran_id');
    }

    public function absensi(): HasOne
    {
        return $this->hasOne(Absensi::class, 'pendaftaran_id');
    }

    public function sertifikat(): HasOne
    {
        return $this->hasOne(Sertifikat::class, 'pendaftaran_id');
    }
}
