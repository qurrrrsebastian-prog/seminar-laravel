<?php

namespace App\Control\Controller;

use App\Control\Service\PembayaranService;
use App\Entity\Model\Pendaftaran;
use App\Entity\Model\Seminar;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Throwable;

class AdminPendaftaranController extends Controller
{
    public function __construct(
        private PembayaranService $pembayaranService,
    ) {
    }

    public function index(Request $request)
    {
        $query = Pendaftaran::with(['mahasiswa', 'seminar', 'pembayaran']);

        if ($request->filled('status') && in_array($request->status, ['MENUNGGU', 'VALID', 'BATAL'], true)) {
            $query->where('status', $request->status);
        }
        if ($request->filled('seminar_id')) {
            $query->where('seminar_id', (int) $request->seminar_id);
        }

        $pendaftaran = $query->latest('tanggal_daftar')->paginate(10)->withQueryString();
        $seminars = Seminar::orderBy('judul')->get();

        return view('Boundary.View.admin.pendaftaran.index', compact('pendaftaran', 'seminars'));
    }

    public function detail(int $id)
    {
        $pendaftaran = Pendaftaran::with(['mahasiswa', 'seminar', 'pembayaran', 'tiket', 'absensi', 'sertifikat'])
            ->findOrFail($id);

        return view('Boundary.View.admin.pendaftaran.detail', compact('pendaftaran'));
    }

    public function konfirmasi(int $id)
    {
        try {
            $pendaftaran = Pendaftaran::with('pembayaran')->findOrFail($id);
            if (! $pendaftaran->pembayaran) {
                return back()->with('error', 'Pendaftaran ini tidak memiliki data pembayaran.');
            }

            $this->pembayaranService->konfirmasiPembayaran($pendaftaran->pembayaran->id);

            return back()->with('success', 'Pembayaran dikonfirmasi. Pendaftaran VALID & tiket terbit.');
        } catch (Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function tolak(int $id)
    {
        try {
            $pendaftaran = Pendaftaran::with('pembayaran')->findOrFail($id);
            if (! $pendaftaran->pembayaran) {
                return back()->with('error', 'Pendaftaran ini tidak memiliki data pembayaran.');
            }

            $this->pembayaranService->tolakPembayaran($pendaftaran->pembayaran->id);

            return back()->with('success', 'Pembayaran ditolak. Pendaftaran dibatalkan.');
        } catch (Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
