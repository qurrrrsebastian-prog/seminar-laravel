@extends('Boundary.View.layouts.app')

@section('title', 'Riwayat')

@section('content')
<h1 class="text-xl sm:text-2xl font-bold mb-6">Riwayat Pendaftaran</h1>

@if ($pendaftaran->isEmpty())
    <div class="bg-white rounded-2xl shadow-sm p-8 text-center text-slate-500">Belum ada pendaftaran. <a href="{{ route('home') }}" class="text-primary hover:underline">Lihat seminar &rarr;</a></div>
@else
    <div class="bg-white rounded-2xl shadow-sm overflow-x-auto">
        <table class="w-full text-sm min-w-[640px]">
            <thead class="bg-slate-50 text-left text-slate-500">
                <tr>
                    <th class="px-4 py-3">No</th>
                    <th class="px-4 py-3">Seminar</th>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach ($pendaftaran as $i => $p)
                    @php $badge = ['MENUNGGU'=>'bg-yellow-100 text-yellow-800','VALID'=>'bg-green-100 text-green-800','BATAL'=>'bg-red-100 text-red-800'][$p->status] ?? 'bg-slate-100'; @endphp
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3">{{ $i + 1 }}</td>
                        <td class="px-4 py-3 font-medium">{{ $p->seminar->judul }}</td>
                        <td class="px-4 py-3">{{ $p->seminar->tanggal->format('d M Y') }}</td>
                        <td class="px-4 py-3"><span class="px-2 py-1 rounded-full text-xs font-bold {{ $badge }}">{{ $p->status }}</span></td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('riwayat.detail', $p->id) }}" class="text-primary hover:underline">Detail</a>
                                @if ($p->tiket)<a href="{{ route('riwayat.tiket', $p->id) }}" class="text-green-600 hover:underline">Tiket</a>@endif
                                @if ($p->sertifikat)<a href="{{ route('sertifikat.download', $p->sertifikat->id) }}" class="text-amber-600 hover:underline">Sertifikat</a>@endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
