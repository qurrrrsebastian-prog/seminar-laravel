@extends('Boundary.View.admin.layouts.app')

@section('title', 'Absensi')

@section('content')
<h1 class="text-xl sm:text-2xl font-bold mb-6">Catat Absensi</h1>

<div class="bg-white rounded-xl shadow-sm overflow-x-auto">
    <table class="w-full text-sm min-w-[560px]">
        <thead class="bg-slate-50 text-left text-slate-500"><tr><th class="px-4 py-3">Seminar</th><th class="px-4 py-3">Tanggal</th><th class="px-4 py-3">Peserta VALID</th><th class="px-4 py-3">Aksi</th></tr></thead>
        <tbody class="divide-y">
            @forelse ($seminars as $s)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 font-medium">{{ $s->judul }}</td>
                    <td class="px-4 py-3">{{ $s->tanggal->format('d M Y') }}</td>
                    <td class="px-4 py-3">{{ $s->peserta_valid }}</td>
                    <td class="px-4 py-3"><a href="{{ route('admin.absensi.peserta', $s->id) }}" class="bg-primary text-white px-4 h-10 inline-flex items-center rounded-lg text-xs font-semibold">Catat</a></td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-8 text-center text-slate-500">Belum ada seminar.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
