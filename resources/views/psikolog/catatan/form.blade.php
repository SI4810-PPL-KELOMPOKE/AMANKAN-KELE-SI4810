@extends('layouts.psikolog-layout')

@php
    use App\Models\CatatanKonsultasi;
    $sunting = (bool) $catatan;
    $kartu = 'bg-white border border-brand-border rounded-[20px] p-[24px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)]';
    $btnUtama = 'inline-flex items-center justify-center min-h-[42px] px-[18px] rounded-[12px] bg-brand-purple text-white text-[13px] font-semibold hover:opacity-90';
    $btnKedua = 'inline-flex items-center justify-center min-h-[42px] px-[18px] rounded-[12px] border border-brand-border bg-white text-brand-dark text-[13px] font-semibold hover:border-brand-purple';
    $btnBahaya = 'inline-flex items-center justify-center min-h-[42px] px-[18px] rounded-[12px] border border-[#e8c3cb] bg-white text-[#9b2c45] text-[13px] font-semibold hover:bg-[#fdf2f4]';
    $input = 'w-full px-[14px] py-[12px] rounded-[12px] border border-brand-border bg-white text-[13px] leading-[1.6] focus:outline-none focus:border-brand-purple';
    $labelSesi = function ($p) {
        $j = $p->jadwal;
        return CatatanKonsultasi::kodeSesi($p) . ' · ' . CatatanKonsultasi::aliasSesi($p)
            . ($j ? ' · ' . \Carbon\Carbon::parse($j->tanggal_konsultasi)->translatedFormat('j M Y')
                . ' · ' . str_replace(':', '.', substr($j->waktu_mulai, 0, 5)) . '–' . str_replace(':', '.', substr($j->waktu_selesai, 0, 5)) . ' WIB' : '');
    };
    $isian = [
        'observasi' => ['Observasi', 'Hal yang teramati selama sesi.'],
        'ringkasan' => ['Ringkasan sesi', 'Pokok pembahasan dan kesepakatan sesi.'],
        'intervensi' => ['Intervensi', 'Pendekatan atau latihan yang diberikan.'],
        'tindak_lanjut' => ['Rencana tindak lanjut', 'Langkah untuk sesi berikutnya.'],
    ];
    $nilaiAwal = $bagian + ['tindak_lanjut' => $catatan->tindak_lanjut ?? ''];
@endphp

@section('title', $sunting ? 'Sunting Catatan' : 'Tambah Catatan')

@section('content')
<div class="p-[20px] md:p-[36px] flex flex-col gap-[26px] max-w-[1180px]">

    <div class="flex flex-col gap-[7px]">
        <p class="text-[12px] text-brand-muted">
            <a href="{{ route('psikolog.catatan.index') }}" class="hover:underline">Psikolog / Catatan sesi</a> / {{ $sunting ? 'Edit' : 'Tambah' }}
        </p>
        <h1 class="text-[30px] font-semibold text-brand-purple tracking-[-0.6px] leading-[1.25]">Catatan — {{ $sunting ? 'edit' : 'tambah' }}</h1>
        <p class="text-[14px] text-brand-muted">
            {{ $sunting ? CatatanKonsultasi::kodeSesi($catatan->permintaan) . ' · Perubahan baru tersimpan setelah kamu menekan Simpan perubahan.' : 'Lengkapi catatan untuk sesi selesai yang ditugaskan kepadamu.' }}
        </p>
    </div>

    <div class="{{ $sunting ? 'bg-[#fbf1df]' : 'bg-brand-greenLight' }} rounded-[12px] p-[18px] flex gap-[12px] items-start">
        <img src="{{ asset('assets/icons/' . ($sunting ? 'info-shield.svg' : 'lock-keyhole.svg')) }}" alt="" class="w-[22px] h-[22px] shrink-0 mt-0.5">
        <div class="flex flex-col gap-[4px] leading-[1.55]">
            <h2 class="text-[14px] font-semibold">{{ $sunting ? 'Peringatan catatan klinis' : 'Batas kerahasiaan catatan klinis' }}</h2>
            <p class="text-[13px] text-brand-muted">
                {{ $sunting
                    ? 'Setiap penyuntingan merekam penulis, waktu, dan alasan. Jangan menambahkan identitas asli atau data pribadi yang tidak relevan. Catatan tidak dibagikan kepada admin.'
                    : 'Tulis informasi yang relevan dengan sesi. Jangan menambahkan nama asli, kontak, identitas pelapor, atau menyalin jurnal pribadi. Catatan tidak dapat dibaca admin.' }}
            </p>
        </div>
    </div>

    @if(! $sunting && $sesiTersedia->isEmpty())
        <section class="{{ $kartu }} flex flex-col gap-[10px]">
            <h2 class="text-[19px] font-semibold text-brand-purple">Belum ada sesi yang perlu dicatat</h2>
            <p class="text-[13px] text-brand-muted">Catatan baru hanya dapat dibuat untuk sesi selesai dalam penugasanmu yang belum memiliki catatan.</p>
            <a href="{{ route('psikolog.catatan.index') }}" class="{{ $btnKedua }} self-start">Kembali ke daftar catatan</a>
        </section>
    @else
    <div class="grid grid-cols-1 lg:grid-cols-[1fr_340px] gap-[24px] items-start">
        <form method="POST"
              action="{{ $sunting ? route('psikolog.catatan.update', $catatan->id_catatan) : route('psikolog.catatan.store') }}"
              class="{{ $kartu }} flex flex-col gap-[18px] min-w-0" novalidate>
            @csrf
            @if($sunting) @method('PUT') @endif

            <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.6px]">
                {{ $sunting ? 'Sunting catatan · ' . CatatanKonsultasi::aliasSesi($catatan->permintaan) : 'Catatan sesi baru' }}
            </h2>

            @if($sunting)
                <div class="flex flex-col gap-[8px]">
                    <span class="text-[13px] font-semibold">Sesi · hanya baca</span>
                    <div class="{{ $input }} bg-brand-bg text-brand-muted">{{ $labelSesi($catatan->permintaan) }} · Selesai</div>
                </div>
            @else
                <label class="flex flex-col gap-[8px]">
                    <span class="text-[13px] font-semibold">Pilih sesi ditugaskan · wajib</span>
                    <select name="id_permintaan" class="{{ $input }}">
                        @foreach($sesiTersedia as $s)
                            <option value="{{ $s->id_permintaan }}" @selected($terpilih && $terpilih->id_permintaan === $s->id_permintaan)>{{ $labelSesi($s) }}</option>
                        @endforeach
                    </select>
                    <span class="text-[12px] text-brand-muted">Hanya sesi selesai dalam penugasanmu yang belum memiliki catatan.</span>
                    @error('id_permintaan')<span class="text-[12px] text-[#9b2c45]">{{ $message }}</span>@enderror
                </label>
            @endif

            @foreach($isian as $nama => [$judul, $bantuan])
                <label class="flex flex-col gap-[8px]">
                    <span class="text-[13px] font-semibold">{{ $judul }} · wajib</span>
                    <textarea name="{{ $nama }}" rows="4" maxlength="2000" placeholder="{{ $bantuan }}"
                              class="{{ $input }} @error($nama) border-[#9b2c45] @enderror">{{ old($nama, $nilaiAwal[$nama] ?? '') }}</textarea>
                    @error($nama)<span class="text-[12px] text-[#9b2c45]">{{ $message }}</span>@enderror
                </label>
            @endforeach

            @if($sunting)
                <label class="flex flex-col gap-[8px]">
                    <span class="text-[13px] font-semibold">Alasan perubahan · wajib</span>
                    <input type="text" name="alasan_perubahan" maxlength="255" value="{{ old('alasan_perubahan') }}"
                           class="{{ $input }} @error('alasan_perubahan') border-[#9b2c45] @enderror" placeholder="Contoh: memperjelas rencana tindak lanjut">
                    @error('alasan_perubahan')<span class="text-[12px] text-[#9b2c45]">{{ $message }}</span>@enderror
                </label>
            @endif

            <label class="flex items-start gap-[10px] text-[13px]">
                <input type="checkbox" name="persetujuan" value="1" class="mt-[3px] accent-[#493653]" @checked(old('persetujuan'))>
                <span>Catatan relevan dengan sesi dan tidak memuat data pribadi yang tidak diperlukan.</span>
            </label>
            @error('persetujuan')<span class="text-[12px] text-[#9b2c45] -mt-[10px]">{{ $message }}</span>@enderror

            <div class="flex flex-wrap gap-[10px]">
                <button type="submit" class="{{ $btnUtama }}">{{ $sunting ? 'Simpan perubahan' : 'Simpan catatan' }}</button>
                <a href="{{ $sunting ? route('psikolog.catatan.show', $catatan->id_catatan) : route('psikolog.catatan.index') }}" class="{{ $btnKedua }}">Batal</a>
                @if($sunting)
                    <button type="button" class="{{ $btnBahaya }}" data-buka-dialog="dialogHapusCatatan">Hapus catatan</button>
                @endif
            </div>
        </form>

        <aside class="flex flex-col gap-[20px]">
            <section class="{{ $kartu }} flex flex-col gap-[14px]">
                <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.6px]">Konteks sesi</h2>
                @if($terpilih)
                    <div><p class="text-[12px] text-brand-muted">ID / alias</p><p class="text-[14px] font-semibold">{{ CatatanKonsultasi::kodeSesi($terpilih) }} · {{ CatatanKonsultasi::aliasSesi($terpilih) }}</p></div>
                    <div><p class="text-[12px] text-brand-muted">Jadwal</p><p class="text-[14px] font-semibold">
                        @if($terpilih->jadwal)
                            {{ \Carbon\Carbon::parse($terpilih->jadwal->tanggal_konsultasi)->translatedFormat('j M Y') }}
                            · {{ str_replace(':', '.', substr($terpilih->jadwal->waktu_mulai, 0, 5)) }}–{{ str_replace(':', '.', substr($terpilih->jadwal->waktu_selesai, 0, 5)) }} WIB
                        @else
                            -
                        @endif
                    </p></div>
                @endif
                <div><p class="text-[12px] text-brand-muted">Status sesi</p><p class="text-[14px] font-semibold">Selesai</p></div>
                <div><p class="text-[12px] text-brand-muted">Penulis</p><p class="text-[14px] font-semibold">{{ $psikolog->nama_psikolog }}</p></div>
                <div>
                    <p class="text-[12px] text-brand-muted">Status catatan</p>
                    <p class="text-[14px] font-semibold">
                        {{ $sunting ? 'Tersimpan · diperbarui ' . \Carbon\Carbon::parse($catatan->tanggal_catatan)->translatedFormat('j M Y') : 'Belum tersimpan' }}
                    </p>
                </div>
                @if(! $sunting)
                    <p class="text-[12px] text-brand-muted leading-[1.55]">Pilihan sesi di kiri menentukan catatan ini. Satu sesi memiliki satu catatan.</p>
                @endif
            </section>

            <section class="{{ $kartu }} flex flex-col gap-[10px]">
                <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.6px]">Akses catatan</h2>
                <p class="text-[13px] leading-[1.55]">Catatan tersimpan memerlukan semua isian wajib. Perubahan dan penghapusan mencatat penulis, waktu, dan alasan.</p>
                <p class="text-[12px] text-brand-muted">Jurnal pengguna dan identitas pelapor tidak tersedia.</p>
            </section>
        </aside>
    </div>
    @endif
</div>

@if($sunting)
    @include('psikolog.catatan.partials.dialog-hapus', ['catatan' => $catatan])
@endif
@endsection
