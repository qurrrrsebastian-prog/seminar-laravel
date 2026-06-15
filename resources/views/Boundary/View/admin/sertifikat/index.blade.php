@extends('Boundary.View.admin.layouts.app')

@section('title', 'Sertifikat')

@section('content')
<h1 class="text-xl sm:text-2xl font-bold mb-2">Terbitkan Sertifikat</h1>
<p class="text-slate-500 text-sm mb-6">Seminar bersertifikat. Pilih untuk melihat peserta yang hadir.</p>

<div class="bg-white rounded-xl shadow-sm overflow-x-auto">
    <table class="w-full text-sm min-w-[560px]">
        <thead class="bg-slate-50 text-left text-slate-500"><tr><th class="px-4 py-3">Seminar</th><th class="px-4 py-3">Tanggal</th><th class="px-4 py-3">Hadir</th><th class="px-4 py-3">Aksi</th></tr></thead>
        <tbody class="divide-y">
            @forelse ($seminars as $s)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 font-medium">{{ $s->judul }}</td>
                    <td class="px-4 py-3">{{ $s->tanggal->format('d M Y') }}</td>
                    <td class="px-4 py-3">{{ $s->hadir_count }}</td>
                    <td class="px-4 py-3"><a href="{{ route('admin.sertifikat.peserta', $s->id) }}" class="bg-secondary hover:bg-amber-600 text-white px-4 h-10 inline-flex items-center rounded-lg text-xs font-semibold">Terbitkan</a></td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-8 text-center text-slate-500">Belum ada seminar bersertifikat.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
