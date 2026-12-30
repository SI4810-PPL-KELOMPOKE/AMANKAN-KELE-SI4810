<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Data contoh untuk USR-02: dua psikolog tambahan dan jadwal yang
 * masih tersedia selama dua minggu ke depan. Dijalankan setelah
 * PsikologSeeder (yang mengosongkan tabel jadwal_konsultasi).
 */
class JadwalKonsultasiPenggunaSeeder extends Seeder
{
    public function run(): void
    {
        $psikologs = [
            [2, 'Ratih Larasati, M.Psi.', 'ratih.larasati@amankankele.com', '081234567896', 'Kecemasan & Pengelolaan Stres'],
            [3, 'Ayu Wulandari, M.Psi.', 'ayu.wulandari@amankankele.com', '081234567897', 'Harga Diri & Transisi Kehidupan'],
        ];

        foreach ($psikologs as [$id, $nama, $email, $hp, $spesialisasi]) {
            DB::table('psikolog')->updateOrInsert(
                ['id_psikolog' => $id],
                [
                    'nama_psikolog' => $nama,
                    'email' => $email,
                    'kata_sandi' => Hash::make('Psikolog12345'),
                    'nomor_hp' => $hp,
                    'spesialisasi' => $spesialisasi,
                ]
            );
        }

        $admin = DB::table('admin')->first();
        $idAdmin = $admin ? $admin->id_admin : 1;

        // Slot 50 menit pada hari kerja, mulai besok sampai 14 hari ke depan
        $slotPerPsikolog = [
            1 => ['10:00', '15:00'],
            2 => ['13:00'],
            3 => ['09:00', '11:00'],
        ];

        $tanggal = Carbon::tomorrow();
        $batas = Carbon::today()->addDays(14);

        while ($tanggal->lte($batas)) {
            if ($tanggal->isWeekday()) {
                foreach ($slotPerPsikolog as $idPsikolog => $jamList) {
                    foreach ($jamList as $jam) {
                        $mulai = Carbon::parse($tanggal->toDateString() . ' ' . $jam);

                        $sudahAda = DB::table('jadwal_konsultasi')
                            ->where('id_psikolog', $idPsikolog)
                            ->whereDate('tanggal_konsultasi', $tanggal->toDateString())
                            ->where('waktu_mulai', $mulai->format('H:i:s'))
                            ->exists();

                        if (! $sudahAda) {
                            DB::table('jadwal_konsultasi')->insert([
                                'id_admin' => $idAdmin,
                                'id_psikolog' => $idPsikolog,
                                'tanggal_konsultasi' => $tanggal->toDateString(),
                                'waktu_mulai' => $mulai->format('H:i:s'),
                                'waktu_selesai' => $mulai->copy()->addMinutes(50)->format('H:i:s'),
                                'kapasitas' => 1,
                                'status_jadwal' => 'tersedia',
                            ]);
                        }
                    }
                }
            }
            $tanggal->addDay();
        }
    }
}
