@extends('layouts.pengguna')

@section('title', 'Konsultasi Saya')

@include('user.konsultasi._aset')

@section('content')
@php
    $total = $jumlah->sum();
    $tabs = [
        '' => 'Semua · ' . $total,
        'menunggu' => 'Menunggu · ' . ($jumlah['menunggu'] ?? 0),
        'disetujui' => 'Terkonfirmasi · ' . ($jumlah['disetujui'] ?? 0),
        'selesai' => 'Selesai · ' . ($jumlah['selesai'] ?? 0),
        'dibatalkan' => 'Dibatalkan · ' . ($jumlah['dibatalkan'] ?? 0),
    ];
@endphp
<div class="konsultasi-page">

    <div class="konsultasi-intro">
        <nav class="konsultasi-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('pengguna.konsultasi.index') }}">Konsultasi</a><span>/</span><span>Konsultasi saya</span>
        </nav>
        <h1 class="konsultasi-title">Konsultasi saya &amp; status</h1>
        <p class="konsultasi-subtitle">Pantau permintaan dan jadwal sesi tanpa menampilkan isi percakapan.</p>
    </div>

    @include('user.konsultasi._alert')

    <div class="konsultasi-toolbar">
        <nav class="konsultasi-tabs" aria-label="Filter status">
            @foreach($tabs as $nilai => $label)
                <a href="{{ route('pengguna.konsultasi.saya', array_filter(['status' => $nilai, 'cari' => $cari, 'rentang' => $rentang])) }}"
                   class="ksl-tab {{ $status === $nilai ? 'active' : '' }}">{{ $label }}</a>
            @endforeach
        </nav>
        <a href="{{ route('pengguna.konsultasi.index') }}" class="ksl-btn primary">Cari psikolog</a>
    </div>

    <section class="konsultasi-card">
        <h2>Daftar konsultasi</h2>

        <form method="GET" action="{{ route('pengguna.konsultasi.saya') }}" class="konsultasi-filter empat">
            <label class="konsultasi-field">
                <span>Cari ID / pendamping</span>
                <input type="search" name="cari" value="{{ $cari }}" class="konsultasi-input" placeholder="ID atau nama psikolog">
            </label>
            <label class="konsultasi-field">
                <span>Rentang jadwal</span>
                <select name="rentang" class="konsultasi-input">
                    <option value="">Semua tanggal</option>
                    <option value="mendatang" @selected($rentang === 'mendatang')>Mendatang</option>
                    <option value="lampau" @selected($rentang === 'lampau')>Sudah lewat</option>
                </select>
            </label>
            <label class="konsultasi-field">
                <span>Status</span>
                <select name="status" class="konsultasi-input">
                    <option value="">Semua status</option>
                    @foreach(\App\Models\PermintaanKonsultasi::LABEL_STATUS as $nilai => $label)
                        <option value="{{ $nilai }}" @selected($status === $nilai)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <button type="submit" class="ksl-btn secondary">Terapkan</button>
        </form>

        @if($permintaans->isEmpty())
            <div class="konsultasi-empty">
                @if($cari !== '' || $status !== '' || $rentang !== '')
                    <strong>Tidak ada hasil{{ $cari !== '' ? ' untuk ' . $cari : '' }}</strong>
                    <p class="konsultasi-muted">Tidak ada konsultasi yang sesuai dengan pencarian dan filter ini.</p>
                    <div class="konsultasi-actions">
                        <a href="{{ route('pengguna.konsultasi.saya') }}" class="ksl-btn secondary">Atur ulang filter</a>
                    </div>
                @else
                    <strong>Belum ada konsultasi</strong>
                    <p class="konsultasi-muted">Pilih psikolog dan jadwal untuk mengajukan konsultasi pertamamu.</p>
                    <div class="konsultasi-actions">
                        <a href="{{ route('pengguna.konsultasi.index') }}" class="ksl-btn primary">Cari psikolog</a>
                    </div>
                @endif
            </div>
        @else
            <div class="konsultasi-table-wrap">
                <table class="konsultasi-table">
                    <thead>
                        <tr>
                            <th>ID konsultasi</th>
                            <th>Pendamping</th>
                            <th>Jadwal / WIB</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($permintaans as $item)
                            <tr>
                                <td><strong>{{ $item->kode }}</strong></td>
                                <td>{{ $item->jadwal->psikolog->nama_psikolog ?? '-' }}</td>
                                <td>
                                    {{ \Carbon\Carbon::parse($item->jadwal->tanggal_konsultasi)->translatedFormat('j M Y') }}<br>
                                    <span class="konsultasi-small">{{ $item->jadwal->rentangWaktu() }}</span>
                                </td>
                                <td><span class="ksl-badge {{ $item->status_permintaan }}">{{ $item->label_status }}</span></td>
                                <td>
                                    <a href="{{ route('pengguna.konsultasi.detail', $item->id_permintaan) }}" class="ksl-btn secondary">
                                        {{ $item->status_permintaan === 'menunggu' ? 'Lihat pengajuan' : 'Detail sesi' }}
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($permintaans->hasPages())
                <div class="konsultasi-toolbar">
                    <span class="konsultasi-small">Halaman {{ $permintaans->currentPage() }} dari {{ $permintaans->lastPage() }}</span>
                    <div class="konsultasi-actions">
                        @if($permintaans->previousPageUrl())
                            <a href="{{ $permintaans->previousPageUrl() }}" class="ksl-btn secondary">‹ Sebelumnya</a>
                        @endif
                        @if($permintaans->nextPageUrl())
                            <a href="{{ $permintaans->nextPageUrl() }}" class="ksl-btn secondary">Berikutnya ›</a>
                        @endif
                    </div>
                </div>
            @endif
        @endif

        <p class="konsultasi-small">Alias psikolog untuk tiap konsultasi memakai format P-0000, berbeda dari alias laporan anonim.</p>
    </section>
</div>
@endsection
