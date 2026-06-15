<?php

namespace App\Control\Controller;

use App\Control\Service\SertifikatService;
use App\Entity\Model\Sertifikat;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Throwable;

class SertifikatUserController extends Controller
{
    public function __construct(
        private SertifikatService $sertifikatService,
    ) {
    }

    public function index()
    {
        $sertifikat = Sertifikat::with('pendaftaran.seminar')
            ->whereHas('pendaftaran', fn ($q) => $q->where('mahasiswa_id', Auth::id()))
            ->latest('tanggal_terbit')
            ->get();

        return view('Boundary.View.sertifikat.index', compact('sertifikat'));
    }

    public function download(int $id)
    {
        $sertifikat = Sertifikat::with('pendaftaran')->findOrFail($id);

        if ((int) $sertifikat->pendaftaran->mahasiswa_id !== (int) Auth::id()) {
            abort(403, 'Anda tidak berhak mengunduh sertifikat ini.');
        }

        try {
            return $this->sertifikatService->downloadSertifikat($id);
        } catch (Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
