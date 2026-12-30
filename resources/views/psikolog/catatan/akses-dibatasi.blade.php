@extends('layouts.psikolog-layout')

@section('title', 'Akses Dibatasi')

@section('content')
@php
    $kartu = 'bg-white border border-brand-border rounded-[20px] p-[24px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)]';
@endphp
<div class="p-[20px] md:p-[36px] flex flex-col gap-[26px] max-w-[1180px]">

    <div class="flex flex-col gap-[7px]">
        <p class="text-[12px] text-brand-muted">Psikolog / Catatan sesi</p>
        <h1 class="text-[30px] font-semibold text-brand-purple tracking-[-0.6px] leading-[1.25]">Akses dibatasi</h1>
        <p class="text-[14px] text-brand-muted">Ruang aman berarti akses yang sesuai dengan tanggung jawab dan penugasan.</p>
    </div>

    <div class="bg-[#fbf1df] rounded-[12px] p-[18px] flex gap-[12px] items-start">
        <img src="{{ asset('assets/icons/info-shield.svg') }}" alt="" class="w-[22px] h-[22px] shrink-0 mt-0.5">
        <div class="flex flex-col gap-[4px] leading-[1.55]">
            <h2 class="text-[14px] font-semibold">Sesi di luar penugasanmu</h2>
            <p class="text-[13px] text-brand-muted">Permintaan akses tidak dapat ditampilkan karena sesi ini tidak ditugaskan kepadamu. Tidak ada data pengguna atau catatan klinis yang dimuat.</p>
        </div>
    </div>

    <section class="{{ $kartu }} flex flex-col items-center text-center gap-[16px] py-[48px]">
        <div class="w-[88px] h-[88px] rounded-full bg-brand-purpleLight flex items-center justify-center">
            <img src="{{ asset('assets/icons/lock-keyhole.svg') }}" alt="" class="w-[36px] h-[36px]">
        </div>
        <h2 class="text-[26px] font-semibold text-brand-purple tracking-[-0.6px]">Kamu hanya dapat membuka sesi yang ditugaskan.</h2>
        <p class="text-[14px] text-brand-muted max-w-[720px] leading-[1.6]">
            Untuk menjaga kerahasiaan, detail sesi ini tidak tersedia. Jika kamu merasa seharusnya menjadi pendamping, minta admin memeriksa penugasan melalui platform.
        </p>
        <div class="flex flex-wrap justify-center gap-[10px]">
            <a href="{{ route('psikolog.catatan.index') }}" class="inline-flex items-center min-h-[42px] px-[18px] rounded-[12px] bg-brand-purple text-white text-[13px] font-semibold">Kembali ke catatan</a>
            <a href="{{ route('psikolog.dashboard') }}" class="inline-flex items-center min-h-[42px] px-[18px] rounded-[12px] border border-brand-border bg-white text-[13px] font-semibold">Kembali ke jadwal</a>
        </div>
    </section>
</div>
@endsection
