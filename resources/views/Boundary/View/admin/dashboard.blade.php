@extends('Boundary.View.admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
<h1 class="text-xl sm:text-2xl font-bold mb-6">Dashboard</h1>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    @php
        $cards = [
            ['Total Seminar', $stats['total_seminar'], '📅', 'bg-blue-100 text-blue-600'],
            ['Total Pendaftar', $stats['total_pendaftar'], '👥', 'bg-emerald-100 text-emerald-600'],
            ['Pendapatan', 'Rp '.number_format($stats['total_pendapatan'], 0, ',', '.'), '💰', 'bg-amber-100 text-amber-600'],
            ['Sertifikat', $stats['total_sertifikat'], '🏆', 'bg-violet-100 text-violet-600'],
        ];
    @endphp
    @foreach ($cards as [$label, $value, $icon, $c])
        <div class="bg-white rounded-xl shadow-sm p-4 sm:p-5">
            <div class="w-12 h-12 rounded-lg {{ $c }} flex items-center justify-center text-xl">{{ $icon }}</div>
            <p class="mt-3 text-sm text-slate-500">{{ $label }}</p>
            <p class="text-xl sm:text-2xl font-bold text-slate-800">{{ $value }}</p>
        </div>
    @endforeach
</div>

<div class="grid lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-xl shadow-sm p-5">
        <h2 class="font-bold mb-4">Pendaftaran 6 Bulan Terakhir</h2>
        <canvas id="chart" height="300"></canvas>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-5">
        <h2 class="font-bold mb-4">Pendaftaran Terbaru</h2>
        @if ($recent->isEmpty())
            <p class="text-slate-500 text-sm">Belum ada data.</p>
        @else
            <div class="overflow-x-auto"><table class="w-full text-sm">
                <tbody class="divide-y">
                    @foreach ($recent as $p)
                        <tr><td class="py-2">{{ $p->mahasiswa->nama }}</td><td class="py-2 text-slate-500">{{ $p->seminar->judul }}</td><td class="py-2 text-right text-xs font-semibold">{{ $p->status }}</td></tr>
                    @endforeach
                </tbody>
            </table></div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>
<script>
    new Chart(document.getElementById('chart'), {
        type: 'bar',
        data: { labels: @json($labels), datasets: [{ label: 'Pendaftaran', data: @json($data), backgroundColor: '#1e40af', borderRadius: 6 }] },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    });
</script>
@endsection
