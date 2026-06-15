@extends('Boundary.View.admin.layouts.app')

@section('title', 'Terbitkan Sertifikat')

@section('content')
<a href="{{ route('admin.sertifikat.index') }}" class="text-sm text-primary hover:underline">&larr; Kembali</a>
<h1 class="text-xl sm:text-2xl font-bold mt-2 mb-1">{{ $seminar->judul }}</h1>
<p class="text-slate-500 text-sm mb-6">Peserta yang hadir.</p>

<div class="bg-white rounded-xl shadow-sm overflow-x-auto">
    <table class="w-full text-sm min-w-[560px]">
        <thead class="bg-slate-50 text-left text-slate-500"><tr><th class="px-4 py-3">NIM</th><th class="px-4 py-3">Nama</th><th class="px-4 py-3">Sertifikat</th><th class="px-4 py-3">Aksi</th></tr></thead>
        <tbody class="divide-y">
            @forelse ($peserta as $p)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3">{{ $p->mahasiswa->nim }}</td>
                    <td class="px-4 py-3 font-medium">{{ $p->mahasiswa->nama }}</td>
                    <td class="px-4 py-3 font-mono text-xs">{{ $p->sertifikat->nomor_sertifikat ?? '—' }}</td>
                    <td class="px-4 py-3">
                        @if ($p->sertifikat)
                            <span class="text-green-600 text-xs font-semibold">Sudah terbit</span>
                        @else
                            <form method="POST" action="{{ route('admin.sertifikat.terbitkan', $p->id) }}">@csrf<button class="bg-secondary hover:bg-amber-600 text-white px-4 h-10 rounded-lg text-xs font-semibold">Terbitkan</button></form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-8 text-center text-slate-500">Belum ada peserta hadir.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
