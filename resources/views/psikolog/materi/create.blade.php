@extends('layouts.psikolog-layout')

@section('title', 'Materi — Tambah')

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
    $defaultJudul = old('judul_materi', '');
    $defaultKategori = old('kategori_materi', 'Relasi & komunikasi');
    $defaultRingkasan = old('ringkasan_materi', '');
    $defaultIsi = old('isi_materi', '');
    $defaultAudience = old('audience', 'Pengguna AMANKAN');
@endphp

<div class="p-[36px] flex flex-col gap-[24px]">

    <!-- Pengantar Halaman (Sesuai P10) -->
    <div class="flex flex-col gap-[6px]">
        <p class="text-[12px] text-brand-muted leading-[1.5]">
            Psikolog / Materi psikoedukasi / P10
        </p>
        <h1 class="text-[30px] font-semibold text-brand-purple tracking-[-0.6px] leading-[1.25]">
            Materi — tambah
        </h1>
        <p class="text-[14px] text-brand-muted leading-[1.55]">
            Buat materi edukasi umum, tinjau pratinjau, lalu simpan sebagai draf.
        </p>
    </div>

    <!-- Banner Hijau Pengingat Privasi (Sesuai P10) -->
    <div class="bg-brand-greenLight rounded-[14px] p-[18px] flex gap-[12px] items-start">
        <div class="w-[20px] h-[20px] shrink-0 mt-0.5">
            <img src="{{ asset('assets/icons/lock-keyhole.svg') }}" alt="" class="w-full h-full object-contain">
        </div>
        <div class="flex flex-col gap-[2px] leading-[1.55]">
            <h2 class="text-[13px] font-semibold text-brand-dark">
                Tidak menggunakan data klinis pengguna
            </h2>
            <p class="text-[13px] text-brand-muted">
                Gunakan contoh umum. Jangan menyalin catatan konsultasi, jurnal, identitas, atau cerita pengguna ke materi edukasi.
            </p>
        </div>
    </div>

    <!-- Formulir Tambah Materi (Layout 2 Kolom Sesuai P10) -->
    <form id="formTambahMateri"
          action="{{ route('psikolog.materi.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="flex flex-col lg:flex-row gap-[24px] items-start">
        @csrf

        <!-- Kolom Kiri: Isi Materi Baru -->
        <div class="flex-1 min-w-0 w-full bg-white border border-brand-border rounded-[20px] p-[26px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-[18px]">
            <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.4px]">
                Isi materi baru
            </h2>

            <!-- Judul · wajib -->
            <div class="flex flex-col gap-[6px]">
                <label for="inputJudulMateri" class="text-[12px] font-semibold text-brand-dark">
                    Judul · wajib
                </label>
                <input type="text"
                       id="inputJudulMateri"
                       name="judul_materi"
                       required
                       value="{{ $defaultJudul }}"
                       placeholder="Menyampaikan kebutuhan dengan batas sehat"
                       class="materi-input w-full h-[44px] bg-white border border-brand-border rounded-[10px] px-[14px] text-[14px] text-brand-dark placeholder-brand-muted">
            </div>

            <!-- Kategori · wajib -->
            <div class="flex flex-col gap-[6px]">
                <label for="inputKategoriMateri" class="text-[12px] font-semibold text-brand-dark">
                    Kategori · wajib
                </label>
                <div class="relative">
                    <select id="inputKategoriMateri"
                            name="kategori_materi"
                            required
                            class="materi-input w-full h-[44px] bg-white border border-brand-border rounded-[10px] px-[14px] pr-[36px] text-[14px] text-brand-dark appearance-none cursor-pointer">
                        @foreach($kategoriList as $kat)
                            <option value="{{ $kat }}" {{ $defaultKategori === $kat ? 'selected' : '' }}>
                                {{ $kat }}
                            </option>
                        @endforeach
                    </select>
                    <img src="{{ asset('assets/icons/chevron-down.svg') }}" alt=""
                         class="w-[15px] h-[15px] absolute right-3.5 top-1/2 -translate-y-1/2 opacity-60 pointer-events-none">
                </div>
            </div>

            <!-- Ringkasan singkat · wajib -->
            <div class="flex flex-col gap-[6px]">
                <label for="inputRingkasanMateri" class="text-[12px] font-semibold text-brand-dark">
                    Ringkasan singkat · wajib
                </label>
                <textarea id="inputRingkasanMateri"
                          name="ringkasan_materi"
                          rows="3"
                          required
                          placeholder="Mengenali kebutuhan dan berlatih menyampaikannya dengan kalimat yang menghargai diri serta orang lain."
                          class="materi-input w-full bg-white border border-brand-border rounded-[10px] px-[14px] py-[12px] text-[14px] text-brand-dark placeholder-brand-muted leading-[1.6]">{{ $defaultRingkasan }}</textarea>
            </div>

            <!-- Isi materi · wajib -->
            <div class="flex flex-col gap-[6px]">
                <label for="inputIsiMateri" class="text-[12px] font-semibold text-brand-dark">
                    Isi materi · wajib
                </label>
                <textarea id="inputIsiMateri"
                          name="isi_materi"
                          rows="7"
                          required
                          placeholder="Batas sehat membantu kita menyampaikan hal yang terasa nyaman dan tidak nyaman. Mulai dengan mengenali satu kebutuhan, misalnya istirahat atau waktu untuk berpikir.&#10;&#10;Coba kalimat: &quot;Aku butuh waktu untuk mempertimbangkan sebelum menjawab.&quot; Kamu boleh memilih respons yang paling aman untuk situasimu.&#10;&#10;Latihan: pikirkan satu kebutuhan sehari-hari. Susun satu kalimat sederhana. Tidak perlu membagikan jawaban. Hentikan latihan jika membuatmu tidak nyaman. Materi bukan pengganti konsultasi individual."
                          class="materi-input w-full bg-white border border-brand-border rounded-[10px] px-[14px] py-[12px] text-[14px] text-brand-dark placeholder-brand-muted leading-[1.65]">{{ $defaultIsi }}</textarea>
            </div>

            <!-- Lampiran · PDF, JPG, PNG · maksimal 10 MB (Sesuai P10) -->
            <div class="flex flex-col gap-[8px]">
                <span class="text-[12px] font-semibold text-brand-dark">
                    Lampiran · PDF, JPG, PNG · maksimal 10 MB
                </span>

                <div id="materiDropzone" class="materi-dropzone p-[24px] flex flex-col gap-[10px]">
                    <div class="flex justify-center">
                        <img src="{{ asset('assets/icons/upload-cloud.svg') }}" alt="" class="w-[22px] h-[22px] opacity-75">
                    </div>

                    <p id="lampiranChosenLabel" class="text-[13px] font-semibold text-brand-dark">
                        Pilih berkas atau tarik ke sini
                    </p>

                    <div class="flex justify-center pt-1">
                        <label for="inputLampiranMateri"
                               class="px-[16px] py-[8px] rounded-[10px] border border-brand-border bg-white text-[13px] font-semibold text-brand-dark hover:bg-brand-bg cursor-pointer transition-colors">
                            Pilih berkas
                        </label>
                        <input type="file"
                               id="inputLampiranMateri"
                               name="lampiran"
                               accept=".pdf,.jpg,.jpeg,.png"
                               class="hidden">
                    </div>
                </div>

                <!-- Kotak Peringatan Validasi Berkas > 10 MB (Sesuai P10: Berkas belum dapat digunakan) -->
                <div id="lampiranErrorBox" class="hidden bg-brand-purpleSoft/75 border border-[#ebd4d8] rounded-[12px] p-[16px] flex gap-[12px] items-start">
                    <svg class="w-[18px] h-[18px] text-[#8c3b4a] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008v.008H12v-.008zm8.25-3.75a8.25 8.25 0 11-16.5 0 8.25 8.25 0 0116.5 0z"/>
                    </svg>
                    <div class="flex flex-col gap-[2px] leading-[1.55]">
                        <span class="text-[13px] font-semibold text-brand-dark">
                            Berkas belum dapat digunakan
                        </span>
                        <p id="lampiranErrorDetail" class="text-[12px] text-brand-muted">
                            batas-sehat.pdf · 12 MB melebihi batas 10 MB. Kompres berkas atau pilih PDF, JPG, PNG lain. Berkas ini belum dilampirkan.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Audience & Penyimpanan + Pratinjau Ringkas (Sesuai P10) -->
        <div class="w-full lg:w-[340px] shrink-0 flex flex-col gap-[20px]">

            <!-- Kartu 1: Audience & Penyimpanan -->
            <div class="bg-white border border-brand-border rounded-[20px] p-[24px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-[16px]">
                <h3 class="text-[19px] font-semibold text-brand-purple tracking-[-0.4px]">
                    Audience & penyimpanan
                </h3>

                <!-- Audience · wajib -->
                <div class="flex flex-col gap-[6px]">
                    <label for="inputAudienceMateri" class="text-[12px] font-semibold text-brand-dark">
                        Audience · wajib
                    </label>
                    <div class="relative">
                        <select id="inputAudienceMateri"
                                name="audience"
                                required
                                class="materi-input w-full h-[42px] bg-white border border-brand-border rounded-[10px] px-[14px] pr-[34px] text-[13px] text-brand-dark appearance-none cursor-pointer">
                            @foreach($audienceList as $aud)
                                <option value="{{ $aud }}" {{ $defaultAudience === $aud ? 'selected' : '' }}>
                                    {{ $aud }}
                                </option>
                            @endforeach
                        </select>
                        <img src="{{ asset('assets/icons/chevron-down.svg') }}" alt=""
                             class="w-[14px] h-[14px] absolute right-3.5 top-1/2 -translate-y-1/2 opacity-60 pointer-events-none">
                    </div>
                </div>

                <!-- Status Terkunci Draf (Sesuai P10) -->
                <div class="flex flex-col gap-[6px]">
                    <span class="text-[12px] font-semibold text-brand-dark">Status</span>
                    <div class="h-[42px] bg-[#f7f4f2] border border-brand-border rounded-[10px] px-[14px] flex items-center justify-between text-[13px] text-brand-muted">
                        <span>Draf</span>
                        <img src="{{ asset('assets/icons/lock-keyhole.svg') }}" alt="" class="w-[15px] h-[15px] opacity-65">
                    </div>
                </div>

                <!-- Checkbox Verifikasi Etik 1 & 2 (Sesuai P10) -->
                <div class="flex flex-col gap-[10px] pt-1">
                    <label class="flex items-start gap-[10px] cursor-pointer select-none">
                        <input type="checkbox" checked required
                               class="mt-0.5 w-[16px] h-[16px] rounded accent-[#493653] border-brand-border cursor-pointer">
                        <span class="text-[12px] text-brand-dark leading-[1.5]">
                            Konten tidak memuat data klinis atau identitas pengguna.
                        </span>
                    </label>

                    <label class="flex items-start gap-[10px] cursor-pointer select-none">
                        <input type="checkbox" checked required
                               class="mt-0.5 w-[16px] h-[16px] rounded accent-[#493653] border-brand-border cursor-pointer">
                        <span class="text-[12px] text-brand-dark leading-[1.5]">
                            Latihan menyertakan pilihan berhenti jika tidak nyaman.
                        </span>
                    </label>
                </div>

                <!-- Tombol Simpan Draf, Preview, Batal (Sesuai P10) -->
                <div class="flex flex-wrap items-center gap-[8px] pt-1">
                    <button type="submit"
                            class="bg-brand-purple text-white text-[13px] font-semibold px-[18px] h-[40px] rounded-[12px] hover:opacity-90 transition-opacity">
                        Simpan draf
                    </button>

                    <button type="button" onclick="openPreviewMateriModal()"
                            class="bg-white border border-brand-border text-brand-dark text-[13px] font-semibold px-[16px] h-[40px] rounded-[12px] hover:bg-brand-bg transition-colors">
                        Preview
                    </button>

                    <a href="{{ route('psikolog.materi.index') }}"
                       class="bg-white border border-brand-border text-brand-dark text-[13px] font-semibold px-[16px] h-[40px] rounded-[12px] inline-flex items-center justify-center hover:bg-brand-bg transition-colors">
                        Batal
                    </a>
                </div>

                <p class="text-[12px] text-brand-muted leading-[1.55]">
                    Draf tidak tampil di pustaka pengguna. Perbaiki lampiran sebelum publikasi.
                </p>
            </div>

            <!-- Kartu 2: Pratinjau Ringkas (Live-Synced Sesuai P10) -->
            <div class="bg-white border border-brand-border rounded-[20px] p-[24px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-[10px]">
                <h3 class="text-[19px] font-semibold text-brand-purple tracking-[-0.4px]">
                    Pratinjau ringkas
                </h3>

                <div>
                    <span class="materi-pill materi-pill-draft">
                        Preview · Draf
                    </span>
                </div>

                <span id="prevKategoriMateri" class="text-[12px] text-brand-muted pt-1">
                    {{ $defaultKategori }}
                </span>

                <h4 id="prevJudulMateri" class="text-[15px] font-semibold text-brand-dark leading-[1.45]">
                    {{ $defaultJudul ?: 'Menyampaikan kebutuhan dengan batas sehat' }}
                </h4>

                <p id="prevRingkasanMateri" class="text-[13px] text-brand-dark leading-[1.6]">
                    {{ $defaultRingkasan ?: 'Mengenali kebutuhan dan berlatih menyampaikannya dengan kalimat yang menghargai diri serta orang lain.' }}
                </p>

                <p class="text-[12px] text-brand-muted leading-[1.55] pt-1">
                    Bukan diagnosis atau perawatan individual.<br>
                    <span id="prevLampiranStatus">Lampiran belum tersedia.</span>
                </p>
            </div>

        </div>

    </form>

</div>

<!-- Modal Pratinjau Materi Langsung -->
<div id="modalPreviewMateri" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#342c38]/35 backdrop-blur-[1px] p-4">
    <div class="bg-white border border-brand-border rounded-[20px] shadow-2xl w-full max-w-[640px] max-h-[85vh] overflow-y-auto p-[28px] flex flex-col gap-[14px]">
        <div class="flex items-center justify-between border-b border-brand-border pb-3">
            <div class="flex items-center gap-[8px]">
                <span class="materi-pill materi-pill-draft">Preview · Draf</span>
                <span id="modalPrevKategoriMateri" class="text-[12px] text-brand-muted">{{ $defaultKategori }}</span>
            </div>
            <button type="button" onclick="closePreviewMateriModal()" class="text-brand-muted hover:text-brand-dark text-xl leading-none">
                ×
            </button>
        </div>

        <h3 id="modalPrevJudulMateri" class="text-[22px] font-semibold text-brand-purple leading-snug">
            {{ $defaultJudul ?: 'Menyampaikan kebutuhan dengan batas sehat' }}
        </h3>

        <p id="modalPrevRingkasanMateri" class="text-[13px] font-semibold text-brand-dark leading-[1.6]">
            {{ $defaultRingkasan }}
        </p>

        <div id="modalPrevIsiMateri" class="text-[14px] text-brand-dark leading-[1.7] whitespace-pre-line bg-brand-bg border border-brand-border rounded-[12px] p-[16px]"></div>

        <div class="flex justify-end pt-2">
            <button type="button" onclick="closePreviewMateriModal()"
                    class="px-[18px] h-[40px] rounded-[12px] bg-brand-purple text-white text-[13px] font-semibold">
                Tutup preview
            </button>
        </div>
    </div>
</div>
@endsection

