<?php

namespace App\Entity\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sertifikat extends Model
{
    protected $table = 'tb_sertifikat';

    protected $fillable = [
        'pendaftaran_id',
        'nomor_sertifikat',
        'tanggal_terbit',
        'file_pdf',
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
     * Nomor sertifikat format SRT-YYYYMMDD-XXXX (XXXX = 4 digit acak).
     */
    public static function generateNomor(): string
    {
        return 'SRT-'.now()->format('Ymd').'-'.str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);
    }
}
