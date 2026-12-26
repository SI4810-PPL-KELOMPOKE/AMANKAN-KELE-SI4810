@extends('layouts.admin')

@section('title', 'Daftar Lowongan')

@section('content')
@php
    $firstRow = $lowongans->first();
@endphp
<div class="p-9 flex flex-col gap-5">
    <!-- Breadcrumb & Header -->
    <div class="flex flex-col gap-1.5">
        <span class="text-[12px] text-brand-muted">Admin / Lowongan / Daftar lowongan</span>
        <h1 class="text-[30px] font-semibold text-brand-purple tracking-[-0.6px] leading-tight">Daftar lowongan</h1>
        <p class="text-[14px] text-brand-muted">
            {{ $totalLowongan }} lowongan · {{ $totalAktif }} aktif · {{ $totalDraf }} draf · {{ $totalDitutup }} ditutup
        </p>
    </div>

    <!-- Bar Kembali -->
    <a href="{{ route('admin.lowongan.index') }}"
       class="bg-white border border-brand-border rounded-[14px] px-4 py-3 text-[13px] font-semibold text-brand-dark hover:bg-brand-bg transition-colors">
        ← Dashboard lowongan
    </a>

    <!-- Panel Filter -->
    <form method="GET" action="{{ route('admin.lowongan.index') }}"
          class="bg-white border border-brand-border rounded-[20px] p-6 shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-3.5">
            <div class="flex flex-col gap-1.5">
                <label for="filterSearch" class="text-[12px] font-semibold text-brand-dark">Cari posisi / perusahaan</label>
                <input type="text" id="filterSearch" name="q" value="{{ request('q') }}"
                       placeholder="Cari lowongan..."
                       class="h-[42px] bg-white border border-brand-border rounded-[10px] px-3.5 text-[13px] text-brand-dark focus:outline-none focus:border-brand-purple">
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="filterKategori" class="text-[12px] font-semibold text-brand-dark">Kategori</label>
                <select id="filterKategori" name="kategori"
                        class="h-[42px] bg-white border border-brand-border rounded-[10px] px-3.5 text-[13px] text-brand-dark focus:outline-none focus:border-brand-purple cursor-pointer">
                    <option value="">Semua kategori</option>
                    @foreach($kategoriOptions as $kat)
                        <option value="{{ $kat }}" {{ request('kategori') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="filterStatus" class="text-[12px] font-semibold text-brand-dark">Status</label>
                <select id="filterStatus" name="status"
                        class="h-[42px] bg-white border border-brand-border rounded-[10px] px-3.5 text-[13px] text-brand-dark focus:outline-none focus:border-brand-purple cursor-pointer">
                    <option value="">Semua status</option>
                    <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="draf" {{ request('status') === 'draf' ? 'selected' : '' }}>Draf</option>
                    <option value="ditutup" {{ request('status') === 'ditutup' ? 'selected' : '' }}>Ditutup</option>
                </select>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="filterUrutkan" class="text-[12px] font-semibold text-brand-dark">Urutkan</label>
                <select id="filterUrutkan" name="urutkan"
                        class="h-[42px] bg-white border border-brand-border rounded-[10px] px-3.5 text-[13px] text-brand-dark focus:outline-none focus:border-brand-purple cursor-pointer">
                    <option value="terbaru" {{ request('urutkan', 'terbaru') === 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                    <option value="terlama" {{ request('urutkan') === 'terlama' ? 'selected' : '' }}>Terlama</option>
                    <option value="nama" {{ request('urutkan') === 'nama' ? 'selected' : '' }}>Nama A–Z</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
            <button type="submit"
                    class="h-[42px] bg-white border border-brand-border text-brand-dark text-[13px] font-semibold rounded-[10px] hover:bg-brand-bg transition-colors cursor-pointer text-left px-4">
                Terapkan filter
            </button>
            <a href="{{ route('admin.lowongan.create') }}"
               class="h-[42px] bg-brand-purple text-white text-[13px] font-semibold rounded-[10px] hover:opacity-90 transition-opacity flex items-center px-4">
                Tambah lowongan
            </a>
        </div>
    </form>

    <!-- Panel Tabel Lowongan -->
    <div class="bg-white border border-brand-border rounded-[20px] p-6 shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[680px] border-collapse text-left">
                <thead>
                    <tr class="bg-brand-purpleLight text-[12px] font-semibold text-brand-dark">
                        <th class="px-4 py-3 rounded-l-[10px]">Lowongan / perusahaan</th>
                        <th class="px-4 py-3">Kategori / lokasi</th>
                        <th class="px-4 py-3">Pelamar</th>
                        <th class="px-4 py-3 rounded-r-[10px]">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lowongans as $item)
                        <tr
                            class="border-b border-brand-border/60 cursor-pointer transition-colors {{ $loop->first ? 'bg-brand-purpleLight/25' : 'hover:bg-brand-bg/60' }}"
                            data-job-row
                            data-id="{{ $item->id_lowongan }}"
                            data-kode="{{ $item->kode_lowongan }}"
                            data-detail-url="{{ route('admin.lowongan.show', $item->id_lowongan) }}"
                            data-edit-url="{{ route('admin.lowongan.edit', $item->id_lowongan) }}"
                            data-pelamar-url="{{ route('admin.lowongan.pelamar', $item->id_lowongan) }}"
                        >
                            <td class="px-4 py-4 align-middle">
                                <span class="text-[13px] font-semibold text-brand-dark block">
                                    {{ $item->kode_lowongan }} · {{ $item->judul_lowongan }}
                                </span>
                                <span class="text-[12px] text-brand-muted">{{ $item->nama_perusahaan }}</span>
                            </td>
                            <td class="px-4 py-4 align-middle text-[13px] text-brand-dark">
                                {{ $item->kategori_pekerjaan }} · {{ $item->lokasi_ringkas }}
                            </td>
                            <td class="px-4 py-4 align-middle text-[13px] text-brand-dark">
                                {{ $item->pendaftaran_count }}
                            </td>
                            <td class="px-4 py-4 align-middle text-[13px] font-medium text-brand-dark">
                                {{ $item->status_label }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-10 text-center text-brand-muted text-[13px]">
                                Belum ada lowongan yang tercatat. Klik <strong>Tambah lowongan</strong> untuk membuat lowongan baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($lowongans->count() > 0)
            <div class="flex flex-wrap items-center justify-between gap-2 text-[12px] text-brand-muted pt-1">
                <span>
                    Menampilkan {{ $lowongans->count() }} dari {{ $lowongans->total() }} lowongan · Halaman {{ $lowongans->currentPage() }} dari {{ $lowongans->lastPage() }}
                </span>
                @if($lowongans->hasPages())
                    <div>{{ $lowongans->links() }}</div>
                @endif
            </div>
        @endif

        @if($firstRow)
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3 pt-1">
                <a id="btnSelectedDetail"
                   href="{{ route('admin.lowongan.show', $firstRow->id_lowongan) }}"
                   class="h-[42px] bg-white border border-brand-border text-brand-dark text-[13px] font-semibold rounded-[10px] hover:bg-brand-bg transition-colors flex items-center px-4">
                    Detail {{ $firstRow->kode_lowongan }}
                </a>
                <a id="btnSelectedEdit"
                   href="{{ route('admin.lowongan.edit', $firstRow->id_lowongan) }}"
                   class="h-[42px] bg-white border border-brand-border text-brand-dark text-[13px] font-semibold rounded-[10px] hover:bg-brand-bg transition-colors flex items-center px-4">
                    Edit {{ $firstRow->kode_lowongan }}
                </a>
                <a id="btnSelectedPelamar"
                   href="{{ route('admin.lowongan.pelamar', $firstRow->id_lowongan) }}"
                   class="h-[42px] bg-white border border-brand-border text-brand-dark text-[13px] font-semibold rounded-[10px] hover:bg-brand-bg transition-colors flex items-center px-4">
                    Pelamar {{ $firstRow->kode_lowongan }}
                </a>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const rows = document.querySelectorAll('[data-job-row]');
    const btnDetail = document.getElementById('btnSelectedDetail');
    const btnEdit = document.getElementById('btnSelectedEdit');
    const btnPelamar = document.getElementById('btnSelectedPelamar');

    rows.forEach(row => {
        row.addEventListener('click', function () {
            rows.forEach(r => r.classList.remove('bg-brand-purpleLight/25'));
            row.classList.add('bg-brand-purpleLight/25');

            const kode = row.dataset.kode;
            if (btnDetail) {
                btnDetail.href = row.dataset.detailUrl;
                btnDetail.textContent = 'Detail ' + kode;
            }
            if (btnEdit) {
                btnEdit.href = row.dataset.editUrl;
                btnEdit.textContent = 'Edit ' + kode;
            }
            if (btnPelamar) {
                btnPelamar.href = row.dataset.pelamarUrl;
                btnPelamar.textContent = 'Pelamar ' + kode;
            }
        });
    });
});
</script>
@endpush
