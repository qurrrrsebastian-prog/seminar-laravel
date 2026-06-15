@extends('Boundary.View.layouts.app')

@section('title', 'Tiket')

@section('content')
@php $t = $pendaftaran->tiket; @endphp

<div class="max-w-md mx-auto">
    <a href="{{ route('riwayat.detail', $pendaftaran->id) }}" class="text-sm text-primary hover:underline">&larr; Kembali</a>

    <div class="bg-white rounded-2xl shadow-md mt-3 border-2 border-dashed border-blue-300 overflow-hidden">
        <div class="bg-primary text-white p-4 flex items-center gap-3">
            @include('Boundary.View.components.logo', ['class' => 'h-9 w-auto', 'invert' => true, 'fallbackText' => 'BL'])
            <div><p class="text-[11px] text-blue-200">Universitas Budi Luhur</p><p class="font-bold tracking-wide">TIKET SEMINAR</p></div>
        </div>

        <div class="p-6 flex flex-col items-center">
            <div class="w-[150px] h-[150px] bg-slate-100 rounded-xl flex items-center justify-center text-slate-400 text-xs text-center p-2">QR CODE</div>
            <p class="mt-4 font-mono text-xl font-bold text-blue-700 tracking-widest text-center select-all">{{ $t->kode_qr }}</p>
            <span class="mt-3 px-4 py-1.5 rounded-full text-sm font-bold {{ $t->status === 'AKTIF' ? 'bg-green-100 text-green-800' : 'bg-slate-200 text-slate-600' }}">
                {{ $t->status === 'AKTIF' ? 'AKTIF' : 'DIGUNAKAN' }}
            </span>

            <div class="w-full grid grid-cols-2 gap-3 mt-6 text-sm">
                <div><p class="text-slate-500">Peserta</p><p class="font-medium">{{ $pendaftaran->mahasiswa->nama }}</p><p class="text-slate-500">{{ $pendaftaran->mahasiswa->nim }}</p></div>
                <div><p class="text-slate-500">Seminar</p><p class="font-medium">{{ $pendaftaran->seminar->judul }}</p><p class="text-slate-500">{{ $pendaftaran->seminar->tanggal->format('d M Y') }}</p></div>
            </div>
        </div>

        <div class="border-t border-dashed border-slate-200 p-4 text-center text-slate-500 text-xs">Tunjukkan kode QR ini saat registrasi ulang.</div>
    </div>
</div>
@endsection
