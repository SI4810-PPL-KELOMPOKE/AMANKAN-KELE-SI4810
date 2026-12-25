@extends('layouts.pengguna')

@section('title', 'Edit Jurnal - ' . $jurnal->judul_diary)

@push('styles')
<style>
    {!! file_get_contents(resource_path('css/user-jurnal.css')) !!}
</style>
@endpush

@section('content')
@php
    $selectedPerasaan = old('perasaan', $jurnal->perasaan ?: 'Belum tahu');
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
            <a href="{{ route('pengguna.jurnal.show', $jurnal->id_diary) }}">{{ $jurnal->judul_diary }}</a>
            <span>/</span>
            <span>Edit</span>
        </nav>
        <h1 class="jurnal-title">Jurnal — edit</h1>
        <p class="jurnal-subtitle">
            Perbarui catatanmu. Perubahan baru diterapkan setelah kamu memilih Simpan perubahan.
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

    <!-- Form Edit & Status Penyuntingan (2 Kolom) -->
    <div class="jurnal-split">

        <!-- Kolom Kiri: Sunting Catatan -->
        <div class="jurnal-main-col">
            <section class="jurnal-panel" aria-labelledby="headingSuntingCatatan">
                <h2 id="headingSuntingCatatan" class="jurnal-panel-heading">Sunting catatan</h2>

                <form id="formJurnal" method="POST" action="{{ route('pengguna.jurnal.update', $jurnal->id_diary) }}" class="jurnal-split" style="flex-direction: column; gap: 18px;" novalidate>
                    @csrf
                    @method('PUT')

                    <!-- Judul Jurnal -->
                    <div class="jurnal-field">
                        <label for="judulDiary">Judul jurnal *</label>
                        <input
                            id="judulDiary"
                            name="judul_diary"
                            type="text"
                            class="jurnal-input {{ (isset($errors) && $errors->has('judul_diary')) ? 'is-invalid' : '' }}"
                            value="{{ old('judul_diary', $jurnal->judul_diary) }}"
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
                            value="{{ old('tanggal_diary', optional($jurnal->tanggal_diary)->format('Y-m-d')) }}"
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
                            required
                        >{{ old('isi_diary', $jurnal->isi_diary) }}</textarea>
                        <p id="isiDiaryError" class="jurnal-field-error" style="display: {{ (isset($errors) && $errors->has('isi_diary')) ? 'block' : 'none' }};">
                            {{ (isset($errors) && $errors->has('isi_diary')) ? $errors->first('isi_diary') : 'Isi jurnal masih kosong. Tuliskan setidaknya satu kalimat.' }}
                        </p>
                        <p id="jurnalWordCounter" class="jurnal-field-helper" data-suffix="Hanya kamu yang dapat melihat">
                            {{ $jurnal->jumlah_kata }} kata · Hanya kamu yang dapat melihat
                        </p>
                    </div>

                    <!-- Box Validasi: jika ada field error -->
                    <div id="jurnalValidationAlert" class="jurnal-warning-box {{ $hasErrors ? 'visible' : '' }}" role="alert">
                        <img src="{{ asset('assets/icons/triangle-alert.svg') }}" alt="">
                        <div class="jurnal-warning-body">
                            <strong>Lengkapi judul dan isi</strong>
                            <p>Judul dan isi wajib terisi sebelum menyimpan perubahan.</p>
                        </div>
                    </div>

                    <!-- Banner Perubahan Belum Disimpan -->
                    <div class="jurnal-warning-box purple-soft">
                        <img src="{{ asset('assets/icons/shield-check.svg') }}" alt="">
                        <div class="jurnal-warning-body">
                            <strong>Perubahan belum disimpan</strong>
                            <p>Periksa kembali judul, tanggal, dan isi. Membatalkan penyuntingan tidak mengubah catatan sebelumnya.</p>
                        </div>
                    </div>

                    <!-- Aksi -->
                    <div class="jurnal-filter-actions">
                        <button type="submit" class="btn-jurnal-primary">Simpan perubahan</button>
                        <button
                            id="btnBatalJurnal"
                            type="button"
                            class="btn-jurnal-outline"
                            data-cancel-url="{{ route('pengguna.jurnal.show', $jurnal->id_diary) }}"
                        >
                            Batal
                        </button>
                        <button
                            type="button"
                            class="btn-jurnal-danger-soft"
                            data-delete-jurnal
                            data-judul="{{ $jurnal->judul_diary }}"
                            data-delete-url="{{ route('pengguna.jurnal.destroy', $jurnal->id_diary) }}"
                        >
                            Hapus jurnal
                        </button>
                    </div>

                    <p class="jurnal-field-helper">
                        Judul dan isi wajib terisi. Tanggal harus valid; perasaan bersifat opsional.
                    </p>
                </form>
            </section>
        </div>

        <!-- Kolom Kanan: Status Penyuntingan -->
        <div class="jurnal-side-col">
            <section class="jurnal-panel" aria-labelledby="headingStatusSunting">
                <h2 id="headingStatusSunting" class="jurnal-panel-heading">Status penyuntingan</h2>
                <span id="statusPenyuntinganBadge" class="jurnal-pill amber">Belum menyimpan perubahan</span>
                <p class="jurnal-subtitle" style="color: var(--uj-dark);">
                    Kamu sedang menyunting “{{ $jurnal->judul_diary }}”. Catatan yang sudah ada tetap tersedia sampai perubahan disimpan.
                </p>

                <div class="jurnal-prompt-block" style="padding-top: 6px;">
                    <strong>Hanya kamu</strong>
                    <p>Admin dan psikolog tidak memiliki akses ke isi jurnal atau refleksmu.</p>
                </div>
            </section>
        </div>

    </div>

</div>

<!-- Modal Konfirmasi Batalkan Perubahan -->
<div id="modalBatalJurnal" data-mode="edit" class="jurnal-modal-backdrop" role="dialog" aria-modal="true" aria-hidden="true" aria-labelledby="modalBatalEditTitle">
    <div class="jurnal-modal-frame">
        <div class="jurnal-modal-card">
            <div class="jurnal-modal-header">
                <h2 id="modalBatalEditTitle" class="jurnal-modal-title">Batalkan perubahan?</h2>
                <button type="button" class="jurnal-modal-close" data-close-modal="modalBatalJurnal" aria-label="Tutup">
                    <img src="{{ asset('assets/icons/x.svg') }}" alt="">
                </button>
            </div>
            <p class="jurnal-modal-desc">
                Perubahan yang belum disimpan akan dibuang. Isi catatan yang sebelumnya tersimpan tidak akan berubah.
            </p>
            <div class="jurnal-modal-actions">
                <button type="button" class="btn-jurnal-outline" data-close-modal="modalBatalJurnal">
                    Batal
                </button>
                <a href="{{ route('pengguna.jurnal.show', $jurnal->id_diary) }}" class="btn-jurnal-primary">
                    Buang perubahan
                </a>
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
