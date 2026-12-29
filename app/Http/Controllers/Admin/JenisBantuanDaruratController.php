<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BantuanDarurat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class JenisBantuanDaruratController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->validate(['cari' => 'nullable|string|max:50', 'status' => 'nullable|in:aktif,nonaktif']);
        $jumlah = BantuanDarurat::selectRaw('status_bantuan, count(*) as jumlah')
            ->groupBy('status_bantuan')->pluck('jumlah', 'status_bantuan');
        $daftar = BantuanDarurat::orderBy('nama_bantuan')
            ->when(isset($filter['cari']), fn ($q) => $q->where('nama_bantuan', 'like', '%'.$filter['cari'].'%'))
            ->when(isset($filter['status']), fn ($q) => $q->where('status_bantuan', $filter['status']))
            ->paginate(10)->withQueryString();

        return view('admin.jenis-bantuan-darurat.index', compact('daftar', 'jumlah'));
    }

    public function create(): View
    {
        return view('admin.jenis-bantuan-darurat.form', ['jenis' => new BantuanDarurat]);
    }

    public function edit(BantuanDarurat $jenis): View
    {
        return view('admin.jenis-bantuan-darurat.form', compact('jenis'));
    }

    public function store(Request $request): RedirectResponse
    {
        return $this->simpan($request, new BantuanDarurat);
    }

    public function update(Request $request, BantuanDarurat $jenis): RedirectResponse
    {
        return $this->simpan($request, $jenis);
    }

    private function simpan(Request $request, BantuanDarurat $jenis): RedirectResponse
    {
        $data = $request->validate([
            'nama_bantuan' => ['required', 'string', 'max:50', Rule::unique('bantuan_darurat', 'nama_bantuan')->ignore($jenis)],
            'deskripsi' => 'nullable|string|max:1500',
            'nomor_darurat' => ['required', 'string', 'max:20', 'regex:'.BantuanDarurat::KONTAK_SIMULASI],
            'status_bantuan' => 'required|in:aktif,nonaktif',
        ], [
            'nama_bantuan.unique' => 'Nama jenis bantuan sudah digunakan.',
            'nomor_darurat.regex' => 'Gunakan kontak simulasi seperti DUMMY-AM-01 **01.',
            'required' => 'Kolom :attribute wajib diisi.',
            'max' => 'Kolom :attribute maksimal :max karakter.',
        ]);

        $jenis->fill($data);
        $jenis->id_admin = $request->user('admin')->getKey();
        $jenis->save();

        return to_route('admin.jenis-bantuan-darurat.index')->with('success', 'Jenis bantuan berhasil disimpan.');
    }

    public function destroy(Request $request, BantuanDarurat $jenis): RedirectResponse
    {
        $request->validate(['konfirmasi' => 'accepted']);

        return DB::transaction(function () use ($jenis) {
            $jenis = BantuanDarurat::lockForUpdate()->findOrFail($jenis->getKey());
            if (DB::table('pengajuan_darurat')->where('id_bantuan_darurat', $jenis->getKey())->exists()) {
                return back()->with('error', 'Jenis ini memiliki riwayat pengajuan. Ubah status menjadi nonaktif.');
            }

            $jenis->delete();

            return to_route('admin.jenis-bantuan-darurat.index')->with('success', 'Jenis bantuan berhasil dihapus.');
        });
    }
}
