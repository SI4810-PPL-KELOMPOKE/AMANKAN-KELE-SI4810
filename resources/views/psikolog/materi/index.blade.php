@extends('layouts.psikolog-layout')

@section('title', 'Materi Psikoedukasi — Daftar')

@push('styles')
<style>
    {!! file_get_contents(resource_path('css/materi-psikoedukasi.css')) !!}
</style>
@endpush

@push('scripts')
<script>
    {!! file_get_contents(resource_path('js/materi-psikoedukasi.js')) !!}
</script>
@endpush

@section('content')
<div class="p-[36px] flex flex-col gap-[24px]">

    <!-- Pengantar Halaman (Sesuai P08) -->
    <div class="flex flex-col gap-[6px]">
        <p class="text-[12px] text-brand-muted leading-[1.5]">
            Psikolog / Materi psikoedukasi / P08
        </p>
        <h1 class="text-[30px] font-semibold text-brand-purple tracking-[-0.6px] leading-[1.25]">
            Materi psikoedukasi — daftar
        </h1>
        <p class="text-[14px] text-brand-muted leading-[1.55]">
            Kelola materi edukasi umum. Jangan gunakan data klinis sesi atau jurnal pengguna sebagai konten.
        </p>
    </div>

    <!-- Banner Hijau Pengingat Privasi (Sesuai P08) -->
    <div class="bg-brand-greenLight rounded-[14px] p-[18px] flex gap-[12px] items-start">
        <div class="w-[20px] h-[20px] shrink-0 mt-0.5">
            <img src="{{ asset('assets/icons/lock-keyhole.svg') }}" alt="" class="w-full h-full object-contain">
        </div>
        <div class="flex flex-col gap-[2px] leading-[1.55]">
            <h2 class="text-[13px] font-semibold text-brand-dark">
                Materi edukasi, bukan perawatan individual
            </h2>
            <p class="text-[13px] text-brand-muted">
                Konten membantu pemahaman umum dan latihan aman. Materi bukan diagnosis, bukan pengganti konsultasi, dan tidak memuat cerita pengguna.
            </p>
        </div>
    </div>

    <!-- Kartu Utama: Pustaka Materi (Sesuai P08) -->
    <div class="bg-white border border-brand-border rounded-[20px] p-[26px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-[18px]">

        <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.4px]">
            Pustaka materi
        </h2>

        <!-- Tombol + Tambah Materi -->
        <div>
            <a href="{{ route('psikolog.materi.create') }}"
               class="inline-flex items-center justify-center bg-brand-purple text-white text-[13px] font-semibold px-[18px] h-[40px] rounded-[12px] hover:opacity-90 transition-opacity">
                + Tambah materi
            </a>
        </div>

        <!-- Baris Filter: Cari Judul, Semua Kategori, Semua Status (Sesuai P08) -->
        <div class="flex flex-col md:flex-row gap-[12px] items-stretch">
            <!-- Input Pencarian -->
            <div class="relative flex-1">
                <img src="{{ asset('assets/icons/search.svg') }}" alt=""
                     class="w-[16px] h-[16px] absolute left-3.5 top-1/2 -translate-y-1/2 opacity-55 pointer-events-none">
                <input type="text"
                       id="materiSearchInput"
                       value="{{ $filterSearch }}"
                       placeholder="Cari judul materi"
                       class="materi-input w-full h-[42px] bg-white border border-brand-border rounded-[10px] pl-[38px] pr-[14px] text-[13px] text-brand-dark placeholder-brand-muted">
            </div>

            <!-- Dropdown Semua Kategori -->
            <div class="relative w-full md:w-[190px] shrink-0">
                <select id="materiFilterKategori"
                        class="materi-input w-full h-[42px] bg-white border border-brand-border rounded-[10px] px-[14px] pr-[34px] text-[13px] text-brand-dark appearance-none cursor-pointer">
                    <option value="">Semua kategori</option>
                    @foreach($kategoriList as $kat)
                        <option value="{{ strtolower($kat) }}" {{ strtolower($filterKategori) === strtolower($kat) ? 'selected' : '' }}>
                            {{ $kat }}
                        </option>
                    @endforeach
                </select>
                <img src="{{ asset('assets/icons/chevron-down.svg') }}" alt=""
                     class="w-[14px] h-[14px] absolute right-3.5 top-1/2 -translate-y-1/2 opacity-60 pointer-events-none">
            </div>

            <!-- Dropdown Semua Status -->
            <div class="relative w-full md:w-[165px] shrink-0">
                <select id="materiFilterStatus"
                        class="materi-input w-full h-[42px] bg-white border border-brand-border rounded-[10px] px-[14px] pr-[34px] text-[13px] text-brand-dark appearance-none cursor-pointer">
                    <option value="">Semua status</option>
                    <option value="terbit" {{ $filterStatus === 'terbit' ? 'selected' : '' }}>Terbit</option>
                    <option value="draft" {{ $filterStatus === 'draft' ? 'selected' : '' }}>Draf</option>
                    <option value="arsip" {{ $filterStatus === 'arsip' ? 'selected' : '' }}>Arsip</option>
                </select>
                <img src="{{ asset('assets/icons/chevron-down.svg') }}" alt=""
                     class="w-[14px] h-[14px] absolute right-3.5 top-1/2 -translate-y-1/2 opacity-60 pointer-events-none">
            </div>
        </div>

        <!-- Tabel Pustaka Materi (Sesuai P08) -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#f7f4f2] text-[12px] font-medium text-brand-muted">
                        <th class="py-[11px] px-[14px] rounded-l-[10px] w-[34%]">Judul / kategori</th>
                        <th class="py-[11px] px-[14px] w-[18%]">Lampiran</th>
                        <th class="py-[11px] px-[14px] w-[16%]">Diperbarui</th>
                        <th class="py-[11px] px-[14px] w-[11%]">Status</th>
                        <th class="py-[11px] px-[14px] rounded-r-[10px] w-[21%]">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-border text-[13px]">
                    @foreach($materis as $item)
                        @php
                            $pillMap = [
                                'terbit' => ['label' => 'Terbit', 'class' => 'materi-pill-terbit'],
                                'draft' => ['label' => 'Draf', 'class' => 'materi-pill-draft'],
                                'arsip' => ['label' => 'Arsip', 'class' => 'materi-pill-arsip'],
                            ];
                            $pill = $pillMap[$item->status_materi] ?? $pillMap['draft'];
                        @endphp
                        <tr class="materi-table-row materi-row-hover"
                            data-judul="{{ strtolower($item->judul_materi) }}"
                            data-kategori="{{ strtolower($item->kategori_materi) }}"
                            data-status="{{ strtolower($item->status_materi) }}">

                            <!-- Judul / Kategori -->
                            <td class="py-[16px] px-[14px] align-middle">
                                <div class="flex flex-col gap-[2px]">
                                    <a href="{{ route('psikolog.materi.show', $item->id_materi) }}"
                                       class="font-semibold text-brand-dark hover:text-brand-purple transition-colors">
                                        {{ $item->judul_materi }}
                                    </a>
                                    <span class="font-semibold text-brand-dark text-[13px]">
                                        {{ $item->kategori_materi }}
                                    </span>
                                </div>
                            </td>

                            <!-- Lampiran -->
                            <td class="py-[16px] px-[14px] align-middle text-brand-dark">
                                @if($item->lampiran)
                                    {{ $item->lampiran_tipe }} · {{ $item->lampiran_ukuran_display }}
                                @else
                                    <span class="text-brand-dark leading-snug">Belum ada<br>lampiran</span>
                                @endif
                            </td>

                            <!-- Diperbarui -->
                            <td class="py-[16px] px-[14px] align-middle text-brand-dark leading-snug">
                                <div>{{ $item->tanggal_display }}</div>
                                <div>{{ $item->jam_display }}</div>
                            </td>

                            <!-- Status -->
                            <td class="py-[16px] px-[14px] align-middle">
                                <span class="materi-pill {{ $pill['class'] }}">
                                    {{ $pill['label'] }}
                                </span>
                            </td>

                            <!-- Aksi (Sesuai P08: Lihat · Edit · Arsip/Publikasi · Hapus) -->
                            <td class="py-[16px] px-[14px] align-middle">
                                <div class="flex flex-wrap items-center gap-[5px] text-[13px] font-semibold text-brand-dark">
                                    <a href="{{ route('psikolog.materi.show', $item->id_materi) }}"
                                       class="hover:text-brand-purple hover:underline">Lihat</a>
                                    <span class="text-brand-muted">·</span>

                                    <a href="{{ route('psikolog.materi.edit', $item->id_materi) }}"
                                       class="hover:text-brand-purple hover:underline">Edit</a>
                                    <span class="text-brand-muted">·</span>

                                    @if($item->status_materi === 'terbit')
                                        <button type="button"
                                                onclick="openArchiveMateriModal(@js($item->judul_materi), @js($item->status_materi), @js(route('psikolog.materi.archive', $item->id_materi)))"
                                                class="hover:text-brand-purple hover:underline font-semibold">
                                            Arsip
                                        </button>
                                    @elseif($item->status_materi === 'draft')
                                        <a href="{{ route('psikolog.materi.edit', $item->id_materi) }}"
                                           class="hover:text-brand-purple hover:underline">Publikasi</a>
                                    @else
                                        <form action="{{ route('psikolog.materi.archive', $item->id_materi) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="hover:text-brand-purple hover:underline font-semibold">
                                                Pulihkan
                                            </button>
                                        </form>
                                    @endif
                                    <span class="text-brand-muted">·</span>

                                    <button type="button"
                                            onclick="openDeleteMateriModal(@js($item->judul_materi), @js($item->status_materi), @js(route('psikolog.materi.destroy', $item->id_materi)))"
                                            class="hover:text-[#8c3b4a] hover:underline font-semibold">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach

                    <!-- Baris Pencarian Kosong -->
                    <tr id="materiEmptyRow" class="{{ $materis->isEmpty() ? '' : 'hidden' }}">
                        <td colspan="5" class="py-[24px] px-[14px] text-center text-[13px] text-brand-muted">
                            Tidak ada materi psikoedukasi yang cocok dengan filter pencarian.
                            <button type="button" onclick="resetMateriFilter()" class="ml-1 font-semibold text-brand-purple hover:underline">
                                Hapus filter →
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Catatan Kaki Tabel (Sesuai P08) -->
        <p class="text-[12px] text-brand-muted pt-1">
            <span id="materiCountLabel">{{ $materis->count() }} materi</span> · Penulis: {{ $psikolog->nama_psikolog ?? 'Dina Prameswari, M.Psi.' }} · Data contoh
        </p>
    </div>

    <!-- Baris 2 Kartu Sorotan: Materi Terbit & Draf Perlu Dilengkapi (Sesuai P08) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-[20px] items-start">

        <!-- Kartu Kiri: Materi Terbit -->
        <div class="materi-card-hover bg-white border border-brand-border rounded-[20px] p-[24px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-[12px]">
            <h3 class="text-[19px] font-semibold text-brand-purple tracking-[-0.4px]">
                Materi terbit
            </h3>

            @if($materiTerbitUnggulan)
                <div class="flex flex-col gap-[4px]">
                    <span class="text-[12px] text-brand-muted">
                        {{ $materiTerbitUnggulan->judul_materi }}
                    </span>
                    <span class="text-[14px] font-semibold text-brand-dark">
                        {{ $materiTerbitUnggulan->kategori_materi }}
                        @if($materiTerbitUnggulan->lampiran)
                            · {{ $materiTerbitUnggulan->lampiran_tipe }} {{ $materiTerbitUnggulan->lampiran_ukuran_display }}
                        @endif
                    </span>
                </div>

                <p class="text-[13px] text-brand-dark leading-[1.6]">
                    {{ $materiTerbitUnggulan->ringkasan_display }}
                </p>

                <div class="flex flex-wrap items-center gap-[10px] pt-2">
                    <a href="{{ route('psikolog.materi.show', $materiTerbitUnggulan->id_materi) }}"
                       class="bg-brand-purple text-white text-[13px] font-semibold px-[18px] h-[40px] rounded-[12px] inline-flex items-center justify-center hover:opacity-90 transition-opacity">
                        Lihat / preview
                    </a>
                    <a href="{{ route('psikolog.materi.edit', $materiTerbitUnggulan->id_materi) }}"
                       class="bg-white border border-brand-border text-brand-dark text-[13px] font-semibold px-[16px] h-[40px] rounded-[12px] inline-flex items-center justify-center hover:bg-brand-bg transition-colors">
                        Edit materi
                    </a>
                    <button type="button"
                            onclick="openArchiveMateriModal(@js($materiTerbitUnggulan->judul_materi), @js($materiTerbitUnggulan->status_materi), @js(route('psikolog.materi.archive', $materiTerbitUnggulan->id_materi)))"
                            class="bg-white border border-brand-border text-brand-dark text-[13px] font-semibold px-[16px] h-[40px] rounded-[12px] inline-flex items-center justify-center hover:bg-brand-bg transition-colors">
                        Arsipkan
                    </button>
                </div>
            @else
                <p class="text-[13px] text-brand-muted leading-[1.6]">
                    Belum ada materi berstatus Terbit saat ini. Publikasikan salah satu draf materi agar dapat dibaca oleh pengguna.
                </p>
            @endif
        </div>

        <!-- Kartu Kanan: Draf Perlu Dilengkapi -->
        <div class="materi-card-hover bg-white border border-brand-border rounded-[20px] p-[24px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-[12px]">
            <h3 class="text-[19px] font-semibold text-brand-purple tracking-[-0.4px]">
                Draf perlu dilengkapi
            </h3>

            @if($materiDraftUnggulan)
                <div class="flex flex-col gap-[4px]">
                    <span class="text-[12px] text-brand-muted">
                        {{ $materiDraftUnggulan->judul_materi }}
                    </span>
                    <span class="text-[14px] font-semibold text-brand-dark">
                        Draf · {{ $materiDraftUnggulan->lampiran ? ($materiDraftUnggulan->lampiran_tipe . ' ' . $materiDraftUnggulan->lampiran_ukuran_display) : 'Belum ada lampiran' }}
                    </span>
                </div>

                <p class="text-[13px] text-brand-dark leading-[1.6]">
                    Tambahkan lampiran yang sesuai, periksa latihan dan batas keselamatan, lalu konfirmasi audience sebelum publikasi.
                </p>

                <label class="flex items-center gap-[10px] cursor-pointer select-none pt-1">
                    <input type="checkbox"
                           id="checkLampiranSiapP08"
                           {{ $materiDraftUnggulan->lampiran ? 'checked' : '' }}
                           class="w-[16px] h-[16px] rounded accent-[#493653] border-brand-border cursor-pointer">
                    <span class="text-[13px] text-brand-dark">
                        Lampiran siap untuk publikasi
                    </span>
                </label>

                <div class="flex flex-wrap items-center gap-[10px] pt-1">
                    <a href="{{ route('psikolog.materi.edit', $materiDraftUnggulan->id_materi) }}"
                       class="bg-brand-purple text-white text-[13px] font-semibold px-[18px] h-[40px] rounded-[12px] inline-flex items-center justify-center hover:opacity-90 transition-opacity">
                        Edit draf
                    </a>

                    <form action="{{ route('psikolog.materi.publish', $materiDraftUnggulan->id_materi) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit"
                                id="btnQuickPublikasiP08"
                                class="bg-white border border-brand-border text-brand-dark text-[13px] font-semibold px-[16px] h-[40px] rounded-[12px] inline-flex items-center justify-center hover:bg-brand-bg transition-colors">
                            Publikasi
                        </button>
                    </form>
                </div>

                <p id="noteQuickPublikasiP08" class="text-[12px] text-brand-muted">
                    Publikasi belum tersedia sebelum isian dan lampiran lengkap.
                </p>
            @else
                <p class="text-[13px] text-brand-muted leading-[1.6]">
                    Tidak ada draf yang menunggu kelengkapan saat ini. Gunakan tombol <strong>+ Tambah materi</strong> untuk membuat materi baru.
                </p>
            @endif
        </div>

    </div>

</div>

<!-- Modal Konfirmasi Hapus Materi (Sesuai P08 — Hapus draf materi?) -->
<div id="modalDeleteMateri" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#342c38]/35 backdrop-blur-[1px] p-4">
    <div class="bg-white border border-brand-border rounded-[20px] shadow-2xl w-full max-w-[490px] p-[26px] flex flex-col gap-[16px]">
        <div class="flex items-center justify-between gap-3">
            <div class="flex items-center gap-[10px]">
                <svg class="w-[20px] h-[20px] text-brand-purple shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
                <h3 id="deleteMateriTitle" class="text-[19px] font-semibold text-brand-purple tracking-[-0.4px]">
                    Hapus draf materi?
                </h3>
            </div>
            <button type="button" onclick="closeDeleteMateriModal()" class="text-brand-muted hover:text-brand-dark text-xl leading-none">
                ×
            </button>
        </div>

        <p id="deleteMateriDesc" class="text-[13px] text-brand-dark leading-[1.6]">
            Draf "Latihan pernapasan sederhana" akan dihapus dari daftar. Materi ini belum terbit dan tidak terlihat oleh pengguna. Tindakan ini memerlukan konfirmasi.
        </p>

        <form id="formDeleteMateri" method="POST" action="" class="flex items-center justify-end gap-[10px] pt-2">
            @csrf
            @method('DELETE')
            <button type="button" onclick="closeDeleteMateriModal()"
                    class="px-[18px] h-[40px] rounded-[12px] border border-brand-border bg-white text-[13px] font-semibold text-brand-dark hover:bg-brand-bg transition-colors">
                Batal
            </button>
            <button type="submit" id="deleteMateriConfirmBtn"
                    class="btn-danger-burgundy px-[18px] h-[40px] rounded-[12px] text-[13px] font-semibold">
                Ya, hapus draf
            </button>
        </form>
    </div>
</div>

<!-- Modal Konfirmasi Arsipkan Materi (Sesuai P09 — Arsipkan materi ini?) -->
<div id="modalArchiveMateri" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#342c38]/35 backdrop-blur-[1px] p-4">
    <div class="bg-white border border-brand-border rounded-[20px] shadow-2xl w-full max-w-[490px] p-[26px] flex flex-col gap-[16px]">
        <div class="flex items-center justify-between gap-3">
            <div class="flex items-center gap-[10px]">
                <img src="{{ asset('assets/icons/shield-check.svg') }}" alt="" class="w-[20px] h-[20px] shrink-0">
                <h3 class="text-[19px] font-semibold text-brand-purple tracking-[-0.4px]">
                    Arsipkan materi ini?
                </h3>
            </div>
            <button type="button" onclick="closeArchiveMateriModal()" class="text-brand-muted hover:text-brand-dark text-xl leading-none">
                ×
            </button>
        </div>

        <p id="archiveMateriDesc" class="text-[13px] text-brand-dark leading-[1.6]">
            Mengenali emosi sehari-hari tidak lagi ditampilkan di pustaka pengguna setelah diarsipkan. Materi tetap tersimpan untuk pengelolaan. Status saat ini masih Terbit.
        </p>

        <form id="formArchiveMateri" method="POST" action="" class="flex items-center justify-end gap-[10px] pt-2">
            @csrf
            <button type="button" onclick="closeArchiveMateriModal()"
                    class="px-[18px] h-[40px] rounded-[12px] border border-brand-border bg-white text-[13px] font-semibold text-brand-dark hover:bg-brand-bg transition-colors">
                Batal
            </button>
            <button type="submit"
                    class="px-[18px] h-[40px] rounded-[12px] bg-brand-purple text-white text-[13px] font-semibold hover:opacity-90 transition-opacity">
                Ya, arsipkan
            </button>
        </form>
    </div>
</div>
@endsection

