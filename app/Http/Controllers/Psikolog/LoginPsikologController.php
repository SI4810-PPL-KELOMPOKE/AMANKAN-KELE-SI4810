<?php

namespace App\Http\Controllers\Psikolog;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class LoginPsikologController extends Controller
{
    /**
     * Pastikan akun contoh Psikolog tersedia di tabel psikolog bila DB aktif.
     */
    protected function ensureDefaultPsikolog(): bool
    {
        try {
            $exists = DB::table('psikolog')
                ->where('email', 'dina.prameswari@amankankele.com')
                ->exists();

            if (!$exists) {
                DB::table('psikolog')->insert([
                    'nama_psikolog' => 'Dina Prameswari, M.Psi.',
                    'email' => 'dina.prameswari@amankankele.com',
                    'kata_sandi' => Hash::make('Psikolog12345'),
                    'nomor_hp' => '081234567895',
                    'spesialisasi' => 'Klinis Dewasa & Relasi',
                ]);
            }

            return true;
        } catch (\Throwable $e) {
            Log::warning('Koneksi DB psikolog belum terjangkau saat login: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Menampilkan halaman masuk akun untuk Psikolog.
     */
    public function showLoginForm()
    {
        if (Auth::guard('psikolog')->check() || session()->has('psikolog_simulasi')) {
            return redirect()->route('psikolog.dashboard');
        }

        return view('auth.login');
    }

    /**
     * Memproses autentikasi Login Psikolog (PBI 7.4.3 / AKES-85).
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email belum sesuai (contoh: nama@email.com).',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $throttleKey = Str::transliterate(Str::lower($credentials['email']) . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()->withErrors([
                'email' => "Terlalu banyak percobaan masuk. Silakan tunggu {$seconds} detik sebelum mencoba kembali.",
            ])->onlyInput('email');
        }

        $dbConnected = $this->ensureDefaultPsikolog();

        if ($dbConnected) {
            try {
                if (Auth::guard('psikolog')->attempt([
                    'email' => $credentials['email'],
                    'password' => $credentials['password'],
                ])) {
                    RateLimiter::clear($throttleKey);
                    $request->session()->regenerate();

                    return redirect()->intended(route('psikolog.dashboard'));
                }
            } catch (\Throwable $e) {
                Log::warning('Database error during Psikolog Auth::attempt: ' . $e->getMessage());
                $dbConnected = false;
            }
        }

        if (!$dbConnected) {
            $fallbackPsikologs = [
                'dina.prameswari@amankankele.com' => [
                    'password' => 'Psikolog12345',
                    'id' => 1,
                    'nama' => 'Dina Prameswari, M.Psi.',
                    'spesialisasi' => 'Klinis Dewasa & Relasi',
                ],
                'dina@amankankele.com' => [
                    'password' => 'Psikolog12345',
                    'id' => 1,
                    'nama' => 'Dina Prameswari, M.Psi.',
                    'spesialisasi' => 'Klinis Dewasa & Relasi',
                ],
            ];
            $emailLower = strtolower($credentials['email']);
            if (isset($fallbackPsikologs[$emailLower]) && $credentials['password'] === $fallbackPsikologs[$emailLower]['password']) {
                RateLimiter::clear($throttleKey);
                $request->session()->regenerate();
                $request->session()->put('psikolog_simulasi', [
                    'id_psikolog' => $fallbackPsikologs[$emailLower]['id'],
                    'nama_psikolog' => $fallbackPsikologs[$emailLower]['nama'],
                    'email' => $emailLower,
                    'spesialisasi' => $fallbackPsikologs[$emailLower]['spesialisasi'],
                ]);

                return redirect()->intended(route('psikolog.dashboard'));
            }
        }

        RateLimiter::hit($throttleKey, 60);

        return back()->withErrors([
            'email' => 'Email atau kata sandi belum sesuai. Silakan periksa kembali.',
        ])->onlyInput('email');
    }

    /**
     * Logout Psikolog dan bersihkan seluruh sesi aktif.
     */
    public function logout(Request $request)
    {
        foreach (['psikolog', 'admin', 'web', 'pengguna'] as $guard) {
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

