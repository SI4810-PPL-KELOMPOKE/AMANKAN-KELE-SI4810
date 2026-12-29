<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\BantuanDarurat;
use App\Models\LayananBantuan;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class InformasiLayananController extends Controller
{
    public function index(Request $request): View
    {
        return $this->daftar($request, false);
    }

    public function darurat(Request $request): View
    {
        return $this->daftar($request, true)->with('jenisAktif',
            BantuanDarurat::where('status_bantuan', 'aktif')->orderBy('nama_bantuan')->get()
        );
    }

    private function daftar(Request $request, bool $darurat): View
    {
        $kolom = $darurat ? ['provinsi', 'wilayah'] : ['kategori_layanan', 'wilayah', 'jam_operasional'];
        $aturan = array_fill_keys($kolom, 'nullable|string|max:100');
        if (!$darurat) {
            $aturan['cari'] = 'nullable|string|max:150';
        }
        $filter = $request->validate($aturan);
        $query = LayananBantuan::where('status_layanan', 'aktif')->orderBy('nama_layanan')->orderBy('id_layanan');
        if ($darurat) {
            $query->whereIn('kategori_layanan', ['Polisi', 'Kepolisian', 'Ambulans', 'Pemadam kebakaran', 'Damkar']);
        }
        if (isset($filter['cari'])) {
            $query->where('nama_layanan', 'like', '%'.$filter['cari'].'%');
        }

        // Wilayah disimpan sebagai metadata deskripsi oleh modul admin.
        $pilihan = array_fill_keys($kolom, []);
        $ukuran = $darurat ? 6 : 8;
        $halaman = LengthAwarePaginator::resolveCurrentPage();
        $offset = ($halaman - 1) * $ukuran;
        $hasil = [];
        $total = 0;
        foreach ($query->cursor() as $item) {
            $cocok = true;
            foreach ($kolom as $key) {
                $nilai = $item->$key;
                if ($nilai) {
                    $pilihan[$key][$nilai] = $nilai;
                }
                if (isset($filter[$key]) && $filter[$key] !== $nilai) {
                    $cocok = false;
                }
            }
            if (!$cocok) {
                continue;
            }
            $total++;
            if ($total > $offset && count($hasil) < $ukuran) {
                $hasil[] = $item;
            }
        }
        foreach ($kolom as $key) {
            sort($pilihan[$key], SORT_NATURAL | SORT_FLAG_CASE);
        }
        $daftar = new LengthAwarePaginator($hasil, $total, $ukuran, $halaman, [
            'path' => $request->url(), 'query' => $filter,
        ]);

        return view('user.layanan-bantuan.'.($darurat ? 'darurat' : 'index'), compact('daftar', 'pilihan'));
    }

    public function show(int $id): View
    {
        $layanan = LayananBantuan::where('status_layanan', 'aktif')->findOrFail($id);
        $terkait = LayananBantuan::where('status_layanan', 'aktif')->whereKeyNot($id)
            ->orderBy('id_layanan')->cursor()->first(fn ($item) => $item->wilayah === $layanan->wilayah);

        return view('user.layanan-bantuan.show', compact('layanan', 'terkait'));
    }
}
