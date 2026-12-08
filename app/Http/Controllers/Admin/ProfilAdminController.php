<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfilAdminController extends Controller
{
    // Menampilkan halaman profil admin yang sedang login (UC-22 / Mockup A22)
    public function index()
    {
        $admin = Auth::guard('admin')->user();

        return view('admin.profil.index', compact('admin'));
    }

    // Memperbarui informasi profil admin (nama, email, nomor_hp)
    public function update(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $validated = $request->validate([
            'nama_admin' => 'required|string|max:100',
            'email'      => [
                'required',
                'email',
                'max:100',
                Rule::unique('admin', 'email')->ignore($admin->id_admin, 'id_admin'),
            ],
            'nomor_hp'   => 'required|string|max:20',
        ], [
            'nama_admin.required' => 'Nama/alias admin wajib diisi.',
            'nama_admin.max'      => 'Nama/alias admin maksimal 100 karakter.',
            'email.required'      => 'Email akun wajib diisi.',
            'email.email'         => 'Format email tidak valid.',
            'email.unique'        => 'Email sudah digunakan oleh akun admin lain.',
            'nomor_hp.required'   => 'Nomor HP wajib diisi.',
            'nomor_hp.max'        => 'Nomor HP maksimal 20 karakter.',
        ]);

        $admin->update([
            'nama_admin' => $validated['nama_admin'],
            'email'      => $validated['email'],
            'nomor_hp'   => $validated['nomor_hp'],
        ]);

        return redirect()
            ->route('admin.profil.index')
            ->with('success', 'Profil admin berhasil diperbarui.');
    }

    // Memperbarui kata sandi admin dengan enkripsi bcrypt (KNF-01, KNF-03)
    public function updatePassword(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        $validated = $request->validate([
            'kata_sandi_lama' => 'required|string',
            'kata_sandi_baru' => 'required|string|min:8|confirmed',
        ], [
            'kata_sandi_lama.required'  => 'Kata sandi saat ini wajib diisi.',
            'kata_sandi_baru.required'  => 'Kata sandi baru wajib diisi.',
            'kata_sandi_baru.min'       => 'Kata sandi baru minimal 8 karakter.',
            'kata_sandi_baru.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        if (!Hash::check($validated['kata_sandi_lama'], $admin->kata_sandi)) {
            return back()
                ->withErrors(['kata_sandi_lama' => 'Kata sandi saat ini tidak sesuai.'], 'passwordUpdate');
        }

        $admin->update([
            'kata_sandi' => Hash::make($validated['kata_sandi_baru']),
        ]);

        return redirect()
            ->route('admin.profil.index')
            ->with('success', 'Kata sandi admin berhasil diperbarui.');
    }
}
