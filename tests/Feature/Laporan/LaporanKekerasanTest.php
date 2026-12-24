<?php

namespace Tests\Feature\Laporan;

use App\Models\BuktiLaporan;
use App\Models\JawabanLaporan;
use App\Models\LaporanKekerasan;
use App\Models\Pengguna;
use App\Models\PertanyaanLaporan;
use App\Models\RiwayatPenanganan;
use Tests\TestCase;

class LaporanKekerasanTest extends TestCase
{
    // menyiapkan jawaban valid untuk pertanyaan tambahan yang wajib diisi
    private function buildJawabanWajib(): array
    {
        $jawaban = [];
        $pertanyaanWajib = PertanyaanLaporan::where('status_aktif', true)
            ->where('wajib_diisi', true)
            ->get();

        foreach ($pertanyaanWajib as $item) {
            $decoded = json_decode($item->pilihan_jawaban ?? '', true);
            $opsi = is_array($decoded) ? $decoded : array_values(array_filter(array_map('trim', explode(',', $item->pilihan_jawaban ?? ''))));
            $pilihanPertama = $opsi[0] ?? 'Ya';

            $jawaban[$item->id_pertanyaan] = match ($item->tipe_isian) {
                'pilihan_ganda' => $pilihanPertama,
                'checkbox'      => [$pilihanPertama],
                'tanggal'       => '2026-12-01',
                'angka'         => '1',
                default         => 'Jawaban uji otomatis',
            };
        }

        return $jawaban;
    }

    // menghapus data laporan uji beserta relasinya agar database tetap bersih
    private function bersihkanLaporan(int $idLaporan): void
    {
        RiwayatPenanganan::where('id_laporan', $idLaporan)->delete();
        JawabanLaporan::where('id_laporan', $idLaporan)->delete();
        BuktiLaporan::where('id_laporan', $idLaporan)->delete();
        LaporanKekerasan::where('id_laporan', $idLaporan)->delete();
    }

    public function test_pengguna_dapat_membuka_halaman_daftar_laporan(): void
    {
        $response = $this->get(route('laporan.index'));

        $response->assertStatus(200);
    }

    public function test_pengguna_dapat_membuka_halaman_buat_laporan(): void
    {
        $response = $this->get(route('laporan.create'));

        $response->assertStatus(200);
    }

    public function test_pengguna_dapat_melakukan_review_laporan_sebelum_kirim(): void
    {
        $response = $this->post(route('laporan.review'), [
            'jenis_kekerasan'  => 'Kekerasan psikis',
            'tanggal_kejadian' => '2026-12-01',
            'perkiraan_waktu'  => '14.00',
            'provinsi'         => 'Jawa Barat',
            'kabupaten_kota'   => 'Kota Bandung',
            'lokasi_detail'    => 'Area kampus',
            'kronologi'        => 'Kronologi uji review laporan kekerasan untuk memastikan data masuk ke sesi review.',
            'is_anonim'        => '1',
        ]);

        $response->assertRedirect(route('laporan.confirm'));
        $response->assertSessionHas('laporan_review');
    }

    public function test_pengguna_dapat_mengirim_laporan_kekerasan(): void
    {
        $idPengguna = Pengguna::value('id_pengguna') ?? 1;
        $kronologiUnik = 'Kronologi uji kirim laporan ' . uniqid();

        $response = $this->post(route('laporan.store'), [
            'id_pengguna'      => $idPengguna,
            'jenis_kekerasan'  => 'Kekerasan verbal',
            'tanggal_kejadian' => '2026-12-02',
            'lokasi_kejadian'  => 'Kota Bandung, Jawa Barat',
            'kronologi'        => $kronologiUnik,
            'is_anonim'        => '1',
            'jawaban'          => $this->buildJawabanWajib(),
        ]);

        $response->assertRedirect(route('laporan.confirm'));
        $response->assertSessionHas('laporan_terkirim');

        $laporanTersimpan = LaporanKekerasan::where('kronologi', 'like', '%' . $kronologiUnik . '%')->first();

        try {
            $this->assertNotNull($laporanTersimpan);
            $this->assertEquals('Kekerasan verbal', $laporanTersimpan->jenis_kekerasan);
            $this->assertEquals('diajukan', $laporanTersimpan->status_laporan);
        } finally {
            if ($laporanTersimpan) {
                $this->bersihkanLaporan($laporanTersimpan->id_laporan);
            }
        }
    }

    public function test_pengguna_dapat_melihat_detail_laporan(): void
    {
        $idPengguna = Pengguna::value('id_pengguna') ?? 1;

        $laporan = LaporanKekerasan::create([
            'id_pengguna'      => $idPengguna,
            'jenis_kekerasan'  => 'Perundungan / Bullying',
            'tanggal_kejadian' => '2026-12-03',
            'lokasi_kejadian'  => 'Bandung',
            'kronologi'        => 'Kronologi uji halaman detail laporan.',
            'status_laporan'   => 'diajukan',
            'tanggal_laporan'  => now(),
        ]);

        try {
            $response = $this->get(route('laporan.show', $laporan->id_laporan));

            $response->assertStatus(200);
            $response->assertSee('Perundungan / Bullying');
        } finally {
            $this->bersihkanLaporan($laporan->id_laporan);
        }
    }

    public function test_kirim_laporan_gagal_jika_field_wajib_kosong(): void
    {
        $response = $this->post(route('laporan.store'), []);

        $response->assertSessionHasErrors([
            'jenis_kekerasan',
            'tanggal_kejadian',
            'kronologi',
        ]);
    }

    public function test_kirim_laporan_gagal_jika_kronologi_terlalu_pendek(): void
    {
        $response = $this->post(route('laporan.store'), [
            'jenis_kekerasan'  => 'Kekerasan fisik',
            'tanggal_kejadian' => '2026-12-04',
            'kronologi'        => 'abc',
        ]);

        $response->assertSessionHasErrors(['kronologi']);
    }
}
