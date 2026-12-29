<?php

namespace App\Services\Psikolog;

use App\Models\Psikolog;
use App\Models\JadwalKonsultasi;
use App\Models\PermintaanKonsultasi;
use App\Models\CatatanKonsultasi;
use App\Models\MateriPsikoedukasi;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardPsikologService
{
    /**
     * Mengambil psikolog yang sedang login,
     * termasuk dukungan akun simulasi.
     */
    public function getPsikolog(): ?Psikolog
    {
        $psikolog = Auth::guard('psikolog')->user();

        if ($psikolog) {
            return $psikolog;
        }

        $simulasi = session('psikolog_simulasi');

        if (!$simulasi) {
            return null;
        }

        $psikolog = new Psikolog([
            'nama_psikolog' => $simulasi['nama_psikolog'] ?? 'Dina Prameswari, M.Psi.',
            'email' => $simulasi['email'] ?? 'dina.prameswari@amankankele.com',
            'spesialisasi' => $simulasi['spesialisasi'] ?? 'Klinis Dewasa & Relasi',
        ]);

        $psikolog->id_psikolog = $simulasi['id_psikolog'] ?? 1;

        return $psikolog;
    }

    /**
     * Menyiapkan seluruh data untuk halaman dashboard.
     */
    public function getDashboardData($psikolog, $tanggal = null): array
    {
        $idPsikolog = $psikolog->id_psikolog;
        $now = Carbon::now();

        $startOfWeek = $now->copy()->startOfWeek();
        $endOfWeek = $startOfWeek->copy()->addDays(4);

        $weekDays = $this->getWeekDays($startOfWeek, $now);
        $selectedDate = $this->getSelectedDate($tanggal, $weekDays);

        return [
            'psikolog' => $psikolog,
            'salam' => $this->getGreeting($now),
            'weekDays' => $weekDays,
            'selectedDate' => $selectedDate,
            'namaHariTerpilih' => Carbon::parse($selectedDate)
                ->locale('id')
                ->translatedFormat('l'),

            'sesiMingguIni' => $this->getWeeklySessionCount(
                $idPsikolog,
                $startOfWeek,
                $endOfWeek
            ),

            'sesiTanggalAktifCount' => $this->getSelectedSessionCount(
                $idPsikolog,
                $selectedDate
            ),

            'permintaanBaruCount' => $this->getNewRequestCount($idPsikolog),

            'catatanPerluDilengkapiCount' => $this->getIncompleteNoteCount(
                $idPsikolog
            ),

            'jadwalHariIni' => $this->getDailySchedule(
                $idPsikolog,
                $selectedDate
            ),

            'permintaans' => $this->getPendingRequests($idPsikolog),

            'sesiSelesai' => $this->getLatestSession($idPsikolog),

            'catatanAktif' => $this->getActiveNote($idPsikolog),

            'materis' => $this->getMaterials($idPsikolog),
        ];
    }

    private function getGreeting(Carbon $now): string
    {
        $hour = $now->hour;

        if ($hour < 11) {
            return 'Selamat pagi';
        }

        if ($hour < 15) {
            return 'Selamat siang';
        }

        if ($hour < 18) {
            return 'Selamat sore';
        }

        return 'Selamat malam';
    }

    private function getWeekDays(Carbon $startOfWeek, Carbon $now): array
    {
        $labels = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum'];
        $days = [];

        for ($i = 0; $i < 5; $i++) {
            $date = $startOfWeek->copy()->addDays($i);

            $days[] = [
                'day_name' => $labels[$i],
                'date_num' => $date->format('d'),
                'date_full' => $date->format('Y-m-d'),
                'is_today' => $date->isSameDay($now),
            ];
        }

        return $days;
    }

    private function getSelectedDate(?string $tanggal, array $weekDays): string
    {
        if ($tanggal && Carbon::hasFormat($tanggal, 'Y-m-d')) {
            try {
                return Carbon::parse($tanggal)->format('Y-m-d');
            } catch (\Throwable $e) {
                // Gunakan tanggal default jika tanggal tidak valid.
            }
        }

        foreach ($weekDays as $day) {
            if ($day['is_today']) {
                return $day['date_full'];
            }
        }

        return $weekDays[3]['date_full'];
    }

    private function getWeeklySessionCount($idPsikolog, Carbon $start, Carbon $end): int
    {
        $count = JadwalKonsultasi::where('id_psikolog', $idPsikolog)
            ->whereBetween('tanggal_konsultasi', [
                $start->format('Y-m-d'),
                $end->format('Y-m-d'),
            ])
            ->count();

        return $count ?: JadwalKonsultasi::where(
            'id_psikolog',
            $idPsikolog
        )->count();
    }

    private function getSelectedSessionCount($idPsikolog, string $tanggal): int
    {
        return JadwalKonsultasi::where('id_psikolog', $idPsikolog)
            ->whereDate('tanggal_konsultasi', $tanggal)
            ->count();
    }

    private function getNewRequestCount($idPsikolog): int
    {
        return PermintaanKonsultasi::where('status_permintaan', 'menunggu')
            ->whereHas('jadwal', function ($query) use ($idPsikolog) {
                $query->where('id_psikolog', $idPsikolog);
            })
            ->count();
    }

    private function getIncompleteNoteCount($idPsikolog): int
    {
        $count = PermintaanKonsultasi::where('status_permintaan', 'selesai')
            ->whereHas('jadwal', function ($query) use ($idPsikolog) {
                $query->where('id_psikolog', $idPsikolog);
            })
            ->whereDoesntHave('catatan')
            ->count();

        return $count ?: CatatanKonsultasi::where(
            'id_psikolog',
            $idPsikolog
        )->count();
    }

    private function getDailySchedule($idPsikolog, string $tanggal)
    {
        $jadwal = JadwalKonsultasi::with(['permintaans.pengguna'])
            ->where('id_psikolog', $idPsikolog)
            ->whereDate('tanggal_konsultasi', $tanggal)
            ->orderBy('waktu_mulai')
            ->get();

        if ($jadwal->isEmpty()) {
            $jadwal = JadwalKonsultasi::with(['permintaans.pengguna'])
                ->where('id_psikolog', $idPsikolog)
                ->orderBy('tanggal_konsultasi')
                ->orderBy('waktu_mulai')
                ->take(3)
                ->get();
        }

        return $jadwal;
    }

    private function getPendingRequests($idPsikolog)
    {
        return PermintaanKonsultasi::with(['jadwal', 'pengguna'])
            ->where('status_permintaan', 'menunggu')
            ->whereHas('jadwal', function ($query) use ($idPsikolog) {
                $query->where('id_psikolog', $idPsikolog);
            })
            ->orderBy('id_permintaan')
            ->get();
    }

    private function getLatestSession($idPsikolog)
    {
        $session = PermintaanKonsultasi::with([
            'jadwal',
            'catatan',
            'pengguna',
        ])
            ->where('status_permintaan', 'selesai')
            ->whereHas('jadwal', function ($query) use ($idPsikolog) {
                $query->where('id_psikolog', $idPsikolog);
            })
            ->latest('id_permintaan')
            ->first();

        if ($session) {
            return $session;
        }

        return PermintaanKonsultasi::with([
            'jadwal',
            'catatan',
            'pengguna',
        ])
            ->whereHas('jadwal', function ($query) use ($idPsikolog) {
                $query->where('id_psikolog', $idPsikolog);
            })
            ->first();
    }

    private function getActiveNote($idPsikolog)
    {
        $session = $this->getLatestSession($idPsikolog);

        return $session?->catatan
            ?? CatatanKonsultasi::where('id_psikolog', $idPsikolog)
                ->latest('id_catatan')
                ->first();
    }

    private function getMaterials($idPsikolog)
    {
        return MateriPsikoedukasi::where('id_psikolog', $idPsikolog)
            ->orderByDesc('id_materi')
            ->get();
    }

    /**
     * Mengonfirmasi permintaan konsultasi milik psikolog.
     */
    public function konfirmasiPermintaan($id, $idPsikolog)
    {
        return DB::transaction(function () use ($id, $idPsikolog) {
            $permintaan = PermintaanKonsultasi::where(
                'id_permintaan',
                $id
            )
                ->whereHas('jadwal', function ($query) use ($idPsikolog) {
                    $query->where('id_psikolog', $idPsikolog);
                })
                ->lockForUpdate()
                ->firstOrFail();

            if ($permintaan->status_permintaan !== 'menunggu') {
                return false;
            }

            $permintaan->status_permintaan = 'disetujui';
            $permintaan->save();

            if ($permintaan->jadwal) {
                $permintaan->jadwal->status_jadwal = 'penuh';
                $permintaan->jadwal->save();
            }

            return $permintaan;
        });
    }

    /**
     * Menyimpan catatan klinis.
     */
    public function simpanCatatan(array $data, $idPsikolog)
    {
        $permintaan = PermintaanKonsultasi::where(
            'id_permintaan',
            $data['id_permintaan']
        )
            ->whereHas('jadwal', function ($query) use ($idPsikolog) {
                $query->where('id_psikolog', $idPsikolog);
            })
            ->firstOrFail();

        return CatatanKonsultasi::updateOrCreate(
            ['id_permintaan' => $permintaan->id_permintaan],
            [
                'id_psikolog' => $idPsikolog,
                'isi_catatan' => $data['isi_catatan'],
                'tindak_lanjut' => $data['tindak_lanjut'] ?? null,
                'tanggal_catatan' => now()->format('Y-m-d'),
            ]
        );
    }

    /**
     * Menyimpan materi psikoedukasi.
     */
    public function simpanMateri(array $data, $idPsikolog): MateriPsikoedukasi
    {
        $fileName = null;

        if (!empty($data['lampiran'])) {
            $file = $data['lampiran'];
            $destination = public_path('uploads/materi');

            if (!is_dir($destination)) {
                mkdir($destination, 0755, true);
            }

            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move($destination, $fileName);
        }

        return MateriPsikoedukasi::create([
            'id_psikolog' => $idPsikolog,
            'judul_materi' => $data['judul_materi'],
            'isi_materi' => $data['isi_materi'] ?? $data['judul_materi'],
            'kategori_materi' => $data['kategori_materi'],
            'lampiran' => $fileName,
            'status_materi' => $data['status_materi'],
        ]);
    }
}
