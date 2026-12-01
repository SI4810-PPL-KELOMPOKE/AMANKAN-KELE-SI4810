
@extends('layouts.pengguna')

@section('title', 'Lowongan Pekerjaan')

@push('styles')
<style>
    /* PENGANTAR */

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

    /* INFORMASI KEAMANAN */

    .job-notice {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 17px 18px;
        background: var(--green-light);
        border-radius: 12px;
        margin-bottom: 25px;
    }

    .job-notice svg {
        width: 21px;
        height: 21px;
        flex-shrink: 0;
        stroke: var(--purple);
        fill: none;
        stroke-width: 1.4;
    }

    .job-notice-content {
        min-width: 0;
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

    /* FILTER */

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

    .filter-search svg {
        width: 15px;
        height: 15px;
        flex-shrink: 0;
        fill: none;
        stroke: var(--muted);
        stroke-width: 1.6;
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

    /* GRID LOWONGAN */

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

    /* KARTU LOWONGAN */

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

    .company-icon svg {
        width: 23px;
        height: 23px;
        fill: none;
        stroke: var(--muted);
        stroke-width: 1.35;
        stroke-linecap: round;
        stroke-linejoin: round;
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

    /* SIDEBAR KANAN */

    .job-right {
        display: flex;
        flex-direction: column;
        gap: 22px;
        min-width: 0;
    }

    .side-panel {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 19px;
        padding: 21px;
        box-shadow: 0 7px 23px rgba(73, 54, 83, .035);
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

    /* PANDUAN */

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

    /* EMPTY STATE */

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

    /* RESPONSIVE */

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

<!-- PENGANTAR HALAMAN -->
<section class="job-intro">

    <div class="breadcrumb">
        Pemberdayaan / Lowongan kerja
    </div>

    <h1 class="job-page-title">
        Peluang untuk langkah berikutnya.
    </h1>

    <p class="job-page-subtitle">
        Jelajahi pekerjaan sesuai kemampuan, wilayah, dan waktu yang tersedia.
    </p>

</section>


<!-- INFORMASI KEAMANAN -->
<section class="job-notice">

    <svg viewBox="0 0 24 24">
        <rect x="3" y="7" width="18" height="14" rx="2"/>
        <path d="M8 7V4h8v3M3 12h18M10 12v2h4v-2"/>
    </svg>

    <div class="job-notice-content">

        <strong>
            Peluang kerja tanpa biaya pendaftaran
        </strong>

        <p>
            Jangan mengirim uang, PIN, atau kata sandi untuk proses rekrutmen.
            Seluruh lowongan di tampilan ini adalah data contoh, bukan penawaran kerja nyata.
        </p>

    </div>

</section>


<!-- FILTER -->
<section class="job-filter">

    <div class="filter-group">

        <label for="searchJob">
            Posisi atau kata kunci
        </label>

        <div class="filter-search">

            <svg viewBox="0 0 24 24">
                <circle cx="10.8" cy="10.8" r="6.3"/>
                <path d="m16 16 4 4"/>
            </svg>

            <input
                type="text"
                id="searchJob"
                placeholder="Apa yang ingin kamu kerjakan?"
            >

        </div>

    </div>


    <div class="filter-group">

        <label for="filterLocation">
            Lokasi
        </label>

        <select class="filter-select" id="filterLocation">

            <option value="">Semua wilayah</option>
            <option value="kota bandung">Kota Bandung</option>
            <option value="jarak jauh">Jarak jauh</option>
            <option value="kabupaten bandung">Kabupaten Bandung</option>

        </select>

    </div>


    <div class="filter-group">

        <label for="filterType">
            Jenis pekerjaan
        </label>

        <select class="filter-select" id="filterType">

            <option value="">Semua jenis</option>
            <option value="penuh waktu">Penuh waktu</option>
            <option value="paruh waktu">Paruh waktu</option>
            <option value="kontrak">Kontrak</option>

        </select>

    </div>

</section>


<!-- KONTEN UTAMA -->
<div class="job-layout">

    <!-- DAFTAR LOWONGAN -->
    <section class="job-list" id="jobList">


        <!-- LOWONGAN 1 -->
        <article
            class="job-card"
            data-search="staf administrasi koperasi tumbuh bersama pengolah kata spreadsheet"
            data-location="kota bandung"
            data-type="penuh waktu"
        >

            <div>

                <div class="job-card-top">

                    <div class="job-company">

                        <div class="company-icon">
                            <svg viewBox="0 0 24 24">
                                <rect x="3" y="7" width="18" height="14" rx="2"/>
                                <path d="M8 7V4h8v3M3 12h18M10 12v2h4v-2"/>
                            </svg>
                        </div>

                        <div class="job-heading">

                            <h2>Staf administrasi</h2>

                            <p>Koperasi Tumbuh Bersama</p>

                        </div>

                    </div>

                    <span class="job-sample">Data contoh</span>

                </div>

                <p class="job-location">
                    Kota Bandung · Penuh waktu
                </p>

                <p class="job-requirement">
                    SMA/SMK · Pengolah kata &amp; spreadsheet
                </p>

            </div>

            <div class="job-card-bottom">

                <span class="job-deadline">
                    Tenggat: 20 November 2026
                </span>

                <a href="#" class="job-detail-button">
                    Lihat detail
                </a>

            </div>

        </article>


        <!-- LOWONGAN 2 -->
        <article
            class="job-card"
            data-search="admin toko daring studio reka perempuan komunikasi tertulis dasar marketplace"
            data-location="jarak jauh"
            data-type="paruh waktu"
        >

            <div>

                <div class="job-card-top">

                    <div class="job-company">

                        <div class="company-icon">
                            <svg viewBox="0 0 24 24">
                                <rect x="3" y="7" width="18" height="14" rx="2"/>
                                <path d="M8 7V4h8v3M3 12h18M10 12v2h4v-2"/>
                            </svg>
                        </div>

                        <div class="job-heading">

                            <h2>Admin toko daring</h2>

                            <p>Studio Reka Perempuan</p>

                        </div>

                    </div>

                    <span class="job-sample">Data contoh</span>

                </div>

                <p class="job-location">
                    Jarak jauh · Paruh waktu
                </p>

                <p class="job-requirement">
                    Komunikasi tertulis · Dasar marketplace
                </p>

            </div>

            <div class="job-card-bottom">

                <span class="job-deadline">
                    Tenggat: 25 November 2026
                </span>

                <a href="#" class="job-detail-button">
                    Lihat detail
                </a>

            </div>

        </article>


        <!-- LOWONGAN 3 -->
        <article
            class="job-card"
            data-search="asisten produksi kriya rumah kriya lestari kerajinan tangan"
            data-location="kabupaten bandung"
            data-type="kontrak"
        >

            <div>

                <div class="job-card-top">

                    <div class="job-company">

                        <div class="company-icon">
                            <svg viewBox="0 0 24 24">
                                <rect x="3" y="7" width="18" height="14" rx="2"/>
                                <path d="M8 7V4h8v3M3 12h18M10 12v2h4v-2"/>
                            </svg>
                        </div>

                        <div class="job-heading">

                            <h2>Asisten produksi kriya</h2>

                            <p>Rumah Kriya Lestari</p>

                        </div>

                    </div>

                    <span class="job-sample">Data contoh</span>

                </div>

                <p class="job-location">
                    Kabupaten Bandung · Kontrak
                </p>

                <p class="job-requirement">
                    Teliti · Minat pada kerajinan tangan
                </p>

            </div>

            <div class="job-card-bottom">

                <span class="job-deadline">
                    Tenggat: 28 November 2026
                </span>

                <a href="#" class="job-detail-button">
                    Lihat detail
                </a>

            </div>

        </article>


        <!-- HASIL KOSONG -->
        <div class="job-empty" id="jobEmpty">

            <h3>Belum ada lowongan yang sesuai.</h3>

            <p>
                Coba ubah kata kunci, lokasi, atau jenis pekerjaan.
            </p>

        </div>

    </section>


    <!-- PANEL KANAN -->
    <aside class="job-right">


        <!-- LAMARAN SAYA -->
        <section class="side-panel">

            <h2>Lamaran saya</h2>

            <span class="application-badge">
                Diterima sistem
            </span>

            <strong class="application-job">
                Staf administrasi
            </strong>

            <p class="application-company">
                Koperasi Tumbuh Bersama
            </p>

            <p class="application-date">
                Diajukan 2 November 2026 · LM-0042
            </p>

            <p class="application-description">
                Belum ada hasil seleksi. Penerimaan lamaran bukan konfirmasi diterima bekerja.
            </p>

        </section>


        <!-- PERSIAPAN LAMARAN -->
        <section class="side-panel">

            <h2>Siapkan langkahmu</h2>

            <div class="tip-item">

                <strong>Perbarui CV</strong>

                <p>
                    Tulis pengalaman yang relevan, termasuk kegiatan komunitas.
                </p>

            </div>

            <div class="tip-item">

                <strong>Kenali kebutuhan posisi</strong>

                <p>
                    Baca persyaratan dan lokasi kerja sebelum melamar.
                </p>

            </div>

            <div class="tip-item">

                <strong>Jaga data pribadi</strong>

                <p>
                    Bagikan dokumen hanya yang diperlukan.
                </p>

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

            const jobSearch = card.dataset.search.toLowerCase();
            const jobLocation = card.dataset.location.toLowerCase();
            const jobType = card.dataset.type.toLowerCase();

            const matchesKeyword =
                keyword === '' || jobSearch.includes(keyword);

            const matchesLocation =
                location === '' || jobLocation === location;

            const matchesType =
                type === '' || jobType === type;

            const show =
                matchesKeyword && matchesLocation && matchesType;

            card.style.display = show ? 'flex' : 'none';

            if (show) {
                visibleJobs++;
            }

        });

        emptyState.style.display =
            visibleJobs === 0 ? 'block' : 'none';
    }

    searchInput.addEventListener('input', filterJobs);
    locationFilter.addEventListener('change', filterJobs);
    typeFilter.addEventListener('change', filterJobs);

});
</script>
@endpush
