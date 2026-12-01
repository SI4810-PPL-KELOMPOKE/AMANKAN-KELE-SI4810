@extends('layouts.psikolog-layout')

@section('title', 'Materi — Edit / Publikasi')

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
    $isDraft = $materi->status_materi === 'draft';
    $statusText = $materi->status_materi === 'terbit' ? 'Terbit' : ($materi->status_materi === 'arsip' ? 'Arsip' : 'Draf');
    $lampiranLabel = $materi->lampiran
        ? ($materi->lampiran_nama . ' · ' . $materi->lampiran_ukuran_display . ' · Siap digunakan')
        : 'Belum ada lampiran · Pilih berkas PDF, JPG, atau PNG';
    $lampiranPreviewText = $materi->lampiran
        ? ($materi->lampiran_nama . ' · ' . $materi->lampiran_tipe . ' · ' . $materi->lampiran_ukuran_display)
        : 'Belum ada lampiran';
@endphp

<div class="p-[36px] flex flex-col gap-[24px]">

    <!-- Pengantar Halaman (Sesuai P11) -->
    <div class="flex flex-col gap-[6px]">
        <p class="text-[12px] text-brand-muted leading-[1.5]">
            Psikolog / Materi psikoedukasi / P11
        </p>
        <h1 class="text-[30px] font-semibold text-brand-purple tracking-[-0.6px] leading-[1.25]">
            Materi — edit / publikasi
        </h1>
        <p class="text-[14px] text-brand-muted leading-[1.55]">
            {{ $materi->judul_materi }} · {{ $materi->lampiran ? 'Lampiran sudah tersedia' : 'Lampiran belum dilampirkan' }} · Status tetap {{ $statusText }}.
        </p>
    </div>

    <!-- Banner Status Publikasi (Sesuai P11: Belum dipublikasikan) -->
    @if($isDraft)
        <div class="bg-[#f8f0e2] rounded-[14px] p-[18px] flex gap-[12px] items-start">
            <svg class="w-[20px] h-[20px] text-[#98601f] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008v.008H12v-.008zm8.25-3.75a8.25 8.25 0 11-16.5 0 8.25 8.25 0 0116.5 0z"/>
            </svg>
            <div class="flex flex-col gap-[2px] leading-[1.55]">
                <h2 class="text-[13px] font-semibold text-brand-dark">
                    Belum dipublikasikan
                </h2>
                <p class="text-[13px] text-brand-muted">
                    Menyunting atau melengkapi lampiran tidak otomatis menerbitkan materi. Tinjau audience dan kerahasiaan sebelum konfirmasi publikasi.
                </p>
            </div>
        </div>
    @else
        <div class="bg-brand-greenLight rounded-[14px] p-[18px] flex gap-[12px] items-start">
            <img src="{{ asset('assets/icons/shield-check.svg') }}" alt="" class="w-[20px] h-[20px] shrink-0 mt-0.5">
            <div class="flex flex-col gap-[2px] leading-[1.55]">
                <h2 class="text-[13px] font-semibold text-brand-dark">
                    Status materi saat ini: {{ $statusText }}
                </h2>
                <p class="text-[13px] text-brand-muted">
                    Pastikan setiap pembaruan isi dan lampiran tetap bebas dari data klinis maupun identitas pengguna.
                </p>
            </div>
        </div>
    @endif

    <!-- Formulir Sunting & Publikasi Materi (Layout 2 Kolom Sesuai P11) -->
    <form id="formEditMateri"
          action="{{ route('psikolog.materi.update', $materi->id_materi) }}"
          method="POST"
          enctype="multipart/form-data"
          class="flex flex-col lg:flex-row gap-[24px] items-start">
        @csrf
        @method('PUT')
        <input type="hidden" name="action" id="editMateriAction" value="save">
        <span id="currentLampiranName" data-filename="{{ $materi->lampiran_nama ?? 'lampiran materi' }}" class="hidden"></span>

        <!-- Kolom Kiri: Sunting Materi -->
        <div class="flex-1 min-w-0 w-full bg-white border border-brand-border rounded-[20px] p-[26px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-[18px]">
            <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.4px]">
                Sunting materi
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
                       value="{{ old('judul_materi', $materi->judul_materi) }}"
                       class="materi-input w-full h-[44px] bg-white border border-brand-border rounded-[10px] px-[14px] text-[14px] text-brand-dark">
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
                            <option value="{{ $kat }}" {{ old('kategori_materi', $materi->kategori_materi) === $kat ? 'selected' : '' }}>
                                {{ $kat }}
                            </option>
                        @endforeach
                    </select>
                    <img src="{{ asset('assets/icons/chevron-down.svg') }}" alt=""
                         class="w-[15px] h-[15px] absolute right-3.5 top-1/2 -translate-y-1/2 opacity-60 pointer-events-none">
                </div>
            </div>

            <!-- Ringkasan singkat -->
            <div class="flex flex-col gap-[6px]">
                <label for="inputRingkasanMateri" class="text-[12px] font-semibold text-brand-dark">
                    Ringkasan singkat
                </label>
                <textarea id="inputRingkasanMateri"
                          name="ringkasan_materi"
                          rows="2"
                          class="materi-input w-full bg-white border border-brand-border rounded-[10px] px-[14px] py-[10px] text-[14px] text-brand-dark leading-[1.6]">{{ old('ringkasan_materi', $materi->ringkasan_display) }}</textarea>
            </div>

            <!-- Isi materi · wajib -->
            <div class="flex flex-col gap-[6px]">
                <label for="inputIsiMateri" class="text-[12px] font-semibold text-brand-dark">
                    Isi materi · wajib
                </label>
                <textarea id="inputIsiMateri"
                          name="isi_materi"
                          rows="8"
                          required
                          class="materi-input w-full bg-white border border-brand-border rounded-[10px] px-[14px] py-[12px] text-[14px] text-brand-dark leading-[1.65]">{{ old('isi_materi', $materi->isi_materi) }}</textarea>
            </div>

            <!-- Lampiran · PDF, JPG, PNG · maksimal 10 MB (Sesuai P11) -->
            <div class="flex flex-col gap-[8px]">
                <span class="text-[12px] font-semibold text-brand-dark">
                    Lampiran · PDF, JPG, PNG · maksimal 10 MB
                </span>

                <div id="materiDropzone" class="materi-dropzone p-[22px] flex flex-col gap-[10px]">
                    <div class="flex justify-center">
                        <img src="{{ asset('assets/icons/upload-cloud.svg') }}" alt="" class="w-[22px] h-[22px] opacity-75">
                    </div>

                    <p id="lampiranChosenLabel" class="text-[13px] font-semibold text-brand-dark">
                        {{ $lampiranLabel }}
                    </p>

                    <div class="flex justify-center pt-1">
                        <label for="inputLampiranMateri"
                               class="px-[16px] py-[8px] rounded-[10px] border border-brand-border bg-white text-[13px] font-semibold text-brand-dark hover:bg-brand-bg cursor-pointer transition-colors">
                            {{ $materi->lampiran ? 'Ganti lampiran' : 'Pilih lampiran' }}
                        </label>
                        <input type="file"
                               id="inputLampiranMateri"
                               name="lampiran"
                               accept=".pdf,.jpg,.jpeg,.png"
                               class="hidden">
                    </div>
                </div>

                <!-- Peringatan Berkas > 10 MB -->
                <div id="lampiranErrorBox" class="hidden bg-brand-purpleSoft/75 border border-[#ebd4d8] rounded-[12px] p-[16px] flex gap-[12px] items-start">
                    <svg class="w-[18px] h-[18px] text-[#8c3b4a] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008v.008H12v-.008zm8.25-3.75a8.25 8.25 0 11-16.5 0 8.25 8.25 0 0116.5 0z"/>
                    </svg>
                    <div class="flex flex-col gap-[2px] leading-[1.55]">
                        <span class="text-[13px] font-semibold text-brand-dark">
                            Berkas belum dapat digunakan
                        </span>
                        <p id="lampiranErrorDetail" class="text-[12px] text-brand-muted"></p>
                    </div>
                </div>
            </div>

            <!-- Audience · wajib (Sesuai P11) -->
            <div class="flex flex-col gap-[6px]">
                <label for="inputAudienceMateri" class="text-[12px] font-semibold text-brand-dark">
                    Audience · wajib
                </label>
                <div class="relative">
                    <select id="inputAudienceMateri"
                            name="audience"
                            required
                            class="materi-input w-full h-[44px] bg-white border border-brand-border rounded-[10px] px-[14px] pr-[36px] text-[14px] text-brand-dark appearance-none cursor-pointer">
                        @foreach($audienceList as $aud)
                            <option value="{{ $aud }}" {{ old('audience', $materi->audience_display) === $aud ? 'selected' : '' }}>
                                {{ $aud }}
                            </option>
                        @endforeach
                    </select>
                    <img src="{{ asset('assets/icons/chevron-down.svg') }}" alt=""
                         class="w-[15px] h-[15px] absolute right-3.5 top-1/2 -translate-y-1/2 opacity-60 pointer-events-none">
                </div>
            </div>

            <!-- Checkbox Pernyataan Etik (Sesuai P11) -->
            <label class="flex items-center gap-[10px] cursor-pointer select-none pt-1">
                <input type="checkbox" checked required
                       class="w-[16px] h-[16px] rounded accent-[#493653] border-brand-border cursor-pointer">
                <span class="text-[13px] text-brand-dark">
                    Materi dan lampiran tidak memuat data klinis atau identitas pengguna.
                </span>
            </label>

            <!-- Baris Tombol Aksi: Simpan Perubahan, Preview, Publikasikan, Hapus Draf (Sesuai P11) -->
            <div class="flex flex-wrap items-center gap-[10px] pt-2">
                <button type="submit"
                        onclick="document.getElementById('editMateriAction').value='save'"
                        class="bg-brand-purple text-white text-[13px] font-semibold px-[18px] h-[42px] rounded-[12px] hover:opacity-90 transition-opacity">
                    Simpan perubahan
                </button>

                <button type="button"
                        onclick="openPreviewMateriModal()"
                        class="bg-white border border-brand-border text-brand-dark text-[13px] font-semibold px-[16px] h-[42px] rounded-[12px] hover:bg-brand-bg transition-colors">
                    Preview
                </button>

                <button type="button"
                        onclick="openPublishMateriModal()"
                        class="bg-white border border-brand-border text-brand-dark text-[13px] font-semibold px-[16px] h-[42px] rounded-[12px] hover:bg-brand-bg transition-colors">
                    Publikasikan
                </button>

                <button type="button"
                        onclick="openDeleteMateriModal(@js($materi->judul_materi), @js($materi->status_materi), @js(route('psikolog.materi.destroy', $materi->id_materi)))"
                        class="bg-white border border-brand-border text-[#8c3b4a] text-[13px] font-semibold px-[16px] h-[42px] rounded-[12px] hover:bg-[#fdf2f4] transition-colors">
                    {{ $isDraft ? 'Hapus draf' : 'Hapus materi' }}
                </button>
            </div>
        </div>

        <!-- Kolom Kanan: Pratinjau Pengguna & Pemeriksaan Sebelum Terbit (Sesuai P11) -->
        <div class="w-full lg:w-[340px] shrink-0 flex flex-col gap-[20px]">

            <!-- Kartu 1: Pratinjau Pengguna -->
            <div class="bg-white border border-brand-border rounded-[20px] p-[24px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-[12px]">
                <h3 class="text-[19px] font-semibold text-brand-purple tracking-[-0.4px]">
                    Pratinjau pengguna
                </h3>

                <div>
                    <span class="materi-pill {{ $materi->status_materi === 'terbit' ? 'materi-pill-terbit' : 'materi-pill-draft' }}">
                        {{ $materi->status_materi === 'terbit' ? 'Terbit' : 'Draf · belum terbit' }}
                    </span>
                </div>

                <span id="prevKategoriMateri" class="text-[12px] text-brand-muted pt-1">
                    {{ $materi->kategori_materi }}
                </span>

                <h4 id="prevJudulMateri" class="text-[15px] font-semibold text-brand-dark leading-[1.45]">
                    {{ $materi->judul_materi }}
                </h4>

                <p id="prevRingkasanMateri" class="text-[13px] text-brand-dark leading-[1.6]">
                    {{ $materi->ringkasan_display }}
                </p>

                <p class="text-[12px] text-brand-dark leading-[1.55]">
                    Hentikan bila pusing, sesak, atau tidak nyaman. Kamu boleh memilih latihan lain.
                </p>

                <div class="flex flex-col gap-[2px] pt-1">
                    <span class="text-[12px] text-brand-muted">Lampiran siap</span>
                    <span id="prevLampiranStatus" class="text-[13px] font-semibold text-brand-dark break-all">
                        {{ $lampiranPreviewText }}
                    </span>
                </div>

                <div class="flex flex-col gap-[2px]">
                    <span class="text-[12px] text-brand-muted">Audience pilihan</span>
                    <span id="prevAudienceMateri" class="text-[13px] font-semibold text-brand-dark">
                        {{ $materi->audience_display }}
                    </span>
                </div>
            </div>

            <!-- Kartu 2: Pemeriksaan Sebelum Terbit (Sesuai P11) -->
            <div class="bg-white border border-brand-border rounded-[20px] p-[24px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-[12px]">
                <h3 class="text-[19px] font-semibold text-brand-purple tracking-[-0.4px]">
                    Pemeriksaan sebelum terbit
                </h3>

                <label class="flex items-center gap-[10px] cursor-pointer select-none">
                    <input type="checkbox" checked class="w-[16px] h-[16px] rounded accent-[#493653] border-brand-border">
                    <span class="text-[13px] text-brand-dark">Isian dan lampiran sudah lengkap.</span>
                </label>

                <label class="flex items-center gap-[10px] cursor-pointer select-none">
                    <input type="checkbox" checked class="w-[16px] h-[16px] rounded accent-[#493653] border-brand-border">
                    <span class="text-[13px] text-brand-dark">Batas keselamatan latihan tersedia.</span>
                </label>

                <label class="flex items-center gap-[10px] cursor-pointer select-none">
                    <input type="checkbox" checked class="w-[16px] h-[16px] rounded accent-[#493653] border-brand-border">
                    <span class="text-[13px] text-brand-dark">Audience sudah diperiksa.</span>
                </label>

                <p class="text-[12px] text-brand-muted leading-[1.55] pt-1">
                    Terakhir disimpan sebagai {{ strtolower($statusText) }}: {{ $materi->tanggal_display }} · {{ $materi->jam_display }}.
                    {{ $isDraft ? 'Perubahan saat ini belum diterbitkan.' : 'Materi telah aktif untuk pembaca.' }}
                </p>
            </div>

        </div>

    </form>

</div>

<!-- Modal 1: Publikasikan Materi untuk Pengguna? (Sesuai P11) -->
<div id="modalPublishMateri" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#342c38]/35 backdrop-blur-[1px] p-4">
    <div class="bg-white border border-brand-border rounded-[20px] shadow-2xl w-full max-w-[500px] p-[26px] flex flex-col gap-[16px]">
        <div class="flex items-center justify-between gap-3">
            <div class="flex items-center gap-[10px]">
                <img src="{{ asset('assets/icons/shield-check.svg') }}" alt="" class="w-[20px] h-[20px] shrink-0">
                <h3 class="text-[19px] font-semibold text-brand-purple tracking-[-0.4px]">
                    Publikasikan materi untuk pengguna?
                </h3>
            </div>
            <button type="button" onclick="closePublishMateriModal()" class="text-brand-muted hover:text-brand-dark text-xl leading-none">
                ×
            </button>
        </div>

        <p id="publishMateriModalDesc" class="text-[13px] text-brand-dark leading-[1.6]">
            "{{ $materi->judul_materi }}" beserta {{ $materi->lampiran_nama ?? 'lampiran materi' }} akan terlihat oleh audience {{ $materi->audience_display }}. Status baru menjadi Terbit setelah konfirmasi, bukan saat melengkapi formulir.
        </p>

        <label class="flex items-start gap-[10px] cursor-pointer select-none">
            <input type="checkbox" id="checkConfirmPublishModal" checked
                   class="mt-0.5 w-[16px] h-[16px] rounded accent-[#493653] border-brand-border cursor-pointer">
            <span class="text-[12px] text-brand-dark leading-[1.55]">
                Saya mengonfirmasi audience dan tidak ada data klinis atau identitas di materi maupun lampiran.
            </span>
        </label>

        <div class="flex items-center justify-end gap-[10px] pt-2">
            <button type="button" onclick="closePublishMateriModal()"
                    class="px-[18px] h-[40px] rounded-[12px] border border-brand-border bg-white text-[13px] font-semibold text-brand-dark hover:bg-brand-bg transition-colors">
                Batal
            </button>
            <button type="button" onclick="confirmPublishMateriSubmit()"
                    class="px-[18px] h-[40px] rounded-[12px] bg-brand-purple text-white text-[13px] font-semibold hover:opacity-90 transition-opacity">
                Ya, publikasikan
            </button>
        </div>
    </div>
</div>

<!-- Modal 2: Hapus Draf Materi Ini? (Sesuai P11) -->
<div id="modalDeleteMateri" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#342c38]/35 backdrop-blur-[1px] p-4">
    <div class="bg-white border border-brand-border rounded-[20px] shadow-2xl w-full max-w-[490px] p-[26px] flex flex-col gap-[16px]">
        <div class="flex items-center justify-between gap-3">
            <div class="flex items-center gap-[10px]">
                <svg class="w-[20px] h-[20px] text-brand-purple shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
                <h3 id="deleteMateriTitle" class="text-[19px] font-semibold text-brand-purple tracking-[-0.4px]">
                    Hapus draf materi ini?
                </h3>
            </div>
            <button type="button" onclick="closeDeleteMateriModal()" class="text-brand-muted hover:text-brand-dark text-xl leading-none">
                ×
            </button>
        </div>

        <p id="deleteMateriDesc" class="text-[13px] text-brand-dark leading-[1.6]">
            Draf {{ $materi->judul_materi }} akan dihapus dari daftar aktif. Penyimpanan dan publikasi dibatalkan jika memilih hapus.
        </p>

        <form id="formDeleteMateri" method="POST" action="{{ route('psikolog.materi.destroy', $materi->id_materi) }}" class="flex items-center justify-end gap-[10px] pt-2">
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

<!-- Modal Pratinjau Materi Langsung -->
<div id="modalPreviewMateri" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#342c38]/35 backdrop-blur-[1px] p-4">
    <div class="bg-white border border-brand-border rounded-[20px] shadow-2xl w-full max-w-[640px] max-h-[85vh] overflow-y-auto p-[28px] flex flex-col gap-[14px]">
        <div class="flex items-center justify-between border-b border-brand-border pb-3">
            <div class="flex items-center gap-[8px]">
                <span class="materi-pill {{ $materi->status_materi === 'terbit' ? 'materi-pill-terbit' : 'materi-pill-draft' }}">
                    Preview · {{ $statusText }}
                </span>
                <span id="modalPrevKategoriMateri" class="text-[12px] text-brand-muted">{{ $materi->kategori_materi }}</span>
            </div>
            <button type="button" onclick="closePreviewMateriModal()" class="text-brand-muted hover:text-brand-dark text-xl leading-none">
                ×
            </button>
        </div>

        <h3 id="modalPrevJudulMateri" class="text-[22px] font-semibold text-brand-purple leading-snug">
            {{ $materi->judul_materi }}
        </h3>

        <p id="modalPrevRingkasanMateri" class="text-[13px] font-semibold text-brand-dark leading-[1.6]">
            {{ $materi->ringkasan_display }}
        </p>

        <div id="modalPrevIsiMateri" class="text-[14px] text-brand-dark leading-[1.7] whitespace-pre-line bg-brand-bg border border-brand-border rounded-[12px] p-[16px]">{{ $materi->isi_materi }}</div>

        <div class="flex justify-end pt-2">
            <button type="button" onclick="closePreviewMateriModal()"
                    class="px-[18px] h-[40px] rounded-[12px] bg-brand-purple text-white text-[13px] font-semibold">
                Tutup preview
            </button>
        </div>
    </div>
</div>
@endsection

