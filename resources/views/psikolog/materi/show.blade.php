@extends('layouts.psikolog-layout')

@section('title', 'Materi — Lihat / Preview')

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
@php
    $pillMap = [
        'terbit' => ['label' => 'Terbit', 'class' => 'materi-pill-terbit'],
        'draft' => ['label' => 'Draf', 'class' => 'materi-pill-draft'],
        'arsip' => ['label' => 'Arsip', 'class' => 'materi-pill-arsip'],
    ];
    $pill = $pillMap[$materi->status_materi] ?? $pillMap['draft'];

    // Parse isi_materi ke dalam blok terstruktur seperti pada P09
    $blocks = preg_split("/\r\n\r\n|\n\n/", trim((string) $materi->isi_materi));
@endphp

<div class="p-[36px] flex flex-col gap-[24px]">

    <!-- Pengantar Halaman (Sesuai P09) -->
    <div class="flex flex-col gap-[6px]">
        <p class="text-[12px] text-brand-muted leading-[1.5]">
            Psikolog / Materi psikoedukasi / P09
        </p>
        <h1 class="text-[30px] font-semibold text-brand-purple tracking-[-0.6px] leading-[1.25]">
            Materi — lihat / preview
        </h1>
        <p class="text-[14px] text-brand-muted leading-[1.55]">
            Pratinjau materi yang terlihat oleh pengguna · Konten edukasi umum.
        </p>
    </div>

    <!-- Layout 2 Kolom (Sesuai P09) -->
    <div class="flex flex-col lg:flex-row gap-[24px] items-start">

        <!-- Kolom Kiri: Konten Materi Lengkap -->
        <div class="flex-1 min-w-0 w-full">
            <article class="bg-white border border-brand-border rounded-[20px] p-[28px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-[16px]">

                <h2 class="text-[20px] font-semibold text-brand-purple tracking-[-0.4px]">
                    {{ $materi->judul_materi }}
                </h2>

                <div>
                    <span class="materi-pill {{ $pill['class'] }}">
                        {{ $pill['label'] }}
                    </span>
                </div>

                <p class="text-[13px] text-brand-muted">
                    {{ $materi->kategori_materi }} · {{ $psikolog->nama_psikolog ?? 'Dina Prameswari, M.Psi.' }} · {{ $materi->tanggal_lengkap_display }}
                </p>

                <!-- Render Blok Konten Terstruktur (Mendukung Format Langkah Bernomor P09 maupun Paragraf Umum) -->
                <div class="flex flex-col gap-[16px] pt-1">
                    @foreach($blocks as $idx => $rawBlock)
                        @php
                            $lines = array_values(array_filter(array_map('trim', preg_split("/\r\n|\n/", $rawBlock))));
                        @endphp
                        @if(count($lines) > 0 && str_starts_with($lines[0], '### '))
                            <div class="border-t border-brand-border pt-[16px] flex flex-col gap-[6px]">
                                <span class="text-[12px] text-brand-muted">
                                    {{ substr($lines[0], 4) }}
                                </span>
                                @foreach(array_slice($lines, 1) as $subLine)
                                    @if(str_starts_with($subLine, '**') && str_ends_with($subLine, '**'))
                                        <p class="text-[14px] font-semibold text-brand-dark leading-[1.55]">
                                            {{ trim($subLine, '*') }}
                                        </p>
                                    @else
                                        <p class="text-[14px] text-brand-dark leading-[1.65]">
                                            {{ $subLine }}
                                        </p>
                                    @endif
                                @endforeach
                            </div>
                        @elseif($idx === 0 && count($lines) === 1 && strlen($lines[0]) < 110)
                            <p class="text-[15px] font-semibold text-brand-dark leading-[1.5]">
                                {{ $lines[0] }}
                            </p>
                        @else
                            <p class="text-[14px] text-brand-dark leading-[1.68]">
                                {{ implode(' ', $lines) }}
                            </p>
                        @endif
                    @endforeach
                </div>

            </article>
        </div>

        <!-- Kolom Kanan: Informasi Publikasi, Bukan Diagnosis, & Privasi Latihan (Sesuai P09) -->
        <div class="w-full lg:w-[340px] shrink-0 flex flex-col gap-[18px]">

            <!-- Kartu 1: Informasi Publikasi -->
            <div class="bg-white border border-brand-border rounded-[20px] p-[24px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-[14px]">
                <h3 class="text-[19px] font-semibold text-brand-purple tracking-[-0.4px]">
                    Informasi publikasi
                </h3>

                <div class="flex flex-col gap-[2px]">
                    <span class="text-[12px] text-brand-muted">Status</span>
                    <span class="text-[14px] font-semibold text-brand-dark">{{ $pill['label'] }}</span>
                </div>

                <div class="flex flex-col gap-[2px]">
                    <span class="text-[12px] text-brand-muted">Audience</span>
                    <span class="text-[14px] font-semibold text-brand-dark">{{ $materi->audience_display }}</span>
                </div>

                <div class="flex flex-col gap-[2px]">
                    <span class="text-[12px] text-brand-muted">Lampiran</span>
                    @if($materi->lampiran)
                        <span class="text-[14px] font-semibold text-brand-dark break-all">
                            {{ $materi->lampiran_nama }} · {{ $materi->lampiran_tipe }} · {{ $materi->lampiran_ukuran_display }}
                        </span>
                    @else
                        <span class="text-[14px] font-semibold text-brand-muted">
                            Belum ada lampiran
                        </span>
                    @endif
                </div>

                <div class="flex flex-col gap-[2px]">
                    <span class="text-[12px] text-brand-muted">Diperbarui</span>
                    <span class="text-[14px] font-semibold text-brand-dark">
                        {{ $materi->tanggal_display }} · {{ $materi->jam_display }}
                    </span>
                </div>

                <!-- Tombol Aksi Informasi Publikasi (Sesuai P09) -->
                <div class="flex flex-wrap items-center gap-[8px] pt-2">
                    @if($materi->lampiran)
                        @if($materi->lampiran_url)
                            <a href="{{ $materi->lampiran_url }}" target="_blank" rel="noopener"
                               class="bg-brand-purple text-white text-[13px] font-semibold px-[16px] h-[40px] rounded-[12px] inline-flex items-center justify-center hover:opacity-90 transition-opacity">
                                Buka {{ $materi->lampiran_tipe }}
                            </a>
                        @else
                            <button type="button" onclick="openSamplePdfModal()"
                                    class="bg-brand-purple text-white text-[13px] font-semibold px-[16px] h-[40px] rounded-[12px] inline-flex items-center justify-center hover:opacity-90 transition-opacity">
                                Buka {{ $materi->lampiran_tipe }}
                            </button>
                        @endif
                    @endif

                    <a href="{{ route('psikolog.materi.edit', $materi->id_materi) }}"
                       class="bg-white border border-brand-border text-brand-dark text-[13px] font-semibold px-[16px] h-[40px] rounded-[12px] inline-flex items-center justify-center hover:bg-brand-bg transition-colors">
                        Edit materi
                    </a>

                    @if($materi->status_materi === 'terbit')
                        <button type="button"
                                onclick="openArchiveMateriModal(@js($materi->judul_materi), @js($materi->status_materi), @js(route('psikolog.materi.archive', $materi->id_materi)))"
                                class="bg-white border border-brand-border text-brand-dark text-[13px] font-semibold px-[16px] h-[40px] rounded-[12px] inline-flex items-center justify-center hover:bg-brand-bg transition-colors">
                            Arsipkan
                        </button>
                    @else
                        <a href="{{ route('psikolog.materi.index') }}"
                           class="bg-white border border-brand-border text-brand-dark text-[13px] font-semibold px-[16px] h-[40px] rounded-[12px] inline-flex items-center justify-center hover:bg-brand-bg transition-colors">
                            Kembali ke daftar
                        </a>
                    @endif
                </div>
            </div>

            <!-- Kartu 2: Bukan Diagnosis atau Perawatan Individual (Kotak Hijau Sesuai P09) -->
            <div class="bg-brand-greenLight rounded-[16px] p-[20px] flex gap-[12px] items-start">
                <div class="w-[20px] h-[20px] shrink-0 mt-0.5">
                    <img src="{{ asset('assets/icons/lock-keyhole.svg') }}" alt="" class="w-full h-full object-contain">
                </div>
                <div class="flex flex-col gap-[4px] leading-[1.55]">
                    <h4 class="text-[13px] font-semibold text-brand-dark">
                        Bukan diagnosis atau perawatan individual
                    </h4>
                    <p class="text-[12px] text-brand-muted">
                        Materi ini tidak menggantikan pendampingan profesional. Jika membutuhkan dukungan, pilih layanan yang sesuai. Jangan memaksakan latihan yang membuat tidak nyaman.
                    </p>
                </div>
            </div>

            <!-- Kartu 3: Privasi Latihan (Sesuai P09) -->
            <div class="bg-white border border-brand-border rounded-[20px] p-[22px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-[8px]">
                <h4 class="text-[17px] font-semibold text-brand-purple tracking-[-0.3px]">
                    Privasi latihan
                </h4>
                <p class="text-[12px] text-brand-dark leading-[1.6]">
                    Jawaban latihan tetap milik pengguna. Tidak ada permintaan jurnal, identitas laporan, atau data klinis melalui materi ini.
                </p>
            </div>

        </div>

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
            {{ $materi->judul_materi }} tidak lagi ditampilkan di pustaka pengguna setelah diarsipkan. Materi tetap tersimpan untuk pengelolaan. Status saat ini masih {{ $pill['label'] }}.
        </p>

        <form id="formArchiveMateri" method="POST" action="{{ route('psikolog.materi.archive', $materi->id_materi) }}" class="flex items-center justify-end gap-[10px] pt-2">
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

<!-- Modal Pratinjau Berkas Contoh (Apabila lampiran berasal dari data seeder contoh) -->
<div id="modalSamplePdf" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#342c38]/35 backdrop-blur-[1px] p-4">
    <div class="bg-white border border-brand-border rounded-[20px] shadow-2xl w-full max-w-[520px] p-[26px] flex flex-col gap-[14px]">
        <div class="flex items-center justify-between">
            <span class="text-[16px] font-semibold text-brand-purple">
                Pratinjau Lampiran · {{ $materi->lampiran_nama }}
            </span>
            <button type="button" onclick="closeSamplePdfModal()" class="text-brand-muted hover:text-brand-dark text-xl leading-none">
                ×
            </button>
        </div>
        <div class="bg-brand-bg border border-brand-border rounded-[12px] p-[18px] flex flex-col gap-[8px] text-[13px] text-brand-dark leading-[1.6]">
            <span class="font-semibold text-brand-purple">{{ $materi->judul_materi }} ({{ $materi->lampiran_tipe }} · {{ $materi->lampiran_ukuran_display }})</span>
            <p>{{ $materi->ringkasan_display }}</p>
            <p class="text-[12px] text-brand-muted">
                Ini adalah berkas lampiran data contoh pada seeder. Jika Anda mengunggah berkas PDF/JPG/PNG nyata di menu Edit Materi, tombol ini akan langsung membuka berkas asli tersebut di tab baru.
            </p>
        </div>
        <div class="flex justify-end">
            <button type="button" onclick="closeSamplePdfModal()"
                    class="px-[18px] h-[38px] rounded-[10px] bg-brand-purple text-white text-[13px] font-semibold">
                Tutup
            </button>
        </div>
    </div>
</div>
@endsection

