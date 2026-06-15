<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — Seminar Kampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = { theme: { extend: {
            fontFamily: { sans: ['Inter','sans-serif'] },
            colors: { primary: { DEFAULT:'#1e40af', dark:'#1e3a8a' }, secondary:'#f59e0b' },
        } } };
    </script>
    <style>html{font-size:16px}body{font-family:'Inter',sans-serif}</style>
    @yield('head')
</head>
<body class="bg-slate-100 text-slate-800 antialiased">
@php
    $active = fn ($p) => request()->routeIs($p) ? 'bg-primary/20 border-l-4 border-primary' : 'border-l-4 border-transparent';
@endphp

<div class="min-h-screen md:flex">
    {{-- Sidebar --}}
    <aside class="fixed md:static inset-y-0 left-0 z-40 w-16 md:w-64 bg-slate-900 text-white flex flex-col transition-all">
        <div class="h-16 flex items-center gap-2 px-3 md:px-5 border-b border-slate-800">
            @include('Boundary.View.components.logo', ['class' => 'h-9 w-auto', 'invert' => true, 'fallbackText' => 'BL'])
            <span class="font-bold hidden md:block">Admin Panel</span>
        </div>
        <nav class="flex-1 py-3 text-sm overflow-y-auto">
            @php
                $menu = [
                    ['admin.dashboard', url('/admin/dashboard'), '📊', 'Dashboard'],
                    ['admin.seminar.*', url('/admin/seminar'), '📅', 'Seminar'],
                    ['admin.pendaftaran.*', url('/admin/pendaftaran'), '📋', 'Pendaftaran'],
                    ['admin.tiket.*', url('/admin/cek-tiket'), '🎫', 'Cek Tiket'],
                    ['admin.absensi.*', url('/admin/absensi'), '✅', 'Absensi'],
                    ['admin.sertifikat.*', url('/admin/sertifikat'), '🏆', 'Sertifikat'],
                ];
            @endphp
            @foreach ($menu as [$pat, $href, $icon, $label])
                <a href="{{ $href }}" class="flex items-center gap-3 px-3 md:px-5 py-3 hover:bg-slate-800 {{ $active($pat) }}">
                    <span class="text-lg">{{ $icon }}</span><span class="hidden md:inline">{{ $label }}</span>
                </a>
            @endforeach
        </nav>
        <form method="POST" action="{{ route('admin.logout') }}" class="p-3 border-t border-slate-800">@csrf
            <button class="flex items-center gap-3 px-1 md:px-2 py-2 text-red-300 hover:text-red-200 w-full"><span class="text-lg">🚪</span><span class="hidden md:inline">Logout</span></button>
        </form>
    </aside>

    <div class="flex-1 ml-16 md:ml-0 flex flex-col min-w-0">
        <header class="h-16 bg-white shadow-sm flex items-center justify-end px-4 sm:px-6">
            <span class="text-sm text-slate-500">Halo, {{ session('admin_nama', 'Admin') }}</span>
        </header>
        <main class="flex-1 p-4 sm:p-6">
            @if (session('success'))<div class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-green-800 text-sm">{{ session('success') }}</div>@endif
            @if (session('error'))<div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-red-800 text-sm">{{ session('error') }}</div>@endif
            @yield('content')
        </main>
    </div>
</div>
@yield('scripts')
</body>
</html>
