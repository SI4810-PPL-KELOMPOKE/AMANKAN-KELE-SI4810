@extends('layouts.pengguna')

@section('title', 'Konsultasi')

@include('user.konsultasi._aset')

@section('content')
<div class="konsultasi-page">

    <div class="konsultasi-intro">
        <nav class="konsultasi-breadcrumb" aria-label="Breadcrumb">
            <span>Konsultasi</span><span>/</span><span>Temukan pendamping</span>
        </nav>
        <h1 class="konsultasi-title">Ada ruang untuk ceritamu.</h1>
        <p class="konsultasi-subtitle">Kenali psikolog dan pilih waktu yang nyaman.</p>
    </div>

    @include('user.konsultasi._alert')

    <div class="konsultasi-info">
        <img src="{{ asset('assets/icons/shield-check.svg') }}" alt="">
        <div>
            <strong>Tidak harus tahu harus mulai dari mana</strong>
            <p>Kamu boleh datang dengan pertanyaan, perasaan yang belum jelas, atau sekadar ingin didengar. Konsultasi bukan layanan darurat.</p>
        </div>
    </div>

    <form method="GET" action="{{ route('pengguna.konsultasi.index') }}" class="konsultasi-filter">
        <label class="konsultasi-field">
            <span>Cari pendamping</span>
            <input type="search" name="cari" value="{{ $cari }}" class="konsultasi-input" placeholder="Nama atau topik pendampingan">
        </label>
        <label class="konsultasi-field">
            <span>Fokus pendampingan</span>
            <select name="fokus" class="konsultasi-input">
                <option value="">Semua topik</option>
                @foreach($daftarFokus as $item)
                    <option value="{{ $item }}" @selected($fokus === $item)>{{ $item }}</option>
                @endforeach
            </select>
        </label>
        <div class="konsultasi-actions">
            <button type="submit" class="ksl-btn primary">Terapkan</button>
            @if($cari !== '' || $fokus !== '')
                <a href="{{ route('pengguna.konsultasi.index') }}" class="ksl-btn secondary">Atur ulang</a>
            @endif
        </div>
    </form>

    <div class="konsultasi-toolbar">
        <strong>{{ $jumlahTersedia }} psikolog tersedia</strong>
        <a href="{{ route('pengguna.konsultasi.saya') }}" class="konsultasi-link">Konsultasi saya →</a>
    </div>

    @if($psikologs->isEmpty())
        <div class="konsultasi-card">
            <strong>Belum ada psikolog yang cocok</strong>
            <p class="konsultasi-muted">Coba ubah kata kunci atau fokus pendampingan.</p>
        </div>
    @else
        <div class="konsultasi-grid-3">
            @foreach($psikologs as $psikolog)
                @php $jadwal = $jadwalTerdekat->get($psikolog->id_psikolog); @endphp
                <article class="konsultasi-card">
                    <div class="psikolog-avatar" aria-hidden="true">{{ strtoupper(substr($psikolog->nama_psikolog, 0, 1)) }}</div>
                    <span class="ksl-badge disetujui">Konsultasi daring &amp; tatap muka</span>
                    <h2 class="psikolog-nama">{{ $psikolog->nama_psikolog }}</h2>
                    <p>{{ $psikolog->spesialisasi }}</p>
                    <div>
                        <p class="konsultasi-small">Jadwal terdekat</p>
                        @if($jadwal)
                            <p><strong>
                                {{ \Carbon\Carbon::parse($jadwal->tanggal_konsultasi)->translatedFormat('l, j M') }}
                                · {{ str_replace(':', '.', substr($jadwal->waktu_mulai, 0, 5)) }} WIB
                            </strong></p>
                        @else
                            <p class="konsultasi-muted">Belum ada jadwal tersedia</p>
                        @endif
                    </div>
                    <a href="{{ route('pengguna.konsultasi.psikolog', $psikolog->id_psikolog) }}" class="ksl-btn secondary psikolog-cta">
                        Lihat profil &amp; jadwal
                    </a>
                </article>
            @endforeach
        </div>
    @endif

    @if($permintaanTerakhir)
        <section class="konsultasi-card">
            <h2>Permintaan konsultasimu</h2>
            <span class="ksl-badge {{ $permintaanTerakhir->status_permintaan }}">{{ $permintaanTerakhir->label_status }}</span>
            <p><strong>{{ $permintaanTerakhir->jadwal->psikolog->nama_psikolog ?? '-' }}</strong></p>
            <p class="konsultasi-muted">
                {{ \Carbon\Carbon::parse($permintaanTerakhir->jadwal->tanggal_konsultasi)->translatedFormat('l, j F Y') }}
                · {{ $permintaanTerakhir->jadwal->rentangWaktu() }} WIB · {{ $permintaanTerakhir->label_metode }}
            </p>
            <div class="konsultasi-actions">
                <a href="{{ route('pengguna.konsultasi.detail', $permintaanTerakhir->id_permintaan) }}" class="ksl-btn secondary">Detail konsultasi</a>
            </div>
        </section>
    @endif

    <div class="konsultasi-grid-2">
        <div class="konsultasi-card">
            <h2>Sebelum sesi</h2>
            <p class="konsultasi-muted">Pilih tempat yang cukup privat, periksa koneksi, dan siapkan hal yang ingin kamu bahas. Tidak perlu menyiapkan cerita yang sempurna.</p>
        </div>
        <div class="konsultasi-card">
            <h2>Kamu berhak memilih</h2>
            <p class="konsultasi-muted">Beri tahu pendamping jika ada topik yang belum ingin dibahas. Kamu boleh meminta jeda atau membatalkan sesi sebelum jadwal dimulai.</p>
        </div>
    </div>
</div>
@endsection
