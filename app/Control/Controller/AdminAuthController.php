<?php

namespace App\Control\Controller;

use App\Control\Request\AdminLoginRequest;
use App\Control\Service\AdminAuthService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class AdminAuthController extends Controller
{
    public function __construct(
        private AdminAuthService $authService,
    ) {
    }

    public function loginForm()
    {
        if ($this->authService->check()) {
            return redirect('/admin/dashboard');
        }

        return view('Boundary.View.admin.auth.login');
    }

    public function login(AdminLoginRequest $request)
    {
        $data = $request->validated();

        if (! $this->authService->login($data['username'], $data['password'], $request)) {
            return back()
                ->withInput($request->only('username'))
                ->with('error', 'Username atau password admin salah.');
        }

        return redirect('/admin/dashboard');
    }

    public function logout(Request $request)
    {
        $this->authService->logout($request);

        return redirect('/admin/login')->with('success', 'Anda telah keluar.');
    }
}
