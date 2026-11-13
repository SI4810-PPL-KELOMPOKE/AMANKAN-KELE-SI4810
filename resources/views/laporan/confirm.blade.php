@extends('layouts.app')

@php
    // Data dari session setelah laporan berhasil disimpan
    $laporanTerkirim  = session('laporan_terkirim', []);
    $laporanReview    = session('laporan_review', []);
    $sudahTerkirim    = !empty($laporanTerkirim);
    $dataActive       = $sudahTerkirim ? $laporanTerkirim : $laporanReview;

    $formattedId      = $sudahTerkirim
        ? 'AMK-' . date('Y') . '-' . str_pad($laporanTerkirim['id_laporan'], 4, '0', STR_PAD_LEFT)
        : null;
    $jenisTerkirim     = $dataActive['jenis_kekerasan'] ?? 'Kekerasan psikis';
    $lokasiTerkirim    = $dataActive['lokasi_kejadian'] ?? 'Kota Bandung, Jawa Barat · Area permukiman';
    $tanggalTerkirim   = $dataActive['tanggal_kejadian_formatted'] ?? ($dataActive['tanggal_kejadian'] ?? '1 November 2026');
    $kronologiTerkirim = $dataActive['kronologi'] ?? 'Saya menerima ucapan merendahkan dan tekanan berulang pada percakapan di lingkungan tempat tinggal.';
    $isAnonimTerkirim  = $dataActive['is_anonim'] ?? true;
    $buktiTerkirim     = $dataActive['bukti'] ?? [];
@endphp

@section('title', $sudahTerkirim ? 'Laporan Terkirim - AMANKAN' : 'Konfirmasi Laporan - AMANKAN')

@section('content')

<!-- BREADCRUMB -->
<div class="breadcrumb-trail">
    <a href="{{ route('laporan.index') }}">Laporan saya</a>
    <span class="separator">/</span>
    @if($sudahTerkirim)
        <span class="current">Laporan terkirim</span>
    @else
        <a href="{{ route('laporan.create') }}">Laporan baru</a>
        <span class="separator">/</span>
        <span class="current">Konfirmasi</span>
    @endif
</div>

<!-- PAGE HEADER -->
<div class="page-header">
    @if($sudahTerkirim)
        <h1 class="page-title">Laporan berhasil dikirim ✓</h1>
        <p class="page-subtitle">
            Nomor laporan kamu: <strong>{{ $formattedId }}</strong>. Petugas akan meninjau dan memperbarui status di akunmu.
        </p>
    @else
        <h1 class="page-title">Periksa sebelum mengirim</h1>
        <p class="page-subtitle">
            Periksa sekilas apakah data laporanmu pas / dikirim saat kamu memilih konfirmasi ke layanan.
        </p>
    @endif

    <!-- STEPPER TAHAPAN (FIGMA U04) -->
    <div style="display: flex; align-items: center; gap: 10px; margin-top: 14px; flex-wrap: wrap;">
        <span class="stat-pill" style="background: var(--sage-bg); color: var(--sage-text); border: 1px solid var(--sage-border); display: inline-flex; align-items: center; gap: 4px;">
            <span>✓</span>
            <span>Isi kejadian</span>
        </span>

        <span class="stat-pill" style="background: var(--sage-bg); color: var(--sage-text); border: 1px solid var(--sage-border); display: inline-flex; align-items: center; gap: 4px;">
            <span>✓</span>
            <span>Pilih identitas</span>
        </span>

        @if($sudahTerkirim)
            <span class="stat-pill" style="background: var(--sage-bg); color: var(--sage-text); border: 1px solid var(--sage-border); display: inline-flex; align-items: center; gap: 4px; font-weight: 700;">
                <span>✓</span>
                <span>Terkirim</span>
            </span>
        @else
            <span class="stat-pill pill-purple" style="font-weight: 700;">
                03 · Periksa &amp; kirim
            </span>
        @endif
    </div>
</div>

<!-- EMERGENCY BANNER -->
<div class="banner-alert banner-rose">
    <svg class="banner-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
        <polyline points="9 12 11 14 15 10"/>
    </svg>
    <div class="banner-body">
        <div class="banner-title">Bukan bantuan darurat</div>
        <div class="banner-text">
            Formulir ini bukan layanan respons darurat. Jika dalam bahaya langsung, utamakan keselamatan dan hubungi layanan darurat setempat.
        </div>
    </div>
</div>

<!-- TWO COLUMN GRID (FIGMA U04) -->
<div class="grid-content-side">

    <!-- LEFT COLUMN: RINGKASAN -->
    <div class="review-main-column">

        <!-- CARD 1: RINGKASAN LAPORAN -->
        <div class="card-box">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
                <h2 class="card-title" style="margin-bottom: 0;">
                    {{ $sudahTerkirim ? 'Ringkasan laporan terkirim' : 'Ringkasan laporan baru' }}
                </h2>
                @if($sudahTerkirim)
                    <span class="stat-pill pill-purple" style="padding: 2px 10px; font-size: 11.5px; font-weight: 700;">{{ $formattedId }}</span>
                @else
                    <span class="stat-pill pill-amber" style="padding: 2px 10px; font-size: 11.5px;" id="badgeStatusReview">Belum dikirim</span>
                @endif
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-bottom: 18px; border-bottom: 1px solid var(--border-card); padding-bottom: 16px;">
                <div>
                    <div style="font-size: 12px; color: var(--text-light); margin-bottom: 3px;">Jenis</div>
                    <div style="font-size: 14px; font-weight: 600; color: var(--text-main);" id="reviewJenis">
                        {{ $sudahTerkirim ? $jenisTerkirim : '—' }}
                    </div>
                </div>

                <div>
                    <div style="font-size: 12px; color: var(--text-light); margin-bottom: 3px;">Tanggal kejadian</div>
                    <div style="font-size: 14px; font-weight: 600; color: var(--text-main);" id="reviewTanggal">
                        {{ $sudahTerkirim ? $tanggalTerkirim : '—' }}
                    </div>
                </div>
            </div>

            <div style="margin-bottom: 18px; border-bottom: 1px solid var(--border-card); padding-bottom: 16px;">
                <div style="font-size: 12px; color: var(--text-light); margin-bottom: 3px;">Wilayah / Lokasi umum</div>
                <div style="font-size: 13.5px; color: var(--text-main);" id="reviewLokasi">
                    {{ $sudahTerkirim ? $lokasiTerkirim : '—' }}
                </div>
            </div>

            <!-- KRONOLOGI SINGKAT (FIGMA U04) -->
            <div style="margin-bottom: 18px; border-bottom: 1px solid var(--border-card); padding-bottom: 16px;">
                <div style="font-size: 12px; color: var(--text-light); margin-bottom: 4px;">Kronologi singkat</div>
                <div style="font-size: 13px; color: var(--text-main); line-height: 1.6;" id="reviewKronologi">
                    @if($sudahTerkirim)
                        {{ $kronologiTerkirim ?: '—' }}
                    @else
                        —
                    @endif
                </div>
            </div>

            <!-- BUKTI PENDUKUNG (FIGMA U04) -->
            <div style="margin-bottom: 18px; border-bottom: 1px solid var(--border-card); padding-bottom: 16px;">
                <div style="font-size: 12px; color: var(--text-light); margin-bottom: 4px;">Bukti pendukung <span style="font-weight: normal; color: var(--text-muted);">· opsional</span></div>
                <div style="font-size: 13px; color: var(--text-main);" id="reviewBukti">
                    @if($sudahTerkirim && !empty($buktiTerkirim))
                        <div style="display: flex; flex-direction: column; gap: 6px; margin-top: 6px;">
                            @foreach($buktiTerkirim as $b)
                                <div style="display: flex; align-items: center; gap: 8px; font-size: 12.5px; background: #faf7fb; padding: 6px 10px; border-radius: 6px; border: 1px solid var(--border-card);">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                                    <a href="{{ asset('storage/' . $b['path_file']) }}" target="_blank" style="color: var(--amk-purple); font-weight: 600; text-decoration: underline;">
                                        {{ $b['nama_file'] }}
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @elseif($sudahTerkirim)
                        <span style="color: var(--text-muted);">Tidak ada berkas dilampirkan</span>
                    @else
                        <span style="color: var(--text-muted);">Belum ada berkas</span>
                    @endif
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <div style="font-size: 12px; color: var(--text-light); margin-bottom: 3px;">Identitas laporan</div>
                <div style="font-size: 13px; color: var(--text-main);" id="reviewAnonim">
                    @if($sudahTerkirim)
                        {{ $isAnonimTerkirim ? 'Disembunyikan (Kirim anonim)' : 'Nama terdaftar' }}
                    @else
                        —
                    @endif
                </div>
            </div>

            @if(!$sudahTerkirim)
                <a href="{{ route('laporan.create') }}" class="btn-secondary-amk" style="font-size: 12.5px;">
                    Ubah isi laporan
                </a>
            @else
                <a href="{{ route('laporan.show', $laporanTerkirim['id_laporan']) }}" class="btn-secondary-amk" style="font-size: 12.5px;">
                    Lihat detail laporan
                </a>
            @endif
        </div>

        @if(!$sudahTerkirim)
        <!-- CARD 2: IDENTITAS DAN PERSETUJUAN (FIGMA U04) -->
        <div class="card-box">
            <h2 class="card-title" style="margin-bottom: 16px;">Identitas dan persetujuan</h2>

            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px;">
                <span class="status-badge selesai" style="background: #eaf5f2; color: #1c685b; border-color: #c9ede4;">
                    Anonim aktif
                </span>

                <a href="{{ route('laporan.create') }}" class="btn-secondary-amk" style="padding: 4px 12px; font-size: 12px;">
                    Ubah pilihan identitas
                </a>
            </div>

            <p style="font-size: 12.5px; color: var(--text-muted); line-height: 1.5; margin-bottom: 18px;">
                Nama dan kontak tidak dicantumkan pada ringkasan laporan. Periksa agar kronologi tidak berisi identitas yang tidak ingin dibagikan.
            </p>

            <label class="checkbox-agree">
                <input type="checkbox" id="checkSetujuReview" checked>
                <span>Saya memahami informasi ini digunakan untuk meninjau dan menindaklanjuti laporan saya.</span>
            </label>

            <div class="form-actions-row">
                <form action="{{ route('laporan.store') }}" method="POST" style="display: inline; margin: 0;">
                    @csrf
                    <button type="submit" class="btn-primary-amk">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="22" y1="2" x2="11" y2="13"/>
                            <polygon points="22 2 15 22 11 13 2 9 22 2"/>
                        </svg>
                        <span>Kirim laporan sekarang</span>
                    </button>
                </form>

                <a href="{{ route('laporan.create') }}" class="btn-secondary-amk">
                    <span>Kembali mengubah</span>
                </a>
            </div>
        </div>
        @endif

        @if($sudahTerkirim)
        <!-- NEXT STEPS setelah terkirim -->
        <div class="card-box">
            <h2 class="card-title" style="margin-bottom: 14px;">Langkah selanjutnya</h2>
            <p style="font-size: 13px; color: var(--text-muted); line-height: 1.6; margin-bottom: 16px;">
                Petugas akan memeriksa laporan dan memperbarui status di akunmu. Kamu dapat melacak status terkini langsung di menu "Laporan saya".
            </p>
            <div class="form-actions-row">
                <a href="{{ route('laporan.index') }}" class="btn-primary-amk">
                    <span>Pantau laporan saya</span>
                </a>
                <a href="{{ route('laporan.create') }}" class="btn-secondary-amk">
                    <span>Buat laporan baru</span>
                </a>
            </div>
        </div>
        @endif

    </div>

    <!-- RIGHT COLUMN: PANDUAN DAN STATUS (FIGMA U04) -->
    <div class="review-side-column">

        @if(!$sudahTerkirim)
        <!-- CARD SIDEBAR: KIRIM LAPORAN SEKARANG? (FIGMA U04) -->
        <div class="side-card" style="border: 1.5px solid var(--amk-purple); background: #fdfaff;">
            <h3 class="side-card-title" style="color: var(--amk-purple); font-size: 15px; margin-bottom: 8px;">Kirim laporan sekarang?</h3>
            <p style="font-size: 12px; color: var(--text-muted); line-height: 1.5; margin-bottom: 14px;">
                Kamu akan mengirim ringkasan ini sebagai anonim. Setelah dikirim, nomor laporan dan riwayat penanganan akan tersedia.
            </p>
            <div style="display: flex; gap: 8px;">
                <a href="{{ route('laporan.create') }}" class="btn-secondary-amk" style="flex: 1; justify-content: center; font-size: 12px; padding: 7px 10px;">
                    Kembali
                </a>
                <a href="{{ route('laporan.create') }}" class="btn-primary-amk" style="flex: 1.3; justify-content: center; font-size: 12px; padding: 7px 10px; text-decoration: none;">
                    Ya, kirim laporan
                </a>
            </div>
        </div>
        @endif

        <div class="side-card-banner banner-sage" style="margin-bottom: 20px;">
            <div class="side-card-banner-head">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    <polyline points="9 12 11 14 15 10"/>
                </svg>
                @if($sudahTerkirim)
                    <span>Laporan aman diterima</span>
                @else
                    <span>Periksa sekali lagi</span>
                @endif
            </div>
            <p style="margin-bottom: 0;">
                @if($sudahTerkirim)
                    Laporan telah masuk ke sistem. Nomor <strong>{{ $formattedId }}</strong> dapat digunakan untuk melacak status penanganan.
                @else
                    Bila merasa ada informasi yang terlewat, kamu dapat kembali ke halaman sebelumnya untuk melengkapi draf.
                @endif
            </p>
        </div>

        @if(!$sudahTerkirim)
        <div class="side-card">
            <h3 class="side-card-title">Merasa jalan belum dipilih?</h3>
            <p style="font-size: 12.5px; color: var(--text-muted); line-height: 1.5; margin-bottom: 14px;">
                Jika ragu mengirim saat ini, gunakan draf atau konsultasi untuk memikirkan pengiriman.
            </p>
            <a href="#" class="side-card-link">
                <span>Pilih konsultasi</span>
                <span>→</span>
            </a>
        </div>
        @endif

        <div class="side-card">
            <h3 class="side-card-title">Setelah laporan terkirim</h3>
            <p style="font-size: 12.5px; color: var(--text-muted); line-height: 1.5; margin-bottom: 14px;">
                Petugas memeriksa informasi awal dan kebutuhan pendampingan. Status akan diperbarui dalam waktu 1×24 jam kerja.
            </p>
            <a href="{{ route('laporan.index') }}" class="btn-secondary-amk" style="width: 100%; justify-content: center;">
                Lihat semua laporan
            </a>
        </div>

    </div>

</div>

@if(!$sudahTerkirim)
<!-- POPUP DIALOG REVIEW JIKA DIKLIK DARI HALAMAN REVIEW -->
<div class="modal-overlay" id="modalKonfirmasiReview">
    <div class="modal-box">
        <button type="button" class="modal-close-btn" data-modal-close>✕</button>
        <h3 class="modal-title">Kirim laporan sekarang?</h3>
        <p class="modal-desc">
            Kamu akan mengirim ringkasan ini sebagai anonim. Setelah dikirim, nomor laporan dan riwayat penanganan akan tersedia.
        </p>

        <div class="modal-actions">
            <button type="button" class="btn-secondary-amk" data-modal-close>
                Kembali
            </button>
            <form action="{{ route('laporan.store') }}" method="POST" style="display: inline; margin: 0;">
                @csrf
                <button type="submit" class="btn-primary-amk">
                    Ya, kirim laporan
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    // Isi otomatis halaman review dari draf lokal jika pengguna membuka langsung /laporan/konfirmasi
    document.addEventListener('DOMContentLoaded', function () {
        const drafStr = localStorage.getItem('amankan_laporan_draft_v1');
        if (drafStr) {
            try {
                const draf = JSON.parse(drafStr);
                if (draf.jenis_kekerasan && document.getElementById('reviewJenis')) {
                    document.getElementById('reviewJenis').textContent = draf.jenis_kekerasan;
                }
                if (draf.tanggal_kejadian && document.getElementById('reviewTanggal')) {
                    document.getElementById('reviewTanggal').textContent = draf.tanggal_kejadian;
                }
                if (draf.lokasi_kejadian && document.getElementById('reviewLokasi')) {
                    document.getElementById('reviewLokasi').textContent = draf.lokasi_kejadian;
                }
                if (draf.kronologi && document.getElementById('reviewKronologi')) {
                    document.getElementById('reviewKronologi').textContent = draf.kronologi;
                }
            } catch (err) {}
        }
    });
</script>
@endif

@if(session('clear_draft'))
<script>
    // Hapus draf localStorage setelah laporan berhasil dikirim
    localStorage.removeItem('amankan_laporan_draft_v1');
</script>
@endif

@endsection
