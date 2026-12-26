@extends('layouts.pengguna')

@section('title', 'Lamaran Saya & Detail Status')

@push('styles')
<style>
    .lamaran-header {
        margin-bottom: 20px;
    }

    .lamaran-breadcrumb {
        color: var(--muted);
        font-size: 12px;
        margin-bottom: 6px;
    }

    .lamaran-breadcrumb a:hover {
        color: var(--purple);
        text-decoration: underline;
    }

    .lamaran-title {
        color: var(--purple);
        font-size: 30px;
        line-height: 1.25;
        letter-spacing: -.6px;
        font-weight: 700;
        margin: 0 0 6px;
    }

    .lamaran-subtitle {
        font-size: 14px;
        color: var(--muted);
        margin: 0;
        line-height: 1.55;
    }

    .lamaran-alert {
        padding: 13px 16px;
        border-radius: 12px;
        margin-bottom: 18px;
        font-size: 13px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .lamaran-alert-success {
        background: var(--green-light);
        border: 1px solid #d2e2d6;
        color: var(--green);
    }

    .lamaran-alert-error {
        background: #fdf0f1;
        border: 1px solid #f2c6cb;
        color: #8f2d38;
    }

    .lamaran-banner {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 16px 18px;
        background: var(--green-light);
        border-radius: 12px;
        margin-bottom: 22px;
    }

    .lamaran-banner img {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
        margin-top: 1px;
    }

    .lamaran-banner strong {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 4px;
    }

    .lamaran-banner p {
        margin: 0;
        font-size: 12px;
        color: var(--muted);
        line-height: 1.55;
    }

    .panel-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 19px;
        padding: 24px;
        box-shadow: 0 7px 23px rgba(73, 54, 83, .035);
    }

    .panel-card h2 {
        margin: 0 0 16px;
        font-size: 18px;
        font-weight: 700;
        color: var(--purple);
    }

    .filter-form {
        display: flex;
        flex-direction: column;
        gap: 14px;
        margin-bottom: 18px;
    }

    .filter-fields {
        display: grid;
        grid-template-columns: 1.4fr 1fr;
        gap: 16px;
    }

    .filter-field label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 6px;
    }

    .filter-search-box {
        height: 42px;
        border: 1px solid var(--border);
        border-radius: 10px;
        background: #fff;
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 0 13px;
    }

    .filter-search-box:focus-within {
        border-color: var(--purple);
    }

    .filter-search-box img {
        width: 15px;
        height: 15px;
        opacity: .7;
        flex-shrink: 0;
    }

    .filter-search-box input {
        width: 100%;
        height: 100%;
        border: 0;
        outline: 0;
        background: transparent;
        font-size: 13px;
        color: var(--dark);
    }

    .filter-select {
        width: 100%;
        height: 42px;
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 0 13px;
        background: #fff;
        color: var(--dark);
        font-size: 13px;
        outline: none;
    }

    .filter-select:focus {
        border-color: var(--purple);
    }

    .filter-actions {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .btn-primary-plum {
        height: 38px;
        padding: 0 18px;
        border: 0;
        border-radius: 10px;
        background: var(--purple);
        color: #fff;
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .btn-primary-plum:hover {
        opacity: .92;
    }

    .btn-outline-soft {
        height: 38px;
        padding: 0 16px;
        border: 1px solid var(--border);
        border-radius: 10px;
        background: #fff;
        color: var(--dark);
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .btn-outline-soft:hover {
        background: var(--bg);
    }

    .table-wrap {
        overflow-x: auto;
    }

    .lamaran-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 620px;
    }

    .lamaran-table thead tr {
        background: var(--purple-light);
    }

    .lamaran-table th {
        text-align: left;
        padding: 11px 14px;
        font-size: 12px;
        font-weight: 600;
        color: var(--muted);
    }

    .lamaran-table th:first-child {
        border-radius: 10px 0 0 10px;
    }

    .lamaran-table th:last-child {
        border-radius: 0 10px 10px 0;
    }

    .lamaran-table td {
        padding: 14px;
        border-bottom: 1px solid var(--border);
        vertical-align: middle;
        font-size: 13px;
    }

    .lamaran-table tr.is-active {
        background: #faf6fc;
    }

    .lamaran-table td strong {
        display: block;
        color: var(--dark);
        font-size: 13px;
        margin-bottom: 2px;
    }

    .lamaran-table td span.sub {
        display: block;
        font-size: 12px;
        color: var(--muted);
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 600;
    }

    .status-pill.dikirim {
        background: var(--green-light);
        color: var(--green);
    }

    .status-pill.diseleksi {
        background: var(--purple-light);
        color: var(--purple);
    }

    .status-pill.diterima {
        background: var(--green-light);
        color: var(--green);
    }

    .status-pill.ditolak {
        background: var(--pink-light);
        color: #9b4658;
    }

    .status-pill.draft {
        background: #f8f0e2;
        color: #98601f;
    }

    .detail-link {
        color: var(--purple);
        font-size: 12.5px;
        font-weight: 600;
        white-space: nowrap;
    }

    .detail-link:hover {
        text-decoration: underline;
    }

    .empty-box {
        text-align: center;
        padding: 28px 18px;
        border: 1px dashed var(--border);
        border-radius: 14px;
        margin-top: 8px;
    }

    .empty-box h3 {
        margin: 0 0 6px;
        font-size: 15px;
        color: var(--dark);
    }

    .empty-box p {
        margin: 0 0 14px;
        font-size: 12.5px;
        color: var(--muted);
    }

    .detail-bottom-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.3fr) minmax(300px, 0.9fr);
        gap: 24px;
        margin-top: 22px;
        align-items: start;
    }

    .detail-col-left,
    .detail-col-right {
        display: flex;
        flex-direction: column;
        gap: 18px;
        min-width: 0;
    }

    .kv-row {
        padding: 13px 0;
        border-bottom: 1px solid var(--border);
    }

    .kv-row:last-of-type {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .kv-row .kv-label {
        display: block;
        font-size: 12px;
        color: var(--muted);
        margin-bottom: 4px;
    }

    .kv-row .kv-value {
        font-size: 13px;
        font-weight: 600;
        color: var(--dark);
        line-height: 1.5;
    }

    .notice-soft-amber {
        margin-top: 16px;
        background: #faf6eb;
        border: 1px solid #f0e1bf;
        border-radius: 12px;
        padding: 14px 16px;
    }

    .notice-soft-amber strong {
        display: block;
        font-size: 12.5px;
        color: var(--dark);
        margin-bottom: 4px;
    }

    .notice-soft-amber p {
        margin: 0;
        font-size: 12px;
        color: var(--muted);
        line-height: 1.5;
    }

    .timeline-row {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 14px;
        padding: 13px 0;
        border-bottom: 1px solid var(--border);
    }

    .timeline-row:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .timeline-left {
        display: flex;
        align-items: flex-start;
        gap: 10px;
    }

    .timeline-dot {
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: var(--bg);
        border: 1px solid var(--border);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 10px;
        color: var(--muted);
        flex-shrink: 0;
        margin-top: 2px;
    }

    .timeline-dot.done {
        background: var(--green);
        border-color: var(--green);
    }

    .timeline-dot.done img {
        width: 10px;
        height: 10px;
    }

    .timeline-left strong {
        display: block;
        font-size: 13px;
        color: var(--dark);
        margin-bottom: 2px;
    }

    .timeline-left p {
        margin: 0;
        font-size: 12px;
        color: var(--muted);
    }

    .timeline-time {
        font-size: 11.5px;
        color: var(--muted);
        white-space: nowrap;
    }

    .files-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 14px;
    }

    .files-table th {
        text-align: left;
        padding: 10px 12px;
        font-size: 12px;
        font-weight: 600;
        color: var(--muted);
        background: var(--purple-light);
    }

    .files-table th:first-child {
        border-radius: 8px 0 0 8px;
    }

    .files-table th:last-child {
        border-radius: 0 8px 8px 0;
    }

    .files-table td {
        padding: 12px;
        border-bottom: 1px solid var(--border);
        font-size: 12.5px;
        color: var(--dark);
    }

    .upload-picker {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        gap: 6px;
        padding: 18px 14px;
        border: 1.5px dashed #d3c6d8;
        border-radius: 12px;
        background: #fcfbfd;
        cursor: pointer;
        margin: 14px 0;
    }

    .upload-picker:hover {
        border-color: var(--purple);
        background: var(--purple-light);
    }

    .upload-picker img {
        width: 22px;
        height: 22px;
    }

    .upload-picker-btn {
        display: inline-flex;
        align-items: center;
        padding: 6px 12px;
        border-radius: 9px;
        border: 1px solid var(--border);
        background: #fff;
        font-size: 12px;
        font-weight: 600;
        color: var(--dark);
    }

    .file-preview-box {
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 10px 12px;
        font-size: 12.5px;
        color: var(--dark);
        margin-bottom: 6px;
    }

    .file-preview-box.invalid {
        border-color: #b75a6b;
        color: #8f2d38;
    }

    .field-error-text {
        font-size: 11.5px;
        color: #8f2d38;
        margin-bottom: 12px;
    }

    .consent-check {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        font-size: 12px;
        color: var(--dark);
        line-height: 1.45;
        margin: 10px 0 16px;
        cursor: pointer;
    }

    .consent-check input {
        margin-top: 2px;
        accent-color: var(--purple);
    }

    .confirm-modal-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(52, 44, 56, .45);
        z-index: 200;
        align-items: center;
        justify-content: center;
        padding: 16px;
    }

    .confirm-modal-backdrop.open {
        display: flex;
    }

    .confirm-modal-card {
        width: 100%;
        max-width: 400px;
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 18px;
        padding: 22px;
        box-shadow: 0 18px 42px rgba(31, 24, 38, .18);
    }

    .confirm-modal-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 10px;
    }

    .confirm-modal-head h3 {
        margin: 0;
        font-size: 16px;
        color: var(--purple);
    }

    .confirm-modal-card p {
        margin: 0 0 18px;
        font-size: 12.5px;
        color: var(--muted);
        line-height: 1.55;
    }

    .confirm-modal-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }

    @media (max-width: 960px) {
        .detail-bottom-grid,
        .filter-fields {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')

<div class="lamaran-header">
    <div class="lamaran-breadcrumb">
        Ruang saya / <a href="{{ route('lowongan.index') }}">Lowongan kerja</a> / U25
    </div>
    <h1 class="lamaran-title">Lamaran saya &amp; detail status</h1>
    <p class="lamaran-subtitle">
        Pantau berkas yang kamu ajukan. Penerimaan oleh sistem bukan hasil seleksi atau penerimaan kerja.
    </p>
</div>

@if(session('success'))
    <div class="lamaran-alert lamaran-alert-success">
        <span>{{ session('success') }}</span>
        <button type="button" onclick="this.parentElement.remove()" style="background:none;border:0;cursor:pointer;color:inherit;">✕</button>
    </div>
@endif

@if(session('error'))
    <div class="lamaran-alert lamaran-alert-error">
        <span>{{ session('error') }}</span>
        <button type="button" onclick="this.parentElement.remove()" style="background:none;border:0;cursor:pointer;color:inherit;">✕</button>
    </div>
@endif

@if($errors->any())
    <div class="lamaran-alert lamaran-alert-error">
        <span>{{ $errors->first() }}</span>
        <button type="button" onclick="this.parentElement.remove()" style="background:none;border:0;cursor:pointer;color:inherit;">✕</button>
    </div>
@endif

<section class="lamaran-banner">
    <img src="{{ asset('assets/icons/shield-check.svg') }}" alt="">
    <div>
        <strong>Seluruh riwayat lamaran tersimpan aman di akunmu</strong>
        <p>CV cukup memuat kemampuan dan pengalaman relevan; tanpa NIK, alamat lengkap, atau data keluarga. Jangan mengirim uang, PIN, atau kata sandi.</p>
    </div>
</section>

<section class="panel-card">
    <h2>Riwayat lamaran</h2>

    <form method="GET" action="{{ route('lowongan.lamaran.index') }}" class="filter-form">
        <div class="filter-fields">
            <div class="filter-field">
                <label for="filterSearch">Cari posisi / nomor lamaran</label>
                <div class="filter-search-box">
                    <img src="{{ asset('assets/icons/search.svg') }}" alt="">
                    <input
                        type="text"
                        id="filterSearch"
                        name="q"
                        value="{{ $filterSearch }}"
                        placeholder="Cari lamaranmu"
                    >
                </div>
            </div>
            <div class="filter-field">
                <label for="filterStatus">Status</label>
                <select id="filterStatus" name="status" class="filter-select">
                    <option value="">Semua status</option>
                    <option value="dikirim" {{ $filterStatus === 'dikirim' ? 'selected' : '' }}>Diterima sistem</option>
                    <option value="diseleksi" {{ $filterStatus === 'diseleksi' ? 'selected' : '' }}>Ditinjau</option>
                    <option value="diterima" {{ $filterStatus === 'diterima' ? 'selected' : '' }}>Diterima</option>
                    <option value="ditolak" {{ $filterStatus === 'ditolak' ? 'selected' : '' }}>Tidak lolos</option>
                </select>
            </div>
        </div>

        <div class="filter-actions">
            <button type="submit" class="btn-primary-plum">Terapkan filter</button>
            <a href="{{ route('lowongan.lamaran.index') }}" class="btn-outline-soft">Atur ulang</a>
        </div>
    </form>

    @if($lamaranList->isNotEmpty())
        <div class="table-wrap">
            <table class="lamaran-table">
                <thead>
                    <tr>
                        <th>Lamaran / tanggal</th>
                        <th>Posisi / instansi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($lamaranList as $item)
                        @php
                            $isSelected = $selectedLamaran && (int) $selectedLamaran->id_lamaran === (int) $item->id_lamaran;
                        @endphp
                        <tr class="{{ $isSelected ? 'is-active' : '' }}">
                            <td>
                                <strong>{{ $item->kode_lamaran }}</strong>
                                <span class="sub">{{ $item->tanggal_daftar_label }}</span>
                            </td>
                            <td>
                                <strong>{{ $item->judul_lowongan }}</strong>
                                <span class="sub">{{ $item->nama_perusahaan }} · {{ $item->lokasi_kerja }}</span>
                            </td>
                            <td>
                                <span class="status-pill {{ $item->status_lamaran }}">{{ $item->status_label }}</span>
                            </td>
                            <td>
                                <a href="{{ route('lowongan.lamaran.index', array_filter(['q' => $filterSearch, 'status' => $filterStatus, 'lamaran' => $item->id_lamaran])) }}"
                                   class="detail-link">
                                    Lihat detail →
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="empty-box">
            @if($totalLamaran > 0)
                <h3>Tidak ada lamaran yang cocok</h3>
                <p>Belum ada lamaran dengan status ini. Pilih status lain untuk melihat riwayatmu.</p>
                <a href="{{ route('lowongan.lamaran.index') }}" class="btn-outline-soft">Atur ulang filter</a>
            @else
                <h3>Belum ada lamaran kerja</h3>
                <p>Kamu belum mengirim lamaran pada posisi mana pun. Jelajahi lowongan terbuka untuk mulai melamar.</p>
                <a href="{{ route('lowongan.index') }}" class="btn-primary-plum">Lihat daftar lowongan</a>
            @endif
        </div>
    @endif
</section>

@if($selectedLamaran)
    <div class="detail-bottom-grid">
        <div class="detail-col-left">
            <section class="panel-card">
                <h2>Detail lamaran · {{ $selectedLamaran->kode_lamaran }}</h2>
                <div style="margin-bottom:14px;">
                    <span class="status-pill {{ $selectedLamaran->status_lamaran }}">{{ $selectedLamaran->status_label }}</span>
                </div>

                <div style="margin-bottom:12px;">
                    <strong style="display:block; font-size:15px; color:var(--dark); margin-bottom:3px;">
                        {{ $selectedLamaran->judul_lowongan }}
                    </strong>
                    <span style="font-size:12.5px; color:var(--muted);">
                        {{ $selectedLamaran->nama_perusahaan }} · {{ $selectedLamaran->lokasi_kerja }}
                    </span>
                </div>

                <div class="kv-row">
                    <span class="kv-label">Tanggal pengajuan</span>
                    <span class="kv-value">{{ $selectedLamaran->tanggal_daftar_label }}</span>
                </div>

                <div class="kv-row">
                    <span class="kv-label">Nama / kontak aman</span>
                    <span class="kv-value">{{ $pengguna->nama_pengguna }} · {{ $maskedEmail }}</span>
                </div>

                <div class="kv-row">
                    <span class="kv-label">Syarat ringkas posisi</span>
                    <span class="kv-value">{{ $selectedLamaran->persyaratan_ringkas }}</span>
                </div>

                <div class="kv-row">
                    <span class="kv-label">Berkas diterima sistem</span>
                    <span class="kv-value">{{ $selectedLamaran->nama_berkas_cv }} · PDF · {{ $selectedLamaran->ukuran_cv_label }}</span>
                </div>

                @if($selectedLamaran->status_lamaran === 'dikirim')
                    <div class="notice-soft-amber">
                        <strong>Belum ada hasil seleksi</strong>
                        <p>Lamaran tercatat di sistem dan belum ditinjau. Ini bukan konfirmasi diterima bekerja atau undangan wawancara.</p>
                    </div>
                @endif
            </section>

            <section class="panel-card">
                <h2>Perjalanan lamaran</h2>

                <div class="timeline-row">
                    <div class="timeline-left">
                        <span class="timeline-dot done">
                            <img src="{{ asset('assets/icons/check.svg') }}" alt="">
                        </span>
                        <div>
                            <strong>Berkas diterima sistem</strong>
                            <p>{{ $selectedLamaran->nama_berkas_cv }} · {{ $selectedLamaran->ukuran_cv_label }} tercatat untuk {{ $selectedLamaran->kode_lamaran }}.</p>
                        </div>
                    </div>
                    <span class="timeline-time">{{ $selectedLamaran->tanggal_daftar_label }}</span>
                </div>

                @php
                    $isReviewed = in_array($selectedLamaran->status_lamaran, ['diseleksi', 'diterima', 'ditolak'], true);
                    $hasResult = in_array($selectedLamaran->status_lamaran, ['diterima', 'ditolak'], true);
                @endphp

                <div class="timeline-row">
                    <div class="timeline-left">
                        <span class="timeline-dot {{ $isReviewed ? 'done' : '' }}">
                            @if($isReviewed)
                                <img src="{{ asset('assets/icons/check.svg') }}" alt="">
                            @else
                                ◷
                            @endif
                        </span>
                        <div>
                            <strong>Peninjauan</strong>
                            <p>{{ $isReviewed ? 'Berkas telah masuk tahap peninjauan.' : 'Belum ada hasil pemeriksaan dari pemberi kerja.' }}</p>
                        </div>
                    </div>
                    <span class="timeline-time">{{ $isReviewed ? 'Diproses' : 'Belum dimulai' }}</span>
                </div>

                <div class="timeline-row">
                    <div class="timeline-left">
                        <span class="timeline-dot {{ $hasResult ? 'done' : '' }}">
                            @if($hasResult)
                                <img src="{{ asset('assets/icons/check.svg') }}" alt="">
                            @else
                                ◷
                            @endif
                        </span>
                        <div>
                            <strong>Hasil seleksi</strong>
                            <p>
                                @if($selectedLamaran->status_lamaran === 'diterima')
                                    Lamaran dinyatakan lolos ke tahap tindak lanjut.
                                @elseif($selectedLamaran->status_lamaran === 'ditolak')
                                    Lamaran belum lolos pada periode rekrutmen ini.
                                @else
                                    Hasil ditampilkan hanya setelah tersedia. Tidak ada jaminan lolos.
                                @endif
                            </p>
                        </div>
                    </div>
                    <span class="timeline-time">{{ $hasResult ? $selectedLamaran->status_label : 'Belum tersedia' }}</span>
                </div>
            </section>

            <section class="panel-card">
                <h2>Riwayat berkas</h2>
                <table class="files-table">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Berkas</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>{{ $selectedLamaran->tanggal_daftar_label }}</td>
                            <td>{{ $selectedLamaran->nama_berkas_cv }} · {{ $selectedLamaran->ukuran_cv_label }}</td>
                            <td>Berkas berlaku</td>
                        </tr>
                    </tbody>
                </table>
                <a href="{{ route('lowongan.lamaran.cv', $selectedLamaran->id_lamaran) }}"
                   target="_blank"
                   class="btn-outline-soft">
                    Lihat berkas
                </a>
            </section>

            <div class="lamaran-banner" style="margin-bottom:0;">
                <img src="{{ asset('assets/icons/shield-check.svg') }}" alt="">
                <div>
                    <strong>Notifikasi aman</strong>
                    <p>Ada pembaruan lamaran di AMANKAN. Rincian CV, kontak, dan hasil tidak dicantumkan di luar akun.</p>
                </div>
            </div>
        </div>

        <div class="detail-col-right">
            <section class="panel-card">
                <h2>Ganti CV · {{ $selectedLamaran->kode_lamaran }}</h2>
                <div style="margin-bottom:12px;">
                    <span class="status-pill {{ $selectedLamaran->bisa_ganti_cv ? 'draft' : 'diseleksi' }}">
                        {{ $selectedLamaran->bisa_ganti_cv ? 'Belum ditinjau' : $selectedLamaran->status_label }}
                    </span>
                </div>

                @if($selectedLamaran->bisa_ganti_cv)
                    <p style="font-size:12.5px; color:var(--muted); line-height:1.55; margin:0 0 14px;">
                        Penggantian hanya tersedia selama lamaran belum ditinjau. Berkas lama tetap berlaku sampai pengganti disimpan.
                    </p>

                    <div class="kv-row" style="padding-top:0;">
                        <span class="kv-label">CV saat ini</span>
                        <span class="kv-value">{{ $selectedLamaran->nama_berkas_cv }} · {{ $selectedLamaran->ukuran_cv_label }} · {{ $selectedLamaran->tanggal_daftar_label }}</span>
                    </div>

                    <form id="formGantiCv"
                          action="{{ route('lowongan.lamaran.gantiCv', $selectedLamaran->id_lamaran) }}"
                          method="POST"
                          enctype="multipart/form-data">
                        @csrf

                        <label for="berkas_cv_pengganti" class="upload-picker">
                            <img src="{{ asset('assets/icons/upload-cloud.svg') }}" alt="">
                            <span class="upload-picker-btn">Pilih PDF pengganti</span>
                            <span style="font-size:11.5px; color:var(--muted);">PDF · maksimal 5 MB</span>
                        </label>
                        <input type="file"
                               id="berkas_cv_pengganti"
                               name="berkas_cv_pengganti"
                               accept="application/pdf,.pdf"
                               style="display:none;"
                               required>

                        <div id="gantiCvFileBox" class="file-preview-box" style="display:none;"></div>
                        <div id="gantiCvError" class="field-error-text" style="display:none;"></div>

                        <label class="consent-check">
                            <input type="checkbox" id="persetujuan_ganti_cv" name="persetujuan_ganti_cv" value="1" required>
                            <span>Saya setuju CV pengganti digunakan untuk proses lamaran posisi ini.</span>
                        </label>

                        <div style="display:flex; gap:10px;">
                            <button type="button" id="btnOpenConfirmGantiCv" class="btn-primary-plum" style="flex:1;">
                                Simpan pengganti
                            </button>
                            <a href="{{ route('lowongan.lamaran.index', ['lamaran' => $selectedLamaran->id_lamaran]) }}"
                               class="btn-outline-soft">
                                Batal
                            </a>
                        </div>
                    </form>
                @else
                    <p style="font-size:12.5px; color:var(--muted); line-height:1.55; margin:0;">
                        Penggantian CV dinonaktifkan karena lamaran ini sudah masuk status <strong>{{ $selectedLamaran->status_label }}</strong>.
                    </p>
                @endif
            </section>
        </div>
    </div>

    <div id="confirmGantiCvModal" class="confirm-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="modalGantiCvTitle">
        <div class="confirm-modal-card">
            <div class="confirm-modal-head">
                <h3 id="modalGantiCvTitle">Ganti CV untuk lamaran ini?</h3>
                <button type="button" id="btnCloseConfirmModal" style="background:none;border:0;cursor:pointer;font-size:16px;color:var(--muted);">✕</button>
            </div>
            <p>
                CV pengganti hanya dipakai untuk {{ $selectedLamaran->kode_lamaran }}. Pastikan PDF maksimal 5 MB dan persetujuan sudah dipilih.
            </p>
            <div class="confirm-modal-actions">
                <button type="button" id="btnCancelConfirmModal" class="btn-outline-soft">Batal</button>
                <button type="button" id="btnSubmitConfirmModal" class="btn-primary-plum">Konfirmasi pengganti</button>
            </div>
        </div>
    </div>
@endif

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const inputFile = document.getElementById('berkas_cv_pengganti');
    const fileBox = document.getElementById('gantiCvFileBox');
    const errorBox = document.getElementById('gantiCvError');
    const consent = document.getElementById('persetujuan_ganti_cv');
    const openBtn = document.getElementById('btnOpenConfirmGantiCv');
    const modal = document.getElementById('confirmGantiCvModal');
    const closeBtn = document.getElementById('btnCloseConfirmModal');
    const cancelBtn = document.getElementById('btnCancelConfirmModal');
    const confirmBtn = document.getElementById('btnSubmitConfirmModal');
    const form = document.getElementById('formGantiCv');

    if (!inputFile || !form) return;

    function validateSelectedFile() {
        const file = inputFile.files[0];
        if (!file) {
            errorBox.textContent = 'Pilih berkas PDF pengganti terlebih dahulu.';
            errorBox.style.display = 'block';
            return false;
        }
        const maxBytes = 5 * 1024 * 1024;
        const isPdf = file.type === 'application/pdf' || file.name.toLowerCase().endsWith('.pdf');
        const sizeLabel = file.size >= 1024 * 1024
            ? (file.size / (1024 * 1024)).toFixed(1) + ' MB'
            : Math.max(1, Math.round(file.size / 1024)) + ' KB';

        fileBox.textContent = file.name + ' · ' + sizeLabel;
        fileBox.style.display = 'block';

        if (!isPdf) {
            fileBox.classList.add('invalid');
            errorBox.textContent = 'Berkas harus berformat PDF.';
            errorBox.style.display = 'block';
            return false;
        }

        if (file.size > maxBytes) {
            fileBox.classList.add('invalid');
            errorBox.textContent = 'Berkas terlalu besar. Pilih PDF maksimal 5 MB; pengganti belum diunggah.';
            errorBox.style.display = 'block';
            return false;
        }

        fileBox.classList.remove('invalid');
        errorBox.style.display = 'none';
        return true;
    }

    inputFile.addEventListener('change', validateSelectedFile);

    openBtn?.addEventListener('click', function () {
        if (!validateSelectedFile()) return;
        if (!consent.checked) {
            errorBox.textContent = 'Persetujuan wajib dipilih sebelum menyimpan pengganti.';
            errorBox.style.display = 'block';
            return;
        }
        errorBox.style.display = 'none';
        modal.classList.add('open');
    });

    function closeModal() {
        modal.classList.remove('open');
    }

    closeBtn?.addEventListener('click', closeModal);
    cancelBtn?.addEventListener('click', closeModal);
    confirmBtn?.addEventListener('click', function () {
        form.submit();
    });
});
</script>
@endpush
