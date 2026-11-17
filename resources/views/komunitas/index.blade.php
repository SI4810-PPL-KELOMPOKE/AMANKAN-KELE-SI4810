@extends('layouts.admin')
@section('title', 'Manajemen Komunitas')
@section('content')

@vite([
        'resources/css/komunitas.css', 
        'resources/js/komunitas.js'
    ])

<!-- KONTEN HALAMAN -->
<div class="p-9 flex flex-col gap-[26px]">

    <!-- Judul -->
    <div class="flex flex-col gap-1.5">
        <span class="text-[12px] text-brand-muted">Admin / Komunitas</span>
        <h1 class="text-[30px] font-semibold text-brand-purple tracking-[-0.6px] leading-[1.25]">
            Komunitas
        </h1>
        <p class="text-[14px] text-brand-muted leading-[1.55]">
            Kelola ruang dukungan bersama, tanpa membuka identitas atau kontak anggota.
        </p>
    </div>

    <!-- METRIK -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <div class="bg-white border border-brand-border rounded-[20px] p-6 shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] transition-shadow hover:shadow-md flex flex-col gap-4">
            <h3 class="text-[19px] font-semibold text-brand-purple tracking-[-0.5px]">Komunitas aktif</h3>
            <div class="flex flex-col gap-1 leading-[1.55]">
                <span class="text-[12px] text-brand-muted">{{ now()->translatedFormat('F Y') }}</span>
                <span class="text-[14px] font-semibold text-brand-dark">
                    {{ $komunitas->where('status_komunitas', 'aktif')->count() }} ruang dukungan
                </span>
            </div>
        </div>

        <div class="bg-white border border-brand-border rounded-[20px] p-6 shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] transition-shadow hover:shadow-md flex flex-col gap-4">
            <h3 class="text-[19px] font-semibold text-brand-purple tracking-[-0.5px]">Permintaan menunggu</h3>
            <div class="flex flex-col gap-1 leading-[1.55]">
                <span class="text-[12px] text-brand-muted">Seluruh komunitas</span>
                <span class="text-[14px] font-semibold text-brand-dark">
                    {{ $komunitas->sum(fn($item) => $item->keanggotaan->where('status_keanggotaan', 'menunggu')->count()) }} permintaan anggota
                </span>
            </div>
        </div>

        <div class="bg-white border border-brand-border rounded-[20px] p-6 shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] transition-shadow hover:shadow-md flex flex-col gap-4">
            <h3 class="text-[19px] font-semibold text-brand-purple tracking-[-0.5px]">Keanggotaan</h3>
            <div class="flex flex-col gap-1 leading-[1.55]">
                <span class="text-[12px] text-brand-muted">Seluruh komunitas</span>
                <span class="text-[14px] font-semibold text-brand-dark">
                    {{ $komunitas->sum(fn($item) => $item->keanggotaan->where('status_keanggotaan', 'aktif')->count()) }} anggota aktif
                </span>
            </div>
        </div>
    </div>

    <!-- TABEL DAFTAR KOMUNITAS -->
    <div class="bg-white border border-brand-border rounded-[20px] p-6 shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">

        <h3 class="text-[19px] font-semibold text-brand-purple tracking-[-0.5px]">
            Daftar komunitas
        </h3>

        <!-- Tombol tambah dan ekspor -->
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('adminkomunitas.create') }}"
               class="inline-flex items-center gap-2 bg-brand-purple text-white text-[13px] font-semibold px-4 py-2.5 rounded-[10px] hover:opacity-90 transition-opacity">
                + Tambah komunitas
            </a>
            <button type="button" id="btnExportKomunitas"
                    class="inline-flex items-center gap-2 bg-brand-purple text-white text-[13px] font-semibold px-4 py-2.5 rounded-[10px] hover:opacity-90 transition-opacity">
                Ekspor ringkasan agregat
            </button>
        </div>

        <!-- Search dan filter -->
        <div class="flex flex-col md:flex-row items-center gap-3 w-full">

            <div class="relative flex-1 w-full">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                    <img src="{{ asset('assets/icons/search.svg') }}" class="w-[17px] h-[17px] opacity-60" alt="Cari">
                </div>
                <input
                    type="text"
                    id="searchKomunitasInput"
                    placeholder="Cari nama komunitas atau wilayah"
                    class="w-full h-[44px] pl-10 pr-3.5 bg-white border border-brand-border rounded-[10px] text-[14px] text-brand-dark placeholder:text-brand-muted focus:outline-none focus:border-brand-purple focus:ring-2 focus:ring-brand-purpleLight"
                >
            </div>

            <div class="relative w-full md:w-auto">
                <select id="filterWilayah"
                        class="w-full md:w-[180px] h-[44px] pl-3.5 pr-9 bg-white border border-brand-border rounded-[10px] text-[14px] text-brand-dark appearance-none cursor-pointer focus:outline-none focus:border-brand-purple focus:ring-2 focus:ring-brand-purpleLight">
                    <option value="all">Semua wilayah</option>
                    @foreach($komunitas->pluck('wilayah')->filter()->unique()->sort() as $w)
                        <option value="{{ $w }}">{{ $w }}</option>
                    @endforeach
                </select>
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                    <img src="{{ asset('assets/icons/chevron-down.svg') }}" class="w-3.5 h-3.5 opacity-60" alt="">
                </div>
            </div>

            <div class="relative w-full md:w-auto">
                <select id="filterStatus"
                        class="w-full md:w-[160px] h-[44px] pl-3.5 pr-9 bg-white border border-brand-border rounded-[10px] text-[14px] text-brand-dark appearance-none cursor-pointer focus:outline-none focus:border-brand-purple focus:ring-2 focus:ring-brand-purpleLight">
                    <option value="all">Semua status</option>
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Nonaktif</option>
                </select>
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                    <img src="{{ asset('assets/icons/chevron-down.svg') }}" class="w-3.5 h-3.5 opacity-60" alt="">
                </div>
            </div>
        </div>

        <!-- Tabel -->
        <div class="overflow-x-auto w-full">
            <table class="w-full min-w-[820px] border-collapse text-left">
                <thead>
                    <tr class="bg-brand-bg">
                        <th class="px-4 py-3 text-[12px] font-semibold text-brand-muted text-left rounded-l-[8px]">Nama / minat</th>
                        <th class="px-4 py-3 text-[12px] font-semibold text-brand-muted text-left">Wilayah</th>
                        <th class="px-4 py-3 text-[12px] font-semibold text-brand-muted text-left">Anggota</th>
                        <th class="px-4 py-3 text-[12px] font-semibold text-brand-muted text-left">Permintaan</th>
                        <th class="px-4 py-3 text-[12px] font-semibold text-brand-muted text-left">Status</th>
                        <th class="px-4 py-3 text-[12px] font-semibold text-brand-muted text-left rounded-r-[8px]">Aksi</th>
                    </tr>
                </thead>

                <tbody id="komunitasTableBody">
                    @forelse($komunitas as $item)
                        @php
                            $anggotaCount    = $item->keanggotaan->where('status_keanggotaan', 'aktif')->count();
                            $permintaanCount = $item->keanggotaan->where('status_keanggotaan', 'menunggu')->count();
                            $isAktif         = strtolower($item->status_komunitas) === 'aktif';
                        @endphp

                        <tr
                            class="border-b border-brand-border/60 hover:bg-brand-bg/60 transition-colors"
                            data-komunitas-row
                            data-id="{{ $item->id_komunitas }}"
                            data-nama="{{ $item->nama_komunitas }}"
                            data-wilayah="{{ $item->wilayah }}"
                            data-status="{{ strtolower($item->status_komunitas) }}"
                        >
                            <!-- Nama / minat -->
                            <td class="px-4 py-4 align-middle">
                                <div class="text-[13px] font-semibold text-brand-dark leading-[1.5]">
                                    {{ $item->nama_komunitas }}
                                </div>
                                <div class="text-[12px] text-brand-muted leading-[1.5]">
                                    {{ Str::limit($item->deskripsi, 30) ?: 'Komunitas perempuan' }}
                                </div>
                            </td>

                            <!-- Wilayah -->
                            <td class="px-4 py-4 align-middle text-[13px] text-brand-dark">{{ $item->wilayah }}</td>

                            <!-- Anggota -->
                            <td class="px-4 py-4 align-middle text-[13px] text-brand-dark">{{ $anggotaCount }}</td>

                            <!-- Permintaan -->
                            <td class="px-4 py-4 align-middle text-[13px] text-brand-dark whitespace-nowrap">
                                {{ $permintaanCount > 0 ? $permintaanCount . ' menunggu' : '0' }}
                            </td>

                            <!-- Status -->
                            <td class="px-4 py-4 align-middle">
                                @if($isAktif)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[12px] font-semibold bg-brand-greenLight text-brand-green">
                                        Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[12px] font-semibold bg-brand-draftLight text-brand-draft">
                                        {{ ucfirst($item->status_komunitas) }}
                                    </span>
                                @endif
                            </td>

                            <!-- Aksi -->
                            <td class="px-4 py-4 align-middle">
                                <div class="flex items-center gap-4 whitespace-nowrap">
                                    <a href="{{ route('adminkomunitas.edit', $item->id_komunitas) }}"
                                       class="text-[13px] font-semibold text-brand-purple hover:underline">
                                        Edit & Kelola anggota →
                                    </a>

                                    <form
                                        action="{{ route('adminkomunitas.destroy', $item->id_komunitas) }}"
                                        method="POST"
                                        class="m-0"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus komunitas {{ addslashes($item->nama_komunitas) }}?')"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-[13px] font-semibold text-[#9b4658] hover:underline">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-brand-muted text-[13px]">
                                Belum ada data komunitas.
                            </td>
                        </tr>
                    @endforelse

                    <tr id="emptyStateRow" style="display: none;">
                        <td colspan="6" class="text-center py-8 text-brand-muted text-[13px]">
                            Tidak ada komunitas yang sesuai dengan filter pencarian.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <p id="komunitasCounterText" class="text-[13px] text-brand-muted leading-[1.55]">
            Menampilkan {{ $komunitas->count() }} komunitas
        </p>
    </div>

    <!-- ATURAN PENGELOLAAN -->
    <div class="bg-white border border-brand-border rounded-[20px] p-6 shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">
        <h3 class="text-[19px] font-semibold text-brand-purple tracking-[-0.5px]">
            Aturan pengelolaan
        </h3>

        <div class="flex flex-col gap-3">
            <label class="flex items-start gap-2.5 cursor-pointer">
                <input type="checkbox" id="rule1" class="mt-0.5 w-4 h-4 accent-[#493653] cursor-pointer" checked>
                <span class="text-[13px] text-brand-dark leading-[1.55]">Keanggotaan memerlukan persetujuan admin.</span>
            </label>

            <label class="flex items-start gap-2.5 cursor-pointer">
                <input type="checkbox" id="rule2" class="mt-0.5 w-4 h-4 accent-[#493653] cursor-pointer" checked>
                <span class="text-[13px] text-brand-dark leading-[1.55]">Tidak membagikan cerita anggota di luar ruang.</span>
            </label>

            <label class="flex items-start gap-2.5 cursor-pointer">
                <input type="checkbox" id="rule3" class="mt-0.5 w-4 h-4 accent-[#493653] cursor-pointer" checked>
                <span class="text-[13px] text-brand-dark leading-[1.55]">Kontak anggota tidak tersedia untuk publik.</span>
            </label>
        </div>

        <p class="text-[13px] text-brand-muted leading-[1.55] pt-1 border-t border-brand-border/60">
            Pesan umum: “Ada pembaruan keanggotaan. Buka platform untuk melihat status.”
        </p>
    </div>

</div>
@endsection

{{-- Script pencarian & filter (mandiri, tidak butuh komunitas.js) --}}
@push('scripts')
<script>
(function () {
    const search  = document.getElementById('searchKomunitasInput');
    const wilayah = document.getElementById('filterWilayah');
    const status  = document.getElementById('filterStatus');
    const rows    = Array.from(document.querySelectorAll('[data-komunitas-row]'));
    const empty   = document.getElementById('emptyStateRow');
    const counter = document.getElementById('komunitasCounterText');

    function terapkanFilter() {
        const q  = search.value.trim().toLowerCase();
        const fw = wilayah.value.toLowerCase();
        const fs = status.value.toLowerCase();
        let tampil = 0;

        rows.forEach(function (row) {
            const nama = (row.dataset.nama || '').toLowerCase();
            const w    = (row.dataset.wilayah || '').toLowerCase();
            const s    = (row.dataset.status || '').toLowerCase();

            const cocok =
                (!q || nama.includes(q) || w.includes(q)) &&
                (fw === 'all' || w === fw) &&
                (fs === 'all' || s === fs);

            row.style.display = cocok ? '' : 'none';
            if (cocok) tampil++;
        });

        empty.style.display = (rows.length > 0 && tampil === 0) ? '' : 'none';
        counter.textContent = 'Menampilkan ' + tampil + ' komunitas';
    }

    search.addEventListener('input', terapkanFilter);
    wilayah.addEventListener('change', terapkanFilter);
    status.addEventListener('change', terapkanFilter);
})();
</script>
@endpush
