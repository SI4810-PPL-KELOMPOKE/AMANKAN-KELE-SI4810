<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artikel Edukasi - AMANKAN</title>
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
                            greenLight: '#edf3ef'
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <!-- CSS dari resources/css/artikel.css -->
    <style>
        {!! file_get_contents(resource_path('css/artikel.css')) !!}
    </style>
    <!-- JS dari resources/js/artikel.js -->
    <script>
        {!! file_get_contents(resource_path('js/artikel.js')) !!}
    </script>
</head>
<body class="bg-brand-bg font-sans text-brand-dark antialiased min-h-screen flex">

    @php
        $heroArtikel = $unggulan;
        $gridArtikels = $artikels->filter(function ($item) use ($heroArtikel) {
            return !$heroArtikel || $item->id_artikel !== $heroArtikel->id_artikel;
        });

        // Utamakan 3 artikel sesuai urutan di ui/Artikel edukasi.png
        $priorityTitles = [
            'Batas sehat bukan berarti tidak peduli' => '5 menit',
            'Langkah pertama mengelola keuanganmu' => '7 menit',
            'Mendampingi teman tanpa menghakimi' => '4 menit',
        ];

        $sortedGrid = $gridArtikels->sortBy(function ($item) use ($priorityTitles) {
            $pos = array_search($item->judul_artikel, array_keys($priorityTitles), true);
            return $pos !== false ? $pos : 100 + $item->id_artikel;
        });
    @endphp

    <!-- Sidebar Ruang Pengguna (Sesuai ui/Artikel edukasi.png) -->
    <aside class="w-[244px] bg-white border-r border-brand-border flex flex-col gap-6 p-5 py-7 shrink-0 min-h-screen sticky top-0 self-start">
        <!-- Logo AMANKAN -->
        <div class="flex items-center gap-2.5">
            <div class="w-[34px] h-[38px] shrink-0">
                <img src="{{ asset('assets/icons/lambang.svg') }}" alt="Lambang AMANKAN" class="w-full h-full object-contain">
            </div>
            <span class="font-bold text-[22px] tracking-[1.4px] text-brand-purple">AMANKAN</span>
        </div>

        <!-- Peran -->
        <div class="flex flex-col gap-1 leading-tight">
            <span class="text-[11px] font-normal text-brand-muted tracking-wider">RUANG PENGGUNA</span>
            <span class="text-[13px] font-semibold text-brand-dark">Ruang tumbuh bersama</span>
        </div>

        <!-- Menu Navigasi Pengguna -->
        <nav class="flex flex-col gap-1.5 flex-1 text-[13px]">
            <a href="#" class="flex items-center gap-2.5 h-[34px] px-3 rounded-lg text-brand-muted hover:bg-brand-bg hover:text-brand-dark transition-colors">
                <img src="{{ asset('assets/icons/layout-dashboard.svg') }}" class="w-[18px] h-[18px] opacity-70">
                <span>Ringkasan</span>
            </a>

            <a href="#" class="flex items-center gap-2.5 h-[34px] px-3 rounded-lg text-brand-muted hover:bg-brand-bg hover:text-brand-dark transition-colors">
                <img src="{{ asset('assets/icons/clipboard-check.svg') }}" class="w-[18px] h-[18px] opacity-70">
                <span>Laporan saya</span>
            </a>

            <a href="#" class="flex items-center gap-2.5 h-[34px] px-3 rounded-lg text-brand-muted hover:bg-brand-bg hover:text-brand-dark transition-colors">
                <img src="{{ asset('assets/icons/message-square-warning.svg') }}" class="w-[18px] h-[18px] opacity-70">
                <span>Konsultasi</span>
            </a>

            <a href="#" class="flex items-center gap-2.5 h-[34px] px-3 rounded-lg text-brand-muted hover:bg-brand-bg hover:text-brand-dark transition-colors">
                <img src="{{ asset('assets/icons/phone.svg') }}" class="w-[18px] h-[18px] opacity-70">
                <span>Bantuan darurat</span>
            </a>

            <a href="{{ route('admin.program.index') }}" class="flex items-center gap-2.5 h-[34px] px-3 rounded-lg text-brand-muted hover:bg-brand-bg hover:text-brand-dark transition-colors">
                <img src="{{ asset('assets/icons/sprout.svg') }}" class="w-[18px] h-[18px] opacity-70">
                <span>Pemberdayaan</span>
            </a>

            <a href="#" class="flex items-center gap-2.5 h-[34px] px-3 rounded-lg text-brand-muted hover:bg-brand-bg hover:text-brand-dark transition-colors">
                <img src="{{ asset('assets/icons/users.svg') }}" class="w-[18px] h-[18px] opacity-70">
                <span>Komunitas</span>
            </a>

            <!-- Artikel Edukasi (Aktif) -->
            <a href="{{ route('edukasi.index') }}" class="flex items-center gap-2.5 h-[36px] px-3 rounded-[10px] bg-brand-purpleLight text-brand-purple font-semibold">
                <img src="{{ asset('assets/icons/book-open.svg') }}" class="w-[18px] h-[18px]">
                <span>Artikel edukasi</span>
            </a>

            <a href="#" class="flex items-center gap-2.5 h-[34px] px-3 rounded-lg text-brand-muted hover:bg-brand-bg hover:text-brand-dark transition-colors">
                <img src="{{ asset('assets/icons/calendar-days.svg') }}" class="w-[18px] h-[18px] opacity-70">
                <span>Jurnal & target</span>
            </a>

            <a href="#" class="flex items-center gap-2.5 h-[34px] px-3 rounded-lg text-brand-muted hover:bg-brand-bg hover:text-brand-dark transition-colors">
                <img src="{{ asset('assets/icons/heart-handshake.svg') }}" class="w-[18px] h-[18px] opacity-70">
                <span>Lowongan kerja</span>
            </a>

            <a href="#" class="flex items-center gap-2.5 h-[34px] px-3 rounded-lg text-brand-muted hover:bg-brand-bg hover:text-brand-dark transition-colors">
                <img src="{{ asset('assets/icons/user-round.svg') }}" class="w-[18px] h-[18px] opacity-70">
                <span>Ulasan program</span>
            </a>
        </nav>

        <!-- Pengingat Privasi -->
        <div class="bg-brand-greenLight p-4 rounded-[12px] flex flex-col gap-2 mt-auto">
            <div class="w-5 h-5 shrink-0">
                <img src="{{ asset('assets/icons/perlindungan-privasi.svg') }}" class="w-full h-full object-contain">
            </div>
            <p class="text-[12px] font-semibold text-brand-dark leading-snug">Ruangmu, kendalimu.</p>
            <p class="text-[12px] font-normal text-brand-muted leading-relaxed">Bagikan hanya yang kamu rasa nyaman.</p>
        </div>

        <form action="{{ route('logout') }}" method="POST" class="inline pt-1">
            @csrf
            <button type="submit" class="text-[13px] text-brand-dark hover:text-brand-purple transition-colors cursor-pointer bg-transparent border-0 p-0 font-normal">
                Keluar cepat ↗
            </button>
        </form>
    </aside>

    <!-- Area Utama Katalog Edukasi -->
    <main class="flex-1 flex flex-col min-w-0">
        <!-- Topbar (Sesuai ui/Artikel edukasi.png: Data contoh, NR Nara) -->
        <header class="h-[84px] bg-white border-b border-brand-border flex items-center justify-between px-9 shrink-0">
            <p class="text-[13px] text-brand-muted">Langkah kecil, dukungan berarti.</p>

            <div class="flex items-center gap-4">
                <span class="bg-brand-purpleLight text-brand-purple text-[11px] font-semibold px-3 py-1 rounded-full">
                    Data contoh
                </span>

                <button class="w-5 h-5 flex items-center justify-center text-brand-muted hover:text-brand-dark">
                    <img src="{{ asset('assets/icons/notifikasi.svg') }}" class="w-4 h-4 object-contain">
                </button>

                <div class="w-px h-6 bg-brand-border"></div>

                <div class="flex items-center gap-2.5 cursor-pointer">
                    <div class="w-[34px] h-[34px] rounded-full bg-brand-purpleSoft flex items-center justify-center text-brand-purple text-[12px] font-semibold">
                        NR
                    </div>
                    <span class="text-[13px] font-semibold text-brand-dark">Nara</span>
                    <span class="text-[14px] text-brand-purple">⌄</span>
                </div>
            </div>
        </header>

        <!-- Konten Utama -->
        <div class="p-9 flex flex-col gap-6">

            <!-- Pengantar Halaman -->
            <div class="flex flex-col gap-1.5">
                <span class="text-[12px] text-brand-muted">Ruang belajar / Artikel edukasi</span>
                <h1 class="text-[30px] font-semibold text-brand-purple tracking-[-0.6px] leading-tight">
                    Pengetahuan yang menguatkan.
                </h1>
                <p class="text-[14px] text-brand-muted">
                    Bacaan tentang hak, kesehatan mental, dan kemandirian. Pilih topik yang relevan untukmu.
                </p>
            </div>

            <!-- Baris Filter Cari Bacaan & Kategori (2 Kolom sesuai Mockup) -->
            <div class="grid grid-cols-12 gap-4">
                <div class="col-span-7 flex flex-col gap-1.5">
                    <label for="katalogSearchInput" class="text-[12px] font-semibold text-brand-dark">Cari bacaan</label>
                    <input type="text" id="katalogSearchInput" placeholder="⌕  Kata kunci atau topik"
                        class="input-focus w-full bg-white border border-brand-border rounded-[10px] px-4 py-2.5 text-[13px] text-brand-dark placeholder-brand-muted">
                </div>

                <div class="col-span-5 flex flex-col gap-1.5">
                    <label for="katalogSelectKategori" class="text-[12px] font-semibold text-brand-dark">Kategori</label>
                    <div class="relative">
                        <select id="katalogSelectKategori"
                            class="input-focus w-full bg-white border border-brand-border rounded-[10px] px-4 py-2.5 text-[13px] text-brand-dark appearance-none pr-8 cursor-pointer">
                            <option value="">Semua kategori</option>
                            @foreach ($kategoriList as $kat)
                                <option value="{{ strtolower($kat) }}">{{ $kat }}</option>
                            @endforeach
                        </select>
                        <span class="absolute right-3.5 top-2.5 text-brand-muted pointer-events-none text-xs">⌄</span>
                    </div>
                </div>
            </div>

            <!-- Kartu Unggulan Lavender (Sesuai ui/Artikel edukasi.png) -->
            @if ($heroArtikel)
            <div class="bg-brand-purpleLight rounded-[24px] p-6 grid grid-cols-12 gap-7 items-center">
                <div class="col-span-5">
                    <img src="{{ $heroArtikel->gambar_url }}" alt="{{ $heroArtikel->judul_artikel }}"
                        class="w-full h-[250px] object-cover rounded-[16px]">
                </div>

                <div class="col-span-7 flex flex-col gap-3 pr-4">
                    <span class="text-[11px] font-semibold tracking-wider text-brand-purple uppercase">
                        {{ strtoupper($heroArtikel->kategori_artikel) }}
                    </span>

                    <h2 class="text-[28px] font-semibold text-brand-purple tracking-[-0.6px] leading-snug">
                        {{ $heroArtikel->judul_artikel }}
                    </h2>

                    <p class="text-[14px] text-brand-muted leading-relaxed">
                        {{ $heroArtikel->ringkasan_display }}
                    </p>

                    <span class="text-[12px] text-brand-muted">
                        {{ $heroArtikel->penulis_display }} · 1 November 2026 · 6 menit baca
                    </span>

                    <div class="pt-1">
                        <a href="{{ route('edukasi.show', $heroArtikel->id_artikel) }}"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-[10px] bg-brand-purple text-white text-[13px] font-semibold hover:opacity-90 transition-opacity">
                            <span>→</span>
                            <span>Baca artikel</span>
                        </a>
                    </div>
                </div>
            </div>
            @endif

            <!-- Baris Pill Kategori Cepat (Sesuai ui/Artikel edukasi.png) -->
            <div class="flex items-center gap-2.5">
                <button type="button" onclick="setKatalogPill('')"
                    class="px-3.5 py-1.5 rounded-full bg-[#f2ece9] text-[12px] font-semibold text-brand-dark hover:opacity-90">
                    Semua
                </button>
                <button type="button" onclick="setKatalogPill('perlindungan diri')"
                    class="px-3.5 py-1.5 rounded-full bg-brand-purpleSoft text-[12px] font-semibold text-brand-purple hover:opacity-90">
                    Perlindungan diri
                </button>
                <button type="button" onclick="setKatalogPill('kesehatan mental')"
                    class="px-3.5 py-1.5 rounded-full bg-brand-greenLight text-[12px] font-semibold text-brand-green hover:opacity-90">
                    Kesehatan mental
                </button>
                <button type="button" onclick="setKatalogPill('kemandirian')"
                    class="px-3.5 py-1.5 rounded-full bg-brand-purpleLight text-[12px] font-semibold text-brand-purple hover:opacity-90">
                    Kemandirian
                </button>
            </div>

            <!-- Grid 3 Kolom Artikel (Sesuai ui/Artikel edukasi.png) -->
            <div class="grid grid-cols-3 gap-5">
                @foreach ($sortedGrid as $item)
                @php
                    $durasi = $priorityTitles[$item->judul_artikel] ?? str_replace(' baca', '', $item->estimasi_baca);
                @endphp
                <article class="katalog-artikel-card card-hover bg-white border border-brand-border rounded-[20px] p-5 shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col justify-between gap-3.5"
                    data-judul="{{ strtolower($item->judul_artikel) }}"
                    data-kategori="{{ strtolower($item->kategori_artikel) }}">

                    <div class="flex flex-col gap-3">
                        <img src="{{ $item->gambar_url }}" alt="{{ $item->judul_artikel }}"
                            class="w-full h-[160px] object-cover rounded-[14px]">

                        <span class="text-[12px] text-brand-muted">
                            {{ $item->kategori_artikel }} · {{ $durasi }}
                        </span>

                        <h3 class="text-[18px] font-semibold text-brand-dark leading-snug">
                            <a href="{{ route('edukasi.show', $item->id_artikel) }}" class="hover:text-brand-purple transition-colors">
                                {{ $item->judul_artikel }}
                            </a>
                        </h3>
                    </div>

                    <div class="pt-1">
                        <a href="{{ route('edukasi.show', $item->id_artikel) }}"
                            class="text-[12px] font-semibold text-brand-dark hover:text-brand-purple inline-flex items-center gap-1">
                            <span>Baca selengkapnya</span>
                            <span>→</span>
                        </a>
                    </div>
                </article>
                @endforeach
            </div>

            <!-- Bagian Bawah 2 Kolom: Baca Singkat & Bacaan Tersimpan (Sesuai ui/Artikel edukasi.png) -->
            <div class="grid grid-cols-12 gap-5 items-start">
                <!-- Kolom Kiri: Baca singkat: mulai dari perasaanmu -->
                <div class="col-span-8 bg-white border border-brand-border rounded-[20px] p-6 shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-3">
                    <h3 class="text-[19px] font-semibold text-brand-dark tracking-[-0.4px]">
                        Baca singkat: mulai dari perasaanmu
                    </h3>
                    <p class="text-[13px] text-brand-dark leading-relaxed">
                        Ketika suatu relasi membuatmu terus merasa takut, dikendalikan, atau direndahkan, perasaan itu layak diperhatikan. Kamu tidak harus memberi label pada pengalamanmu sebelum mencari dukungan.
                    </p>
                    <p class="text-[13px] text-brand-muted leading-relaxed">
                        Catat hal yang kamu rasakan jika aman dilakukan. Bicarakan dengan orang tepercaya atau pendamping profesional. Kamu berhak menentukan langkah berikutnya.
                    </p>
                </div>

                <!-- Kolom Kanan: Bacaan tersimpan -->
                <div class="col-span-4 flex flex-col gap-2.5">
                    <div class="bg-white border border-brand-border rounded-[20px] p-6 shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">
                        <h3 class="text-[19px] font-semibold text-brand-dark tracking-[-0.4px]">
                            Bacaan tersimpan
                        </h3>

                        <a href="{{ route('edukasi.show', 7) }}" class="flex items-center justify-between border-b border-brand-border pb-3 hover:opacity-80">
                            <div class="flex flex-col gap-0.5">
                                <span class="text-[13px] font-semibold text-brand-dark">Mengenali batas pribadi</span>
                                <span class="text-[12px] text-brand-muted">Kesehatan mental · 5 menit</span>
                            </div>
                            <span class="text-brand-muted text-xs">↗</span>
                        </a>

                        <a href="{{ route('edukasi.show', 8) }}" class="flex items-center justify-between hover:opacity-80">
                            <div class="flex flex-col gap-0.5">
                                <span class="text-[13px] font-semibold text-brand-dark">Menyiapkan rencana usaha</span>
                                <span class="text-[12px] text-brand-muted">Kemandirian · 6 menit</span>
                            </div>
                            <span class="text-brand-muted text-xs">↗</span>
                        </a>
                    </div>

                    <p class="text-[11px] text-brand-muted leading-relaxed px-1">
                        Artikel bersifat edukatif dan tidak menggantikan konsultasi profesional atau bantuan darurat.
                    </p>
                </div>
            </div>

        </div>

        <!-- Footer -->
        <footer class="mt-auto px-9 py-6 flex justify-between text-[11px] text-brand-muted border-t border-brand-border/60">
            <span>© 2026 AMANKAN · Bertumbuh dengan dukungan</span>
            <span>Privasi · Pusat bantuan</span>
        </footer>
    </main>

</body>
</html>
