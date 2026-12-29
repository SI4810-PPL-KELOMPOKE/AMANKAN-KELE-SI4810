<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class LoginPenggunaController extends Controller
{
    /**
     * Pastikan minimal akun contoh Pengguna ("Nara") tersedia di tabel pengguna
     * apabila koneksi database aktif.
     */
    protected function ensureDefaultPengguna(): bool
    {
        try {
            $exists = DB::table('pengguna')->where('email', 'nara@email.com')->exists();
            if (!$exists) {
                DB::table('pengguna')->insert([
                    'nama_pengguna' => 'Nara',
                    'email' => 'nara@email.com',
                    'kata_sandi' => Hash::make('Pengguna12345'),
                    'nomor_hp' => '081234567890',
                ]);
            }
            return true;
        } catch (\Throwable $e) {
            Log::warning('Koneksi DB pengguna belum terjangkau saat login: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Menampilkan halaman Masuk Akun (ui/Masuk akun.png).
     */
    public function showLoginForm()
    {
        if (Auth::guard('web')->check() || session()->has('pengguna_simulasi')) {
            return redirect()->route('pengguna.dashboard');
        }

        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }

        if (Auth::guard('psikolog')->check() || session()->has('psikolog_simulasi')) {
            return redirect()->route('psikolog.dashboard');
        }

        return view('auth.login');
    }

    /**
     * Memproses autentikasi Login Pengguna (serta mendukung Admin pada portal /login terpadu).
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

        $dbConnected = $this->ensureDefaultPengguna();
        $rememberDevice = $request->boolean('remember');

        if ($dbConnected) {
            try {
                // 1. Autentikasi Pengguna (PBI 7.4.1) pada tabel pengguna
                if (Auth::guard('web')->attempt([
                    'email' => $credentials['email'],
                    'password' => $credentials['password'],
                ])) {
                    RateLimiter::clear($throttleKey);
                    $request->session()->regenerate();
                    $request->session()->put('remember_private_device', $rememberDevice);

                    return redirect()->intended(route('pengguna.dashboard'));
                }

                // 2. Dukungan kompatibilitas Admin pada portal /login terpadu
                if (Auth::guard('admin')->attempt([
                    'email' => $credentials['email'],
                    'password' => $credentials['password'],
                ])) {
                    RateLimiter::clear($throttleKey);
                    $request->session()->regenerate();

                    return redirect()->intended(route('admin.dashboard'));
                }

                // 3. Autentikasi Psikolog (PBI 7.4.3) pada portal /login terpadu
                if (Auth::guard('psikolog')->attempt([
                    'email' => $credentials['email'],
                    'password' => $credentials['password'],
                ])) {
                    RateLimiter::clear($throttleKey);
                    $request->session()->regenerate();

                    return redirect()->intended(route('psikolog.dashboard'));
                }
            } catch (\Throwable $e) {
                Log::warning('Database error during Auth::attempt: ' . $e->getMessage());
                $dbConnected = false;
            }
        }

        // Fallback lokal apabila server database remote sedang tidak terjangkau
        if (!$dbConnected) {
            $fallbackUsers = [
                'nara@email.com' => ['password' => 'Pengguna12345', 'id' => 1, 'nama' => 'Nara'],
                'nara@amankankele.com' => ['password' => 'password123', 'id' => 2, 'nama' => 'Nara Rahmadani'],
            ];
            $emailLower = strtolower($credentials['email']);
            if (isset($fallbackUsers[$emailLower]) && $credentials['password'] === $fallbackUsers[$emailLower]['password']) {
                RateLimiter::clear($throttleKey);
                $request->session()->regenerate();
                $request->session()->put('pengguna_simulasi', [
                    'id_pengguna' => $fallbackUsers[$emailLower]['id'],
                    'nama_pengguna' => $fallbackUsers[$emailLower]['nama'],
                    'email' => $emailLower,
                ]);

                return redirect()->intended(route('pengguna.dashboard'));
            }

            if ($emailLower === 'dina.prameswari@amankankele.com' && $credentials['password'] === 'Psikolog12345') {
                RateLimiter::clear($throttleKey);
                $request->session()->regenerate();
                $request->session()->put('psikolog_simulasi', [
                    'id_psikolog' => 1,
                    'nama_psikolog' => 'Dina Prameswari, M.Psi.',
                    'email' => $emailLower,
                    'spesialisasi' => 'Klinis Dewasa & Relasi',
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
     * Memproses permintaan tautan pemulihan kata sandi (ui/Pemulihan kata sandi.png)
     * tanpa mengungkap keberadaan akun demi perlindungan privasi pengguna.
     */
    public function sendRecoveryLink(Request $request)
    {
        $validated = $request->validate([
            'recovery_email' => ['required', 'email'],
        ], [
            'recovery_email.required' => 'Masukkan alamat email terdaftar terlebih dahulu.',
            'recovery_email.email' => 'Format email belum sesuai (contoh: nara@email.com).',
        ]);

        return back()
            ->with('recovery_sent', true)
            ->with('recovery_email', $validated['recovery_email']);
    }

    /**
     * Keluar dari sesi Pengguna / Keluar cepat.
     */
    public function logout(Request $request)
    {
        if (Auth::guard('web')->check()) {
            Auth::guard('web')->logout();
        }
        if (Auth::guard('pengguna')->check()) {
            Auth::guard('pengguna')->logout();
        }
        if (Auth::guard('admin')->check()) {
            Auth::guard('admin')->logout();
        }
        if (Auth::guard('psikolog')->check()) {
            Auth::guard('psikolog')->logout();
        }

        $request->session()->forget(['pengguna_simulasi', 'psikolog_simulasi']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('status', 'Kamu telah keluar dari akun dengan aman.');
    }
}

