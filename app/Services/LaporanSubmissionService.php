<?php

namespace App\Services;

use App\Models\BuktiLaporan;
use App\Models\JawabanLaporan;
use App\Models\LaporanKekerasan;
use App\Models\PertanyaanLaporan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class LaporanSubmissionService
{
    // mengambil daftar pertanyaan aktif dari database
    public function fetchActivePertanyaan()
    {
        try {
            return PertanyaanLaporan::where('status_aktif', true)->orderBy('urutan')->get();
        } catch (\Throwable $e) {
            Log::warning('Database connection failed on fetching questions: ' . $e->getMessage());
            return collect();
        }
    }

    // aturan validasi dasar form laporan
    public function buildBaseRules(): array
    {
        return [
            'id_pengguna'      => 'nullable|integer',
            'jenis_kekerasan'  => 'required|string|max:100',
            'tanggal_kejadian' => 'required',
            'perkiraan_waktu'  => 'nullable|string|max:50',
            'provinsi'         => 'nullable|string|max:100',
            'kabupaten_kota'   => 'nullable|string|max:100',
            'lokasi_detail'    => 'nullable|string|max:255',
            'lokasi_kejadian'  => 'nullable|string|max:255',
            'kronologi'        => 'required|string|min:5',
            'is_anonim'        => 'nullable',
            'persetujuan'      => 'nullable',
            'jawaban'          => 'nullable|array',
            'bukti'            => 'nullable|array|max:5',
            'bukti.*'          => 'file|mimes:jpg,jpeg,png,webp,gif,heic,heif,pdf,mp3|max:10240',
        ];
    }

    // menyusun aturan validasi lengkap termasuk pertanyaan tambahan
    public function buildStoreRules($pertanyaan): array
    {
        $rules = $this->buildBaseRules();

        foreach ($pertanyaan as $item) {
            $this->appendPertanyaanRule($rules, $item);
        }

        return $rules;
    }

    // menggabungkan alamat lokasi kejadian
    public function resolveLokasi(Request $request, array $validated): string
    {
        if (!empty($validated['lokasi_kejadian'])) {
            return $validated['lokasi_kejadian'];
        }

        $parts = array_filter([
            $request->input('lokasi_detail'),
            $request->input('kabupaten_kota'),
            $request->input('provinsi'),
        ]);

        return !empty($parts)
            ? implode(', ', $parts)
            : 'Area permukiman di Kota Bandung, Kota Bandung, Jawa Barat';
    }

    // mengumpulkan berkas bukti dari review dan upload baru
    public function collectBukti(Request $request, array $reviewData = []): array
    {
        $savedBukti = is_array($reviewData['bukti'] ?? null) ? $reviewData['bukti'] : [];
        if (!$request->hasFile('bukti')) {
            return $savedBukti;
        }

        foreach ($request->file('bukti') as $file) {
            if ($file && $file->isValid()) {
                $savedBukti[] = [
                    'nama_file'  => $file->getClientOriginalName(),
                    'path_file'  => $file->store('bukti-laporan', 'public'),
                    'jenis_file' => $file->getClientMimeType(),
                ];
            }
        }

        return $savedBukti;
    }

    // memformat tanggal kejadian untuk tampilan konfirmasi
    public function formatTanggal(string $tanggal): string
    {
        try {
            return Carbon::parse($tanggal)->translatedFormat('j F Y');
        } catch (\Throwable $e) {
            return $tanggal;
        }
    }

    // menyimpan laporan, jawaban, dan bukti ke database dalam satu transaksi
    public function persist(array $payload): int
    {
        $this->ensurePenggunaExists($payload['id_pengguna']);

        $laporan = DB::transaction(function () use ($payload) {
            $validated = $payload['validated'];
            $laporan = LaporanKekerasan::create([
                'id_pengguna'      => $payload['id_pengguna'],
                'jenis_kekerasan'  => $validated['jenis_kekerasan'],
                'tanggal_kejadian' => $validated['tanggal_kejadian'],
                'lokasi_kejadian'  => $payload['lokasi_kejadian'],
                'kronologi'        => $this->formatKronologi($validated, $payload['is_anonim']),
                'status_laporan'   => 'diajukan',
                'tanggal_laporan'  => now(),
            ]);

            $this->saveJawaban($laporan->id_laporan, $payload['pertanyaan'], $payload['jawaban']);
            $this->saveBukti($laporan->id_laporan, $payload['saved_bukti']);

            return $laporan;
        });

        return $laporan->id_laporan;
    }

    // menambahkan rule validasi untuk satu pertanyaan tambahan
    private function appendPertanyaanRule(array &$rules, $item): void
    {
        $field = 'jawaban.' . $item->id_pertanyaan;
        $wajib = $item->wajib_diisi ? 'required' : 'nullable';
        $pilihan = $this->parsePilihanJawaban($item->pilihan_jawaban);

        match ($item->tipe_isian) {
            'teks', 'paragraf' => $rules[$field] = [$wajib, 'string'],
            'pilihan_ganda'    => $rules[$field] = [$wajib, 'string', Rule::in($pilihan)],
            'checkbox'         => [
                $rules[$field] = [$wajib, 'array'],
                $rules[$field . '.*'] = ['string', Rule::in($pilihan)],
            ],
            'tanggal'          => $rules[$field] = [$wajib, 'date'],
            'angka'            => $rules[$field] = [$wajib, 'numeric'],
            default            => null,
        };
    }

    // mengurai pilihan jawaban dari JSON atau teks dipisah koma
    private function parsePilihanJawaban(?string $raw): array
    {
        $decoded = json_decode($raw ?? '', true);
        $list = is_array($decoded) ? $decoded : explode(',', $raw ?? '');

        return array_values(array_filter(array_map('trim', $list)));
    }

    // memastikan data pengguna tersedia di tabel pengguna
    private function ensurePenggunaExists(int $idPengguna): void
    {
        try {
            if (!DB::table('pengguna')->where('id_pengguna', $idPengguna)->exists()) {
                DB::table('pengguna')->insertOrIgnore([
                    'id_pengguna'   => $idPengguna,
                    'nama_pengguna' => 'Nara',
                    'email'         => 'nara@amankankele.com',
                    'kata_sandi'    => bcrypt('password123'),
                    'nomor_hp'      => '081234567890',
                ]);
            }
        } catch (\Throwable $e) {
            Log::warning('Check/create pengguna failed: ' . $e->getMessage());
        }
    }

    // menyusun teks kronologi beserta catatan waktu dan anonim
    private function formatKronologi(array $validated, bool $isAnonim): string
    {
        $metaNote = [];
        if (!empty($validated['perkiraan_waktu'])) {
            $metaNote[] = 'Waktu kejadian: ' . $validated['perkiraan_waktu'];
        }
        if ($isAnonim) {
            $metaNote[] = 'Pengirim memilih anonim';
        }

        return empty($metaNote)
            ? $validated['kronologi']
            : '[' . implode(' | ', $metaNote) . "]\n\n" . $validated['kronologi'];
    }

    // menyimpan jawaban pertanyaan tambahan
    private function saveJawaban(int $idLaporan, $pertanyaan, array $jawabanSemua): void
    {
        foreach ($pertanyaan as $item) {
            $jawaban = $jawabanSemua[$item->id_pertanyaan] ?? null;
            if (is_array($jawaban)) {
                $jawaban = json_encode($jawaban, JSON_UNESCAPED_UNICODE);
            }
            if ($jawaban !== null && $jawaban !== '') {
                JawabanLaporan::create([
                    'id_laporan'    => $idLaporan,
                    'id_pertanyaan' => $item->id_pertanyaan,
                    'isi_jawaban'   => (string) $jawaban,
                ]);
            }
        }
    }

    // menyimpan daftar bukti laporan
    private function saveBukti(int $idLaporan, array $savedBukti): void
    {
        foreach ($savedBukti as $buktiData) {
            BuktiLaporan::create([
                'id_laporan'     => $idLaporan,
                'nama_file'      => $buktiData['nama_file'],
                'path_file'      => $buktiData['path_file'],
                'jenis_file'     => $buktiData['jenis_file'],
                'tanggal_upload' => now(),
            ]);
        }
    }
}
