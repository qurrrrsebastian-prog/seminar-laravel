<?php

namespace App\Entity\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    protected $table = 'tb_pembayaran';

    protected $fillable = [
        'pendaftaran_id',
        'jumlah',
        'metode',
        'tanggal_bayar',
        'status',
        'bukti_bayar',
    ];

    protected function casts(): array
    {
        return [
            'jumlah' => 'integer',
            'tanggal_bayar' => 'datetime',
        ];
    }

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class, 'pendaftaran_id');
    }
}
