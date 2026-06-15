@extends('Boundary.View.layouts.app')

@section('title', 'Daftar Seminar')

@section('content')
<a href="{{ route('seminar.show', $seminar->id) }}" class="text-sm text-primary hover:underline">&larr; Kembali</a>

{{-- Step indicator --}}
<div class="flex gap-2 overflow-x-auto mt-3 mb-5 text-xs font-medium">
    <span class="shrink-0 bg-primary text-white px-3 py-2 rounded-full">1. Pilih</span>
    <span class="shrink-0 bg-slate-200 text-slate-600 px-3 py-2 rounded-full">2. {{ $seminar->is_gratis ? 'Konfirmasi' : 'Bayar' }}</span>
    <span class="shrink-0 bg-slate-200 text-slate-600 px-3 py-2 rounded-full">3. Tiket</span>
</div>

<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm p-5 sm:p-8">
        <h1 class="text-xl font-bold mb-1">Konfirmasi Pendaftaran</h1>
        <p class="text-sm text-slate-500 mb-6">Data peserta diambil dari akun Anda.</p>

        <dl class="grid grid-cols-3 gap-y-2 text-sm mb-6">
            <dt class="text-slate-500">Nama</dt><dd class="col-span-2 font-medium">{{ auth()->user()->nama }}</dd>
            <dt class="text-slate-500">NIM</dt><dd class="col-span-2">{{ auth()->user()->nim }}</dd>
            <dt class="text-slate-500">Email</dt><dd class="col-span-2">{{ auth()->user()->email }}</dd>
        </dl>

        <form method="POST" action="{{ route('seminar.daftar.store', $seminar->id) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @if (! $seminar->is_gratis)
                <div>
                    <label class="block text-sm font-medium mb-1">Metode Pembayaran</label>
                    <select name="metode" class="w-full h-12 rounded-lg border border-slate-200 px-4 text-base focus:ring-2 focus:ring-blue-200 focus:border-blue-500 outline-none">
                        <option value="TRANSFER">Transfer Bank</option>
                        <option value="EWALLET">E-Wallet</option>
                        <option value="QRIS">QRIS</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Bukti Bayar <span class="text-slate-400">(opsional, jpg/png/pdf, maks 2MB)</span></label>
                    <div class="border-2 border-dashed border-slate-300 rounded-xl p-4 hover:border-blue-500 transition">
                        <input type="file" name="bukti_bayar" class="w-full text-sm">
                    </div>
                    @error('bukti_bayar')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    <p class="text-xs text-slate-400 mt-1">Pembayaran dikonfirmasi admin. Status awal: MENUNGGU.</p>
                </div>
            @else
                <p class="text-sm text-green-700 bg-green-50 border border-green-200 rounded-xl p-3">Seminar ini gratis. Tiket akan langsung terbit setelah Anda mendaftar.</p>
            @endif

            <button type="submit" class="w-full h-12 bg-primary hover:bg-primary-dark text-white rounded-xl font-semibold shadow-lg shadow-primary/30 transition">
                {{ $seminar->is_gratis ? 'Daftar & Terbitkan Tiket' : 'Daftar Sekarang' }}
            </button>
        </form>
    </div>

    <div class="bg-white rounded-2xl shadow-sm p-5 sm:p-6 h-fit border-t-4 border-primary">
        <h2 class="font-bold">{{ $seminar->judul }}</h2>
        <p class="text-sm text-slate-500 mt-1">{{ $seminar->pembicara }}</p>
        <div class="mt-4 space-y-1.5 text-sm text-slate-600">
            <div>📅 {{ $seminar->tanggal->format('d M Y') }}</div>
            <div>🕐 {{ \Illuminate\Support\Carbon::parse($seminar->waktu_mulai)->format('H:i') }}</div>
            <div>📍 {{ $seminar->lokasi }}</div>
            <div class="font-semibold {{ $seminar->is_gratis ? 'text-green-600' : 'text-slate-900' }} pt-1">{{ $seminar->is_gratis ? 'Gratis' : 'Rp '.number_format($seminar->harga, 0, ',', '.') }}</div>
        </div>
    </div>
</div>
@endsection
