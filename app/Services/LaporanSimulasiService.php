<?php

namespace App\Services;

use App\Models\BuktiLaporan;
use App\Models\LaporanKekerasan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanSimulasiService
{
    // mengambil daftar laporan simulasi yang sudah difilter
    public function getFilteredList(Request $request)
    {
        $simulasiList = session()->get('laporan_simulasi_list', []);
        if (empty($simulasiList)) {
            $simulasiList = $this->defaultItems();
        }

        $pool = collect($simulasiList)->map(fn ($item) => $this->toModel($item));

        return $this->applyFilters($pool, $request)->values();
    }

    // menyimpan laporan ke session sebagai fallback saat database offline
    public function save(array $payload): int
    {
        $simulasiList = session()->get('laporan_simulasi_list', []);
        $laporanId = 142 + count($simulasiList) + 1;

        $simulasiList[] = [
            'id_laporan'       => $laporanId,
            'id_pengguna'      => $payload['id_pengguna'],
            'jenis_kekerasan'  => $payload['validated']['jenis_kekerasan'],
            'tanggal_kejadian' => $payload['validated']['tanggal_kejadian'],
            'perkiraan_waktu'  => $payload['validated']['perkiraan_waktu'] ?? null,
            'lokasi_kejadian'  => $payload['lokasi_kejadian'],
            'kronologi'        => $payload['validated']['kronologi'],
            'is_anonim'        => $payload['is_anonim'],
            'status_laporan'   => 'diajukan',
            'tanggal_laporan'  => now()->toDateTimeString(),
            'bukti'            => $payload['saved_bukti'],
        ];

        session()->put('laporan_simulasi_list', $simulasiList);
        session()->flash(
            'db_error',
            'Laporan berhasil disimpan dalam mode lokal/simulasi karena server database remote (' . config('database.connections.mysql.host') . ') belum terjangkau.'
        );

        return $laporanId;
    }

    // mencari detail laporan simulasi berdasarkan ID
    public function findById(int $id): LaporanKekerasan
    {
        $simulasiList = session()->get('laporan_simulasi_list', []);
        $found = collect($simulasiList)->firstWhere('id_laporan', $id);

        if ($found) {
            return $this->buildDetailedModel($found, $id);
        }

        return $this->buildFallbackModel($id);
    }

    // data contoh awal untuk mode simulasi
    private function defaultItems(): array
    {
        return [
            [
                'id_laporan'       => 142,
                'id_pengguna'      => 1,
                'jenis_kekerasan'  => 'Kekerasan psikis',
                'tanggal_kejadian' => '2026-11-01',
                'lokasi_kejadian'  => 'Area permukiman di Kota Bandung, Kota Bandung, Jawa Barat',
                'kronologi'        => 'Pada 1 November 2026, saya menerima intimidasi dan tekanan berulang dalam percakapan di lingkungan sekitar.',
                'is_anonim'        => true,
                'status_laporan'   => 'diajukan',
                'tanggal_laporan'  => '2026-11-01 19:42:00',
            ],
            [
                'id_laporan'       => 138,
                'id_pengguna'      => 1,
                'jenis_kekerasan'  => 'Perundungan / Bullying',
                'tanggal_kejadian' => '2026-10-24',
                'lokasi_kejadian'  => 'Area kampus dan media daring',
                'kronologi'        => 'Penyebaran pesan yang mengganggu di grup percakapan non-resmi kampus.',
                'is_anonim'        => true,
                'status_laporan'   => 'selesai',
                'tanggal_laporan'  => '2026-10-25 09:15:00',
            ],
        ];
    }

    // mengubah array simulasi menjadi objek model LaporanKekerasan
    private function toModel(array $item): LaporanKekerasan
    {
        $obj = new LaporanKekerasan([
            'id_pengguna'      => $item['id_pengguna'] ?? 1,
            'jenis_kekerasan'  => $item['jenis_kekerasan'],
            'tanggal_kejadian' => $item['tanggal_kejadian'],
            'lokasi_kejadian'  => $item['lokasi_kejadian'],
            'kronologi'        => $item['kronologi'],
            'status_laporan'   => $item['status_laporan'] ?? 'diajukan',
            'tanggal_laporan'  => $item['tanggal_laporan'] ?? now(),
        ]);
        $obj->id_laporan = $item['id_laporan'];
        $obj->perkiraan_waktu = $item['perkiraan_waktu'] ?? null;
        $obj->is_anonim = $item['is_anonim'] ?? true;

        return $obj;
    }

    // menyaring koleksi simulasi berdasarkan pencarian, status, dan periode
    private function applyFilters($pool, Request $request)
    {
        if ($request->filled('cari')) {
            $cari = strtolower(trim(preg_replace('/^AMK-\d{4}-0*/i', '', $request->cari)));
            $pool = $pool->filter(fn ($item) =>
                str_contains(strtolower((string) $item->id_laporan), $cari) ||
                str_contains(strtolower($item->jenis_kekerasan ?? ''), $cari) ||
                str_contains(strtolower($item->kronologi ?? ''), $cari)
            );
        }

        if ($request->filled('status')) {
            $status = $request->status;
            $pool = $status === 'diajukan'
                ? $pool->whereIn('status_laporan', ['diajukan', 'dalam_peninjauan', 'diverifikasi'])
                : $pool->where('status_laporan', $status);
        }

        $target = match ($request->input('tanggal')) {
            'current_month' => now(),
            'last_month'    => now()->subMonth(),
            default         => null,
        };

        if ($target) {
            $pool = $pool->filter(function ($item) use ($target) {
                $tgl = Carbon::parse($item->tanggal_laporan ?? $item->tanggal_kejadian);
                return $tgl->month === $target->month && $tgl->year === $target->year;
            });
        }

        return $pool;
    }

    // membentuk model detail lengkap beserta relasi bukti dari data session
    private function buildDetailedModel(array $found, int $id): LaporanKekerasan
    {
        $laporan = $this->toModel($found);

        $buktiModels = collect($found['bukti'] ?? [])->map(function ($b, $idx) use ($id) {
            $bukti = new BuktiLaporan([
                'nama_file'  => $b['nama_file'],
                'path_file'  => $b['path_file'],
                'jenis_file' => $b['jenis_file'] ?? 'image/jpeg',
            ]);
            $bukti->id_bukti = $idx + 1;
            $bukti->id_laporan = $id;
            return $bukti;
        });

        $laporan->setRelation('buktiLaporan', $buktiModels);
        $laporan->setRelation('jawabanLaporan', collect());
        $laporan->setRelation('riwayatPenanganan', collect());

        return $laporan;
    }

    // membentuk data cadangan default bila ID tidak ditemukan saat offline
    private function buildFallbackModel(int $id): LaporanKekerasan
    {
        $laporan = new LaporanKekerasan([
            'id_pengguna'      => 142,
            'jenis_kekerasan'  => 'Kekerasan psikis',
            'tanggal_kejadian' => '2026-11-01',
            'lokasi_kejadian'  => 'Area permukiman di Kota Bandung, Kota Bandung, Jawa Barat',
            'kronologi'        => 'Pada 1 November 2026, saya menerima ucapan merendahkan dan tekanan berulang dalam percakapan di lingkungan tempat tinggal.',
            'status_laporan'   => 'dalam_peninjauan',
        ]);
        $laporan->id_laporan = $id;
        $laporan->setRelation('buktiLaporan', collect());
        $laporan->setRelation('jawabanLaporan', collect());
        $laporan->setRelation('riwayatPenanganan', collect());

        return $laporan;
    }
}
