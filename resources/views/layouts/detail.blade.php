@extends('layouts.pengguna')

@section('title', 'Detail Konsultasi ' . $permintaan->kode)

@include('user.konsultasi._aset')

@section('content')
@php
    $jadwal = $permintaan->jadwal;
    $mulai = $jadwal->waktuMulai();
    $judul = [
        'menunggu' => 'Menunggu konfirmasi',
        'disetujui' => 'Detail sesi terkonfirmasi',
        'ditolak' => 'Permintaan ditolak',
        'selesai' => 'Sesi selesai',
        'dibatalkan' => 'Konsultasi dibatalkan',
    ][$permintaan->status_permintaan] ?? 'Detail konsultasi';
    $info = [
        'menunggu' => ['Permintaan sedang ditinjau', 'Pendamping akan mengonfirmasi jadwal ini. Kamu masih bisa membatalkannya sebelum sesi dimulai.'],
        'disetujui' => ['Jadwal konsultasi dikonfirmasi', 'Pesan pengingat tidak menyertakan topik atau isi sesi.'],
        'ditolak' => ['Jadwal ini tidak dapat dikonfirmasi', 'Silakan pilih jadwal lain yang tersedia.'],
        'selesai' => ['Sesi telah selesai', 'Terima kasih sudah meluangkan waktu untuk dirimu.'],
        'dibatalkan' => ['Konsultasi telah dibatalkan', 'Slot jadwal sudah dilepas. Kamu bisa mengajukan sesi lain kapan saja.'],
    ][$permintaan->status_permintaan] ?? ['Status konsultasi', ''];
@endphp
<div class="konsultasi-page">

    <div class="konsultasi-intro">
        <nav class="konsultasi-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('pengguna.konsultasi.saya') }}">Konsultasi saya</a><span>/</span><span>{{ $permintaan->kode }}</span>
        </nav>
        <h1 class="konsultasi-title">{{ $judul }}</h1>
        <p class="konsultasi-subtitle">Detail ini tidak menampilkan catatan klinis.</p>
    </div>

    @include('user.konsultasi._alert')

    <div class="konsultasi-info {{ in_array($permintaan->status_permintaan, ['ditolak', 'dibatalkan']) ? 'muted' : '' }}">
        <img src="{{ asset('assets/icons/shield-check.svg') }}" alt="">
        <div>
            <strong>{{ $info[0] }}</strong>
            <p>{{ $info[1] }}</p>
        </div>
    </div>

    <div class="konsultasi-split reverse">
        <section class="konsultasi-card">
            <h2>{{ $permintaan->kode }}</h2>
            <span class="ksl-badge {{ $permintaan->status_permintaan }}">{{ $permintaan->label_status }}</span>
            <p><strong>{{ $jadwal->psikolog->nama_psikolog ?? '-' }}</strong></p>

            <dl class="konsultasi-detail-list">
                <div>
                    <dt>Tanggal</dt>
                    <dd>{{ $mulai->translatedFormat('l, j F Y') }}</dd>
                </div>
                <div>
                    <dt>Waktu / durasi</dt>
                    <dd>{{ $jadwal->rentangWaktu() }} WIB · {{ $jadwal->durasiMenit() }} menit</dd>
                </div>
                <div>
                    <dt>Metode sesi</dt>
                    <dd>{{ $permintaan->label_metode }}{{ $permintaan->jenis_konsultasi === 'online' ? ' · Ruang konsultasi AMANKAN' : '' }}</dd>
                </div>
                <div>
                    <dt>Alias konsultasi</dt>
                    <dd>{{ $permintaan->alias }}</dd>
                </div>
                <div class="lebar">
                    <dt>Topik</dt>
                    <dd>{{ $permintaan->topik }}</dd>
                </div>
            </dl>

            @if($permintaan->bisaDibatalkan())
                <div class="konsultasi-actions">
                    <button type="button" class="ksl-btn danger" data-ksl-open-dialog="kslDialogBatal">Batalkan sesi</button>
                </div>
            @endif
        </section>

        <aside class="konsultasi-stack">
            @if(in_array($permintaan->status_permintaan, ['menunggu', 'disetujui']))
                <div class="konsultasi-card">
                    <h2>Sebelum sesi</h2>
                    <ul class="konsultasi-checklist">
                        <li>Pilih tempat yang cukup privat</li>
                        <li>Periksa koneksi dan perangkat</li>
                        <li>Siapkan air minum dan alat tulis</li>
                        <li>Catat pertanyaan jika kamu ingin</li>
                    </ul>
                    <p class="konsultasi-small">Kamu boleh meminta jeda atau memilih topik yang nyaman. Tidak perlu menyiapkan cerita yang sempurna.</p>
                </div>
            @endif
            @if(in_array($permintaan->status_permintaan, ['ditolak', 'dibatalkan', 'selesai']))
                <a href="{{ route('pengguna.konsultasi.psikolog', $jadwal->id_psikolog) }}" class="ksl-btn primary">Ajukan jadwal lain</a>
            @endif
            <a href="{{ route('pengguna.konsultasi.saya') }}" class="ksl-btn secondary">← Kembali ke konsultasi saya</a>
        </aside>
    </div>
</div>

@if($permintaan->bisaDibatalkan())
    <dialog id="kslDialogBatal" class="konsultasi-dialog" aria-labelledby="kslDialogBatalJudul">
        <form method="POST" action="{{ route('pengguna.konsultasi.batal', $permintaan->id_permintaan) }}">
            @csrf
            @method('PATCH')
            <h2 id="kslDialogBatalJudul">Batalkan sesi ini?</h2>
            <p class="konsultasi-muted">
                {{ $permintaan->kode }} · {{ $mulai->translatedFormat('j M Y') }}, {{ $jadwal->rentangWaktu() }} WIB.
                Jika dibatalkan, slot akan dilepas dan kamu perlu mengajukan kembali untuk sesi lain.
            </p>
            <div class="konsultasi-actions">
                <button type="button" class="ksl-btn secondary" data-ksl-close-dialog>Kembali</button>
                <button type="submit" class="ksl-btn danger">Ya, batalkan sesi</button>
            </div>
        </form>
    </dialog>
@endif
@endsection
