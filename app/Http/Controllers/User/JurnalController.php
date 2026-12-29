<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Diary;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JurnalController extends Controller
{
    public const PERASAAN_OPTIONS = [
        'Tenang',
        'Lelah',
        'Cemas',
        'Bersyukur',
        'Belum tahu',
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
     * Menampilkan daftar jurnal pribadi milik pengguna.
     */
    public function index(Request $request)
    {
        $pengguna = $this->resolvePengguna();
        $perasaanOptions = self::PERASAAN_OPTIONS;

        $jurnalList = $pengguna
            ? Diary::where('id_pengguna', $pengguna->id_pengguna)
                ->orderByDesc('tanggal_diary')
                ->orderByDesc('id_diary')
                ->get()
            : collect();

        return view('user.jurnal.index', compact(
            'jurnalList',
            'pengguna',
            'perasaanOptions'
        ));
    }

    /**
     * Menampilkan form tambah jurnal baru.
     */
    public function create()
    {
        $pengguna = $this->resolvePengguna();
        $perasaanOptions = self::PERASAAN_OPTIONS;

        return view('user.jurnal.create', compact(
            'pengguna',
            'perasaanOptions'
        ));
    }

    /**
     * Menyimpan jurnal baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul_diary' => 'required|string|max:150',
            'tanggal_diary' => 'required|date',
            'isi_diary' => 'required|string|min:3',
            'perasaan' => 'nullable|in:' . implode(',', self::PERASAAN_OPTIONS),
        ], [
            'judul_diary.required' => 'Judul wajib diisi agar catatan mudah ditemukan.',
            'judul_diary.max' => 'Judul maksimal 150 karakter.',
            'tanggal_diary.required' => 'Tanggal jurnal wajib diisi.',
            'tanggal_diary.date' => 'Format tanggal tidak valid.',
            'isi_diary.required' => 'Isi jurnal masih kosong. Tuliskan setidaknya satu kalimat.',
            'isi_diary.min' => 'Isi jurnal masih kosong. Tuliskan setidaknya satu kalimat.',
        ]);

        $pengguna = $this->resolvePengguna();
        if (!$pengguna) {
            return back()->with('error', 'Data pengguna tidak ditemukan.')->withInput();
        }

        Diary::create([
            'id_pengguna' => $pengguna->id_pengguna,
            'judul_diary' => $validated['judul_diary'],
            'isi_diary' => $validated['isi_diary'],
            'perasaan' => $validated['perasaan'] ?? 'Belum tahu',
            'tanggal_diary' => $validated['tanggal_diary'],
        ]);

        return redirect()
            ->route('pengguna.jurnal.index')
            ->with('success', 'Jurnal pribadi berhasil disimpan ke ruang pribadimu.');
    }

    /**
     * Menampilkan detail satu catatan jurnal (hanya milik pengguna terkait).
     */
    public function show($id_diary)
    {
        $pengguna = $this->resolvePengguna();
        if (!$pengguna) {
            abort(404);
        }

        $jurnal = Diary::where('id_pengguna', $pengguna->id_pengguna)
            ->findOrFail($id_diary);

        return view('user.jurnal.show', compact('jurnal', 'pengguna'));
    }

    /**
     * Menampilkan form edit jurnal.
     */
    public function edit($id_diary)
    {
        $pengguna = $this->resolvePengguna();
        if (!$pengguna) {
            abort(404);
        }

        $jurnal = Diary::where('id_pengguna', $pengguna->id_pengguna)
            ->findOrFail($id_diary);
        $perasaanOptions = self::PERASAAN_OPTIONS;

        return view('user.jurnal.edit', compact(
            'jurnal',
            'pengguna',
            'perasaanOptions'
        ));
    }

    /**
     * Memperbarui catatan jurnal di database.
     */
    public function update(Request $request, $id_diary)
    {
        $validated = $request->validate([
            'judul_diary' => 'required|string|max:150',
            'tanggal_diary' => 'required|date',
            'isi_diary' => 'required|string|min:3',
            'perasaan' => 'nullable|in:' . implode(',', self::PERASAAN_OPTIONS),
        ], [
            'judul_diary.required' => 'Judul wajib diisi agar catatan mudah ditemukan.',
            'judul_diary.max' => 'Judul maksimal 150 karakter.',
            'tanggal_diary.required' => 'Tanggal jurnal wajib diisi.',
            'tanggal_diary.date' => 'Format tanggal tidak valid.',
            'isi_diary.required' => 'Isi jurnal masih kosong. Tuliskan setidaknya satu kalimat.',
            'isi_diary.min' => 'Isi jurnal masih kosong. Tuliskan setidaknya satu kalimat.',
        ]);

        $pengguna = $this->resolvePengguna();
        if (!$pengguna) {
            abort(404);
        }

        $jurnal = Diary::where('id_pengguna', $pengguna->id_pengguna)
            ->findOrFail($id_diary);

        $jurnal->update([
            'judul_diary' => $validated['judul_diary'],
            'isi_diary' => $validated['isi_diary'],
            'perasaan' => $validated['perasaan'] ?? 'Belum tahu',
            'tanggal_diary' => $validated['tanggal_diary'],
        ]);

        return redirect()
            ->route('pengguna.jurnal.show', $jurnal->id_diary)
            ->with('success', 'Perubahan jurnal berhasil disimpan.');
    }

    /**
     * Menghapus jurnal secara permanen dari database.
     */
    public function destroy($id_diary)
    {
        $pengguna = $this->resolvePengguna();
        if (!$pengguna) {
            abort(404);
        }

        $jurnal = Diary::where('id_pengguna', $pengguna->id_pengguna)
            ->findOrFail($id_diary);

        $judul = $jurnal->judul_diary;
        $jurnal->delete();

        return redirect()
            ->route('pengguna.jurnal.index')
            ->with('success', 'Jurnal "' . $judul . '" telah dihapus.');
    }
}
