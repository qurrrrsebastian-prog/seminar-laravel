@extends('Boundary.View.admin.layouts.app')

@section('title', 'Detail Pendaftaran')

@section('content')
<a href="{{ route('admin.pendaftaran.index') }}" class="text-sm text-primary hover:underline">&larr; Kembali</a>
<h1 class="text-xl sm:text-2xl font-bold mt-2 mb-6">Detail Pendaftaran</h1>

@php $badge = ['MENUNGGU'=>'bg-yellow-100 text-yellow-800','VALID'=>'bg-green-100 text-green-800','BATAL'=>'bg-red-100 text-red-800'][$pendaftaran->status] ?? 'bg-slate-100'; @endphp

<div class="grid lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl shadow-sm p-5 sm:p-6">
        <div class="flex items-center justify-between"><h2 class="font-bold">Pendaftaran</h2><span class="px-3 py-1 rounded-full text-xs font-bold {{ $badge }}">{{ $pendaftaran->status }}</span></div>
        <dl class="mt-4 text-sm grid grid-cols-3 gap-y-2">
            <dt class="text-slate-500">Mahasiswa</dt><dd class="col-span-2">{{ $pendaftaran->mahasiswa->nama }} ({{ $pendaftaran->mahasiswa->nim }})</dd>
            <dt class="text-slate-500">Seminar</dt><dd class="col-span-2">{{ $pendaftaran->seminar->judul }}</dd>
            <dt class="text-slate-500">Daftar</dt><dd class="col-span-2">{{ $pendaftaran->tanggal_daftar->format('d M Y, H:i') }}</dd>
        </dl>
        @if ($pendaftaran->status === 'MENUNGGU' && $pendaftaran->pembayaran)
            <div class="flex gap-2 mt-5">
                <form method="POST" action="{{ route('admin.pendaftaran.konfirmasi', $pendaftaran->id) }}">@csrf<button class="bg-green-600 hover:bg-green-700 text-white px-4 h-11 rounded-xl text-sm font-semibold">Konfirmasi</button></form>
                <form method="POST" action="{{ route('admin.pendaftaran.tolak', $pendaftaran->id) }}">@csrf<button class="bg-red-600 hover:bg-red-700 text-white px-4 h-11 rounded-xl text-sm font-semibold">Tolak</button></form>
            </div>
        @endif
    </div>

    <div class="space-y-6">
        <div class="bg-white rounded-xl shadow-sm p-5 sm:p-6">
            <h2 class="font-bold mb-3">Pembayaran</h2>
            @if ($pendaftaran->pembayaran)
                <dl class="text-sm grid grid-cols-3 gap-y-2">
                    <dt class="text-slate-500">Jumlah</dt><dd class="col-span-2">Rp {{ number_format($pendaftaran->pembayaran->jumlah, 0, ',', '.') }}</dd>
                    <dt class="text-slate-500">Metode</dt><dd class="col-span-2">{{ $pendaftaran->pembayaran->metode }}</dd>
                    <dt class="text-slate-500">Status</dt><dd class="col-span-2 font-semibold">{{ $pendaftaran->pembayaran->status }}</dd>
                </dl>
                @if ($pendaftaran->pembayaran->bukti_bayar)<a href="{{ asset('storage/'.$pendaftaran->pembayaran->bukti_bayar) }}" target="_blank" class="text-primary text-sm hover:underline">Lihat bukti</a>@endif
            @else
                <p class="text-slate-500 text-sm">Seminar gratis / tanpa pembayaran.</p>
            @endif
        </div>
        <div class="bg-white rounded-xl shadow-sm p-5 sm:p-6">
            <h2 class="font-bold mb-3">Tiket · Absensi · Sertifikat</h2>
            <dl class="text-sm grid grid-cols-3 gap-y-2">
                <dt class="text-slate-500">Tiket</dt><dd class="col-span-2 font-mono">{{ $pendaftaran->tiket->kode_qr ?? '—' }} <span class="text-xs text-slate-400">{{ $pendaftaran->tiket->status ?? '' }}</span></dd>
                <dt class="text-slate-500">Hadir</dt><dd class="col-span-2">{{ optional($pendaftaran->absensi)->status_kehadiran ? 'Ya' : '—' }}</dd>
                <dt class="text-slate-500">Sertifikat</dt><dd class="col-span-2">{{ $pendaftaran->sertifikat->nomor_sertifikat ?? '—' }}</dd>
            </dl>
        </div>
    </div>
</div>
@endsection
