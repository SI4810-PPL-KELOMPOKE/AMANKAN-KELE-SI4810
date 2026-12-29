@extends('layouts.pengguna')

@section('title', 'Lowongan Pekerjaan')

@push('styles')
<style>
    .job-intro {
        margin-bottom: 25px;
    }

    .breadcrumb {
        color: var(--muted);
        font-size: 12px;
        margin-bottom: 8px;
    }

    .job-page-title {
        color: var(--purple);
        font-size: 30px;
        line-height: 1.25;
        letter-spacing: -.6px;
        font-weight: 700;
        margin: 0 0 7px;
    }

    .job-page-subtitle {
        font-size: 14px;
        color: var(--muted);
        line-height: 1.55;
        margin: 0;
    }

    .job-alert {
        padding: 13px 16px;
        border-radius: 12px;
        margin-bottom: 18px;
        font-size: 13px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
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

    .job-notice {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 17px 18px;
        background: var(--green-light);
        border-radius: 12px;
        margin-bottom: 25px;
    }

    .job-notice img {
        width: 21px;
        height: 21px;
        flex-shrink: 0;
        margin-top: 1px;
    }

    .job-notice-content strong {
        display: block;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 5px;
        color: var(--dark);
    }

    .job-notice-content p {
        font-size: 12px;
        line-height: 1.55;
        margin: 0;
        color: var(--muted);
    }

    .job-filter {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 24px;
    }

    .filter-group {
        min-width: 0;
    }

    .filter-group label {
        display: block;
        font-size: 12px;
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 8px;
    }

    .filter-search,
    .filter-select {
        width: 100%;
        height: 44px;
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 8px;
        color: var(--muted);
    }

    .filter-search {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 0 13px;
    }

    .filter-search img {
        width: 15px;
        height: 15px;
        flex-shrink: 0;
        opacity: .7;
    }

    .filter-search input {
        width: 100%;
        height: 100%;
        border: 0;
        outline: 0;
        background: transparent;
        color: var(--dark);
        font-size: 13px;
    }

    .filter-search:focus-within,
    .filter-select:focus {
        border-color: var(--purple);
        outline: none;
    }

    .filter-select {
        padding: 0 13px;
        font-size: 13px;
        outline: none;
        cursor: pointer;
    }

    .job-layout {
        display: grid;
        grid-template-columns: minmax(0, 740px) minmax(280px, 360px);
        gap: 24px;
        align-items: start;
    }

    .job-list {
        min-width: 0;
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .job-card {
        width: 100%;
        min-height: 216px;
        padding: 24px 21px 21px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 19px;
        box-shadow: 0 7px 23px rgba(73, 54, 83, .035);
    }

    .job-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }

    .job-company {
        display: flex;
        align-items: center;
        gap: 15px;
        min-width: 0;
    }

    .company-icon {
        width: 46px;
        height: 46px;
        border-radius: 13px;
        background: var(--green-light);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .company-icon img {
        width: 22px;
        height: 22px;
    }

    .job-heading {
        min-width: 0;
    }

    .job-heading h2 {
        color: var(--purple);
        font-size: 20px;
        font-weight: 700;
        line-height: 1.25;
        letter-spacing: -.3px;
        margin: 0 0 5px;
    }

    .job-heading p {
        color: var(--muted);
        font-size: 13px;
        margin: 0;
    }

    .job-sample {
        color: var(--purple);
        background: var(--purple-light);
        border-radius: 30px;
        font-size: 11px;
        padding: 5px 10px;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .job-location {
        color: var(--dark);
        font-size: 13px;
        margin: 20px 0 0;
        line-height: 1.5;
    }

    .job-requirement {
        color: var(--muted);
        font-size: 12px;
        margin: 17px 0 0;
        line-height: 1.5;
    }

    .job-card-bottom {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 18px;
    }

    .job-deadline {
        color: var(--muted);
        font-size: 11px;
    }

    .job-detail-button {
        height: 35px;
        padding: 0 13px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 12px;
        color: var(--purple);
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .job-detail-button:hover {
        background: var(--purple-light);
    }

    .job-right {
        display: flex;
        flex-direction: column;
        gap: 22px;
        min-width: 0;
    }

    .side-panel {
        display: block;
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 19px;
        padding: 21px;
        box-shadow: 0 7px 23px rgba(73, 54, 83, .035);
    }

    .side-panel-clickable {
        transition: border-color .15s ease;
    }

    .side-panel-clickable:hover {
        border-color: #d3c2db;
    }

    .side-panel h2 {
        margin: 0 0 17px;
        font-size: 17px;
        line-height: 1.35;
        letter-spacing: -.25px;
        color: var(--purple);
        font-weight: 700;
    }

    .application-badge {
        display: inline-block;
        color: var(--green);
        background: var(--green-light);
        padding: 5px 10px;
        border-radius: 30px;
        font-size: 11px;
        margin-bottom: 16px;
    }

    .application-job {
        display: block;
        font-weight: 600;
        font-size: 13px;
        margin-bottom: 20px;
    }

    .application-company {
        color: var(--muted);
        font-size: 12px;
        margin: 0 0 17px;
    }

    .application-date {
        color: var(--muted);
        font-size: 11px;
        margin: 0 0 18px;
    }

    .application-description {
        color: var(--dark);
        font-size: 12px;
        line-height: 1.55;
        margin: 0;
    }

    .tip-item {
        padding: 15px 0;
        border-bottom: 1px solid var(--border);
    }

    .tip-item:first-child {
        padding-top: 12px;
    }

    .tip-item:last-child {
        padding-bottom: 0;
        border-bottom: 0;
    }

    .tip-item strong {
        display: block;
        color: var(--dark);
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .tip-item p {
        color: var(--muted);
        font-size: 12px;
        line-height: 1.6;
        margin: 0;
    }

    .job-empty {
        display: none;
        background: #fff;
        padding: 35px 20px;
        border: 1px solid var(--border);
        border-radius: 16px;
        text-align: center;
    }

    .job-empty h3 {
        color: var(--purple);
        font-size: 16px;
        margin: 0 0 8px;
    }

    .job-empty p {
        font-size: 12px;
        color: var(--muted);
        margin: 0;
        line-height: 1.6;
    }

    @media (max-width: 1100px) {
        .job-layout {
            grid-template-columns: minmax(0, 1fr) 310px;
        }
    }

    @media (max-width: 900px) {
        .job-layout {
            grid-template-columns: 1fr;
        }

        .job-right {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 650px) {
        .job-page-title {
            font-size: 23px;
        }

        .job-page-subtitle {
            font-size: 12px;
        }

        .job-filter {
            grid-template-columns: 1fr;
            gap: 14px;
        }

        .job-right {
            grid-template-columns: 1fr;
        }

        .job-card {
            padding: 19px 17px;
        }

        .job-heading h2 {
            font-size: 17px;
        }

        .job-sample {
            font-size: 10px;
            padding: 5px 8px;
        }
    }
</style>
@endpush

@section('content')

<section class="job-intro">
    <div class="breadcrumb">
        Pemberdayaan / Lowongan kerja
    </div>
    <h1 class="job-page-title">Peluang untuk langkah berikutnya.</h1>
    <p class="job-page-subtitle">
        Jelajahi pekerjaan sesuai kemampuan, wilayah, dan waktu yang tersedia.
    </p>
</section>

@if(session('success'))
    <div class="job-alert job-alert-success">
        <span>{{ session('success') }}</span>
        <button type="button" onclick="this.parentElement.remove()" style="background:none;border:0;cursor:pointer;color:inherit;">✕</button>
    </div>
@endif

@if(session('error'))
    <div class="job-alert job-alert-error">
        <span>{{ session('error') }}</span>
        <button type="button" onclick="this.parentElement.remove()" style="background:none;border:0;cursor:pointer;color:inherit;">✕</button>
    </div>
@endif

<section class="job-notice">
    <img src="{{ asset('assets/icons/briefcase-business.svg') }}" alt="">
    <div class="job-notice-content">
        <strong>Peluang kerja tanpa biaya pendaftaran</strong>
        <p>
            Jangan mengirim uang, PIN, atau kata sandi untuk proses rekrutmen.
            Seluruh lowongan di tampilan ini adalah data contoh, bukan penawaran kerja nyata.
        </p>
    </div>
</section>

<section class="job-filter">
    <div class="filter-group">
        <label for="searchJob">Posisi atau kata kunci</label>
        <div class="filter-search">
            <img src="{{ asset('assets/icons/search.svg') }}" alt="">
            <input type="text" id="searchJob" placeholder="Apa yang ingin kamu kerjakan?">
        </div>
    </div>

    <div class="filter-group">
        <label for="filterLocation">Lokasi</label>
        <select class="filter-select" id="filterLocation">
            <option value="">Semua wilayah</option>
            @foreach($lokasiOptions as $lok)
                <option value="{{ strtolower($lok) }}">{{ $lok }}</option>
            @endforeach
        </select>
    </div>

    <div class="filter-group">
        <label for="filterType">Jenis pekerjaan</label>
        <select class="filter-select" id="filterType">
            <option value="">Semua jenis</option>
            @foreach($jenisOptions as $jns)
                <option value="{{ strtolower($jns) }}">{{ $jns }}</option>
            @endforeach
        </select>
    </div>
</section>

<div class="job-layout">
    <section class="job-list" id="jobList">
        @forelse($lowongans as $item)
            @php
                $searchText = strtolower($item->judul_lowongan . ' ' . $item->nama_perusahaan . ' ' . $item->persyaratan_ringkas . ' ' . $item->lokasi_ringkas);
            @endphp
            <article
                class="job-card"
                data-search="{{ $searchText }}"
                data-location="{{ strtolower($item->lokasi_ringkas) }}"
                data-type="{{ strtolower($item->jenis_pekerjaan) }}"
            >
                <div>
                    <div class="job-card-top">
                        <div class="job-company">
                            <div class="company-icon">
                                <img src="{{ asset('assets/icons/briefcase-business.svg') }}" alt="">
                            </div>
                            <div class="job-heading">
                                <h2>{{ $item->judul_lowongan }}</h2>
                                <p>{{ $item->nama_perusahaan }}</p>
                            </div>
                        </div>

                        @if($isSampleMode || !empty($item->is_sample))
                            <span class="job-sample">Data contoh</span>
                        @endif
                    </div>

                    <p class="job-location">
                        {{ $item->lokasi_ringkas }} · {{ $item->jenis_pekerjaan }}
                    </p>

                    <p class="job-requirement">
                        {{ $item->persyaratan_ringkas }}
                    </p>
                </div>

                <div class="job-card-bottom">
                    <span class="job-deadline">
                        Tenggat: {{ $item->batas_pendaftaran_label }}
                    </span>

                    <a href="{{ route('lowongan.show', $item->id_lowongan) }}" class="job-detail-button">
                        Lihat detail
                    </a>
                </div>
            </article>
        @empty
            <div class="job-empty" style="display: block;">
                <h3>Belum ada lowongan yang dibuka saat ini.</h3>
                <p>Silakan periksa kembali secara berkala untuk peluang terbaru.</p>
            </div>
        @endforelse

        <div class="job-empty" id="jobEmpty">
            <h3>Belum ada lowongan yang sesuai.</h3>
            <p>Coba ubah kata kunci, lokasi, atau jenis pekerjaan.</p>
        </div>
    </section>

    <aside class="job-right">
        <a href="{{ route('lowongan.lamaran.index', $lamaranTerbaru ? ['lamaran' => $lamaranTerbaru->id_lamaran] : []) }}"
           class="side-panel side-panel-clickable">
            <h2>Lamaran saya</h2>

            @if($lamaranTerbaru)
                <span class="application-badge">
                    {{ $lamaranTerbaru->status_label }}
                </span>

                <strong class="application-job">
                    {{ $lamaranTerbaru->judul_lowongan }}
                </strong>

                <p class="application-company">
                    {{ $lamaranTerbaru->nama_perusahaan }}
                </p>

                <p class="application-date">
                    Diajukan {{ $lamaranTerbaru->tanggal_daftar_label }} · {{ $lamaranTerbaru->kode_lamaran }}
                </p>

                <p class="application-description">
                    Belum ada hasil seleksi. Penerimaan lamaran bukan konfirmasi diterima bekerja.
                </p>
            @else
                <span class="application-badge">
                    Belum ada lamaran
                </span>

                <strong class="application-job">
                    Belum ada posisi dilamar
                </strong>

                <p class="application-description">
                    Pilih salah satu lowongan lalu klik Lihat detail untuk mengajukan lamaran.
                </p>
            @endif
        </a>

        <section class="side-panel">
            <h2>Siapkan langkahmu</h2>

            <div class="tip-item">
                <strong>Perbarui CV</strong>
                <p>Tulis pengalaman yang relevan, termasuk kegiatan komunitas.</p>
            </div>

            <div class="tip-item">
                <strong>Kenali kebutuhan posisi</strong>
                <p>Baca persyaratan dan lokasi kerja sebelum melamar.</p>
            </div>

            <div class="tip-item">
                <strong>Jaga data pribadi</strong>
                <p>Bagikan dokumen hanya yang diperlukan.</p>
            </div>
        </section>
    </aside>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchJob');
    const locationFilter = document.getElementById('filterLocation');
    const typeFilter = document.getElementById('filterType');
    const jobCards = document.querySelectorAll('.job-card');
    const emptyState = document.getElementById('jobEmpty');

    function filterJobs() {
        const keyword = searchInput.value.toLowerCase().trim();
        const location = locationFilter.value.toLowerCase();
        const type = typeFilter.value.toLowerCase();

        let visibleJobs = 0;

        jobCards.forEach(function (card) {
            const jobSearch = (card.dataset.search || '').toLowerCase();
            const jobLocation = (card.dataset.location || '').toLowerCase();
            const jobType = (card.dataset.type || '').toLowerCase();

            const matchesKeyword = keyword === '' || jobSearch.includes(keyword);
            const matchesLocation = location === '' || jobLocation === location;
            const matchesType = type === '' || jobType === type;

            const show = matchesKeyword && matchesLocation && matchesType;
            card.style.display = show ? 'flex' : 'none';
            if (show) visibleJobs++;
        });

        if (emptyState && jobCards.length > 0) {
            emptyState.style.display = visibleJobs === 0 ? 'block' : 'none';
        }
    }

    searchInput?.addEventListener('input', filterJobs);
    locationFilter?.addEventListener('change', filterJobs);
    typeFilter?.addEventListener('change', filterJobs);
});
</script>
@endpush
