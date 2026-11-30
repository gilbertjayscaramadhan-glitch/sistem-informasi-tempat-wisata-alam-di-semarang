<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Socialite;
use Laravel\Socialite\Two\InvalidStateException;
use Laravel\Socialite\Two\User as GoogleUser;

class GoogleAuthController extends Controller
{
    public function redirect(string $mode): RedirectResponse
    {
        if (! $this->googleIsConfigured()) {
            return to_route($this->loginRoute($mode))->withErrors([
                'google' => 'Login Google belum dikonfigurasi. Hubungi pengelola SIWAS.',
            ]);
        }

        return Socialite::driver('google')
            ->redirectUrl(route('auth.google.callback', ['mode' => $mode]))
            ->redirect();
    }

    public function callback(Request $request, string $mode): RedirectResponse
    {
        if ($request->filled('error')) {
            return to_route($this->loginRoute($mode))->withErrors([
                'google' => 'Proses masuk dengan Google dibatalkan.',
            ]);
        }

        try {
            $googleUser = Socialite::driver('google')
                ->redirectUrl(route('auth.google.callback', ['mode' => $mode]))
                ->user();
        } catch (InvalidStateException) {
            return to_route($this->loginRoute($mode))->withErrors([
                'google' => 'Sesi login Google berakhir atau tidak valid. Silakan coba lagi.',
            ]);
        }

        if (! $this->hasVerifiedIdentity($googleUser)) {
            return to_route($this->loginRoute($mode))->withErrors([
                'google' => 'Google tidak dapat memverifikasi alamat email akun ini.',
            ]);
        }

        $user = User::query()->where('google_id', $googleUser->getId())->first();

        if (! $user) {
            $googleEmail = mb_strtolower($googleUser->getEmail() ?? '');
            $user = User::query()
                ->whereRaw('LOWER(email) = ?', [$googleEmail])
                ->first();

            if ($user && (($mode === 'admin') !== $user->isAdmin())) {
                return to_route($this->loginRoute($mode))->withErrors([
                    'google' => $mode === 'admin'
                        ? 'Akun Google ini tidak memiliki akses admin.'
                        : 'Akun pengelola harus masuk melalui halaman admin.',
                ]);
            }

            if ($user && $user->google_id !== null) {
                return to_route($this->loginRoute($mode))->withErrors([
                    'google' => 'Akun ini sudah terhubung dengan akun Google lain.',
                ]);
            }

            if (! $user) {
                if ($mode === 'admin') {
                    return to_route($this->loginRoute($mode))->withErrors([
                        'google' => 'Hanya akun admin yang sudah terdaftar yang dapat masuk.',
                    ]);
                }

                $user = User::create([
                    'name' => $googleUser->getName() ?: Str::before($googleUser->getEmail(), '@'),
                    'email' => $googleEmail,
                    'password' => Str::random(64),
                    'role' => 'visitor',
                ]);
            }

            $user->forceFill([
                'google_id' => $googleUser->getId(),
                'email_verified_at' => $user->email_verified_at ?? now(),
            ])->save();
        }

        if (($mode === 'admin') !== $user->isAdmin()) {
            return to_route($this->loginRoute($mode))->withErrors([
                'google' => $mode === 'admin'
                    ? 'Akun Google ini tidak memiliki akses admin.'
                    : 'Akun pengelola harus masuk melalui halaman admin.',
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return to_route($user->isAdmin() ? 'admin.dashboard' : 'home');
    }

    private function googleIsConfigured(): bool
    {
        return filled(config('services.google.client_id'))
            && filled(config('services.google.client_secret'));
    }

    private function hasVerifiedIdentity(GoogleUser $googleUser): bool
    {
        return filled($googleUser->getId())
            && filled($googleUser->getEmail())
            && filter_var($googleUser->getEmail(), FILTER_VALIDATE_EMAIL) !== false
            && data_get($googleUser->getRaw(), 'email_verified') === true;
    }

    private function loginRoute(string $mode): string
    {
        return $mode === 'admin' ? 'admin.login' : 'login';
    }
}
