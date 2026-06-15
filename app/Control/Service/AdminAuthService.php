<?php

namespace App\Control\Service;

use App\Entity\Model\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * Autentikasi admin berbasis session (session('admin_id')).
 */
class AdminAuthService
{
    public function login(string $username, string $password, Request $request): bool
    {
        $admin = Admin::where('username', $username)->first();

        if (! $admin || ! Hash::check($password, $admin->password)) {
            return false;
        }

        $request->session()->regenerate();
        $request->session()->put('admin_id', $admin->id);
        $request->session()->put('admin_nama', $admin->nama);

        return true;
    }

    public function logout(Request $request): void
    {
        $request->session()->forget(['admin_id', 'admin_nama']);
        $request->session()->regenerateToken();
    }

    public function check(): bool
    {
        return session()->has('admin_id');
    }

    public function user(): ?Admin
    {
        $id = session('admin_id');

        return $id ? Admin::find($id) : null;
    }
}
