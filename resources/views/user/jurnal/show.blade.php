@extends('layouts.pengguna')

@section('title', $jurnal->judul_diary . ' - Jurnal Pribadi')

@push('styles')
<style>
    {!! file_get_contents(resource_path('css/user-jurnal.css')) !!}
</style>
@endpush

@section('content')
@php
    $perasaan = $jurnal->perasaan ?: 'Belum tahu';
    $perasaanClass = match($perasaan) {
        'Cemas' => 'rose',
        'Belum tahu' => 'green',
        default => 'purple',
    };
    $tanggalFormatted = optional($jurnal->tanggal_diary)->locale('id')->translatedFormat('l, j F Y');
    $tanggalSingkat = optional($jurnal->tanggal_diary)->locale('id')->translatedFormat('j F Y');
    $namaUser = $pengguna->nama_pengguna ?? 'Nara';
@endphp

<div class="jurnal-page">

    <!-- Header -->
    <div class="jurnal-header">
        <nav class="jurnal-breadcrumb" aria-label="Breadcrumb">
            <span>Ruang saya</span>
            <span>/</span>
            <a href="{{ route('pengguna.jurnal.index') }}">Jurnal pribadi</a>
            <span>/</span>
            <span>Lihat catatan</span>
        </nav>
        <h1 class="jurnal-title">Jurnal — lihat</h1>
        <p class="jurnal-subtitle">
            Catatan pribadi {{ $namaUser }} · {{ $tanggalFormatted }}
        </p>
    </div>

    <!-- Flash Message -->
    @if(session('success'))
        <div class="jurnal-alert success" role="alert">
            <span>{{ session('success') }}</span>
            <button type="button" class="jurnal-alert-close" aria-label="Tutup">&times;</button>
        </div>
    @endif

    <!-- Banner Privasi -->
    <div class="jurnal-notice">
        <img src="{{ asset('assets/icons/shield-check.svg') }}" alt="" class="jurnal-notice-icon">
        <div class="jurnal-notice-body">
            <strong>Hanya untukmu</strong>
            <p>Jurnal dan target adalah ruang pribadi pengguna. Isinya tidak ditampilkan kepada admin, psikolog, atau anggota komunitas.</p>
        </div>
    </div>

    <!-- Konten Detail & Sidebar Info (2 Kolom) -->
    <div class="jurnal-split">

        <!-- Kolom Kiri: Isi Jurnal & Ruang Refleksi -->
        <div class="jurnal-main-col">
            <section class="jurnal-panel" aria-labelledby="detailJudulJurnal">
                <div class="jurnal-detail-badges">
                    <span class="jurnal-pill green">Hanya kamu</span>
                    <span class="jurnal-pill {{ $perasaanClass }}">Perasaan: {{ $perasaan }}</span>
                </div>

                <h2 id="detailJudulJurnal" class="jurnal-detail-title">{{ $jurnal->judul_diary }}</h2>
                <p class="jurnal-detail-date">{{ $tanggalFormatted }}</p>

                <div class="jurnal-detail-content">{{ $jurnal->isi_diary }}</div>

                <div class="jurnal-filter-actions" style="padding-top: 8px;">
                    <a href="{{ route('pengguna.jurnal.edit', $jurnal->id_diary) }}" class="btn-jurnal-primary">
                        Edit jurnal
                    </a>
                    <button
                        type="button"
                        class="btn-jurnal-danger-soft"
                        data-delete-jurnal
                        data-judul="{{ $jurnal->judul_diary }}"
                        data-delete-url="{{ route('pengguna.jurnal.destroy', $jurnal->id_diary) }}"
                    >
                        Hapus jurnal
                    </button>
                    <a href="{{ route('pengguna.jurnal.index') }}" class="btn-jurnal-outline">
                        Kembali ke daftar
                    </a>
                </div>
            </section>

            <!-- Ruang Refleksi -->
            <section class="jurnal-panel" aria-labelledby="headingRuangRefleksi">
                <h2 id="headingRuangRefleksi" class="jurnal-panel-heading">Ruang refleksi</h2>
                <div class="jurnal-prompt-block">
                    <strong>Apa yang ingin kuingat dari tulisan ini?</strong>
                    <p>Catatan ini memuat {{ $jurnal->jumlah_kata }} kata yang kamu tulis untuk dirimu sendiri.</p>
                </div>
                <p class="jurnal-table-meta">Refleksi pribadi · Tidak dibagikan kepada orang lain</p>
            </section>
        </div>

        <!-- Kolom Kanan: Tentang Catatan Ini & Notifikasi Pribadi -->
        <div class="jurnal-side-col">
            <section class="jurnal-panel" aria-labelledby="headingTentangCatatan">
                <h2 id="headingTentangCatatan" class="jurnal-panel-heading">Tentang catatan ini</h2>

                <div class="jurnal-meta-list">
                    <div class="jurnal-meta-row">
                        <strong>Tanggal jurnal</strong>
                        <span>{{ $tanggalSingkat }}</span>
                    </div>
                    <div class="jurnal-meta-row">
                        <strong>Perasaan</strong>
                        <span>{{ $perasaan }}</span>
                    </div>
                    <div class="jurnal-meta-row">
                        <strong>Akses catatan</strong>
                        <span>Hanya pengguna pemilik jurnal</span>
                    </div>
                </div>

                <p class="jurnal-field-helper">
                    Admin dan psikolog tidak dapat mengakses isi jurnal ini. Jurnal bukan catatan konsultasi atau catatan klinis.
                </p>
            </section>

            <div class="jurnal-notice">
                <img src="{{ asset('assets/icons/shield-check.svg') }}" alt="" class="jurnal-notice-icon">
                <div class="jurnal-notice-body">
                    <strong>Notifikasi pribadi</strong>
                    <p>Tidak ada cuplikan jurnal yang dikirim melalui notifikasi. Isi catatan tetap ditampilkan hanya di ruang pribadimu.</p>
                </div>
            </div>
        </div>

    </div>

</div>

@include('user.jurnal._modal_hapus')
@endsection

@push('scripts')
<script>
    {!! file_get_contents(resource_path('js/user-jurnal.js')) !!}
</script>
@endpush
