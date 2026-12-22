@extends('layouts.pengguna')

@section('title', 'Program dan Webinar')

@push('styles')
    @vite([
        'resources/css/overview-program.css', 
        'resources/js/overview-program.js'
    ])
@endpush

@section('content')

@php
    $programs = $programs ?? collect();
    $pendaftaranSaya = $pendaftaranSaya ?? collect();
    $categories = $categories ?? collect();

    $formatTanggal = function ($tanggal) {
        if (!$tanggal) return '-';

        return \Carbon\Carbon::parse($tanggal)
            ->locale('id')
            ->translatedFormat('d M Y');
    };

    $formatWaktu = function ($waktu) {
        return $waktu ? substr((string) $waktu, 0, 5) : '-';
    };
@endphp

<div class="overview-program">

    {{-- HEADER --}}
    <section class="overview-heading">
        <div class="overview-breadcrumb">
            Ruang saya / Program dan webinar
        </div>

        <h1>Program dan webinar</h1>

        <p>Belajar, berdaya, dan bertumbuh bersama.</p>
    </section>


    {{-- NAVIGASI PROGRAM --}}
    <nav class="overview-navigation">

        <a href="#katalog" class="overview-nav-link active">
            Jelajahi katalog
        </a>

        <a href="#program-saya" class="overview-nav-link">
            Program saya
        </a>

        <a href="#ulasan" class="overview-nav-link">
            Tulis ulasan
        </a>

        <a href="#jadwal" class="overview-nav-link">
            Jadwal &amp; kuota
        </a>

    </nav>


    {{-- STATISTIK --}}
    <section class="overview-statistics">

        <article class="overview-stat-card">
            <span class="stat-label">Program diikuti</span>

            <h2>{{ $statProgramDiikuti ?? 0 }}</h2>

            <p>
                {{ $statDiterima ?? 0 }} diterima
                ·
                {{ $statMenunggu ?? 0 }} menunggu
            </p>
        </article>


        <article class="overview-stat-card">
            <span class="stat-label">Kuota workshop</span>

            <h2>
                {{ $statPesertaWorkshop ?? 0 }}
                /
                {{ $statKapasitasWorkshop ?? 0 }}
            </h2>

            <p>
                {{ max(0, ($statKapasitasWorkshop ?? 0) - ($statPesertaWorkshop ?? 0)) }}
                tempat tersedia
            </p>
        </article>


        <article class="overview-stat-card">
            <span class="stat-label">Webinar tersedia</span>

            <h2>{{ $statWebinar ?? 0 }}</h2>

            <p>Pengembangan diri dan karier</p>
        </article>

    </section>


    {{-- PROGRAM YANG DIIKUTI DAN REKOMENDASI --}}
    <section class="overview-two-column">

        <article class="overview-panel" id="program-saya">

            <div class="panel-heading">
                <h2>Program yang kamu ikuti</h2>
            </div>

            @forelse($pendaftaranSaya->take(3) as $pendaftaran)

                @php
                    $program = $pendaftaran->program ?? null;
                @endphp

                @if($program)

                    <div class="followed-program">

                        <div class="followed-program-info">

                            <strong>{{ $program->nama_program }}</strong>

                            <span>
                                {{ $formatTanggal($program->tanggal_mulai) }}
                                ·
                                {{ ucfirst($program->metode_program) }}
                                ·
                                Pendaftaran
                                {{ ucfirst($pendaftaran->status_pendaftaran) }}
                            </span>

                        </div>

                    </div>

                @endif

            @empty

                <div class="overview-empty-small">
                    Kamu belum mengikuti program pemberdayaan.
                    Jelajahi katalog untuk menemukan kegiatan.
                </div>

            @endforelse

            <a href="#katalog" class="panel-action">
                Lihat selengkapnya →
            </a>

        </article>


        <article class="overview-panel">

            <div class="panel-heading">
                <h2>Rekomendasi untukmu</h2>
            </div>

            @forelse($rekomendasiProgram ?? collect() as $rekomendasi)

                <div class="recommendation-item">

                    <strong>{{ $rekomendasi->nama_program }}</strong>

                    <span>
                        {{ ucfirst($rekomendasi->jenis_program) }}
                        · Kuota {{ $rekomendasi->kapasitas }} peserta
                    </span>

                    <p>
                        {{ $rekomendasi->deskripsi }}
                    </p>

                </div>

            @empty

                <div class="overview-empty-small">
                    Belum ada rekomendasi program.
                </div>

            @endforelse

            <a href="#katalog" class="panel-action">
                Lihat selengkapnya →
            </a>

        </article>

    </section>


    {{-- KATALOG PROGRAM --}}
    <section class="catalog-section" id="katalog">

        <div class="catalog-heading">

            <div>
                <h2>Jelajahi program pemberdayaan</h2>

                <p>
                    Temukan kegiatan yang sesuai dengan kebutuhan dan minatmu.
                </p>
            </div>

            <span class="catalog-total">
                {{ $programs->count() }} program tersedia
            </span>

        </div>


        {{-- FILTER KATALOG --}}
        <div class="catalog-filter">

            <div class="catalog-search">
                <span>⌕</span>

                <input
                    type="search"
                    id="searchProgram"
                    placeholder="Cari nama program..."
                >
            </div>

            <select id="filterKategori">
                <option value="">Semua kategori</option>

                @foreach($categories as $category)
                    <option value="{{ strtolower($category) }}">
                        {{ $category }}
                    </option>
                @endforeach
            </select>

            <select id="filterMetode">
                <option value="">Semua metode</option>
                <option value="daring">Daring</option>
                <option value="luring">Luring</option>
            </select>

        </div>


        {{-- CARD PROGRAM --}}
        <div class="catalog-grid" id="catalogGrid">

            @forelse($programs as $program)

                @php
                    $sisaKuota = max(
                        0,
                        (int) $program->kapasitas -
                        (int) ($program->peserta_diterima_count ?? 0)
                    );

                    $tenggatLewat = $program->tenggat_pendaftaran
                        ? \Carbon\Carbon::parse($program->tenggat_pendaftaran)->isPast()
                        : false;

                    $ditutup =
                        $sisaKuota <= 0 ||
                        $tenggatLewat ||
                        !in_array($program->status_program, [
                            'akan_datang',
                            'berlangsung',
                        ]);
                @endphp

                <article
                    class="catalog-card"
                    data-search="{{ strtolower($program->nama_program . ' ' . $program->jenis_program) }}"
                    data-category="{{ strtolower($program->jenis_program) }}"
                    data-method="{{ strtolower($program->metode_program) }}"
                >

                    

                    <div class="catalog-card-body">

                        <h3>{{ $program->nama_program }}</h3>

                        <p class="catalog-date">
                            {{ $formatTanggal($program->tanggal_mulai) }}
                            ·
                            {{ $formatWaktu($program->waktu_mulai) }} WIB
                        </p>

                        <p class="catalog-description">
                            {{ $program->deskripsi }}
                        </p>

                        <div class="catalog-meta">
                            <span>
                                {{ ucfirst($program->metode_program) }}
                            </span>

                            <span>
                                Kuota {{ $sisaKuota }} dari
                                {{ $program->kapasitas }}
                                peserta
                            </span>
                        </div>

                        <div class="catalog-status
                            {{ $ditutup ? 'status-closed' : 'status-open' }}">
                            {{ $ditutup ? 'Pendaftaran ditutup' : 'Pendaftaran terbuka' }}
                        </div>


                        <div class="catalog-actions">

                            <button
                                type="button"
                                class="btn-detail"
                                data-detail-title="{{ $program->nama_program }}"
                                data-detail-category="{{ $program->jenis_program }}"
                                data-detail-description="{{ $program->deskripsi }}"
                                data-detail-date="{{ $formatTanggal($program->tanggal_mulai) }}"
                                data-detail-time="{{ $formatWaktu($program->waktu_mulai) }} - {{ $formatWaktu($program->waktu_selesai) }}"
                                data-detail-method="{{ ucfirst($program->metode_program) }}"
                                data-detail-location="{{ $program->lokasi_program }}"
                                data-detail-facilitator="{{ $program->fasilitator }}"
                                data-detail-requirement="{{ $program->syarat_peserta }}"
                            >
                                Detail kegiatan
                            </button>


                            @if(!$ditutup)
                                <a
                                    href="{{ route('pengguna.program.create', $program->id_program) }}"
                                    class="btn-register"
                                >
                                    Daftar
                                </a>
                            @else
                                <button class="btn-register disabled" disabled>
                                    Ditutup
                                </button>
                            @endif

                        </div>

                    </div>

                </article>

            @empty

                <div class="catalog-empty">
                    <h3>Belum ada program tersedia</h3>
                    <p>Program pemberdayaan akan ditampilkan di sini.</p>
                </div>

            @endforelse

            <div class="catalog-empty" id="noSearchResult" hidden>
                <h3>Program tidak ditemukan</h3>
                <p>Coba gunakan kata kunci atau kategori lainnya.</p>
            </div>

        </div>

    </section>


    {{-- JADWAL DAN KUOTA --}}
    <section class="overview-panel schedule-panel" id="jadwal">

        <div class="panel-heading">
            <h2>Jadwal &amp; kuota program</h2>
        </div>

        <div class="schedule-list">

            @forelse($programs as $program)

                <div class="schedule-item">

                    <div>
                        <strong>{{ $program->nama_program }}</strong>

                        <span>
                            {{ $formatTanggal($program->tanggal_mulai) }}
                            ·
                            {{ $formatWaktu($program->waktu_mulai) }} WIB
                        </span>
                    </div>

                    <span class="schedule-quota">
                        {{ $program->kapasitas }}
                        kuota
                    </span>

                </div>

            @empty

                <p class="overview-empty-small">
                    Belum ada jadwal kegiatan.
                </p>

            @endforelse

        </div>

    </section>


    {{-- DUKUNGAN --}}
    <section class="support-section">

        <div>
            <h2>Dukungan sesuai kebutuhanmu</h2>

            <p>
                Akses halaman fitur melalui tombol di atas atau navigasi samping.
                Semua informasi program ditampilkan berdasarkan data AMANKAN.
            </p>
        </div>

        <div class="support-links">

            <a href="#program-saya">Aktivitas saya</a>

            <a href="#jadwal">Jadwal saya</a>

            <a href="{{ route('pengguna.program.index') }}">Katalog program</a>

            <a href="#ulasan">Ulasan program</a>

        </div>

    </section>

</div>


{{-- MODAL DETAIL PROGRAM --}}
<div class="program-detail-modal" id="programDetailModal">

    <div class="modal-overlay" data-close-modal></div>

    <div class="modal-content">

        <button type="button" class="modal-close" data-close-modal>
            ×
        </button>

        <span class="modal-category" id="modalCategory"></span>

        <h2 id="modalTitle"></h2>

        <p id="modalDescription"></p>

        <div class="modal-information">

            <div>
                <small>Tanggal</small>
                <strong id="modalDate"></strong>
            </div>

            <div>
                <small>Waktu</small>
                <strong id="modalTime"></strong>
            </div>

            <div>
                <small>Metode</small>
                <strong id="modalMethod"></strong>
            </div>

            <div>
                <small>Lokasi</small>
                <strong id="modalLocation"></strong>
            </div>

            <div>
                <small>Fasilitator</small>
                <strong id="modalFacilitator"></strong>
            </div>

        </div>

        <div class="modal-requirement">
            <strong>Persyaratan peserta</strong>
            <p id="modalRequirement"></p>
        </div>

    </div>

</div>

@endsection

@push('scripts')
<script src="{{ asset('js/user/overview-program.js') }}" defer></script>
@endpush