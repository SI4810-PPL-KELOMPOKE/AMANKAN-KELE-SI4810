@extends('layouts.pengguna')

@push('styles')
    @include('laporan._styles')
@endpush

@php
    $formattedId = 'AMK-' . date('Y') . '-' . str_pad($laporan->id_laporan, 4, '0', STR_PAD_LEFT);
    $dateKejadianFormatted = $laporan->tanggal_kejadian
        ? \Carbon\Carbon::parse($laporan->tanggal_kejadian)->translatedFormat('j F Y')
        : '-';
    $dateLaporanFormatted = $laporan->tanggal_laporan
        ? \Carbon\Carbon::parse($laporan->tanggal_laporan)->translatedFormat('j F Y · H.i \W\I\B')
        : '2 November 2026 · 08.40 WIB';

    $card      = 'bg-white border border-amk-line rounded-[14px] px-6 py-[22px] mb-5 shadow-card';
    $sideCard  = 'bg-white border border-amk-line rounded-[14px] px-5 py-[18px] mb-[18px] shadow-card';
    $fieldName = 'text-xs text-amk-light mb-1';
@endphp

@section('title', 'Detail Isi Laporan ' . $formattedId . ' - AMANKAN')

@section('content')
<div class="laporan-shell">

<!-- BREADCRUMB -->
<div class="flex items-center gap-2 text-xs text-amk-light mb-3 flex-wrap">
    <a href="{{ route('laporan.index') }}" class="text-amk-muted hover:text-amk-primary">Laporan saya</a>
    <span class="text-[#cdbfd2]">/</span>
    <span>{{ $formattedId }}</span>
    <span class="text-[#cdbfd2]">/</span>
    <span class="text-amk-primary font-semibold">Isi laporan</span>
</div>

<!-- PAGE HEADER & STATUS BADGES -->
<div class="flex flex-wrap justify-between items-start gap-4 mb-5">
    <div>
        <h1 class="text-2xl font-extrabold text-amk-ink tracking-tight mb-1">Detail isi laporan</h1>
        <p class="text-[13.5px] text-amk-muted leading-normal">
            Informasi laporan kekerasan yang telah kamu sampaikan.
        </p>

        <!-- BADGES -->
        <div class="flex flex-wrap items-center gap-2.5 mt-3.5">
            <span class="inline-flex items-center px-3 py-1 text-xs font-bold rounded-full bg-amk-purpleBg text-amk-primary border border-amk-purpleBorder">{{ $formattedId }}</span>
            <span class="inline-block px-2.5 py-[3px] text-[11.5px] font-bold rounded-full bg-amk-purpleBg text-amk-primary border border-amk-purpleBorder">{{ ucfirst($laporan->status_laporan ?? 'Dalam peninjauan') }}</span>
            <span class="inline-block px-2.5 py-[3px] text-[11.5px] font-bold rounded-full bg-[#eaf5f2] text-[#1c685b] border border-[#c9ede4]">Anonim</span>
        </div>
    </div>

    <div>
        <a href="{{ route('laporan.index') }}" class="amk-btn-secondary">
            <span>← Kembali ke laporan saya</span>
        </a>
    </div>
</div>

<!-- TWO COLUMN GRID -->
<div class="grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_310px] gap-6 items-start">

    <!-- LEFT COLUMN: DETAIL CONTENT -->
    <div>

        <!-- CARD 1: INFORMASI KEJADIAN -->
        <div class="{{ $card }}">
            <h2 class="text-[15px] font-bold text-amk-ink mb-[18px] pb-3 border-b border-amk-line">
                Informasi kejadian
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-5">
                <div>
                    <div class="{{ $fieldName }}">Jenis kekerasan</div>
                    <div class="text-sm font-semibold text-amk-ink">
                        {{ $laporan->jenis_kekerasan }}
                    </div>
                </div>

                <div>
                    <div class="{{ $fieldName }}">Tanggal kejadian</div>
                    <div class="text-sm font-semibold text-amk-ink">
                        {{ $dateKejadianFormatted }}
                    </div>
                </div>

                <div>
                    <div class="{{ $fieldName }}">Waktu pengiriman</div>
                    <div class="text-sm font-semibold text-amk-ink">
                        {{ $laporan->tanggal_laporan ? \Carbon\Carbon::parse($laporan->tanggal_laporan)->format('H.i') . ' WIB' : '-' }}
                    </div>
                </div>

                <div>
                    <div class="{{ $fieldName }}">Wilayah kejadian</div>
                    <div class="text-sm font-semibold text-amk-ink">
                        {{ $laporan->lokasi_kejadian ?: 'Kota Bandung, Jawa Barat' }}
                    </div>
                </div>
            </div>

            <div class="mb-5">
                <div class="{{ $fieldName }}">Lokasi umum</div>
                <div class="text-[13.5px] text-amk-ink leading-normal">
                    {{ $laporan->lokasi_kejadian ?: 'Area permukiman di Kota Bandung. Alamat rinci tidak dicantumkan.' }}
                </div>
            </div>

            <div>
                <div class="{{ $fieldName }}">Identitas laporan</div>
                <div class="text-[13.5px] text-amk-ink">
                    Anonim · P-{{ str_pad($laporan->id_pengguna ?? 142, 4, '0', STR_PAD_LEFT) }} · Nama dan kontak tidak ditampilkan
                </div>
            </div>
        </div>

        <!-- CARD 2: KRONOLOGI KEJADIAN -->
        <div class="{{ $card }}">
            <h2 class="text-[15px] font-bold text-amk-ink mb-3.5">
                Kronologi kejadian
            </h2>

            <div class="text-[13.5px] text-amk-ink leading-[1.7] whitespace-pre-line mb-3.5">{{ $laporan->kronologi }}</div>

            <div class="text-[11.5px] text-amk-light">
                Tidak memuat nama, kontak, atau alamat tempat aman jika dikirim sebagai anonim.
            </div>
        </div>

        <!-- CARD 3: JAWABAN TAMBAHAN (JIKA ADA) -->
        @if($laporan->jawabanLaporan && $laporan->jawabanLaporan->count() > 0)
            <div class="{{ $card }}">
                <h2 class="text-[15px] font-bold text-amk-ink mb-3.5">
                    Jawaban tambahan
                </h2>

                <div class="flex flex-col gap-3.5">
                    @foreach ($laporan->jawabanLaporan as $jawaban)
                        <div>
                            <div class="text-xs text-amk-light mb-[3px]">
                                {{ $jawaban->pertanyaanLaporan->teks_pertanyaan ?? 'Pertanyaan' }}
                            </div>
                            <div class="text-[13.5px] text-amk-ink font-medium">
                                {{ $jawaban->isi_jawaban ?: '-' }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- CARD 4: BUKTI PENDUKUNG -->
        <div class="{{ $card }}">
            <h2 class="text-[15px] font-bold text-amk-ink mb-3.5">
                Bukti pendukung <span class="font-normal text-[13px] text-amk-muted">· opsional</span>
            </h2>

            @if($laporan->buktiLaporan && $laporan->buktiLaporan->count() > 0)
                <div class="flex flex-col gap-2">
                    @foreach ($laporan->buktiLaporan as $bukti)
                        <div class="flex items-center justify-between gap-3 px-3.5 py-2.5 bg-[#fbf6f9] rounded-md border border-amk-line">
                            <div class="flex items-center gap-2.5 text-[13px] min-w-0">
                                @if(preg_match('/\.(jpg|jpeg|png|webp|gif)$/i', $bukti->nama_file))
                                    <img src="{{ asset('storage/' . $bukti->path_file) }}" alt="{{ $bukti->nama_file }}" class="w-[42px] h-[42px] object-cover rounded-md border border-amk-line shrink-0">
                                @else
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="shrink-0"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                                @endif
                                <div class="min-w-0">
                                    <div class="font-semibold text-amk-ink truncate">{{ $bukti->nama_file }}</div>
                                    <div class="text-[11px] text-amk-muted">Bukti pendukung terverifikasi</div>
                                </div>
                            </div>
                            @if($bukti->path_file)
                                <a href="{{ asset('storage/' . $bukti->path_file) }}" target="_blank"
                                   class="inline-flex items-center px-2.5 py-1 text-[11.5px] font-semibold text-amk-primary bg-white border border-amk-input rounded-md shrink-0 transition hover:bg-[#f7eef9] hover:border-amk-primary">
                                    Lihat Berkas
                                </a>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <!-- EMPTY STATE BUKTI SESUAI FIGMA U03 -->
                <div class="border-[1.5px] border-dashed border-amk-input rounded-[10px] p-6 text-center bg-[#fdfcfd]">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="mx-auto mb-2 text-amk-light block">
                        <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                    <div class="text-[13.5px] font-semibold text-amk-ink mb-1">
                        Tidak ada bukti dilampirkan
                    </div>
                    <div class="text-xs text-amk-muted">
                        Laporan ini dikirim tanpa berkas. Bukti bukan syarat untuk mulai bercerita.
                    </div>
                </div>
            @endif
        </div>

    </div>

    <!-- RIGHT COLUMN: PENANGANAN LAPORAN -->
    <div>

        <!-- CARD PENANGANAN -->
        <div class="{{ $sideCard }}">
            <h3 class="text-sm font-bold text-amk-ink mb-3">Penanganan laporan</h3>

            <div class="flex flex-col gap-3.5 mb-4">
                <div class="border-b border-amk-line pb-2.5">
                    <div class="text-[11.5px] text-amk-light mb-0.5">Dikirim</div>
                    <div class="text-[13px] font-semibold text-amk-ink">
                        {{ $dateLaporanFormatted }}
                    </div>
                </div>

                <div class="border-b border-amk-line pb-2.5">
                    <div class="text-[11.5px] text-amk-light mb-0.5">Status saat ini</div>
                    <div class="text-[13px] font-semibold text-amk-ink">
                        {{ ucfirst(str_replace('_', ' ', $laporan->status_laporan ?? 'diajukan')) }}
                    </div>
                </div>
            </div>

            <p class="text-xs text-amk-muted leading-normal">
                Petugas memeriksa informasi awal dan kebutuhan pendampingan. Pembaruan status dan catatan petugas akan muncul di bawah ini.
            </p>
        </div>

        <!-- CARD RIWAYAT PENANGANAN (DARI ADMIN) -->
        <div class="{{ $sideCard }}">
            <h3 class="text-sm font-bold text-amk-ink mb-3">Riwayat penanganan</h3>

            @if($laporan->riwayatPenanganan && $laporan->riwayatPenanganan->count() > 0)
                <div class="flex flex-col gap-3">
                    @foreach($laporan->riwayatPenanganan as $rw)
                        @php
                            $catatanPublik = trim(explode('[Catatan Internal]:', $rw->catatan ?? '')[0]);
                        @endphp
                        <div class="border-b border-amk-line pb-3 last:border-b-0 last:pb-0">
                            <div class="flex items-center justify-between gap-2 mb-1">
                                <span class="text-[11.5px] font-bold text-amk-primary">
                                    {{ ucfirst(str_replace('_', ' ', $rw->status_laporan)) }}
                                </span>
                                <span class="text-[11px] text-amk-light">
                                    {{ $rw->waktu_penanganan ? \Carbon\Carbon::parse($rw->waktu_penanganan)->translatedFormat('j M Y · H.i') : '-' }}
                                </span>
                            </div>
                            <p class="text-xs text-amk-ink leading-relaxed">
                                {{ $catatanPublik ?: 'Status laporan diperbarui oleh petugas.' }}
                            </p>
                            <div class="text-[11px] text-amk-muted mt-1">
                                Petugas: {{ $rw->admin->nama_admin ?? 'Admin layanan' }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-amk-muted leading-relaxed">
                    Laporan telah diterima sistem dan sedang menunggu peninjauan awal dari petugas.
                </p>
            @endif
        </div>

        <!-- BANNERS EDUKASI -->
        <div class="px-4 py-3.5 rounded-[10px] mb-[18px] bg-amk-sageBg border border-amk-sageBorder text-amk-sageText">
            <div class="flex items-center gap-2 text-[12.5px] font-bold mb-1">
                <svg class="w-[15px] h-[15px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    <polyline points="9 12 11 14 15 10"/>
                </svg>
                <span>Ada pembaruan di akunmu</span>
            </div>
            <p class="text-xs leading-normal">
                Buka riwayat untuk membaca perkembangan. Notifikasi tidak menyertakan isi kronologi.
            </p>
        </div>

        <div class="px-4 py-3.5 rounded-[10px] mb-[18px] bg-amk-purpleBg border border-amk-purpleBorder">
            <div class="flex items-center gap-2 text-[12.5px] font-bold text-amk-primary mb-1">
                <svg class="w-[15px] h-[15px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    <polyline points="9 12 11 14 15 10"/>
                </svg>
                <span>Bagikan seperlunya</span>
            </div>
            <p class="text-xs leading-normal text-[#492864]">
                Isi laporan bukan publikasi. Tidak ada aksi membagikan identitas pelapor.
            </p>
        </div>

    </div>

</div>

</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/laporan.js') }}"></script>
@endpush
