
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('partials.pwa-head')

    <title>@yield('title', 'AMANKAN') - AMANKAN</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @stack('styles')
    

    <style>
        :root {
            --purple: #493653;
            --purple-light: #f0eaf3;
            --pink-light: #f8ebed;
            --dark: #342c38;
            --muted: #756c78;
            --border: #e7e0e7;
            --bg: #faf8f6;
            --green-light: #edf3ef;
            --green: #456754;
        }

        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            min-height: 100%;
        }

        body {
            background: var(--bg);
            color: var(--dark);
            font-family: 'Inter', sans-serif;
            font-size: 13px;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button, input, select, textarea {
            font: inherit;
        }

        .app-layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */

        .sidebar {
            width: 244px;
            min-width: 244px;
            height: 100vh;
            position: sticky;
            top: 0;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            padding: 27px 18px 24px;
            background: #fff;
            border-right: 1px solid var(--border);
        }

        .brand {
            height: 38px;
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .brand img {
            width: 34px;
            height: 38px;
            object-fit: contain;
        }

        .brand-name {
            color: var(--purple);
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 1.4px;
        }

        .user-role {
            margin-top: 28px;
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .user-role span {
            color: var(--muted);
            font-size: 11px;
        }

        .user-role strong {
            font-size: 13px;
            font-weight: 600;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-top: 29px;
        }

        .sidebar-link {
            width: 100%;
            height: 44px;
            padding: 0 12px;
            display: flex;
            align-items: center;
            gap: 11px;
            border-radius: 10px;
            color: var(--muted);
            font-size: 13px;
            white-space: nowrap;
        }

        .sidebar-link img,
        .sidebar-link svg {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        .sidebar-link img {
            opacity: .75;
        }

        .sidebar-link svg {
            stroke: currentColor;
            fill: none;
            stroke-width: 1.5;
        }

        .sidebar-link:hover {
            background: var(--bg);
        }

        .sidebar-link.active {
            color: var(--purple);
            background: var(--purple-light);
            font-weight: 600;
        }

        .sidebar-link.active img {
            opacity: 1;
        }

        .sidebar-group {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .sidebar-submenu {
            display: flex;
            flex-direction: column;
            gap: 2px;
            margin-top: 2px;
        }

        .sidebar-sublink {
            display: flex;
            align-items: center;
            padding: 7px 10px 7px 41px;
            border-radius: 10px;
            font-size: 12px;
            color: var(--muted);
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .sidebar-sublink:hover {
            background: var(--purple-light);
            color: var(--purple);
        }

        .sidebar-sublink.active {
            background: var(--purple-light);
            color: var(--purple);
            font-weight: 600;
        }

        .privacy-card {
            margin-top: 27px;
            padding: 16px;
            background: var(--green-light);
            border-radius: 12px;
        }

        .privacy-card img {
            display: block;
            width: 20px;
            height: 20px;
            margin-bottom: 10px;
        }

        .privacy-card strong {
            display: block;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .privacy-card p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.55;
            margin: 0;
        }

        .quick-logout {
            display: flex;
            align-items: center;
            gap: 9px;
            color: var(--dark);
            margin-top: 25px;
            font-size: 13px;
        }

        .quick-logout img {
            width: 18px;
            height: 18px;
        }

        /* AREA UTAMA */

        .main-area {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        /* TOPBAR */

        .topbar {
            height: 84px;
            min-height: 84px;
            background: #fff;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 36px;
        }

        .topbar-message {
            color: var(--muted);
            font-size: 13px;
        }

        .topbar-account {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .sample-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 5px 11px;
            background: var(--purple-light);
            color: var(--purple);
            border-radius: 30px;
            font-size: 11px;
            white-space: nowrap;
        }

        .notification-icon {
            width: 20px;
            height: 20px;
            object-fit: contain;
        }

        .account-divider {
            width: 1px;
            height: 24px;
            background: var(--border);
        }

        .account-avatar {
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: var(--pink-light);
            color: var(--purple);
            font-size: 11px;
            font-weight: 700;
        }

        .account-name {
            font-size: 13px;
            font-weight: 600;
        }

        .account-chevron {
            color: var(--muted);
            margin-left: -6px;
        }

        /* CONTENT */

        .workspace {
            flex: 1;
            width: 100%;
            padding: 34px 36px 0;
            display: flex;
            flex-direction: column;
        }

        .page-footer {
            min-height: 57px;
            padding: 20px 36px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: var(--muted);
            font-size: 11px;
        }

        @media (max-width: 1100px) {
            .sidebar {
                width: 220px;
                min-width: 220px;
            }

            .workspace {
                padding-left: 24px;
                padding-right: 24px;
            }

            .topbar {
                padding-left: 24px;
                padding-right: 24px;
            }
        }

        .mobile-menu-btn,
        .mobile-close-btn,
        .mobile-sidebar-backdrop {
            display: none;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .sidebar-header-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        @media (max-width: 760px) {
            .sidebar {
                position: fixed;
                top: 0;
                left: 0;
                bottom: 0;
                width: 264px;
                min-width: 264px;
                z-index: 1000;
                transform: translateX(-100%);
                transition: transform 0.25s ease;
                box-shadow: 4px 0 24px rgba(52, 44, 56, 0.16);
            }

            .sidebar.is-open {
                transform: translateX(0);
            }

            .mobile-sidebar-backdrop.is-open {
                display: block;
                position: fixed;
                inset: 0;
                background: rgba(31, 24, 38, 0.42);
                z-index: 999;
            }

            .mobile-menu-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 38px;
                height: 38px;
                border-radius: 10px;
                border: 1px solid var(--border);
                background: #fff;
                color: var(--dark);
                cursor: pointer;
                flex-shrink: 0;
            }

            .mobile-close-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 32px;
                height: 32px;
                border-radius: 8px;
                border: 1px solid var(--border);
                background: var(--bg);
                color: var(--muted);
                cursor: pointer;
                font-size: 14px;
            }

            .topbar {
                height: 68px;
                min-height: 68px;
                padding: 0 16px;
            }

            .topbar-message {
                font-size: 12px;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .workspace {
                padding: 22px 16px 0;
            }

            .page-footer {
                padding: 20px 16px;
                gap: 10px;
                flex-wrap: wrap;
            }

            .account-name,
            .account-divider,
            .account-chevron {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="mobile-sidebar-backdrop" id="mobileSidebarBackdrop"></div>

<div class="app-layout">

    <aside class="sidebar" id="penggunaSidebar">

        <div class="sidebar-header-row">
            <a href="{{ route('home') }}" class="brand">
                <img src="{{ asset('assets/icons/lambang.svg') }}" alt="AMANKAN">
                <span class="brand-name">AMANKAN</span>
            </a>
            <button type="button" class="mobile-close-btn" id="mobileSidebarClose" aria-label="Tutup menu">✕</button>
        </div>

        <div class="user-role">
            <span>RUANG PENGGUNA</span>
            <strong>Ruang tumbuh bersama</strong>
        </div>

        @php
            $authPengguna = \Illuminate\Support\Facades\Auth::guard('web')->user();
            if (!$authPengguna && session()->has('pengguna_simulasi')) {
                $simData = session('pengguna_simulasi');
                $authPengguna = new \App\Models\Pengguna([
                    'nama_pengguna' => $simData['nama_pengguna'] ?? 'Nara',
                    'email' => $simData['email'] ?? 'nara@email.com',
                ]);
            }
            $displayNamaPengguna = $authPengguna ? $authPengguna->nama_depan : 'Nara';
            $displayInisialPengguna = $authPengguna ? $authPengguna->inisial : 'NR';
        @endphp

        <nav class="sidebar-menu">

            <a href="{{ route('pengguna.dashboard') }}" class="sidebar-link {{ request()->routeIs('pengguna.dashboard') ? 'active' : '' }}">
                <img src="{{ asset('assets/icons/layout-dashboard.svg') }}" alt="">
                <span>Ringkasan</span>
            </a>

            <a href="{{ route('laporan.index') }}" class="sidebar-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                <img src="{{ asset('assets/icons/file-heart.svg') }}" alt="">
                <span>Laporan saya</span>
            </a>

            <div class="sidebar-group">
                <a href="{{ route('pengguna.konsultasi.index') }}"
                   class="sidebar-link {{ request()->routeIs('pengguna.konsultasi.*') ? 'active' : '' }}">
                    <img src="{{ asset('assets/icons/message-square-warning.svg') }}" alt="">
                    <span>Konsultasi</span>
                </a>
                <div class="sidebar-submenu">
                    <a href="{{ route('pengguna.konsultasi.index') }}"
                       class="sidebar-sublink {{ request()->routeIs('pengguna.konsultasi.index', 'pengguna.konsultasi.psikolog') ? 'active' : '' }}">
                        Cari Psikolog
                    </a>
                    <a href="{{ route('pengguna.konsultasi.saya') }}"
                       class="sidebar-sublink {{ request()->routeIs('pengguna.konsultasi.saya', 'pengguna.konsultasi.detail') ? 'active' : '' }}">
                        Konsultasi Saya
                    </a>
                </div>
            </div>

            <a href="{{ route('pengguna.layanan.index') }}" class="sidebar-link {{ request()->routeIs('pengguna.layanan.index', 'pengguna.layanan.show') ? 'active' : '' }}">
                <img src="{{ asset('assets/icons/map-pin.svg') }}" alt="">
                <span>Layanan bantuan</span>
            </a>
            <a href="{{ route('pengguna.layanan.darurat') }}" class="sidebar-link {{ request()->routeIs('pengguna.layanan.darurat') ? 'active' : '' }}">
                <img src="{{ asset('assets/icons/phone.svg') }}" alt="">
                <span>Bantuan darurat</span>
            </a>


<div class="sidebar-group">
    <a href="{{ route('pengguna.program.index') }}"
       class="sidebar-link {{ request()->routeIs('pengguna.program.*') ? 'active' : '' }}">

        <img src="{{ asset('assets/icons/sprout.svg') }}"
             alt=""
             width="18"
             height="18">

        <span>Program Pemberdayaan</span>
    </a>

                <div class="sidebar-submenu">
                    <a href="{{ route('pengguna.program.index') }}"
                    class="sidebar-sublink {{ request()->routeIs('pengguna.program.index', 'pengguna.program.create') ? 'active' : '' }}">
                        Overview Program
                    </a>

                    <a href="{{ route('pengguna.program.riwayat') }}"
                    class="sidebar-sublink {{ request()->routeIs('pengguna.program.riwayat') ? 'active' : '' }}">
                        Riwayat Pendaftaran
                    </a>
                </div>
            </div>


            <div class="sidebar-group">
                <a href="{{ route('pengguna.komunitas.index') }}"
                   class="sidebar-link {{ request()->routeIs('pengguna.komunitas.*') ? 'active' : '' }}">
                    <img src="{{ asset(request()->routeIs('pengguna.komunitas.*') ? 'assets/icons/users-active.svg' : 'assets/icons/users.svg') }}" alt="">
                    <span>Komunitas</span>
                </a>
                <div class="sidebar-submenu">
                    <a href="{{ route('pengguna.komunitas.index') }}"
                       class="sidebar-sublink {{ request()->routeIs('pengguna.komunitas.index', 'pengguna.komunitas.show') ? 'active' : '' }}">
                        Daftar Komunitas
                    </a>
                    <a href="{{ route('pengguna.komunitas.ajukan.semua') }}"
                       class="sidebar-sublink {{ request()->routeIs('pengguna.komunitas.ajukan*') ? 'active' : '' }}">
                        Ajukan Keanggotaan
                    </a>
                    <a href="{{ route('pengguna.komunitas.saya') }}"
                       class="sidebar-sublink {{ request()->routeIs('pengguna.komunitas.saya*') ? 'active' : '' }}">
                        Komunitas Saya
                    </a>
                </div>
            </div>

            <a href="{{ route('edukasi.index') }}" class="sidebar-link {{ request()->routeIs('edukasi.*') ? 'active' : '' }}">
                <img src="{{ asset('assets/icons/book-open.svg') }}" alt="">
                <span>Artikel edukasi</span>
            </a>

            <div class="sidebar-group">
                <a href="{{ route('pengguna.jurnal.index') }}"
                   class="sidebar-link {{ request()->routeIs('pengguna.jurnal.*') ? 'active' : '' }}">
                    <img src="{{ asset('assets/icons/notebook-pen.svg') }}" alt="">
                    <span>Jurnal pribadi</span>
                </a>
                <div class="sidebar-submenu">
                    <a href="{{ route('pengguna.jurnal.index') }}"
                       class="sidebar-sublink {{ request()->routeIs('pengguna.jurnal.index', 'pengguna.jurnal.show', 'pengguna.jurnal.edit') ? 'active' : '' }}">
                        Daftar Jurnal
                    </a>
                    <a href="{{ route('pengguna.jurnal.create') }}"
                       class="sidebar-sublink {{ request()->routeIs('pengguna.jurnal.create') ? 'active' : '' }}">
                        Tambah Jurnal
                    </a>
                </div>
            </div>

            <div class="sidebar-group">
                <a href="{{ route('pengguna.target.index') }}"
                   class="sidebar-link {{ request()->routeIs('pengguna.target.*') ? 'active' : '' }}">
                    <img src="{{ asset('assets/icons/target.svg') }}" alt="">
                    <span>Target pribadi</span>
                </a>
                <div class="sidebar-submenu">
                    <a href="{{ route('pengguna.target.index') }}"
                       class="sidebar-sublink {{ request()->routeIs('pengguna.target.index', 'pengguna.target.edit') ? 'active' : '' }}">
                        Daftar Target
                    </a>
                    <a href="{{ route('pengguna.target.create') }}"
                       class="sidebar-sublink {{ request()->routeIs('pengguna.target.create') ? 'active' : '' }}">
                        Tambah Target
                    </a>
                </div>
            </div>

            <a href="{{ route('lowongan.index') }}"
               class="sidebar-link {{ request()->routeIs('lowongan.*') ? 'active' : '' }}">
                <img src="{{ asset('assets/icons/briefcase-business.svg') }}" alt="">
                <span>Lowongan kerja</span>
            </a>

            <a href="{{ route('pengguna.ulasan.index') }}" class="sidebar-link {{ request()->routeIs('pengguna.ulasan.*') ? 'active' : '' }}">
                <svg viewBox="0 0 24 24">
                    <path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.6l6.2-.9L12 3Z"/>
                </svg>
                <span>Ulasan program</span>
            </a>

        </nav>

        <div class="privacy-card">
            <img src="{{ asset('assets/icons/shield-check.svg') }}" alt="">
            <strong>Ruangmu, kendalimu.</strong>
            <p>Bagikan hanya yang kamu rasa nyaman.</p>
        </div>

        <form action="{{ route('logout') }}" method="POST" style="margin:0;">
            @csrf
            <button type="submit" class="quick-logout" style="background:none;border:none;padding:0;cursor:pointer;width:100%;text-align:left;">
                <img src="{{ asset('assets/icons/log-out.svg') }}" alt="">
                <span>Keluar cepat ↗</span>
            </button>
        </form>

    </aside>


    <div class="main-area">

        <header class="topbar">

            <div class="topbar-left">
                <button type="button" class="mobile-menu-btn" id="mobileSidebarOpen" aria-label="Buka menu">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <line x1="3" y1="12" x2="21" y2="12"/>
                        <line x1="3" y1="18" x2="21" y2="18"/>
                    </svg>
                </button>
                <span class="topbar-message">
                    Langkah kecil, dukungan berarti.
                </span>
            </div>

            <div class="topbar-account">

                <img
                    src="{{ asset('assets/icons/bell.svg') }}"
                    class="notification-icon"
                    alt="Notifikasi"
                >

                <span class="account-divider"></span>

                <div class="account-avatar">{{ $displayInisialPengguna }}</div>

                <span class="account-name">{{ $displayNamaPengguna }}</span>

                <form action="{{ route('logout') }}" method="POST" style="margin:0;display:inline-flex;align-items:center;">
                    @csrf
                    <button type="submit" title="Keluar dari akun" style="background:none;border:none;padding:2px 4px;cursor:pointer;color:var(--muted);font-size:12px;">
                        ⌄
                    </button>
                </form>

            </div>

        </header>


        <div class="workspace">
            @yield('content')
        </div>


        <footer class="page-footer">
            <span>© 2026 AMANKAN · Bertumbuh dengan dukungan</span>
            <span>Privasi · <a href="{{ route('pengguna.layanan.index') }}">Pusat bantuan</a></span>
        </footer>

    </div>

</div>

<script>
    (function () {
        const sidebar = document.getElementById('penggunaSidebar');
        const backdrop = document.getElementById('mobileSidebarBackdrop');
        const btnOpen = document.getElementById('mobileSidebarOpen');
        const btnClose = document.getElementById('mobileSidebarClose');
        if (!sidebar || !backdrop || !btnOpen) return;

        const toggleMenu = (open) => {
            sidebar.classList.toggle('is-open', open);
            backdrop.classList.toggle('is-open', open);
        };

        btnOpen.addEventListener('click', () => toggleMenu(true));
        if (btnClose) btnClose.addEventListener('click', () => toggleMenu(false));
        backdrop.addEventListener('click', () => toggleMenu(false));
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') toggleMenu(false);
        });
    })();
</script>
@stack('scripts')
@include('partials.pwa-register')

</body>
</html>