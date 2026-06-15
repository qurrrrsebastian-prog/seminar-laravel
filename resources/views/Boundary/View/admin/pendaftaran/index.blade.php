@extends('Boundary.View.admin.layouts.app')

@section('title', 'Kelola Pendaftaran')

@section('content')
<h1 class="text-xl sm:text-2xl font-bold mb-6">Kelola Pendaftaran</h1>

<form method="GET" class="bg-white rounded-xl shadow-sm p-4 mb-6 flex flex-wrap gap-3 items-end">
    <div>
        <label class="block text-xs text-slate-500 mb-1">Status</label>
        <select name="status" class="h-11 rounded-lg border border-slate-200 px-3 text-sm">
            <option value="">Semua</option>
            @foreach (['MENUNGGU','VALID','BATAL'] as $st)<option value="{{ $st }}" @selected(request('status')===$st)>{{ $st }}</option>@endforeach
        </select>
    </div>
    <div>
        <label class="block text-xs text-slate-500 mb-1">Seminar</label>
        <select name="seminar_id" class="h-11 rounded-lg border border-slate-200 px-3 text-sm">
            <option value="">Semua</option>
            @foreach ($seminars as $s)<option value="{{ $s->id }}" @selected((string) request('seminar_id') === (string) $s->id)>{{ $s->judul }}</option>@endforeach
        </select>
    </div>
    <button class="h-11 px-5 bg-primary text-white rounded-lg text-sm font-semibold">Filter</button>
    <a href="{{ route('admin.pendaftaran.index') }}" class="h-11 inline-flex items-center px-2 text-sm text-slate-500 hover:underline">Reset</a>
</form>

<div class="bg-white rounded-xl shadow-sm overflow-x-auto">
    <table class="w-full text-sm min-w-[680px]">
        <thead class="bg-slate-50 text-left text-slate-500"><tr><th class="px-4 py-3">Mahasiswa</th><th class="px-4 py-3">Seminar</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Bayar</th><th class="px-4 py-3">Aksi</th></tr></thead>
        <tbody class="divide-y">
            @forelse ($pendaftaran as $p)
                @php $badge = ['MENUNGGU'=>'bg-yellow-100 text-yellow-800','VALID'=>'bg-green-100 text-green-800','BATAL'=>'bg-red-100 text-red-800'][$p->status] ?? 'bg-slate-100'; @endphp
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3"><div class="font-medium">{{ $p->mahasiswa->nama }}</div><div class="text-xs text-slate-500">{{ $p->mahasiswa->nim }}</div></td>
                    <td class="px-4 py-3">{{ $p->seminar->judul }}</td>
                    <td class="px-4 py-3"><span class="px-2 py-1 rounded-full text-xs font-bold {{ $badge }}">{{ $p->status }}</span></td>
                    <td class="px-4 py-3 text-xs">{{ $p->pembayaran->status ?? '—' }}</td>
                    <td class="px-4 py-3">
                        <div class="flex flex-wrap gap-2 items-center">
                            <a href="{{ route('admin.pendaftaran.detail', $p->id) }}" class="text-primary hover:underline">Detail</a>
                            @if ($p->status === 'MENUNGGU' && $p->pembayaran)
                                <form method="POST" action="{{ route('admin.pendaftaran.konfirmasi', $p->id) }}">@csrf<button class="text-green-600 hover:underline">Konfirmasi</button></form>
                                <form method="POST" action="{{ route('admin.pendaftaran.tolak', $p->id) }}">@csrf<button class="text-red-600 hover:underline">Tolak</button></form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-slate-500">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $pendaftaran->links() }}</div>
@endsection
