<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Permintaan Anggota (A19) — AMANKAN</title>

    <!-- Google Font Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS (CDN dengan Konfigurasi Desain AMANKAN) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            purple: '#493653',
                            purpleLight: '#f0eaf3',
                            purpleSoft: '#f8ebed',
                            dark: '#342c38',
                            muted: '#756c78',
                            border: '#e7e0e7',
                            bg: '#faf8f6',
                            green: '#456754',
                            greenLight: '#edf3ef',
                            draft: '#936020',
                            draftLight: '#f8f0e2'
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- Asset CSS Modul Komunitas -->
    <style>
        {!! file_get_contents(resource_path('css/komunitas.css')) !!}
    </style>
</head>
<body class="bg-brand-bg font-sans text-brand-dark antialiased min-h-screen flex">

    <!-- ==========================================
         1. SIDEBAR NAVIGASI ADMIN
    =========================================== -->
    <aside class="sidebar-admin w-[244px] bg-white border-r border-brand-border flex flex-col gap-7 px-5 py-[30px] shrink-0 min-h-screen sticky top-0 self-start">
        
        <!-- Logo AMANKAN -->
        <a href="{{ route('home') }}" class="flex items-center gap-2.5">
            <div class="w-[34px] h-[38px] shrink-0">
                <img src="{{ asset('assets/icons/lambang.svg') }}" alt="Lambang AMANKAN" class="w-full h-full object-contain">
            </div>
            <span class="font-bold text-[22px] tracking-[1.4px] text-brand-purple">AMANKAN</span>
        </a>

        <!-- Label Peran Akun -->
        <div class="flex flex-col gap-1 leading-[1.55]">
            <span class="text-[11px] font-normal text-brand-muted tracking-wider">RUANG ADMIN</span>
            <span class="text-[13px] font-semibold text-brand-dark">Pengelola AMANKAN</span>
        </div>

        <!-- Menu Utama & Submenu Navigasi -->
        <nav class="flex flex-col gap-[3px] flex-1 text-[13px]">
            <a href="#" class="flex items-center gap-2.5 min-h-[42px] px-3 py-1 rounded-[10px] text-brand-muted hover:bg-brand-bg transition-colors">
                <img src="{{ asset('assets/icons/layout-dashboard.svg') }}" class="w-[18px] h-[18px] opacity-70" alt="Ringkasan">
                <span>Ringkasan</span>
            </a>

            <!-- Verifikasi Laporan -->
            <div class="flex flex-col gap-0.5">
                <div class="flex items-center gap-2.5 h-[34px] px-3 text-brand-muted">
                    <img src="{{ asset('assets/icons/clipboard-check.svg') }}" class="w-[18px] h-[18px] opacity-70">
                    <span>Verifikasi laporan</span>
                </div>
                <a href="#" class="pl-10 pr-2 py-1 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-bg">Daftar laporan</a>
                <a href="#" class="pl-10 pr-2 py-1 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-bg">Pengaturan pertanyaan</a>
            </div>

            <!-- Manajemen Program -->
            <div class="flex flex-col mt-1">
                <a href="{{ route('admin.program.index') }}" class="flex items-center gap-2.5 min-h-[38px] px-3 rounded-[10px] text-brand-muted hover:bg-brand-bg transition-colors">
                    <img src="{{ asset('assets/icons/sprout.svg') }}" class="w-[18px] h-[18px] opacity-70" alt="Program">
                    <span>Manajemen program</span>
                </a>
                <a href="#" class="pl-10 pr-2 py-1 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-bg">Daftar program</a>
                <a href="#" class="pl-10 pr-2 py-1 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-bg">Tambah Program</a>
            </div>

            <!-- Peserta -->
            <div class="flex flex-col gap-0.5 mt-1">
                <div class="flex items-center gap-2.5 h-[34px] px-3 text-brand-muted">
                    <img src="{{ asset('assets/icons/users.svg') }}" class="w-[18px] h-[18px] opacity-70">
                    <span>Peserta</span>
                </div>
                <a href="#" class="pl-10 pr-2 py-1 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-bg">Daftar peserta</a>
                <a href="#" class="pl-10 pr-2 py-1 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-bg">Detail & keputusan</a>
                <a href="#" class="pl-10 pr-2 py-1 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-bg">Kehadiran</a>
            </div>

            <!-- Jadwal Konsultasi -->
            <div class="flex items-center gap-2.5 h-[34px] px-3 text-brand-muted hover:bg-brand-bg rounded-lg">
                <img src="{{ asset('assets/icons/calendar-days.svg') }}" class="w-[18px] h-[18px] opacity-70">
                <span>Jadwal konsultasi</span>
            </div>

            <!-- Layanan Bantuan -->
            <div class="flex items-center gap-2.5 h-[34px] px-3 text-brand-muted hover:bg-brand-bg rounded-lg">
                <img src="{{ asset('assets/icons/phone.svg') }}" class="w-[18px] h-[18px] opacity-70">
                <span>Layanan bantuan</span>
            </div>

            <!-- Artikel -->
            <div class="flex items-center gap-2.5 h-[34px] px-3 text-brand-muted hover:bg-brand-bg rounded-lg">
                <img src="{{ asset('assets/icons/book-open.svg') }}" class="w-[18px] h-[18px] opacity-70">
                <span>Artikel</span>
            </div>

            <!-- Komunitas (Aktif) -->
            <div class="flex flex-col mt-1">
                <a href="{{ route('adminkomunitas.index') }}" class=" flex items-center gap-2.5 min-h-[42px] px-3 py-1 rounded-[10px] text-brand-purple font-semibold">
                    <img src="{{ asset('assets/icons/heart-handshake.svg') }}" class="w-[18px] h-[18px]" alt="Komunitas">
                    <span>Komunitas</span>
                </a>
               <a href="{{ route('adminkomunitas.index') }}" class="pl-10 pr-2 py-1.5 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-purpleLight hover:text-brand-purple transition-colors">
                    Daftar Komunitas
                </a>
                
                <a href="{{ route('adminkomunitas.create') }}" class="pl-10 pr-2 py-1.5 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-purpleLight hover:text-brand-purple transition-colors">
                    Tambah Komunitas
                </a>

                <a href="{{ route('adminkomunitas.permintaan', $komunitas->id_komunitas ?? 1) }}" class="bg-brand-purpleLight pl-10 pr-2 py-1.5 rounded-[10px] text-[11px] font-semibold text-brand-purple">
                    Permintaan anggota
                </a>
            </div>

            <!-- Pengaduan -->
            <div class="flex flex-col mt-1">
                <div class="flex items-center gap-2.5 min-h-[38px] px-3 text-brand-muted">
                    <img src="{{ asset('assets/icons/message-square-warning.svg') }}" class="w-[18px] h-[18px] opacity-70" alt="Pengaduan">
                    <span>Pengaduan</span>
                </div>
            </div>

            <!-- Profil -->
            <a href="#" class="flex items-center gap-2.5 min-h-[42px] px-3 py-1 mt-1 rounded-[10px] text-brand-muted hover:bg-brand-bg transition-colors">
                <img src="{{ asset('assets/icons/user-round.svg') }}" class="w-[18px] h-[18px] opacity-70" alt="Profil">
                <span>Profil</span>
            </a>
        </nav>

        <!-- Banner Pengingat Privasi -->
        <div class="bg-brand-greenLight flex flex-col gap-2.5 p-4 rounded-[12px] text-left">
            <img src="{{ asset('assets/icons/perlindungan-privasi.svg') }}" class="w-5 h-5" alt="Privasi">
            <p class="font-semibold text-[12px] text-brand-dark leading-[1.55]">
                Ruangmu, kendalimu.
            </p>
            <p class="font-normal text-[12px] text-brand-muted leading-[1.55]">
                Identitas anonim dilindungi. Catatan klinis dan jurnal tidak tersedia.
            </p>
        </div>

        <!-- Keluar Cepat -->
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-[13px] text-brand-dark hover:text-brand-purple transition-colors pt-2">
            <img src="{{ asset('assets/icons/log-out.svg') }}" class="w-[18px] h-[18px]" alt="Keluar">
            <span>Keluar cepat ↗</span>
        </a>
    </aside>

    <!-- ==========================================
         2. AREA KERJA KONTEN UTAMA
    =========================================== -->
    <main class="flex-1 flex flex-col min-w-0">

        <!-- Bilah Akun Atas (Header Bar) -->
        <header class="bg-white border-b border-brand-border h-[84px] px-9 flex items-center justify-between shrink-0">
            <p class="text-[13px] text-brand-muted">
                Langkah kecil, dukungan berarti.
            </p>

            <div class="flex items-center gap-4">
                <button class="w-5 h-5 flex items-center justify-center text-brand-muted hover:text-brand-dark">
                    <img src="{{ asset('assets/icons/notifikasi.svg') }}" class="w-4 h-4 object-contain">
                </button>

                <div class="w-px h-6 bg-brand-border"></div>

                <div class="flex items-center gap-2.5 cursor-pointer">
                    <div class="w-[34px] h-[34px] rounded-full bg-brand-purpleSoft flex items-center justify-center text-brand-purple font-semibold text-[12px]">
                        AD
                    </div>
                    <span class="text-[13px] font-semibold text-brand-dark">Admin</span>
                    <img src="{{ asset('assets/icons/chevron-down.svg') }}" class="w-[15px] h-[15px] opacity-70" alt="Dropdown">
                </div>
            </div>
        </header>

        <!-- Konten Halaman Permintaan Anggota (A19) -->
        <div class="p-9 flex flex-col gap-[26px]">

            <!-- Pengantar Halaman -->
            <div class="flex flex-col gap-1.5">
                <span class="text-[12px] text-brand-muted">Admin / Komunitas / A19</span>
                <h1 class="text-[30px] font-semibold text-brand-purple tracking-[-0.6px] leading-[1.25]">
                    Permintaan anggota
                </h1>
                <p class="text-[14px] text-brand-muted leading-[1.55]">
                    {{ $komunitas->nama_komunitas ?? 'Ruang Tumbuh Bandung' }} · {{ isset($permintaan) && count($permintaan) > 0 ? count($permintaan) : 3 }} permintaan menunggu · 24 dari 30 tempat terisi.
                </p>
            </div>

            <!-- Informasi Pendamping (Tinjau Minat, Bukan Identitas) -->
            <div class="bg-brand-greenLight p-[18px] rounded-[12px] flex items-start gap-3">
                <div class="w-[22px] h-[22px] shrink-0 mt-0.5">
                    <img src="{{ asset('assets/icons/info-shield.svg') }}" class="w-full h-full" alt="Info">
                </div>
                <div class="flex flex-col gap-1 leading-[1.55]">
                    <h4 class="text-[14px] font-semibold text-brand-dark">
                        Tinjau minat, bukan identitas
                    </h4>
                    <p class="text-[13px] text-brand-muted">
                        Hanya alias, minat, dan tanggal pengajuan ditampilkan. Anggota tidak memuat nomor telepon, email, atau kontak publik.
                    </p>
                </div>
            </div>

            <!-- Panel Antrean Keanggotaan -->
            <div class="bg-white border border-brand-border rounded-[20px] p-6 shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">
                <h3 class="text-[19px] font-semibold text-brand-purple tracking-[-0.5px]">
                    Antrean keanggotaan
                </h3>

                <!-- Bilah Pencarian & Filter -->
                <div class="flex flex-col md:flex-row items-center gap-3 w-full">
                    <div class="relative flex-1 w-full">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <img src="{{ asset('assets/icons/search.svg') }}" class="w-[17px] h-[17px] opacity-60" alt="Cari">
                        </div>
                        <input
                            type="text"
                            id="searchPermintaanInput"
                            placeholder="Cari alias anggota"
                            class="input-control w-full pl-10 h-[44px]"
                        >
                    </div>

                    <!-- Filter Status -->
                    <div class="relative w-full md:w-auto">
                        <select id="filterStatusPermintaan" class="input-control h-[44px] pr-8 appearance-none cursor-pointer">
                            <option value="menunggu" selected>Menunggu</option>
                            <option value="semua">Semua status</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <img src="{{ asset('assets/icons/chevron-down.svg') }}" class="w-3.5 h-3.5 opacity-60" alt="">
                        </div>
                    </div>

                    <!-- Filter Periode -->
                    <div class="relative w-full md:w-auto">
                        <select id="filterPeriode" class="input-control h-[44px] pr-8 appearance-none cursor-pointer">
                            <option value="2026-11">November 2026</option>
                            <option value="all">Semua periode</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <img src="{{ asset('assets/icons/chevron-down.svg') }}" class="w-3.5 h-3.5 opacity-60" alt="">
                        </div>
                    </div>
                </div>

                <!-- Tabel Data Permintaan -->
                <div class="overflow-x-auto w-full">
                    <table class="table-komunitas">
                        <thead>
                            <tr>
                                <th class="w-[125px]">Alias</th>
                                <th class="w-[240px]">Minat</th>
                                <th class="w-[170px]">Diajukan</th>
                                <th class="w-[120px]">Status</th>
                                <th class="w-[260px]">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="permintaanTableBody">
                            @if(isset($permintaan) && count($permintaan) > 0)
                                @foreach($permintaan as $item)
                                    @php
                                        $aliasCode = 'K-00' . ($item->id_keanggotaan ?? '31');
                                    @endphp
                                    <tr 
                                        class="permintaan-selectable-row cursor-pointer transition-colors"
                                        data-permintaan-row
                                        data-id="{{ $item->id_keanggotaan }}"
                                        data-alias="{{ $aliasCode }}"
                                        data-minat="Relasi & emosi"
                                        data-pernyataan="Ingin belajar mengenali emosi dan mengikuti diskusi sebaya."
                                    >
                                        <td>
                                            <span class="font-semibold text-brand-dark text-[13px]">{{ $aliasCode }}</span>
                                        </td>
                                        <td class="text-brand-dark text-[13px]">Relasi & emosi</td>
                                        <td class="text-brand-dark text-[13px]">Hari ini · 08.00</td>
                                        <td>
                                            <span class="badge-status draf">Menunggu</span>
                                        </td>
                                        <td>
                                            <div class="flex items-center gap-3">
                                                <button 
                                                    type="button" 
                                                    class="btn-terima-anggota font-semibold text-brand-purple hover:underline text-[13px]"
                                                    data-id="{{ $item->id_keanggotaan }}"
                                                    data-alias="{{ $aliasCode }}"
                                                    data-komunitas="{{ $komunitas->nama_komunitas ?? 'Ruang Tumbuh Bandung' }}"
                                                >
                                                    Terima
                                                </button>
                                                <span class="text-brand-border">·</span>
                                                <button type="button" class="btn-tolak-anggota font-semibold text-[#9b4658] hover:underline text-[13px]">
                                                    Tolak
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <!-- 3 Data Antrean Prototype Sesuai Desain Figma -->
                                <tr 
                                    class="permintaan-selectable-row cursor-pointer transition-colors bg-brand-purpleLight/40"
                                    data-permintaan-row
                                    data-id="1"
                                    data-alias="K-0031"
                                    data-minat="Relasi & emosi"
                                    data-pernyataan="Ingin belajar mengenali emosi dan mengikuti diskusi sebaya. Pernyataan singkat fiktif, tanpa data pribadi."
                                >
                                    <td>
                                        <span class="font-semibold text-brand-dark text-[13px]">K-0031</span>
                                    </td>
                                    <td class="text-brand-dark text-[13px]">Relasi & emosi</td>
                                    <td class="text-brand-dark text-[13px]">2 Nov · 07.30</td>
                                    <td>
                                        <span class="badge-status draf">Menunggu</span>
                                    </td>
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <button 
                                                type="button" 
                                                class="btn-terima-anggota font-semibold text-brand-purple hover:underline text-[13px]"
                                                data-id="1"
                                                data-alias="K-0031"
                                                data-komunitas="{{ $komunitas->nama_komunitas ?? 'Ruang Tumbuh Bandung' }}"
                                            >
                                                Terima
                                            </button>
                                            <span class="text-brand-border">·</span>
                                            <button type="button" class="btn-tolak-anggota font-semibold text-[#9b4658] hover:underline text-[13px]">
                                                Tolak
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                                <tr 
                                    class="permintaan-selectable-row cursor-pointer transition-colors"
                                    data-permintaan-row
                                    data-id="2"
                                    data-alias="K-0032"
                                    data-minat="Dukungan sebaya"
                                    data-pernyataan="Mencari ruang aman untuk mendengarkan pengalaman sesama perempuan dan saling menguatkan."
                                >
                                    <td>
                                        <span class="font-semibold text-brand-dark text-[13px]">K-0032</span>
                                    </td>
                                    <td class="text-brand-dark text-[13px]">Dukungan sebaya</td>
                                    <td class="text-brand-dark text-[13px]">2 Nov · 07.50</td>
                                    <td>
                                        <span class="badge-status draf">Menunggu</span>
                                    </td>
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <button 
                                                type="button" 
                                                class="btn-terima-anggota font-semibold text-brand-purple hover:underline text-[13px]"
                                                data-id="2"
                                                data-alias="K-0032"
                                                data-komunitas="{{ $komunitas->nama_komunitas ?? 'Ruang Tumbuh Bandung' }}"
                                            >
                                                Terima
                                            </button>
                                            <span class="text-brand-border">·</span>
                                            <button type="button" class="btn-tolak-anggota font-semibold text-[#9b4658] hover:underline text-[13px]">
                                                Tolak
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                                <tr 
                                    class="permintaan-selectable-row cursor-pointer transition-colors"
                                    data-permintaan-row
                                    data-id="3"
                                    data-alias="K-0033"
                                    data-minat="Batas sehat"
                                    data-pernyataan="Ingin memahami cara membangun komunikasi yang sehat dalam lingkup pertemanan dan keluarga."
                                >
                                    <td>
                                        <span class="font-semibold text-brand-dark text-[13px]">K-0033</span>
                                    </td>
                                    <td class="text-brand-dark text-[13px]">Batas sehat</td>
                                    <td class="text-brand-dark text-[13px]">2 Nov · 08.20</td>
                                    <td>
                                        <span class="badge-status draf">Menunggu</span>
                                    </td>
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <button 
                                                type="button" 
                                                class="btn-terima-anggota font-semibold text-brand-purple hover:underline text-[13px]"
                                                data-id="3"
                                                data-alias="K-0033"
                                                data-komunitas="{{ $komunitas->nama_komunitas ?? 'Ruang Tumbuh Bandung' }}"
                                            >
                                                Terima
                                            </button>
                                            <span class="text-brand-border">·</span>
                                            <button type="button" class="btn-tolak-anggota font-semibold text-[#9b4658] hover:underline text-[13px]">
                                                Tolak
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                <p id="permintaanCounterText" class="text-[13px] text-brand-muted leading-[1.55]">
                    3 dari 3 permintaan · Alias komunitas tidak ditautkan ke alias laporan atau konsultasi.
                </p>
            </div>

            <!-- Panel Bawah: Tinjauan Permintaan & Alasan Penolakan (2 Kolom) -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">

                <!-- Panel Kiri: Tinjauan Permintaan -->
                <div class="bg-white border border-brand-border rounded-[20px] p-6 shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">
                    <h3 id="tinjauAliasTitle" class="text-[19px] font-semibold text-brand-purple tracking-[-0.5px]">
                        Tinjauan permintaan · K-0031
                    </h3>

                    <div class="flex flex-col gap-1 leading-[1.55]">
                        <span class="text-[12px] text-brand-muted">Komunitas tujuan</span>
                        <span class="text-[14px] font-semibold text-brand-dark">
                            {{ $komunitas->nama_komunitas ?? 'Ruang Tumbuh Bandung' }}
                        </span>
                    </div>

                    <div class="flex flex-col gap-1 leading-[1.55]">
                        <span class="text-[12px] text-brand-muted">Minat yang dipilih</span>
                        <span id="tinjauMinatValue" class="text-[14px] font-semibold text-brand-dark">
                            Relasi & emosi
                        </span>
                    </div>

                    <p id="tinjauPernyataanValue" class="text-[13px] text-brand-dark leading-[1.55]">
                        Ingin belajar mengenali emosi dan mengikuti diskusi sebaya. Pernyataan singkat fiktif, tanpa data pribadi.
                    </p>

                    <div class="flex flex-wrap gap-2.5 pt-2">
                        <button 
                            type="button" 
                            id="btnTinjauTerima" 
                            class="btn-terima-anggota btn-primary"
                            data-id="1"
                            data-alias="K-0031"
                            data-komunitas="{{ $komunitas->nama_komunitas ?? 'Ruang Tumbuh Bandung' }}"
                        >
                            Terima anggota
                        </button>
                        <button type="button" id="btnTinjauTolak" class="btn-reject">
                            Tolak dengan alasan
                        </button>
                    </div>

                    <p class="text-[13px] text-brand-muted leading-[1.55] pt-1 border-t border-brand-border/60">
                        Keputusan belum dikirim. Status saat ini tetap Menunggu.
                    </p>
                </div>

                <!-- Panel Kanan: Alasan Jika Ditolak / Ditunda -->
                <div class="bg-white border border-brand-border rounded-[20px] p-6 shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">
                    <h3 class="text-[19px] font-semibold text-brand-purple tracking-[-0.5px]">
                        Alasan jika ditolak / ditunda
                    </h3>

                    <div class="flex flex-col gap-1.5">
                        <label for="alasanTolakInput" class="text-[13px] font-semibold text-brand-dark">
                            Alasan untuk pemohon <span class="text-brand-muted font-normal">· wajib jika menolak</span>
                        </label>
                        <textarea
                            id="alasanTolakInput"
                            rows="3"
                            placeholder="Pilih alasan yang jelas dan tidak menghakimi"
                            class="input-control w-full p-3.5 leading-[1.55]"
                        ></textarea>
                        <p class="text-[12px] text-brand-muted leading-tight">
                            Jangan mendasarkan penolakan pada cerita sensitif atau meminta identitas asli.
                        </p>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="pilihanDukungan" class="text-[13px] font-semibold text-brand-dark">
                            Pilihan dukungan lain
                        </label>
                        <div class="relative">
                            <select id="pilihanDukungan" class="input-control w-full min-h-[48px] pr-8 appearance-none cursor-pointer">
                                <option value="agenda">Tawarkan agenda komunitas berikutnya</option>
                                <option value="edukasi">Arahkan ke materi artikel edukasi</option>
                                <option value="antrean">Tawarkan antrean daftar tunggu sesi baru</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none">
                                <img src="{{ asset('assets/icons/chevron-down.svg') }}" class="w-4 h-4 opacity-60" alt="">
                            </div>
                        </div>
                    </div>

                    <p class="text-[13px] text-brand-muted leading-[1.55] pt-1 border-t border-brand-border/60">
                        Notifikasi hanya menyebut adanya pembaruan keanggotaan.
                    </p>
                </div>

            </div>

        </div>

        <!-- ==========================================
             3. MODAL KONFIRMASI TERIMA ANGGOTA
        =========================================== -->
        <div id="modalKonfirmasiAnggota" class="modal-backdrop">
            <div class="modal-dialog flex flex-col gap-4">
                
                <!-- Judul Dialog -->
                <div class="flex items-center gap-3">
                    <div class="w-6 h-6 shrink-0">
                        <img src="{{ asset('assets/icons/shield-check.svg') }}" class="w-full h-full" alt="Shield">
                    </div>
                    <h3 id="modalConfirmTitle" class="flex-1 text-[19px] font-semibold text-brand-purple tracking-[-0.5px]">
                        Terima K-0031 sebagai anggota?
                    </h3>
                    <button type="button" class="btn-close-modal p-1 hover:opacity-70 transition-opacity">
                        <img src="{{ asset('assets/icons/x.svg') }}" class="w-4 h-4" alt="Tutup">
                    </button>
                </div>

                <p class="text-[13px] text-brand-dark leading-[1.55]">
                    Alias <span id="modalConfirmAlias" class="font-semibold text-brand-purple">K-0031</span> akan bergabung ke {{ $komunitas->nama_komunitas ?? 'Ruang Tumbuh Bandung' }}. Kapasitas menjadi 25 dari 30 anggota. Tidak ada kontak pribadi yang dibagikan.
                </p>

                <!-- Box Notifikasi Pemohon -->
                <div class="bg-brand-bg border border-brand-border rounded-[12px] p-3.5 flex flex-col gap-1">
                    <span class="text-[12px] text-brand-muted">Notifikasi kepada pemohon</span>
                    <span class="text-[14px] font-semibold text-brand-dark">
                        Status keanggotaanmu telah diperbarui. Lihat di platform.
                    </span>
                </div>

                <!-- Tombol Keputusan -->
                <form id="modalConfirmForm" method="POST" action="#" class="flex items-center justify-end gap-2.5 pt-2">
                    @csrf
                    @method('PATCH')
                    <button type="button" class="btn-close-modal btn-secondary">
                        Batal
                    </button>
                    <button type="submit" class="btn-primary">
                        Ya, terima anggota
                    </button>
                </form>

            </div>
        </div>

        <!-- Kaki Aplikasi (Footer) -->
        <footer class="mt-auto px-9 py-[22px] flex items-center justify-between text-[11px] text-brand-muted">
            <span>© 2026 AMANKAN · Bertumbuh dengan dukungan</span>
            <span>Privasi · Pusat bantuan</span>
        </footer>

    </main>

    <!-- Asset Script JS Interaktif Modul Komunitas -->
    <script>
        {!! file_get_contents(resource_path('js/komunitas.js')) !!}
    </script>
</body>
</html>
