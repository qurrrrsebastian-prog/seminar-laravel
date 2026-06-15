@extends('Boundary.View.admin.layouts.app')

@section('title', 'Cek Tiket')

@section('content')
<h1 class="text-xl sm:text-2xl font-bold mb-6">Cek Tiket Peserta</h1>

<div class="max-w-2xl">
    <div class="bg-white rounded-xl shadow-sm p-5 sm:p-6">
        <form method="POST" action="{{ route('admin.tiket.cek.post') }}" class="space-y-3">
            @csrf
            <input type="text" name="kode_qr" value="{{ old('kode_qr') }}" placeholder="Masukkan Kode QR atau Scan" autofocus
                   class="w-full h-14 text-lg font-mono tracking-wider rounded-xl border border-slate-200 px-5 outline-none focus:ring-2 focus:ring-blue-200 focus:border-blue-500">
            @error('kode_qr')<p class="text-red-500 text-sm">{{ $message }}</p>@enderror
            <button type="submit" class="w-full h-12 bg-primary hover:bg-primary-dark text-white rounded-xl font-semibold">Cek Tiket</button>
        </form>
    </div>

    @if ($dicari)
        @if ($tiket)
            <div class="bg-white rounded-xl shadow-sm p-5 sm:p-6 mt-5 border-l-4 border-green-500">
                <div class="flex items-center justify-between">
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-800">TIKET VALID</span>
                    <span class="text-xs font-bold {{ $tiket->status === 'AKTIF' ? 'text-green-600' : 'text-slate-400' }}">{{ $tiket->status }}</span>
                </div>
                <dl class="mt-4 text-sm grid grid-cols-3 gap-y-2">
                    <dt class="text-slate-500">Nama</dt><dd class="col-span-2 font-medium">{{ $tiket->pendaftaran->mahasiswa->nama }}</dd>
                    <dt class="text-slate-500">NIM</dt><dd class="col-span-2">{{ $tiket->pendaftaran->mahasiswa->nim }}</dd>
                    <dt class="text-slate-500">Seminar</dt><dd class="col-span-2">{{ $tiket->pendaftaran->seminar->judul }}</dd>
                    <dt class="text-slate-500">Tanggal</dt><dd class="col-span-2">{{ $tiket->pendaftaran->seminar->tanggal->format('d M Y') }}</dd>
                </dl>
            </div>
        @else
            <div class="bg-white rounded-xl shadow-sm p-5 sm:p-6 mt-5 border-l-4 border-red-500">
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-800">TIKET TIDAK VALID</span>
                <p class="mt-3 text-sm text-slate-600">Kode QR tidak ditemukan.</p>
            </div>
        @endif
    @endif
</div>
@endsection
