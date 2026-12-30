<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    /**
     * Mengambil data pengguna yang sedang login dari guard web atau sesi simulasi.
     */
    protected function resolvePengguna(): ?Pengguna
    {
        $authUser = Auth::guard('web')->user();

        if ($authUser instanceof Pengguna) {
            return $authUser;
        }

        if (session()->has('pengguna_simulasi')) {
            $sim = session('pengguna_simulasi');
            $pengguna = new Pengguna([
                'nama_pengguna' => $sim['nama_pengguna'] ?? 'Nara',
                'email' => $sim['email'] ?? 'nara@email.com',
            ]);
            $pengguna->id_pengguna = $sim['id_pengguna'] ?? 1;

            return $pengguna;
        }

        return null;
    }
}
