@extends('layouts.pengguna')

@section('title', 'Komunitas Saya & Status')

@push('styles')
<style>
    {!! file_get_contents(resource_path('css/user-komunitas.css')) !!}
    {!! file_get_contents(resource_path('css/user-komunitas-ajukan.css')) !!}
    {!! file_get_contents(resource_path('css/user-komunitas-saya.css')) !!}
</style>
@endpush

@section('content')
@php
    $namaAlias = $pengguna->nama_pengguna ?? 'Nara';
    $firstItem = $keanggotaanList->first();
@endphp

<div class="komunitas-page">

    <!-- Pengantar / Header -->
    <div class="komunitas-header">
        <div class="komunitas-intro">
            <nav class="komunitas-breadcrumb" aria-label="Breadcrumb">
                <span>Ruang saya</span>
                <span>/</span>
                <a href="{{ route('pengguna.komunitas.index') }}">Komunitas</a>
                <span>/</span>
                <span>Komunitas saya</span>
            </nav>
            <h1 class="komunitas-title">Komunitas saya &amp; status</h1>
            <p class="komunitas-subtitle">
                Lihat pengajuan dan keanggotaan dengan nama panggilan {{ $namaAlias }}, tanpa kontak publik.
            </p>
        </div>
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

    <!-- Pemberitahuan Pembaruan Keanggotaan -->
    <div class="saya-notice">
        <img src="{{ asset('assets/icons/shield-check.svg') }}" alt="" class="saya-notice-icon">
        <div class="saya-notice-body">
            <strong>Ada pembaruan keanggotaan di akunmu</strong>
            <p>Buka detail untuk melihat perkembangan. Notifikasi tidak mencantumkan cerita, identitas lengkap, atau kontak anggota.</p>
        </div>
    </div>

    <!-- Toolbar Tab Status & Tombol Jelajahi -->
    <div class="saya-toolbar">
        <div class="saya-tabs" role="tablist" aria-label="Filter status keanggotaan">
            <button type="button" class="saya-tab-btn active" data-filter-status="semua">
                Semua · {{ $counts['semua'] }}
            </button>
            <button type="button" class="saya-tab-btn" data-filter-status="menunggu">
                Menunggu · {{ $counts['menunggu'] }}
            </button>
            <button type="button" class="saya-tab-btn" data-filter-status="aktif">
                Anggota · {{ $counts['aktif'] }}
            </button>
            <button type="button" class="saya-tab-btn" data-filter-status="ditolak">
                Ditolak · {{ $counts['ditolak'] }}
            </button>
        </div>

        <a href="{{ route('pengguna.komunitas.index') }}" class="btn-jelajahi">
            Jelajahi komunitas
        </a>
    </div>

    <!-- Panel Daftar Keanggotaan -->
    <section class="panel-card" aria-labelledby="headingDaftarKeanggotaan">
        <h2 id="headingDaftarKeanggotaan" class="panel-heading">Daftar keanggotaan</h2>

        <!-- Filter Pencarian & Wilayah -->
        <div class="komunitas-filter-grid">
            <div class="filter-field">
                <label for="searchKomunitasSaya">Cari komunitas</label>
                <div class="input-box">
                    <img src="{{ asset('assets/icons/search.svg') }}" alt="" class="input-icon-left">
                    <input
                        id="searchKomunitasSaya"
                        type="text"
                        class="input-control has-left-icon"
                        placeholder="Nama komunitas"
                        autocomplete="off"
                    >
                </div>
            </div>

            <div class="filter-field">
                <label for="filterWilayahSaya">Wilayah</label>
                <div class="input-box">
                    <select id="filterWilayahSaya" class="select-control">
                        <option value="">Semua wilayah</option>
                        @foreach($wilayahList as $wilayah)
                            <option value="{{ strtolower($wilayah) }}">{{ $wilayah }}</option>
                        @endforeach
                    </select>
                    <img src="{{ asset('assets/icons/chevron-down.svg') }}" alt="" class="select-chevron">
                </div>
            </div>
        </div>

        @if($keanggotaanList->isEmpty())
            <div class="saya-empty-box visible">
                <div class="saya-empty-title-row">
                    <img src="{{ asset('assets/icons/search.svg') }}" alt="">
                    <strong>Belum ada riwayat keanggotaan</strong>
                </div>
                <p class="saya-empty-desc">
                    Kamu belum bergabung atau mengajukan permohonan ke komunitas mana pun. Jelajahi komunitas yang tersedia untuk mulai bergabung.
                </p>
                <a href="{{ route('pengguna.komunitas.index') }}" class="btn-row-outline">
                    Jelajahi komunitas
                </a>
            </div>
        @else
            <div class="saya-table-wrap">
                <div class="saya-table">
                    <div class="saya-table-head">
                        <span>Komunitas</span>
                        <span>Alias / wilayah</span>
                        <span>Status</span>
                        <span>Keterangan</span>
                        <span>Aksi</span>
                    </div>

                    @foreach($keanggotaanList as $index => $item)
                        @php
                            $komunitasItem = $item->komunitas;
                            if (!$komunitasItem) {
                                continue;
                            }
                            $status = $item->status_keanggotaan;
                            if ($status === 'aktif') {
                                $keteranganText = 'Terdaftar sebagai anggota aktif di lingkar dukungan ini.';
                                $statusLabel = 'Anggota';
                                $statusClass = 'green';
                            } elseif ($status === 'ditolak') {
                                $keteranganText = 'Pengajuan sebelumnya belum dapat disetujui pada periode ini.';
                                $statusLabel = 'Ditolak';
                                $statusClass = 'rose';
                            } else {
                                $keteranganText = 'Menunggu peninjauan koordinator komunitas.';
                                $statusLabel = 'Menunggu';
                                $statusClass = 'amber';
                            }
                        @endphp

                        <div
                            class="saya-table-row {{ $index === 0 ? 'is-selected' : '' }}"
                            data-status="{{ $status }}"
                            data-nama="{{ strtolower($komunitasItem->nama_komunitas) }}"
                            data-wilayah="{{ strtolower($komunitasItem->wilayah) }}"
                            data-nama-display="{{ $komunitasItem->nama_komunitas }}"
                            data-alias-display="{{ $namaAlias }} · {{ $komunitasItem->wilayah }}"
                            data-keterangan="{{ $keteranganText }}"
                            data-detail-url="{{ route('pengguna.komunitas.show', $komunitasItem->id_komunitas) }}"
                        >
                            <div>{{ $komunitasItem->nama_komunitas }}</div>
                            <div>{{ $namaAlias }} · {{ $komunitasItem->wilayah }}</div>
                            <div>
                                <span class="status-pill {{ $statusClass }}">{{ $statusLabel }}</span>
                            </div>
                            <div>{{ $keteranganText }}</div>
                            <div class="saya-row-actions">
                                @if($status === 'aktif')
                                    <a href="{{ route('pengguna.komunitas.show', $komunitasItem->id_komunitas) }}" class="btn-row-outline">
                                        Lihat
                                    </a>
                                    <button
                                        type="button"
                                        class="btn-row-danger"
                                        data-leave-btn
                                        data-nama-komunitas="{{ $komunitasItem->nama_komunitas }}"
                                        data-leave-url="{{ route('pengguna.komunitas.keluar', $item->id_keanggotaan) }}"
                                    >
                                        Keluar
                                    </button>
                                @elseif($status === 'ditolak')
                                    <button type="button" class="btn-row-outline" data-preview-row>
                                        Lihat alasan
                                    </button>
                                @else
                                    <button type="button" class="btn-row-outline" data-preview-row>
                                        Lihat pengajuan
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <p class="saya-table-footnote">
                Hanya nama panggilan ditampilkan. Tidak ada daftar kontak anggota publik.
            </p>
        @endif
    </section>

    <!-- Bagian Bawah: Detail Pengajuan & Hormati Privasi Bersama -->
    <div class="saya-bottom-split">
        <div class="saya-bottom-left">
            @if($firstItem && $firstItem->komunitas)
                @php
                    $firstStatus = $firstItem->status_keanggotaan;
                    $firstKomunitas = $firstItem->komunitas;
                @endphp
                <section id="sayaDetailPanel" class="panel-card" aria-labelledby="sayaDetailNama">
                    <h2 id="sayaDetailNama" class="panel-heading">{{ $firstKomunitas->nama_komunitas }}</h2>

                    @if($firstStatus === 'aktif')
                        <span id="sayaDetailBadge" class="status-pill green">Anggota aktif</span>
                        @php
                            $firstDesc = 'Kamu terdaftar sebagai anggota aktif. Kamu dapat menyimak atau berpartisipasi sesuai kenyamananmu.';
                        @endphp
                    @elseif($firstStatus === 'ditolak')
                        <span id="sayaDetailBadge" class="status-pill rose">Pengajuan ditolak</span>
                        @php
                            $firstDesc = 'Kapasitas kelompok belum mencukupi atau belum sesuai pada periode ini. Kamu dapat memilih komunitas lainnya.';
                        @endphp
                    @else
                        <span id="sayaDetailBadge" class="status-pill amber">Menunggu persetujuan</span>
                        @php
                            $firstDesc = 'Kamu belum menjadi anggota. Koordinator akan memperbarui hasil di akunmu.';
                        @endphp
                    @endif

                    <div class="summary-detail-list">
                        <div class="summary-detail-row">
                            <strong>Pengajuan {{ $namaAlias }}</strong>
                            <span id="sayaDetailMeta">{{ $namaAlias }} · {{ $firstKomunitas->wilayah }}</span>
                        </div>
                    </div>

                    <p id="sayaDetailDesc" class="request-desc">
                        {{ $firstDesc }}
                    </p>

                    <div>
                        <a id="sayaDetailLink" href="{{ route('pengguna.komunitas.show', $firstKomunitas->id_komunitas) }}" class="btn-row-outline">
                            Lihat detail komunitas
                        </a>
                    </div>
                </section>
            @endif

            <!-- Empty Filter Box (Muncul saat pencarian / filter kosong) -->
            <div id="sayaEmptyState" class="saya-empty-box" role="status">
                <div class="saya-empty-title-row">
                    <img src="{{ asset('assets/icons/search.svg') }}" alt="">
                    <strong>Komunitas tidak ditemukan</strong>
                </div>
                <p id="sayaEmptyDesc" class="saya-empty-desc">
                    Tidak ada keanggotaan yang cocok dengan pencarianmu. Coba nama atau wilayah lain.
                </p>
                <button id="btnResetFilterSaya" type="button" class="btn-row-outline">
                    Atur ulang filter
                </button>
            </div>
        </div>

        <div class="saya-bottom-right">
            <div class="saya-privacy-card">
                <img src="{{ asset('assets/icons/shield-check.svg') }}" alt="">
                <div class="saya-privacy-body">
                    <strong>Hormati privasi bersama</strong>
                    <p>Setelah keluar, tetap jaga cerita dan informasi anggota yang pernah kamu dengar.</p>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Modal Konfirmasi Keluar dari Komunitas -->
<div id="modalKonfirmasiKeluar" class="komunitas-modal-backdrop" role="dialog" aria-modal="true" aria-hidden="true" aria-labelledby="modalKeluarTitle">
    <div class="komunitas-modal-frame">
        <p class="komunitas-modal-label">KONFIRMASI KELUAR KOMUNITAS</p>
        <div class="komunitas-modal-card">
            <div class="komunitas-modal-header">
                <h2 id="modalKeluarTitle" class="komunitas-modal-title">Keluar dari komunitas?</h2>
                <button type="button" class="komunitas-modal-close" data-close-modal="modalKonfirmasiKeluar" aria-label="Tutup">
                    <img src="{{ asset('assets/icons/x.svg') }}" alt="">
                </button>
            </div>
            <p class="komunitas-modal-body">
                Keanggotaan alias {{ $namaAlias }} akan diakhiri. Untuk bergabung lagi, kamu perlu mengajukan permintaan baru sesuai kapasitas.
            </p>
            <form id="formKeluarKomunitas" method="POST" action="#" class="komunitas-modal-actions">
                @csrf
                @method('DELETE')
                <button type="button" class="btn-secondary-ajukan" data-close-modal="modalKonfirmasiKeluar">
                    Kembali
                </button>
                <button type="submit" class="btn-row-danger">
                    Ya, keluar komunitas
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    {!! file_get_contents(resource_path('js/user-komunitas-saya.js')) !!}
</script>
@endpush
