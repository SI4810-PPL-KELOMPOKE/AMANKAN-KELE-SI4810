@extends('layouts.app')

@php
    // Data dari session setelah laporan berhasil disimpan
    $laporanTerkirim  = session('laporan_terkirim', []);
    $laporanReview    = session('laporan_review', []);
    $sudahTerkirim    = !empty($laporanTerkirim);
    $dataActive       = $sudahTerkirim ? $laporanTerkirim : $laporanReview;

    $formattedId      = $sudahTerkirim
        ? 'AMK-' . date('Y') . '-' . str_pad($laporanTerkirim['id_laporan'], 4, '0', STR_PAD_LEFT)
        : null;
    $jenisTerkirim     = $dataActive['jenis_kekerasan'] ?? 'Kekerasan psikis';
    $lokasiTerkirim    = $dataActive['lokasi_kejadian'] ?? 'Kota Bandung, Jawa Barat · Area permukiman';
    $tanggalTerkirim   = $dataActive['tanggal_kejadian_formatted'] ?? ($dataActive['tanggal_kejadian'] ?? '1 November 2026');
    $kronologiTerkirim = $dataActive['kronologi'] ?? 'Saya menerima ucapan merendahkan dan tekanan berulang pada percakapan di lingkungan tempat tinggal.';
    $isAnonimTerkirim  = $dataActive['is_anonim'] ?? true;
    $buktiTerkirim     = $dataActive['bukti'] ?? [];

    // kelas Tailwind yang dipakai berulang
    $card      = 'bg-white border border-amk-line rounded-[14px] px-6 py-[22px] mb-5 shadow-card';
    $sideCard  = 'bg-white border border-amk-line rounded-[14px] px-5 py-[18px] mb-[18px] shadow-card';
    $fieldName = 'text-xs text-amk-light mb-[3px]';
    $row       = 'mb-[18px] pb-4 border-b border-amk-line';
    $pillSage  = 'inline-flex items-center gap-1 px-3 py-1 text-xs font-semibold rounded-full bg-amk-sageBg text-amk-sageText border border-amk-sageBorder';
@endphp

@section('title', $sudahTerkirim ? 'Laporan Terkirim - AMANKAN' : 'Konfirmasi Laporan - AMANKAN')

@section('content')

<!-- BREADCRUMB -->
<div class="flex items-center gap-2 text-xs text-amk-light mb-3">
    <a href="{{ route('laporan.index') }}" class="text-amk-muted hover:text-amk-primary">Laporan saya</a>
    <span class="text-[#cdbfd2]">/</span>
    @if($sudahTerkirim)
        <span class="text-amk-primary font-semibold">Laporan terkirim</span>
    @else
        <a href="{{ route('laporan.create') }}" class="text-amk-muted hover:text-amk-primary">Laporan baru</a>
        <span class="text-[#cdbfd2]">/</span>
        <span class="text-amk-primary font-semibold">Konfirmasi</span>
    @endif
</div>

<!-- PAGE HEADER -->
<div class="mb-[22px]">
    @if($sudahTerkirim)
        <h1 class="text-2xl font-extrabold text-amk-ink tracking-tight mb-1">Laporan berhasil dikirim ✓</h1>
        <p class="text-[13.5px] text-amk-muted leading-normal">
            Nomor laporan kamu: <strong>{{ $formattedId }}</strong>. Petugas akan meninjau dan memperbarui status di akunmu.
        </p>
    @else
        <h1 class="text-2xl font-extrabold text-amk-ink tracking-tight mb-1">Periksa sebelum mengirim</h1>
        <p class="text-[13.5px] text-amk-muted leading-normal">
            Periksa sekilas apakah data laporanmu pas / dikirim saat kamu memilih konfirmasi ke layanan.
        </p>
    @endif

    <!-- STEPPER TAHAPAN (FIGMA U04) -->
    <div class="flex flex-wrap items-center gap-2.5 mt-3.5">
        <span class="{{ $pillSage }}"><span>✓</span><span>Isi kejadian</span></span>
        <span class="{{ $pillSage }}"><span>✓</span><span>Pilih identitas</span></span>

        @if($sudahTerkirim)
            <span class="{{ $pillSage }} font-bold"><span>✓</span><span>Terkirim</span></span>
        @else
            <span class="inline-flex items-center px-3 py-1 text-xs font-bold rounded-full bg-amk-purpleBg text-amk-primary border border-amk-purpleBorder">
                03 · Periksa &amp; kirim
            </span>
        @endif
    </div>
</div>

<!-- EMERGENCY BANNER -->
<div class="flex items-start gap-3 px-4 py-3 rounded-[10px] mb-5 bg-amk-roseBg border border-amk-roseBorder text-amk-roseText">
    <svg class="w-[18px] h-[18px] shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
        <polyline points="9 12 11 14 15 10"/>
    </svg>
    <div class="flex-1">
        <div class="text-[13px] font-bold mb-0.5">Bukan bantuan darurat</div>
        <div class="text-[12.5px] leading-normal">
            Formulir ini bukan layanan respons darurat. Jika dalam bahaya langsung, utamakan keselamatan dan hubungi layanan darurat setempat.
        </div>
    </div>
</div>

@if ($errors->any())
    <div class="flex items-start gap-3 px-4 py-3 rounded-[10px] mb-5 bg-amk-roseBg border border-amk-roseBorder text-amk-roseText">
        <div class="flex-1">
            <div class="text-[13px] font-bold mb-1">Laporan belum dapat dikirim, periksa isian berikut:</div>
            <ul class="list-disc pl-5 text-[12.5px] space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

<!-- TWO COLUMN GRID (FIGMA U04) -->
<div class="grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_310px] gap-6 items-start">

    <!-- LEFT COLUMN: RINGKASAN -->
    <div>

        <!-- CARD 1: RINGKASAN LAPORAN -->
        <div class="{{ $card }}">
            <div class="flex justify-between items-center gap-3 mb-4">
                <h2 class="text-[15px] font-bold text-amk-ink">
                    {{ $sudahTerkirim ? 'Ringkasan laporan terkirim' : 'Ringkasan laporan baru' }}
                </h2>
                @if($sudahTerkirim)
                    <span class="px-2.5 py-0.5 text-[11.5px] font-bold rounded-full bg-amk-purpleBg text-amk-primary border border-amk-purpleBorder">{{ $formattedId }}</span>
                @else
                    <span id="badgeStatusReview" class="px-2.5 py-0.5 text-[11.5px] font-semibold rounded-full bg-amk-amberBg text-amk-amberText border border-amk-amberBorder">Belum dikirim</span>
                @endif
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-[18px] {{ $row }}">
                <div>
                    <div class="{{ $fieldName }}">Jenis</div>
                    <div class="text-sm font-semibold text-amk-ink" id="reviewJenis">
                        {{ !empty($dataActive) ? $jenisTerkirim : '—' }}
                    </div>
                </div>

                <div>
                    <div class="{{ $fieldName }}">Tanggal kejadian</div>
                    <div class="text-sm font-semibold text-amk-ink" id="reviewTanggal">
                        {{ !empty($dataActive) ? $tanggalTerkirim : '—' }}
                    </div>
                </div>
            </div>

            <div class="{{ $row }}">
                <div class="{{ $fieldName }}">Wilayah / Lokasi umum</div>
                <div class="text-[13.5px] text-amk-ink" id="reviewLokasi">
                    {{ !empty($dataActive) ? $lokasiTerkirim : '—' }}
                </div>
            </div>

            <!-- KRONOLOGI SINGKAT (FIGMA U04) -->
            <div class="{{ $row }}">
                <div class="{{ $fieldName }} !mb-1">Kronologi singkat</div>
                <div class="text-[13px] text-amk-ink leading-relaxed" id="reviewKronologi">
                    {{ !empty($dataActive) ? ($kronologiTerkirim ?: '—') : '—' }}
                </div>
            </div>

            <!-- BUKTI PENDUKUNG (FIGMA U04) -->
            <div class="{{ $row }}">
                <div class="{{ $fieldName }} !mb-1">Bukti pendukung <span class="font-normal text-amk-muted">· opsional</span></div>
                <div class="text-[13px] text-amk-ink" id="reviewBukti">
                    @if(!empty($buktiTerkirim))
                        <div class="flex flex-col gap-1.5 mt-1.5">
                            @foreach($buktiTerkirim as $b)
                                <div class="flex items-center gap-2 text-[12.5px] bg-[#faf7fb] px-2.5 py-1.5 rounded-md border border-amk-line">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                                    <a href="{{ asset('storage/' . $b['path_file']) }}" target="_blank" class="text-amk-primary font-semibold underline">
                                        {{ $b['nama_file'] }}
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @elseif(!empty($dataActive))
                        <span class="text-amk-muted">Tidak ada berkas dilampirkan</span>
                    @else
                        <span class="text-amk-muted">Belum ada berkas</span>
                    @endif
                </div>
            </div>

            <div class="mb-5">
                <div class="{{ $fieldName }}">Identitas laporan</div>
                <div class="text-[13px] text-amk-ink" id="reviewAnonim">
                    {{ !empty($dataActive) ? ($isAnonimTerkirim ? 'Disembunyikan (Kirim anonim)' : 'Nama terdaftar') : '—' }}
                </div>
            </div>

            @if(!$sudahTerkirim)
                <a href="{{ route('laporan.create') }}" class="amk-btn-secondary !text-[12.5px]">
                    Ubah isi laporan
                </a>
            @else
                <a href="{{ route('laporan.show', $laporanTerkirim['id_laporan']) }}" class="amk-btn-secondary !text-[12.5px]">
                    Lihat detail laporan
                </a>
            @endif
        </div>

        @if(!$sudahTerkirim)
        <!-- CARD 2: IDENTITAS DAN PERSETUJUAN (FIGMA U04) -->
        <div class="{{ $card }}">
            <h2 class="text-[15px] font-bold text-amk-ink mb-4">Identitas dan persetujuan</h2>

            <div class="flex flex-wrap items-center justify-between gap-2 mb-3.5">
                @if($isAnonimTerkirim)
                    <span class="inline-block px-2.5 py-[3px] text-[11.5px] font-bold rounded-full bg-[#eaf5f2] text-[#1c685b] border border-[#c9ede4]">
                        Anonim aktif
                    </span>
                @else
                    <span class="inline-block px-2.5 py-[3px] text-[11.5px] font-bold rounded-full bg-amk-purpleBg text-amk-primary border border-amk-purpleBorder">
                        Identitas terbuka
                    </span>
                @endif

                <a href="{{ route('laporan.create') }}" class="amk-btn-secondary !px-3 !py-1 !text-xs">
                    Ubah pilihan identitas
                </a>
            </div>

            <p class="text-[12.5px] text-amk-muted leading-normal mb-[18px]">
                @if($isAnonimTerkirim)
                    Nama dan kontak tidak dicantumkan pada ringkasan laporan. Periksa agar kronologi tidak berisi identitas yang tidak ingin dibagikan.
                @else
                    Nama dan kontak akunmu akan terlihat oleh petugas penanganan.
                @endif
            </p>

            <label class="flex items-start gap-2.5 text-[12.5px] text-amk-ink cursor-pointer mb-5 leading-[1.45]">
                <input type="checkbox" id="checkSetujuReview" class="mt-[3px] accent-amk-primary" checked>
                <span>Saya memahami informasi ini digunakan untuk meninjau dan menindaklanjuti laporan saya.</span>
            </label>

            <div class="flex flex-wrap items-center gap-2.5 mb-2.5">
                <form action="{{ route('laporan.store') }}" method="POST" class="inline m-0">
                    @csrf
                    <button type="submit" class="amk-btn-primary">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="22" y1="2" x2="11" y2="13"/>
                            <polygon points="22 2 15 22 11 13 2 9 22 2"/>
                        </svg>
                        <span>Kirim laporan sekarang</span>
                    </button>
                </form>

                <a href="{{ route('laporan.create') }}" class="amk-btn-secondary">
                    <span>Kembali mengubah</span>
                </a>
            </div>
        </div>
        @endif

        @if($sudahTerkirim)
        <!-- NEXT STEPS setelah terkirim -->
        <div class="{{ $card }}">
            <h2 class="text-[15px] font-bold text-amk-ink mb-3.5">Langkah selanjutnya</h2>
            <p class="text-[13px] text-amk-muted leading-relaxed mb-4">
                Petugas akan memeriksa laporan dan memperbarui status di akunmu. Kamu dapat melacak status terkini langsung di menu "Laporan saya".
            </p>
            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('laporan.index') }}" class="amk-btn-primary">
                    <span>Pantau laporan saya</span>
                </a>
                <a href="{{ route('laporan.create') }}" class="amk-btn-secondary">
                    <span>Buat laporan baru</span>
                </a>
            </div>
        </div>
        @endif

    </div>

    <!-- RIGHT COLUMN: PANDUAN DAN STATUS (FIGMA U04) -->
    <div>

        @if(!$sudahTerkirim)
        <!-- CARD SIDEBAR: KIRIM LAPORAN SEKARANG? (FIGMA U04) -->
        <div class="{{ $sideCard }} !border-[1.5px] !border-amk-primary !bg-[#fdfaff]">
            <h3 class="text-[15px] font-bold text-amk-primary mb-2">Kirim laporan sekarang?</h3>
            <p class="text-xs text-amk-muted leading-normal mb-3.5">
                Kamu akan mengirim ringkasan ini sebagai anonim. Setelah dikirim, nomor laporan dan riwayat penanganan akan tersedia.
            </p>
            <div class="flex gap-2">
                <a href="{{ route('laporan.create') }}" class="amk-btn-secondary flex-1 !text-xs !px-2.5 !py-[7px]">
                    Kembali
                </a>
                <button type="button" data-modal-target="modalKonfirmasiReview" class="amk-btn-primary flex-[1.3] !text-xs !px-2.5 !py-[7px]">
                    Ya, kirim laporan
                </button>
            </div>
        </div>
        @endif

        <div class="px-4 py-3.5 rounded-[10px] mb-5 bg-amk-sageBg border border-amk-sageBorder text-amk-sageText">
            <div class="flex items-center gap-2 text-[12.5px] font-bold mb-1">
                <svg class="w-[15px] h-[15px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    <polyline points="9 12 11 14 15 10"/>
                </svg>
                @if($sudahTerkirim)
                    <span>Laporan aman diterima</span>
                @else
                    <span>Periksa sekali lagi</span>
                @endif
            </div>
            <p class="text-xs leading-normal">
                @if($sudahTerkirim)
                    Laporan telah masuk ke sistem. Nomor <strong>{{ $formattedId }}</strong> dapat digunakan untuk melacak status penanganan.
                @else
                    Bila merasa ada informasi yang terlewat, kamu dapat kembali ke halaman sebelumnya untuk melengkapi draf.
                @endif
            </p>
        </div>

        @if(!$sudahTerkirim)
        <div class="{{ $sideCard }}">
            <h3 class="text-sm font-bold text-amk-ink mb-3">Merasa jalan belum dipilih?</h3>
            <p class="text-[12.5px] text-amk-muted leading-normal">
                Jika ragu mengirim saat ini, gunakan draf atau konsultasi untuk memikirkan pengiriman.
            </p>
            <a href="#" class="flex items-center justify-between text-[12.5px] font-semibold text-amk-primary mt-3 pt-2.5 border-t border-amk-line">
                <span>Pilih konsultasi</span>
                <span>→</span>
            </a>
        </div>
        @endif

        <div class="{{ $sideCard }}">
            <h3 class="text-sm font-bold text-amk-ink mb-3">Setelah laporan terkirim</h3>
            <p class="text-[12.5px] text-amk-muted leading-normal mb-3.5">
                Petugas memeriksa informasi awal dan kebutuhan pendampingan. Status akan diperbarui dalam waktu 1×24 jam kerja.
            </p>
            <a href="{{ route('laporan.index') }}" class="amk-btn-secondary w-full">
                Lihat semua laporan
            </a>
        </div>

    </div>

</div>

@if(!$sudahTerkirim)
<!-- POPUP DIALOG REVIEW JIKA DIKLIK DARI HALAMAN REVIEW -->
<div id="modalKonfirmasiReview" class="modal-overlay fixed inset-0 z-[9999] hidden [&.active]:flex items-center justify-center p-4 bg-[rgba(26,17,33,0.45)] backdrop-blur-[3px]">
    <div class="relative w-full max-w-[460px] bg-white rounded-[18px] px-7 py-[26px] shadow-modal">
        <button type="button" data-modal-close
                class="modal-close-btn absolute top-4 right-4 w-7 h-7 rounded-full border border-amk-line bg-[#faf7fb] text-amk-muted text-xs flex items-center justify-center hover:bg-[#f0e6f2]">✕</button>
        <h3 class="text-[17px] font-extrabold text-amk-ink mb-1.5">Kirim laporan sekarang?</h3>
        <p class="text-[12.5px] text-amk-muted leading-normal mb-4">
            Kamu akan mengirim ringkasan ini sebagai anonim. Setelah dikirim, nomor laporan dan riwayat penanganan akan tersedia.
        </p>

        <div class="flex justify-end gap-2.5">
            <button type="button" class="amk-btn-secondary" data-modal-close>
                Kembali
            </button>
            <form action="{{ route('laporan.store') }}" method="POST" class="inline m-0">
                @csrf
                <button type="submit" class="amk-btn-primary">
                    Ya, kirim laporan
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    // Isi otomatis halaman review dari draf lokal jika pengguna membuka langsung /laporan/konfirmasi
    document.addEventListener('DOMContentLoaded', function () {
        const drafStr = localStorage.getItem('amankan_laporan_draft_v1');
        if (drafStr) {
            try {
                const draf = JSON.parse(drafStr);
                if (draf.jenis_kekerasan && document.getElementById('reviewJenis')) {
                    document.getElementById('reviewJenis').textContent = draf.jenis_kekerasan;
                }
                if (draf.tanggal_kejadian && document.getElementById('reviewTanggal')) {
                    document.getElementById('reviewTanggal').textContent = draf.tanggal_kejadian;
                }
                if (draf.lokasi_kejadian && document.getElementById('reviewLokasi')) {
                    document.getElementById('reviewLokasi').textContent = draf.lokasi_kejadian;
                }
                if (draf.kronologi && document.getElementById('reviewKronologi')) {
                    document.getElementById('reviewKronologi').textContent = draf.kronologi;
                }
            } catch (err) {}
        }
    });
</script>
@endif

@if(session('clear_draft'))
<script>
    // Hapus draf localStorage setelah laporan berhasil dikirim
    localStorage.removeItem('amankan_laporan_draft_v1');
</script>
@endif

@endsection
