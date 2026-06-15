<?php

namespace App\Entity\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Seminar extends Model
{
    protected $table = 'tb_seminar';

    protected $fillable = [
        'judul',
        'deskripsi',
        'pembicara',
        'tanggal',
        'waktu_mulai',
        'waktu_selesai',
        'lokasi',
        'kuota',
        'harga',
        'bersertifikat',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'waktu_mulai' => 'datetime',
            'waktu_selesai' => 'datetime',
            'harga' => 'integer',
            'bersertifikat' => 'boolean',
        ];
    }

    public function pendaftaran(): HasMany
    {
        return $this->hasMany(Pendaftaran::class, 'seminar_id');
    }

    /**
     * Kursi tersisa = kuota - pendaftaran berstatus VALID.
     */
    public function getKuotaTersediaAttribute(): int
    {
        $terpakai = $this->pendaftaran()->where('status', 'VALID')->count();

        return max(0, $this->kuota - $terpakai);
    }

    public function getIsGratisAttribute(): bool
    {
        return (int) $this->harga === 0;
    }

    /**
     * Tema/icon seminar ditebak dari judul (tanpa kolom tambahan).
     */
    public function getIconAttribute(): string
    {
        $judul = strtolower((string) $this->judul);

        return match (true) {
            str_contains($judul, 'laravel') => 'laravel',
            str_contains($judul, 'cyber') || str_contains($judul, 'security') => 'security',
            str_contains($judul, 'artificial') || str_contains($judul, 'intelligence') || preg_match('/\bai\b/', $judul) === 1 => 'ai',
            str_contains($judul, 'data') => 'data',
            str_contains($judul, 'web') => 'web',
            str_contains($judul, 'mobile') || str_contains($judul, 'android') || str_contains($judul, 'ios') => 'mobile',
            str_contains($judul, 'cloud') => 'cloud',
            str_contains($judul, 'blockchain') || str_contains($judul, 'crypto') => 'blockchain',
            default => 'default',
        };
    }

    public function getIconLabelAttribute(): string
    {
        return match ($this->icon) {
            'laravel', 'web' => 'WEB DEV',
            'security' => 'SECURITY',
            'ai' => 'AI',
            'data' => 'DATA',
            'mobile' => 'MOBILE',
            'cloud' => 'CLOUD',
            'blockchain' => 'BLOCKCHAIN',
            default => 'SEMINAR',
        };
    }

    /**
     * Kelas Tailwind untuk badge label tema (background + text).
     */
    public function getIconColorAttribute(): string
    {
        return match ($this->icon) {
            'laravel', 'web' => 'bg-blue-50 text-blue-700',
            'security' => 'bg-red-50 text-red-700',
            'ai' => 'bg-purple-50 text-purple-700',
            'data' => 'bg-emerald-50 text-emerald-700',
            'cloud' => 'bg-sky-50 text-sky-700',
            'mobile' => 'bg-indigo-50 text-indigo-700',
            'blockchain' => 'bg-amber-50 text-amber-700',
            default => 'bg-slate-50 text-slate-700',
        };
    }
}
