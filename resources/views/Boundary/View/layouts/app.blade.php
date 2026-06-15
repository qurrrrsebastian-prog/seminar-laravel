<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Seminar Kampus') — Universitas Budi Luhur</title>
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
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen flex flex-col">

    <nav class="fixed top-0 inset-x-0 z-50 bg-white/80 backdrop-blur-md shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-14 sm:h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                @include('Boundary.View.components.logo', ['class' => 'h-9 sm:h-10 w-auto'])
                <span class="font-bold text-base sm:text-lg text-primary hidden sm:block">Seminar Kampus</span>
            </a>

            <button id="navToggle" class="md:hidden p-3 -mr-2 text-slate-600" aria-label="Menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>

            <div class="hidden md:flex items-center gap-5 text-sm font-medium">
                <a href="{{ route('home') }}" class="text-slate-600 hover:text-primary">Seminar</a>
                @auth
                    <a href="{{ route('riwayat') }}" class="text-slate-600 hover:text-primary">Riwayat</a>
                    <a href="{{ route('sertifikat.index') }}" class="text-slate-600 hover:text-primary">Sertifikat</a>
                    <span class="text-primary font-semibold">{{ auth()->user()->nama }}</span>
                    <form method="POST" action="{{ route('logout') }}">@csrf
                        <button class="bg-red-500 hover:bg-red-600 text-white px-4 h-10 rounded-lg">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="bg-primary hover:bg-primary-dark text-white px-5 h-10 inline-flex items-center rounded-lg">Login</a>
                @endauth
            </div>
        </div>
        <div id="navMobile" class="hidden md:hidden border-t bg-white px-4 py-3 space-y-1 text-sm">
            <a href="{{ route('home') }}" class="block py-3 text-slate-700">Seminar</a>
            @auth
                <a href="{{ route('riwayat') }}" class="block py-3 text-slate-700">Riwayat</a>
                <a href="{{ route('sertifikat.index') }}" class="block py-3 text-slate-700">Sertifikat</a>
                <form method="POST" action="{{ route('logout') }}" class="pt-1">@csrf
                    <button class="w-full text-left bg-red-500 text-white px-4 h-12 rounded-lg">Logout ({{ auth()->user()->nama }})</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="block bg-primary text-white px-4 h-12 leading-[3rem] rounded-lg text-center">Login</a>
            @endauth
        </div>
    </nav>

    <main class="flex-1 pt-14 sm:pt-16">
        @hasSection('hero') @yield('hero') @endif
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
            @if (session('success'))
                <div class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-green-800 text-sm">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-red-800 text-sm">{{ session('error') }}</div>
            @endif
            @yield('content')
        </div>
    </main>

    <footer class="bg-slate-900 text-slate-300 mt-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid gap-6 sm:grid-cols-3 text-sm">
            <div class="flex items-center gap-3">
                @include('Boundary.View.components.logo', ['class' => 'h-8 w-auto opacity-90', 'invert' => true])
                <span class="font-semibold text-white">Seminar Kampus</span>
            </div>
            <div><p class="font-semibold text-white mb-1">Universitas Budi Luhur</p><p>Fakultas Teknologi Informasi — Sistem Informasi</p></div>
            <div class="sm:text-right">© {{ date('Y') }} Universitas Budi Luhur</div>
        </div>
    </footer>

    <script>
        document.getElementById('navToggle')?.addEventListener('click', () => document.getElementById('navMobile')?.classList.toggle('hidden'));
    </script>
    @yield('scripts')
</body>
</html>
