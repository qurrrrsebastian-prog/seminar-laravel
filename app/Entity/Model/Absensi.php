<?php

namespace App\Entity\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Absensi extends Model
{
    protected $table = 'tb_absensi';

    protected $fillable = [
        'pendaftaran_id',
        'tanggal_hadir',
        'status_kehadiran',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_hadir' => 'datetime',
            'status_kehadiran' => 'boolean',
        ];
    }

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class, 'pendaftaran_id');
    }
}
