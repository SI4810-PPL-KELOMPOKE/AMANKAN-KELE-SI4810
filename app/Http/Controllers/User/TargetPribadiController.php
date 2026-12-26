<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Pengguna;
use App\Models\TargetPribadi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TargetPribadiController extends Controller
{
    public const SATUAN_OPTIONS = [
        'Hari',
        'Materi',
        'Sesi',
        'Menit',
        'Langkah',
    ];

    /**
     * Ambil pengguna yang sedang login atau fallback ke data pengguna simulasi / pertama.
     */
    private function resolvePengguna(): ?Pengguna
    {
        $user = Auth::guard('web')->user();
        if ($user instanceof Pengguna) {
            return $user;
        }

        if (session()->has('pengguna_simulasi')) {
            $simEmail = session('pengguna_simulasi.email');
            if ($simEmail) {
                $matched = Pengguna::where('email', $simEmail)->first();
                if ($matched) {
                    return $matched;
                }
            }
        }

        return Pengguna::first();
    }

    /**
     * Menampilkan daftar target pribadi pengguna (U24).
     */
    public function index()
    {
        $pengguna = $this->resolvePengguna();

        $targetList = $pengguna
            ? TargetPribadi::where('id_pengguna', $pengguna->id_pengguna)
                ->orderByDesc('id_target')
                ->get()
            : collect();

        return view('user.target.index', compact('targetList', 'pengguna'));
    }

    /**
     * Menampilkan halaman tambah target diri.
     */
    public function create()
    {
        $pengguna = $this->resolvePengguna();
        $satuanOptions = self::SATUAN_OPTIONS;

        return view('user.target.create', compact('pengguna', 'satuanOptions'));
    }

    /**
     * Menyimpan target pribadi baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul_target' => 'required|string|max:150',
            'deskripsi_target' => 'required|string|max:1000',
            'tenggat_target' => 'nullable|date',
            'satuan' => 'required|string|max:40',
            'total_langkah' => 'required|integer|min:1|max:10000',
            'progres_saat_ini' => 'required|integer|min:0|lte:total_langkah',
        ], [
            'judul_target.required' => 'Nama target wajib diisi.',
            'deskripsi_target.required' => 'Langkah kecil wajib diisi.',
            'total_langkah.required' => 'Total langkah wajib diisi.',
            'total_langkah.min' => 'Total langkah minimal 1.',
            'progres_saat_ini.required' => 'Progres saat ini wajib diisi.',
            'progres_saat_ini.min' => 'Progres tidak boleh kurang dari 0.',
            'progres_saat_ini.lte' => 'Progres harus berada di antara 0 dan total langkah.',
        ]);

        $pengguna = $this->resolvePengguna();
        if (!$pengguna) {
            return back()->with('error', 'Data pengguna tidak ditemukan.')->withInput();
        }

        $total = (int) $validated['total_langkah'];
        $progres = (int) $validated['progres_saat_ini'];

        TargetPribadi::create([
            'id_pengguna' => $pengguna->id_pengguna,
            'judul_target' => $validated['judul_target'],
            'deskripsi_target' => $validated['deskripsi_target'],
            'satuan' => $validated['satuan'],
            'total_langkah' => $total,
            'progres_saat_ini' => $progres,
            'tenggat_target' => $validated['tenggat_target'] ?? null,
            'status_target' => TargetPribadi::hitungStatus($progres, $total),
        ]);

        return redirect()
            ->route('pengguna.target.index')
            ->with('success', 'Target pribadi baru berhasil disimpan.');
    }

    /**
     * Menampilkan halaman edit target diri.
     */
    public function edit($id_target)
    {
        $pengguna = $this->resolvePengguna();
        if (!$pengguna) {
            abort(404);
        }

        $target = TargetPribadi::where('id_pengguna', $pengguna->id_pengguna)
            ->findOrFail($id_target);
        $satuanOptions = self::SATUAN_OPTIONS;

        return view('user.target.edit', compact('target', 'pengguna', 'satuanOptions'));
    }

    /**
     * Memperbarui data target pribadi di database.
     */
    public function update(Request $request, $id_target)
    {
        $validated = $request->validate([
            'judul_target' => 'required|string|max:150',
            'deskripsi_target' => 'required|string|max:1000',
            'tenggat_target' => 'nullable|date',
            'satuan' => 'required|string|max:40',
            'total_langkah' => 'required|integer|min:1|max:10000',
            'progres_saat_ini' => 'required|integer|min:0|lte:total_langkah',
        ], [
            'judul_target.required' => 'Nama target wajib diisi.',
            'deskripsi_target.required' => 'Langkah kecil wajib diisi.',
            'total_langkah.required' => 'Total langkah wajib diisi.',
            'total_langkah.min' => 'Total langkah minimal 1.',
            'progres_saat_ini.required' => 'Progres saat ini wajib diisi.',
            'progres_saat_ini.min' => 'Progres tidak boleh kurang dari 0.',
            'progres_saat_ini.lte' => 'Progres harus berada di antara 0 dan total langkah.',
        ]);

        $pengguna = $this->resolvePengguna();
        if (!$pengguna) {
            abort(404);
        }

        $target = TargetPribadi::where('id_pengguna', $pengguna->id_pengguna)
            ->findOrFail($id_target);

        $total = (int) $validated['total_langkah'];
        $progres = (int) $validated['progres_saat_ini'];

        $target->update([
            'judul_target' => $validated['judul_target'],
            'deskripsi_target' => $validated['deskripsi_target'],
            'satuan' => $validated['satuan'],
            'total_langkah' => $total,
            'progres_saat_ini' => $progres,
            'tenggat_target' => $validated['tenggat_target'] ?? null,
            'status_target' => TargetPribadi::hitungStatus($progres, $total),
        ]);

        return redirect()
            ->route('pengguna.target.index')
            ->with('success', 'Perubahan target pribadi berhasil disimpan.');
    }

    /**
     * Memperbarui progres target dari panel Update progres.
     */
    public function updateProgres(Request $request, $id_target)
    {
        $pengguna = $this->resolvePengguna();
        if (!$pengguna) {
            abort(404);
        }

        $target = TargetPribadi::where('id_pengguna', $pengguna->id_pengguna)
            ->findOrFail($id_target);

        $max = max(1, (int) $target->total_langkah);
        $satuan = strtolower($target->satuan ?: 'langkah');

        $validated = $request->validate([
            'progres_saat_ini' => "required|integer|min:0|max:{$max}",
            'catatan_progres' => 'nullable|string|max:500',
        ], [
            'progres_saat_ini.required' => 'Progres baru wajib diisi.',
            'progres_saat_ini.min' => "Progres tidak boleh kurang dari 0. Masukkan angka 0–{$max}.",
            'progres_saat_ini.max' => "Progres tidak boleh melebihi total {$max} {$satuan}. Masukkan angka 0–{$max}.",
        ]);

        $progres = (int) $validated['progres_saat_ini'];

        $target->update([
            'progres_saat_ini' => $progres,
            'catatan_progres' => $validated['catatan_progres'] ?? $target->catatan_progres,
            'status_target' => TargetPribadi::hitungStatus($progres, $max),
        ]);

        return redirect()
            ->route('pengguna.target.index')
            ->with('success', 'Progres untuk "' . $target->judul_target . '" berhasil diperbarui.');
    }

    /**
     * Menghapus target pribadi secara permanen.
     */
    public function destroy($id_target)
    {
        $pengguna = $this->resolvePengguna();
        if (!$pengguna) {
            abort(404);
        }

        $target = TargetPribadi::where('id_pengguna', $pengguna->id_pengguna)
            ->findOrFail($id_target);

        $judul = $target->judul_target;
        $target->delete();

        return redirect()
            ->route('pengguna.target.index')
            ->with('success', 'Target "' . $judul . '" telah dihapus.');
    }
}
