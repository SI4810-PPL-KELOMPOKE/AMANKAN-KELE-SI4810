@extends('layouts.pengguna')

@section('title', 'Pendaftaran Program')

@push('styles')
    @vite([
        'resources/css/pendaftaran-program.css',
        'resources/js/pendaftaran-program.js'
    ])
@endpush

@section('content')

@php
    $formatTanggal = function ($tanggal) {
        return $tanggal
            ? \Carbon\Carbon::parse($tanggal)->locale('id')->translatedFormat('d F Y')
            : '-';
    };

    $formatWaktu = function ($waktu) {
        return $waktu ? substr((string) $waktu, 0, 5) . ' WIB' : '-';
    };
@endphp

<div class="registration-page">

    {{-- HEADER --}}
    <div class="registration-header">
        <a href="{{ route('pengguna.program.index') }}" class="registration-back">
            ← Kembali ke katalog program
        </a>

        <div class="registration-heading">
            <span class="registration-eyebrow">PROGRAM PEMBERDAYAAN</span>
            <h1>Formulir Pendaftaran</h1>
            <p>
                Lengkapi informasi berikut untuk mendaftarkan diri
                pada program yang kamu pilih.
            </p>
        </div>
    </div>

    {{-- NOTIFIKASI --}}
    @if(session('error'))
        <div class="registration-alert alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="registration-alert alert-error">
            <strong>Periksa kembali formulir kamu.</strong>
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="registration-layout">

        {{-- INFORMASI PROGRAM --}}
        <aside class="registration-program-card">
            <span class="registration-card-label">PROGRAM YANG DIPILIH</span>

            <h2>{{ $program->nama_program }}</h2>

            <p class="registration-program-description">
                {{ $program->deskripsi ?? 'Program pemberdayaan AMANKAN.' }}
            </p>

            <div class="registration-program-details">

                <div>
                    <span>Kategori</span>
                    <strong>{{ $program->jenis_program ?? '-' }}</strong>
                </div>

                <div>
                    <span>Tanggal</span>
                    <strong>
                        {{ $formatTanggal($program->tanggal_mulai) }}
                        –
                        {{ $formatTanggal($program->tanggal_selesai) }}
                    </strong>
                </div>

                <div>
                    <span>Waktu</span>
                    <strong>
                        {{ $formatWaktu($program->waktu_mulai ?? null) }}
                        –
                        {{ $formatWaktu($program->waktu_selesai ?? null) }}
                    </strong>
                </div>

                <div>
                    <span>Metode</span>
                    <strong>{{ ucfirst($program->metode_program ?? '-') }}</strong>
                </div>

                <div>
                    <span>Lokasi</span>
                    <strong>{{ $program->lokasi_program ?? '-' }}</strong>
                </div>

                <div>
                    <span>Kuota</span>
                    <strong>{{ $program->kapasitas }} peserta</strong>
                </div>

            </div>

            @if(!empty($program->syarat_peserta))
                <div class="registration-requirements">
                    <strong>Persyaratan peserta</strong>
                    <p>{{ $program->syarat_peserta }}</p>
                </div>
            @endif
        </aside>

        {{-- FORM PENDAFTARAN --}}
        <section class="registration-form-card">

            <div class="registration-form-heading">
                <h2>Data pendaftaran</h2>
                <p>Isi seluruh informasi dengan benar.</p>
            </div>

            <form
                action="{{ route('pengguna.program.store') }}"
                method="POST"
            >
                @csrf

                <input
                    type="hidden"
                    name="id_program"
                    value="{{ $program->id_program }}"
                >

                {{-- NAMA PESERTA --}}
                <div class="registration-field">
                    <label for="alias_peserta">
                        Nama peserta
                        <span>*</span>
                    </label>

                    <input
                        type="text"
                        id="alias_peserta"
                        name="alias_peserta"
                        value="{{ old('alias_peserta', $pengguna->nama_pengguna ?? '') }}"
                        maxlength="100"
                        placeholder="Masukkan nama peserta"
                        required
                    >

                    @error('alias_peserta')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- WILAYAH DOMISILI --}}
                <div class="registration-field">
                    <label for="wilayah_domisili">
                        Wilayah domisili
                        <span>*</span>
                    </label>

                    <input
                        type="text"
                        id="wilayah_domisili"
                        name="wilayah_domisili"
                        value="{{ old('wilayah_domisili') }}"
                        maxlength="150"
                        placeholder="Contoh: Bojongsoang, Bandung"
                        required
                    >

                    @error('wilayah_domisili')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- MOTIVASI --}}
                <div class="registration-field">
                    <label for="motivasi">
                        Motivasi mengikuti program
                        <span>*</span>
                    </label>

                    <textarea
                        id="motivasi"
                        name="motivasi"
                        rows="5"
                        maxlength="1000"
                        placeholder="Ceritakan alasan dan harapanmu mengikuti program ini..."
                        required
                    >{{ old('motivasi') }}</textarea>

                    <small class="field-hint">
                        Maksimal 1.000 karakter.
                    </small>

                    @error('motivasi')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- PERSETUJUAN --}}
                <div class="registration-consent">
                    <label for="persetujuan_aturan">
                        <input
                            type="checkbox"
                            id="persetujuan_aturan"
                            name="persetujuan_aturan"
                            value="1"
                            {{ old('persetujuan_aturan') ? 'checked' : '' }}
                            required
                        >

                        <span>
                            Saya telah membaca dan menyetujui ketentuan
                            serta persyaratan program. Saya bersedia
                            mengikuti kegiatan sesuai dengan aturan
                            yang berlaku.
                        </span>
                    </label>

                    @error('persetujuan_aturan')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                {{-- TOMBOL --}}
                <div class="registration-actions">
                    <a
                        href="{{ route('pengguna.program.index') }}"
                        class="btn-cancel-registration"
                    >
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="btn-submit-registration"
                    >
                        Kirim Pendaftaran
                    </button>
                </div>

                <p class="registration-note">
                    Pendaftaran akan berstatus menunggu hingga diverifikasi
                    oleh admin AMANKAN.
                </p>

            </form>
        </section>

    </div>
</div>

@endsection
