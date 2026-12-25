@extends('layouts.pengguna')

@section('title', 'Tambah Jurnal Pribadi')

@push('styles')
<style>
    {!! file_get_contents(resource_path('css/user-jurnal.css')) !!}
</style>
@endpush

@section('content')
@php
    $selectedPerasaan = old('perasaan', 'Belum tahu');
    $hasErrors = isset($errors) && $errors->any();
@endphp

<div class="jurnal-page">

    <!-- Header -->
    <div class="jurnal-header">
        <nav class="jurnal-breadcrumb" aria-label="Breadcrumb">
            <span>Ruang saya</span>
            <span>/</span>
            <a href="{{ route('pengguna.jurnal.index') }}">Jurnal pribadi</a>
            <span>/</span>
            <span>Tambah jurnal</span>
        </nav>
        <h1 class="jurnal-title">Jurnal — tambah</h1>
        <p class="jurnal-subtitle">
            Tulisan baru untuk hari ini. Tidak perlu sempurna, cukup jujur pada dirimu.
        </p>
    </div>

    <!-- Banner Privasi -->
    <div class="jurnal-notice">
        <img src="{{ asset('assets/icons/shield-check.svg') }}" alt="" class="jurnal-notice-icon">
        <div class="jurnal-notice-body">
            <strong>Hanya untukmu</strong>
            <p>Jurnal dan target adalah ruang pribadi pengguna. Isinya tidak ditampilkan kepada admin, psikolog, atau anggota komunitas.</p>
        </div>
    </div>

    <!-- Form & Panduan Menulis (2 Kolom) -->
    <div class="jurnal-split">

        <!-- Kolom Kiri: Form Tulis Jurnal Baru -->
        <div class="jurnal-main-col">
            <section class="jurnal-panel" aria-labelledby="headingTulisJurnal">
                <h2 id="headingTulisJurnal" class="jurnal-panel-heading">Tulis jurnal baru</h2>

                <span class="jurnal-pill green">Hanya kamu yang dapat melihat</span>

                <form id="formJurnal" method="POST" action="{{ route('pengguna.jurnal.store') }}" class="jurnal-split" style="flex-direction: column; gap: 18px;" novalidate>
                    @csrf

                    <!-- Judul Jurnal -->
                    <div class="jurnal-field">
                        <label for="judulDiary">Judul jurnal *</label>
                        <input
                            id="judulDiary"
                            name="judul_diary"
                            type="text"
                            class="jurnal-input {{ (isset($errors) && $errors->has('judul_diary')) ? 'is-invalid' : '' }}"
                            value="{{ old('judul_diary') }}"
                            placeholder="Tulis judul catatanmu"
                            maxlength="150"
                            required
                        >
                        <p id="judulDiaryError" class="jurnal-field-error" style="display: {{ (isset($errors) && $errors->has('judul_diary')) ? 'block' : 'none' }};">
                            {{ (isset($errors) && $errors->has('judul_diary')) ? $errors->first('judul_diary') : 'Judul wajib diisi agar catatan mudah ditemukan.' }}
                        </p>
                    </div>

                    <!-- Tanggal Jurnal -->
                    <div class="jurnal-field">
                        <label for="tanggalDiary">Tanggal jurnal *</label>
                        <input
                            id="tanggalDiary"
                            name="tanggal_diary"
                            type="date"
                            class="jurnal-input {{ (isset($errors) && $errors->has('tanggal_diary')) ? 'is-invalid' : '' }}"
                            value="{{ old('tanggal_diary', now()->toDateString()) }}"
                            required
                        >
                        @if(isset($errors) && $errors->has('tanggal_diary'))
                            <p class="jurnal-field-error">{{ $errors->first('tanggal_diary') }}</p>
                        @endif
                    </div>

                    <!-- Perasaan (Opsional) -->
                    @include('user.jurnal._perasaan_pills', [
                        'perasaanOptions' => $perasaanOptions,
                        'selectedPerasaan' => $selectedPerasaan,
                    ])

                    <!-- Isi Jurnal -->
                    <div class="jurnal-field">
                        <label for="isiDiary">Isi jurnal *</label>
                        <textarea
                            id="isiDiary"
                            name="isi_diary"
                            class="jurnal-textarea {{ (isset($errors) && $errors->has('isi_diary')) ? 'is-invalid' : '' }}"
                            placeholder="Apa yang ingin kamu tuliskan hari ini?"
                            required
                        >{{ old('isi_diary') }}</textarea>
                        <p id="isiDiaryError" class="jurnal-field-error" style="display: {{ (isset($errors) && $errors->has('isi_diary')) ? 'block' : 'none' }};">
                            {{ (isset($errors) && $errors->has('isi_diary')) ? $errors->first('isi_diary') : 'Isi jurnal masih kosong. Tuliskan setidaknya satu kalimat.' }}
                        </p>
                        <p id="jurnalWordCounter" class="jurnal-field-helper" data-suffix="Draf baru belum tersimpan">
                            0 kata · Draf baru belum tersimpan
                        </p>
                    </div>

                    <!-- Box Validasi: Lengkapi judul dan isi -->
                    <div id="jurnalValidationAlert" class="jurnal-warning-box {{ $hasErrors ? 'visible' : '' }}" role="alert">
                        <img src="{{ asset('assets/icons/triangle-alert.svg') }}" alt="">
                        <div class="jurnal-warning-body">
                            <strong>Lengkapi judul dan isi</strong>
                            <p>Belum ada jurnal baru yang disimpan. Perasaan boleh dibiarkan “Belum tahu”.</p>
                        </div>
                    </div>

                    <!-- Aksi -->
                    <div class="jurnal-filter-actions">
                        <button type="submit" class="btn-jurnal-primary">Simpan jurnal</button>
                        <button
                            id="btnBatalJurnal"
                            type="button"
                            class="btn-jurnal-outline"
                            data-cancel-url="{{ route('pengguna.jurnal.index') }}"
                        >
                            Batal
                        </button>
                    </div>
                </form>
            </section>
        </div>

        <!-- Kolom Kanan: Status Draf & Pemantik Menulis -->
        <div class="jurnal-side-col">
            <section class="jurnal-panel" aria-labelledby="headingDrafBaru">
                <h2 id="headingDrafBaru" class="jurnal-panel-heading">Draf baru</h2>
                <span class="jurnal-pill amber">Belum tersimpan</span>
                <p class="jurnal-subtitle" style="color: var(--uj-dark);">
                    Jurnal baru belum masuk ke daftar. Pilih Simpan jurnal setelah melengkapi judul dan isi.
                </p>
                <p class="jurnal-field-helper">
                    Hanya kamu yang dapat melihat tulisan ini. Tidak ada penilaian, diagnosis, atau pembagian kepada admin dan psikolog.
                </p>
            </section>

            <section class="jurnal-panel" aria-labelledby="headingPemantik">
                <h2 id="headingPemantik" class="jurnal-panel-heading">Bila belum tahu harus menulis apa</h2>
                <div class="jurnal-prompt-block">
                    <p style="color: var(--uj-dark);">Apa yang kamu rasakan di tubuhmu hari ini?</p>
                    <p style="color: var(--uj-dark);">Apa satu hal kecil yang ingin kamu berikan untuk dirimu?</p>
                </div>
                <p class="jurnal-field-helper">
                    Pertanyaan ini hanya pemantik. Kamu boleh melewatinya.
                </p>
            </section>
        </div>

    </div>

</div>

<!-- Modal Konfirmasi Tinggalkan Draf Baru -->
<div id="modalBatalJurnal" data-mode="create" class="jurnal-modal-backdrop" role="dialog" aria-modal="true" aria-hidden="true" aria-labelledby="modalBatalTitle">
    <div class="jurnal-modal-frame">
        <div class="jurnal-modal-card">
            <div class="jurnal-modal-header">
                <h2 id="modalBatalTitle" class="jurnal-modal-title">Tinggalkan draf baru?</h2>
                <button type="button" class="jurnal-modal-close" data-close-modal="modalBatalJurnal" aria-label="Tutup">
                    <img src="{{ asset('assets/icons/x.svg') }}" alt="">
                </button>
            </div>
            <p class="jurnal-modal-desc">
                Tulisan ini belum tersimpan. Jika keluar sekarang, isi draf baru tidak akan masuk ke daftar jurnal.
            </p>
            <div class="jurnal-modal-actions">
                <button type="button" class="btn-jurnal-outline" data-close-modal="modalBatalJurnal">
                    Batal
                </button>
                <a href="{{ route('pengguna.jurnal.index') }}" class="btn-jurnal-primary">
                    Tinggalkan draf
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    {!! file_get_contents(resource_path('js/user-jurnal.js')) !!}
</script>
@endpush
