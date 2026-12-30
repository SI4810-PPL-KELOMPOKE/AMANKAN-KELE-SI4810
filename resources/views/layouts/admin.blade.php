<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#493653">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <title>@yield('title', 'Manajemen Program') - AMANKAN</title>
    <!-- Google Font Inter -->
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
                            draft: '#98601f',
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
    <!-- CSS Admin + Program -->
    @vite([
        'resources/css/dashboard-admin.css',
        'resources/css/program.css',
        'resources/css/verifikasi-peserta.css',
        'resources/css/kehadiran.css',

        'resources/js/dashboard-admin.js',
        'resources/js/program.js',
        'resources/js/verifikasi-peserta.js',
        'resources/js/kehadiran.js',
    ])
    @stack('styles')

</head>
<body class="bg-brand-bg font-sans text-brand-dark antialiased min-h-screen flex">

    <!-- Sidebar Admin -->
    <aside class="w-[244px] h-screen bg-white border-r border-brand-border flex flex-col gap-6 p-5 py-7 shrink-0 sticky top-0 self-start overflow-y-auto">
        <!-- Logo AMANKAN -->
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0">
            <div class="w-[34px] h-[38px] shrink-0">
                <img src="{{ asset('assets/icons/lambang.svg') }}" alt="Lambang AMANKAN" class="w-full h-full object-contain">
            </div>
            <span class="font-bold text-[22px] tracking-[1.4px] text-brand-purple">AMANKAN</span>
        </a>

        <!-- Peran -->
        <div class="flex flex-col gap-1 leading-tight shrink-0">
            <span class="text-[11px] font-normal text-brand-muted tracking-wider">RUANG ADMIN</span>
            <span class="text-[13px] font-semibold text-brand-dark">Pengelola AMANKAN</span>
        </div>

        <!-- Menu Utama -->
        <nav class="flex flex-col gap-1.5 shrink-0 text-[13px]">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 h-[34px] px-3 rounded-lg text-brand-muted hover:bg-brand-bg hover:text-brand-dark transition-colors">
                <img src="{{ asset('assets/icons/layout-dashboard.svg') }}" class="w-[18px] h-[18px] opacity-70">
                <span>Ringkasan</span>
            </a>

            <!-- Lowongan Kerja -->
            <div class="flex flex-col gap-0.5 mt-1">
                <div class="flex items-center gap-2.5 h-[34px] px-3 {{ request()->routeIs('admin.lowongan.*') ? 'bg-brand-purpleLight rounded-[10px] text-brand-purple font-semibold' : 'text-brand-muted' }}">
                    <img src="{{ asset('assets/icons/briefcase-business.svg') }}" class="w-[18px] h-[18px] {{ request()->routeIs('admin.lowongan.*') ? '' : 'opacity-70' }}">
                    <span>Lowongan kerja</span>
                </div>
                <a href="{{ route('admin.lowongan.index') }}" class="{{ request()->routeIs('admin.lowongan.index', 'admin.lowongan.create', 'admin.lowongan.show', 'admin.lowongan.edit', 'admin.lowongan.confirmDelete') ? 'font-semibold text-brand-purple' : 'text-brand-muted hover:text-brand-purple' }} pl-10 pr-2 py-1 rounded-[10px] text-[11px] transition-colors">
                    Daftar lowongan
                </a>
                <a href="{{ route('admin.lowongan.kategori') }}" class="{{ request()->routeIs('admin.lowongan.kategori*') ? 'font-semibold text-brand-purple' : 'text-brand-muted hover:text-brand-purple' }} pl-10 pr-2 py-1 rounded-[10px] text-[11px] transition-colors">
                    Kategori pekerjaan
                </a>
                <a href="{{ route('admin.lowongan.pelamar.semua') }}" class="{{ request()->routeIs('admin.lowongan.pelamar*') ? 'font-semibold text-brand-purple' : 'text-brand-muted hover:text-brand-purple' }} pl-10 pr-2 py-1 rounded-[10px] text-[11px] transition-colors">
                    Pelamar &amp; seleksi
                </a>
            </div>

            <!-- Verifikasi Laporan -->
            <div class="flex flex-col gap-0.5">
                <div class="flex items-center gap-2.5 h-[34px] px-3 {{ request()->routeIs('admin.laporan.*', 'admin.pertanyaan.*') ? 'text-brand-purple font-medium' : 'text-brand-muted' }}">
                    <img src="{{ asset('assets/icons/clipboard-check.svg') }}" class="w-[18px] h-[18px] {{ request()->routeIs('admin.laporan.*', 'admin.pertanyaan.*') ? '' : 'opacity-70' }}">
                    <span>Verifikasi laporan</span>
                </div>
                <a href="{{ route('admin.laporan.index') }}" class="{{ request()->routeIs('admin.laporan.*') ? 'bg-brand-purpleLight font-semibold text-brand-purple' : 'text-brand-muted hover:bg-brand-purpleLight hover:text-brand-purple' }} pl-10 pr-2 py-1.5 rounded-[10px] text-[11px] transition-colors">Daftar laporan</a>
                <a href="{{ route('admin.pertanyaan.index') }}" class="{{ request()->routeIs('admin.pertanyaan.index') ? 'bg-brand-purpleLight font-semibold text-brand-purple' : 'text-brand-muted hover:bg-brand-purpleLight hover:text-brand-purple' }} pl-10 pr-2 py-1.5 rounded-[10px] text-[11px] transition-colors">Pengaturan pertanyaan</a>
                <a href="{{ route('admin.pertanyaan.create') }}" class="{{ request()->routeIs('admin.pertanyaan.create', 'admin.pertanyaan.edit') ? 'bg-brand-purpleLight font-semibold text-brand-purple' : 'text-brand-muted hover:bg-brand-purpleLight hover:text-brand-purple' }} pl-10 pr-2 py-1.5 rounded-[10px] text-[11px] transition-colors">Tambah/edit pertanyaan</a>
            </div>

            <!-- Manajemen Program -->
            <div class="flex flex-col gap-0.5 mt-1">
                <div class="flex items-center gap-2.5 h-[34px] px-3 {{ request()->routeIs('admin.program.*') ? 'text-brand-purple font-medium' : 'text-brand-muted' }}">
                    <img src="{{ asset('assets/icons/sprout.svg') }}" class="w-[18px] h-[18px] {{ request()->routeIs('admin.program.*') ? '' : 'opacity-70' }}">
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
                <div class="flex items-center gap-2.5 h-[34px] px-3
                    {{ request()->routeIs('admin.verifikasi-peserta.*') ? 'text-brand-purple font-medium' : 'text-brand-muted' }}">
                    <img src="{{ asset('assets/icons/users.svg') }}"
                        class="w-[18px] h-[18px] {{ request()->routeIs('admin.verifikasi-peserta.*') ? '' : 'opacity-70' }}">
                    <span>Peserta</span>
                </div>

                <a href="{{ route('admin.verifikasi-peserta.index') }}"
                class="{{ request()->routeIs('admin.verifikasi-peserta.index') || request()->routeIs('admin.verifikasi-peserta.show') ? 'bg-brand-purpleLight font-semibold text-brand-purple' : 'text-brand-muted hover:bg-brand-purpleLight hover:text-brand-purple' }} pl-10 pr-2 py-1.5 rounded-[10px] text-[11px] transition-colors">
                    Daftar peserta
                </a>

                <a href="{{ route('admin.verifikasi-peserta.kehadiran') }}"
                class="{{ request()->routeIs('admin.verifikasi-peserta.kehadiran') ? 'bg-brand-purpleLight font-semibold text-brand-purple' : 'text-brand-muted hover:bg-brand-purpleLight hover:text-brand-purple' }} pl-10 pr-2 py-1.5 rounded-[10px] text-[11px] transition-colors">
                    Kehadiran
                </a>
            </div>


            <!-- Jadwal Konsultasi (UC-19) -->
            <div class="flex flex-col gap-0.5 mt-1">
                <div class="flex items-center gap-2.5 h-[34px] px-3 {{ request()->routeIs('admin.jadwal.*') ? 'text-brand-purple font-medium' : 'text-brand-muted' }}">
                    <img src="{{ asset('assets/icons/calendar-days.svg') }}" class="w-[18px] h-[18px] {{ request()->routeIs('admin.jadwal.*') ? '' : 'opacity-70' }}">
                    <span>Jadwal konsultasi</span>
                </div>
                <a href="{{ route('admin.jadwal.index') }}" class="{{ request()->routeIs('admin.jadwal.index', 'admin.jadwal.edit') ? 'bg-brand-purpleLight font-semibold text-brand-purple' : 'text-brand-muted hover:bg-brand-purpleLight hover:text-brand-purple' }} pl-10 pr-2 py-1.5 rounded-[10px] text-[11px] transition-colors">
                    Jadwal psikolog
                </a>
                <a href="{{ route('admin.jadwal.create') }}" class="{{ request()->routeIs('admin.jadwal.create') ? 'bg-brand-purpleLight font-semibold text-brand-purple' : 'text-brand-muted hover:bg-brand-purpleLight hover:text-brand-purple' }} pl-10 pr-2 py-1.5 rounded-[10px] text-[11px] transition-colors">
                    Tambah jadwal
                </a>
            </div>

            <!-- Layanan Bantuan (ADM-03) -->
            <div class="flex flex-col gap-0.5 mt-1">
                <div class="flex items-center gap-2.5 h-[34px] px-3 {{ request()->routeIs('admin.layanan.*', 'admin.jenis-bantuan-darurat.*') ? 'text-brand-purple font-medium' : 'text-brand-muted' }}">
                    <img src="{{ asset('assets/icons/phone.svg') }}" class="w-[18px] h-[18px] {{ request()->routeIs('admin.layanan.*', 'admin.jenis-bantuan-darurat.*') ? '' : 'opacity-70' }}">
                    <span>Layanan bantuan</span>
                </div>
                <a href="{{ route('admin.layanan.index') }}" class="{{ request()->routeIs('admin.layanan.index') ? 'bg-brand-purpleLight font-semibold text-brand-purple' : 'text-brand-muted hover:bg-brand-purpleLight hover:text-brand-purple' }} pl-10 pr-2 py-1.5 rounded-[10px] text-[11px] transition-colors">
                    Direktori layanan
                </a>
                <a href="{{ route('admin.layanan.create') }}" class="{{ request()->routeIs('admin.layanan.create', 'admin.layanan.edit') ? 'bg-brand-purpleLight font-semibold text-brand-purple' : 'text-brand-muted hover:bg-brand-purpleLight hover:text-brand-purple' }} pl-10 pr-2 py-1.5 rounded-[10px] text-[11px] transition-colors">
                    Layanan &amp; kontak darurat
                </a>
                <a href="{{ route('admin.jenis-bantuan-darurat.index') }}"
                   class="pl-10 pr-2 py-1.5 rounded-[10px] text-[11px] {{ request()->routeIs('admin.jenis-bantuan-darurat.*') ? 'bg-brand-purpleLight font-semibold text-brand-purple' : 'text-brand-muted hover:bg-brand-bg' }}">
                    Jenis bantuan darurat
                </a>
                <a href="#" class="pl-10 pr-2 py-1.5 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-bg transition-colors">
                    Pengajuan bantuan
                </a>
            </div>

            <a href="{{ route('admin.artikel.index') }}" class="flex items-center gap-2.5 h-[34px] px-3 text-brand-muted hover:bg-brand-bg hover:text-brand-dark rounded-lg transition-colors">
                <img src="{{ asset('assets/icons/book-open.svg') }}" class="w-[18px] h-[18px] opacity-70">
                <span>Artikel</span>
            </a>

            <!-- Komunitas -->
            <div class="flex flex-col mt-1">
                <a href="{{ url('/admin/komunitas') }}" class="flex items-center gap-2.5 h-[34px] px-3 text-brand-muted hover:bg-brand-bg rounded-lg">
                    <img src="{{ asset('assets/icons/heart-handshake.svg') }}" class="w-[18px] h-[18px]" alt="Komunitas">
                    <span>Komunitas</span>
                </a>
                <a href="{{ route('adminkomunitas.index') }}" class="{{ request()->routeIs('adminkomunitas.index') ? 'bg-brand-purpleLight font-semibold text-brand-purple' : 'text-brand-muted hover:bg-brand-purpleLight hover:text-brand-purple' }} pl-10 pr-2 py-1.5 rounded-[10px] text-[11px] transition-colors">
                    Daftar Komunitas
                </a>

                <a href="{{ route('adminkomunitas.create') }}" class="{{ request()->routeIs('adminkomunitas.create') ? 'bg-brand-purpleLight font-semibold text-brand-purple' : 'text-brand-muted hover:bg-brand-purpleLight hover:text-brand-purple' }} pl-10 pr-2 py-1.5 rounded-[10px] text-[11px] transition-colors">
                    Tambah Komunitas
                </a>

                <a href="{{ route('adminkomunitas.permintaan.semua') }}" class="{{ request()->routeIs('adminkomunitas.permintaan.semua') ? 'bg-brand-purpleLight font-semibold text-brand-purple' : 'text-brand-muted hover:bg-brand-purpleLight hover:text-brand-purple' }} pl-10 pr-2 py-1.5 rounded-[10px] text-[11px] transition-colors">
                    Permintaan anggota
                </a>
            </div>

            <div class="flex items-center gap-2.5 h-[34px] px-3 text-brand-muted hover:bg-brand-bg rounded-lg">
                <img src="{{ asset('assets/icons/message-square-warning.svg') }}" class="w-[18px] h-[18px] opacity-70">
                <span>Pengaduan</span>
            </div>

            <a href="{{ route('admin.profil.index') }}" class="{{ request()->routeIs('admin.profil.*') ? 'bg-brand-purpleLight font-semibold text-brand-purple' : 'text-brand-muted hover:bg-brand-bg' }} flex items-center gap-2.5 h-[34px] px-3 rounded-lg transition-colors">
                <img src="{{ asset('assets/icons/user-round.svg') }}" class="w-[18px] h-[18px] {{ request()->routeIs('admin.profil.*') ? '' : 'opacity-70' }}">
                <span>Profil</span>
            </a>
        </nav>

        <!-- Pengingat Privasi -->
        <div class="bg-brand-greenLight p-4 rounded-[12px] flex flex-col gap-2 mt-auto shrink-0">
            <div class="w-5 h-5 shrink-0">
                <img src="{{ asset('assets/icons/perlindungan-privasi.svg') }}" class="w-full h-full object-contain">
            </div>
            <p class="text-[12px] font-semibold text-brand-dark leading-snug">Ruangmu, kendalimu.</p>
            <p class="text-[12px] font-normal text-brand-muted leading-relaxed">Bagikan hanya yang kamu rasa nyaman.</p>
        </div>

        <form action="{{ route('admin.logout') }}" method="POST" class="inline pt-1 shrink-0">
            @csrf
            <button type="submit" class="text-[13px] text-brand-dark hover:text-brand-purple transition-colors cursor-pointer bg-transparent border-0 p-0 font-normal">
                Keluar cepat ↗
            </button>
        </form>
    </aside>

    <!-- Area Kerja Utama -->
    <main class="flex-1 flex flex-col min-w-0">
        <!-- Topbar -->
        <header class="h-[84px] bg-white border-b border-brand-border flex items-center justify-between px-9 shrink-0">
            <p class="text-[13px] text-brand-muted">Langkah kecil, dukungan berarti.</p>

            <div class="flex items-center gap-4">
        

                <button class="w-5 h-5 flex items-center justify-center text-brand-muted hover:text-brand-dark">
                    <img src="{{ asset('assets/icons/notifikasi.svg') }}" class="w-4 h-4 object-contain">
                </button>

                <div class="w-px h-6 bg-brand-border"></div>
                <a href="{{ route('admin.profil.index') }}" class="flex items-center gap-2.5 cursor-pointer hover:opacity-85 transition-opacity">
                    <div class="w-[34px] h-[34px] rounded-full bg-brand-purpleSoft flex items-center justify-center text-brand-purple text-[12px] font-semibold">
                        {{ strtoupper(substr(auth('admin')->user()->nama_admin ?? 'AD', 0, 2)) }}
                    </div>
                    <span class="text-[13px] font-semibold text-brand-dark">{{ auth('admin')->user()->nama_admin ?? 'Administrator' }}</span>
                    <span class="text-[14px] text-brand-purple">⌄</span>
                </a>
            </div>
        </header>

        <!-- Pesan Notifikasi Sukses Flash -->
        @if(session('success'))
        <div class="mx-9 mt-6 p-4 bg-brand-greenLight border border-[#d2e2d6] text-brand-green rounded-xl text-sm font-medium flex items-center justify-between shadow-sm">
            <div class="flex items-center gap-2.5">
                <span class="font-bold">✓</span>
                <span>{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-brand-muted hover:text-brand-dark text-sm px-1.5 py-0.5 rounded">✕</button>
        </div>
        @endif

        <!-- Pesan Notifikasi Error Flash (Misal Aturan Bisnis UC-14) -->
        @if(session('error'))
        <div class="mx-9 mt-6 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm font-medium flex items-center justify-between shadow-sm">
            <div class="flex items-center gap-2.5">
                <span class="font-bold">⚠</span>
                <span>{{ session('error') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-800 text-sm px-1.5 py-0.5 rounded">✕</button>
        </div>
        @endif

        <!-- Konten Halaman Spesifik -->
        @yield('content')

        <!-- Footer -->
        <footer class="mt-auto px-9 py-6 flex justify-between text-[11px] text-brand-muted border-t border-brand-border/60">
            <span>© 2026 AMANKAN · Bertumbuh dengan dukungan</span>
            <span>Privasi · Pusat bantuan</span>
        </footer>
    </main>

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
