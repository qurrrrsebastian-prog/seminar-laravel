<?php

namespace App\Control\Controller;

use App\Control\Service\AbsensiService;
use App\Control\Service\SertifikatService;
use App\Entity\Model\Seminar;
use Illuminate\Routing\Controller;
use Throwable;

class AdminSertifikatController extends Controller
{
    public function __construct(
        private SertifikatService $sertifikatService,
        private AbsensiService $absensiService,
    ) {
    }

    /**
     * Tanpa seminar_id: daftar seminar bersertifikat.
     * Dengan seminar_id: peserta hadir untuk diterbitkan sertifikatnya.
     */
    public function index(?int $seminar_id = null)
    {
        if ($seminar_id === null) {
            $seminars = Seminar::where('bersertifikat', true)
                ->withCount(['pendaftaran as hadir_count' => function ($q) {
                    $q->whereHas('absensi', fn ($a) => $a->where('status_kehadiran', true));
                }])
                ->orderByDesc('tanggal')
                ->get();

            return view('Boundary.View.admin.sertifikat.index', compact('seminars'));
        }

        $seminar = Seminar::findOrFail($seminar_id);
        $peserta = $this->absensiService->getPesertaHadir($seminar_id);

        return view('Boundary.View.admin.sertifikat.peserta', compact('seminar', 'peserta'));
    }

    public function terbitkan(int $pendaftaran_id)
    {
        try {
            $sertifikat = $this->sertifikatService->terbitkanSertifikat($pendaftaran_id);

            return back()->with('success', 'Sertifikat diterbitkan: '.$sertifikat->nomor_sertifikat);
        } catch (Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
