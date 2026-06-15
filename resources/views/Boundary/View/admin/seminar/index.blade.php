@extends('Boundary.View.admin.layouts.app')

@section('title', 'Kelola Seminar')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-xl sm:text-2xl font-bold">Kelola Seminar</h1>
    <a href="{{ route('admin.seminar.create') }}" class="bg-primary hover:bg-primary-dark text-white px-4 sm:px-5 h-11 inline-flex items-center rounded-xl text-sm font-semibold">+ Seminar</a>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-x-auto">
    <table class="w-full text-sm min-w-[640px]">
        <thead class="bg-slate-50 text-left text-slate-500">
            <tr><th class="px-4 py-3">Judul</th><th class="px-4 py-3">Tanggal</th><th class="px-4 py-3">Kuota</th><th class="px-4 py-3">Harga</th><th class="px-4 py-3">Sertifikat</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Aksi</th></tr>
        </thead>
        <tbody class="divide-y">
            @forelse ($seminars as $s)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 font-medium">{{ $s->judul }}</td>
                    <td class="px-4 py-3">{{ $s->tanggal->format('d M Y') }}</td>
                    <td class="px-4 py-3">{{ $s->pendaftaran_count }}/{{ $s->kuota }}</td>
                    <td class="px-4 py-3">{{ (int) $s->harga === 0 ? 'Gratis' : 'Rp '.number_format($s->harga, 0, ',', '.') }}</td>
                    <td class="px-4 py-3">{{ $s->bersertifikat ? '🏆' : '—' }}</td>
                    <td class="px-4 py-3"><span class="px-2 py-1 rounded-full text-xs bg-slate-100">{{ $s->status }}</span></td>
                    <td class="px-4 py-3">
                        <div class="flex gap-2">
                            <a href="{{ route('admin.seminar.edit', $s->id) }}" class="text-primary hover:underline">Edit</a>
                            <form method="POST" action="{{ route('admin.seminar.destroy', $s->id) }}" onsubmit="return confirm('Hapus seminar ini?')">@csrf @method('DELETE')<button class="text-red-600 hover:underline">Hapus</button></form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-4 py-8 text-center text-slate-500">Belum ada seminar.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-6">{{ $seminars->links() }}</div>
@endsection
