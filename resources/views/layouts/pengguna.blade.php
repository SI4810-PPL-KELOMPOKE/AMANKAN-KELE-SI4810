<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Ruang Pengguna') - AMANKAN</title>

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
                            amber: '#8a5a12',
                            amberLight: '#fbf1df',
                            red: '#9b2c45'
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif']
                    }
                }
            }
        }
    </script>

    @vite([
        'resources/css/konsultasi.css',
        'resources/js/konsultasi.js'
    ])
    @stack('styles')
</head>

@php
    $namaPengguna = $pengguna->nama_pengguna ?? 'Pengguna';
    $namaDepan = explode(' ', trim($namaPengguna))[0];
    $bagianNama = preg_split('/\s+/', trim($namaPengguna));
    $inisial = strtoupper(substr($bagianNama[0] ?? 'P', 0, 1) . substr($bagianNama[1] ?? '', 0, 1));
@endphp

<body class="bg-brand-bg font-sans text-brand-dark antialiased min-h-screen flex">

    <!-- SIDEBAR PENGGUNA -->
    <aside id="sidebar"
        class="ksl-sidebar w-[244px] bg-white border-r border-brand-border
               flex flex-col gap-[28px] px-[20px] py-[30px] shrink-0 min-h-screen sticky top-0 z-40 overflow-y-auto">

        <a href="{{ route('konsultasi.index') }}" class="flex items-center gap-[10px] select-none">
            <div class="w-[34px] h-[38px] shrink-0 flex items-center justify-center">
                <img src="{{ asset('assets/icons/lambang.svg') }}" alt="Logo AMANKAN" class="w-full h-full object-contain">
            </div>
            <span class="font-bold text-[22px] tracking-[1.4px] text-brand-purple leading-none">AMANKAN</span>
        </a>

        <div class="flex flex-col gap-[5px] leading-[1.55]">
            <span class="text-[11px] text-brand-muted tracking-wider uppercase">Ruang pengguna</span>
            <span class="text-[13px] font-semibold text-brand-dark">Ruang tumbuh bersama</span>
        </div>

        <nav class="flex flex-col gap-[3px] flex-1 text-[13px]">
            <a href="#" class="ksl-menu-item">
                <img src="{{ asset('assets/icons/layout-dashboard.svg') }}" alt="" class="w-[18px] h-[18px] shrink-0">
                <span>Ringkasan</span>
            </a>
            <a href="#" class="ksl-menu-item">
                <img src="{{ asset('assets/icons/file-heart.svg') }}" alt="" class="w-[18px] h-[18px] shrink-0">
                <span>Laporan saya</span>
            </a>
            <a href="{{ route('konsultasi.index') }}"
               class="ksl-menu-item {{ request()->routeIs('konsultasi.*') ? 'active' : '' }}">
                <img src="{{ asset('assets/icons/heart-handshake.svg') }}" alt="" class="w-[18px] h-[18px] shrink-0">
                <span>Konsultasi</span>
            </a>
            <a href="{{ route('konsultasi.index') }}"
               class="ksl-submenu-item {{ request()->routeIs('konsultasi.index', 'konsultasi.psikolog') ? 'active' : '' }}">Cari psikolog</a>
            <a href="{{ route('konsultasi.saya') }}"
               class="ksl-submenu-item {{ request()->routeIs('konsultasi.saya', 'konsultasi.detail') ? 'active' : '' }}">Konsultasi saya</a>
            <a href="#" class="ksl-menu-item">
                <img src="{{ asset('assets/icons/phone.svg') }}" alt="" class="w-[18px] h-[18px] shrink-0">
                <span>Bantuan darurat</span>
            </a>
            <a href="#" class="ksl-menu-item">
                <img src="{{ asset('assets/icons/sprout.svg') }}" alt="" class="w-[18px] h-[18px] shrink-0">
                <span>Program pemberdayaan</span>
            </a>
            <a href="#" class="ksl-menu-item">
                <img src="{{ asset('assets/icons/users.svg') }}" alt="" class="w-[18px] h-[18px] shrink-0">
                <span>Komunitas</span>
            </a>
            <a href="#" class="ksl-menu-item">
                <img src="{{ asset('assets/icons/book-open.svg') }}" alt="" class="w-[18px] h-[18px] shrink-0">
                <span>Artikel edukasi</span>
            </a>
            <a href="#" class="ksl-menu-item">
                <img src="{{ asset('assets/icons/notebook-pen.svg') }}" alt="" class="w-[18px] h-[18px] shrink-0">
                <span>Jurnal &amp; target</span>
            </a>
            <a href="#" class="ksl-menu-item">
                <img src="{{ asset('assets/icons/user-round.svg') }}" alt="" class="w-[18px] h-[18px] shrink-0">
                <span>Profil &amp; pengaturan</span>
            </a>
        </nav>

        <div class="bg-brand-greenLight rounded-[12px] p-[16px] flex flex-col gap-[10px]">
            <img src="{{ asset('assets/icons/shield-check.svg') }}" alt="" class="w-[20px] h-[20px]">
            <p class="text-[12px] font-semibold text-brand-dark leading-[1.55]">Ruangmu, kendalimu.</p>
            <p class="text-[12px] text-brand-muted leading-[1.55]">Bagikan hanya yang kamu rasa nyaman.</p>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="w-full flex items-center gap-[10px] text-[13px] text-brand-dark hover:text-brand-purple py-1 text-left">
                <img src="{{ asset('assets/icons/log-out.svg') }}" alt="" class="w-[18px] h-[18px] shrink-0">
                <span>Keluar cepat ↗</span>
            </button>
        </form>
    </aside>

    <div class="flex-1 flex flex-col min-w-0 min-h-screen">

        <header class="h-[84px] bg-white border-b border-brand-border flex items-center justify-between px-[20px] md:px-[36px] shrink-0 sticky top-0 z-30">
            <div class="flex items-center gap-3">
                <button id="kslMenuToggle" class="ksl-menu-toggle" aria-label="Buka navigasi">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
                <p class="text-[13px] text-brand-muted hidden sm:block">Langkah kecil, dukungan berarti.</p>
            </div>
            <div class="flex items-center gap-[18px]">
                <img src="{{ asset('assets/icons/bell.svg') }}" alt="Notifikasi" class="w-[20px] h-[20px]">
                <div class="w-px h-[24px] bg-brand-border"></div>
                <div class="flex items-center gap-[10px]">
                    <div class="w-[34px] h-[34px] rounded-full bg-brand-purpleSoft text-brand-purple flex items-center justify-center text-[12px] font-semibold">
                        {{ $inisial }}
                    </div>
                    <span class="text-[13px] font-semibold hidden md:inline">{{ $namaDepan }}</span>
                </div>
            </div>
        </header>

        @if(session('success'))
            <div class="ksl-alert ksl-alert-success" role="status">
                <img src="{{ asset('assets/icons/check.svg') }}" alt="" class="w-4 h-4 shrink-0">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="ksl-alert ksl-alert-error" role="alert">
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if(isset($errors) && $errors->any())
            <div class="ksl-alert ksl-alert-error" role="alert">
                <ul class="list-disc pl-4">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <main class="flex-1 px-[20px] md:px-[36px] py-[32px]">
            @yield('content')
        </main>

        <footer class="border-t border-brand-border px-[20px] md:px-[36px] py-[22px] flex flex-col sm:flex-row items-center justify-between gap-3 text-[11px] text-brand-muted">
            <p>© 2026 AMANKAN · Bertumbuh dengan dukungan</p>
            <p>Privasi · Pusat bantuan</p>
        </footer>
    </div>

    @stack('scripts')
</body>
</html>
