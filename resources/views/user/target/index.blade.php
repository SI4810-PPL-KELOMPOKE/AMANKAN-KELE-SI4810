@extends('layouts.pengguna')

@section('title', 'Target Pribadi')

@push('styles')
<style>
    {!! file_get_contents(resource_path('css/user-target.css')) !!}
</style>
@endpush

@section('content')
@php
    $firstTarget = $targetList->first();
    $hasProgresError = isset($errors) && $errors->has('progres_saat_ini');
@endphp

<div class="target-page">

    <!-- Header -->
    <div class="target-header">
        <nav class="target-breadcrumb" aria-label="Breadcrumb">
            <span>Ruang saya</span>
            <span>/</span>
            <span>Target pribadi</span>
        </nav>
        <h1 class="target-title">Target diri</h1>
        <p class="target-subtitle">
            Target ini bukan perlombaan. Sesuaikan langkah kecil dengan energi dan kebutuhanmu.
        </p>
    </div>

    <!-- Flash Message -->
    @if(session('success'))
        <div class="target-alert success" role="alert">
            <span>{{ session('success') }}</span>
            <button type="button" class="target-alert-close" aria-label="Tutup">&times;</button>
        </div>
    @endif

    @if(session('error'))
        <div class="target-alert error" role="alert">
            <span>{{ session('error') }}</span>
            <button type="button" class="target-alert-close" aria-label="Tutup">&times;</button>
        </div>
    @endif

    <!-- Banner Privasi: Hanya untukmu -->
    <div class="target-notice">
        <img src="{{ asset('assets/icons/shield-check.svg') }}" alt="" class="target-notice-icon">
        <div class="target-notice-body">
            <strong>Hanya untukmu</strong>
            <p>Jurnal dan target adalah ruang pribadi pengguna. Isinya tidak ditampilkan kepada admin, psikolog, atau anggota komunitas.</p>
        </div>
    </div>

    <!-- Konten Utama (Tanpa kolom tambah dan edit inline) -->
    <div class="target-split">

        <!-- Kolom Kiri: Daftar Target & Panel Update Progres -->
        <div class="target-main-col">
            @forelse($targetList as $item)
                @php
                    $persentase = $item->persentase;
                    $satuanLabel = strtolower($item->satuan ?: 'hari');
                    $tenggatFormatted = $item->tenggat_target
                        ? $item->tenggat_target->locale('id')->translatedFormat('j F Y')
                        : 'Tanpa tenggat';
                    $statusLabel = match($item->status_target) {
                        'tercapai' => '100% tercapai',
                        'belum_mulai' => 'Belum mulai',
                        default => $persentase . '% tercapai',
                    };
                @endphp

                <section
                    class="target-panel {{ $loop->first ? 'is-active-target' : '' }}"
                    data-target-id="{{ $item->id_target }}"
                    data-judul="{{ $item->judul_target }}"
                    data-total="{{ $item->total_langkah }}"
                    data-progres="{{ $item->progres_saat_ini }}"
                    data-satuan="{{ $item->satuan ?: 'Hari' }}"
                    data-catatan="{{ $item->catatan_progres ?? '' }}"
                    data-progres-url="{{ route('pengguna.target.progres', $item->id_target) }}"
                >
                    <h2 class="target-panel-heading">{{ $item->judul_target }}</h2>

                    <div class="target-badges">
                        <span class="target-pill green">{{ $statusLabel }}</span>
                        <span class="target-pill purple">Pribadi</span>
                    </div>

                    <p class="target-meta-text">
                        {{ $item->progres_saat_ini }} dari {{ $item->total_langkah }} {{ $satuanLabel }} · {{ $persentase }}% · Tenggat {{ $tenggatFormatted }}
                    </p>

                    @if($item->deskripsi_target)
                        <p class="target-step-desc">{{ $item->deskripsi_target }}</p>
                    @endif

                    <div class="target-progress-track" aria-label="Progres {{ $persentase }}%">
                        <div
                            class="target-progress-fill {{ $persentase >= 100 ? 'done' : '' }}"
                            style="width: {{ $persentase }}%;"
                        ></div>
                    </div>

                    <div class="target-actions-row">
                        <button type="button" class="btn-target-primary" data-open-update>
                            Update progres
                        </button>
                        <a href="{{ route('pengguna.target.edit', $item->id_target) }}" class="btn-target-outline">
                            Edit target
                        </a>
                        <button
                            type="button"
                            class="btn-target-danger-soft"
                            data-delete-target
                            data-judul="{{ $item->judul_target }}"
                            data-delete-url="{{ route('pengguna.target.destroy', $item->id_target) }}"
                        >
                            Hapus
                        </button>
                    </div>
                </section>
            @empty
                <section class="target-panel">
                    <h2 class="target-panel-heading">Belum ada target pribadi</h2>
                    <p class="target-meta-text">
                        Mulai dengan satu langkah kecil yang terasa realistis untuk hari ini.
                    </p>
                    <div>
                        <a href="{{ route('pengguna.target.create') }}" class="btn-target-primary">
                            + Tambah target
                        </a>
                    </div>
                </section>
            @endforelse

            <!-- Panel Update Progres (Hanya tampil jika ada target) -->
            @if($firstTarget)
                @php
                    $firstSatuan = strtolower($firstTarget->satuan ?: 'hari');
                    $firstProgres = old('progres_saat_ini', $firstTarget->progres_saat_ini);
                    $firstTotal = max(1, (int) $firstTarget->total_langkah);
                    $firstPct = min(100, max(0, (int) round(((int) $firstProgres / $firstTotal) * 100)));
                @endphp
                <section id="panelUpdateProgres" class="target-panel" aria-labelledby="headingUpdateProgres">
                    <h2 id="headingUpdateProgres" class="target-panel-heading">Update progres</h2>

                    <span id="updateTargetBadge" class="target-pill purple">{{ $firstTarget->judul_target }}</span>

                    <form
                        id="formUpdateProgres"
                        method="POST"
                        action="{{ route('pengguna.target.progres', $firstTarget->id_target) }}"
                        data-total="{{ $firstTotal }}"
                        data-satuan="{{ $firstTarget->satuan ?: 'Hari' }}"
                        style="display: flex; flex-direction: column; gap: 16px;"
                        novalidate
                    >
                        @csrf
                        @method('PATCH')

                        <div class="target-form-grid-2">
                            <div class="target-field">
                                <label for="inputProgresSaatIni">Progres saat ini *</label>
                                <input
                                    id="inputProgresSaatIni"
                                    name="progres_saat_ini"
                                    type="number"
                                    min="0"
                                    class="target-input {{ $hasProgresError ? 'is-invalid' : '' }}"
                                    value="{{ $firstProgres }}"
                                    required
                                >
                            </div>

                            <div class="target-field">
                                <label for="inputTotalTargetDisplay">Total target</label>
                                <input
                                    id="inputTotalTargetDisplay"
                                    type="text"
                                    class="target-input is-readonly"
                                    value="{{ $firstTotal }} {{ $firstSatuan }}"
                                    readonly
                                >
                            </div>
                        </div>

                        <p id="calcFormulaText" class="target-helper">
                            {{ $firstProgres }} ÷ {{ $firstTotal }} × 100 = {{ $firstPct }}%. Perbarui hanya langkah yang sudah kamu lakukan.
                        </p>

                        <!-- Box Validasi Progres -->
                        <div id="progresValidationBox" class="target-validation-box {{ $hasProgresError ? 'visible' : '' }}" role="alert">
                            <strong>Periksa progres</strong>
                            <p id="progresValidationMsg">
                                {{ $hasProgresError ? $errors->first('progres_saat_ini') : '' }}
                            </p>
                        </div>

                        <div class="target-field">
                            <label for="inputCatatanLangkah">Catatan langkah · opsional</label>
                            <input
                                id="inputCatatanLangkah"
                                name="catatan_progres"
                                type="text"
                                class="target-input"
                                value="{{ old('catatan_progres', $firstTarget->catatan_progres) }}"
                                placeholder="Menyisihkan waktu tenang selama 10 menit."
                            >
                        </div>

                        <div class="target-actions-row">
                            <button type="submit" class="btn-target-primary">Simpan progres</button>
                            <button id="btnBatalProgres" type="button" class="btn-target-outline">Batal</button>
                        </div>
                    </form>
                </section>
            @endif
        </div>

        <!-- Kolom Kanan: Privasi & Akses Tambah Target -->
        <div class="target-side-col">
            <section class="target-panel">
                <h2 class="target-panel-heading">Langkah kecil</h2>
                <p class="target-meta-text">
                    Ingin menambah target baru? Kamu dapat membuat target pribadi melalui halaman tambah target.
                </p>
                <div>
                    <a href="{{ route('pengguna.target.create') }}" class="btn-target-primary" style="width: 100%;">
                        + Tambah target baru
                    </a>
                </div>
            </section>

            <div class="target-notice">
                <img src="{{ asset('assets/icons/shield-check.svg') }}" alt="" class="target-notice-icon">
                <div class="target-notice-body">
                    <strong>Hanya untukmu</strong>
                    <p>Nama target, tenggat, dan progres tidak ditampilkan kepada admin, psikolog, atau komunitas. Tidak ada isi target pada notifikasi.</p>
                </div>
            </div>
        </div>

    </div>

</div>

<!-- Modal Konfirmasi Hapus Target -->
<div id="modalHapusTarget" class="target-modal-backdrop" role="dialog" aria-modal="true" aria-hidden="true" aria-labelledby="modalHapusTargetTitle">
    <div class="target-modal-frame">
        <div class="target-modal-card">
            <div class="target-modal-header">
                <h2 id="modalHapusTargetTitle" class="target-modal-title">Hapus target ini?</h2>
                <button type="button" class="target-modal-close" data-close-modal="modalHapusTarget" aria-label="Tutup">
                    <img src="{{ asset('assets/icons/x.svg') }}" alt="">
                </button>
            </div>
            <p id="modalHapusTargetDesc" class="target-modal-desc">
                Target beserta riwayat progresnya akan dihapus permanen. Jurnalmu tidak ikut terhapus.
            </p>
            <form id="formHapusTarget" method="POST" action="#" class="target-actions-row">
                @csrf
                @method('DELETE')
                <button type="button" class="btn-target-outline" data-close-modal="modalHapusTarget">
                    Batal
                </button>
                <button type="submit" class="btn-target-danger-soft">
                    Hapus target
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    {!! file_get_contents(resource_path('js/user-target.js')) !!}
</script>
@endpush
