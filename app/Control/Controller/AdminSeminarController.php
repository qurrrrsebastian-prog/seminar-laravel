<?php

namespace App\Control\Controller;

use App\Control\Request\StoreSeminarRequest;
use App\Entity\Model\Seminar;
use Illuminate\Routing\Controller;

class AdminSeminarController extends Controller
{
    public function index()
    {
        $seminars = Seminar::withCount('pendaftaran')->latest()->paginate(10);

        return view('Boundary.View.admin.seminar.index', compact('seminars'));
    }

    public function create()
    {
        return view('Boundary.View.admin.seminar.create');
    }

    public function store(StoreSeminarRequest $request)
    {
        $data = $request->validated();
        $data['bersertifikat'] = $request->boolean('bersertifikat');

        Seminar::create($data);

        return redirect('/admin/seminar')->with('success', 'Seminar berhasil ditambahkan.');
    }

    public function show(int $id)
    {
        return redirect('/admin/seminar/'.$id.'/edit');
    }

    public function edit(int $id)
    {
        $seminar = Seminar::findOrFail($id);

        return view('Boundary.View.admin.seminar.edit', compact('seminar'));
    }

    public function update(StoreSeminarRequest $request, int $id)
    {
        $seminar = Seminar::findOrFail($id);

        $data = $request->validated();
        $data['bersertifikat'] = $request->boolean('bersertifikat');

        $seminar->update($data);

        return redirect('/admin/seminar')->with('success', 'Seminar berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        Seminar::findOrFail($id)->delete();

        return redirect('/admin/seminar')->with('success', 'Seminar berhasil dihapus.');
    }
}
