<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class RegisterPenggunaController extends Controller
{
    /**
     * Menampilkan halaman Registrasi Akun Pengguna (ui/Registrasi akun.png).
     */
    public function showRegistrationForm(): View|RedirectResponse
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

        return view('auth.register');
    }

    /**
     * Memproses pendaftaran akun Pengguna baru (AUTH-01).
     */
    public function register(Request $request): RedirectResponse
    {
        $emailNormalized = mb_strtolower(trim((string) $request->input('email', '')));
        $request->merge(['email' => $emailNormalized]);

        $validated = $request->validate([
            'nama_pengguna' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:100', 'unique:pengguna,email'],
            'password' => ['required', 'string', 'min:8', 'regex:/^(?=.*[A-Za-z])(?=.*\d).+$/'],
            'password_confirmation' => ['required', 'same:password'],
            'persetujuan' => ['accepted'],
        ], [
            'nama_pengguna.required' => 'Nama panggilan wajib diisi.',
            'nama_pengguna.max' => 'Nama panggilan maksimal 100 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email belum sesuai (contoh: nara@email.com).',
            'email.max' => 'Email maksimal 100 karakter.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan masuk menggunakan akunmu.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Minimal 8 karakter, gabungkan huruf dan angka.',
            'password.regex' => 'Minimal 8 karakter, gabungkan huruf dan angka.',
            'password_confirmation.required' => 'Konfirmasi kata sandi wajib diisi.',
            'password_confirmation.same' => 'Kata sandinya belum sama. Coba ketik kembali dengan perlahan.',
            'persetujuan.accepted' => 'Setujui Kebijakan Privasi dan Syarat Penggunaan AMANKAN untuk melanjutkan.',
        ]);

        $pengguna = Pengguna::create([
            'nama_pengguna' => trim($validated['nama_pengguna']),
            'email' => $validated['email'],
            'kata_sandi' => Hash::make($validated['password']),
            'nomor_hp' => '-',
        ]);

        Auth::guard('web')->login($pengguna);
        $request->session()->regenerate();

        return redirect()
            ->route('pengguna.dashboard')
            ->with('success', 'Akun berhasil dibuat. Selamat datang di AMANKAN!');
    }
}
