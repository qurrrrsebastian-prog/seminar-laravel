@extends('Boundary.View.layouts.app')

@section('title', $seminar->judul)

@section('content')
<a href="{{ route('home') }}" class="text-sm text-primary hover:underline">&larr; Kembali</a>

<div class="grid lg:grid-cols-3 gap-6 mt-3">
    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm p-5 sm:p-8">
        <div class="flex items-start justify-between gap-3">
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900">{{ $seminar->judul }}</h1>
            @if ($seminar->bersertifikat)<span class="shrink-0 bg-amber-100 text-amber-700 text-xs font-bold px-3 py-1 rounded-full">🏆 SERTIFIKAT</span>@endif
        </div>
        <p class="text-slate-500 mt-1">oleh {{ $seminar->pembicara }}</p>
        <div class="mt-5 prose prose-slate max-w-none text-slate-600 text-sm sm:text-base">{{ $seminar->deskripsi }}</div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm p-5 sm:p-6 h-fit">
        <div class="space-y-2.5 text-sm">
            <div class="flex items-center gap-2">📅 <span>{{ $seminar->tanggal->format('d M Y') }}</span></div>
            <div class="flex items-center gap-2">🕐 <span>{{ \Illuminate\Support\Carbon::parse($seminar->waktu_mulai)->format('H:i') }} - {{ \Illuminate\Support\Carbon::parse($seminar->waktu_selesai)->format('H:i') }}</span></div>
            <div class="flex items-center gap-2">📍 <span>{{ $seminar->lokasi }}</span></div>
            <div class="flex items-center gap-2">👥 <span>Sisa {{ $tersedia }} / {{ $seminar->kuota }} kursi</span></div>
            <div class="text-lg font-bold {{ $seminar->is_gratis ? 'text-green-600' : 'text-slate-900' }} pt-1">
                {{ $seminar->is_gratis ? 'Gratis' : 'Rp '.number_format($seminar->harga, 0, ',', '.') }}
            </div>
        </div>

        <div class="mt-5">
            @if ($seminar->status !== 'AKTIF')
                <span class="block text-center bg-slate-100 text-slate-400 rounded-xl h-12 leading-[3rem] text-sm font-medium">Seminar Tidak Aktif</span>
            @elseif ($tersedia <= 0)
                <span class="block text-center bg-slate-100 text-slate-400 rounded-xl h-12 leading-[3rem] text-sm font-medium">Kuota Penuh</span>
            @elseif (auth()->check())
                <a href="{{ route('seminar.daftar', $seminar->id) }}" class="flex items-center justify-center w-full h-12 bg-primary hover:bg-primary-dark text-white rounded-xl font-semibold transition">Daftar Sekarang</a>
            @else
                <a href="{{ route('login') }}" class="flex items-center justify-center w-full h-12 bg-slate-700 hover:bg-slate-800 text-white rounded-xl font-semibold transition">Login untuk Daftar</a>
            @endif
        </div>
    </div>
</div>
@endsection
