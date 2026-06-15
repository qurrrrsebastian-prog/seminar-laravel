<?php

namespace App\Control\Controller;

use App\Entity\Model\Pembayaran;
use App\Entity\Model\Pendaftaran;
use App\Entity\Model\Seminar;
use App\Entity\Model\Sertifikat;
use Illuminate\Routing\Controller;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_seminar' => Seminar::count(),
            'total_pendaftar' => Pendaftaran::count(),
            'total_pendapatan' => (int) Pembayaran::where('status', 'SUKSES')->sum('jumlah'),
            'total_sertifikat' => Sertifikat::count(),
        ];

        // Chart: jumlah pendaftaran 6 bulan terakhir.
        $labels = [];
        $data = [];
        $bulanId = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
        for ($i = 5; $i >= 0; $i--) {
            $bulan = now()->copy()->subMonths($i);
            $labels[] = $bulanId[$bulan->month - 1].' '.$bulan->format('y');
            $data[] = Pendaftaran::whereYear('tanggal_daftar', $bulan->year)
                ->whereMonth('tanggal_daftar', $bulan->month)
                ->count();
        }

        $recent = Pendaftaran::with(['mahasiswa', 'seminar'])->latest('tanggal_daftar')->take(5)->get();

        return view('Boundary.View.admin.dashboard', compact('stats', 'labels', 'data', 'recent'));
    }
}
