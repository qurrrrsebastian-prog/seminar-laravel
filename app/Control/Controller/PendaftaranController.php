<?php

namespace App\Control\Controller;

use App\Control\Service\SeminarService;
use App\Entity\Model\Pendaftaran;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class PendaftaranController extends Controller
{
    public function __construct(
        private SeminarService $seminarService,
    ) {
    }

    public function riwayat()
    {
        $pendaftaran = $this->seminarService->getRiwayat((int) Auth::id());

        return view('Boundary.View.pendaftaran.riwayat', compact('pendaftaran'));
    }

    public function detail(int $id)
    {
        $pendaftaran = $this->findOwned($id);

        return view('Boundary.View.pendaftaran.detail', compact('pendaftaran'));
    }

    public function tiket(int $id)
    {
        $pendaftaran = $this->findOwned($id);

        if (! $pendaftaran->tiket) {
            return redirect()
                ->route('riwayat.detail', $pendaftaran->id)
                ->with('error', 'Tiket belum tersedia (pendaftaran belum VALID).');
        }

        return view('Boundary.View.pendaftaran.tiket', compact('pendaftaran'));
    }

    /**
     * Ambil pendaftaran milik user login, atau 403.
     */
    private function findOwned(int $id): Pendaftaran
    {
        $pendaftaran = Pendaftaran::with(['seminar', 'mahasiswa', 'pembayaran', 'tiket', 'absensi', 'sertifikat'])
            ->findOrFail($id);

        if ((int) $pendaftaran->mahasiswa_id !== (int) Auth::id()) {
            abort(403, 'Anda tidak berhak mengakses data ini.');
        }

        return $pendaftaran;
    }
}
