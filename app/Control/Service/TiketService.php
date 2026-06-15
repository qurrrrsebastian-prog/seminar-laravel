<?php

namespace App\Control\Service;

use App\Entity\Model\Pendaftaran;
use App\Entity\Model\Tiket;
use RuntimeException;

class TiketService
{
    /**
     * Terbitkan tiket dengan kode QR unik untuk pendaftaran.
     */
    public function generateTiket(int $pendaftaranId): Tiket
    {
        $pendaftaran = Pendaftaran::with('tiket')->findOrFail($pendaftaranId);

        if ($pendaftaran->tiket) {
            return $pendaftaran->tiket;
        }

        do {
            $kode = Tiket::generateQR();
        } while (Tiket::where('kode_qr', $kode)->exists());

        return Tiket::create([
            'pendaftaran_id' => $pendaftaran->id,
            'kode_qr' => $kode,
            'tanggal_terbit' => now(),
            'status' => 'AKTIF',
        ]);
    }

    /**
     * Validasi tiket berdasarkan kode QR (hanya yang AKTIF dianggap valid hadir).
     * Return Tiket lengkap (pendaftaran + mahasiswa + seminar) atau null.
     */
    public function validasiTiket(string $kodeQR): ?Tiket
    {
        return Tiket::with(['pendaftaran.mahasiswa', 'pendaftaran.seminar'])
            ->where('kode_qr', $kodeQR)
            ->first();
    }

    /**
     * Tandai tiket sudah digunakan.
     */
    public function gunakanTiket(string $kodeQR): ?Tiket
    {
        $tiket = Tiket::where('kode_qr', $kodeQR)->first();

        if (! $tiket) {
            throw new RuntimeException('Tiket tidak ditemukan.');
        }

        $tiket->update(['status' => 'DIGUNAKAN']);

        return $tiket;
    }
}
