<?php

namespace App\Control\Controller;

use App\Control\Service\PembayaranService;
use App\Control\Service\SeminarService;
use App\Entity\Model\Pendaftaran;
use App\Entity\Model\Seminar;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Throwable;

class SeminarController extends Controller
{
    public function __construct(
        private SeminarService $seminarService,
        private PembayaranService $pembayaranService,
    ) {
    }

    public function show(int $id)
    {
        $seminar = Seminar::findOrFail($id);
        $tersedia = $this->seminarService->getKuotaTersedia($id);

        return view('Boundary.View.seminar.show', compact('seminar', 'tersedia'));
    }

    public function daftarForm(int $id)
    {
        $seminar = Seminar::findOrFail($id);
        $tersedia = $this->seminarService->getKuotaTersedia($id);

        return view('Boundary.View.seminar.daftar', compact('seminar', 'tersedia'));
    }

    public function storeDaftar(Request $request, int $id)
    {
        $request->validate([
            'metode' => ['nullable', 'string', 'max:50'],
            'bukti_bayar' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        try {
            $data = [];
            if ($request->filled('metode')) {
                $data['metode'] = strip_tags((string) $request->input('metode'));
            }
            if ($request->hasFile('bukti_bayar')) {
                $data['bukti_bayar'] = $request->file('bukti_bayar')->store('bukti', 'public');
            }

            $pendaftaran = $this->seminarService->daftarSeminar((int) Auth::id(), $id, $data);

            return redirect()
                ->route('riwayat.detail', $pendaftaran->id)
                ->with('success', $pendaftaran->status === 'VALID'
                    ? 'Pendaftaran berhasil! Tiket Anda sudah terbit.'
                    : 'Pendaftaran berhasil! Menunggu konfirmasi pembayaran oleh admin.');
        } catch (Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }
}
