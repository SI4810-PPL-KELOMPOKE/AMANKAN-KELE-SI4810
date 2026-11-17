<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin — AMANKAN</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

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
                            draft: '#88612d',
                            draftLight: '#f8f0e2',
                            rose: '#dfa3ac',
                            sage: '#8ca99a',
                            grayPill: '#b7afbb'
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <style>
        {!! file_get_contents(resource_path('css/dashboard-admin.css')) !!}
    </style>
</head>

<body class="bg-[#faf8f6] font-sans text-brand-dark antialiased min-h-screen flex">

    <!-- Sidebar Admin -->
    <aside class="w-[244px] bg-white border-r border-brand-border flex flex-col gap-6 p-5 py-7 shrink-0 min-h-screen sticky top-0 self-start">
        <!-- Logo AMANKAN -->
        <a href="{{ route('home') }}" class="flex items-center gap-2.5">
            <div class="w-[34px] h-[38px] shrink-0">
                <img src="{{ asset('assets/icons/lambang.svg') }}" alt="Lambang AMANKAN" class="w-full h-full object-contain">
            </div>
            <span class="font-bold text-[22px] tracking-[1.4px] text-brand-purple">AMANKAN</span>
        </a>

        <!-- Peran -->
        <div class="flex flex-col gap-1 leading-tight">
            <span class="text-[11px] font-normal text-brand-muted tracking-wider">RUANG ADMIN</span>
            <span class="text-[13px] font-semibold text-brand-dark">Pengelola AMANKAN</span>
        </div>

        <!-- Menu Utama -->
        <nav class="flex flex-col gap-1.5 flex-1 text-[13px]">
            <a href="{{ route('admin.dashboard') }}" class="bg-brand-purpleLight flex items-center gap-2.5 h-[34px] px-3 rounded-lg text-brand-purple font-semibold">
                <img src="{{ asset('assets/icons/layout-dashboard.svg') }}" class="w-[18px] h-[18px] opacity-70">
                <span>Ringkasan</span>
            </a>

            <!-- Verifikasi Laporan -->
            <div class="flex flex-col gap-0.5">
                <div class="flex items-center gap-2.5 h-[34px] px-3 text-brand-muted">
                    <img src="{{ asset('assets/icons/clipboard-check.svg') }}" class="w-[18px] h-[18px] opacity-70">
                    <span>Verifikasi laporan</span>
                </div>
                <a href="{{ route('admin.laporan.index') }}" class="pl-10 pr-2 py-1 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-bg hover:text-brand-purple">Daftar laporan</a>
                <a href="{{ route('admin.pertanyaan.index') }}" class="pl-10 pr-2 py-1 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-bg hover:text-brand-purple">Pengaturan pertanyaan</a>
            </div>

            <!-- Manajemen Program -->
            <div class="flex flex-col gap-0.5 mt-1">
                <div class="flex items-center gap-2.5 h-[34px] px-3 text-brand-muted">
                    <img src="{{ asset('assets/icons/sprout.svg') }}" class="w-[18px] h-[18px] opacity-70">
                    <span>Manajemen program</span>
                </div>
                <a href="{{ route('admin.program.index') }}" class="{{ request()->routeIs('admin.program.index') ? 'bg-brand-purpleLight font-semibold text-brand-purple' : 'text-brand-muted hover:bg-brand-purpleLight hover:text-brand-purple' }} pl-10 pr-2 py-1.5 rounded-[10px] text-[11px] transition-colors">
                    Daftar program
                </a>
                <a href="{{ route('admin.program.create') }}" class="{{ request()->routeIs('admin.program.create') ? 'bg-brand-purpleLight font-semibold text-brand-purple' : 'text-brand-muted hover:bg-brand-purpleLight hover:text-brand-purple' }} pl-10 pr-2 py-1.5 rounded-[10px] text-[11px] transition-colors">
                    Tambah program
                </a>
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

            <!-- Komunitas (Aktif) -->
            <div class="flex flex-col mt-1">
                <a href="{{ route('adminkomunitas.index') }}" class=" flex items-center gap-2.5 min-h-[42px] px-3 py-1 rounded-[10px] text-brand-muted">
                    <img src="{{ asset('assets/icons/heart-handshake.svg') }}" class="w-[18px] h-[18px]" alt="Komunitas">
                    <span>Komunitas</span>
                </a>
               <a href="{{ route('adminkomunitas.index') }}" class="pl-10 pr-2 py-1.5 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-purpleLight hover:text-brand-purple transition-colors">
                    Daftar Komunitas
                </a>
                
                <a href="{{ route('adminkomunitas.create') }}" class="pl-10 pr-2 py-1.5 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-purpleLight hover:text-brand-purple transition-colors">
                    Tambah Komunitas
                </a>

                <a href="{{ route('adminkomunitas.permintaan', $komunitas->id_komunitas ?? 1) }}" class="pl-10 pr-2 py-1.5 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-purpleLight hover:text-brand-purple transition-colors">
                    Permintaan anggota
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

        <!-- Pengingat Privasi -->
        <div class="bg-brand-greenLight p-4 rounded-[12px] flex flex-col gap-2 mt-auto">
            <div class="w-5 h-5 shrink-0">
                <img src="{{ asset('assets/icons/perlindungan-privasi.svg') }}" class="w-full h-full object-contain">
            </div>
            <p class="text-[12px] font-semibold text-brand-dark leading-snug">Ruangmu, kendalimu.</p>
            <p class="text-[12px] font-normal text-brand-muted leading-relaxed">Bagikan hanya yang kamu rasa nyaman.</p>
        </div>

        <a href="{{ route('home') }}" class="text-[13px] text-brand-dark hover:text-brand-purple transition-colors pt-1">
            Keluar cepat ↗
        </a>
    </aside>

    <!-- AREA KERJA UTAMA -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- BILAH AKUN / TOPBAR -->
        <header class="bg-white border-b border-[#e7e0e7] flex h-[84px] items-center justify-between px-[36px] sticky top-0 z-10">
            <p class="text-[13px] text-[#756c78] leading-[1.55]">
                Langkah kecil, dukungan berarti.
            </p>

            <div class="flex items-center gap-[18px]">

                <!-- Notifikasi Bell -->
                <div class="relative">
                    <button id="notifBtn" type="button" class="w-[20px] h-[20px] shrink-0 hover:opacity-80 transition-opacity focus:outline-none">
                        <img src="{{ asset('assets/icons/bell.svg') }}" class="w-full h-full" alt="Notifikasi">
                    </button>

                    <!-- Popover notifikasi sederhana -->
                    <div id="notifPopover" class="dropdown-menu hidden absolute right-0 mt-3 w-72 bg-white rounded-xl shadow-lg border border-[#e7e0e7] p-4 z-30">
                        <div class="flex items-center justify-between pb-2 border-b border-[#e7e0e7]">
                            <span class="text-[13px] font-semibold text-[#342c38]">Notifikasi</span>
                            <span class="text-[11px] text-[#493653] font-medium">{{ $menungguVerifikasi }} laporan</span>
                        </div>
                        <div class="py-2 flex flex-col gap-2">
                            <div class="text-[12px] p-2 rounded-lg bg-[#faf8f6]">
                                <p class="font-medium text-[#342c38]">Laporan menunggu verifikasi</p>
                                <p class="text-[11px] text-[#756c78]">{{ $menungguVerifikasi }} laporan berstatus diajukan</p>
                            </div>
                            <div class="text-[12px] p-2 rounded-lg bg-[#faf8f6]">
                                <p class="font-medium text-[#342c38]">Permintaan komunitas</p>
                                <p class="text-[11px] text-[#756c78]">{{ $totalPermintaanKomunitas }} anggota menunggu persetujuan</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pemisah -->
                <div class="bg-[#e7e0e7] h-[24px] w-px shrink-0"></div>

                <!-- Akun User Dropdown Trigger -->
                <div class="relative">
                    <button id="profileToggleBtn" type="button" class="flex items-center gap-[10px] hover:opacity-90 transition-opacity focus:outline-none">
                        <div class="bg-[#f8ebed] flex items-center justify-center rounded-[100px] size-[34px] shrink-0">
                            <span class="font-semibold text-[#493653] text-[12px]">{{ strtoupper(substr($adminAktif->nama_admin ?? "AD", 0, 2)) }}</span>
                        </div>
                        <span class="font-semibold text-[13px] text-[#342c38]">{{ $adminAktif->nama_admin ?? "Admin" }}</span>
                        <img src="{{ asset('assets/icons/chevron-down.svg') }}" class="w-[15px] h-[15px]" alt="">
                    </button>

                    <!-- Dropdown Menu -->
                    <div id="profileDropdown" class="dropdown-menu hidden absolute right-0 mt-3 w-48 bg-white rounded-xl shadow-lg border border-[#e7e0e7] py-2 z-30">
                        <div class="px-4 py-2 border-b border-[#e7e0e7]">
                            <p class="text-[13px] font-semibold text-[#342c38]">{{ $adminAktif->nama_admin ?? "Admin AMANKAN" }}</p>
                            <p class="text-[11px] text-[#756c78]">{{ $adminAktif->email ?? "-" }}</p>
                        </div>
                        <a href="#" class="flex items-center gap-2 px-4 py-2 text-[13px] text-[#756c78] hover:bg-[#faf8f6] hover:text-[#493653]">
                            Profil Akun
                        </a>
                        <a href="{{ route('adminkomunitas.index') }}" class="flex items-center gap-2 px-4 py-2 text-[13px] text-[#756c78] hover:bg-[#faf8f6] hover:text-[#493653]">
                            Pengaturan
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="mt-1 border-t border-[#e7e0e7] pt-1">
                            @csrf
                            <button type="submit" class="w-full text-left flex items-center gap-2 px-4 py-2 text-[13px] text-red-600 hover:bg-red-50">
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- KONTEN HALAMAN -->
        <main class="flex flex-col gap-[26px] p-[36px]">

            <!-- JUDUL HALAMAN -->
            <div class="flex flex-col gap-[7px]">
                <nav class="text-[12px] text-[#756c78]" aria-label="Breadcrumb">
                    <span>Admin</span>
                    <span class="mx-1">/</span>
                    <span class="text-[#756c78]">Ringkasan operasional</span>
                </nav>
                <h1 class="font-semibold text-[30px] leading-[1.25] tracking-[-0.6px] text-[#493653]">
                    Dukungan yang tertata, penanganan yang peduli.
                </h1>
                <p id="dashboardCurrentDate" class="text-[14px] text-[#756c78] leading-[1.55]">
                    {{ now()->locale("id")->translatedFormat("l, d F Y") }} · Pantau antrean dan koordinasikan tindak lanjut.
                </p>
            </div>

            <!-- STATISTIK OPERASIONAL (4 KARTU) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-[16px]">
                <!-- Kartu 1 -->
                <div class="stat-card">
                    <div class="flex items-start justify-between">
                        <span class="text-[13px] text-[#756c78]">Laporan periode ini</span>
                        <div class="w-[20px] h-[20px] shrink-0">
                            <img src="{{ asset('assets/icons/file-heart.svg') }}" class="w-full h-full" alt="Laporan">
                        </div>
                    </div>
                    <span class="font-semibold text-[30px] leading-[1.25] tracking-[-0.6px] text-[#493653]">
                        {{ $totalLaporanPeriode }}
                    </span>
                    <span class="text-[12px] text-[#756c78]">
                        {{ now()->translatedFormat("F Y") }} · Total laporan masuk
                    </span>
                </div>

                <!-- Kartu 2 -->
                <div class="stat-card">
                    <div class="flex items-start justify-between">
                        <span class="text-[13px] text-[#756c78]">Menunggu verifikasi</span>
                        <div class="w-[20px] h-[20px] shrink-0">
                            <img src="{{ asset('assets/icons/clipboard-check.svg') }}" class="w-full h-full" alt="Verifikasi">
                        </div>
                    </div>
                    <span class="font-semibold text-[30px] leading-[1.25] tracking-[-0.6px] text-[#493653]">
                        {{ $menungguVerifikasi }}
                    </span>
                    <span class="text-[12px] text-[#756c78]">
                        Status diajukan
                    </span>
                </div>

                <!-- Kartu 3 -->
                <div class="stat-card">
                    <div class="flex items-start justify-between">
                        <span class="text-[13px] text-[#756c78]">Konsultasi terjadwal</span>
                        <div class="w-[20px] h-[20px] shrink-0">
                            <img src="{{ asset('assets/icons/calendar-days.svg') }}" class="w-full h-full" alt="Konsultasi">
                        </div>
                    </div>
                    <span class="font-semibold text-[30px] leading-[1.25] tracking-[-0.6px] text-[#493653]">
                        {{ $konsultasiMingguIni }}
                    </span>
                    <span class="text-[12px] text-[#756c78]">
                        Permintaan disetujui minggu ini
                    </span>
                </div>

                <!-- Kartu 4 -->
                <div class="stat-card">
                    <div class="flex items-start justify-between">
                        <span class="text-[13px] text-[#756c78]">Pengajuan bantuan</span>
                        <div class="w-[20px] h-[20px] shrink-0">
                            <img src="{{ asset('assets/icons/phone.svg') }}" class="w-full h-full" alt="Bantuan">
                        </div>
                    </div>
                    <span class="font-semibold text-[30px] leading-[1.25] tracking-[-0.6px] text-[#493653]">
                        {{ $pengajuanMenunggu }}
                    </span>
                    <span class="text-[12px] text-[#756c78]">
                        Status menunggu
                    </span>
                </div>
            </div>

            <!-- GRAFIK LAPORAN (2 PANEL) -->
            <div class="flex flex-col lg:flex-row gap-[22px] items-start w-full">
                <!-- Panel Kiri: Tren Masuk (Grafik Batang) -->
                <div class="dashboard-panel flex-1 w-full flex flex-col gap-[18px]">
                    <div class="flex flex-col gap-1">
                        <h2 class="font-semibold text-[19px] leading-[1.25] tracking-[-0.6px] text-[#493653]">
                            Laporan masuk · 6 bulan
                        </h2>
                        <p id="chartActiveInfo" class="text-[12px] text-[#756c78] leading-[1.55]">
                            Jumlah laporan yang tercatat di database
                        </p>
                    </div>

                    <!-- Visual Grafik Batang -->
                    <div class="flex gap-[24px] h-[190px] items-end w-full pt-4">
                        @foreach ($trenLaporan as $bulan)
                            <div class="chart-bar-container" data-month="{{ $bulan['nama'] }}" data-count="{{ $bulan['jumlah'] }}">
                                <div class="chart-tooltip">{{ $bulan['jumlah'] }} laporan</div>
                                <span class="text-[12px] text-[#756c78]">{{ $bulan['jumlah'] }}</span>
                                <div class="chart-bar {{ $loop->last ? 'active' : 'default' }}" style="height: {{ $bulan['tinggi'] }}px"></div>
                                <span class="text-[12px] text-[#756c78] {{ $loop->last ? 'font-semibold' : '' }}">{{ $bulan['singkat'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Panel Kanan: Distribusi Status -->
                <div class="dashboard-panel w-full lg:w-[350px] shrink-0 flex flex-col gap-[18px]">
                    <h2 class="font-semibold text-[19px] leading-[1.25] tracking-[-0.6px] text-[#493653]">
                        Status laporan periode ini
                    </h2>

                    <div class="flex flex-col gap-[14px]">
                        @foreach ($distribusiStatus as $status)
                            <div class="flex items-center gap-[10px]">
                                <div class="{{ $status['warna'] }} size-[8px] rounded-[3px] shrink-0"></div>
                                <span class="flex-1 text-[13px] text-[#342c38]">{{ $status['label'] }}</span>
                                <span class="font-semibold text-[14px] text-[#342c38]">{{ $status['jumlah'] }}</span>
                            </div>
                        @endforeach
                    </div>

                    <p class="text-[12px] text-[#756c78] leading-[1.55] pt-2 border-t border-[#e7e0e7]/60">
                        Total {{ $totalLaporanPeriode }} laporan pada periode ini
                    </p>
                </div>
            </div>

            <!-- PANEL: ANTREAN LAPORAN TERBARU (TABEL) -->
            <div class="dashboard-panel flex flex-col gap-[18px]">
                <div class="flex items-center justify-between">
                    <h2 class="font-semibold text-[21px] leading-[1.25] tracking-[-0.6px] text-[#493653]">
                        Antrean laporan terbaru
                    </h2>
                    <a href="{{ route('admin.laporan.index') }}" class="bg-white border border-[#e7e0e7] px-[15px] py-[8px] rounded-[12px] text-[13px] font-semibold text-[#493653] hover:bg-[#faf8f6] transition-colors">
                        Semua laporan
                    </a>
                </div>

                <!-- Tabel Wrapper -->
                <div class="overflow-x-auto">
                    <!-- Header Tabel -->
                    <div class="bg-[#faf8f6] flex items-center p-[12px] rounded-[8px] min-w-[760px]">
                        <div class="w-[285px] text-[12px] font-semibold text-[#756c78]">Nomor / alias</div>
                        <div class="w-[110px] text-[12px] font-semibold text-[#756c78]">Jenis</div>
                        <div class="w-[150px] text-[12px] font-semibold text-[#756c78]">Wilayah</div>
                        <div class="w-[210px] text-[12px] font-semibold text-[#756c78]">Status</div>
                        <div class="flex-1 text-[12px] font-semibold text-[#756c78]">Aksi</div>
                    </div>

                    @forelse ($laporanTerbaru as $laporan)
                        <div class="report-row border-b border-[#e7e0e7] flex items-center p-[12px] min-w-[760px]">
                            <div class="w-[285px] flex flex-col gap-[3px]">
                                <span class="font-semibold text-[13px] text-[#342c38]">{{ $laporan->nomor_laporan }}</span>
                                <span class="text-[11px] text-[#756c78]">{{ $laporan->alias_tampilan }}</span>
                            </div>
                            <div class="w-[110px] text-[13px] text-[#342c38]">{{ ucfirst($laporan->jenis_kekerasan) }}</div>
                            <div class="w-[150px] text-[13px] text-[#342c38]">{{ $laporan->lokasi_kejadian }}</div>
                            <div class="w-[210px]">
                                <span class="badge-status {{ $laporan->kelas_status }}">{{ $laporan->label_status }}</span>
                            </div>
                            <div class="flex-1">
                                <a href="{{ route('admin.laporan.show', $laporan->id_laporan) }}" class="font-semibold text-[13px] text-[#342c38] hover:text-[#493653]">Detail →</a>
                            </div>
                        </div>
                    @empty
                        <div class="p-5 text-center text-[13px] text-[#756c78]">Belum ada laporan.</div>
                    @endforelse
                </div>

                <p class="text-[12px] text-[#756c78] leading-[1.55]">
                    Menampilkan {{ $laporanTerbaru->count() }} dari {{ $totalLaporanPeriode }} laporan · Identitas dibatasi sesuai peran
                </p>
            </div>

            <!-- AREA PENGELOLAAN (SECTION TITLE) -->
            <h2 class="font-semibold text-[23px] leading-[1.25] tracking-[-0.6px] text-[#493653] mt-2">
                Area pengelolaan
            </h2>

            <!-- GRID AREA PENGELOLAAN (BARIS 1 & 2) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-[20px]">
                <!-- Panel 1: Program & peserta -->
                <div class="dashboard-panel flex flex-col gap-[18px]">
                    <h3 class="font-semibold text-[19px] leading-[1.25] tracking-[-0.6px] text-[#493653]">
                        Program & peserta
                    </h3>
                    <div class="flex flex-col">
                        @forelse ($programDashboard as $program)
                            <div class="border-b border-[#e7e0e7] flex items-center justify-between py-[13px]">
                                <div class="flex flex-col gap-[3px]">
                                    <span class="font-semibold text-[14px] text-[#342c38]">{{ $program->nama_program }}</span>
                                    <span class="text-[12px] text-[#756c78]">{{ $program->jumlah_diterima }} / {{ $program->kapasitas }} diterima · {{ $program->jumlah_menunggu }} menunggu</span>
                                </div>
                                <a href="{{ route('admin.program.index') }}" class="text-[13px] text-[#493653] font-normal hover:underline whitespace-nowrap">Kelola →</a>
                            </div>
                        @empty
                            <p class="py-3 text-[12px] text-[#756c78]">Belum ada program.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Panel 2: Layanan & konsultasi -->
                <div class="dashboard-panel flex flex-col gap-[18px]">
                    <h3 class="font-semibold text-[19px] leading-[1.25] tracking-[-0.6px] text-[#493653]">
                        Layanan & konsultasi
                    </h3>
                    <div class="flex flex-col">
                        @forelse ($pengajuanDashboard as $pengajuan)
                            <div class="border-b border-[#e7e0e7] flex items-center justify-between py-[13px]">
                                <div class="flex flex-col gap-[3px]">
                                    <span class="font-semibold text-[14px] text-[#342c38]">BDR-{{ str_pad($pengajuan->id_pengajuan, 4, '0', STR_PAD_LEFT) }}</span>
                                    <span class="text-[12px] text-[#756c78]">Pengajuan bantuan · {{ ucfirst($pengajuan->status_pengajuan) }}</span>
                                </div>
                                <span class="text-[12px] text-[#493653]">Tinjau →</span>
                            </div>
                        @empty
                            <p class="py-3 text-[12px] text-[#756c78]">Belum ada pengajuan bantuan.</p>
                        @endforelse
                        @forelse ($konsultasiDashboard as $konsultasi)
                            <div class="border-b border-[#e7e0e7] flex items-center justify-between py-[13px]">
                                <div class="flex flex-col gap-[3px]">
                                    <span class="font-semibold text-[14px] text-[#342c38]">KSL-{{ str_pad($konsultasi->id_permintaan, 4, '0', STR_PAD_LEFT) }}</span>
                                    <span class="text-[12px] text-[#756c78]">{{ \Carbon\Carbon::parse($konsultasi->tanggal_konsultasi)->translatedFormat('d M') }} · {{ $konsultasi->nama_pengguna }} · {{ ucfirst($konsultasi->status_permintaan) }}</span>
                                </div>
                                <span class="text-[12px] text-[#493653]">Jadwal →</span>
                            </div>
                        @empty
                            <p class="py-3 text-[12px] text-[#756c78]">Belum ada konsultasi.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Panel 3: Artikel & materi -->
                <div class="dashboard-panel flex flex-col gap-[18px]">
                    <h3 class="font-semibold text-[19px] leading-[1.25] tracking-[-0.6px] text-[#493653]">
                        Artikel & materi
                    </h3>
                    <div class="flex flex-col">
                        @forelse ($artikelDashboard as $artikel)
                            <div class="border-b border-[#e7e0e7] flex items-center justify-between py-[13px]">
                                <div class="flex flex-col gap-[3px]">
                                    <span class="font-semibold text-[14px] text-[#342c38]">{{ $artikel->judul_artikel }}</span>
                                    <span class="text-[12px] text-[#756c78]">Artikel · {{ ucfirst($artikel->status_artikel) }}</span>
                                </div>
                                <span class="text-[13px] text-[#493653] whitespace-nowrap">Sunting →</span>
                            </div>
                        @empty
                            <p class="py-3 text-[12px] text-[#756c78]">Belum ada artikel.</p>
                        @endforelse
                        @forelse ($materiDashboard as $materi)
                            <div class="border-b border-[#e7e0e7] flex items-center justify-between py-[13px]">
                                <div class="flex flex-col gap-[3px]">
                                    <span class="font-semibold text-[14px] text-[#342c38]">{{ $materi->judul_materi }}</span>
                                    <span class="text-[12px] text-[#756c78]">Materi · {{ ucfirst($materi->status_materi) }}</span>
                                </div>
                                <span class="text-[13px] text-[#493653] whitespace-nowrap">Tinjau →</span>
                            </div>
                        @empty
                            <p class="py-3 text-[12px] text-[#756c78]">Belum ada materi.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Panel 4: Komunitas & pengaduan -->
                <div class="dashboard-panel flex flex-col gap-[18px]">
                    <h3 class="font-semibold text-[19px] leading-[1.25] tracking-[-0.6px] text-[#493653]">
                        Komunitas & pengaduan
                    </h3>
                    <div class="flex flex-col">
                        @forelse ($komunitasDashboard as $komunitasItem)
                            <div class="border-b border-[#e7e0e7] flex items-center justify-between py-[13px]">
                                <div class="flex flex-col gap-[3px]">
                                    <span class="font-semibold text-[14px] text-[#342c38]">{{ $komunitasItem->nama_komunitas }}</span>
                                    <span class="text-[12px] text-[#756c78]">{{ $komunitasItem->jumlah_permintaan }} permintaan keanggotaan</span>
                                </div>
                                <a href="{{ route('adminkomunitas.permintaan', $komunitasItem->id_komunitas) }}" class="text-[13px] text-[#493653] font-normal hover:underline whitespace-nowrap">Kelola →</a>
                            </div>
                        @empty
                            <p class="py-3 text-[12px] text-[#756c78]">Belum ada komunitas.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </main>

        <!-- KAKI APLIKASI / FOOTER -->
        <footer class="flex items-center justify-between px-[36px] py-[22px] text-[11px] text-[#756c78] leading-[1.55] mt-auto">
            <span>© 2026 AMANKAN · Bertumbuh dengan dukungan</span>
            <span>Privasi · Pusat bantuan</span>
        </footer>

    </div>

    <!-- Script Dashboard Admin -->
    <script>
        {!! file_get_contents(resource_path('js/dashboard-admin.js')) !!}
    </script>
</body>
</html>
