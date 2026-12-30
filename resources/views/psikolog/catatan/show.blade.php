@extends('layouts.psikolog-layout')

@section('title', 'Lihat Catatan')

@section('content')
@php
    use App\Models\CatatanKonsultasi;
    $permintaan = $catatan->permintaan;
    $jadwal = $permintaan->jadwal;
    $kartu = 'bg-white border border-brand-border rounded-[20px] p-[24px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)]';
    $btnUtama = 'inline-flex items-center justify-center min-h-[42px] px-[18px] rounded-[12px] bg-brand-purple text-white text-[13px] font-semibold hover:opacity-90';
    $btnKedua = 'inline-flex items-center justify-center min-h-[42px] px-[18px] rounded-[12px] border border-brand-border bg-white text-brand-dark text-[13px] font-semibold hover:border-brand-purple';
    $btnBahaya = 'inline-flex items-center justify-center min-h-[42px] px-[18px] rounded-[12px] border border-[#e8c3cb] bg-white text-[#9b2c45] text-[13px] font-semibold hover:bg-[#fdf2f4]';
    $jam = str_replace(':', '.', substr($jadwal->waktu_mulai, 0, 5)) . '–' . str_replace(':', '.', substr($jadwal->waktu_selesai, 0, 5));
@endphp

<div class="p-[20px] md:p-[36px] flex flex-col gap-[26px] max-w-[1180px]">

    <div class="flex flex-col gap-[7px]">
        <p class="text-[12px] text-brand-muted">
            <a href="{{ route('psikolog.catatan.index') }}" class="hover:underline">Psikolog / Catatan sesi</a> / Lihat
        </p>
        <h1 class="text-[30px] font-semibold text-brand-purple tracking-[-0.6px] leading-[1.25]">Catatan — lihat</h1>
        <p class="text-[14px] text-brand-muted">Ringkasan sesi untuk pendamping yang ditugaskan.</p>
    </div>

    <div class="bg-brand-purpleLight rounded-[20px] p-[24px] flex flex-col md:flex-row md:items-center justify-between gap-[12px]">
        <div class="flex items-center gap-[16px]">
            <img src="{{ asset('assets/icons/shield-check.svg') }}" alt="" class="w-[32px] h-[32px] shrink-0">
            <div>
                <p class="text-[24px] font-semibold text-brand-purple tracking-[-0.6px]">
                    {{ CatatanKonsultasi::kodeSesi($permintaan) }} · {{ CatatanKonsultasi::aliasSesi($permintaan) }}
                </p>
                <p class="text-[13px] mt-[4px]">
                    {{ \Carbon\Carbon::parse($jadwal->tanggal_konsultasi)->translatedFormat('j F Y') }} · {{ $jam }} WIB · Pendamping: {{ explode(' ', $psikolog->nama_psikolog)[0] }}
                </p>
            </div>
        </div>
        <span class="text-[12px]">Sesi {{ $permintaan->status_permintaan === 'selesai' ? 'selesai' : $permintaan->status_permintaan }}</span>
    </div>

    <div class="bg-brand-greenLight rounded-[12px] p-[18px] flex gap-[12px] items-start">
        <img src="{{ asset('assets/icons/lock-keyhole.svg') }}" alt="" class="w-[22px] h-[22px] shrink-0 mt-0.5">
        <div class="flex flex-col gap-[4px] leading-[1.55]">
            <h2 class="text-[14px] font-semibold">Informasi klinis hanya untuk pendamping ditugaskan</h2>
            <p class="text-[13px] text-brand-muted">Tidak dibagikan kepada admin atau digunakan sebagai materi publik. Akses ke jurnal pribadi dan identitas pelapor tidak tersedia.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-[1fr_340px] gap-[24px] items-start">
        <div class="flex flex-col gap-[20px] min-w-0">
            <section class="{{ $kartu }} flex flex-col gap-[14px]">
                <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.6px]">Observasi &amp; ringkasan</h2>
                <div>
                    <p class="text-[12px] text-brand-muted">Observasi sesi</p>
                    <p class="text-[14px] font-semibold mt-[6px] whitespace-pre-line leading-[1.6]">{{ $bagian['observasi'] ?: '-' }}</p>
                </div>
                <div>
                    <p class="text-[12px] text-brand-muted">Ringkasan sesi</p>
                    <p class="text-[14px] mt-[6px] whitespace-pre-line leading-[1.6]">{{ $bagian['ringkasan'] ?: '-' }}</p>
                </div>
            </section>

            <section class="{{ $kartu }} flex flex-col gap-[14px]">
                <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.6px]">Intervensi &amp; rencana tindak lanjut</h2>
                <div>
                    <p class="text-[12px] text-brand-muted">Intervensi</p>
                    <p class="text-[14px] font-semibold mt-[6px] whitespace-pre-line leading-[1.6]">{{ $bagian['intervensi'] ?: '-' }}</p>
                </div>
                <div>
                    <p class="text-[12px] text-brand-muted">Rencana tindak lanjut</p>
                    <p class="text-[14px] mt-[6px] whitespace-pre-line leading-[1.6]">{{ $catatan->tindak_lanjut ?: '-' }}</p>
                </div>
            </section>
        </div>

        <section class="{{ $kartu }} flex flex-col gap-[14px]">
            <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.6px]">Metadata catatan</h2>
            <div><p class="text-[12px] text-brand-muted">Penulis / pendamping</p><p class="text-[14px] font-semibold">{{ $catatan->psikolog->nama_psikolog ?? $psikolog->nama_psikolog }}</p></div>
            <div><p class="text-[12px] text-brand-muted">Terakhir disimpan</p><p class="text-[14px] font-semibold">{{ \Carbon\Carbon::parse($catatan->tanggal_catatan)->translatedFormat('j M Y') }}</p></div>
            <div><p class="text-[12px] text-brand-muted">Status catatan</p><p class="text-[14px] font-semibold">Tersimpan</p></div>
            <div class="flex flex-wrap gap-[10px]">
                <a href="{{ route('psikolog.catatan.edit', $catatan->id_catatan) }}" class="{{ $btnUtama }}">Edit catatan</a>
                <button type="button" class="{{ $btnBahaya }}" data-buka-dialog="dialogHapusCatatan">Hapus catatan</button>
                <a href="{{ route('psikolog.catatan.index') }}" class="{{ $btnKedua }}">Kembali</a>
            </div>
            <p class="text-[12px] text-brand-muted leading-[1.55]">Penghapusan memerlukan alasan dan konfirmasi. Sesi tetap tercatat dan dapat diberi catatan baru.</p>
        </section>
    </div>
</div>

@include('psikolog.catatan.partials.dialog-hapus', ['catatan' => $catatan])
@endsection
