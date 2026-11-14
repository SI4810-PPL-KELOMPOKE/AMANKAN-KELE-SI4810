<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Permintaan Anggota — AMANKAN</title>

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

    <style>
        {!! file_get_contents(resource_path('css/komunitas.css')) !!}
    </style>
</head>

<body class="bg-brand-bg font-sans text-brand-dark antialiased min-h-screen flex">

    <!-- SIDEBAR -->
    <aside class="sidebar-admin w-[244px] bg-white border-r border-brand-border flex flex-col gap-7 px-5 py-[30px] shrink-0 min-h-screen sticky top-0 self-start">
        <!-- Logo AMANKAN -->
        <a href="{{ url('/') }}" class="flex items-center gap-2.5">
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

        <!-- Menu Navigasi -->
        <nav class="flex flex-col gap-[3px] flex-1 text-[13px]">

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

            <!-- Komunitas (aktif) -->
            <div class="flex flex-col mt-1">
                <a href="{{ route('adminkomunitas.index') }}" class="flex items-center gap-2.5 min-h-[42px] px-3 py-1 rounded-[10px] text-brand-purple font-semibold">
                    <img src="{{ asset('assets/icons/heart-handshake.svg') }}" class="w-[18px] h-[18px]" alt="Komunitas">
                    <span>Komunitas</span>
                </a>
                <a href="{{ route('adminkomunitas.index') }}" class="pl-10 pr-2 py-1.5 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-purpleLight hover:text-brand-purple transition-colors">
                    Daftar Komunitas
                </a>
                <a href="{{ route('adminkomunitas.create') }}" class="pl-10 pr-2 py-1.5 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-purpleLight hover:text-brand-purple transition-colors">
                    Tambah Komunitas
                </a>
                <a href="{{ route('adminkomunitas.permintaan.semua') }}" class="bg-brand-purpleLight pl-10 pr-2 py-1.5 rounded-[10px] text-[11px] font-semibold text-brand-purple">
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
            <p class="font-semibold text-[12px] text-brand-dark leading-[1.55]">Ruangmu, kendalimu.</p>
            <p class="font-normal text-[12px] text-brand-muted leading-[1.55]">
                Identitas anonim dilindungi. Catatan klinis dan jurnal tidak tersedia.
            </p>
        </div>

        <!-- Keluar Cepat -->
        <a href="#" class="flex items-center gap-2.5 px-3 py-2 rounded-[10px] text-brand-muted text-[13px] hover:bg-brand-bg">
            <img src="{{ asset('assets/icons/log-out.svg') }}" class="w-[18px] h-[18px] opacity-70" alt="Keluar">
            <span>Keluar</span>
        </a>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 flex flex-col min-h-screen">

        <!-- TOP BAR -->
        <header class="bg-white border-b border-brand-border px-8 py-4 flex items-center justify-between sticky top-0 z-10">
            <div class="flex flex-col gap-0.5">
                <nav class="text-[11px] text-brand-muted" aria-label="Breadcrumb">
                    <span>Admin</span>
                    <span class="mx-1">/</span>
                    <a href="{{ route('adminkomunitas.index') }}" class="hover:text-brand-purple">Komunitas</a>
                    <span class="mx-1">/</span>
                    <span class="text-brand-purple font-medium">Permintaan Anggota</span>
                </nav>
                <h1 class="text-[18px] font-semibold text-brand-dark leading-tight">Permintaan Anggota</h1>
            </div>
            <div class="flex items-center gap-3">
                <div class="relative">
                    <img src="{{ asset('assets/icons/search.svg') }}" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-brand-muted" alt="">
                    <input
                        id="searchKomunitas"
                        type="text"
                        placeholder="Cari komunitas..."
                        class="pl-9 pr-4 py-2 text-[13px] border border-brand-border rounded-[10px] bg-brand-bg focus:outline-none focus:ring-2 focus:ring-brand-purple/30 w-56"
                    >
                </div>
            </div>
        </header>

        <!-- PAGE BODY -->
        <div class="flex-1 px-8 py-6">

            <!-- Info banner -->
            <div class="mb-5 p-4 bg-brand-purpleLight rounded-[12px] flex items-start gap-3">
                <img src="{{ asset('assets/icons/info-shield.svg') }}" class="w-5 h-5 mt-0.5 shrink-0" alt="">
                <p class="text-[13px] text-brand-purple leading-[1.6]">
                    Pilih komunitas untuk melihat dan mengelola permintaan keanggotaan yang masih menunggu persetujuan.
                </p>
            </div>

            <!-- Summary stats -->
            <div class="grid grid-cols-3 gap-4 mb-6">
                <div class="bg-white rounded-[12px] border border-brand-border px-5 py-4 flex flex-col gap-1">
                    <span class="text-[11px] text-brand-muted uppercase tracking-wider">Total Komunitas</span>
                    <span class="text-[26px] font-semibold text-brand-dark">{{ $komunitasList->count() }}</span>
                </div>
                <div class="bg-white rounded-[12px] border border-brand-border px-5 py-4 flex flex-col gap-1">
                    <span class="text-[11px] text-brand-muted uppercase tracking-wider">Total Permintaan Menunggu</span>
                    <span class="text-[26px] font-semibold text-brand-purple">{{ $komunitasList->sum('total_menunggu') }}</span>
                </div>
                <div class="bg-white rounded-[12px] border border-brand-border px-5 py-4 flex flex-col gap-1">
                    <span class="text-[11px] text-brand-muted uppercase tracking-wider">Total Anggota Aktif</span>
                    <span class="text-[26px] font-semibold text-brand-green">{{ $komunitasList->sum('total_anggota') }}</span>
                </div>
            </div>

            <!-- Daftar Komunitas -->
            @if($komunitasList->isEmpty())
                <div class="bg-white rounded-[16px] border border-brand-border p-12 text-center">
                    <img src="{{ asset('assets/icons/heart-handshake.svg') }}" class="w-12 h-12 mx-auto mb-4 opacity-30" alt="">
                    <p class="text-brand-muted text-[14px]">Belum ada komunitas yang terdaftar.</p>
                    <a href="{{ route('adminkomunitas.create') }}" class="mt-4 inline-block text-[13px] text-brand-purple font-medium hover:underline">
                        + Tambah Komunitas
                    </a>
                </div>
            @else
                <div id="listKomunitas" class="grid grid-cols-1 gap-3">
                    @foreach($komunitasList as $komunitas)
                        <a
                            href="{{ route('adminkomunitas.permintaan', $komunitas->id_komunitas) }}"
                            class="komunitas-card bg-white rounded-[14px] border border-brand-border px-6 py-5 flex items-center justify-between gap-4 hover:border-brand-purple hover:shadow-sm transition-all group"
                            data-nama="{{ strtolower($komunitas->nama_komunitas) }}"
                            data-wilayah="{{ strtolower($komunitas->wilayah) }}"
                        >
                            <!-- Info Komunitas -->
                            <div class="flex items-center gap-4 flex-1 min-w-0">
                                <!-- Icon / Avatar komunitas -->
                                <div class="w-11 h-11 rounded-full bg-brand-purpleLight flex items-center justify-center shrink-0 group-hover:bg-brand-purple transition-colors">
                                    <img src="{{ asset('assets/icons/heart-handshake.svg') }}" class="w-5 h-5 group-hover:brightness-0 group-hover:invert transition-all" alt="">
                                </div>

                                <div class="flex flex-col gap-0.5 min-w-0">
                                    <span class="text-[14px] font-semibold text-brand-dark group-hover:text-brand-purple truncate">
                                        {{ $komunitas->nama_komunitas }}
                                    </span>
                                    <div class="flex items-center gap-2 text-[12px] text-brand-muted">
                                        <span>{{ $komunitas->wilayah }}</span>
                                        <span class="w-1 h-1 rounded-full bg-brand-border inline-block"></span>
                                        <span class="{{ $komunitas->status_komunitas === 'aktif' ? 'text-brand-green' : 'text-brand-muted' }}">
                                            {{ ucfirst($komunitas->status_komunitas) }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Badge Stats -->
                            <div class="flex items-center gap-6 shrink-0">
                                <!-- Anggota aktif -->
                                <div class="flex flex-col items-center gap-0.5">
                                    <span class="text-[18px] font-semibold text-brand-green">{{ $komunitas->total_anggota }}</span>
                                    <span class="text-[11px] text-brand-muted">Anggota Aktif</span>
                                </div>

                                <!-- Permintaan menunggu -->
                                <div class="flex flex-col items-center gap-0.5">
                                    @if($komunitas->total_menunggu > 0)
                                        <span class="text-[18px] font-semibold text-brand-purple">{{ $komunitas->total_menunggu }}</span>
                                        <span class="text-[11px] text-brand-muted">Menunggu</span>
                                    @else
                                        <span class="text-[18px] font-semibold text-brand-muted/50">0</span>
                                        <span class="text-[11px] text-brand-muted/50">Menunggu</span>
                                    @endif
                                </div>

                                <!-- Badge menunggu (hanya jika ada) -->
                                @if($komunitas->total_menunggu > 0)
                                    <div class="bg-brand-purpleSoft rounded-full px-3 py-1 flex items-center gap-1.5">
                                        <span class="w-2 h-2 rounded-full bg-brand-purple inline-block"></span>
                                        <span class="text-[12px] font-medium text-brand-purple">
                                            {{ $komunitas->total_menunggu }} permintaan
                                        </span>
                                    </div>
                                @else
                                    <div class="bg-brand-bg rounded-full px-3 py-1 flex items-center gap-1.5">
                                        <span class="text-[12px] text-brand-muted/60">Tidak ada permintaan</span>
                                    </div>
                                @endif

                                <!-- Chevron -->
                                <img src="{{ asset('assets/icons/chevron-down.svg') }}" class="w-4 h-4 text-brand-muted -rotate-90 opacity-40 group-hover:opacity-100 group-hover:text-brand-purple transition-all" alt="">
                            </div>
                        </a>
                    @endforeach
                </div>

                <!-- Empty state setelah filter -->
                <div id="emptySearch" class="hidden text-center py-12">
                    <p class="text-brand-muted text-[14px]">Tidak ada komunitas yang cocok dengan pencarian.</p>
                </div>
            @endif
        </div>
    </main>

    <script>
        // Filter komunitas berdasarkan nama / wilayah
        const searchInput = document.getElementById('searchKomunitas');
        const cards = document.querySelectorAll('.komunitas-card');
        const emptySearch = document.getElementById('emptySearch');

        if (searchInput) {
            searchInput.addEventListener('input', function () {
                const query = this.value.toLowerCase().trim();
                let visible = 0;
                cards.forEach(card => {
                    const nama = card.dataset.nama || '';
                    const wilayah = card.dataset.wilayah || '';
                    const match = nama.includes(query) || wilayah.includes(query);
                    card.style.display = match ? '' : 'none';
                    if (match) visible++;
                });
                if (emptySearch) {
                    emptySearch.classList.toggle('hidden', visible > 0 || query === '');
                }
            });
        }
    </script>
</body>
</html>
