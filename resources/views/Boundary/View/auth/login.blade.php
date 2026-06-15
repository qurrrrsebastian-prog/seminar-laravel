@extends('Boundary.View.layouts.app')

@section('title', 'Login')

@section('content')
<div class="max-w-sm mx-auto mt-4">
    <div class="bg-white rounded-2xl shadow-lg p-6 sm:p-8">
        <div class="text-center mb-6">
            <div class="flex justify-center">@include('Boundary.View.components.logo', ['class' => 'h-14 w-auto'])</div>
            <h1 class="text-xl font-bold mt-3">Login Mahasiswa</h1>
            <p class="text-sm text-slate-500">Masuk untuk mendaftar seminar</p>
        </div>

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">NIM</label>
                <input type="text" name="nim" value="{{ old('nim') }}" autofocus
                       class="w-full h-12 rounded-lg border border-slate-200 px-4 text-base focus:ring-2 focus:ring-blue-200 focus:border-blue-500 outline-none @error('nim') border-red-400 @enderror">
                @error('nim')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Password</label>
                <input type="password" name="password"
                       class="w-full h-12 rounded-lg border border-slate-200 px-4 text-base focus:ring-2 focus:ring-blue-200 focus:border-blue-500 outline-none @error('password') border-red-400 @enderror">
                @error('password')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            <label class="flex items-center gap-2 text-sm text-slate-600"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
            <button type="submit" class="w-full h-12 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white rounded-lg font-semibold transition">Masuk</button>
        </form>

        <p class="text-center text-sm text-slate-500 mt-5">Belum punya akun? <a href="{{ route('register') }}" class="text-blue-600 hover:underline">Daftar</a></p>
        <p class="text-center text-xs text-slate-400 mt-1"><a href="{{ route('admin.login') }}" class="hover:underline">Login admin</a></p>
    </div>
</div>
@endsection
