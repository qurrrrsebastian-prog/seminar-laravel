<?php

namespace App\Control\Service;

use App\Entity\Model\Pembayaran;
use App\Entity\Model\Pendaftaran;
use App\Entity\Model\Seminar;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class SeminarService
{
    public function __construct(
        private TiketService $tiketService,
    ) {
    }

    /**
     * Proses pendaftaran seminar (Activity Diagram).
     * Gratis  -> pendaftaran VALID + tiket terbit.
     * Berbayar -> pendaftaran MENUNGGU + pembayaran PENDING.
     *
     * @throws RuntimeException
     */
    public function daftarSeminar(int $mahasiswaId, int $seminarId, array $data = []): Pendaftaran
    {
        return DB::transaction(function () use ($mahasiswaId, $seminarId, $data) {
            $seminar = Seminar::where('id', $seminarId)->lockForUpdate()->first();

            if (! $seminar) {
                throw new RuntimeException('Seminar tidak ditemukan.');
            }

            if ($seminar->status !== 'AKTIF') {
                throw new RuntimeException('Seminar ini sedang tidak menerima pendaftaran.');
            }

            // Anti double-daftar (sudah ada pendaftaran MENUNGGU/VALID).
            $sudah = Pendaftaran::where('mahasiswa_id', $mahasiswaId)
                ->where('seminar_id', $seminarId)
                ->whereIn('status', ['MENUNGGU', 'VALID'])
                ->exists();
            if ($sudah) {
                throw new RuntimeException('Anda sudah terdaftar pada seminar ini.');
            }

            // Cek kuota (jumlah VALID).
            $terpakai = Pendaftaran::where('seminar_id', $seminarId)->where('status', 'VALID')->count();
            if ($terpakai >= $seminar->kuota) {
                throw new RuntimeException('Kuota seminar sudah penuh.');
            }

            $isGratis = (int) $seminar->harga === 0;

            $pendaftaran = Pendaftaran::create([
                'mahasiswa_id' => $mahasiswaId,
                'seminar_id' => $seminarId,
                'tanggal_daftar' => now(),
                'status' => $isGratis ? 'VALID' : 'MENUNGGU',
            ]);

            if ($isGratis) {
                $this->tiketService->generateTiket($pendaftaran->id);
            } else {
                Pembayaran::create([
                    'pendaftaran_id' => $pendaftaran->id,
                    'jumlah' => $seminar->harga,
                    'metode' => $data['metode'] ?? 'TRANSFER',
                    'tanggal_bayar' => isset($data['bukti_bayar']) ? now() : null,
                    'status' => 'PENDING',
                    'bukti_bayar' => $data['bukti_bayar'] ?? null,
                ]);
            }

            return $pendaftaran;
        });
    }

    public function getKuotaTersedia(int $seminarId): int
    {
        $seminar = Seminar::findOrFail($seminarId);
        $terpakai = Pendaftaran::where('seminar_id', $seminarId)->where('status', 'VALID')->count();

        return max(0, $seminar->kuota - $terpakai);
    }

    public function getRiwayat(int $mahasiswaId): Collection
    {
        return Pendaftaran::with(['seminar', 'pembayaran', 'tiket', 'sertifikat'])
            ->where('mahasiswa_id', $mahasiswaId)
            ->latest('tanggal_daftar')
            ->get();
    }
}
