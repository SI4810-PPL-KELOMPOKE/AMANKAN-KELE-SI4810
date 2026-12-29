<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\PendaftaranProgram;
use App\Models\Pengguna;
use App\Models\ProgramPemberdayaan;
use App\Models\UlasanProgram;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UlasanProgramController extends Controller
{
    private function getPengguna()
    {
        $authUser = Auth::guard('web')->user();

        if ($authUser) {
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

    public function index(Request $request)
    {
        $pengguna = $this->getPengguna();

        if (!$pengguna) {
            return redirect()->route('login')
                ->with('error', 'Silakan masuk terlebih dahulu untuk memberikan ulasan program.');
        }

        Carbon::setLocale('id');
        $idPengguna = $pengguna->id_pengguna ?? 1;
        $namaPengguna = $pengguna->nama_pengguna ?? 'Nara';

        $eligiblePrograms = collect();
        $otherPrograms = collect();
        $riwayatUlasan = collect();

        try {
            $pendaftaranList = PendaftaranProgram::with('program')
                ->where('id_pengguna', $idPengguna)
                ->orderByDesc('id_pendaftaran')
                ->get();

            $ulasanDb = UlasanProgram::with('program')
                ->where('id_pengguna', $idPengguna)
                ->orderByDesc('id_ulasan')
                ->get();

            $reviewedProgramIds = $ulasanDb->pluck('id_program')->all();

            foreach ($pendaftaranList as $item) {
                $program = $item->program;
                if (!$program) {
                    continue;
                }

                if ($item->status_pendaftaran === 'diterima' && !in_array($program->id_program, $reviewedProgramIds, true)) {
                    $eligiblePrograms->push((object) [
                        'id_program' => $program->id_program,
                        'kode' => 'PG-' . str_pad((string) $program->id_program, 3, '0', STR_PAD_LEFT),
                        'nama_program' => $program->nama_program,
                        'tanggal_label' => $program->tanggal_mulai
                            ? Carbon::parse($program->tanggal_mulai)->translatedFormat('d F Y')
                            : '18 Oktober 2026',
                        'metode_label' => ucfirst($program->metode_program ?? 'Kelas daring'),
                    ]);
                } elseif (!in_array($program->id_program, $reviewedProgramIds, true)) {
                    $isWaiting = $item->status_pendaftaran === 'menunggu';
                    $otherPrograms->push((object) [
                        'id_program' => $program->id_program,
                        'nama_program' => $program->nama_program,
                        'tanggal_label' => $program->tanggal_mulai
                            ? Carbon::parse($program->tanggal_mulai)->translatedFormat('d F Y')
                            : '21 November 2026',
                        'status_label' => ucfirst($item->status_pendaftaran),
                        'badge' => $isWaiting ? null : 'Belum dapat diulas',
                        'catatan' => $isWaiting
                            ? 'Pendaftaran masih ditinjau. Ulasan tidak tersedia untuk kegiatan yang belum diikuti.'
                            : 'Kegiatan belum berlangsung. Form ulasan akan tersedia setelah kehadiran tercatat.',
                    ]);
                }
            }

            foreach ($ulasanDb as $ulasan) {
                $riwayatUlasan->push((object) [
                    'nama_program' => $ulasan->program->nama_program ?? 'Program Pemberdayaan',
                    'tanggal_label' => $ulasan->program?->tanggal_mulai
                        ? Carbon::parse($ulasan->program->tanggal_mulai)->translatedFormat('d F Y')
                        : '10 September 2026',
                    'nilai_ulasan' => (int) $ulasan->nilai_ulasan,
                    'komentar' => $ulasan->komentar,
                    'pengirim_label' => 'Dikirim ' . Carbon::now()->translatedFormat('d F Y') . ' · ' . $namaPengguna,
                    'is_sample' => false,
                ]);
            }
        } catch (\Throwable $e) {
            // Gunakan fallback data contoh bila DB offline
        }

        // Gabungkan ulasan simulasi dari session bila ada
        foreach (array_reverse(session('ulasan_simulasi', [])) as $simUlasan) {
            $riwayatUlasan->prepend((object) $simUlasan);
        }

        // Fallback data contoh sesuai mockup Ulasan program.png
        $isSampleForm = false;
        if ($eligiblePrograms->isEmpty()) {
            $isSampleForm = true;
            $eligiblePrograms->push((object) [
                'id_program' => 18,
                'kode' => 'PG-018',
                'nama_program' => 'Dasar mengelola keuangan pribadi',
                'tanggal_label' => '18 Oktober 2026',
                'metode_label' => 'Kelas daring',
            ]);
        }

        $selectedId = (int) $request->query('program', $eligiblePrograms->first()->id_program);
        $activeProgram = $eligiblePrograms->firstWhere('id_program', $selectedId) ?? $eligiblePrograms->first();

        if ($otherPrograms->isEmpty()) {
            $otherPrograms = collect([
                (object) [
                    'id_program' => 19,
                    'nama_program' => 'Usaha kecil, langkah besar',
                    'tanggal_label' => '21 November 2026',
                    'status_label' => 'Diterima',
                    'badge' => 'Belum dapat diulas',
                    'catatan' => 'Kegiatan belum berlangsung. Form ulasan akan tersedia setelah kehadiran tercatat.',
                ],
                (object) [
                    'id_program' => 20,
                    'nama_program' => 'Berani menetapkan batas',
                    'tanggal_label' => '24 November 2026',
                    'status_label' => 'Menunggu',
                    'badge' => null,
                    'catatan' => 'Pendaftaran masih ditinjau. Ulasan tidak tersedia untuk kegiatan yang belum diikuti.',
                ],
            ]);
        }

        if ($riwayatUlasan->isEmpty()) {
            $riwayatUlasan->push((object) [
                'nama_program' => 'Mengenal pemasaran digital',
                'tanggal_label' => '10 September 2026',
                'nilai_ulasan' => 5,
                'komentar' => 'Latihannya sederhana dan bisa langsung dicoba untuk usaha kecil. Terima kasih sudah memberi ruang untuk bertanya.',
                'pengirim_label' => 'Ulasan contoh · Dikirim 11 September 2026 · Nara',
                'is_sample' => true,
            ]);
        }

        return view('user.UlasanProgram.index', [
            'pengguna' => $pengguna,
            'activeProgram' => $activeProgram,
            'eligiblePrograms' => $eligiblePrograms,
            'otherPrograms' => $otherPrograms,
            'riwayatUlasan' => $riwayatUlasan,
            'isSampleForm' => $isSampleForm,
        ]);
    }

    public function store(Request $request)
    {
        $pengguna = $this->getPengguna();

        if (!$pengguna) {
            return redirect()->route('login')
                ->with('error', 'Silakan masuk terlebih dahulu untuk mengirim ulasan.');
        }

        $validated = $request->validate([
            'id_program' => ['required', 'integer'],
            'nama_program' => ['nullable', 'string', 'max:200'],
            'nilai_ulasan' => ['required', 'integer', 'min:1', 'max:5'],
            'komentar' => ['required', 'string', 'min:5', 'max:1500'],
            'tampilkan_nama_panggilan' => ['nullable', 'boolean'],
        ], [
            'nilai_ulasan.required' => 'Pilih penilaian bintang 1 sampai 5 terlebih dahulu.',
            'nilai_ulasan.min' => 'Penilaian minimal 1 bintang.',
            'nilai_ulasan.max' => 'Penilaian maksimal 5 bintang.',
            'komentar.required' => 'Komentar ulasan wajib diisi.',
            'komentar.min' => 'Komentar minimal 5 karakter.',
        ]);

        Carbon::setLocale('id');
        $idPengguna = $pengguna->id_pengguna ?? 1;
        $tampilNama = $request->boolean('tampilkan_nama_panggilan', true);
        $namaLabel = $tampilNama ? ($pengguna->nama_pengguna ?? 'Nara') : 'Peserta Anonim';
        $savedToDb = false;

        try {
            $programExists = ProgramPemberdayaan::where('id_program', $validated['id_program'])->exists();
            $penggunaExists = Pengguna::where('id_pengguna', $idPengguna)->exists();

            if ($programExists && $penggunaExists) {
                UlasanProgram::updateOrCreate(
                    [
                        'id_program' => $validated['id_program'],
                        'id_pengguna' => $idPengguna,
                    ],
                    [
                        'nilai_ulasan' => $validated['nilai_ulasan'],
                        'komentar' => trim($validated['komentar']),
                    ]
                );
                $savedToDb = true;
            }
        } catch (\Throwable $e) {
            $savedToDb = false;
        }

        if (!$savedToDb) {
            $simList = session('ulasan_simulasi', []);
            $simList[] = [
                'nama_program' => $validated['nama_program'] ?? 'Dasar mengelola keuangan pribadi',
                'tanggal_label' => '18 Oktober 2026',
                'nilai_ulasan' => (int) $validated['nilai_ulasan'],
                'komentar' => trim($validated['komentar']),
                'pengirim_label' => 'Dikirim ' . Carbon::now()->translatedFormat('d F Y') . ' · ' . $namaLabel,
                'is_sample' => false,
            ];
            session()->put('ulasan_simulasi', $simList);
        }

        return redirect()
            ->route('pengguna.ulasan.index')
            ->with('success', 'Terima kasih, ulasan programmu berhasil dikirim.');
    }
}

