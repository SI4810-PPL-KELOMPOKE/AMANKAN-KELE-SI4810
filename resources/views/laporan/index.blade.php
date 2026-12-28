@extends('layouts.pengguna')

@section('title', 'Laporan Saya')

@push('styles')
    @include('laporan._styles')
@endpush

@php
    $btnAction = 'inline-flex items-center px-3 py-[5px] text-xs font-semibold text-amk-primary bg-white border border-amk-input rounded-md transition hover:bg-[#f7eef9] hover:border-amk-primary';
@endphp

@section('content')
<div class="laporan-shell">

<!-- BREADCRUMB -->
<div class="flex items-center gap-2 text-xs text-amk-light mb-3">
    <span class="text-amk-muted">Ruang saya</span>
    <span class="text-[#cdbfd2]">/</span>
    <span class="text-amk-primary font-semibold">Laporan saya</span>
</div>

<!-- PAGE HEADER -->
<div class="flex flex-wrap justify-between items-start gap-4 mb-[22px]">
    <div>
        <h1 class="text-2xl font-extrabold text-amk-ink tracking-tight mb-1">Laporan saya</h1>
        <p class="text-[13.5px] text-amk-muted leading-normal">
            Lihat laporan dan lanjutkan draf saat kamu siap.
        </p>
    </div>

    <a href="{{ route('laporan.create') }}" class="amk-btn-primary whitespace-nowrap">
        <span>+ Buat laporan</span>
    </a>
</div>

<!-- ALERT BANNER PEMBARUAN -->
<div class="flex items-start gap-3 px-4 py-3 rounded-[10px] mb-5 bg-amk-sageBg border border-amk-sageBorder text-amk-sageText">
    <svg class="w-[18px] h-[18px] shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
        <polyline points="9 12 11 14 15 10"/>
    </svg>
    <div class="flex-1">
        <div class="text-[13px] font-bold mb-0.5">Ada pembaruan laporan</div>
        <div class="text-[12.5px] leading-normal">
            Buka akun untuk melihat perkembangan. Isi kejadian tidak dicantumkan dalam notifikasi.
        </div>
    </div>
</div>

@if (session('success'))
    <div class="flex items-start gap-3 px-4 py-3 rounded-[10px] mb-5 bg-amk-sageBg border border-amk-sageBorder text-amk-sageText">
        <div class="flex-1 text-[12.5px] leading-normal">{{ session('success') }}</div>
    </div>
@endif

@if (session('db_error'))
    <div class="flex items-start gap-3 px-4 py-3 rounded-[10px] mb-5 bg-amk-roseBg border border-amk-roseBorder text-amk-roseText">
        <svg class="w-[18px] h-[18px] shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
        </svg>
        <div class="flex-1">
            <div class="text-[13px] font-bold mb-0.5">Koneksi Database Server Terputus (157.10.253.27)</div>
            <div class="text-[12.5px] leading-normal">{{ session('db_error') }} Hubungkan VPN kampus atau ubah <code class="font-mono">DB_HOST=127.0.0.1</code> di berkas <code class="font-mono">.env</code> jika menggunakan MySQL lokal Laragon.</div>
        </div>
    </div>
@endif

<!-- STATS PILLS ROW -->
<div class="mb-4">
    <div class="flex flex-wrap gap-2">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-semibold rounded-full bg-amk-purpleBg text-amk-primary border border-amk-purpleBorder">
            {{ $laporan->whereIn('status_laporan', ['diajukan', 'dalam_peninjauan'])->count() ?: 1 }} dalam peninjauan
        </span>
        <span id="badgeDraftCount" style="display: none;"
              class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-semibold rounded-full bg-amk-amberBg text-amk-amberText border border-amk-amberBorder">
            1 draf
        </span>
    </div>
</div>

<!-- FILTER & SEARCH CARD -->
<div class="bg-white border border-amk-line rounded-[14px] px-5 py-[18px] mb-[18px] shadow-card">
    <div class="text-[15px] font-bold text-amk-ink mb-4">Daftar laporan</div>

    <form method="GET" action="{{ route('laporan.index') }}" id="filterForm">
        <div class="grid grid-cols-1 lg:grid-cols-[2fr_1.5fr_1.5fr] gap-3.5 mb-3.5">
            <div>
                <label class="block text-xs font-semibold text-amk-ink mb-1.5" for="cari_id">Cari ID laporan</label>
                <div class="relative">
                    <input type="text"
                           id="cari_id"
                           name="cari"
                           class="amk-input !pl-[34px]"
                           placeholder="AMK atau nomor laporan"
                           value="{{ request('cari') }}">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                         class="absolute left-[11px] top-3 text-amk-light pointer-events-none">
                        <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-amk-ink mb-1.5" for="filter_status">Status</label>
                <select id="filter_status" name="status" class="amk-input">
                    <option value="">Semua status</option>
                    <option value="diajukan" {{ request('status') == 'diajukan' ? 'selected' : '' }}>Dalam peninjauan / Diajukan</option>
                    <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-amk-ink mb-1.5" for="filter_tanggal">Tanggal kirim</label>
                <select id="filter_tanggal" name="tanggal" class="amk-input">
                    <option value="">Semua tanggal</option>
                    <option value="current_month" {{ request('tanggal') == 'current_month' ? 'selected' : '' }}>Bulan ini</option>
                    <option value="last_month" {{ request('tanggal') == 'last_month' ? 'selected' : '' }}>Bulan lalu</option>
                </select>
            </div>
        </div>

        <div class="flex flex-wrap gap-2">
            <button type="submit" class="amk-btn-primary !px-[18px] !py-[7px] !text-[12.5px]">
                Terapkan filter
            </button>
            <a href="{{ route('laporan.index') }}" class="amk-btn-secondary !px-[18px] !py-[7px] !text-[12.5px]">
                Atur ulang
            </a>
        </div>
    </form>
</div>

<!-- REPORT TABLE -->
<div class="bg-white border border-amk-line rounded-[14px] overflow-x-auto shadow-card mb-6">
    <table class="w-full border-collapse text-[13px] text-left">
        <thead>
            <tr class="bg-[#faf7fc] border-b border-amk-line text-[11.5px] font-bold uppercase tracking-[0.05em] text-amk-muted">
                <th class="px-[18px] py-3">ID / draf</th>
                <th class="px-[18px] py-3">Tanggal</th>
                <th class="px-[18px] py-3">Identitas</th>
                <th class="px-[18px] py-3">Status</th>
                <th class="px-[18px] py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-amk-line">
            @forelse ($laporan as $item)
                @php
                    $formattedId = 'AMK-' . date('Y') . '-' . str_pad($item->id_laporan, 4, '0', STR_PAD_LEFT);
                    $dateText = $item->tanggal_laporan
                        ? \Carbon\Carbon::parse($item->tanggal_laporan)->translatedFormat('j M Y · H.i') . ' WIB'
                        : (\Carbon\Carbon::parse($item->tanggal_kejadian)->translatedFormat('j M Y') . ' · 08.40 WIB');
                @endphp
                <tr class="hover:bg-[#fdfafc] transition-colors">
                    <td class="px-[18px] py-3.5 align-middle">
                        <span class="font-bold text-amk-primary font-mono text-[13px]">{{ $formattedId }}</span>
                    </td>
                    <td class="px-[18px] py-3.5 align-middle text-amk-ink">
                        {{ $dateText }}
                    </td>
                    <td class="px-[18px] py-3.5 align-middle text-amk-ink">
                        Anonim · P-{{ str_pad($item->id_pengguna ?? 1, 4, '0', STR_PAD_LEFT) }}
                    </td>
                    <td class="px-[18px] py-3.5 align-middle">
                        @if($item->status_laporan == 'diajukan' || $item->status_laporan == 'dalam_peninjauan')
                            <span class="inline-block px-2.5 py-[3px] text-[11.5px] font-bold rounded-full bg-amk-purpleBg text-amk-primary border border-amk-purpleBorder">Dalam peninjauan</span>
                        @elseif($item->status_laporan == 'selesai')
                            <span class="inline-block px-2.5 py-[3px] text-[11.5px] font-bold rounded-full bg-amk-sageBg text-amk-sageText border border-amk-sageBorder">Selesai</span>
                        @elseif($item->status_laporan == 'ditolak')
                            <span class="inline-block px-2.5 py-[3px] text-[11.5px] font-bold rounded-full bg-amk-roseBg text-amk-roseText border border-amk-roseBorder">Ditolak</span>
                        @else
                            <span class="inline-block px-2.5 py-[3px] text-[11.5px] font-bold rounded-full bg-amk-purpleBg text-amk-primary border border-amk-purpleBorder">{{ ucfirst($item->status_laporan) }}</span>
                        @endif
                    </td>
                    <td class="px-[18px] py-3.5 align-middle text-right">
                        <a href="{{ route('laporan.show', $item->id_laporan) }}" class="{{ $btnAction }}">
                            Buka laporan
                        </a>
                    </td>
                </tr>
            @empty
                <!-- NOT FOUND / EMPTY STATE SESUAI FILTER -->
                <tr>
                    <td colspan="5" class="text-center px-5 py-12 bg-[#faf8fb]">
                        <div class="flex flex-col items-center justify-center gap-2.5">
                            <div class="w-[54px] h-[54px] rounded-full bg-[#f3ebf6] flex items-center justify-center text-amk-primary">
                                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="11" cy="11" r="8"></circle>
                                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                                    <line x1="8" y1="11" x2="14" y2="11"></line>
                                </svg>
                            </div>
                            <div class="text-[15px] font-bold text-amk-ink">
                                Tidak ada laporan ditemukan
                            </div>
                            <div class="text-[13px] text-amk-muted max-w-[420px] leading-normal">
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
                                <a href="{{ route('laporan.index') }}" class="amk-btn-secondary mt-1.5 !text-[12.5px] !px-4 !py-1.5">
                                    Atur ulang filter
                                </a>
                            @else
                                <a href="{{ route('laporan.create') }}" class="amk-btn-primary mt-1.5 !text-[12.5px] !px-4 !py-1.5">
                                    + Buat laporan baru
                                </a>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforelse

            <!-- BARIS DRAF DARI FIGMA (Hanya muncul jika ada draf tersimpan di localStorage) -->
            <tr id="rowDraftLaporan" style="display: none;" class="hover:bg-[#fdfafc] transition-colors">
                <td class="px-[18px] py-3.5 align-middle">
                    <span class="font-semibold text-amk-ink">Draf laporan baru</span>
                </td>
                <td id="draftSavedAt" class="px-[18px] py-3.5 align-middle text-amk-ink">
                    Diubah baru saja
                </td>
                <td class="px-[18px] py-3.5 align-middle text-amk-ink">
                    Anonim dipilih
                </td>
                <td class="px-[18px] py-3.5 align-middle">
                    <span class="inline-block px-2.5 py-[3px] text-[11.5px] font-bold rounded-full bg-[#f2edf4] text-[#6c6172] border border-[#dfd5e3]">Draf</span>
                </td>
                <td class="px-[18px] py-3.5 align-middle text-right">
                    <div class="inline-flex gap-2">
                        <a href="{{ route('laporan.create') }}" class="{{ $btnAction }}">
                            Lanjutkan draf
                        </a>
                        <button type="button" data-modal-target="modalHapusDraf"
                                class="inline-flex items-center px-3 py-[5px] text-xs font-semibold text-amk-roseText bg-white border border-amk-roseBorder rounded-md transition hover:bg-amk-roseBg">
                            Hapus
                        </button>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>

    <div id="tableCountNote" class="px-[18px] py-2.5 bg-[#faf7fc] text-[11.5px] text-amk-light border-t border-amk-line">
        {{ $laporan->count() }} item ditampilkan @if(request()->filled('status') || request()->filled('cari') || request()->filled('tanggal'))(hasil filter)@endif · Draf belum dikirim dan belum ditinjau petugas.
    </div>
</div>

<!-- MODAL DIALOG HAPUS DRAF (FIGMA U02) -->
<div id="modalHapusDraf" class="modal-overlay fixed inset-0 z-[9999] hidden [&.active]:flex items-center justify-center p-4 bg-[rgba(26,17,33,0.45)] backdrop-blur-[3px]">
    <div class="relative w-full max-w-[460px] bg-white rounded-[18px] px-7 py-[26px] shadow-modal">
        <button type="button" data-modal-close
                class="modal-close-btn absolute top-4 right-4 w-7 h-7 rounded-full border border-amk-line bg-[#faf7fb] text-amk-muted text-xs flex items-center justify-center hover:bg-[#f0e6f2]">✕</button>
        <h3 class="text-[17px] font-extrabold text-amk-ink mb-1.5">Hapus draf ini?</h3>
        <p class="text-[12.5px] text-amk-muted leading-normal mb-4">
            Draf belum dikirim. Isian draf akan dihapus; laporan lainnya tidak terpengaruh.
        </p>

        <div class="flex justify-end gap-2.5">
            <button type="button" class="amk-btn-secondary" data-modal-close>
                Kembali
            </button>
            <button type="button" id="btnConfirmHapusDraf"
                    class="inline-flex items-center justify-center rounded-[10px] border border-amk-roseBorder bg-amk-roseBg px-[18px] py-[9px] text-[13.5px] font-semibold text-amk-roseText transition hover:bg-[#fee5ea]">
                Hapus draf
            </button>
        </div>
    </div>
</div>

</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/laporan.js') }}"></script>
@endpush
