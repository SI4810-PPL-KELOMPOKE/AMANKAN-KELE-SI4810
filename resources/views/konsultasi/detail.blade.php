@extends('layouts.pengguna')

@section('title', 'Detail Konsultasi ' . $permintaan->kode)

@section('content')
@php
    $jadwal = $permintaan->jadwal;
    $mulai = $jadwal->waktuMulai();
    $judul = [
        'menunggu' => 'Menunggu konfirmasi',
        'disetujui' => 'Detail sesi terkonfirmasi',
        'ditolak' => 'Permintaan ditolak',
        'selesai' => 'Sesi selesai',
        'dibatalkan' => 'Konsultasi dibatalkan',
    ][$permintaan->status_permintaan] ?? 'Detail konsultasi';
    $info = [
        'menunggu' => ['Permintaan sedang ditinjau', 'Pendamping akan mengonfirmasi jadwal ini. Kamu masih bisa membatalkannya sebelum sesi dimulai.'],
        'disetujui' => ['Jadwal konsultasi dikonfirmasi', 'Pesan pengingat tidak menyertakan topik atau isi sesi.'],
        'ditolak' => ['Jadwal ini tidak dapat dikonfirmasi', 'Silakan pilih jadwal lain yang tersedia.'],
        'selesai' => ['Sesi telah selesai', 'Terima kasih sudah meluangkan waktu untuk dirimu.'],
        'dibatalkan' => ['Konsultasi telah dibatalkan', 'Slot jadwal sudah dilepas. Kamu bisa mengajukan sesi lain kapan saja.'],
    ][$permintaan->status_permintaan] ?? ['Status konsultasi', ''];
@endphp
<div class="max-w-[1124px] flex flex-col gap-[28px]">

    <div class="flex flex-col gap-[8px]">
        <p class="text-[12px] text-brand-muted">
            <a href="{{ route('konsultasi.saya') }}" class="hover:underline">Konsultasi saya</a> / {{ $permintaan->kode }}
        </p>
        <h1 class="text-[32px] font-semibold text-brand-purple tracking-[-1px] leading-[1.2]">{{ $judul }}</h1>
        <p class="text-[14px] text-brand-muted">Detail ini tidak menampilkan catatan klinis.</p>
    </div>

    <div class="{{ in_array($permintaan->status_permintaan, ['ditolak', 'dibatalkan']) ? 'bg-brand-purpleLight' : 'bg-brand-greenLight' }} rounded-[16px] px-[20px] py-[18px] flex gap-[12px]">
        <img src="{{ asset('assets/icons/shield-check.svg') }}" alt="" class="w-[20px] h-[20px] mt-[2px] shrink-0">
        <div>
            <p class="text-[14px] font-semibold">{{ $info[0] }}</p>
            <p class="text-[13px] text-brand-muted mt-[4px]">{{ $info[1] }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-[1fr_360px] gap-[24px] items-start">
        <section class="ksl-card p-[24px] flex flex-col gap-[18px]">
            <div class="flex flex-col gap-[10px]">
                <h2 class="text-[20px] font-semibold text-brand-purple">{{ $permintaan->kode }}</h2>
                <span class="self-start ksl-badge ksl-badge-{{ $permintaan->status_permintaan }}">{{ $permintaan->label_status }}</span>
                <p class="text-[14px] font-semibold">{{ $jadwal->psikolog->nama_psikolog ?? '-' }}</p>
            </div>

            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-[24px] gap-y-[16px]">
                <div class="border-b border-brand-border pb-[12px]">
                    <dt class="text-[13px] font-semibold">Tanggal</dt>
                    <dd class="text-[13px] text-brand-muted mt-[4px]">{{ $mulai->translatedFormat('l, j F Y') }}</dd>
                </div>
                <div class="border-b border-brand-border pb-[12px]">
                    <dt class="text-[13px] font-semibold">Waktu / durasi</dt>
                    <dd class="text-[13px] text-brand-muted mt-[4px]">{{ $jadwal->rentangWaktu() }} WIB · {{ $jadwal->durasiMenit() }} menit</dd>
                </div>
                <div class="border-b border-brand-border pb-[12px]">
                    <dt class="text-[13px] font-semibold">Metode sesi</dt>
                    <dd class="text-[13px] text-brand-muted mt-[4px]">
                        {{ $permintaan->label_metode }}{{ $permintaan->jenis_konsultasi === 'online' ? ' · Ruang konsultasi AMANKAN' : '' }}
                    </dd>
                </div>
                <div class="border-b border-brand-border pb-[12px]">
                    <dt class="text-[13px] font-semibold">Alias konsultasi</dt>
                    <dd class="text-[13px] text-brand-muted mt-[4px]">{{ $permintaan->alias }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-[13px] font-semibold">Topik</dt>
                    <dd class="text-[13px] text-brand-muted mt-[4px]">{{ $permintaan->topik }}</dd>
                </div>
            </dl>

            @if($permintaan->bisaDibatalkan())
                <div class="flex flex-wrap gap-[10px]">
                    <button type="button" class="ksl-btn-danger" data-ksl-open-dialog="kslDialogBatal">Batalkan sesi</button>
                </div>
            @endif
        </section>

        <aside class="flex flex-col gap-[20px]">
            @if(in_array($permintaan->status_permintaan, ['menunggu', 'disetujui']))
                <div class="ksl-card p-[24px] flex flex-col gap-[12px]">
                    <h2 class="text-[18px] font-semibold text-brand-purple">Sebelum sesi</h2>
                    <ul class="text-[13px] flex flex-col gap-[8px] list-disc pl-[18px]">
                        <li>Pilih tempat yang cukup privat</li>
                        <li>Periksa koneksi dan perangkat</li>
                        <li>Siapkan air minum dan alat tulis</li>
                        <li>Catat pertanyaan jika kamu ingin</li>
                    </ul>
                    <p class="text-[12px] text-brand-muted leading-[1.55]">
                        Kamu boleh meminta jeda atau memilih topik yang nyaman. Tidak perlu menyiapkan cerita yang sempurna.
                    </p>
                </div>
            @endif
            @if(in_array($permintaan->status_permintaan, ['ditolak', 'dibatalkan', 'selesai']))
                <a href="{{ route('konsultasi.psikolog', $jadwal->id_psikolog) }}" class="ksl-btn-primary">Ajukan jadwal lain</a>
            @endif
            <a href="{{ route('konsultasi.saya') }}" class="ksl-btn-secondary">← Kembali ke konsultasi saya</a>
        </aside>
    </div>
</div>

@if($permintaan->bisaDibatalkan())
    <dialog id="kslDialogBatal" class="ksl-dialog" aria-labelledby="kslDialogBatalJudul">
        <form method="POST" action="{{ route('konsultasi.batal', $permintaan->id_permintaan) }}" class="p-[24px] flex flex-col gap-[14px]">
            @csrf
            @method('PATCH')
            <h2 id="kslDialogBatalJudul" class="text-[20px] font-semibold text-brand-purple">Batalkan sesi ini?</h2>
            <p class="text-[13px] text-brand-muted leading-[1.6]">
                {{ $permintaan->kode }} · {{ $mulai->translatedFormat('j M Y') }}, {{ $jadwal->rentangWaktu() }} WIB.
                Jika dibatalkan, slot akan dilepas dan kamu perlu mengajukan kembali untuk sesi lain.
            </p>
            <div class="flex gap-[10px]">
                <button type="button" class="ksl-btn-secondary" data-ksl-close-dialog>Kembali</button>
                <button type="submit" class="ksl-btn-danger">Ya, batalkan sesi</button>
            </div>
        </form>
    </dialog>
@endif
@endsection
