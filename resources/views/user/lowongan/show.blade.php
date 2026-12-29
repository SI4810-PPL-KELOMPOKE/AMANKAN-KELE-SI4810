@extends('layouts.pengguna')

@section('title', $lowongan->judul_lowongan . ' - Lowongan Kerja')

@push('styles')
<style>
    .job-detail-header {
        margin-bottom: 20px;
    }

    .job-detail-breadcrumb {
        color: var(--muted);
        font-size: 12px;
        margin-bottom: 6px;
    }

    .job-detail-breadcrumb a:hover {
        color: var(--purple);
        text-decoration: underline;
    }

    .job-detail-title {
        color: var(--purple);
        font-size: 30px;
        line-height: 1.25;
        letter-spacing: -.6px;
        font-weight: 700;
        margin: 0 0 6px;
    }

    .job-detail-meta {
        font-size: 14px;
        color: var(--muted);
        margin: 0;
    }

    .job-alert {
        padding: 13px 16px;
        border-radius: 12px;
        margin-bottom: 18px;
        font-size: 13px;
        line-height: 1.5;
    }

    .job-alert-success {
        background: var(--green-light);
        border: 1px solid #d2e2d6;
        color: var(--green);
    }

    .job-alert-error {
        background: #fdf0f1;
        border: 1px solid #f2c6cb;
        color: #8f2d38;
    }

    .job-alert ul {
        margin: 6px 0 0;
        padding-left: 18px;
    }

    .job-hero-card {
        background: var(--purple-light);
        border-radius: 18px;
        padding: 20px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 24px;
    }

    .job-hero-left {
        display: flex;
        align-items: center;
        gap: 16px;
        min-width: 0;
    }

    .job-hero-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .job-hero-icon img {
        width: 24px;
        height: 24px;
    }

    .job-hero-text h2 {
        margin: 0 0 8px;
        font-size: 17px;
        font-weight: 700;
        color: var(--dark);
    }

    .job-hero-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .job-pill {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 600;
        background: #fff;
        color: var(--dark);
    }

    .job-pill.green {
        background: var(--green-light);
        color: var(--green);
    }

    .job-hero-deadline {
        font-size: 12px;
        color: var(--muted);
        text-align: right;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .job-detail-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.35fr) minmax(300px, 0.9fr);
        gap: 24px;
        align-items: start;
    }

    .detail-left {
        display: flex;
        flex-direction: column;
        gap: 18px;
        min-width: 0;
    }

    .detail-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 19px;
        padding: 24px;
        box-shadow: 0 7px 23px rgba(73, 54, 83, .035);
    }

    .detail-card h3 {
        margin: 0 0 12px;
        font-size: 17px;
        font-weight: 700;
        color: var(--purple);
        letter-spacing: -.2px;
    }

    .detail-section + .detail-section {
        margin-top: 20px;
    }

    .detail-card p {
        font-size: 13px;
        color: var(--dark);
        line-height: 1.65;
        margin: 0;
    }

    .detail-preline {
        white-space: pre-line;
    }

    .detail-info-row {
        padding-top: 14px;
        margin-top: 14px;
        border-top: 1px solid var(--border);
    }

    .detail-info-row strong {
        display: block;
        font-size: 12.5px;
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 4px;
    }

    .detail-info-row span {
        font-size: 12.5px;
        color: var(--muted);
    }

    .privacy-banner {
        background: var(--green-light);
        border-radius: 14px;
        padding: 16px 18px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .privacy-banner img {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
        margin-top: 1px;
    }

    .privacy-banner strong {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 4px;
    }

    .privacy-banner p {
        margin: 0;
        font-size: 12px;
        color: var(--muted);
        line-height: 1.55;
    }

    .stage-item {
        padding: 13px 0;
        border-bottom: 1px solid var(--border);
    }

    .stage-item:first-of-type {
        padding-top: 4px;
    }

    .stage-item:last-child {
        padding-bottom: 0;
        border-bottom: 0;
    }

    .stage-item strong {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 4px;
    }

    .stage-item p {
        font-size: 12px;
        color: var(--muted);
        margin: 0;
    }

    .apply-side {
        display: flex;
        flex-direction: column;
        gap: 16px;
        min-width: 0;
    }

    .apply-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 19px;
        padding: 24px;
        box-shadow: 0 7px 23px rgba(73, 54, 83, .035);
    }

    .apply-card h2 {
        margin: 0 0 18px;
        font-size: 18px;
        font-weight: 700;
        color: var(--purple);
    }

    .form-field {
        margin-bottom: 15px;
    }

    .form-field label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 7px;
    }

    .form-input,
    .form-textarea {
        width: 100%;
        border: 1px solid var(--border);
        border-radius: 10px;
        background: #fff;
        color: var(--dark);
        font-size: 13px;
        padding: 10px 13px;
        outline: none;
        transition: border-color .15s ease;
    }

    .form-input {
        height: 42px;
    }

    .form-textarea {
        min-height: 92px;
        resize: vertical;
        line-height: 1.5;
    }

    .form-input:focus,
    .form-textarea:focus {
        border-color: var(--purple);
    }

    .form-error {
        margin-top: 5px;
        font-size: 11.5px;
        color: #9b4658;
    }

    .cv-dropzone {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        gap: 6px;
        padding: 20px 14px;
        border: 1.5px dashed #d3c6d8;
        border-radius: 12px;
        background: #fcfbfd;
        cursor: pointer;
        transition: border-color .15s ease, background-color .15s ease;
    }

    .cv-dropzone:hover {
        border-color: var(--purple);
        background: var(--purple-light);
    }

    .cv-dropzone img {
        width: 24px;
        height: 24px;
    }

    .cv-dropzone strong {
        font-size: 12.5px;
        font-weight: 600;
        color: var(--dark);
    }

    .cv-dropzone span {
        font-size: 11.5px;
        color: var(--muted);
    }

    .cv-selected-name {
        font-size: 12px;
        font-weight: 600;
        color: var(--purple);
        margin-top: 4px;
        word-break: break-word;
    }

    .consent-row {
        display: flex;
        align-items: flex-start;
        gap: 9px;
        margin: 14px 0 18px;
        font-size: 12px;
        color: var(--dark);
        line-height: 1.5;
        cursor: pointer;
    }

    .consent-row input {
        margin-top: 2px;
        accent-color: var(--purple);
        width: 15px;
        height: 15px;
        flex-shrink: 0;
    }

    .btn-submit-apply {
        width: 100%;
        height: 44px;
        border: 0;
        border-radius: 12px;
        background: var(--purple);
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        cursor: pointer;
        transition: opacity .15s ease;
    }

    .btn-submit-apply:hover {
        opacity: .92;
    }

    .btn-submit-apply:disabled {
        opacity: .55;
        cursor: not-allowed;
    }

    .recorded-card {
        display: flex;
        align-items: flex-start;
        gap: 11px;
        background: var(--green-light);
        border: 1px solid #d5e4da;
        border-radius: 14px;
        padding: 16px 18px;
    }

    .recorded-icon {
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: var(--green);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .recorded-icon img {
        width: 11px;
        height: 11px;
    }

    .recorded-card strong {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 4px;
    }

    .recorded-card p {
        margin: 0;
        font-size: 12px;
        color: var(--muted);
        line-height: 1.55;
    }

    @media (max-width: 960px) {
        .job-detail-grid {
            grid-template-columns: 1fr;
        }

        .job-hero-card {
            flex-direction: column;
            align-items: flex-start;
        }

        .job-hero-deadline {
            text-align: left;
        }
    }
</style>
@endpush

@section('content')

@php
    $tentangPosisi = $lowongan->deskripsi_pekerjaan;
    $tanggungJawab = null;
    if (str_contains($tentangPosisi, "Tanggung jawab:")) {
        [$tentangPosisi, $tanggungJawab] = explode("Tanggung jawab:", $tentangPosisi, 2);
        $tentangPosisi = trim($tentangPosisi);
        $tanggungJawab = trim($tanggungJawab);
    }
@endphp

<div class="job-detail-header">
    <div class="job-detail-breadcrumb">
        <a href="{{ route('lowongan.index') }}">Lowongan kerja</a> / {{ $lowongan->judul_lowongan }}
    </div>
    <h1 class="job-detail-title">{{ $lowongan->judul_lowongan }}</h1>
    <p class="job-detail-meta">
        {{ $lowongan->nama_perusahaan }} · {{ $lowongan->lokasi_ringkas }}
        @if($isSampleMode || !empty($lowongan->is_sample)) · Lowongan contoh @endif
    </p>
</div>

@if(session('success'))
    <div class="job-alert job-alert-success">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="job-alert job-alert-error">
        {{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div class="job-alert job-alert-error">
        <strong>Periksa kembali pengisian formulir lamaranmu:</strong>
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<section class="job-hero-card">
    <div class="job-hero-left">
        <div class="job-hero-icon">
            <img src="{{ asset('assets/icons/briefcase-business.svg') }}" alt="">
        </div>
        <div class="job-hero-text">
            <h2>{{ $lowongan->tagline }}</h2>
            <div class="job-hero-pills">
                <span class="job-pill">{{ $lowongan->jenis_pekerjaan }}</span>
                <span class="job-pill">{{ $lowongan->mode_kerja }}</span>
                <span class="job-pill green">Terbuka untuk pemula</span>
            </div>
        </div>
    </div>
    <div class="job-hero-deadline">
        Tenggat lamaran {{ $lowongan->batas_pendaftaran_label }}
    </div>
</section>

<div class="job-detail-grid">
    {{-- KOLOM KIRI: INFORMASI POSISI --}}
    <div class="detail-left">
        <section class="detail-card">
            <div class="detail-section">
                <h3>Tentang posisi</h3>
                <p class="detail-preline">{{ $tentangPosisi }}</p>
            </div>

            @if($tanggungJawab)
                <div class="detail-section">
                    <h3>Tanggung jawab</h3>
                    <p class="detail-preline">{{ $tanggungJawab }}</p>
                </div>
            @endif

            <div class="detail-section">
                <h3>Kualifikasi</h3>
                <p class="detail-preline">{{ $lowongan->persyaratan }}</p>
            </div>

            <div class="detail-info-row">
                <strong>Lokasi &amp; jadwal kerja</strong>
                <span>{{ $lowongan->jadwal_kerja }}</span>
            </div>

            <div class="detail-info-row">
                <strong>Informasi kompensasi</strong>
                <span>{{ $lowongan->kompensasi }}</span>
            </div>
        </section>

        <div class="privacy-banner">
            <img src="{{ asset('assets/icons/shield-check.svg') }}" alt="">
            <div>
                <strong>Lindungi data pribadimu</strong>
                <p>CV tidak perlu memuat nomor identitas, alamat lengkap, atau data keluarga. Tidak ada biaya untuk mengirim lamaran.</p>
            </div>
        </div>

        <section class="detail-card">
            <h3>Tahapan lamaran</h3>

            <div class="stage-item">
                <strong>1. Kirim CV dan informasi singkat</strong>
                <p>Berkas diteruskan untuk ditinjau sesuai kebutuhan posisi.</p>
            </div>

            <div class="stage-item">
                <strong>2. Peninjauan lamaran</strong>
                <p>Hasil dan informasi seleksi ditampilkan saat tersedia.</p>
            </div>

            <div class="stage-item">
                <strong>3. Tindak lanjut pemberi kerja</strong>
                <p>Tidak ada jaminan lolos atau diterima bekerja.</p>
            </div>
        </section>
    </div>

    {{-- KOLOM KANAN: FORMULIR LAMARAN --}}
    <aside class="apply-side">
        <div class="apply-card">
            <h2>Formulir lamaran</h2>

            <form action="{{ route('lowongan.lamar', $lowongan->id_lowongan) }}"
                  method="POST"
                  enctype="multipart/form-data"
                  id="formLamaran">
                @csrf

                <div class="form-field">
                    <label for="nama_pelamar">Nama untuk lamaran · wajib</label>
                    <input
                        type="text"
                        id="nama_pelamar"
                        name="nama_pelamar"
                        class="form-input"
                        value="{{ old('nama_pelamar', $pengguna->nama_pengguna) }}"
                        placeholder="Nama atau alias"
                        {{ $lamaranTerkait || !$lowongan->is_masih_dibuka ? 'readonly' : 'required' }}
                    >
                    @error('nama_pelamar')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="email_kontak">Email kontak · wajib</label>
                    <input
                        type="email"
                        id="email_kontak"
                        name="email_kontak"
                        class="form-input"
                        value="{{ old('email_kontak', $pengguna->email) }}"
                        placeholder="nama@email.com"
                        {{ $lamaranTerkait || !$lowongan->is_masih_dibuka ? 'readonly' : 'required' }}
                    >
                    @error('email_kontak')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="wilayah_domisili">Wilayah domisili · wajib</label>
                    <input
                        type="text"
                        id="wilayah_domisili"
                        name="wilayah_domisili"
                        class="form-input"
                        value="{{ old('wilayah_domisili', $lowongan->lokasi_ringkas !== 'Jarak jauh' ? $lowongan->lokasi_ringkas : '') }}"
                        placeholder="Kota Bandung"
                        {{ $lamaranTerkait || !$lowongan->is_masih_dibuka ? 'readonly' : 'required' }}
                    >
                    @error('wilayah_domisili')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="pengalaman_kerja">Perkenalan singkat · wajib</label>
                    <textarea
                        id="pengalaman_kerja"
                        name="pengalaman_kerja"
                        class="form-textarea"
                        placeholder="Ceritakan kemampuan dan pengalaman yang relevan."
                        {{ $lamaranTerkait || !$lowongan->is_masih_dibuka ? 'readonly' : 'required' }}
                    >{{ old('pengalaman_kerja', $lamaranTerkait->pengalaman_kerja ?? '') }}</textarea>
                    @error('pengalaman_kerja')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-field">
                    <label for="berkas_cv">CV · wajib</label>
                    <label for="berkas_cv" class="cv-dropzone" id="cvDropzone">
                        <img src="{{ asset('assets/icons/upload-cloud.svg') }}" alt="">
                        <strong>Unggah CV</strong>
                        <span>PDF · maksimal 5 MB</span>
                        <div id="cvSelectedName" class="cv-selected-name" style="{{ $lamaranTerkait ? '' : 'display:none;' }}">
                            {{ $lamaranTerkait ? $lamaranTerkait->nama_berkas_cv . ' · ' . $lamaranTerkait->ukuran_cv_label : '' }}
                        </div>
                    </label>
                    <input
                        type="file"
                        id="berkas_cv"
                        name="berkas_cv"
                        accept="application/pdf,.pdf"
                        style="display:none;"
                        {{ $lamaranTerkait || !$lowongan->is_masih_dibuka ? 'disabled' : 'required' }}
                    >
                    <div id="cvClientError" class="form-error" style="display:none;"></div>
                    @error('berkas_cv')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>

                <label class="consent-row">
                    <input
                        type="checkbox"
                        name="persetujuan_lamaran"
                        value="1"
                        {{ old('persetujuan_lamaran') || $lamaranTerkait ? 'checked' : '' }}
                        {{ $lamaranTerkait || !$lowongan->is_masih_dibuka ? 'disabled' : 'required' }}
                    >
                    <span>Saya setuju informasi dan CV digunakan untuk proses lamaran posisi ini.</span>
                </label>
                @error('persetujuan_lamaran')
                    <div class="form-error" style="margin-top:-10px; margin-bottom:14px;">{{ $message }}</div>
                @enderror

                <button type="submit" class="btn-submit-apply" {{ $lamaranTerkait || !$lowongan->is_masih_dibuka ? 'disabled' : '' }}>
                    @if($lamaranTerkait)
                        <span>Lamaran sudah dikirim</span>
                    @elseif(!$lowongan->is_masih_dibuka)
                        <span>Lowongan ditutup</span>
                    @else
                        <span>Kirim lamaran</span>
                    @endif
                </button>
            </form>
        </div>

        @if($lamaranTerkait)
            <a href="{{ route('lowongan.lamaran.index', ['lamaran' => $lamaranTerkait->id_lamaran]) }}" class="recorded-card">
                <span class="recorded-icon">
                    <img src="{{ asset('assets/icons/check.svg') }}" alt="">
                </span>
                <div>
                    <strong>Lamaran tercatat</strong>
                    <p>{{ $lamaranTerkait->kode_lamaran }} · {{ $lamaranTerkait->tanggal_daftar_label }}. Berkas diterima sistem; belum ada hasil seleksi.</p>
                </div>
            </a>
        @else
            <div class="recorded-card">
                <span class="recorded-icon">
                    <img src="{{ asset('assets/icons/check.svg') }}" alt="">
                </span>
                <div>
                    <strong>Lamaran tercatat</strong>
                    <p>Setelah dikirim, nomor lamaran tercatat di sistem. Penerimaan berkas bukan hasil seleksi.</p>
                </div>
            </div>
        @endif
    </aside>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const fileInput = document.getElementById('berkas_cv');
    const selectedName = document.getElementById('cvSelectedName');
    const clientError = document.getElementById('cvClientError');
    const form = document.getElementById('formLamaran');

    if (!fileInput) return;

    fileInput.addEventListener('change', function () {
        if (!clientError || !selectedName) return;
        clientError.style.display = 'none';
        clientError.textContent = '';

        const file = fileInput.files[0];
        if (!file) {
            selectedName.style.display = 'none';
            return;
        }

        const maxBytes = 5 * 1024 * 1024;
        const isPdf = file.type === 'application/pdf' || file.name.toLowerCase().endsWith('.pdf');
        const sizeLabel = file.size >= 1024 * 1024
            ? (file.size / (1024 * 1024)).toFixed(1) + ' MB'
            : Math.max(1, Math.round(file.size / 1024)) + ' KB';

        selectedName.textContent = file.name + ' · ' + sizeLabel;
        selectedName.style.display = 'block';

        if (!isPdf) {
            clientError.textContent = 'Format berkas harus PDF.';
            clientError.style.display = 'block';
        } else if (file.size > maxBytes) {
            clientError.textContent = 'Berkas terlalu besar. Pilih PDF maksimal 5 MB.';
            clientError.style.display = 'block';
        }
    });

    form?.addEventListener('submit', function (e) {
        const file = fileInput.files[0];
        if (!file) return;
        if (file.size > 5 * 1024 * 1024) {
            e.preventDefault();
            clientError.textContent = 'Berkas terlalu besar. Pilih PDF maksimal 5 MB.';
            clientError.style.display = 'block';
        }
    });
});
</script>
@endpush
