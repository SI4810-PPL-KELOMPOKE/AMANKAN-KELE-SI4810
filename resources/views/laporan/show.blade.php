@extends('layouts.app')

@php
    $formattedId = 'AMK-' . (date('Y')) . '-' . str_pad($laporan->id_laporan, 4, '0', STR_PAD_LEFT);
    $dateKejadianFormatted = $laporan->tanggal_kejadian 
        ? \Carbon\Carbon::parse($laporan->tanggal_kejadian)->translatedFormat('j F Y') 
        : '-';
    $dateLaporanFormatted = $laporan->tanggal_laporan 
        ? \Carbon\Carbon::parse($laporan->tanggal_laporan)->translatedFormat('j F Y · H.i \W\I\B') 
        : '2 November 2026 · 08.40 WIB';
@endphp

@section('title', 'Detail Isi Laporan ' . $formattedId . ' - AMANKAN')

@section('content')

<!-- BREADCRUMB -->
<div class="breadcrumb-trail">
    <a href="{{ route('laporan.index') }}">Laporan saya</a>
    <span class="separator">/</span>
    <span>{{ $formattedId }}</span>
    <span class="separator">/</span>
    <span class="current">Isi laporan</span>
</div>

<!-- PAGE HEADER & STATUS BADGES -->
<div class="page-header" style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px; margin-bottom: 20px;">
    <div>
        <h1 class="page-title">Detail isi laporan</h1>
        <p class="page-subtitle">
            Informasi yang telah kamu sampaikan. Seluruh isi di halaman ini adalah contoh fiktif.
        </p>

        <!-- BADGES -->
        <div style="display: flex; align-items: center; gap: 10px; margin-top: 14px;">
            <span class="stat-pill pill-purple" style="font-weight: 700;">{{ $formattedId }}</span>
            <span class="status-badge dalam_peninjauan">{{ ucfirst($laporan->status_laporan ?? 'Dalam peninjauan') }}</span>
            <span class="status-badge selesai" style="background: #eaf5f2; color: #1c685b; border-color: #c9ede4;">Anonim</span>
        </div>
    </div>

    <div>
        <a href="{{ route('laporan.index') }}" class="btn-secondary-amk">
            <span>← Kembali ke laporan saya</span>
        </a>
    </div>
</div>

<!-- TWO COLUMN GRID -->
<div class="grid-content-side">

    <!-- LEFT COLUMN: DETAIL CONTENT -->
    <div class="detail-main-column">

        <!-- CARD 1: INFORMASI KEJADIAN -->
        <div class="card-box">
            <h2 class="card-title" style="margin-bottom: 18px; padding-bottom: 12px; border-bottom: 1px solid var(--border-card);">
                Informasi kejadian
            </h2>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                <div>
                    <div style="font-size: 12px; color: var(--text-light); margin-bottom: 4px;">Jenis kekerasan</div>
                    <div style="font-size: 14px; font-weight: 600; color: var(--text-main);">
                        {{ $laporan->jenis_kekerasan }}
                    </div>
                </div>

                <div>
                    <div style="font-size: 12px; color: var(--text-light); margin-bottom: 4px;">Tanggal kejadian</div>
                    <div style="font-size: 14px; font-weight: 600; color: var(--text-main);">
                        {{ $dateKejadianFormatted }}
                    </div>
                </div>

                <div>
                    <div style="font-size: 12px; color: var(--text-light); margin-bottom: 4px;">Perkiraan waktu</div>
                    <div style="font-size: 14px; font-weight: 600; color: var(--text-main);">
                        Sekitar 19.00 WIB
                    </div>
                </div>

                <div>
                    <div style="font-size: 12px; color: var(--text-light); margin-bottom: 4px;">Wilayah kejadian</div>
                    <div style="font-size: 14px; font-weight: 600; color: var(--text-main);">
                        {{ $laporan->lokasi_kejadian ?: 'Kota Bandung, Jawa Barat' }}
                    </div>
                </div>
            </div>

            <div style="margin-bottom: 20px;">
                <div style="font-size: 12px; color: var(--text-light); margin-bottom: 4px;">Lokasi umum</div>
                <div style="font-size: 13.5px; color: var(--text-main); line-height: 1.5;">
                    {{ $laporan->lokasi_kejadian ?: 'Area permukiman di Kota Bandung. Alamat rinci tidak dicantumkan.' }}
                </div>
            </div>

            <div>
                <div style="font-size: 12px; color: var(--text-light); margin-bottom: 4px;">Identitas laporan</div>
                <div style="font-size: 13.5px; color: var(--text-main);">
                    Anonim · P-{{ str_pad($laporan->id_pengguna ?? 142, 4, '0', STR_PAD_LEFT) }} · Nama dan kontak tidak ditampilkan
                </div>
            </div>
        </div>

        <!-- CARD 2: KRONOLOGI KEJADIAN -->
        <div class="card-box">
            <h2 class="card-title" style="margin-bottom: 14px;">
                Kronologi kejadian
            </h2>

            <div style="font-size: 13.5px; color: var(--text-main); line-height: 1.7; white-space: pre-line; margin-bottom: 14px;">
                {{ $laporan->kronologi }}
            </div>

            <div style="font-size: 11.5px; color: var(--text-light);">
                Kronologi fiktif minimal · Tidak memuat nama, kontak, atau alamat tempat aman.
            </div>
        </div>

        <!-- CARD 3: JAWABAN TAMBAHAN (JIKA ADA) -->
        @if($laporan->jawabanLaporan && $laporan->jawabanLaporan->count() > 0)
            <div class="card-box">
                <h2 class="card-title" style="margin-bottom: 14px;">
                    Jawaban tambahan
                </h2>

                <div style="display: flex; flex-direction: column; gap: 14px;">
                    @foreach ($laporan->jawabanLaporan as $jawaban)
                        <div>
                            <div style="font-size: 12px; color: var(--text-light); margin-bottom: 3px;">
                                {{ $jawaban->pertanyaanLaporan->teks_pertanyaan ?? 'Pertanyaan' }}
                            </div>
                            <div style="font-size: 13.5px; color: var(--text-main); font-weight: 500;">
                                {{ $jawaban->isi_jawaban ?: '-' }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- CARD 4: BUKTI PENDUKUNG -->
        <div class="card-box">
            <h2 class="card-title" style="margin-bottom: 14px;">
                Bukti pendukung <span style="font-weight: normal; font-size: 13px; color: var(--text-muted);">· opsional</span>
            </h2>

            @if($laporan->buktiLaporan && $laporan->buktiLaporan->count() > 0)
                <div style="display: flex; flex-direction: column; gap: 8px;">
                    @foreach ($laporan->buktiLaporan as $bukti)
                        <div style="display: flex; align-items: center; justify-content: space-between; padding: 10px 14px; background: #fbf6f9; border-radius: var(--radius-sm); border: 1px solid var(--border-card);">
                            <div style="display: flex; align-items: center; gap: 10px; font-size: 13px;">
                                @if(preg_match('/\.(jpg|jpeg|png|webp|gif)$/i', $bukti->nama_file))
                                    <img src="{{ asset('storage/' . $bukti->path_file) }}" alt="{{ $bukti->nama_file }}" style="width: 42px; height: 42px; object-fit: cover; border-radius: 6px; border: 1px solid var(--border-card);">
                                @else
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                                @endif
                                <div>
                                    <div style="font-weight: 600; color: var(--text-main);">{{ $bukti->nama_file }}</div>
                                    <div style="font-size: 11px; color: var(--text-muted);">Bukti pendukung terverifikasi</div>
                                </div>
                            </div>
                            @if($bukti->path_file)
                                <a href="{{ asset('storage/' . $bukti->path_file) }}" target="_blank" class="btn-table-action" style="padding: 4px 10px; font-size: 11.5px;">
                                    Lihat Berkas
                                </a>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <!-- EMPTY STATE BUKTI SESUAI FIGMA U03 -->
                <div style="border: 1.5px dashed var(--border-input); border-radius: var(--radius-md); padding: 24px; text-align: center; background: #fdfcfd;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin: 0 auto 8px; color: var(--text-light); display: block;">
                        <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                    <div style="font-size: 13.5px; font-weight: 600; color: var(--text-main); margin-bottom: 4px;">
                        Tidak ada bukti dilampirkan
                    </div>
                    <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 14px;">
                        Laporan ini dikirim tanpa berkas. Bukti bukan syarat untuk mulai bercerita.
                    </div>
                    <a href="#" class="btn-secondary-amk" style="padding: 6px 14px; font-size: 12px;">
                        Lihat panduan bukti
                    </a>
                </div>
            @endif
        </div>

    </div>

    <!-- RIGHT COLUMN: PENANGANAN LAPORAN -->
    <div class="detail-side-column">

        <!-- CARD PENANGANAN -->
        <div class="side-card">
            <h3 class="side-card-title">Penanganan laporan</h3>

            <div style="display: flex; flex-direction: column; gap: 14px; margin-bottom: 16px;">
                <div style="border-bottom: 1px solid var(--border-card); padding-bottom: 10px;">
                    <div style="font-size: 11.5px; color: var(--text-light); margin-bottom: 2px;">Dikirim</div>
                    <div style="font-size: 13px; font-weight: 600; color: var(--text-main);">
                        {{ $dateLaporanFormatted }}
                    </div>
                </div>

                <div style="border-bottom: 1px solid var(--border-card); padding-bottom: 10px;">
                    <div style="font-size: 11.5px; color: var(--text-light); margin-bottom: 2px;">Mulai ditinjau</div>
                    <div style="font-size: 13px; font-weight: 600; color: var(--text-main);">
                        2 November 2026 · 09.15 WIB
                    </div>
                </div>
            </div>

            <p style="font-size: 12px; color: var(--text-muted); line-height: 1.5; margin-bottom: 16px;">
                Petugas memeriksa informasi awal dan kebutuhan pendampingan.
            </p>

            <a href="#" class="btn-primary-amk" style="width: 100%; justify-content: center; margin-bottom: 12px;">
                <span>Lihat riwayat penanganan</span>
                <span>→</span>
            </a>

            <div style="font-size: 11px; color: var(--text-light); line-height: 1.4;">
                Riwayat dan catatan tersedia di halaman pelacakan laporan yang sudah ada.
            </div>
        </div>

        <!-- BANNERS EDUKASI -->
        <div class="side-card-banner banner-sage">
            <div class="side-card-banner-head">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    <polyline points="9 12 11 14 15 10"/>
                </svg>
                <span>Ada pembaruan di akunmu</span>
            </div>
            <p>
                Buka riwayat untuk membaca perkembangan. Notifikasi tidak menyertakan isi kronologi.
            </p>
        </div>

        <div class="side-card-banner" style="background: var(--purple-bg); border: 1px solid var(--purple-border);">
            <div class="side-card-banner-head" style="color: var(--purple-text);">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    <polyline points="9 12 11 14 15 10"/>
                </svg>
                <span>Bagikan seperlunya</span>
            </div>
            <p style="color: #492864;">
                Isi laporan bukan publikasi. Tidak ada aksi membagikan identitas pelapor.
            </p>
        </div>

        <a href="#" class="btn-secondary-amk" style="width: 100%; justify-content: center;">
            Lihat layanan bantuan
        </a>

    </div>

</div>

@endsection