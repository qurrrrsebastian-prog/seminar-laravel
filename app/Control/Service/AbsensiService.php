<?php

namespace App\Control\Service;

use App\Entity\Model\Absensi;
use App\Entity\Model\Pendaftaran;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class AbsensiService
{
    /**
     * Catat kehadiran peserta (idempotent). Tiket ditandai DIGUNAKAN.
     */
    public function catatKehadiran(int $pendaftaranId): Absensi
    {
        return DB::transaction(function () use ($pendaftaranId) {
            $pendaftaran = Pendaftaran::with('tiket')->findOrFail($pendaftaranId);

            $absensi = Absensi::updateOrCreate(
                ['pendaftaran_id' => $pendaftaran->id],
                ['status_kehadiran' => true, 'tanggal_hadir' => now()]
            );

            if ($pendaftaran->tiket) {
                $pendaftaran->tiket->update(['status' => 'DIGUNAKAN']);
            }

            return $absensi;
        });
    }

    /**
     * Semua pendaftaran VALID untuk satu seminar (beserta mahasiswa, tiket, absensi).
     */
    public function getPesertaSeminar(int $seminarId): Collection
    {
        return Pendaftaran::with(['mahasiswa', 'tiket', 'absensi'])
            ->where('seminar_id', $seminarId)
            ->where('status', 'VALID')
            ->get();
    }

    /**
     * Peserta yang sudah hadir.
     */
    public function getPesertaHadir(int $seminarId): Collection
    {
        return Pendaftaran::with(['mahasiswa', 'absensi', 'sertifikat'])
            ->where('seminar_id', $seminarId)
            ->whereHas('absensi', fn ($q) => $q->where('status_kehadiran', true))
            ->get();
    }
}
