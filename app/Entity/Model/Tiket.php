<?php

namespace App\Entity\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Tiket extends Model
{
    protected $table = 'tb_tiket';

    protected $fillable = [
        'pendaftaran_id',
        'kode_qr',
        'tanggal_terbit',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_terbit' => 'datetime',
        ];
    }

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class, 'pendaftaran_id');
    }

    /**
     * Kode QR acak 12 karakter alfanumerik uppercase.
     */
    public static function generateQR(): string
    {
        return strtoupper(Str::random(12));
    }
}
