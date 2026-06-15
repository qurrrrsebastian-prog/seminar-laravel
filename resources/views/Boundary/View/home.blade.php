@extends('Boundary.View.layouts.app')

@section('title', 'Beranda')

@section('hero')
<section class="bg-gradient-to-br from-blue-900 to-blue-700 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24 text-center">
        <div class="flex justify-center">@include('Boundary.View.components.logo', ['class' => 'h-20 w-auto drop-shadow-lg', 'fallbackText' => 'UNIVERSITAS BUDI LUHUR'])</div>
        <h1 class="mt-6 text-2xl sm:text-4xl font-bold">Sistem Registrasi Seminar</h1>
        <p class="mt-2 text-base sm:text-lg text-slate-200">Universitas Budi Luhur</p>
        <a href="#daftar" class="inline-flex items-center justify-center mt-8 bg-secondary hover:bg-amber-600 text-white font-semibold px-8 h-12 rounded-full shadow-lg transition">Jelajahi Seminar</a>
    </div>
</section>
@endsection

@section('content')
<div id="daftar" class="scroll-mt-20">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
        <h2 class="text-xl sm:text-2xl font-bold">Seminar Tersedia</h2>
        <form method="GET" class="flex gap-2">
            <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari judul / pembicara"
                   class="h-12 rounded-lg border border-slate-200 px-4 text-base w-full sm:w-64 focus:ring-2 focus:ring-blue-200 focus:border-blue-500 outline-none">
            <button class="h-12 px-5 bg-primary hover:bg-primary-dark text-white rounded-lg font-medium shrink-0">Cari</button>
        </form>
    </div>

    @if ($seminars->isEmpty())
        <p class="text-slate-500">Tidak ada seminar ditemukan.</p>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
            @foreach ($seminars as $s)
                <div class="bg-white rounded-2xl shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 overflow-hidden flex flex-col">
                    <div class="p-4 sm:p-5 flex flex-col flex-1">
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="shrink-0 w-10 h-10 rounded-lg {{ $s->icon_color }} flex items-center justify-center">
                                    @include('Boundary.View.components.seminar-icon', ['icon' => $s->icon])
                                </div>
                                <span class="text-[11px] font-semibold uppercase tracking-wider px-2 py-1 rounded-full {{ $s->icon_color }}">{{ $s->icon_label }}</span>
                            </div>
                            @if ($s->bersertifikat)<span class="shrink-0 bg-amber-100 text-amber-700 text-[10px] font-bold px-2 py-1 rounded-full">SERTIFIKAT</span>@endif
                        </div>
                        <h3 class="font-bold text-slate-900 leading-snug">{{ $s->judul }}</h3>
                        <p class="text-sm text-slate-500 mt-1">{{ $s->pembicara }}</p>
                        <div class="grid grid-cols-2 gap-2 mt-3 text-sm text-slate-600">
                            <div>📅 {{ $s->tanggal->format('d M Y') }}</div>
                            <div>🕐 {{ \Illuminate\Support\Carbon::parse($s->waktu_mulai)->format('H:i') }}</div>
                            <div>📍 {{ $s->lokasi }}</div>
                            <div>👥 {{ $s->kuota_tersedia }}/{{ $s->kuota }}</div>
                        </div>
                        <div class="mt-3 font-semibold {{ $s->is_gratis ? 'text-green-600' : 'text-slate-900' }}">
                            {{ $s->is_gratis ? 'Gratis' : 'Rp '.number_format($s->harga, 0, ',', '.') }}
                        </div>
                        <a href="{{ route('seminar.show', $s->id) }}" class="mt-4 inline-flex items-center justify-center w-full h-12 bg-primary hover:bg-primary-dark text-white rounded-xl font-semibold transition">Lihat Detail</a>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-8">{{ $seminars->links() }}</div>
    @endif
</div>
@endsection
