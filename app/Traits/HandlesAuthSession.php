<?php

namespace App\Traits;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

trait HandlesAuthSession
{
    /**
     * Validasi input email dan kata sandi pada form login.
     */
    protected function validateLoginCredentials(Request $request): array
    {
        return $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email belum sesuai (contoh: nama@email.com).',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);
    }

    /**
     * Membuat kunci rate limiter berdasarkan email dan IP.
     */
    protected function loginThrottleKey(Request $request, string $email): string
    {
        return Str::transliterate(Str::lower($email) . '|' . $request->ip());
    }

    /**
     * Memeriksa apakah percobaan login melebihi batas maksimal.
     */
    protected function checkLoginRateLimit(string $throttleKey)
    {
        if (!RateLimiter::tooManyAttempts($throttleKey, 5)) {
            return null;
        }

        $seconds = RateLimiter::availableIn($throttleKey);

        return back()->withErrors([
            'email' => "Terlalu banyak percobaan masuk. Silakan tunggu {$seconds} detik sebelum mencoba kembali.",
        ])->onlyInput('email');
    }

    /**
     * Mengeluarkan seluruh guard aktif dan mereset sesi pengguna.
     */
    protected function logoutAllGuards(Request $request)
    {
        foreach (['web', 'pengguna', 'admin', 'psikolog'] as $guard) {
            if (Auth::guard($guard)->check()) {
                Auth::guard($guard)->logout();
            }
        }

        $request->session()->forget(['pengguna_simulasi', 'psikolog_simulasi']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('status', 'Kamu telah keluar dari akun dengan aman.');
    }
}

