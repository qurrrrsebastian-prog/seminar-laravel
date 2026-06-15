<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title>Login Admin — Seminar Kampus</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>tailwind.config={theme:{extend:{fontFamily:{sans:['Inter','sans-serif']},colors:{primary:{DEFAULT:'#1e40af',dark:'#1e3a8a'}}}}};</script>
    <style>html{font-size:16px}body{font-family:'Inter',sans-serif}</style>
</head>
<body class="bg-slate-900 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-sm bg-white rounded-2xl shadow-2xl p-6 sm:p-8">
        <div class="text-center mb-6">
            <div class="flex justify-center">@include('Boundary.View.components.logo', ['class' => 'h-14 w-auto'])</div>
            <h1 class="text-xl font-bold mt-3">Admin Panel</h1>
            <p class="text-sm text-slate-500">Universitas Budi Luhur</p>
        </div>

        @if (session('error'))<div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-red-800 text-sm">{{ session('error') }}</div>@endif

        <form method="POST" action="{{ url('/admin/login') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">Username</label>
                <input type="text" name="username" value="{{ old('username') }}" autofocus
                       class="w-full h-12 rounded-lg border border-slate-200 px-4 text-base focus:ring-2 focus:ring-blue-200 focus:border-blue-500 outline-none @error('username') border-red-400 @enderror">
                @error('username')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Password</label>
                <input type="password" name="password"
                       class="w-full h-12 rounded-lg border border-slate-200 px-4 text-base focus:ring-2 focus:ring-blue-200 focus:border-blue-500 outline-none @error('password') border-red-400 @enderror">
                @error('password')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="w-full h-12 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg font-semibold">Masuk</button>
        </form>
        <p class="text-center text-xs text-slate-400 mt-5"><a href="{{ url('/') }}" class="hover:underline">&larr; Kembali ke situs</a></p>
    </div>
</body>
</html>
