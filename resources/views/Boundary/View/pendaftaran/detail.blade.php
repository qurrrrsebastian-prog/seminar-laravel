@extends('Boundary.View.layouts.app')

@section('title', 'Detail Pendaftaran')

@section('content')
@php $badge = ['MENUNGGU'=>'bg-yellow-100 text-yellow-800','VALID'=>'bg-green-100 text-green-800','BATAL'=>'bg-red-100 text-red-800'][$pendaftaran->status] ?? 'bg-slate-100'; @endphp

<div class="max-w-2xl mx-auto">
    <a href="{{ route('riwayat') }}" class="text-sm text-primary hover:underline">&larr; Ke Riwayat</a>

    <div class="bg-white rounded-2xl shadow-sm mt-3 p-5 sm:p-6">
        <div class="flex items-center justify-between">
            <h1 class="text-lg sm:text-xl font-bold">Detail Pendaftaran</h1>
            <span class="px-3 py-1 rounded-full text-xs font-bold {{ $badge }}">{{ $pendaftaran->status }}</span>
        </div>

        <h2 class="mt-5 font-semibold text-slate-700">Seminar</h2>
        <dl class="mt-2 text-sm grid grid-cols-3 gap-y-2">
            <dt class="text-slate-500">Judul</dt><dd class="col-span-2">{{ $pendaftaran->seminar->judul }}</dd>
            <dt class="text-slate-500">Pembicara</dt><dd class="col-span-2">{{ $pendaftaran->seminar->pembicara }}</dd>
            <dt class="text-slate-500">Tanggal</dt><dd class="col-span-2">{{ $pendaftaran->seminar->tanggal->format('d M Y') }}</dd>
            <dt class="text-slate-500">Daftar</dt><dd class="col-span-2">{{ $pendaftaran->tanggal_daftar->format('d M Y, H:i') }}</dd>
        </dl>

        @if ($pendaftaran->pembayaran)
            <h2 class="mt-5 font-semibold text-slate-700">Pembayaran</h2>
            <dl class="mt-2 text-sm grid grid-cols-3 gap-y-2">
                <dt class="text-slate-500">Jumlah</dt><dd class="col-span-2">Rp {{ number_format($pendaftaran->pembayaran->jumlah, 0, ',', '.') }}</dd>
                <dt class="text-slate-500">Status</dt><dd class="col-span-2 font-semibold">{{ $pendaftaran->pembayaran->status }}</dd>
            </dl>
        @endif

        @if ($pendaftaran->tiket)
            <div class="mt-5 border-2 border-dashed border-blue-300 rounded-xl p-4 bg-blue-50/50">
                <div class="flex items-center justify-between">
                    <span class="font-semibold text-primary">🎫 Tiket</span>
                    <span class="text-xs font-bold px-2 py-1 rounded-full {{ $pendaftaran->tiket->status === 'AKTIF' ? 'bg-green-100 text-green-800' : 'bg-slate-200 text-slate-600' }}">{{ $pendaftaran->tiket->status }}</span>
                </div>
                <p class="mt-2 font-mono text-center text-lg font-bold tracking-widest bg-white rounded-lg py-3 select-all">{{ $pendaftaran->tiket->kode_qr }}</p>
                <a href="{{ route('riwayat.tiket', $pendaftaran->id) }}" class="block text-center mt-3 h-11 leading-[2.75rem] bg-primary text-white rounded-xl text-sm font-semibold hover:bg-primary-dark transition">Lihat Tiket Lengkap</a>
            </div>
        @endif

        @if ($pendaftaran->sertifikat)
            <a href="{{ route('sertifikat.download', $pendaftaran->sertifikat->id) }}" class="block text-center mt-4 h-12 leading-[3rem] bg-secondary hover:bg-amber-600 text-white rounded-xl text-sm font-semibold transition">🏆 Unduh Sertifikat</a>
        @endif
    </div>
</div>
@endsection
