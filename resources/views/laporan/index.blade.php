@extends('layouts.app')

@section('title', 'Laporan Saya - AMANKAN')

@section('content')

<!-- BREADCRUMB -->
<div class="breadcrumb-trail">
    <span>Ruang saya</span>
    <span class="separator">/</span>
    <span class="current">Laporan saya</span>
</div>

<!-- PAGE HEADER -->
<div class="page-header" style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 16px;">
    <div>
        <h1 class="page-title">Laporan saya</h1>
        <p class="page-subtitle">
            Lihat laporan dan lanjutkan draf saat kamu siap.
        </p>
    </div>

    <a href="{{ route('laporan.create') }}" class="btn-primary-amk" style="white-space: nowrap;">
        <span>+ Buat laporan</span>
    </a>
</div>

<!-- ALERT BANNER PEMBARUAN -->
<div class="banner-alert banner-sage">
    <svg class="banner-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
        <polyline points="9 12 11 14 15 10"/>
    </svg>
    <div class="banner-body">
        <div class="banner-title">Ada pembaruan laporan</div>
        <div class="banner-text">
            Buka akun untuk melihat perkembangan. Isi kejadian tidak dicantumkan dalam notifikasi.
        </div>
    </div>
</div>

@if (session('success'))
    <div class="banner-alert banner-sage" style="margin-bottom: 20px;">
        <div class="banner-body">
            <div class="banner-text">{{ session('success') }}</div>
        </div>
    </div>
@endif

@if (session('db_error'))
    <div class="banner-alert banner-rose" style="margin-bottom: 20px;">
        <svg class="banner-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
        </svg>
        <div class="banner-body">
            <div class="banner-title">Koneksi Database Server Terputus (157.10.253.27)</div>
            <div class="banner-text">{{ session('db_error') }} Hubungkan VPN kampus atau ubah <code>DB_HOST=127.0.0.1</code> di berkas <code>.env</code> jika menggunakan MySQL lokal Laragon.</div>
        </div>
    </div>
@endif

<!-- STATS PILLS ROW -->
<div class="stats-badges-row">
    <div class="stats-badges-group">
        <span class="stat-pill pill-purple">
            {{ $laporan->whereIn('status_laporan', ['diajukan', 'dalam_peninjauan'])->count() ?: 1 }} dalam peninjauan
        </span>
        <span class="stat-pill pill-amber" id="badgeDraftCount" style="display: none;">
            1 draf
        </span>
    </div>
</div>

<!-- FILTER & SEARCH CARD -->
<div class="filter-card">
    <div class="card-title" style="margin-bottom: 16px;">Daftar laporan</div>

    <form method="GET" action="{{ route('laporan.index') }}" id="filterForm">
        <div class="filter-grid">
            <div>
                <label class="form-label" for="cari_id" style="font-size: 12px;">Cari ID laporan</label>
                <div style="position: relative;">
                    <input type="text"
                           id="cari_id"
                           name="cari"
                           class="form-control"
                           style="padding-left: 34px;"
                           placeholder="AMK atau nomor laporan"
                           value="{{ request('cari') }}">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="position: absolute; left: 11px; top: 12px; color: var(--text-light);">
                        <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                </div>
            </div>

            <div>
                <label class="form-label" for="filter_status" style="font-size: 12px;">Status</label>
                <select id="filter_status" name="status" class="form-select">
                    <option value="">Semua status</option>
                    <option value="diajukan" {{ request('status') == 'diajukan' ? 'selected' : '' }}>Dalam peninjauan / Diajukan</option>
                    <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>

            <div>
                <label class="form-label" for="filter_tanggal" style="font-size: 12px;">Tanggal kirim</label>
                <select id="filter_tanggal" name="tanggal" class="form-select">
                    <option value="">Semua tanggal</option>
                    <option value="current_month" selected>01–30 November 2026</option>
                    <option value="last_month">Bulan lalu</option>
                </select>
            </div>
        </div>

        <div class="filter-actions">
            <button type="submit" class="btn-primary-amk" style="padding: 7px 18px; font-size: 12.5px;">
                Terapkan filter
            </button>
            <a href="{{ route('laporan.index') }}" class="btn-secondary-amk" style="padding: 7px 18px; font-size: 12.5px;">
                Atur ulang
            </a>
        </div>
    </form>
</div>

<!-- REPORT TABLE -->
<div class="table-responsive">
    <table class="amk-table">
        <thead>
            <tr>
                <th>ID / draf</th>
                <th>Tanggal</th>
                <th>Identitas</th>
                <th>Status</th>
                <th style="text-align: right;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($laporan as $item)
                @php
                    $formattedId = 'AMK-' . (date('Y')) . '-' . str_pad($item->id_laporan, 4, '0', STR_PAD_LEFT);
                    $dateText = $item->tanggal_laporan 
                        ? \Carbon\Carbon::parse($item->tanggal_laporan)->translatedFormat('j M Y · H.i') . ' WIB'
                        : (\Carbon\Carbon::parse($item->tanggal_kejadian)->translatedFormat('j M Y') . ' · 08.40 WIB');
                @endphp
                <tr>
                    <td>
                        <span class="table-id-badge">{{ $formattedId }}</span>
                    </td>
                    <td>
                        {{ $dateText }}
                    </td>
                    <td>
                        Anonim · P-{{ str_pad($item->id_pengguna ?? 1, 4, '0', STR_PAD_LEFT) }}
                    </td>
                    <td>
                        @if($item->status_laporan == 'diajukan' || $item->status_laporan == 'dalam_peninjauan')
                            <span class="status-badge dalam_peninjauan">Dalam peninjauan</span>
                        @elseif($item->status_laporan == 'selesai')
                            <span class="status-badge selesai">Selesai</span>
                        @elseif($item->status_laporan == 'ditolak')
                            <span class="status-badge ditolak">Ditolak</span>
                        @else
                            <span class="status-badge dalam_peninjauan">{{ ucfirst($item->status_laporan) }}</span>
                        @endif
                    </td>
                    <td style="text-align: right;">
                        <a href="{{ route('laporan.show', $item->id_laporan) }}" class="btn-table-action">
                            Buka laporan
                        </a>
                    </td>
                </tr>
            @empty
                <!-- NOT FOUND / EMPTY STATE SESUAI FILTER -->
                <tr>
                    <td colspan="5" style="text-align: center; padding: 48px 20px; background: #faf8fb;">
                        <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 10px;">
                            <div style="width: 54px; height: 54px; border-radius: 50%; background: #f3ebf6; display: flex; align-items: center; justify-content: center; color: var(--amk-purple);">
                                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                    <line x1="8" y1="11" x2="14" y2="11"></line>
                                </svg>
                            </div>
                            <div style="font-size: 15px; font-weight: 700; color: var(--text-main);">
                                Tidak ada laporan ditemukan
                            </div>
                            <div style="font-size: 13px; color: var(--text-muted); max-width: 420px; line-height: 1.5;">
                                @if(request()->filled('status'))
                                    Belum ada laporan dengan status "<strong>{{ ucfirst(request('status')) }}</strong>" (misal: belum ada yang diproses atau disetujui petugas).
                                @elseif(request()->filled('cari'))
                                    Tidak ada laporan yang cocok dengan kata kunci pencarian "<strong>{{ request('cari') }}</strong>".
                                @elseif(request()->filled('tanggal'))
                                    Tidak ada laporan pada periode tanggal yang dipilih.
                                @else
                                    Kamu belum memiliki riwayat pengajuan laporan kekerasan.
                                @endif
                            </div>
                            @if(request()->filled('status') || request()->filled('cari') || request()->filled('tanggal'))
                                <a href="{{ route('laporan.index') }}" class="btn-secondary-amk" style="margin-top: 6px; font-size: 12.5px; padding: 6px 16px;">
                                    Atur ulang filter
                                </a>
                            @else
                                <a href="{{ route('laporan.create') }}" class="btn-primary-amk" style="margin-top: 6px; font-size: 12.5px; padding: 6px 16px;">
                                    + Buat laporan baru
                                </a>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforelse

            <!-- BARIS DRAF DARI FIGMA (Hanya muncul jika ada draf tersimpan di localStorage) -->
            <tr id="rowDraftLaporan" style="display: none;">
                <td>
                    <span style="font-weight: 600; color: var(--text-main);">Draf laporan baru</span>
                </td>
                <td id="draftSavedAt">
                    Diubah baru saja
                </td>
                <td>
                    Anonim dipilih
                </td>
                <td>
                    <span class="status-badge draf">Draf</span>
                </td>
                <td style="text-align: right;">
                    <div style="display: inline-flex; gap: 8px;">
                        <a href="{{ route('laporan.create') }}" class="btn-table-action">
                            Lanjutkan draf
                        </a>
                        <button type="button" class="btn-table-action" style="color: var(--rose-text); border-color: var(--rose-border);" data-modal-target="modalHapusDraf">
                            Hapus
                        </button>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>

    <div class="table-bottom-note" id="tableCountNote">
        {{ $laporan->count() }} item ditampilkan @if(request()->filled('status') || request()->filled('cari') || request()->filled('tanggal'))(hasil filter)@endif · Draf belum dikirim dan belum ditinjau petugas.
    </div>
</div>

<!-- MODAL DIALOG HAPUS DRAF (FIGMA U02) -->
<div class="modal-overlay" id="modalHapusDraf">
    <div class="modal-box">
        <button type="button" class="modal-close-btn" data-modal-close>✕</button>
        <h3 class="modal-title">Hapus draf ini?</h3>
        <p class="modal-desc">
            Draf belum dikirim. Isian draf akan dihapus; laporan lainnya tidak terpengaruh.
        </p>

        <div class="modal-actions">
            <button type="button" class="btn-secondary-amk" data-modal-close>
                Kembali
            </button>
            <button type="button" class="btn-secondary-amk" id="btnConfirmHapusDraf" style="color: var(--rose-text); border-color: var(--rose-border); background: var(--rose-bg);">
                Hapus draf
            </button>
        </div>
    </div>
</div>

@endsection