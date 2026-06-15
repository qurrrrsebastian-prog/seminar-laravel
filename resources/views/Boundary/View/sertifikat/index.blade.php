@extends('Boundary.View.layouts.app')

@section('title', 'Sertifikat')

@section('content')
<h1 class="text-xl sm:text-2xl font-bold mb-6">Sertifikat Saya</h1>

@if ($sertifikat->isEmpty())
    <div class="bg-white rounded-2xl shadow-sm p-8 text-center text-slate-500">Anda belum memiliki sertifikat. Ikuti seminar bersertifikat dan hadir untuk mendapatkannya.</div>
@else
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
        @foreach ($sertifikat as $s)
            <div class="bg-white rounded-2xl shadow-sm p-5 border-t-4 border-secondary">
                <div class="text-amber-600 font-bold">🏆 Sertifikat</div>
                <p class="mt-1 font-mono text-sm text-slate-500">{{ $s->nomor_sertifikat }}</p>
                <h2 class="mt-1 font-bold text-slate-900">{{ $s->pendaftaran->seminar->judul }}</h2>
                <p class="text-sm text-slate-500">Terbit: {{ optional($s->tanggal_terbit)->format('d M Y') }}</p>
                <a href="{{ route('sertifikat.download', $s->id) }}" class="block text-center mt-4 h-12 leading-[3rem] bg-secondary hover:bg-amber-600 text-white rounded-xl text-sm font-semibold transition">Download</a>
            </div>
        @endforeach
    </div>
@endif
@endsection
