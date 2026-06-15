<?php

namespace App\Control\Controller;

use App\Control\Service\TiketService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class AdminTiketController extends Controller
{
    public function __construct(
        private TiketService $tiketService,
    ) {
    }

    public function cekForm()
    {
        return view('Boundary.View.admin.tiket.cek', ['tiket' => null, 'dicari' => false]);
    }

    public function cek(Request $request)
    {
        $validated = $request->validate([
            'kode_qr' => ['required', 'string', 'max:50'],
        ]);

        $tiket = $this->tiketService->validasiTiket(trim($validated['kode_qr']));

        return view('Boundary.View.admin.tiket.cek', ['tiket' => $tiket, 'dicari' => true]);
    }
}
