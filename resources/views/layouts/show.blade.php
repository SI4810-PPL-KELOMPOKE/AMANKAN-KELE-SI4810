@extends('layouts.pengguna')

@section('title', 'Ajukan Konsultasi')

@include('user.konsultasi._aset')

@section('content')
<div class="konsultasi-page">

    <div class="konsultasi-intro">
        <nav class="konsultasi-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ route('pengguna.konsultasi.index') }}">Konsultasi</a><span>/</span><span>{{ $psikolog->nama_psikolog }}</span>
        </nav>
        <h1 class="konsultasi-title">Pendamping untuk langkahmu.</h1>
        <p class="konsultasi-subtitle">Kenali pendamping, lalu pilih jadwal dan ajukan konsultasi.</p>
    </div>

    @include('user.konsultasi._alert')

    <div class="konsultasi-split">

        <div class="konsultasi-stack">
            <div class="konsultasi-card">
                <div class="psikolog-avatar besar" aria-hidden="true">{{ strtoupper(substr($psikolog->nama_psikolog, 0, 1)) }}</div>
                <h2 class="psikolog-nama">{{ $psikolog->nama_psikolog }}</h2>
                <p class="konsultasi-muted">Psikolog · Bahasa Indonesia</p>
                <span class="ksl-badge ungu">{{ $psikolog->spesialisasi }}</span>
            </div>
            <div class="konsultasi-info">
                <img src="{{ asset('assets/icons/shield-check.svg') }}" alt="">
                <div>
                    <strong>Privasi sesi</strong>
                    <p>Catatan sesi hanya tersedia bagi psikolog yang ditugaskan. Informasi pribadi tidak tampil pada daftar jadwal.</p>
                </div>
            </div>
        </div>

        <div class="konsultasi-stack">
            @if($jadwalPerTanggal->isEmpty())
                {{-- Alternative process UC-05: informasi konsultasi tidak tersedia --}}
                <div class="konsultasi-card">
                    <h2>Jadwal belum tersedia</h2>
                    <p class="konsultasi-muted">
                        Informasi konsultasi untuk {{ $psikolog->nama_psikolog }} belum tersedia saat ini.
                        Silakan cek kembali nanti atau pilih pendamping lain.
                    </p>
                    <div class="konsultasi-actions">
                        <a href="{{ route('pengguna.konsultasi.index') }}" class="ksl-btn secondary">Lihat psikolog lain</a>
                    </div>
                </div>
            @else
                <form method="POST" action="{{ route('pengguna.konsultasi.store') }}" class="konsultasi-stack" novalidate>
                    @csrf

                    <section class="konsultasi-card">
                        <h2>1. Pilih jadwal tersedia</h2>

                        <div class="konsultasi-dates" role="group" aria-label="Pilih tanggal">
                            @foreach($jadwalPerTanggal as $tanggal => $items)
                                @php $c = \Carbon\Carbon::parse($tanggal); @endphp
                                <button type="button" data-ksl-date="{{ $tanggal }}"
                                        class="ksl-date {{ $tanggal === $tanggalTerpilih ? 'active' : '' }}"
                                        aria-pressed="{{ $tanggal === $tanggalTerpilih ? 'true' : 'false' }}">
                                    <span class="hari">{{ $c->translatedFormat('D') }}</span>
                                    <span class="tgl">{{ $c->format('d') }}</span>
                                    <span class="bulan">{{ $c->translatedFormat('M Y') }}</span>
                                </button>
                            @endforeach
                        </div>

                        <p class="konsultasi-muted">Waktu Indonesia Barat (WIB)</p>

                        @foreach($jadwalPerTanggal as $tanggal => $items)
                            <fieldset data-ksl-slots="{{ $tanggal }}" class="konsultasi-slots" @if($tanggal !== $tanggalTerpilih) hidden @endif>
                                <legend class="konsultasi-small">Jam pada {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('l, j F Y') }}</legend>
                                @foreach($items as $jadwal)
                                    @php
                                        $label = \Carbon\Carbon::parse($jadwal->tanggal_konsultasi)->translatedFormat('l, j F Y')
                                            . ' · ' . $jadwal->rentangWaktu() . ' WIB';
                                    @endphp
                                    <label class="ksl-slot">
                                        <input type="radio" name="id_jadwal" value="{{ $jadwal->id_jadwal }}"
                                               data-label="{{ $label }}"
                                               @checked((string) $jadwalTerpilih === (string) $jadwal->id_jadwal)>
                                        <span>{{ $jadwal->rentangWaktu() }}</span>
                                    </label>
                                @endforeach
                            </fieldset>
                        @endforeach

                        @error('id_jadwal')<span class="konsultasi-error">{{ $message }}</span>@enderror
                    </section>

                    <section class="konsultasi-card">
                        <h2>2. Pendaftaran konsultasi</h2>

                        <label class="konsultasi-field">
                            <span>Nama panggilan · wajib</span>
                            <input type="text" name="nama_panggilan" maxlength="50" class="konsultasi-input"
                                   value="{{ old('nama_panggilan', $pengguna->nama_depan) }}">
                            @error('nama_panggilan')<span class="konsultasi-error">{{ $message }}</span>@enderror
                        </label>

                        <label class="konsultasi-field">
                            <span>Topik yang ingin dibahas · wajib</span>
                            <select name="topik" class="konsultasi-input">
                                <option value="">Pilih topik</option>
                                @foreach($topikList as $topik)
                                    <option value="{{ $topik }}" @selected(old('topik') === $topik)>{{ $topik }}</option>
                                @endforeach
                            </select>
                            @error('topik')<span class="konsultasi-error">{{ $message }}</span>@enderror
                        </label>

                        <label class="konsultasi-field">
                            <span>Hal yang ingin disampaikan · opsional</span>
                            <textarea name="deskripsi" rows="4" maxlength="1000" class="konsultasi-input"
                                      placeholder="Ceritakan harapanmu dari sesi ini, jika kamu ingin.">{{ old('deskripsi') }}</textarea>
                            @error('deskripsi')<span class="konsultasi-error">{{ $message }}</span>@enderror
                        </label>

                        <label class="konsultasi-field">
                            <span>Metode sesi · wajib</span>
                            <select name="jenis_konsultasi" class="konsultasi-input">
                                <option value="online" @selected(old('jenis_konsultasi', 'online') === 'online')>Daring melalui ruang konsultasi AMANKAN</option>
                                <option value="tatap_muka" @selected(old('jenis_konsultasi') === 'tatap_muka')>Tatap muka</option>
                            </select>
                            @error('jenis_konsultasi')<span class="konsultasi-error">{{ $message }}</span>@enderror
                        </label>

                        <label class="konsultasi-check">
                            <input type="checkbox" name="persetujuan" value="1" @checked(old('persetujuan'))>
                            <span>Saya memahami proses konsultasi dan setuju informasi ini digunakan oleh pendamping yang ditugaskan.</span>
                        </label>
                        @error('persetujuan')<span class="konsultasi-error">{{ $message }}</span>@enderror

                        <p class="konsultasi-ringkasan" id="kslRingkasanJadwal" aria-live="polite"></p>

                        <button type="submit" class="ksl-btn primary full">Ajukan konsultasi</button>
                        <p class="konsultasi-small">Permintaan perlu dikonfirmasi. Jadwal belum pasti sampai status berubah menjadi Terkonfirmasi.</p>
                    </section>
                </form>
            @endif

            @if($riwayat)
                <section class="konsultasi-card">
                    <h2>Status konsultasi saya</h2>
                    <div class="konsultasi-toolbar">
                        <strong>{{ $riwayat->kode }}</strong>
                        <span class="ksl-badge {{ $riwayat->status_permintaan }}">{{ $riwayat->label_status }}</span>
                    </div>
                    <p>
                        {{ \Carbon\Carbon::parse($riwayat->jadwal->tanggal_konsultasi)->translatedFormat('l, j F Y') }}
                        · {{ $riwayat->jadwal->rentangWaktu() }} WIB
                    </p>
                    <div class="konsultasi-actions">
                        <a href="{{ route('pengguna.konsultasi.detail', $riwayat->id_permintaan) }}" class="ksl-btn secondary">Lihat detail</a>
                    </div>
                </section>
            @endif
        </div>
    </div>
</div>
@endsection
