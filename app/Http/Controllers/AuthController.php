<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(Request $request): View
    {
        return view('auth.login', [
            'isAdminLogin' => $request->routeIs('admin.login'),
        ]);
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function showAdminRegistration(): View
    {
        return view('auth.admin-register');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);
        $user = User::query()
            ->whereRaw('LOWER(email) = ?', [mb_strtolower($credentials['email'])])
            ->first();

        if (! $user || ! Auth::attempt([
            'email' => $user->email,
            'password' => $credentials['password'],
        ], $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => 'Email atau kata sandi tidak sesuai.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();
        $isAdminLogin = $request->routeIs('admin.login.store');
        $isAdmin = $request->user()->isAdmin();

        if ($isAdminLogin !== $isAdmin) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'email' => $isAdmin
                    ? 'Gunakan halaman login admin untuk akun pengelola.'
                    : 'Akun ini tidak memiliki akses admin.',
            ])->onlyInput('email');
        }

        if ($isAdmin) {
            return to_route('admin.dashboard');
        }

        return to_route('home');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'visitor',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return to_route('home')->with('success', 'Akun berhasil dibuat. Selamat datang!');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('landing')->with('success', 'Anda berhasil keluar.');
    }
}
