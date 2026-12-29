<?php

namespace App\Http\Controllers\Psikolog;

use App\Http\Controllers\Controller;
use App\Services\DashboardPsikologService;
use Illuminate\Http\Request;

class DashboardPsikologController extends Controller
{
    /**
     * Dashboard utama psikolog.
     */
    public function index(
        Request $request,
        DashboardPsikologService $service
    ) {
        $psikolog = $service->getPsikolog();

        if (!$psikolog) {
            return redirect()->route('login');
        }

        $data = $service->getDashboardData(
            $psikolog,
            $request->query('tanggal')
        );

        return view('psikolog.dashboard-psikolog', $data);
    }

    /**
     * Mengonfirmasi permintaan konsultasi.
     */
    public function konfirmasiPermintaan(
        Request $request,
        $id,
        DashboardPsikologService $service
    ) {
        $psikolog = $service->getPsikolog();

        if (!$psikolog) {
            return redirect()->route('login');
        }

        $permintaan = $service->konfirmasiPermintaan(
            $id,
            $psikolog->id_psikolog
        );

        if (!$permintaan) {
            return redirect()->route('psikolog.dashboard')
                ->with('error', 'Permintaan konsultasi sudah diproses.');
        }

        $kode = 'P-' . str_pad(
            $permintaan->id_permintaan,
            4,
            '0',
            STR_PAD_LEFT
        );

        return redirect()->route('psikolog.dashboard')
            ->with('success', "Permintaan konsultasi {$kode} berhasil dikonfirmasi.");
    }

    /**
     * Menyimpan catatan klinis.
     */
    public function simpanCatatan(
        Request $request,
        DashboardPsikologService $service
    ) {
        $data = $request->validate([
            'id_permintaan' => 'required|integer',
            'isi_catatan' => 'required|string',
            'tindak_lanjut' => 'nullable|string',
            'action' => 'nullable|in:simpan,draft',
        ]);

        $psikolog = $service->getPsikolog();

        if (!$psikolog) {
            return redirect()->route('login');
        }

        $service->simpanCatatan(
            $data,
            $psikolog->id_psikolog
        );

        $pesan = ($data['action'] ?? 'simpan') === 'draft'
            ? 'Draf catatan sesi berhasil disimpan.'
            : 'Catatan sesi klinis berhasil disimpan secara resmi ke database.';

        return redirect()->route('psikolog.dashboard')
            ->with('success', $pesan);
    }

    /**
     * Menyimpan materi psikoedukasi.
     */
    public function simpanMateri(
        Request $request,
        DashboardPsikologService $service
    ) {
        $data = $request->validate([
            'judul_materi' => 'required|string|max:200',
            'isi_materi' => 'nullable|string',
            'kategori_materi' => 'required|string|max:50',
            'status_materi' => 'required|in:draft,terbit,arsip',
            'lampiran' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        $psikolog = $service->getPsikolog();

        if (!$psikolog) {
            return redirect()->route('login');
        }

        $service->simpanMateri(
            $data,
            $psikolog->id_psikolog
        );

        return redirect()->route('psikolog.dashboard')
            ->with(
                'success',
                'Materi psikoedukasi "' .
                $data['judul_materi'] .
                '" berhasil disimpan.'
            );
    }
}
