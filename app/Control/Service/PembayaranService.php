<?php

namespace App\Control\Service;

use App\Entity\Model\Pembayaran;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class PembayaranService
{
    public function __construct(
        private TiketService $tiketService,
    ) {
    }

    /**
     * Konfirmasi pembayaran: SUKSES, pendaftaran VALID, terbitkan tiket.
     */
    public function konfirmasiPembayaran(int $pembayaranId): Pembayaran
    {
        return DB::transaction(function () use ($pembayaranId) {
            $pembayaran = Pembayaran::with('pendaftaran')->findOrFail($pembayaranId);

            $pembayaran->update([
                'status' => 'SUKSES',
                'tanggal_bayar' => $pembayaran->tanggal_bayar ?? now(),
            ]);

            $pembayaran->pendaftaran->update(['status' => 'VALID']);

            $this->tiketService->generateTiket($pembayaran->pendaftaran_id);

            return $pembayaran->refresh();
        });
    }

    /**
     * Tolak pembayaran: GAGAL, pendaftaran BATAL.
     */
    public function tolakPembayaran(int $pembayaranId): Pembayaran
    {
        return DB::transaction(function () use ($pembayaranId) {
            $pembayaran = Pembayaran::with('pendaftaran')->findOrFail($pembayaranId);

            $pembayaran->update(['status' => 'GAGAL']);
            $pembayaran->pendaftaran->update(['status' => 'BATAL']);

            return $pembayaran->refresh();
        });
    }

    /**
     * Simpan bukti pembayaran ke storage/app/public/bukti.
     */
    public function uploadBukti(int $pembayaranId, UploadedFile $file): Pembayaran
    {
        $pembayaran = Pembayaran::findOrFail($pembayaranId);
        $path = $file->store('bukti', 'public');

        $pembayaran->update([
            'bukti_bayar' => $path,
            'tanggal_bayar' => now(),
        ]);

        return $pembayaran;
    }
}
