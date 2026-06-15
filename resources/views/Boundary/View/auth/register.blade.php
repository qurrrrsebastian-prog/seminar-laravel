@extends('Boundary.View.layouts.app')

@section('title', 'Daftar Akun')

@section('content')
<div class="max-w-sm mx-auto mt-4">
    <div class="bg-white rounded-2xl shadow-lg p-6 sm:p-8">
        <div class="text-center mb-6">
            <div class="flex justify-center">@include('Boundary.View.components.logo', ['class' => 'h-14 w-auto'])</div>
            <h1 class="text-xl font-bold mt-3">Daftar Akun Mahasiswa</h1>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium mb-1">NIM</label>
                <input type="text" name="nim" value="{{ old('nim') }}" autofocus
                       class="w-full h-12 rounded-lg border border-slate-200 px-4 text-base focus:ring-2 focus:ring-blue-200 focus:border-blue-500 outline-none @error('nim') border-red-400 @enderror">
                @error('nim')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Nama Lengkap</label>
                <input type="text" name="nama" value="{{ old('nama') }}"
                       class="w-full h-12 rounded-lg border border-slate-200 px-4 text-base focus:ring-2 focus:ring-blue-200 focus:border-blue-500 outline-none @error('nama') border-red-400 @enderror">
                @error('nama')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                       class="w-full h-12 rounded-lg border border-slate-200 px-4 text-base focus:ring-2 focus:ring-blue-200 focus:border-blue-500 outline-none @error('email') border-red-400 @enderror">
                @error('email')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Password</label>
                <input type="password" name="password"
                       class="w-full h-12 rounded-lg border border-slate-200 px-4 text-base focus:ring-2 focus:ring-blue-200 focus:border-blue-500 outline-none @error('password') border-red-400 @enderror">
                @error('password')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Konfirmasi Password</label>
                <input type="password" name="password_confirmation"
                       class="w-full h-12 rounded-lg border border-slate-200 px-4 text-base focus:ring-2 focus:ring-blue-200 focus:border-blue-500 outline-none">
            </div>
            <button type="submit" class="w-full h-12 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white rounded-lg font-semibold transition">Daftar</button>
        </form>

        <p class="text-center text-sm text-slate-500 mt-5">Sudah punya akun? <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Login</a></p>
    </div>
</div>
@endsection
