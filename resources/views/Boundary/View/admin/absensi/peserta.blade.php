@extends('Boundary.View.admin.layouts.app')

@section('title', 'Absensi Peserta')

@section('content')
<a href="{{ route('admin.absensi.index') }}" class="text-sm text-primary hover:underline">&larr; Kembali</a>
<h1 class="text-xl sm:text-2xl font-bold mt-2 mb-1">{{ $seminar->judul }}</h1>
<p class="text-slate-500 text-sm mb-6">Centang peserta yang hadir, lalu simpan.</p>

<form method="POST" action="{{ route('admin.absensi.simpan') }}">
    @csrf
    <input type="hidden" name="seminar_id" value="{{ $seminar->id }}">
    <div class="bg-white rounded-xl shadow-sm overflow-x-auto">
        <table class="w-full text-sm min-w-[560px]">
            <thead class="bg-slate-50 text-left text-slate-500"><tr><th class="px-4 py-3">Hadir</th><th class="px-4 py-3">NIM</th><th class="px-4 py-3">Nama</th><th class="px-4 py-3">Kode QR</th><th class="px-4 py-3">Status</th></tr></thead>
            <tbody class="divide-y">
                @forelse ($peserta as $p)
                    @php $sudah = optional($p->absensi)->status_kehadiran; @endphp
                    <tr>
                        <td class="px-4 py-3"><input type="checkbox" name="hadir[]" value="{{ $p->id }}" @checked($sudah) @disabled($sudah || ! $p->tiket) class="w-6 h-6 rounded"></td>
                        <td class="px-4 py-3">{{ $p->mahasiswa->nim }}</td>
                        <td class="px-4 py-3 font-medium">{{ $p->mahasiswa->nama }}</td>
                        <td class="px-4 py-3 font-mono text-xs">{{ $p->tiket->kode_qr ?? '— belum ada tiket' }}</td>
                        <td class="px-4 py-3">@if ($sudah)<span class="text-green-600 text-xs font-bold">HADIR</span>@else<span class="text-slate-400 text-xs">Belum</span>@endif</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada peserta VALID.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($peserta->isNotEmpty())<button type="submit" class="mt-6 bg-primary hover:bg-primary-dark text-white px-6 h-12 rounded-xl font-semibold">Simpan Absensi</button>@endif
</form>
@endsection
