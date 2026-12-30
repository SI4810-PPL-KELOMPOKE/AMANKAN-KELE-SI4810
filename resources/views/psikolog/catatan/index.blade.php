@extends('layouts.psikolog-layout')

@section('title', 'Catatan Konsultasi')

@section('content')
@php
    use App\Models\CatatanKonsultasi;
    $kartu = 'bg-white border border-brand-border rounded-[20px] p-[24px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)]';
    $btnUtama = 'inline-flex items-center justify-center min-h-[42px] px-[18px] rounded-[12px] bg-brand-purple text-white text-[13px] font-semibold hover:opacity-90';
    $btnKedua = 'inline-flex items-center justify-center min-h-[42px] px-[18px] rounded-[12px] border border-brand-border bg-white text-brand-dark text-[13px] font-semibold hover:border-brand-purple';
    $input = 'w-full min-h-[44px] px-[14px] rounded-[12px] border border-brand-border bg-white text-[13px] focus:outline-none focus:border-brand-purple';
@endphp

<div class="p-[20px] md:p-[36px] flex flex-col gap-[26px] max-w-[1180px]">

    <div class="flex flex-col gap-[7px]">
        <p class="text-[12px] text-brand-muted">Psikolog / Catatan sesi</p>
        <h1 class="text-[30px] font-semibold text-brand-purple tracking-[-0.6px] leading-[1.25]">Catatan konsultasi</h1>
        <p class="text-[14px] text-brand-muted">Catatan terbatas untuk sesi yang ditugaskan kepada {{ rtrim($psikolog->nama_psikolog, '.') }}.</p>
    </div>

    <div class="bg-brand-greenLight rounded-[12px] p-[18px] flex gap-[12px] items-start">
        <img src="{{ asset('assets/icons/lock-keyhole.svg') }}" alt="" class="w-[22px] h-[22px] shrink-0 mt-0.5">
        <div class="flex flex-col gap-[4px] leading-[1.55]">
            <h2 class="text-[14px] font-semibold">Catatan klinis · akses terbatas</h2>
            <p class="text-[13px] text-brand-muted">Hanya penugasanmu yang ditampilkan. Admin tidak dapat membaca catatan klinis. Jurnal pribadi dan identitas pelapor tidak tersedia di halaman ini.</p>
        </div>
    </div>

    <section class="{{ $kartu }} flex flex-col gap-[18px]">
        <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.6px]">Sesi ditugaskan</h2>

        <div class="flex flex-wrap gap-[10px]">
            <a href="{{ route('psikolog.catatan.create') }}" class="{{ $btnUtama }}">+ Tambah catatan</a>
            <a href="{{ route('psikolog.dashboard') }}" class="{{ $btnKedua }}">Kembali ke jadwal</a>
        </div>

        <form method="GET" action="{{ route('psikolog.catatan.index') }}" class="grid grid-cols-1 md:grid-cols-[1fr_220px_auto] gap-[12px]">
            <input type="search" name="cari" value="{{ $cari }}" class="{{ $input }}" placeholder="Cari ID atau alias, contoh KSL-2026-0079 atau P-0079" aria-label="Cari ID atau alias">
            <select name="catatan" class="{{ $input }}" aria-label="Filter catatan">
                <option value="">Semua catatan</option>
                <option value="tersimpan" @selected($filter === 'tersimpan')>Tersimpan</option>
                <option value="belum_diisi" @selected($filter === 'belum_diisi')>Belum diisi</option>
                <option value="belum_sesi" @selected($filter === 'belum_sesi')>Belum sesi</option>
            </select>
            <button type="submit" class="{{ $btnKedua }}">Terapkan</button>
        </form>

        @if($sesi->isEmpty())
            <div class="border border-dashed border-brand-border rounded-[16px] p-[24px] flex flex-col items-center text-center gap-[10px]">
                <p class="text-[16px] font-semibold">Tidak ada catatan yang sesuai</p>
                <p class="text-[13px] text-brand-muted">
                    @if($cari !== '' || $filter !== '')
                        Tidak ditemukan sesi dalam penugasanmu{{ $cari !== '' ? ' untuk ' . $cari : '' }}. Coba ID lain atau atur ulang filter. Sesi di luar penugasan tidak ditampilkan.
                    @else
                        Belum ada sesi terkonfirmasi atau selesai yang ditugaskan kepadamu.
                    @endif
                </p>
                @if($cari !== '' || $filter !== '')
                    <a href="{{ route('psikolog.catatan.index') }}" class="{{ $btnKedua }}">Atur ulang pencarian</a>
                @endif
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[720px] text-[13px]">
                    <thead>
                        <tr class="bg-brand-bg text-left text-[12px]">
                            <th class="px-[12px] py-[12px] font-semibold rounded-l-[10px]">ID / alias</th>
                            <th class="px-[12px] py-[12px] font-semibold">Tanggal sesi</th>
                            <th class="px-[12px] py-[12px] font-semibold">Status sesi</th>
                            <th class="px-[12px] py-[12px] font-semibold">Catatan</th>
                            <th class="px-[12px] py-[12px] font-semibold rounded-r-[10px]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sesi as $item)
                            @php
                                $jadwal = $item->jadwal;
                                $tanggal = $jadwal ? \Carbon\Carbon::parse($jadwal->tanggal_konsultasi)->translatedFormat('j M Y') : '-';
                                $jam = $jadwal ? str_replace(':', '.', substr($jadwal->waktu_mulai, 0, 5)) . '–' . str_replace(':', '.', substr($jadwal->waktu_selesai, 0, 5)) : '';
                            @endphp
                            <tr class="border-b border-brand-border">
                                <td class="px-[12px] py-[16px] font-semibold leading-[1.6]">
                                    {{ CatatanKonsultasi::kodeSesi($item) }}<br>{{ CatatanKonsultasi::aliasSesi($item) }}
                                </td>
                                <td class="px-[12px] py-[16px]">{{ $tanggal }} · {{ $jam }}</td>
                                <td class="px-[12px] py-[16px]">{{ $item->status_permintaan === 'selesai' ? 'Selesai' : 'Terkonfirmasi' }}</td>
                                <td class="px-[12px] py-[16px]">
                                    @if($item->catatan)
                                        <span class="bg-brand-greenLight text-brand-green text-[12px] px-[10px] py-[4px] rounded-full">Tersimpan</span>
                                    @elseif($item->status_permintaan === 'selesai')
                                        <span class="bg-[#fbf1df] text-[#8a5a12] text-[12px] px-[10px] py-[4px] rounded-full">Belum diisi</span>
                                    @else
                                        <span class="bg-brand-purpleLight text-brand-purple text-[12px] px-[10px] py-[4px] rounded-full">Belum sesi</span>
                                    @endif
                                </td>
                                <td class="px-[12px] py-[16px] font-semibold text-brand-purple">
                                    @if($item->catatan)
                                        <a href="{{ route('psikolog.catatan.show', $item->catatan->id_catatan) }}" class="hover:underline">Buka</a> ·
                                        <a href="{{ route('psikolog.catatan.edit', $item->catatan->id_catatan) }}" class="hover:underline">Edit</a>
                                    @elseif($item->status_permintaan === 'selesai')
                                        <a href="{{ route('psikolog.catatan.create', ['sesi' => $item->id_permintaan]) }}" class="hover:underline">Tambah →</a>
                                    @else
                                        <span class="text-brand-muted font-normal">Tersedia setelah sesi selesai</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <p class="text-[12px] text-brand-muted">{{ $sesi->count() }} sesi ditampilkan · Catatan klinis ditambahkan setelah sesi berlangsung.</p>
    </section>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-[20px]">
        <section class="{{ $kartu }} flex flex-col gap-[10px]">
            <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.6px]">Perlu dilengkapi</h2>
            @if($perluDilengkapi)
                <p class="text-[12px] text-brand-muted">{{ CatatanKonsultasi::kodeSesi($perluDilengkapi) }} · {{ CatatanKonsultasi::aliasSesi($perluDilengkapi) }}</p>
                <p class="text-[14px] font-semibold">Sesi selesai · {{ \Carbon\Carbon::parse($perluDilengkapi->jadwal->tanggal_konsultasi)->translatedFormat('j F Y') }}</p>
                <p class="text-[13px] leading-[1.55]">Belum ada catatan sesi tersimpan. Tambahkan ringkasan yang relevan tanpa menyalin data pribadi yang tidak diperlukan.</p>
                <a href="{{ route('psikolog.catatan.create', ['sesi' => $perluDilengkapi->id_permintaan]) }}" class="{{ $btnUtama }} self-start mt-[6px]">Tambah catatan</a>
            @else
                <p class="text-[13px] text-brand-muted">Semua sesi yang selesai sudah memiliki catatan.</p>
            @endif
        </section>

        <section class="{{ $kartu }} flex flex-col gap-[10px]">
            <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.6px]">Terakhir disimpan</h2>
            @if($terakhirDisimpan && $terakhirDisimpan->permintaan)
                <p class="text-[12px] text-brand-muted">{{ CatatanKonsultasi::kodeSesi($terakhirDisimpan->permintaan) }} · {{ CatatanKonsultasi::aliasSesi($terakhirDisimpan->permintaan) }}</p>
                <p class="text-[14px] font-semibold">Tersimpan {{ \Carbon\Carbon::parse($terakhirDisimpan->tanggal_catatan)->translatedFormat('j M Y') }}</p>
                <p class="text-[13px] leading-[1.55]">Penulis: {{ rtrim($psikolog->nama_psikolog, '.') }}. Penyuntingan dan penghapusan memerlukan alasan dan dicatat untuk audit.</p>
                <a href="{{ route('psikolog.catatan.show', $terakhirDisimpan->id_catatan) }}" class="{{ $btnUtama }} self-start mt-[6px]">Buka catatan</a>
            @else
                <p class="text-[13px] text-brand-muted">Belum ada catatan yang disimpan.</p>
            @endif
        </section>
    </div>
</div>
@endsection
