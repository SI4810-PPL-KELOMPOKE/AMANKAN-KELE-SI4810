@extends('layouts.pengguna')

@section('title', 'Ajukan Keanggotaan - ' . ($komunitas->nama_komunitas ?? 'Komunitas'))

@push('styles')
<style>
    {!! file_get_contents(resource_path('css/user-komunitas.css')) !!}
    {!! file_get_contents(resource_path('css/user-komunitas-ajukan.css')) !!}
</style>
@endpush

@section('content')
@php
    $activeMembership = isset($keanggotaanMap) && $komunitas
        ? $keanggotaanMap->get($komunitas->id_komunitas)
        : null;
    $activeMemberStatus = $activeMembership->status_keanggotaan ?? null;
    $hasValidationErrors = isset($errors) && $errors->any();
@endphp

<div class="komunitas-page">

    <!-- Pengantar / Header -->
    <div class="komunitas-header">
        <div class="komunitas-intro">
            <nav class="komunitas-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('pengguna.komunitas.index') }}">Komunitas</a>
                <span>/</span>
                @if($komunitas)
                    <a id="breadcrumbKomunitasLink" href="{{ route('pengguna.komunitas.show', $komunitas->id_komunitas) }}">
                        {{ $komunitas->nama_komunitas }}
                    </a>
                    <span>/</span>
                @endif
                <span>Form pengajuan</span>
            </nav>
            <h1 class="komunitas-title">Ajukan keanggotaan</h1>
            <p class="komunitas-subtitle">
                Lengkapi minat dan persetujuanmu sebelum mengirim pengajuan ke komunitas.
            </p>
        </div>

        <a href="{{ route('pengguna.komunitas.saya') }}" class="btn-back-komunitas">
            Komunitas saya &amp; status →
        </a>
    </div>

    <!-- Flash Message -->
    @if(session('success'))
        <div class="komunitas-alert success" role="alert">
            <span>{{ session('success') }}</span>
            <button type="button" class="komunitas-alert-close" aria-label="Tutup">&times;</button>
        </div>
    @endif

    @if(session('error'))
        <div class="komunitas-alert error" role="alert">
            <span>{{ session('error') }}</span>
            <button type="button" class="komunitas-alert-close" aria-label="Tutup">&times;</button>
        </div>
    @endif

    @if(!$komunitas)
        <div class="komunitas-empty-state visible">
            Belum ada komunitas aktif yang dapat diajukan saat ini.
        </div>
    @else
        <!-- Tahap Keanggotaan -->
        <div class="ajukan-steps">
            <span class="status-pill purple">01 · Isi formulir</span>
            @if($activeMemberStatus === 'aktif')
                <span id="statusTahapPill" class="status-pill green">Sudah menjadi anggota</span>
            @elseif($activeMemberStatus === 'menunggu')
                <span id="statusTahapPill" class="status-pill amber">Menunggu persetujuan</span>
            @else
                <span id="statusTahapPill" class="status-pill amber">Belum dikirim</span>
            @endif
        </div>

        <!-- Form & Panduan Komunitas (2 Kolom) -->
        <div class="ajukan-split">

            <!-- Kolom Kiri: Formulir Calon Anggota + Validasi -->
            <div class="ajukan-main-col">
                <section class="panel-card" aria-labelledby="headingFormulirCalon">
                    <h2 id="headingFormulirCalon" class="panel-heading">Formulir calon anggota</h2>

                    <form id="formCalonAnggota"
                          class="membership-form"
                          method="POST"
                          action="{{ route('pengguna.komunitas.join', $komunitas->id_komunitas) }}"
                          novalidate>
                        @csrf

                        <!-- Pilihan Komunitas Tujuan (Data dari DB) -->
                        <div class="form-field">
                            <label for="pilihKomunitas">Komunitas tujuan · wajib</label>
                            <div class="input-box">
                                <select id="pilihKomunitas" class="select-control">
                                    @foreach($komunitasList as $item)
                                        @php
                                            $itemMembership = isset($keanggotaanMap) ? $keanggotaanMap->get($item->id_komunitas) : null;
                                            $itemStatus = $itemMembership->status_keanggotaan ?? '';
                                        @endphp
                                        <option
                                            value="{{ $item->id_komunitas }}"
                                            data-nama="{{ $item->nama_komunitas }}"
                                            data-wilayah="{{ $item->wilayah }}"
                                            data-kontak="{{ $item->kontak ?: 'Koordinator melalui AMANKAN' }}"
                                            data-anggota="{{ $item->total_anggota ?? 0 }}"
                                            data-join-url="{{ route('pengguna.komunitas.join', $item->id_komunitas) }}"
                                            data-detail-url="{{ route('pengguna.komunitas.show', $item->id_komunitas) }}"
                                            data-member-status="{{ $itemStatus }}"
                                            {{ $item->id_komunitas === $komunitas->id_komunitas ? 'selected' : '' }}
                                        >
                                            {{ $item->nama_komunitas }} ({{ $item->wilayah }})
                                        </option>
                                    @endforeach
                                </select>
                                <img src="{{ asset('assets/icons/chevron-down.svg') }}" alt="" class="select-chevron">
                            </div>
                        </div>

                        <!-- Nama Panggilan -->
                        <div class="form-field">
                            <label for="namaPanggilan">Nama panggilan · wajib</label>
                            <input
                                id="namaPanggilan"
                                name="nama_panggilan"
                                type="text"
                                class="form-input"
                                value="{{ old('nama_panggilan', $pengguna->nama_pengguna ?? '') }}"
                                placeholder="Nara"
                                required
                            >
                            <p class="field-helper">Gunakan alias yang nyaman; tidak perlu nama lengkap.</p>
                            @if(isset($errors) && $errors->has('nama_panggilan'))
                                <span class="form-error">{{ $errors->first('nama_panggilan') }}</span>
                            @endif
                        </div>

                        <!-- Wilayah Domisili -->
                        <div class="form-field">
                            <label for="wilayahDomisili">Wilayah domisili · wajib</label>
                            <div class="input-box">
                                <select id="wilayahDomisili" name="wilayah_domisili" class="select-control" required>
                                    @php
                                        $selectedWilayah = old('wilayah_domisili', $komunitas->wilayah);
                                    @endphp
                                    @foreach($wilayahOptions as $optWilayah)
                                        <option value="{{ $optWilayah }}" {{ $selectedWilayah === $optWilayah ? 'selected' : '' }}>
                                            {{ $optWilayah }}
                                        </option>
                                    @endforeach
                                </select>
                                <img src="{{ asset('assets/icons/chevron-down.svg') }}" alt="" class="select-chevron">
                            </div>
                            @if(isset($errors) && $errors->has('wilayah_domisili'))
                                <span class="form-error">{{ $errors->first('wilayah_domisili') }}</span>
                            @endif
                        </div>

                        <!-- Minat / Harapan Bergabung -->
                        <div class="form-field">
                            <label for="alasanBergabung">Minat / harapan bergabung · wajib</label>
                            <textarea
                                id="alasanBergabung"
                                name="alasan_bergabung"
                                class="form-textarea {{ (isset($errors) && $errors->has('alasan_bergabung')) ? 'form-input-error' : '' }}"
                                placeholder="Saya ingin belajar mengenali batas sehat dan menyimak pengalaman dalam ruang yang saling menghormati."
                                required
                            >{{ old('alasan_bergabung') }}</textarea>
                            @if(isset($errors) && $errors->has('alasan_bergabung'))
                                <span class="form-error-rose">{{ $errors->first('alasan_bergabung') }}</span>
                            @endif
                        </div>

                        <!-- Checkbox Persetujuan -->
                        <div class="form-field">
                            <label class="consent-check" for="setujuPrivasi">
                                <input
                                    id="setujuPrivasi"
                                    name="setuju_privasi"
                                    type="checkbox"
                                    class="consent-native"
                                    value="1"
                                    {{ old('setuju_privasi', true) ? 'checked' : '' }}
                                >
                                <span class="consent-box" aria-hidden="true">
                                    <img src="{{ asset('assets/icons/check-white.svg') }}" alt="">
                                </span>
                                <span class="consent-text">
                                    Saya bersedia menjaga privasi cerita dan identitas anggota, tidak membagikan rekaman, dan menghormati kesepakatan komunitas.
                                </span>
                            </label>
                            @if(isset($errors) && $errors->has('setuju_privasi'))
                                <span class="form-error-rose">{{ $errors->first('setuju_privasi') }}</span>
                            @endif
                        </div>

                        <!-- Aksi Formulir -->
                        <div class="form-actions-row">
                            <button
                                id="btnKirimPengajuan"
                                type="submit"
                                class="btn-submit-ajukan"
                                @if(in_array($activeMemberStatus, ['aktif', 'menunggu'], true)) disabled @endif
                            >
                                @if($activeMemberStatus === 'aktif')
                                    Sudah menjadi anggota aktif
                                @elseif($activeMemberStatus === 'menunggu')
                                    Permintaan sedang menunggu
                                @else
                                    Kirim pengajuan
                                @endif
                            </button>
                            <button id="btnBatalPengajuan" type="button" class="btn-secondary-ajukan">
                                Batal
                            </button>
                        </div>

                        <p class="field-helper">
                            Ini adalah formulir sebelum pengiriman. Status Menunggu baru berlaku setelah pengajuan terkirim, bukan saat mengisi.
                        </p>
                    </form>
                </section>

                <!-- Panel Validasi Formulir Belum Lengkap ("Periksa minat sebelum mengirim") -->
                <section id="validationSummaryPanel"
                         class="panel-card validation-panel {{ $hasValidationErrors ? 'visible' : '' }}"
                         aria-live="polite">
                    <h2 class="panel-heading">Periksa minat sebelum mengirim</h2>
                    <p class="validation-subtitle">Validasi kelengkapan formulir calon anggota</p>

                    <div id="validationAlasanBox" class="form-field" style="display: {{ (isset($errors) && $errors->has('alasan_bergabung')) || !$hasValidationErrors ? 'flex' : 'none' }};">
                        <label>Minat / harapan · wajib</label>
                        <div class="form-input form-input-error" style="color: var(--uk-muted);">
                            Ceritakan minatmu secara singkat…
                        </div>
                        <p id="validationAlasanMsg" class="form-error-rose">
                            {{ (isset($errors) && $errors->has('alasan_bergabung')) ? $errors->first('alasan_bergabung') : 'Tuliskan setidaknya satu kalimat tentang minatmu.' }}
                        </p>
                    </div>

                    <p id="validationConsentMsg"
                       class="form-error-rose"
                       style="display: {{ (isset($errors) && $errors->has('setuju_privasi')) ? 'block' : 'none' }};">
                        Persetujuan menjaga privasi wajib dipilih.
                    </p>
                </section>
            </div>

            <!-- Kolom Kanan: Ringkasan Komunitas & Pemberitahuan -->
            <div class="ajukan-side-col">
                <section class="panel-card" aria-labelledby="summaryNamaKomunitas">
                    <h2 id="summaryNamaKomunitas" class="panel-heading">{{ $komunitas->nama_komunitas }}</h2>

                    <span id="summaryStatusKomunitas" class="status-pill green">Komunitas aktif</span>

                    <div class="summary-detail-list">
                        <div class="summary-detail-row">
                            <strong>Wilayah</strong>
                            <span id="summaryWilayahKomunitas">{{ $komunitas->wilayah }} · Daring dan luring</span>
                        </div>
                        <div class="summary-detail-row">
                            <strong>Kontak koordinator</strong>
                            <span id="summaryKontakKomunitas">{{ $komunitas->kontak ?: 'Koordinator melalui AMANKAN' }}</span>
                        </div>
                        <div class="summary-detail-row">
                            <strong>Kapasitas</strong>
                            <span id="summaryKapasitasKomunitas">{{ $komunitas->total_anggota ?? 0 }} anggota aktif · Terbuka untuk anggota baru</span>
                        </div>
                    </div>

                    <button id="btnBacaAturan" type="button" class="btn-secondary-ajukan" style="width: fit-content;">
                        Baca kembali aturan
                    </button>
                </section>

                <!-- Pemberitahuan Privasi -->
                <div class="companion-banner">
                    <img src="{{ asset('assets/icons/shield-check.svg') }}" alt="" class="companion-banner-icon">
                    <div class="companion-banner-body">
                        <strong>Pembaruan tanpa kontak publik</strong>
                        <p>Notifikasi akan menyebut ada pembaruan keanggotaan di akun. Kontak anggota tidak dipublikasikan.</p>
                    </div>
                </div>
            </div>

        </div>
    @endif

</div>

<!-- Modal Konfirmasi Kirim Pengajuan -->
<div id="modalKonfirmasiKirim" class="komunitas-modal-backdrop" role="dialog" aria-modal="true" aria-hidden="true" aria-labelledby="modalKirimTitle">
    <div class="komunitas-modal-frame">
        <p class="komunitas-modal-label">KONFIRMASI PENGAJUAN</p>
        <div class="komunitas-modal-card">
            <div class="komunitas-modal-header">
                <h2 id="modalKirimTitle" class="komunitas-modal-title">Kirim pengajuan ini?</h2>
                <button type="button" class="komunitas-modal-close" data-close-modal="modalKonfirmasiKirim" aria-label="Tutup">
                    <img src="{{ asset('assets/icons/x.svg') }}" alt="">
                </button>
            </div>
            <p class="komunitas-modal-body">
                Nama panggilan, wilayah, dan minat akan digunakan untuk meninjau kesesuaian serta kapasitas kelompok. Kamu belum menjadi anggota.
            </p>
            <div class="komunitas-modal-actions">
                <button type="button" class="btn-secondary-ajukan" data-close-modal="modalKonfirmasiKirim">
                    Kembali
                </button>
                <button id="btnYaKirimPengajuan" type="button" class="btn-submit-ajukan">
                    Ya, kirim pengajuan
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Batal Pengisian -->
<div id="modalKonfirmasiBatal" class="komunitas-modal-backdrop" role="dialog" aria-modal="true" aria-hidden="true" aria-labelledby="modalBatalTitle">
    <div class="komunitas-modal-frame">
        <p class="komunitas-modal-label">KONFIRMASI PEMBATALAN</p>
        <div class="komunitas-modal-card">
            <div class="komunitas-modal-header">
                <h2 id="modalBatalTitle" class="komunitas-modal-title">Batalkan pengisian?</h2>
                <button type="button" class="komunitas-modal-close" data-close-modal="modalKonfirmasiBatal" aria-label="Tutup">
                    <img src="{{ asset('assets/icons/x.svg') }}" alt="">
                </button>
            </div>
            <p class="komunitas-modal-body">
                Isian ini belum dikirim. Kembali ke detail komunitas tanpa membuat permintaan baru.
            </p>
            <div class="komunitas-modal-actions">
                <button type="button" class="btn-secondary-ajukan" data-close-modal="modalKonfirmasiBatal">
                    Kembali
                </button>
                <a id="btnYaBatalkan"
                   href="{{ $komunitas ? route('pengguna.komunitas.show', $komunitas->id_komunitas) : route('pengguna.komunitas.index') }}"
                   class="btn-submit-ajukan">
                    Ya, kembali
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Modal Kesepakatan Ruang Bersama ("Baca kembali aturan") -->
<div id="modalAturanKomunitas" class="komunitas-modal-backdrop" role="dialog" aria-modal="true" aria-hidden="true" aria-labelledby="modalAturanTitle">
    <div class="komunitas-modal-frame">
        <p class="komunitas-modal-label">KESEPAKATAN RUANG BERSAMA</p>
        <div class="komunitas-modal-card">
            <div class="komunitas-modal-header">
                <h2 id="modalAturanTitle" class="komunitas-modal-title">
                    Aturan <span id="modalAturanKomunitasNama">{{ $komunitas->nama_komunitas ?? 'Komunitas' }}</span>
                </h2>
                <button type="button" class="komunitas-modal-close" data-close-modal="modalAturanKomunitas" aria-label="Tutup">
                    <img src="{{ asset('assets/icons/x.svg') }}" alt="">
                </button>
            </div>
            <p class="komunitas-modal-body">
                1. Jaga kerahasiaan cerita dan identitas sesama anggota.<br>
                2. Dilarang mengambil tangkapan layar, merekam, atau menyebarkan percakapan.<br>
                3. Hormati hak anggota untuk menyimak tanpa harus bercerita.<br>
                4. Komunitas merupakan ruang dukungan sebaya dan tidak menggantikan layanan klinis profesional.
            </p>
            <div class="komunitas-modal-actions">
                <button type="button" class="btn-submit-ajukan" data-close-modal="modalAturanKomunitas">
                    Saya mengerti
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    {!! file_get_contents(resource_path('js/user-komunitas-ajukan.js')) !!}
</script>
@endpush
