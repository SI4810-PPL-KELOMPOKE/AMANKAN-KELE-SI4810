@extends('layouts.pengguna')

@section('title', 'Ringkasan Ruang Pengguna')

@push('styles')
<style>
    .user-dash-wrap {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }
    .user-dash-eyebrow {
        font-size: 12px;
        color: #756c78;
        margin: 0 0 6px 0;
    }
    .user-dash-title {
        font-size: 30px;
        font-weight: 700;
        color: #493653;
        letter-spacing: -0.6px;
        margin: 0 0 6px 0;
        line-height: 1.22;
    }
    .user-dash-subtitle {
        font-size: 14px;
        color: #756c78;
        margin: 0;
    }
    /* Hero Banner Lavender */
    .user-hero-banner {
        background: #f0eaf3;
        border-radius: 22px;
        padding: 28px 32px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }
    .user-hero-banner h2 {
        font-size: 22px;
        font-weight: 700;
        color: #342c38;
        margin: 0 0 8px 0;
        letter-spacing: -0.4px;
    }
    .user-hero-banner p {
        font-size: 14px;
        color: #756c78;
        margin: 0 0 18px 0;
    }
    .user-hero-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
    }
    .btn-plum-solid {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        height: 42px;
        padding: 0 18px;
        border-radius: 12px;
        background: #493653;
        color: #ffffff;
        font-size: 13px;
        font-weight: 600;
        border: 1px solid #493653;
        cursor: pointer;
        transition: opacity 0.15s ease;
    }
    .btn-plum-solid:hover {
        opacity: 0.92;
    }
    .btn-outline-soft {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 42px;
        padding: 0 18px;
        border-radius: 12px;
        background: #ffffff;
        color: #342c38;
        font-size: 13px;
        font-weight: 600;
        border: 1px solid #e7e0e7;
        cursor: pointer;
        transition: background-color 0.15s ease;
    }
    .btn-outline-soft:hover {
        background: #faf8f6;
    }

    /* 3 Metric Cards */
    .user-metrics-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px;
    }
    .user-metric-card {
        background: #ffffff;
        border: 1px solid #e7e0e7;
        border-radius: 20px;
        padding: 22px 24px;
        display: flex;
        flex-direction: column;
        gap: 12px;
        box-shadow: 0 6px 24px rgba(73, 54, 83, 0.03);
    }
    .user-metric-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        color: #756c78;
        font-size: 13px;
    }
    .user-metric-top img {
        width: 18px;
        height: 18px;
        opacity: 0.7;
    }
    .user-metric-val {
        font-size: 30px;
        font-weight: 700;
        color: #493653;
        letter-spacing: -0.6px;
        line-height: 1.15;
    }
    .user-metric-sub {
        font-size: 12px;
        color: #756c78;
    }

    /* Main 2-Column Content Grid */
    .user-main-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.55fr) minmax(0, 1fr);
        gap: 20px;
        align-items: start;
    }
    .user-col-stack {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }
    .user-panel-card {
        background: #ffffff;
        border: 1px solid #e7e0e7;
        border-radius: 20px;
        padding: 24px;
        display: flex;
        flex-direction: column;
        gap: 14px;
        box-shadow: 0 6px 24px rgba(73, 54, 83, 0.03);
    }
    .user-panel-card h3 {
        font-size: 18px;
        font-weight: 700;
        color: #342c38;
        margin: 0;
        letter-spacing: -0.3px;
    }
    .pill-badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }
    .pill-lavender {
        background: #f0eaf3;
        color: #493653;
    }
    .pill-sage {
        background: #edf3ef;
        color: #456754;
    }
    .program-item-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 12px 0;
        border-bottom: 1px solid #f0ebee;
    }
    .program-item-row:first-of-type {
        padding-top: 4px;
    }

    /* Emergency Footer Note */
    .user-emergency-banner {
        background: #f8ebed;
        border-radius: 16px;
        padding: 18px 22px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }
    .user-emergency-banner img {
        width: 18px;
        height: 18px;
        margin-top: 2px;
        opacity: 0.75;
    }

    @media (max-width: 1024px) {
        .user-metrics-grid {
            grid-template-columns: 1fr;
        }
        .user-main-grid {
            grid-template-columns: 1fr;
        }
        .user-hero-illustration {
            display: none;
        }
    }
    .dash-mobile { display: none; }
    @media (max-width: 760px) {
        .dash-desktop { display: none; }
        .dash-mobile { display: block; }
        .user-dash-wrap { padding-bottom: 68px; }
        .user-dash-wrap .user-metrics-grid { grid-template-columns: repeat(2, minmax(0,1fr)); gap: 12px; }
        .user-metric-card { flex-direction: column-reverse; padding: 16px; border-radius: 12px; }
        .user-metric-card:nth-child(2), .user-metric-top img, .user-metric-sub { display: none; }
        .user-col-stack { display: contents; }
        .user-panel-card { order: 2; }
        .user-consultation { order: 1; }
        .user-journal { background: #edf3ef; order: 3; }
        .user-hero-actions a { justify-content: center; }
        .dash-navigation {
            display: flex; justify-content: space-around; position: fixed; bottom: 0;
            inset-inline: 0; z-index: 20; background: white; border-top: 1px solid #e7e0e7;
            padding: 9px 6px calc(9px + env(safe-area-inset-bottom));
        }
        .dash-navigation > * {
            display: grid; justify-items: center; gap: 5px; border: 0; background: white;
            font: 600 11px Inter, sans-serif; color: #493653; cursor: pointer;
        }
        .dash-navigation img { width: 19px; height: 19px; }
    }
    @media (max-width: 520px) {
        .user-hero-banner, .user-panel-card { padding: 18px; min-width: 0; }
        .user-main-grid { grid-template-columns: minmax(0, 1fr); }
        .user-dash-wrap { overflow-wrap: anywhere; }
        .user-hero-actions > a { width: 100%; }
    }
</style>
@endpush

@section('content')
@php
    $jadwal = $konsultasiBerikutnya?->jadwal;
    $tanggal = $jadwal ? \Carbon\Carbon::parse($jadwal->tanggal_konsultasi)->locale('id') : null;
    $mulai = $jadwal ? substr($jadwal->waktu_mulai, 0, 5) : null;
@endphp

<div class="user-dash-wrap">

    <!-- Header Sapaan Pengguna (Sesuai ui/Dashboard pengguna.png) -->
    <div>
        <p class="user-dash-eyebrow">Ruang saya / Ringkasan</p>
        <h1 class="user-dash-title">Halo, {{ $pengguna->nama_depan }}. Apa kabarmu hari ini?</h1>
        <p class="user-dash-subtitle">Tidak apa-apa untuk pelan-pelan. Dukunganmu ada di sini.</p>
    </div>

    <!-- Banner Aksi Cepat Lavender -->
    <section class="user-hero-banner">
        <div>
            <h2 class="dash-desktop">Satu langkah kecil juga berarti.</h2>
            <h2 class="dash-mobile">Apa yang kamu butuhkan?</h2>
            <p class="dash-desktop">Butuh didengar atau ingin mulai bercerita? Pilih dukungan yang sesuai denganmu.</p>
            <div class="user-hero-actions">
                <a href="{{ route('laporan.create') }}" class="btn-plum-solid">
                    <img src="{{ asset('assets/icons/file-heart.svg') }}" alt="" style="width:16px;height:16px;filter:brightness(0) invert(1);">
                    <span>Buat laporan</span>
                </a>
                @unless($simulasi)
                    <a href="{{ route('pengguna.layanan.index') }}" class="btn-outline-soft">Cari layanan bantuan</a>
                @endunless
            </div>
        </div>

        <!-- Ilustrasi Tunas Halus di Kanan Banner -->
        <div class="user-hero-illustration" aria-hidden="true">
            <svg width="76" height="76" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M32 54V28" stroke="#9D8EA6" stroke-width="1.6" stroke-linecap="round"/>
                <path d="M20 54H44" stroke="#9D8EA6" stroke-width="1.6" stroke-linecap="round"/>
                <path d="M32 34C23 34 17 28 17 20C25 20 32 25 32 34Z" stroke="#9D8EA6" stroke-width="1.6" stroke-linejoin="round"/>
                <path d="M32 28C32 18 39 12 48 12C48 21 41 28 32 28Z" stroke="#9D8EA6" stroke-width="1.6" stroke-linejoin="round"/>
            </svg>
        </div>
    </section>

    <!-- 3 Kartu Ringkasan Metrik -->
    <section class="user-metrics-grid">
        <div class="user-metric-card">
            <div class="user-metric-top">
                <span>Laporan aktif</span>
                <img src="{{ asset('assets/icons/file-heart.svg') }}" alt="">
            </div>
            <div class="user-metric-val">{{ $laporanAktifCount }}</div>
            <div class="user-metric-sub">{{ $laporanAktifCount ? 'Sedang ditangani' : 'Belum ada laporan aktif' }}</div>
        </div>

        <div class="user-metric-card">
            <div class="user-metric-top">
                <span>Konsultasi berikutnya</span>
                <img src="{{ asset('assets/icons/calendar-days.svg') }}" alt="">
            </div>
            <div class="user-metric-val">{{ $tanggal?->translatedFormat('d M') ?? '—' }}</div>
            <div class="user-metric-sub">{{ $tanggal ? $tanggal->translatedFormat('l').' · '.$mulai.' WIB' : 'Belum ada jadwal' }}</div>
        </div>

        <div class="user-metric-card">
            <div class="user-metric-top">
                <span>Program diikuti</span>
                <img src="{{ asset('assets/icons/sprout.svg') }}" alt="">
            </div>
            <div class="user-metric-val">{{ $programTotalCount }}</div>
            <div class="user-metric-sub">{{ $programDiterimaCount }} diterima · {{ $programMenungguCount }} menunggu</div>
        </div>
    </section>

    <!-- Grid 2 Kolom Utama -->
    <section class="user-main-grid">

        <!-- Kolom Kiri: Status Laporan & Program yang Diikuti -->
        <div class="user-col-stack">

            <!-- Kartu Status Laporan -->
            <div class="user-panel-card">
                <h3>Status laporan</h3>
                @if($laporanTerbaru)
                    <div style="display:flex;flex-wrap:wrap;justify-content:space-between;gap:12px;">
                        <strong>{{ sprintf('AMK-%s-%04d', $laporanTerbaru->tanggal_laporan->year, $laporanTerbaru->getKey()) }}</strong>
                        <span class="pill-badge pill-lavender">{{ ucfirst(str_replace('_', ' ', $laporanTerbaru->status_laporan)) }}</span>
                    </div>
                    <span>Dikirim {{ $laporanTerbaru->tanggal_laporan->locale('id')->translatedFormat('j F Y') }}</span>
                    <div><a href="{{ route('laporan.show', $laporanTerbaru) }}" class="btn-outline-soft">Lihat perkembangan</a></div>
                @else
                    <p>{{ $simulasi ? 'Riwayat laporan tidak tersedia dalam simulasi.' : 'Belum ada laporan yang dikirim.' }}</p>
                @endif
            </div>

            <!-- Kartu Program yang Kamu Ikuti -->
            <div class="user-panel-card">
                <h3>Program yang kamu ikuti</h3>

                @if($daftarProgramPengguna->isNotEmpty())
                    @foreach($daftarProgramPengguna as $reg)
                        <div class="program-item-row">
                            <div>
                                <strong style="display:block;font-size:13px;color:#342c38;margin-bottom:3px;">
                                    {{ $reg->program->nama_program ?? 'Program Pemberdayaan AMANKAN' }}
                                </strong>
                                <span style="font-size:12px;color:#756c78;">
                                    {{ $reg->program && $reg->program->tanggal_mulai ? \Carbon\Carbon::parse($reg->program->tanggal_mulai)->translatedFormat('d M Y') : 'Segera' }}
                                    · {{ ucfirst($reg->program->metode_program ?? 'Daring') }}
                                </span>
                            </div>
                            @if($reg->status_pendaftaran === 'diterima')
                                <span class="pill-badge pill-sage">Diterima</span>
                            @else
                                <span class="pill-badge pill-lavender">{{ ucfirst($reg->status_pendaftaran) }}</span>
                            @endif
                        </div>
                    @endforeach
                @else
                    <p>Belum ada pendaftaran program aktif.</p>
                @endif

                <span style="font-size:12px;color:#756c78;padding-top:2px;">
                    @unless($simulasi)
                        <a href="{{ route('pengguna.program.riwayat') }}">Lihat riwayat pendaftaran →</a>
                    @endunless
                </span>
            </div>

        </div>

        <!-- Kolom Kanan: Jadwal Konsultasi & Ruang untuk Dirimu -->
        <div class="user-col-stack">

            <!-- Kartu Jadwal Konsultasi -->
            <div class="user-panel-card user-consultation">
                <h3 id="konsultasi">Jadwal konsultasi</h3>
                @if($jadwal)
                    <div><span class="pill-badge pill-sage">{{ $konsultasiBerikutnya->status_permintaan === 'disetujui' ? 'Terkonfirmasi' : 'Menunggu konfirmasi' }}</span></div>
                    <strong>{{ $jadwal->psikolog?->nama_psikolog }}</strong>
                    <span>{{ $jadwal->psikolog?->spesialisasi }} · {{ $konsultasiBerikutnya->jenis_konsultasi === 'online' ? 'Daring' : 'Tatap muka' }}</span>
                    <strong>{{ $tanggal->translatedFormat('l, j F Y') }}</strong>
                    <span>{{ $mulai }}–{{ substr($jadwal->waktu_selesai, 0, 5) }} WIB</span>
                @else
                    <p>Belum ada jadwal konsultasi mendatang.</p>
                @endif

                <span style="font-size:12px;color:#756c78;padding-top:2px;">
                    @if($jadwal && $konsultasiBerikutnya->id_permintaan)
                        <a href="{{ route('pengguna.konsultasi.detail', $konsultasiBerikutnya->id_permintaan) }}">Lihat detail konsultasi →</a>
                    @else
                        <a href="{{ route('pengguna.konsultasi.index') }}">Cari psikolog &amp; ajukan konsultasi →</a>
                    @endif
                </span>
            </div>

            <!-- Kartu Ruang untuk Dirimu -->
            <div class="user-panel-card user-journal">
                <h3>Ruang untuk dirimu</h3>
                <p style="margin:0;font-size:13px;color:#756c78;line-height:1.6;">
                    Apa satu hal yang membuatmu merasa lebih tenang hari ini?
                </p>

                <div>
                    <a href="{{ route('pengguna.jurnal.create') }}" class="btn-outline-soft" style="height:40px;padding:0 16px;font-size:12px;">
                        <img src="{{ asset('assets/icons/notebook-pen.svg') }}" alt="" style="width:15px;height:15px;opacity:0.8;">
                        <span>Tulis jurnal pribadi</span>
                    </a>
                </div>

                <span style="font-size:11.5px;color:#756c78;">
                    Jurnal tidak ditampilkan kepada admin atau psikolog.
                </span>
            </div>

        </div>

    </section>

    <!-- Banner Bawah: Dalam Bahaya Langsung? -->
    <section class="user-emergency-banner">
        <img src="{{ asset('assets/icons/phone.svg') }}" alt="">
        <div style="display:flex;flex-direction:column;gap:3px;">
            <strong style="font-size:13px;color:#342c38;">Dalam bahaya langsung?</strong>
            <span style="font-size:12.5px;color:#756c78;line-height:1.55;">
                AMANKAN tidak terhubung langsung ke layanan darurat. Dalam bahaya langsung, hubungi layanan darurat setempat. @unless($simulasi)
                    <a href="{{ route('pengguna.layanan.darurat') }}"><u>Lihat kontak wilayah (simulasi)</u></a>
                @endunless
            </span>
        </div>
    </section>

    <nav class="dash-mobile dash-navigation" aria-label="Navigasi cepat">
        <a href="{{ route('pengguna.dashboard') }}" aria-current="page"><img src="{{ asset('assets/icons/layout-dashboard.svg') }}" alt="">Beranda</a>
        <a href="{{ route('laporan.index') }}"><img src="{{ asset('assets/icons/file-heart.svg') }}" alt="">Laporan</a>
        <a href="{{ route('pengguna.konsultasi.index') }}"><img src="{{ asset('assets/icons/calendar-days.svg') }}" alt="">Konsultasi</a>
        <button type="button" onclick="document.getElementById('mobileSidebarOpen').click()"><img src="{{ asset('assets/icons/users.svg') }}" alt="">Lainnya</button>
    </nav>
</div>
@endsection

