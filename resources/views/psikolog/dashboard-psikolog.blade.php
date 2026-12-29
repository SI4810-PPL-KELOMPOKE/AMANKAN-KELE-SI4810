@extends('layouts.psikolog-layout')

@section('title', 'Dashboard Psikolog')

@section('content')

<div class="p-[36px] flex flex-col gap-[26px]">

    <!-- JUDUL HALAMAN (Figma Node 6:6985) -->
    <div class="flex items-center w-full">
        <div class="flex flex-col gap-[7px] w-full">
            <p class="text-[12px] font-normal text-brand-muted leading-[1.55]">
                Psikolog / Ruang pendampingan
            </p>
            <h1 class="text-[30px] font-semibold text-brand-purple tracking-[-0.6px] leading-[1.25]">
                {{ $salam }}, {{ explode(' ', $psikolog->nama_psikolog)[0] ?? 'Dina' }}.
            </h1>
            <p class="text-[14px] font-normal text-brand-muted leading-[1.55]">
                Kelola jadwal, tinjau permintaan, dan siapkan ruang yang mendukung untuk setiap sesi.
            </p>
        </div>
    </div>

    <!-- INFORMASI PENDAMPING (Figma Node 6:6990) -->
    <div class="bg-brand-greenLight rounded-[12px] p-[18px] flex gap-[12px] items-start w-full">
        <div class="w-[22px] h-[22px] shrink-0 mt-0.5">
            <img src="{{ asset('assets/icons/lock-keyhole.svg') }}"
                 alt="Akses terbatas"
                 class="w-full h-full object-contain">
        </div>
        <div class="flex flex-col gap-[4px] flex-1 leading-[1.55]">
            <h2 class="text-[14px] font-semibold text-brand-dark">
                Akses sesuai penugasan
            </h2>
            <p class="text-[13px] font-normal text-brand-muted">
                Daftar menggunakan alias. Catatan klinis hanya dapat dibuka untuk sesi yang ditugaskan kepadamu. Jurnal pribadi pengguna tidak tersedia di ruang ini.
            </p>
        </div>
    </div>

    <!-- RINGKASAN PRAKTIK / 3 METRIC CARDS (Figma Node 6:6995) -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-[18px] w-full">

        <!-- Card 1: Sesi minggu ini -->
        <div class="bg-white border border-brand-border rounded-[20px] p-[22px] flex flex-col gap-[14px]">
            <div class="flex items-start justify-between w-full">
                <span class="text-[13px] font-normal text-brand-muted leading-[1.55]">
                    Sesi minggu ini
                </span>
                <div class="w-[20px] h-[20px] shrink-0">
                    <img src="{{ asset('assets/icons/calendar-days.svg') }}" alt="" class="w-full h-full object-contain">
                </div>
            </div>
            <p class="text-[30px] font-semibold text-brand-purple tracking-[-0.6px] leading-[1.25]">
                {{ $sesiMingguIni }}
            </p>
            <p class="text-[12px] font-normal text-brand-muted leading-[1.55]">
                {{ $sesiTanggalAktifCount }} sesi daring pada {{ $namaHariTerpilih }}
            </p>
        </div>

        <!-- Card 2: Permintaan baru -->
        <div class="bg-white border border-brand-border rounded-[20px] p-[22px] flex flex-col gap-[14px]">
            <div class="flex items-start justify-between w-full">
                <span class="text-[13px] font-normal text-brand-muted leading-[1.55]">
                    Permintaan baru
                </span>
                <div class="w-[20px] h-[20px] shrink-0">
                    <img src="{{ asset('assets/icons/inbox.svg') }}" alt="" class="w-full h-full object-contain">
                </div>
            </div>
            <p class="text-[30px] font-semibold text-brand-purple tracking-[-0.6px] leading-[1.25]">
                {{ $permintaanBaruCount }}
            </p>
            <p class="text-[12px] font-normal text-brand-muted leading-[1.55]">
                Menunggu konfirmasi jadwal
            </p>
        </div>

        <!-- Card 3: Catatan perlu dilengkapi -->
        <div class="bg-white border border-brand-border rounded-[20px] p-[22px] flex flex-col gap-[14px]">
            <div class="flex items-start justify-between w-full">
                <span class="text-[13px] font-normal text-brand-muted leading-[1.55]">
                    Catatan perlu dilengkapi
                </span>
                <div class="w-[20px] h-[20px] shrink-0">
                    <img src="{{ asset('assets/icons/notebook-pen.svg') }}" alt="" class="w-full h-full object-contain">
                </div>
            </div>
            <p class="text-[30px] font-semibold text-brand-purple tracking-[-0.6px] leading-[1.25]">
                {{ $catatanPerluDilengkapiCount }}
            </p>
            <p class="text-[12px] font-normal text-brand-muted leading-[1.55]">
                Sesi yang ditugaskan
            </p>
        </div>

    </div>

    <!-- BARIS 1: AGENDA DAN PERMINTAAN (Figma Node 6:7014) -->
    <div class="flex flex-col lg:flex-row gap-[24px] items-start w-full">

        <!-- PANEL AGENDA KONSULTASI (Figma Node 6:7015) -->
        <div id="jadwal-konsultasi" class="flex-1 min-w-0 w-full">
            <div class="bg-white border border-brand-border rounded-[20px] p-[24px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-[18px]">
                
                <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.6px] leading-[1.25]">
                    Jadwal konsultasi · minggu ini
                </h2>

                <!-- PILIHAN HARI (Figma Node 6:7018) -->
                <div class="flex gap-[8px] items-start w-full">
                    @foreach($weekDays as $wDay)
                        @php
                            $isActive = ($wDay['date_full'] === $selectedDate);
                        @endphp
                        <a href="{{ route('psikolog.dashboard', ['tanggal' => $wDay['date_full']]) }}"
                           class="flex-1 min-w-0 flex flex-col gap-[5px] items-center p-[12px] rounded-[12px] transition-all text-center
                                  {{ $isActive ? 'bg-brand-purple text-white shadow-sm' : 'bg-brand-bg hover:bg-brand-purpleLight text-brand-muted' }}">
                            <span class="text-[11px] font-normal {{ $isActive ? 'text-white/80' : 'text-brand-muted' }}">
                                {{ $wDay['day_name'] }}
                            </span>
                            <span class="text-[20px] font-semibold {{ $isActive ? 'text-white' : 'text-brand-purple' }}">
                                {{ $wDay['date_num'] }}
                            </span>
                        </a>
                    @endforeach
                </div>

                <!-- DAFTAR SESI KONSULTASI -->
                <div class="flex flex-col divide-y divide-brand-border">
                    @forelse($jadwalHariIni as $jadwal)
                        @php
                            $permintaan = $jadwal->permintaans->first();
                            $aliasPengguna = $permintaan ? 'P-' . str_pad($permintaan->id_permintaan, 4, '0', STR_PAD_LEFT) : 'Tersedia';
                            $kodeSesi = 'KSL-2026-' . str_pad($jadwal->id_jadwal, 4, '0', STR_PAD_LEFT);
                            $metode = ucfirst($permintaan->jenis_konsultasi ?? 'Daring');
                            $tanggalTeks = \Carbon\Carbon::parse($jadwal->tanggal_konsultasi)->translatedFormat('j F');
                            $isFull = ($jadwal->status_jadwal === 'penuh' || ($permintaan && $permintaan->status_permintaan === 'disetujui'));
                        @endphp
                        <div class="py-[13px] flex items-center justify-between gap-[18px]">
                            <div class="flex flex-col gap-[3px] flex-1 min-w-0">
                                <p class="text-[14px] font-semibold text-brand-dark truncate">
                                    {{ substr($jadwal->waktu_mulai, 0, 5) }}–{{ substr($jadwal->waktu_selesai, 0, 5) }} · {{ $aliasPengguna }}
                                </p>
                                <p class="text-[12px] font-normal text-brand-muted truncate">
                                    {{ $kodeSesi }} · {{ $metode }} · {{ $tanggalTeks }}
                                </p>
                            </div>
                            <div class="shrink-0">
                                @if($isFull)
                                    <span class="bg-brand-purpleLight text-brand-purple text-[12px] font-medium px-[10px] py-[5px] rounded-[100px] whitespace-nowrap">
                                        Terkonfirmasi
                                    </span>
                                @else
                                    <span class="bg-brand-greenLight text-brand-green text-[12px] font-medium px-[10px] py-[5px] rounded-[100px] whitespace-nowrap">
                                        Tersedia
                                    </span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="text-[13px] text-brand-muted py-4">
                            Belum ada jadwal konsultasi pada hari ini.
                        </p>
                    @endforelse
                </div>

                <!-- Tombol Atur Ketersediaan -->
                <button type="button"
                        class="bg-white border border-brand-border text-brand-purple text-[13px] font-semibold px-[15px] h-[38px] rounded-[12px] self-start inline-flex items-center justify-center hover:bg-brand-bg transition-colors">
                    Atur ketersediaan jadwal
                </button>

            </div>
        </div>

        <!-- PANEL PERMINTAAN KONSULTASI (Figma Node 6:7050) -->
        <div id="permintaan-konsultasi" class="w-full lg:w-[400px] shrink-0">
            <div class="bg-white border border-brand-border rounded-[20px] p-[24px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-[18px]">
                
                <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.6px] leading-[1.25]">
                    Permintaan konsultasi
                </h2>

                <div class="flex flex-col divide-y divide-brand-border">
                    @forelse($permintaans as $req)
                        @php
                            $aliasReq = 'P-' . str_pad($req->id_permintaan, 4, '0', STR_PAD_LEFT);
                            $topikReq = $req->deskripsi_konsultasi ?? 'Relasi & emosi';
                            $tanggalReq = $req->jadwal 
                                ? \Carbon\Carbon::parse($req->jadwal->tanggal_konsultasi)->translatedFormat('j M') . ' · ' . substr($req->jadwal->waktu_mulai, 0, 5) . ' WIB'
                                : 'Jadwal belum ditentukan';
                            $tglAjuan = $req->jadwal 
                                ? \Carbon\Carbon::parse($req->jadwal->tanggal_konsultasi)->subDays(3)->translatedFormat('j M')
                                : 'Terbaru';
                        @endphp
                        <div class="py-[13px] flex flex-col gap-[12px]">
                            <div class="flex items-center justify-between gap-[18px]">
                                <div class="flex flex-col gap-[3px] flex-1 min-w-0">
                                    <p class="text-[14px] font-semibold text-brand-dark truncate">
                                        {{ $aliasReq }} · {{ $topikReq }}
                                    </p>
                                    <p class="text-[12px] font-normal text-brand-muted truncate">
                                        {{ $tanggalReq }} · Diajukan {{ $tglAjuan }}
                                    </p>
                                </div>
                                <span class="bg-brand-purpleLight text-brand-purple text-[12px] font-medium px-[10px] py-[5px] rounded-[100px] shrink-0">
                                    Menunggu
                                </span>
                            </div>

                            <!-- Tombol Aksi Permintaan (Figma Node 6:7060) -->
                            <div class="flex items-center gap-[10px]">
                                <form action="{{ route('psikolog.permintaan.konfirmasi', $req->id_permintaan) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit"
                                            class="bg-brand-purple border border-brand-purple text-white text-[13px] font-semibold px-[15px] h-[38px] rounded-[12px] hover:opacity-90 transition-opacity">
                                        Konfirmasi
                                    </button>
                                </form>

                                <button type="button"
                                        class="bg-white border border-brand-border text-brand-purple text-[13px] font-semibold px-[15px] h-[38px] rounded-[12px] hover:bg-brand-bg transition-colors">
                                    Usul jadwal lain
                                </button>
                            </div>
                        </div>
                    @empty
                        <p class="text-[13px] text-brand-muted py-3">
                            Tidak ada permintaan konsultasi yang menunggu.
                        </p>
                    @endforelse
                </div>

                <p class="text-[12px] font-normal text-brand-muted leading-[1.55]">
                    Penolakan atau perubahan jadwal memerlukan alasan yang dapat dipahami pengguna.
                </p>

            </div>
        </div>

    </div>

    <!-- BARIS 2: CATATAN DAN MATERI (Figma Node 6:7078) -->
    <div class="flex flex-col lg:flex-row gap-[24px] items-start w-full">

        <!-- PANEL CATATAN KONSULTASI (Figma Node 6:7079) -->
        <div id="catatan-sesi" class="flex-1 min-w-0 w-full">
            <div class="bg-white border border-brand-border rounded-[20px] p-[24px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-[18px]">
                
                <div class="flex items-center justify-between gap-[12px]">
                    <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.6px] leading-[1.25]">
                        Catatan konsultasi · akses terbatas
                    </h2>
                    <a href="{{ route('psikolog.catatan.index') }}" class="text-[13px] text-brand-purple hover:underline whitespace-nowrap">Semua catatan →</a>
                </div>

                <!-- SESI TERPILIH (Figma Node 6:7082) -->
                @php
                    $idSesiPermintaan = $sesiSelesai->id_permintaan ?? 79;
                    $kodeSesiCatatan = 'KSL-2026-' . str_pad($sesiSelesai->jadwal->id_jadwal ?? 8, 4, '0', STR_PAD_LEFT);
                    $aliasCatatan = 'P-' . str_pad($idSesiPermintaan, 4, '0', STR_PAD_LEFT);
                    $tglCatatan = $sesiSelesai->jadwal 
                        ? \Carbon\Carbon::parse($sesiSelesai->jadwal->tanggal_konsultasi)->translatedFormat('j F Y') 
                        : '30 Oktober 2026';
                    $waktuCatatan = $sesiSelesai->jadwal 
                        ? substr($sesiSelesai->jadwal->waktu_mulai, 0, 5) . '–' . substr($sesiSelesai->jadwal->waktu_selesai, 0, 5)
                        : '10.00–10.50';
                @endphp
                <div class="flex items-center justify-between w-full">
                    <span class="text-[14px] font-semibold text-brand-dark">
                        {{ $kodeSesiCatatan }} · {{ $aliasCatatan }}
                    </span>
                    <span class="bg-brand-greenLight text-brand-green text-[12px] font-medium px-[10px] py-[5px] rounded-[100px]">
                        Sesi selesai
                    </span>
                </div>

                <p class="text-[12px] font-normal text-brand-muted leading-[1.55]">
                    {{ $tglCatatan }} · {{ $waktuCatatan }} WIB · Pendamping: {{ explode(' ', $psikolog->nama_psikolog)[0] ?? 'Dina' }}
                </p>

                <!-- FORM CATATAN SESI -->
                <form action="{{ route('psikolog.catatan.simpan') }}" method="POST" class="flex flex-col gap-[18px] w-full">
                    @csrf
                    <input type="hidden" name="id_permintaan" value="{{ $idSesiPermintaan }}">

                    <!-- Isian Catatan Sesi -->
                    <div class="flex flex-col gap-[7px]">
                        <label for="isi_catatan" class="text-[13px] font-semibold text-brand-dark leading-[1.55]">
                            Catatan sesi · wajib
                        </label>
                        <textarea id="isi_catatan"
                                  name="isi_catatan"
                                  rows="4"
                                  required
                                  class="w-full bg-white border border-brand-border rounded-[8px] px-[14px] py-[13px] text-[14px] text-brand-dark placeholder-brand-muted focus:outline-none focus:border-brand-purple transition-colors leading-[1.55]"
                                  placeholder="Tulis ringkasan sesi...">{{ old('isi_catatan', $catatanAktif->isi_catatan ?? 'Pengguna mengidentifikasi situasi yang memicu ketegangan dan menyepakati latihan mengenali emosi. Ringkasan fiktif, tanpa detail identitas.') }}</textarea>
                    </div>

                    <!-- Isian Rencana Tindak Lanjut -->
                    <div class="flex flex-col gap-[7px]">
                        <label for="tindak_lanjut" class="text-[13px] font-semibold text-brand-dark leading-[1.55]">
                            Rencana tindak lanjut · wajib
                        </label>
                        <textarea id="tindak_lanjut"
                                  name="tindak_lanjut"
                                  rows="3"
                                  required
                                  class="w-full bg-white border border-brand-border rounded-[8px] px-[14px] py-[13px] text-[14px] text-brand-dark placeholder-brand-muted focus:outline-none focus:border-brand-purple transition-colors leading-[1.55]"
                                  placeholder="Tulis rencana tindak lanjut...">{{ old('tindak_lanjut', $catatanAktif->tindak_lanjut ?? 'Tinjau latihan pada sesi berikutnya. Tawarkan penjadwalan lanjutan sesuai kesiapan pengguna.') }}</textarea>
                    </div>

                    <!-- Pilihan Persetujuan Privasi (Figma Node 6:7097) -->
                    <label class="flex items-start gap-[10px] cursor-pointer select-none">
                        <input type="checkbox"
                               name="persetujuan_privasi"
                               value="1"
                               checked
                               required
                               class="mt-1 w-[18px] h-[18px] text-brand-purple rounded border-brand-border focus:ring-brand-purple">
                        <span class="text-[13px] font-normal text-brand-dark leading-[1.55]">
                            Catatan relevan dengan sesi dan tidak memuat data pribadi yang tidak diperlukan.
                        </span>
                    </label>

                    <!-- Aksi Catatan (Figma Node 6:7101) -->
                    <div class="flex items-center gap-[12px] pt-1">
                        <button type="submit"
                                name="action"
                                value="simpan"
                                class="bg-brand-purple border border-brand-purple text-white h-[48px] px-[22px] rounded-[12px] text-[14px] font-semibold flex items-center justify-center gap-[10px] hover:opacity-95 transition-opacity">
                            <img src="{{ asset('assets/icons/save.svg') }}" alt="" class="w-[17px] h-[17px] brightness-0 invert">
                            <span>Simpan catatan</span>
                        </button>

                        <button type="submit"
                                name="action"
                                value="draft"
                                class="bg-white border border-brand-border text-brand-purple h-[48px] px-[22px] rounded-[12px] text-[14px] font-semibold hover:bg-brand-bg transition-colors">
                            Simpan draf
                        </button>
                    </div>

                </form>

                <p class="text-[12px] font-normal text-brand-muted leading-[1.55]">
                    Disimpan terbatas untuk pendamping yang ditugaskan. Perubahan mencatat waktu dan penulis.
                </p>

            </div>
        </div>

        <!-- PANEL MATERI PSIKOEDUKASI (Figma Node 6:7108) -->
        <div id="materi-psikoedukasi" class="w-full lg:w-[400px] shrink-0 flex flex-col gap-[24px]">
            
            <!-- FORM MATERI (Figma Node 6:7109) -->
            <div class="bg-white border border-brand-border rounded-[20px] p-[24px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-[18px]">
                
                <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.6px] leading-[1.25]">
                    Materi psikoedukasi
                </h2>

                <form action="{{ route('psikolog.materi.simpan') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-[16px]">
                    @csrf

                    <!-- Judul Materi -->
                    <div class="flex flex-col gap-[7px]">
                        <label for="judul_materi" class="text-[13px] font-semibold text-brand-dark leading-[1.55]">
                            Judul materi · wajib
                        </label>
                        <input type="text"
                               id="judul_materi"
                               name="judul_materi"
                               required
                               placeholder="Latihan pernapasan sederhana"
                               value="{{ old('judul_materi') }}"
                               class="w-full h-[48px] bg-white border border-brand-border rounded-[8px] px-[14px] text-[14px] text-brand-dark placeholder-brand-muted focus:outline-none focus:border-brand-purple transition-colors">
                    </div>

                    <!-- Kategori Materi -->
                    <div class="flex flex-col gap-[7px]">
                        <label for="kategori_materi" class="text-[13px] font-semibold text-brand-dark leading-[1.55]">
                            Kategori · wajib
                        </label>
                        <div class="relative">
                            <select id="kategori_materi"
                                    name="kategori_materi"
                                    required
                                    class="w-full h-[48px] bg-white border border-brand-border rounded-[8px] px-[14px] text-[14px] text-brand-dark appearance-none focus:outline-none focus:border-brand-purple transition-colors cursor-pointer">
                                <option value="Pengelolaan stres">Pengelolaan stres</option>
                                <option value="Pengelolaan emosi">Pengelolaan emosi</option>
                                <option value="Relasi sosial">Relasi sosial</option>
                                <option value="Regulasi diri">Regulasi diri</option>
                            </select>
                            <img src="{{ asset('assets/icons/chevron-down.svg') }}"
                                 alt=""
                                 class="w-[16px] h-[16px] absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none opacity-60">
                        </div>
                    </div>

                    <!-- Lampiran Berkas (Figma Node 6:7123) -->
                    <div class="flex flex-col gap-[7px]">
                        <span class="text-[13px] font-semibold text-brand-dark leading-[1.55]">
                            Lampiran · wajib
                        </span>
                        <label for="lampiran_input"
                               class="bg-brand-bg border border-[#b7afbb] border-dashed rounded-[12px] p-[22px] flex flex-col gap-[8px] items-center justify-center cursor-pointer hover:bg-brand-purpleLight/40 transition-colors text-center">
                            <input type="file"
                                   id="lampiran_input"
                                   name="lampiran"
                                   accept=".pdf,.jpg,.jpeg,.png"
                                   class="hidden"
                                   onchange="if(this.files[0]) document.getElementById('file-chosen-text').innerText = this.files[0].name;">
                            <div class="w-[26px] h-[26px]">
                                <img src="{{ asset('assets/icons/upload-cloud.svg') }}" alt="" class="w-full h-full object-contain">
                            </div>
                            <span id="file-chosen-text" class="text-[14px] font-semibold text-brand-purple">
                                Unggah materi
                            </span>
                            <span class="text-[12px] font-normal text-brand-muted">
                                PDF, JPG, PNG · maksimal 10 MB
                            </span>
                        </label>
                    </div>

                    <!-- Status Materi -->
                    <div class="flex flex-col gap-[7px]">
                        <label for="status_materi" class="text-[13px] font-semibold text-brand-dark leading-[1.55]">
                            Status materi · wajib
                        </label>
                        <div class="relative">
                            <select id="status_materi"
                                    name="status_materi"
                                    required
                                    class="w-full h-[48px] bg-white border border-brand-border rounded-[8px] px-[14px] text-[14px] text-brand-dark appearance-none focus:outline-none focus:border-brand-purple transition-colors cursor-pointer">
                                <option value="draft">Draf</option>
                                <option value="terbit">Terbit</option>
                            </select>
                            <img src="{{ asset('assets/icons/chevron-down.svg') }}"
                                 alt=""
                                 class="w-[16px] h-[16px] absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none opacity-60">
                        </div>
                    </div>

                    <!-- Tombol Simpan Materi -->
                    <button type="submit"
                            class="w-full h-[48px] bg-white border border-brand-border text-brand-purple text-[14px] font-semibold rounded-[12px] hover:bg-brand-purpleLight transition-colors flex items-center justify-center mt-1">
                        Simpan materi
                    </button>

                </form>

            </div>

            <!-- MATERI TERSIMPAN (Figma Node 6:7135) -->
            <div class="bg-white border border-brand-border rounded-[20px] p-[24px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-[18px]">
                
                <div class="flex items-center justify-between">
                    <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.6px] leading-[1.25]">
                        Materi tersimpan
                    </h2>
                    <a href="{{ route('psikolog.materi.index') }}" class="text-[12px] font-semibold text-brand-purple hover:underline">
                        Kelola pustaka →
                    </a>
                </div>

                <div class="flex flex-col divide-y divide-brand-border">
                    @forelse($materis as $mat)
                        <a href="{{ route('psikolog.materi.show', $mat->id_materi) }}" class="py-[13px] flex items-center justify-between gap-[18px] hover:bg-brand-bg/60 rounded-lg px-1 transition-colors">
                            <div class="flex flex-col gap-[3px] flex-1 min-w-0">
                                <p class="text-[14px] font-semibold text-brand-dark truncate">
                                    {{ $mat->judul_materi }}
                                </p>
                                <p class="text-[12px] font-normal text-brand-muted truncate">
                                    {{ $mat->kategori_materi }} · {{ $mat->lampiran ? strtoupper(pathinfo($mat->lampiran, PATHINFO_EXTENSION)) . ', Tersedia' : 'Belum ada lampiran' }}
                                </p>
                            </div>
                            <span class="bg-brand-purpleLight text-brand-purple text-[12px] font-medium px-[10px] py-[5px] rounded-[100px] shrink-0">
                                {{ $mat->status_materi === 'terbit' ? 'Terbit' : 'Draf' }}
                            </span>
                        </a>
                    @empty
                        <p class="text-[13px] text-brand-muted py-3">
                            Belum ada materi tersimpan.
                        </p>
                    @endforelse
                </div>

            </div>

        </div>

    </div>

</div>

@endsection
