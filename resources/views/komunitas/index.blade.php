<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Komunitas (A17) — AMANKAN</title>

    <!-- Google Font Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS (CDN dengan Konfigurasi Token Desain AMANKAN) -->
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
            <!-- Ringkasan -->
            <a href="#" class="flex items-center gap-2.5 min-h-[42px] px-3 py-1 rounded-[10px] text-brand-muted hover:bg-brand-bg hover:text-brand-dark transition-colors">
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

            <div class="flex items-center gap-2.5 h-[34px] px-3 text-brand-muted hover:bg-brand-bg rounded-lg">
                <img src="{{ asset('assets/icons/calendar-days.svg') }}" class="w-[18px] h-[18px] opacity-70">
                <span>Jadwal konsultasi</span>
            </div>

            <div class="flex items-center gap-2.5 h-[34px] px-3 text-brand-muted hover:bg-brand-bg rounded-lg">
                <img src="{{ asset('assets/icons/phone.svg') }}" class="w-[18px] h-[18px] opacity-70">
                <span>Layanan bantuan</span>
            </div>

            <div class="flex items-center gap-2.5 h-[34px] px-3 text-brand-muted hover:bg-brand-bg rounded-lg">
                <img src="{{ asset('assets/icons/book-open.svg') }}" class="w-[18px] h-[18px] opacity-70">
                <span>Artikel</span>
            </div>

            <div class="flex flex-col mt-1">
                <a href="{{ url('/admin/komunitas') }}" class="flex items-center gap-2.5 min-h-[42px] px-3 py-1 rounded-[10px] text-brand-purple font-semibold">
                    <img src="{{ asset('assets/icons/heart-handshake.svg') }}" class="w-[18px] h-[18px]" alt="Komunitas">
                    <span>Komunitas</span>
                </a>
               <a href="{{ route('adminkomunitas.index') }}" class="bg-brand-purpleLight pl-10 pr-2 py-1.5 rounded-[10px] text-[11px] font-semibold text-brand-purple">
                    Daftar Komunitas
                </a>
                <a href="{{ route('adminkomunitas.create') }}" class="pl-10 pr-2 py-1.5 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-purpleLight hover:text-brand-purple transition-colors">
                    Tambah Komunitas
                </a>
            </div>

            <div class="flex items-center gap-2.5 h-[34px] px-3 text-brand-muted hover:bg-brand-bg rounded-lg">
                <img src="{{ asset('assets/icons/message-square-warning.svg') }}" class="w-[18px] h-[18px] opacity-70">
                <span>Pengaduan</span>
            </div>

            <div class="flex items-center gap-2.5 h-[34px] px-3 text-brand-muted hover:bg-brand-bg rounded-lg">
                <img src="{{ asset('assets/icons/user-round.svg') }}" class="w-[18px] h-[18px] opacity-70">
                <span>Profil</span>
            </div>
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

            <div class="flex items-center gap-[18px]">
                <div class="bg-brand-purpleLight px-2.5 py-1 rounded-full">
                    <span class="text-[12px] text-brand-purple font-normal">Data contoh</span>
                </div>

                <button type="button" class="relative text-brand-muted hover:text-brand-dark" aria-label="Notifikasi">
                    <img src="{{ asset('assets/icons/notifikasi.svg') }}" class="w-5 h-5" alt="Notifikasi">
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

        <!-- Konten Halaman Komunitas -->
        <div class="p-9 flex flex-col gap-[26px]">

            <!-- Pengantar Halaman -->
            <div class="flex flex-col gap-1.5">
                <span class="text-[12px] text-brand-muted">Admin / Komunitas / A17</span>
                <h1 class="text-[30px] font-semibold text-brand-purple tracking-[-0.6px] leading-[1.25]">
                    Komunitas
                </h1>
                <p class="text-[14px] text-brand-muted leading-[1.55]">
                    Kelola ruang dukungan bersama, tanpa membuka identitas atau kontak anggota.
                </p>
            </div>

            <!-- Informasi Pendamping (Privasi Terjaga) -->
            <div class="bg-brand-greenLight p-[18px] rounded-[12px] flex items-start gap-3">
                <div class="w-[22px] h-[22px] shrink-0 mt-0.5">
                    <img src="{{ asset('assets/icons/info-shield.svg') }}" class="w-full h-full" alt="Info">
                </div>
                <div class="flex flex-col gap-1 leading-[1.55]">
                    <h4 class="text-[14px] font-semibold text-brand-dark">
                        Privasi anggota tetap terjaga
                    </h4>
                    <p class="text-[13px] text-brand-muted">
                        Daftar anggota hanya menggunakan alias. Koordinasi melalui platform; nomor telepon, email, dan identitas asli tidak ditampilkan.
                    </p>
                </div>
            </div>

            <!-- Kartu Metrik Ringkasan (3 Panel Metrik) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Metrik 1 -->
                <div class="bg-white border border-brand-border rounded-[20px] p-6 shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] card-hover flex flex-col gap-4">
                    <h3 class="text-[19px] font-semibold text-brand-purple tracking-[-0.5px]">
                        Komunitas aktif
                    </h3>
                    <div class="flex flex-col gap-1 leading-[1.55]">
                        <span class="text-[12px] text-brand-muted">November 2026</span>
                        <span class="text-[14px] font-semibold text-brand-dark">
                            {{ isset($komunitas) && count($komunitas) > 0 ? $komunitas->where('status_komunitas', 'aktif')->count() : 3 }} ruang dukungan
                        </span>
                    </div>
                </div>

                <!-- Metrik 2 -->
                <div class="bg-white border border-brand-border rounded-[20px] p-6 shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] card-hover flex flex-col gap-4">
                    <h3 class="text-[19px] font-semibold text-brand-purple tracking-[-0.5px]">
                        Permintaan menunggu
                    </h3>
                    <div class="flex flex-col gap-1 leading-[1.55]">
                        <span class="text-[12px] text-brand-muted">Ruang Tumbuh Bandung</span>
                        <span class="text-[14px] font-semibold text-brand-dark">
                            3 permintaan anggota
                        </span>
                    </div>
                </div>

                <!-- Metrik 3 -->
                <div class="bg-white border border-brand-border rounded-[20px] p-6 shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] card-hover flex flex-col gap-4">
                    <h3 class="text-[19px] font-semibold text-brand-purple tracking-[-0.5px]">
                        Keanggotaan
                    </h3>
                    <div class="flex flex-col gap-1 leading-[1.55]">
                        <span class="text-[12px] text-brand-muted">Seluruh komunitas contoh</span>
                        <span class="text-[14px] font-semibold text-brand-dark">
                            64 anggota aktif
                        </span>
                    </div>
                </div>
            </div>

            <!-- Panel Utama: Tabel Daftar Komunitas -->
            <div class="bg-white border border-brand-border rounded-[20px] p-6 shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">
                
                <h3 class="text-[19px] font-semibold text-brand-purple tracking-[-0.5px]">
                    Daftar komunitas
                </h3>

                <!-- Aksi Halaman (Tambah & Ekspor) -->
                <div class="flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('adminkomunitas.create') }}" class="btn-primary">
                        + Tambah komunitas
                    </a>
                    <button type="button" id="btnExportKomunitas" class="btn-secondary">
                        Ekspor ringkasan agregat
                    </button>
                </div>

                <!-- Bilah Pencarian & Filter -->
                <div class="flex flex-col md:flex-row items-center gap-3 w-full">
                    <!-- Input Search -->
                    <div class="relative flex-1 w-full">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <img src="{{ asset('assets/icons/search.svg') }}" class="w-[17px] h-[17px] opacity-60" alt="Cari">
                        </div>
                        <input
                            type="text"
                            id="searchKomunitasInput"
                            placeholder="Cari nama komunitas atau wilayah"
                            class="input-control w-full pl-10 h-[44px]"
                        >
                    </div>

                    <!-- Filter Wilayah -->
                    <div class="relative w-full md:w-auto">
                        <select id="filterWilayah" class="input-control h-[44px] pr-8 appearance-none cursor-pointer">
                            <option value="all">Semua wilayah</option>
                            <option value="Bandung">Bandung</option>
                            <option value="Cimahi">Cimahi</option>
                            <option value="Garut">Garut</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <img src="{{ asset('assets/icons/chevron-down.svg') }}" class="w-3.5 h-3.5 opacity-60" alt="">
                        </div>
                    </div>

                    <!-- Filter Status -->
                    <div class="relative w-full md:w-auto">
                        <select id="filterStatus" class="input-control h-[44px] pr-8 appearance-none cursor-pointer">
                            <option value="all">Semua status</option>
                            <option value="aktif">Aktif</option>
                            <option value="draf">Draf / Nonaktif</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <img src="{{ asset('assets/icons/chevron-down.svg') }}" class="w-3.5 h-3.5 opacity-60" alt="">
                        </div>
                    </div>
                </div>

                <!-- Tabel Komunitas -->
                <div class="overflow-x-auto w-full">
                    <table class="table-komunitas">
                        <thead>
                            <tr>
                                <th class="w-[245px]">Nama / minat</th>
                                <th class="w-[125px]">Wilayah</th>
                                <th class="w-[82px]">Anggota</th>
                                <th class="w-[100px]">Permintaan</th>
                                <th class="w-[100px]">Status</th>
                                <th class="w-[280px]">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="komunitasTableBody">
                            @if(isset($komunitas) && count($komunitas) > 0)
                                @foreach($komunitas as $item)
                                    @php
                                        $anggotaCount = $item->keanggotaan ? $item->keanggotaan->where('status_keanggotaan', 'aktif')->count() : 20;
                                        $permintaanCount = $item->keanggotaan ? $item->keanggotaan->where('status_keanggotaan', 'menunggu')->count() : 0;
                                        $isAktif = strtolower($item->status_komunitas) === 'aktif';
                                    @endphp
                                    <tr 
                                        class="komunitas-selectable-row cursor-pointer transition-colors"
                                        data-komunitas-row
                                        data-id="{{ $item->id_komunitas }}"
                                        data-nama="{{ $item->nama_komunitas }}"
                                        data-nama-display="{{ $item->nama_komunitas }}"
                                        data-wilayah="{{ $item->wilayah }}"
                                        data-wilayah-display="{{ $item->wilayah }}"
                                        data-status="{{ $item->status_komunitas }}"
                                        data-deskripsi="{{ $item->deskripsi ?? 'Komunitas dukungan sebaya terarah.' }}"
                                        data-permintaan-count="{{ $permintaanCount }}"
                                    >
                                        <td>
                                            <div class="font-semibold text-brand-dark text-[13px] leading-[1.6]">
                                                <div>{{ $item->nama_komunitas }}</div>
                                                <div class="font-normal text-brand-muted text-[12px]">{{ Str::limit($item->deskripsi, 30) ?: 'Relasi & emosi' }}</div>
                                            </div>
                                        </td>
                                        <td class="text-brand-dark text-[13px]">{{ $item->wilayah }}</td>
                                        <td class="text-brand-dark text-[13px]">{{ $anggotaCount }} / 30</td>
                                        <td class="text-brand-dark text-[13px]">
                                            {{ $permintaanCount > 0 ? "{$permintaanCount} menunggu" : '0' }}
                                        </td>
                                        <td>
                                            <span class="badge-status {{ $isAktif ? 'aktif' : 'draf' }}">
                                                {{ ucfirst($item->status_komunitas) }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="flex items-center gap-2">
                                                <a href="{{ route('adminkomunitas.edit', $item->id_komunitas) }}" class="font-semibold text-brand-purple hover:underline text-[13px]">
                                                    Edit
                                                </a>
                                                <span class="text-brand-border">·</span>
                                                <a href="{{ route('adminkomunitas.anggota', $item->id_komunitas) }}" class="font-semibold text-brand-purple hover:underline text-[13px]">
                                                    Kelola anggota →
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <!-- Default High-Fidelity Figma Data (4 Komunitas Sesuai Figma Prototype) -->
                                <tr 
                                    class="komunitas-selectable-row cursor-pointer transition-colors bg-brand-purpleLight/30"
                                    data-komunitas-row
                                    data-id="1"
                                    data-nama="Ruang Tumbuh Bandung"
                                    data-nama-display="Ruang Tumbuh Bandung"
                                    data-wilayah="Bandung"
                                    data-wilayah-display="Bandung"
                                    data-status="aktif"
                                    data-deskripsi="Diskusi terarah tentang mengenali emosi dan membangun dukungan sebaya. Tidak menggantikan konsultasi individual."
                                    data-permintaan-count="3"
                                >
                                    <td>
                                        <div class="font-semibold text-brand-dark text-[13px] leading-[1.6]">
                                            <div>Ruang Tumbuh Bandung</div>
                                            <div class="font-normal text-brand-muted text-[12px]">Relasi & emosi</div>
                                        </div>
                                    </td>
                                    <td class="text-brand-dark text-[13px]">Bandung</td>
                                    <td class="text-brand-dark text-[13px]">24 / 30</td>
                                    <td class="text-brand-dark text-[13px]">3 menunggu</td>
                                    <td>
                                        <span class="badge-status aktif">Aktif</span>
                                    </td>
                                    <td>
                                        <span class="font-semibold text-brand-purple text-[13px] hover:underline">
                                            Edit · Kelola anggota →
                                        </span>
                                    </td>
                                </tr>

                                <tr 
                                    class="komunitas-selectable-row cursor-pointer transition-colors"
                                    data-komunitas-row
                                    data-id="2"
                                    data-nama="Sahabat Pulih Cimahi"
                                    data-nama-display="Sahabat Pulih Cimahi"
                                    data-wilayah="Cimahi"
                                    data-wilayah-display="Cimahi"
                                    data-status="aktif"
                                    data-deskripsi="Wadah pemulihan bersama, sesi berbagi pengalaman aman dan terpandu."
                                    data-permintaan-count="0"
                                >
                                    <td>
                                        <div class="font-semibold text-brand-dark text-[13px] leading-[1.6]">
                                            <div>Sahabat Pulih Cimahi</div>
                                            <div class="font-normal text-brand-muted text-[12px]">Dukungan sebaya</div>
                                        </div>
                                    </td>
                                    <td class="text-brand-dark text-[13px]">Cimahi</td>
                                    <td class="text-brand-dark text-[13px]">18 / 25</td>
                                    <td class="text-brand-dark text-[13px]">0</td>
                                    <td>
                                        <span class="badge-status aktif">Aktif</span>
                                    </td>
                                    <td>
                                        <span class="font-semibold text-brand-purple text-[13px] hover:underline">
                                            Edit · Kelola anggota →
                                        </span>
                                    </td>
                                </tr>

                                <tr 
                                    class="komunitas-selectable-row cursor-pointer transition-colors"
                                    data-komunitas-row
                                    data-id="3"
                                    data-nama="Langkah Kecil Garut"
                                    data-nama-display="Langkah Kecil Garut"
                                    data-wilayah="Garut"
                                    data-wilayah-display="Garut"
                                    data-status="aktif"
                                    data-deskripsi="Pemberdayaan perempuan berbasis kemandirian ekonomi dan keahlian lokal."
                                    data-permintaan-count="0"
                                >
                                    <td>
                                        <div class="font-semibold text-brand-dark text-[13px] leading-[1.6]">
                                            <div>Langkah Kecil Garut</div>
                                            <div class="font-normal text-brand-muted text-[12px]">Kemandirian</div>
                                        </div>
                                    </td>
                                    <td class="text-brand-dark text-[13px]">Garut</td>
                                    <td class="text-brand-dark text-[13px]">22 / 30</td>
                                    <td class="text-brand-dark text-[13px]">0</td>
                                    <td>
                                        <span class="badge-status aktif">Aktif</span>
                                    </td>
                                    <td>
                                        <span class="font-semibold text-brand-purple text-[13px] hover:underline">
                                            Edit · Kelola anggota →
                                        </span>
                                    </td>
                                </tr>

                                <tr 
                                    class="komunitas-selectable-row cursor-pointer transition-colors"
                                    data-komunitas-row
                                    data-id="4"
                                    data-nama="Ruang Tenang"
                                    data-nama-display="Ruang Tenang"
                                    data-wilayah="Bandung"
                                    data-wilayah-display="Bandung"
                                    data-status="draf"
                                    data-deskripsi="Kelompok pendampingan relaksasi dan pengelolaan kecemasan."
                                    data-permintaan-count="0"
                                >
                                    <td>
                                        <div class="font-semibold text-brand-dark text-[13px] leading-[1.6]">
                                            <div>Ruang Tenang</div>
                                            <div class="font-normal text-brand-muted text-[12px]">Pengelolaan stres</div>
                                        </div>
                                    </td>
                                    <td class="text-brand-dark text-[13px]">Bandung</td>
                                    <td class="text-brand-dark text-[13px]">0 / 20</td>
                                    <td class="text-brand-dark text-[13px]">0</td>
                                    <td>
                                        <span class="badge-status draf">Draf</span>
                                    </td>
                                    <td>
                                        <span class="font-semibold text-brand-purple text-[13px] hover:underline">
                                            Edit · Kelola →
                                        </span>
                                    </td>
                                </tr>
                            @endif

                            <!-- State Kosong untuk Filter JS -->
                            <tr id="emptyStateRow" style="display: none;">
                                <td colspan="6" class="text-center py-8 text-brand-muted text-[13px]">
                                    Tidak ada komunitas yang sesuai dengan filter pencarian.
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Footer Teks Jumlah Data -->
                <p id="komunitasCounterText" class="text-[13px] text-brand-muted leading-[1.55]">
                    Menampilkan {{ isset($komunitas) && count($komunitas) > 0 ? count($komunitas) : 4 }} komunitas · Data contoh · 1–{{ isset($komunitas) && count($komunitas) > 0 ? count($komunitas) : 4 }} dari {{ isset($komunitas) && count($komunitas) > 0 ? count($komunitas) : 4 }}
                </p>
            </div>

            <!-- Informasi Tambahan & Panel Aturan (2 Kolom Bawah Sesuai Desain Figma) -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                <!-- Panel Kiri: Detail Sorotan Komunitas Terpilih -->
                <div class="bg-white border border-brand-border rounded-[20px] p-6 shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">
                    <h3 id="detailNamaKomunitas" class="text-[19px] font-semibold text-brand-purple tracking-[-0.5px]">
                        Ruang Tumbuh Bandung
                    </h3>

                    <div class="flex flex-col gap-1 leading-[1.55]">
                        <span class="text-[12px] text-brand-muted">Koordinator</span>
                        <span class="text-[14px] font-semibold text-brand-dark">Tim komunitas · kanal platform</span>
                    </div>

                    <div class="flex flex-col gap-1 leading-[1.55]">
                        <span class="text-[12px] text-brand-muted">Agenda terdekat</span>
                        <span class="text-[14px] font-semibold text-brand-dark">7 Nov 2026 · 09.00 WIB · Berbagi langkah kecil</span>
                    </div>

                    <p id="detailDeskripsiKomunitas" class="text-[13px] text-brand-dark leading-[1.55]">
                        Diskusi terarah tentang mengenali emosi dan membangun dukungan sebaya. Tidak menggantikan konsultasi individual.
                    </p>

                    <div class="flex flex-wrap gap-2.5 pt-2">
                        <a id="detailBtnPermintaan" href="#" class="btn-primary">
                            Kelola 3 permintaan
                        </a>
                        <a id="detailBtnEdit" href="#" class="btn-secondary">
                            Edit komunitas
                        </a>
                    </div>
                </div>

                <!-- Panel Kanan: Aturan Pengelolaan Komunitas -->
                <div class="bg-white border border-brand-border rounded-[20px] p-6 shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">
                    <h3 class="text-[19px] font-semibold text-brand-purple tracking-[-0.5px]">
                        Aturan pengelolaan
                    </h3>

                    <div class="flex flex-col gap-3">
                        <label class="flex items-start gap-2.5 cursor-pointer">
                            <input type="checkbox" id="rule1" class="custom-checkbox mt-0.5" checked>
                            <span class="text-[13px] text-brand-dark leading-[1.55]">
                                Keanggotaan memerlukan persetujuan admin.
                            </span>
                        </label>

                        <label class="flex items-start gap-2.5 cursor-pointer">
                            <input type="checkbox" id="rule2" class="custom-checkbox mt-0.5" checked>
                            <span class="text-[13px] text-brand-dark leading-[1.55]">
                                Tidak membagikan cerita anggota di luar ruang.
                            </span>
                        </label>

                        <label class="flex items-start gap-2.5 cursor-pointer">
                            <input type="checkbox" id="rule3" class="custom-checkbox mt-0.5" checked>
                            <span class="text-[13px] text-brand-dark leading-[1.55]">
                                Kontak anggota tidak tersedia untuk publik.
                            </span>
                        </label>
                    </div>

                    <p class="text-[13px] text-brand-muted leading-[1.55] pt-1 border-t border-brand-border/60">
                        Pesan umum: “Ada pembaruan keanggotaan. Buka platform untuk melihat status.”
                    </p>
                </div>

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
