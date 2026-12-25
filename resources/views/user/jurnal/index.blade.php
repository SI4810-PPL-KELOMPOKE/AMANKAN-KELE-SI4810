@extends('layouts.pengguna')

@section('title', 'Jurnal Pribadi')

@push('styles')
<style>
    {!! file_get_contents(resource_path('css/user-jurnal.css')) !!}
</style>
@endpush

@section('content')
<div class="jurnal-page">

    <!-- Header -->
    <div class="jurnal-header">
        <nav class="jurnal-breadcrumb" aria-label="Breadcrumb">
            <span>Ruang saya</span>
            <span>/</span>
            <span>Jurnal pribadi</span>
        </nav>
        <h1 class="jurnal-title">Jurnal — daftar</h1>
        <p class="jurnal-subtitle">
            Ruang kecil untuk mendengar dirimu. Tulis dan buka kembali catatan dengan ritmemu sendiri.
        </p>
    </div>

    <!-- Flash Message -->
    @if(session('success'))
        <div class="jurnal-alert success" role="alert">
            <span>{{ session('success') }}</span>
            <button type="button" class="jurnal-alert-close" aria-label="Tutup">&times;</button>
        </div>
    @endif

    @if(session('error'))
        <div class="jurnal-alert error" role="alert">
            <span>{{ session('error') }}</span>
            <button type="button" class="jurnal-alert-close" aria-label="Tutup">&times;</button>
        </div>
    @endif

    <!-- Banner Privasi: Hanya untukmu -->
    <div class="jurnal-notice">
        <img src="{{ asset('assets/icons/shield-check.svg') }}" alt="" class="jurnal-notice-icon">
        <div class="jurnal-notice-body">
            <strong>Hanya untukmu</strong>
            <p>Jurnal dan target adalah ruang pribadi pengguna. Isinya tidak ditampilkan kepada admin, psikolog, atau anggota komunitas.</p>
        </div>
    </div>

    <!-- Panel Cari Jurnal Pribadi -->
    <section class="jurnal-panel" aria-labelledby="headingCariJurnal">
        <h2 id="headingCariJurnal" class="jurnal-panel-heading">Cari jurnal pribadi</h2>

        <div class="jurnal-filter-grid">
            <div class="jurnal-field">
                <label for="searchJurnal">Judul / kata kunci</label>
                <div class="jurnal-input-wrap">
                    <img src="{{ asset('assets/icons/search.svg') }}" alt="" class="jurnal-input-icon">
                    <input
                        id="searchJurnal"
                        type="text"
                        class="jurnal-input has-icon"
                        placeholder="Cari catatanmu"
                        autocomplete="off"
                    >
                </div>
            </div>

            <div class="jurnal-field">
                <label for="filterPerasaan">Perasaan</label>
                <div class="jurnal-input-wrap">
                    <select id="filterPerasaan" class="jurnal-select">
                        <option value="">Semua perasaan</option>
                        @foreach($perasaanOptions as $opt)
                            <option value="{{ strtolower($opt) }}">{{ $opt }}</option>
                        @endforeach
                    </select>
                    <img src="{{ asset('assets/icons/chevron-down.svg') }}" alt="" class="jurnal-select-chevron">
                </div>
            </div>

            <div class="jurnal-field">
                <label for="filterRentang">Rentang tanggal</label>
                <div class="jurnal-input-wrap">
                    <select id="filterRentang" class="jurnal-select">
                        <option value="">Semua tanggal</option>
                        <option value="7d">7 hari terakhir</option>
                        <option value="30d">30 hari terakhir</option>
                        <option value="month">Bulan ini</option>
                    </select>
                    <img src="{{ asset('assets/icons/chevron-down.svg') }}" alt="" class="jurnal-select-chevron">
                </div>
            </div>
        </div>

        <div class="jurnal-filter-actions">
            <button id="btnCariJurnal" type="button" class="btn-jurnal-primary">Cari jurnal</button>
            <button id="btnResetJurnalTop" type="button" class="btn-jurnal-outline">Atur ulang</button>
            <a href="{{ route('pengguna.jurnal.create') }}" class="btn-jurnal-outline">+ Tambah jurnal</a>
            <span id="jurnalCountBadge" class="jurnal-pill purple">{{ $jurnalList->count() }} catatan pribadi</span>
        </div>
    </section>

    <!-- Panel Tabel Catatanmu -->
    <section class="jurnal-panel" aria-labelledby="headingCatatanmu">
        <h2 id="headingCatatanmu" class="jurnal-panel-heading">Catatanmu</h2>

        @if($jurnalList->isEmpty())
            <div class="jurnal-empty-box">
                <img src="{{ asset('assets/icons/notebook-pen.svg') }}" alt="">
                <strong>Belum ada catatan jurnal</strong>
                <p>Mulai tulis satu kalimat tentang apa yang kamu rasakan atau syukuri hari ini.</p>
                <a href="{{ route('pengguna.jurnal.create') }}" class="btn-jurnal-primary">Tulis jurnal baru</a>
            </div>
        @else
            <div class="jurnal-table-wrap">
                <div class="jurnal-table">
                    <div class="jurnal-table-head">
                        <span>Judul jurnal</span>
                        <span>Tanggal</span>
                        <span>Perasaan</span>
                        <span>Aksi</span>
                    </div>

                    @foreach($jurnalList as $item)
                        @php
                            $perasaan = $item->perasaan ?: 'Belum tahu';
                            $pillClass = match($perasaan) {
                                'Cemas' => 'rose',
                                'Belum tahu' => 'green',
                                default => 'purple',
                            };
                        @endphp
                        <div
                            class="jurnal-table-row"
                            data-judul="{{ strtolower($item->judul_diary) }}"
                            data-isi="{{ strtolower($item->isi_diary) }}"
                            data-perasaan="{{ strtolower($perasaan) }}"
                            data-tanggal="{{ optional($item->tanggal_diary)->format('Y-m-d') }}"
                        >
                            <div class="jurnal-row-title">{{ $item->judul_diary }}</div>
                            <div>{{ optional($item->tanggal_diary)->locale('id')->translatedFormat('j F Y') }}</div>
                            <div>
                                <span class="jurnal-pill {{ $pillClass }}">{{ $perasaan }}</span>
                            </div>
                            <div class="jurnal-row-actions">
                                <a href="{{ route('pengguna.jurnal.show', $item->id_diary) }}" class="jurnal-action-link">
                                    Buka →
                                </a>
                                <span class="jurnal-action-sep">·</span>
                                <a href="{{ route('pengguna.jurnal.edit', $item->id_diary) }}" class="jurnal-action-link">
                                    Edit
                                </a>
                                <span class="jurnal-action-sep">·</span>
                                <button
                                    type="button"
                                    class="jurnal-action-link danger"
                                    data-delete-jurnal
                                    data-judul="{{ $item->judul_diary }}"
                                    data-delete-url="{{ route('pengguna.jurnal.destroy', $item->id_diary) }}"
                                >
                                    Hapus
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <p id="jurnalCounterText" class="jurnal-table-meta">
                Menampilkan {{ $jurnalList->count() }} dari {{ $jurnalList->count() }} jurnal · Urutan terbaru
            </p>
        @endif
    </section>

    <!-- Bagian Bawah: Hasil Pencarian (muncul saat filter kosong) + Mulai dari Satu Kalimat -->
    <div class="jurnal-split">
        <div class="jurnal-main-col">
            <section id="hasilPencarianSection" class="jurnal-panel" style="display: none;" aria-live="polite">
                <h2 class="jurnal-panel-heading">Hasil pencarian</h2>

                <div class="jurnal-field">
                    <label>Filter aktif</label>
                    <div id="activeFilterText" class="jurnal-active-filter-bar">
                        Semua catatan
                    </div>
                </div>

                <div class="jurnal-empty-box">
                    <img src="{{ asset('assets/icons/search.svg') }}" alt="">
                    <strong>Jurnal tidak ditemukan</strong>
                    <p>Tidak ada judul atau isi jurnal yang cocok dengan pencarianmu. Coba kata kunci lain atau atur ulang pencarian.</p>
                    <button id="btnResetJurnalEmpty" type="button" class="btn-jurnal-outline">Atur ulang filter</button>
                </div>
            </section>
        </div>

        <div class="jurnal-side-col">
            <section class="jurnal-panel" aria-labelledby="headingMulaiKalimat">
                <h2 id="headingMulaiKalimat" class="jurnal-panel-heading">Mulai dari satu kalimat</h2>
                <div class="jurnal-prompt-block">
                    <strong>Apa satu hal yang kamu butuhkan hari ini?</strong>
                    <p>Tidak ada panjang tulisan yang harus dicapai. Perasaan bersifat opsional dan bisa kamu ubah.</p>
                </div>
                <div>
                    <a href="{{ route('pengguna.jurnal.create') }}" class="btn-jurnal-primary">Tulis jurnal baru</a>
                </div>
            </section>

            <div class="jurnal-notice">
                <img src="{{ asset('assets/icons/shield-check.svg') }}" alt="" class="jurnal-notice-icon">
                <div class="jurnal-notice-body">
                    <strong>Pengingat privasi</strong>
                    <p>Isi jurnal tidak muncul dalam notifikasi. Admin dan psikolog tidak mendapat akses ke catatan pribadimu.</p>
                </div>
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
