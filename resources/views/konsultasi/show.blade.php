@extends('layouts.pengguna')

@section('title', 'Ajukan Konsultasi')

@section('content')
<div class="max-w-[1124px] flex flex-col gap-[28px]">

    <div class="flex flex-col gap-[8px]">
        <p class="text-[12px] text-brand-muted">
            <a href="{{ route('konsultasi.index') }}" class="hover:underline">Konsultasi</a> / {{ $psikolog->nama_psikolog }}
        </p>
        <h1 class="text-[32px] font-semibold text-brand-purple tracking-[-1px] leading-[1.2]">Pendamping untuk langkahmu.</h1>
        <p class="text-[14px] text-brand-muted">Kenali pendamping, lalu pilih jadwal dan ajukan konsultasi.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-[350px_1fr] gap-[24px] items-start">

        <!-- Profil psikolog -->
        <div class="flex flex-col gap-[20px]">
            <div class="ksl-card p-[20px] flex flex-col gap-[14px]">
                <div class="h-[200px] rounded-[16px] bg-brand-purpleLight flex items-center justify-center text-[56px] font-semibold text-brand-purple" aria-hidden="true">
                    {{ strtoupper(substr($psikolog->nama_psikolog, 0, 1)) }}
                </div>
                <h2 class="text-[22px] font-semibold text-brand-purple tracking-[-0.5px]">{{ $psikolog->nama_psikolog }}</h2>
                <p class="text-[14px] text-brand-muted">Psikolog · Bahasa Indonesia</p>
                <span class="self-start ksl-badge ksl-badge-selesai">{{ $psikolog->spesialisasi }}</span>
            </div>
            <div class="bg-brand-greenLight rounded-[16px] p-[18px] flex gap-[12px]">
                <img src="{{ asset('assets/icons/shield-check.svg') }}" alt="" class="w-[20px] h-[20px] mt-[2px] shrink-0">
                <div>
                    <p class="text-[14px] font-semibold">Privasi sesi</p>
                    <p class="text-[13px] text-brand-muted mt-[4px] leading-[1.55]">
                        Catatan sesi hanya tersedia bagi psikolog yang ditugaskan.
                        Informasi pribadi tidak tampil pada daftar jadwal.
                    </p>
                </div>
            </div>
        </div>

        <div class="flex flex-col gap-[24px] min-w-0">
            @if($jadwalPerTanggal->isEmpty())
                <!-- Alternative process UC-05: layanan tidak tersedia -->
                <div class="ksl-card p-[28px] flex flex-col gap-[10px]">
                    <h2 class="text-[19px] font-semibold text-brand-purple">Jadwal belum tersedia</h2>
                    <p class="text-[14px] text-brand-muted">
                        Informasi konsultasi untuk {{ $psikolog->nama_psikolog }} belum tersedia saat ini.
                        Silakan cek kembali nanti atau pilih pendamping lain.
                    </p>
                    <a href="{{ route('konsultasi.index') }}" class="ksl-btn-secondary self-start mt-[6px]">Lihat psikolog lain</a>
                </div>
            @else
                <form method="POST" action="{{ route('konsultasi.store') }}" class="flex flex-col gap-[24px] min-w-0" novalidate>
                    @csrf

                    <!-- 1. Pilih jadwal -->
                    <section class="ksl-card p-[24px] flex flex-col gap-[18px] min-w-0">
                        <h2 class="text-[19px] font-semibold text-brand-purple">1. Pilih jadwal tersedia</h2>

                        <div class="flex gap-[10px] overflow-x-auto pb-[4px]" role="group" aria-label="Pilih tanggal">
                            @foreach($jadwalPerTanggal as $tanggal => $items)
                                @php $c = \Carbon\Carbon::parse($tanggal); @endphp
                                <button type="button" data-ksl-date="{{ $tanggal }}"
                                        class="ksl-date-option {{ $tanggal === $tanggalTerpilih ? 'active' : '' }}"
                                        aria-pressed="{{ $tanggal === $tanggalTerpilih ? 'true' : 'false' }}">
                                    <span class="text-[12px]">{{ $c->translatedFormat('D') }}</span>
                                    <span class="text-[22px] font-semibold leading-none">{{ $c->format('d') }}</span>
                                    <span class="text-[11px]">{{ $c->translatedFormat('M Y') }}</span>
                                </button>
                            @endforeach
                        </div>

                        <p class="text-[13px] text-brand-muted">Waktu Indonesia Barat (WIB)</p>

                        @foreach($jadwalPerTanggal as $tanggal => $items)
                            <fieldset data-ksl-slots="{{ $tanggal }}" class="flex flex-wrap gap-[10px]" @if($tanggal !== $tanggalTerpilih) hidden @endif>
                                <legend class="sr-only">Jam pada {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('l, j F Y') }}</legend>
                                @foreach($items as $jadwal)
                                    @php
                                        $label = \Carbon\Carbon::parse($jadwal->tanggal_konsultasi)->translatedFormat('l, j F Y')
                                            . ' · ' . $jadwal->rentangWaktu() . ' WIB';
                                    @endphp
                                    <label class="ksl-slot relative">
                                        <input type="radio" name="id_jadwal" value="{{ $jadwal->id_jadwal }}"
                                               data-label="{{ $label }}"
                                               @checked((string) $jadwalTerpilih === (string) $jadwal->id_jadwal)>
                                        <span>{{ $jadwal->rentangWaktu() }}</span>
                                    </label>
                                @endforeach
                            </fieldset>
                        @endforeach

                        @error('id_jadwal')
                            <p class="text-[12px] text-red-700">{{ $message }}</p>
                        @enderror
                    </section>

                    <!-- 2. Formulir pendaftaran -->
                    <section class="ksl-card p-[24px] flex flex-col gap-[18px]">
                        <h2 class="text-[19px] font-semibold text-brand-purple">2. Pendaftaran konsultasi</h2>

                        <label class="flex flex-col gap-[8px]">
                            <span class="text-[13px] font-semibold">Nama panggilan · wajib</span>
                            <input type="text" name="nama_panggilan" maxlength="50" class="ksl-input"
                                   value="{{ old('nama_panggilan', explode(' ', trim($pengguna->nama_pengguna))[0]) }}">
                            @error('nama_panggilan')<span class="text-[12px] text-red-700">{{ $message }}</span>@enderror
                        </label>

                        <label class="flex flex-col gap-[8px]">
                            <span class="text-[13px] font-semibold">Topik yang ingin dibahas · wajib</span>
                            <select name="topik" class="ksl-input">
                                <option value="">Pilih topik</option>
                                @foreach($topikList as $topik)
                                    <option value="{{ $topik }}" @selected(old('topik') === $topik)>{{ $topik }}</option>
                                @endforeach
                            </select>
                            @error('topik')<span class="text-[12px] text-red-700">{{ $message }}</span>@enderror
                        </label>

                        <label class="flex flex-col gap-[8px]">
                            <span class="text-[13px] font-semibold">Hal yang ingin disampaikan · opsional</span>
                            <textarea name="deskripsi" rows="4" maxlength="1000" class="ksl-input"
                                      placeholder="Ceritakan harapanmu dari sesi ini, jika kamu ingin.">{{ old('deskripsi') }}</textarea>
                            @error('deskripsi')<span class="text-[12px] text-red-700">{{ $message }}</span>@enderror
                        </label>

                        <label class="flex flex-col gap-[8px]">
                            <span class="text-[13px] font-semibold">Metode sesi · wajib</span>
                            <select name="jenis_konsultasi" class="ksl-input">
                                <option value="online" @selected(old('jenis_konsultasi', 'online') === 'online')>Daring melalui ruang konsultasi AMANKAN</option>
                                <option value="tatap_muka" @selected(old('jenis_konsultasi') === 'tatap_muka')>Tatap muka</option>
                            </select>
                            @error('jenis_konsultasi')<span class="text-[12px] text-red-700">{{ $message }}</span>@enderror
                        </label>

                        <label class="flex items-start gap-[10px] text-[13px]">
                            <input type="checkbox" name="persetujuan" value="1" class="mt-[3px] accent-[#493653]" @checked(old('persetujuan'))>
                            <span>Saya memahami proses konsultasi dan setuju informasi ini digunakan oleh pendamping yang ditugaskan.</span>
                        </label>
                        @error('persetujuan')<span class="text-[12px] text-red-700 -mt-[10px]">{{ $message }}</span>@enderror

                        <p class="text-[13px] font-semibold text-brand-purple" id="kslRingkasanJadwal" aria-live="polite"></p>

                        <button type="submit" class="ksl-btn-primary w-full">
                            <img src="{{ asset('assets/icons/calendar-days.svg') }}" alt="" class="w-[16px] h-[16px] invert brightness-0">
                            Ajukan konsultasi
                        </button>
                        <p class="text-[12px] text-brand-muted">
                            Permintaan perlu dikonfirmasi. Jadwal belum pasti sampai status berubah menjadi Terkonfirmasi.
                        </p>
                    </section>
                </form>
            @endif

            @if($riwayat)
                <section class="ksl-card p-[24px] flex flex-col gap-[12px]">
                    <h2 class="text-[19px] font-semibold text-brand-purple">Status konsultasi saya</h2>
                    <div class="flex items-center justify-between gap-[12px]">
                        <p class="text-[14px] font-semibold">{{ $riwayat->kode }}</p>
                        <span class="ksl-badge ksl-badge-{{ $riwayat->status_permintaan }}">{{ $riwayat->label_status }}</span>
                    </div>
                    <p class="text-[14px]">
                        {{ \Carbon\Carbon::parse($riwayat->jadwal->tanggal_konsultasi)->translatedFormat('l, j F Y') }}
                        · {{ $riwayat->jadwal->rentangWaktu() }} WIB
                    </p>
                    <a href="{{ route('konsultasi.detail', $riwayat->id_permintaan) }}" class="ksl-btn-secondary self-start">Lihat detail</a>
                </section>
            @endif
        </div>
    </div>
</div>
@endsection
