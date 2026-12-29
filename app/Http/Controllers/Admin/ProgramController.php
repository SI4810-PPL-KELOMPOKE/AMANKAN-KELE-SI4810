<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProgramPemberdayaan;
use App\Services\ProgramService;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    private const ROUTE_INDEX = 'admin.program.index';
    private const ROUTE_EDIT = 'admin.program.edit';

    /**
     * Tampilan A04 – Manajemen Program (Daftar Program)
     */

    public function index(Request $request, ProgramService $service)
    {
        $service->sinkronkanStatusOtomatis();

        return view('program.index', [
            'programs'  => $service->daftar($request),
            'bulanList' => $service->daftarBulan(),
        ] + $service->ringkasan());
    }

    /**
     * Tampilan A05 – Tambah Program
     */
    public function create()
    {
        $nextId = (int) ProgramPemberdayaan::max('id_program') + 1;
        $nextCode = 'PG-' . str_pad($nextId, 3, '0', STR_PAD_LEFT);

        return view('program.create', compact('nextCode'));
    }

    /**
     * Simpan Program Baru
     */

    public function store(Request $request, ProgramService $service)
    {
        $data = $service->validasi($request);

        $data['id_admin'] = auth('admin')->id() ?? auth()->id() ?? 1;
        $data['status_program'] = $service->tentukanStatus($request, $data);

        ProgramPemberdayaan::create($data);

        $service->sinkronkanStatusOtomatis();

        return redirect()->route(self::ROUTE_INDEX)
            ->with('success', 'Program pemberdayaan berhasil diterbitkan.');
    }

    /**
     * Tampilan Detail Program (Mendukung AJAX / Modal)
     */
    public function show(Request $request, $id, ProgramService $service)
    {
        $program = $service->cariDenganPendaftar($id);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'data'    => $service->detail($program)
                    + ['edit_url' => route(self::ROUTE_EDIT, $program->id_program)],
            ]);
        }

        return redirect()->route(self::ROUTE_EDIT, $id);
    }

    /**
     * Tampilan A06 – Edit Program & Kuota
     */
    public function edit($id, ProgramService $service)
    {
        $program = $service->cariDenganPendaftar($id);

        return view('program.edit', [
            'program'    => $program,
            'diterima'   => $program->diterima,
            'menunggu'   => $program->menunggu,
            'sisaTempat' => $service->sisaTempat($program),
        ]);
    }

    /**
     * Update Program & Kuota
     */

    public function update(Request $request, $id, ProgramService $service)
    {
        $program = ProgramPemberdayaan::findOrFail($id);

        $program->update($service->validasi($request, $program));

        $service->sinkronkanStatusOtomatis();

        return redirect()->route(self::ROUTE_INDEX)
            ->with('success', 'Perubahan program dan kuota berhasil disimpan.');
    }

    /**
     * Hapus Program
     * Program tidak dapat dihapus jika sudah memiliki pendaftar.
     */
    public function destroy($id)
    {
        $program = ProgramPemberdayaan::findOrFail($id);

        $pendaftarCount = $program->pendaftar()->count();

        if ($pendaftarCount > 0) {
            return redirect()->route(self::ROUTE_INDEX)
                ->with('error', "Program '{$program->nama_program}' tidak dapat dihapus karena sudah memiliki {$pendaftarCount} peserta pendaftar terdaftar.");
        }

        $nama = $program->nama_program;
        $program->delete();

        return redirect()->route(self::ROUTE_INDEX)
            ->with('success', "Program '{$nama}' berhasil dihapus.");
    }
}