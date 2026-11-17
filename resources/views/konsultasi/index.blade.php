@extends('layouts.pengguna')

@section('title', 'Konsultasi')

@section('content')
<div class="max-w-[1124px] flex flex-col gap-[28px]">

    <div class="flex flex-col gap-[8px]">
        <p class="text-[12px] text-brand-muted">Konsultasi / Temukan pendamping</p>
        <h1 class="text-[32px] font-semibold text-brand-purple tracking-[-1px] leading-[1.2]">Ada ruang untuk ceritamu.</h1>
        <p class="text-[14px] text-brand-muted">Kenali psikolog dan pilih waktu yang nyaman.</p>
    </div>

    <div class="bg-brand-greenLight rounded-[16px] px-[20px] py-[18px] flex gap-[12px]">
        <img src="{{ asset('assets/icons/shield-check.svg') }}" alt="" class="w-[20px] h-[20px] mt-[2px] shrink-0">
        <div>
            <p class="text-[14px] font-semibold">Tidak harus tahu harus mulai dari mana</p>
            <p class="text-[13px] text-brand-muted mt-[4px]">
                Kamu boleh datang dengan pertanyaan, perasaan yang belum jelas, atau sekadar ingin didengar.
                Konsultasi bukan layanan darurat.
            </p>
        </div>
    </div>

    <form method="GET" action="{{ route('konsultasi.index') }}" class="grid grid-cols-1 md:grid-cols-[1fr_1fr_auto] gap-[16px] items-end">
        <label class="flex flex-col gap-[8px]">
            <span class="text-[13px] font-semibold">Cari pendamping</span>
            <input type="search" name="cari" value="{{ $cari }}" class="ksl-input" placeholder="Nama atau topik pendampingan">
        </label>
        <label class="flex flex-col gap-[8px]">
            <span class="text-[13px] font-semibold">Fokus pendampingan</span>
            <select name="fokus" class="ksl-input">
                <option value="">Semua topik</option>
                @foreach($daftarFokus as $item)
                    <option value="{{ $item }}" @selected($fokus === $item)>{{ $item }}</option>
                @endforeach
            </select>
        </label>
        <div class="flex gap-[10px]">
            <button type="submit" class="ksl-btn-primary">Terapkan</button>
            @if($cari !== '' || $fokus !== '')
                <a href="{{ route('konsultasi.index') }}" class="ksl-btn-secondary">Atur ulang</a>
            @endif
        </div>
    </form>

    <div class="flex items-center justify-between">
        <p class="text-[14px] font-semibold">{{ $jumlahTersedia }} psikolog tersedia</p>
        <a href="{{ route('konsultasi.saya') }}" class="text-[13px] font-semibold text-brand-purple hover:underline">Konsultasi saya →</a>
    </div>

    @if($psikologs->isEmpty())
        <div class="ksl-card p-[28px] text-center">
            <p class="text-[15px] font-semibold">Belum ada psikolog yang cocok</p>
            <p class="text-[13px] text-brand-muted mt-[6px]">Coba ubah kata kunci atau fokus pendampingan.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-[20px]">
            @foreach($psikologs as $psikolog)
                @php $jadwal = $jadwalTerdekat->get($psikolog->id_psikolog); @endphp
                <article class="ksl-card p-[18px] flex flex-col gap-[12px]">
                    <div class="h-[150px] rounded-[16px] bg-brand-purpleLight flex items-center justify-center text-[40px] font-semibold text-brand-purple" aria-hidden="true">
                        {{ strtoupper(substr($psikolog->nama_psikolog, 0, 1)) }}
                    </div>
                    <span class="self-start ksl-badge ksl-badge-disetujui">Konsultasi daring &amp; tatap muka</span>
                    <h2 class="text-[20px] font-semibold text-brand-purple tracking-[-0.5px]">{{ $psikolog->nama_psikolog }}</h2>
                    <p class="text-[14px]">{{ $psikolog->spesialisasi }}</p>
                    <div>
                        <p class="text-[12px] text-brand-muted">Jadwal terdekat</p>
                        @if($jadwal)
                            <p class="text-[13px] font-semibold mt-[4px]">
                                {{ \Carbon\Carbon::parse($jadwal->tanggal_konsultasi)->translatedFormat('l, j M') }}
                                · {{ str_replace(':', '.', substr($jadwal->waktu_mulai, 0, 5)) }} WIB
                            </p>
                        @else
                            <p class="text-[13px] text-brand-muted mt-[4px]">Belum ada jadwal tersedia</p>
                        @endif
                    </div>
                    <a href="{{ route('konsultasi.psikolog', $psikolog->id_psikolog) }}" class="ksl-btn-secondary mt-auto">
                        Lihat profil &amp; jadwal
                    </a>
                </article>
            @endforeach
        </div>
    @endif

    @if($permintaanTerakhir)
        <section class="ksl-card p-[24px] flex flex-col md:flex-row md:items-center justify-between gap-[16px]">
            <div class="flex flex-col gap-[8px]">
                <h2 class="text-[18px] font-semibold text-brand-purple">Permintaan konsultasimu</h2>
                <span class="self-start ksl-badge ksl-badge-{{ $permintaanTerakhir->status_permintaan }}">{{ $permintaanTerakhir->label_status }}</span>
                <p class="text-[18px] font-semibold text-brand-purple">{{ $permintaanTerakhir->jadwal->psikolog->nama_psikolog ?? '-' }}</p>
                <p class="text-[13px] text-brand-muted">
                    {{ \Carbon\Carbon::parse($permintaanTerakhir->jadwal->tanggal_konsultasi)->translatedFormat('l, j F Y') }}
                    · {{ $permintaanTerakhir->jadwal->rentangWaktu() }} WIB · {{ $permintaanTerakhir->label_metode }}
                </p>
            </div>
            <a href="{{ route('konsultasi.detail', $permintaanTerakhir->id_permintaan) }}" class="ksl-btn-secondary">Detail konsultasi</a>
        </section>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-[20px]">
        <div class="ksl-card p-[24px]">
            <h2 class="text-[18px] font-semibold text-brand-purple">Sebelum sesi</h2>
            <p class="text-[13px] text-brand-muted mt-[10px] leading-[1.6]">
                Pilih tempat yang cukup privat, periksa koneksi, dan siapkan hal yang ingin kamu bahas.
                Tidak perlu menyiapkan cerita yang sempurna.
            </p>
        </div>
        <div class="ksl-card p-[24px]">
            <h2 class="text-[18px] font-semibold text-brand-purple">Kamu berhak memilih</h2>
            <p class="text-[13px] text-brand-muted mt-[10px] leading-[1.6]">
                Beri tahu pendamping jika ada topik yang belum ingin dibahas. Kamu boleh meminta jeda
                atau membatalkan sesi sebelum jadwal dimulai.
            </p>
        </div>
    </div>
</div>
@endsection
