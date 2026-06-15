<?php

namespace App\Control\Controller;

use App\Entity\Model\Seminar;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $q = Seminar::query()->where('status', 'AKTIF');

        if ($request->filled('cari')) {
            $cari = strip_tags((string) $request->input('cari'));
            $q->where(function ($sub) use ($cari) {
                $sub->where('judul', 'like', "%{$cari}%")
                    ->orWhere('pembicara', 'like', "%{$cari}%");
            });
        }

        $seminars = $q->orderBy('tanggal')->paginate(9)->withQueryString();

        return view('Boundary.View.home', compact('seminars'));
    }
}
