<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard Psikolog') - AMANKAN</title>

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
                            greenLight: '#edf3ef'
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif']
                    }
                }
            }
        }
    </script>

    <!-- CSS Psikolog (inline dari resources) -->
    @vite([
        'resources/css/dashboard-psikolog.css', 
        'resources/js/dashboard-psikolog.js'
    ])
    @stack('styles')
</head>

<body class="bg-brand-bg font-sans text-brand-dark antialiased min-h-screen flex">

    <!-- SIDEBAR PSIKOLOG (Figma Node 37:110315) -->
    <aside id="sidebar"
        class="sidebar w-[244px] bg-white border-r border-brand-border
               flex flex-col gap-[28px] px-[20px] py-[30px] shrink-0 min-h-screen sticky top-0 z-40 overflow-y-auto">

        <!-- Logo AMANKAN -->
        <a href="{{ route('psikolog.dashboard') }}" class="flex items-center gap-[10px] select-none">
            <div class="w-[34px] h-[38px] shrink-0 flex items-center justify-center">
                <img src="{{ asset('assets/icons/lambang.svg') }}"
                     alt="Logo AMANKAN"
                     class="w-full h-full object-contain">
            </div>
            <span class="font-bold text-[22px] tracking-[1.4px] text-brand-purple leading-none">
                AMANKAN
            </span>
        </a>

        <!-- Identitas Peran -->
        <div class="flex flex-col gap-[5px] leading-[1.55]">
            <span class="text-[11px] font-normal text-brand-muted tracking-wider uppercase">
                RUANG PSIKOLOG
            </span>
            <span class="text-[13px] font-semibold text-brand-dark truncate">
                {{ $psikolog->nama_psikolog ?? auth()->user()->name ?? 'Dina Prameswari' }}
            </span>
        </div>

        <!-- Menu Utama dan Submenu (Figma Node 37:110323) -->
        <nav class="flex flex-col gap-[3px] flex-1 text-[13px]">

            <!-- Ringkasan (Dashboard) -->
            <a href="{{ route('psikolog.dashboard') }}"
               class="sidebar-menu-item {{ request()->routeIs('psikolog.dashboard') ? 'active' : '' }}">
                <img src="{{ asset('assets/icons/layout-dashboard.svg') }}" alt="" class="w-[18px] h-[18px] shrink-0">
                <span class="flex-1">Ringkasan</span>
            </a>

            <!-- Jadwal Konsultasi -->
            <a href="#jadwal-konsultasi"
               class="sidebar-menu-item">
                <img src="{{ asset('assets/icons/calendar-days.svg') }}" alt="" class="w-[18px] h-[18px] shrink-0">
                <span class="flex-1">Jadwal konsultasi</span>
            </a>

            <a href="#" class="pl-10 pr-2 py-1 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-bg">Kalender</a>
            <a href="#" class="pl-10 pr-2 py-1 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-bg">Ketersediaan</a>
            <a href="#" class="pl-10 pr-2 py-1 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-bg">Detail Konsultasi</a>


            <!-- Permintaan -->
            <a href="#permintaan-konsultasi"
               class="sidebar-menu-item">
                <img src="{{ asset('assets/icons/inbox.svg') }}" alt="" class="w-[18px] h-[18px] shrink-0">
                <span class="flex-1">Permintaan</span>
            </a>

            <!-- Catatan Sesi -->
            <a href="{{ route('psikolog.catatan.index') }}"
               class="sidebar-menu-item {{ request()->routeIs('psikolog.catatan.index', 'psikolog.catatan.create', 'psikolog.catatan.show', 'psikolog.catatan.edit') ? 'active' : '' }}">
                <img src="{{ asset('assets/icons/notebook-pen.svg') }}" alt="" class="w-[18px] h-[18px] shrink-0">
                <span class="flex-1">Catatan sesi</span>
            </a>

            <a href="{{ route('psikolog.catatan.index') }}"
               class="pl-10 pr-2 py-1 rounded-[10px] text-[11px] {{ request()->routeIs('psikolog.catatan.index', 'psikolog.catatan.show') ? 'font-semibold text-brand-purple' : 'text-brand-muted' }} hover:bg-brand-bg">
                Daftar · Lihat
            </a>
            <a href="{{ route('psikolog.catatan.create') }}"
               class="pl-10 pr-2 py-1 rounded-[10px] text-[11px] {{ request()->routeIs('psikolog.catatan.create', 'psikolog.catatan.edit') ? 'font-semibold text-brand-purple' : 'text-brand-muted' }} hover:bg-brand-bg">
                Tambah · Edit
            </a>


            <!-- Materi Psikoedukasi -->
            <a href="{{ route('psikolog.materi.index') }}"
               class="sidebar-menu-item {{ request()->routeIs('psikolog.materi.*') ? 'active' : '' }}">
                <img src="{{ asset('assets/icons/book-open.svg') }}" alt="" class="w-[18px] h-[18px] shrink-0">
                <span class="flex-1">Materi psikoedukasi</span>
            </a>

            <a href="{{ route('psikolog.materi.index') }}"
               class="pl-10 pr-2 py-1 rounded-[10px] text-[11px] {{ request()->routeIs('psikolog.materi.index', 'psikolog.materi.show') ? 'font-semibold text-brand-purple' : 'text-brand-muted' }} hover:bg-brand-bg">
                Daftar · Preview
            </a>
            <a href="{{ route('psikolog.materi.create') }}"
               class="pl-10 pr-2 py-1 rounded-[10px] text-[11px] {{ request()->routeIs('psikolog.materi.create', 'psikolog.materi.edit') ? 'font-semibold text-brand-purple' : 'text-brand-muted' }} hover:bg-brand-bg">
                Tambah · Edit/publikasi
            </a>


            <!-- Profil -->
            <a href="#"
               class="sidebar-menu-item">
                <img src="{{ asset('assets/icons/user-round.svg') }}" alt="" class="w-[18px] h-[18px] shrink-0">
                <span class="flex-1">Profil</span>
            </a>

        </nav>

        <!-- Pengingat Privasi (Figma Node 37:110354) -->
        <div class="bg-brand-greenLight rounded-[12px] p-[16px] flex flex-col gap-[10px] mt-auto">
            <div class="w-[20px] h-[20px] shrink-0">
                <img src="{{ asset('assets/icons/shield-check.svg') }}"
                     alt="Perlindungan privasi"
                     class="w-full h-full object-contain">
            </div>
            <p class="text-[12px] font-semibold text-brand-dark leading-[1.55]">
                Ruangmu, kendalimu.
            </p>
            <p class="text-[12px] text-brand-muted leading-[1.55]">
                Hanya sesi ditugaskan. Jurnal pribadi dan identitas pelapor tidak tersedia.
            </p>
        </div>

        <!-- Keluar Cepat (Figma Node 37:110358) -->
        <form action="{{ route('logout') }}" method="POST" class="w-full">
            @csrf
            <button type="submit"
                    class="w-full flex items-center gap-[10px] text-[13px] text-brand-dark hover:text-brand-purple transition-colors py-1 text-left">
                <img src="{{ asset('assets/icons/log-out.svg') }}" alt="" class="w-[18px] h-[18px] shrink-0">
                <span>Keluar cepat ↗</span>
            </button>
        </form>

    </aside>

    <!-- AREA KERJA / MAIN CONTENT -->
    <div class="flex-1 flex flex-col min-w-0 min-h-screen">

        <!-- BILAH AKUN / TOPBAR (Figma Node 37:110362) -->
        <header class="h-[84px] bg-white border-b border-brand-border
                       flex items-center justify-between px-[36px] shrink-0 sticky top-0 z-30">

            <div class="flex items-center gap-3">
                <button id="menuToggle" class="menu-toggle" aria-label="Buka navigasi">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
                <p class="text-[13px] text-brand-muted hidden sm:block">
                    Langkah kecil, dukungan berarti.
                </p>
            </div>

            <div class="flex items-center gap-[16px]">
                <span class="bg-brand-purpleLight text-brand-purple text-[11px] font-semibold px-3 py-1 rounded-full hidden sm:inline-flex">
                    Data contoh
                </span>

                <!-- Notifikasi Bell -->
                <button type="button" aria-label="Notifikasi" class="text-brand-dark hover:opacity-80 transition-opacity">
                    <img src="{{ asset('assets/icons/bell.svg') }}" alt="Notifikasi" class="w-[20px] h-[20px]">
                </button>

                <!-- Pemisah -->
                <div class="w-px h-[24px] bg-brand-border"></div>

                <!-- Avatar & Profil -->
                <div class="flex items-center gap-[10px] select-none cursor-pointer">
                    <div class="w-[34px] h-[34px] rounded-full bg-brand-purpleSoft text-brand-purple
                                flex items-center justify-center text-[12px] font-semibold shrink-0">
                        {{ strtoupper(substr($psikolog->nama_psikolog ?? 'Dina', 0, 1)) }}{{ strtoupper(substr(explode(' ', $psikolog->nama_psikolog ?? 'Prameswari')[1] ?? 'P', 0, 1)) }}
                    </div>
                    <span class="text-[13px] font-semibold text-brand-dark whitespace-nowrap hidden md:inline">
                        {{ $psikolog->nama_psikolog ?? 'Dina, M.Psi.' }}
                    </span>
                    <img src="{{ asset('assets/icons/chevron-down.svg') }}" alt="" class="w-[15px] h-[15px] shrink-0">
                </div>
            </div>
        </header>

        <!-- ALERTS / NOTIFIKASI -->
        @if(session('success'))
            <div class="alert-success">
                <img src="{{ asset('assets/icons/check.svg') }}" alt="" class="w-4 h-4 shrink-0">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="alert-error">
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if(isset($errors) && $errors->any())
            <div class="alert-error">
                <ul class="list-disc pl-4">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- KONTEN UTAMA -->
        <main class="flex-1">
            @yield('content')
        </main>

        <!-- KAKI APLIKASI / FOOTER (Figma Node 6:7151) -->
        <footer class="border-t border-brand-border px-[36px] py-[22px]
                       flex flex-col sm:flex-row items-center justify-between gap-3 text-[11px] text-brand-muted">
            <p>© 2026 AMANKAN · Bertumbuh dengan dukungan</p>
            <p>Privasi · Pusat bantuan</p>
        </footer>

    </div>

    @stack('scripts')

</body>
</html>
