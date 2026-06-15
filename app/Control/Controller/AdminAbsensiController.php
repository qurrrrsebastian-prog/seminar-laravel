<?php

namespace App\Control\Controller;

use App\Control\Service\AbsensiService;
use App\Entity\Model\Seminar;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Throwable;

class AdminAbsensiController extends Controller
{
    public function __construct(
        private AbsensiService $absensiService,
    ) {
    }

    /**
     * Tanpa seminar_id: tampilkan daftar seminar.
     * Dengan seminar_id: tampilkan peserta VALID untuk diabsen.
     */
    public function index(?int $seminar_id = null)
    {
        if ($seminar_id === null) {
            $seminars = Seminar::withCount(['pendaftaran as peserta_valid' => fn ($q) => $q->where('status', 'VALID')])
                ->orderByDesc('tanggal')
                ->get();

            return view('Boundary.View.admin.absensi.index', compact('seminars'));
        }

        $seminar = Seminar::findOrFail($seminar_id);
        $peserta = $this->absensiService->getPesertaSeminar($seminar_id);

        return view('Boundary.View.admin.absensi.peserta', compact('seminar', 'peserta'));
    }

    public function simpan(Request $request)
    {
        $validated = $request->validate([
            'seminar_id' => ['required', 'integer'],
            'hadir' => ['nullable', 'array'],
            'hadir.*' => ['integer'],
        ]);

        $count = 0;
        foreach (($validated['hadir'] ?? []) as $pendaftaranId) {
            try {
                $this->absensiService->catatKehadiran((int) $pendaftaranId);
                $count++;
            } catch (Throwable $e) {
                // lewati yang gagal.
            }
        }

        return redirect('/admin/absensi/'.$validated['seminar_id'])
            ->with('success', "Absensi tersimpan untuk {$count} peserta.");
    }
}
