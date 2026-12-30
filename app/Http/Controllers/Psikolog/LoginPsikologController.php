<?php

namespace App\Http\Controllers\Psikolog;

use App\Http\Controllers\Controller;
use App\Traits\HandlesAuthSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;

class LoginPsikologController extends Controller
{
    use HandlesAuthSession;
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
        $credentials = $this->validateLoginCredentials($request);
        $throttleKey = $this->loginThrottleKey($request, $credentials['email']);

        if ($limitResponse = $this->checkLoginRateLimit($throttleKey)) {
            return $limitResponse;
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
        return $this->logoutAllGuards($request);
    }
}

