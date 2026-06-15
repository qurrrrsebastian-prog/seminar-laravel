<?php

namespace App\Control\Controller;

use App\Control\Request\LoginRequest;
use App\Control\Request\RegisterRequest;
use App\Entity\Model\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('Boundary.View.auth.login');
    }

    public function login(LoginRequest $request)
    {
        $credentials = $request->validated();

        if (! Auth::attempt(['nim' => $credentials['nim'], 'password' => $credentials['password']], $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('nim'))
                ->with('error', 'NIM atau password salah.');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }

    public function registerForm()
    {
        return view('Boundary.View.auth.register');
    }

    public function register(RegisterRequest $request)
    {
        $data = $request->validated();

        $mahasiswa = Mahasiswa::create([
            'nim' => $data['nim'],
            'nama' => $data['nama'],
            'email' => $data['email'],
            'password' => $data['password'], // di-hash otomatis oleh cast
        ]);

        Auth::login($mahasiswa);
        $request->session()->regenerate();

        return redirect()->route('home')->with('success', 'Pendaftaran akun berhasil. Selamat datang!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar.');
    }
}
