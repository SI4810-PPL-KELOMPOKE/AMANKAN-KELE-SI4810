<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#493653">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <title>@yield('title', 'Laporan Kekerasan') - AMANKAN</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS (sama seperti layout admin) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        amk: {
                            primary: '#5c2474',
                            primaryHover: '#481b5c',
                            brand: '#493653',
                            accent: '#b57588',
                            ink: '#1f1826',
                            muted: '#675e70',
                            light: '#90869a',
                            line: '#ece3ef',
                            input: '#ded3e3',
                            body: '#f8f6f9',
                            soft: '#faf6fb',
                            purpleBg: '#f5eefa',
                            purpleBorder: '#e4d2ee',
                            roseBg: '#fdf1f3',
                            roseBorder: '#f8d5db',
                            roseText: '#9a1e36',
                            sageBg: '#ebf5ee',
                            sageBorder: '#cee5d6',
                            sageText: '#1d6438',
                            amberBg: '#fef7e8',
                            amberBorder: '#fde2b4',
                            amberText: '#8d5c07',
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    boxShadow: {
                        card: '0 1px 3px rgba(31,24,38,0.04), 0 3px 8px rgba(31,24,38,0.02)',
                        modal: '0 18px 42px rgba(31,24,38,0.16)',
                    }
                }
            }
        }
    </script>

    <!-- Komponen Tailwind yang sering dipakai ulang (input & tombol) -->
    <style type="text/tailwindcss">
        @layer components {
            .amk-input {
                @apply w-full rounded-[10px] border border-amk-input bg-white px-[13px] py-[9px] text-[13.5px] text-amk-ink outline-none transition focus:border-amk-primary focus:ring-[3px] focus:ring-amk-primary/10;
            }
            .amk-btn-primary {
                @apply inline-flex items-center justify-center gap-[7px] rounded-[10px] border border-amk-primary bg-amk-primary px-5 py-[9px] text-[13.5px] font-semibold text-white transition hover:border-amk-primaryHover hover:bg-amk-primaryHover active:scale-[0.99];
            }
            .amk-btn-secondary {
                @apply inline-flex items-center justify-center gap-[7px] rounded-[10px] border border-amk-input bg-white px-[18px] py-[9px] text-[13.5px] font-semibold text-[#463b4f] transition hover:border-[#cdbecf] hover:bg-[#fbf7fd] hover:text-amk-ink;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="bg-amk-body font-sans text-amk-ink antialiased leading-normal">

<div class="flex min-h-screen w-full">

    <!-- SIDEBAR (DESKTOP) -->
    <aside class="hidden lg:flex w-64 min-w-[256px] bg-white border-r border-amk-line flex-col px-4 py-[22px] sticky top-0 h-screen overflow-y-auto z-50">
        <div class="mb-2">
            <a href="{{ route('laporan.index') }}" class="inline-flex items-center gap-2.5">
                <span class="inline-grid w-[30px] h-[34px] place-items-center shrink-0" aria-hidden="true">
                    <img src="{{ asset('assets/icons/lambang.svg') }}" alt="Logo AMANKAN" class="w-full h-full object-contain">
                </span>
                <span class="text-xl font-extrabold tracking-[0.08em] text-amk-brand">
                    AMAN<span class="text-amk-accent">KAN</span>
                </span>
            </a>

            <div class="mt-3.5 px-3 py-2 bg-amk-soft border border-amk-line rounded-md">
                <div class="text-[10px] font-extrabold tracking-[0.08em] text-amk-light uppercase mb-0.5">RUANG PENGGUNA</div>
                <div class="text-xs font-semibold text-amk-ink">Ruang tumbuh bersama</div>
            </div>
        </div>

        @php
            $navBase   = 'flex items-center gap-3 px-3 py-2 rounded-md text-[13px] font-medium text-[#574d60] transition hover:bg-[#f8f3fa] hover:text-amk-primary [&>svg]:w-[17px] [&>svg]:h-[17px] [&>svg]:stroke-2 [&>svg]:shrink-0 [&>svg]:text-[#8c8194] hover:[&>svg]:text-amk-primary';
            $navActive = '!bg-[#f4e9f7] !text-amk-primary !font-bold [&>svg]:!text-amk-primary';
        @endphp

        <nav class="flex flex-col gap-[3px] my-3.5 flex-1">
            <a href="#" class="{{ $navBase }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="14" y="3" rx="1"/><rect width="7" height="7" x="14" y="14" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/></svg>
                <span>Ringkasan</span>
            </a>
            <a href="{{ route('laporan.index') }}" class="{{ $navBase }} {{ request()->routeIs('laporan.*') ? $navActive : '' }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                <span>Laporan saya</span>
            </a>
            <a href="#" class="{{ $navBase }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                <span>Konsultasi</span>
            </a>
            <a href="#" class="{{ $navBase }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                <span>Bantuan darurat</span>
            </a>
            <a href="#" class="{{ $navBase }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                <span>Program pemberdayaan</span>
            </a>
            <a href="#" class="{{ $navBase }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                <span>Komunitas</span>
            </a>
            <a href="#" class="{{ $navBase }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"/><path d="M6 6h10M6 10h10"/></svg>
                <span>Artikel edukasi</span>
            </a>
            <a href="#" class="{{ $navBase }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
                <span>Jurnal pribadi</span>
            </a>
            <a href="#" class="{{ $navBase }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
                <span>Target pribadi</span>
            </a>
            <a href="#" class="{{ $navBase }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect width="20" height="14" x="2" y="7" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                <span>Lowongan kerja</span>
            </a>
            <a href="#" class="{{ $navBase }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                <span>Ulasan program</span>
            </a>
            <a href="#" class="{{ $navBase }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                <span>Pengaduan &amp; masukan</span>
            </a>
            <a href="#" class="{{ $navBase }}">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                <span>Profil &amp; pengaturan</span>
            </a>
        </nav>

        <div class="mt-auto flex flex-col gap-3 pt-3.5 border-t border-amk-line">
            <div class="bg-amk-soft border border-[#ebdfef] rounded-[10px] px-3.5 py-3">
                <svg class="w-4 h-4 text-amk-primary mb-1.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                <h4 class="text-xs font-bold text-amk-primary mb-1">Ruangmu, kendalimu.</h4>
                <p class="text-[11px] text-amk-muted leading-[1.45]">Bagikan hanya yang kamu rasa nyaman. Jurnal &amp; target: ruang pribadi pengguna.</p>
            </div>

            <button type="button" id="btnQuickExit" title="Langsung tutup & arahkan ke halaman aman"
                    class="flex items-center justify-between px-3 py-[9px] bg-[#fff1f3] border border-[#fad3db] rounded-md text-amk-roseText text-[12.5px] font-semibold cursor-pointer transition hover:bg-[#ffe3e8]">
                <span>Keluar cepat</span>
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>
            </button>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- MOBILE TOPBAR -->
        <header class="flex lg:hidden justify-between items-center px-[18px] py-3 bg-white border-b border-amk-line">
            <a href="{{ route('laporan.index') }}" class="inline-flex items-center gap-2.5">
                <span class="inline-grid w-[26px] h-[30px] place-items-center shrink-0" aria-hidden="true">
                    <img src="{{ asset('assets/icons/lambang.svg') }}" alt="Logo AMANKAN" class="w-full h-full object-contain">
                </span>
                <span class="text-base font-extrabold tracking-[0.08em] text-amk-brand">
                    AMAN<span class="text-amk-accent">KAN</span>
                </span>
            </a>

            <div class="flex items-center gap-2">
                <button type="button" id="btnSampleDataMobile"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-amk-primary bg-[#f6ecf8] border border-[#e3d2ea] rounded-md transition hover:bg-[#eedef2] [&.active]:bg-[#eedef2]">
                    Data contoh
                </button>
                <button type="button" id="btnQuickExitMobile" title="Keluar cepat"
                        class="w-[34px] h-[34px] inline-flex items-center justify-center rounded-md border border-amk-line bg-white text-[#554d5c] hover:bg-[#fbf8fc]">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                </button>
            </div>
        </header>

        <!-- DESKTOP TOPBAR -->
        <header class="hidden lg:flex justify-between items-center px-8 py-3.5 bg-white border-b border-amk-line">
            <div class="text-[13px] font-medium text-amk-muted">
                Langkah kecil, dukungan berarti.
            </div>

            <div class="flex items-center gap-3">
                <button type="button" id="btnSampleDataDesktop"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold text-amk-primary bg-[#f6ecf8] border border-[#e3d2ea] rounded-md transition hover:bg-[#eedef2] [&.active]:bg-[#eedef2]">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                    <span>Data contoh</span>
                </button>

                <button type="button" title="Notifikasi"
                        class="relative w-[34px] h-[34px] inline-flex items-center justify-center rounded-md border border-amk-line bg-white text-[#554d5c] hover:bg-[#fbf8fc]">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
                    <span class="absolute top-[7px] right-[7px] w-1.5 h-1.5 bg-amk-roseText rounded-full"></span>
                </button>

                <div class="flex items-center gap-2 py-1 pl-1 pr-2.5 bg-amk-soft border border-amk-line rounded-full text-[12.5px] font-semibold text-amk-ink cursor-pointer">
                    <div class="w-[26px] h-[26px] rounded-full bg-amk-primary text-white flex items-center justify-center text-[11px] font-bold">NR</div>
                    <span>Nara</span>
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg>
                </div>
            </div>
        </header>

        <!-- MAIN PAGE CONTAINER -->
        <main class="flex-1 w-full max-w-[1240px] mx-auto px-4 pt-[18px] pb-20 lg:px-9 lg:py-7">
            @yield('content')
        </main>

        <!-- FOOTER -->
        <footer class="flex flex-col sm:flex-row gap-1 justify-between items-center px-4 lg:px-9 py-[18px] text-xs text-amk-light border-t border-amk-line bg-white mb-16 lg:mb-0">
            <div>© 2026 AMANKAN · Bertumbuh dengan dukungan</div>
            <div>
                <a href="#" class="text-amk-primary hover:text-amk-primaryHover">Privasi</a> ·
                <a href="#" class="text-amk-primary hover:text-amk-primaryHover">Pusat bantuan</a>
            </div>
        </footer>
    </div>

    <!-- MOBILE BOTTOM NAVIGATION -->
    @php
        $mobileNav = 'flex flex-col items-center gap-[3px] px-2 py-1 text-[10.5px] font-semibold text-amk-light [&>svg]:w-5 [&>svg]:h-5';
    @endphp
    <nav class="flex lg:hidden fixed bottom-0 inset-x-0 bg-white border-t border-amk-line px-3 py-1.5 z-[100] justify-around">
        <a href="#" class="{{ $mobileNav }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
            <span>Beranda</span>
        </a>
        <a href="{{ route('laporan.index') }}" class="{{ $mobileNav }} !text-amk-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
            <span>Laporan</span>
        </a>
        <a href="#" class="{{ $mobileNav }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            <span>Konsultasi</span>
        </a>
        <a href="#" class="{{ $mobileNav }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            <span>Lainnya</span>
        </a>
    </nav>

</div>

<!-- SCRIPT JS -->
<script src="{{ asset('js/laporan.js') }}"></script>
<script>
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/sw.js').catch(() => {});
        });
    }
</script>
@stack('scripts')
</body>
</html>
