<?php

namespace App\Control\Service;

use App\Entity\Model\Pendaftaran;
use App\Entity\Model\Sertifikat;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SertifikatService
{
    /**
     * Terbitkan sertifikat bila peserta hadir & seminar bersertifikat.
     */
    public function terbitkanSertifikat(int $pendaftaranId): Sertifikat
    {
        $pendaftaran = Pendaftaran::with(['absensi', 'seminar', 'mahasiswa', 'sertifikat'])
            ->findOrFail($pendaftaranId);

        if ($pendaftaran->sertifikat) {
            return $pendaftaran->sertifikat;
        }

        $hadir = $pendaftaran->absensi && $pendaftaran->absensi->status_kehadiran;
        if (! $hadir) {
            throw new RuntimeException('Peserta belum tercatat hadir.');
        }

        if (! $pendaftaran->seminar->bersertifikat) {
            throw new RuntimeException('Seminar ini tidak menerbitkan sertifikat.');
        }

        do {
            $nomor = Sertifikat::generateNomor();
        } while (Sertifikat::where('nomor_sertifikat', $nomor)->exists());

        $html = view('Boundary.View.sertifikat.template', [
            'nomor' => $nomor,
            'nama' => $pendaftaran->mahasiswa->nama,
            'nim' => $pendaftaran->mahasiswa->nim,
            'judul' => $pendaftaran->seminar->judul,
            'tanggal' => $pendaftaran->seminar->tanggal,
            'pembicara' => $pendaftaran->seminar->pembicara,
        ])->render();

        $path = 'sertifikat/'.$nomor.'.html';
        Storage::disk('public')->put($path, $html);

        return Sertifikat::create([
            'pendaftaran_id' => $pendaftaran->id,
            'nomor_sertifikat' => $nomor,
            'tanggal_terbit' => now(),
            'file_pdf' => $path,
        ]);
    }

    /**
     * Unduh berkas sertifikat.
     */
    public function downloadSertifikat(int $sertifikatId): StreamedResponse
    {
        $sertifikat = Sertifikat::findOrFail($sertifikatId);

        if (! $sertifikat->file_pdf || ! Storage::disk('public')->exists($sertifikat->file_pdf)) {
            throw new RuntimeException('Berkas sertifikat tidak ditemukan.');
        }

        return Storage::disk('public')->download(
            $sertifikat->file_pdf,
            $sertifikat->nomor_sertifikat.'.html'
        );
    }
}
