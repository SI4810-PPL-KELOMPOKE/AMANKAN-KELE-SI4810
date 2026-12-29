<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $artikel->judul_artikel }} - AMANKAN</title>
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
        $lines = preg_split('/\r\n|\r|\n/', (string) $artikel->isi_artikel);
        $headings = [];
        foreach ($lines as $rawLine) {
            $trimmed = trim($rawLine);
            if (str_starts_with($trimmed, '## ')) {
                $headings[] = substr($trimmed, 3);
            }
        }
    @endphp

    <!-- Sidebar Ruang Pengguna (Sesuai U19) -->
    <aside class="w-[244px] bg-white border-r border-brand-border flex flex-col gap-5 p-5 py-7 shrink-0 min-h-screen sticky top-0 self-start">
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

        <!-- Menu Navigasi Pengguna (Sesuai U19) -->
        <nav class="flex flex-col gap-1 flex-1 text-[13px]">
            <a href="#" class="flex items-center gap-2.5 h-[32px] px-3 rounded-lg text-brand-muted hover:bg-brand-bg hover:text-brand-dark transition-colors">
                <img src="{{ asset('assets/icons/layout-dashboard.svg') }}" class="w-[17px] h-[17px] opacity-70">
                <span>Ringkasan</span>
            </a>

            <a href="#" class="flex items-center gap-2.5 h-[32px] px-3 rounded-lg text-brand-muted hover:bg-brand-bg hover:text-brand-dark transition-colors">
                <img src="{{ asset('assets/icons/clipboard-check.svg') }}" class="w-[17px] h-[17px] opacity-70">
                <span>Laporan saya</span>
            </a>

            <a href="#" class="flex items-center gap-2.5 h-[32px] px-3 rounded-lg text-brand-muted hover:bg-brand-bg hover:text-brand-dark transition-colors">
                <img src="{{ asset('assets/icons/message-square-warning.svg') }}" class="w-[17px] h-[17px] opacity-70">
                <span>Konsultasi</span>
            </a>

            <a href="{{ route('admin.program.index') }}" class="flex items-center gap-2.5 h-[32px] px-3 rounded-lg text-brand-muted hover:bg-brand-bg hover:text-brand-dark transition-colors">
                <img src="{{ asset('assets/icons/sprout.svg') }}" class="w-[17px] h-[17px] opacity-70">
                <span>Program pemberdayaan</span>
            </a>

            <a href="#" class="flex items-center gap-2.5 h-[32px] px-3 rounded-lg text-brand-muted hover:bg-brand-bg hover:text-brand-dark transition-colors">
                <img src="{{ asset('assets/icons/users.svg') }}" class="w-[17px] h-[17px] opacity-70">
                <span>Komunitas</span>
            </a>

            <a href="#" class="flex items-center gap-2.5 h-[32px] px-3 rounded-lg text-brand-muted hover:bg-brand-bg hover:text-brand-dark transition-colors">
                <img src="{{ asset('assets/icons/heart-handshake.svg') }}" class="w-[17px] h-[17px] opacity-70">
                <span>Layanan bantuan</span>
            </a>

            <a href="#" class="flex items-center gap-2.5 h-[32px] px-3 rounded-lg text-brand-muted hover:bg-brand-bg hover:text-brand-dark transition-colors">
                <img src="{{ asset('assets/icons/phone.svg') }}" class="w-[17px] h-[17px] opacity-70">
                <span>Bantuan darurat</span>
            </a>

            <!-- Artikel Edukasi (Aktif sesuai U19) -->
            <a href="{{ route('edukasi.index') }}" class="flex items-center gap-2.5 h-[34px] px-3 rounded-[10px] bg-brand-purpleLight text-brand-purple font-semibold">
                <img src="{{ asset('assets/icons/book-open.svg') }}" class="w-[17px] h-[17px]">
                <span>Artikel edukasi</span>
            </a>

            <a href="#" class="flex items-center gap-2.5 h-[32px] px-3 rounded-lg text-brand-muted hover:bg-brand-bg hover:text-brand-dark transition-colors">
                <img src="{{ asset('assets/icons/calendar-days.svg') }}" class="w-[17px] h-[17px] opacity-70">
                <span>Jurnal pribadi</span>
            </a>

            <a href="#" class="flex items-center gap-2.5 h-[32px] px-3 rounded-lg text-brand-muted hover:bg-brand-bg hover:text-brand-dark transition-colors">
                <img src="{{ asset('assets/icons/clipboard-check.svg') }}" class="w-[17px] h-[17px] opacity-70">
                <span>Target pribadi</span>
            </a>

            <a href="#" class="flex items-center gap-2.5 h-[32px] px-3 rounded-lg text-brand-muted hover:bg-brand-bg hover:text-brand-dark transition-colors">
                <img src="{{ asset('assets/icons/sprout.svg') }}" class="w-[17px] h-[17px] opacity-70">
                <span>Lowongan kerja</span>
            </a>

            <a href="#" class="flex items-center gap-2.5 h-[32px] px-3 rounded-lg text-brand-muted hover:bg-brand-bg hover:text-brand-dark transition-colors">
                <img src="{{ asset('assets/icons/heart-handshake.svg') }}" class="w-[17px] h-[17px] opacity-70">
                <span>Ulasan program</span>
            </a>

            <a href="#" class="flex items-center gap-2.5 h-[32px] px-3 rounded-lg text-brand-muted hover:bg-brand-bg hover:text-brand-dark transition-colors">
                <img src="{{ asset('assets/icons/message-square-warning.svg') }}" class="w-[17px] h-[17px] opacity-70">
                <span>Pengaduan & masukan</span>
            </a>

            <a href="#" class="flex items-center gap-2.5 h-[32px] px-3 rounded-lg text-brand-muted hover:bg-brand-bg hover:text-brand-dark transition-colors">
                <img src="{{ asset('assets/icons/user-round.svg') }}" class="w-[17px] h-[17px] opacity-70">
                <span>Profil & pengaturan</span>
            </a>
        </nav>

        <!-- Pengingat Privasi (Sesuai U19) -->
        <div class="bg-brand-greenLight p-4 rounded-[12px] flex flex-col gap-1.5 mt-auto">
            <p class="text-[12px] font-semibold text-brand-dark leading-snug">Ruangmu, kendalimu.</p>
            <p class="text-[11px] font-normal text-brand-muted leading-relaxed">Bagikan hanya yang kamu rasa nyaman.</p>
            <p class="text-[11px] font-normal text-brand-muted leading-relaxed">Jurnal & target: ruang pribadi pengguna.</p>
        </div>

        <form action="{{ route('logout') }}" method="POST" class="inline pt-1">
            @csrf
            <button type="submit" class="text-[13px] text-brand-dark hover:text-brand-purple transition-colors cursor-pointer bg-transparent border-0 p-0 font-normal">
                Keluar cepat ↗
            </button>
        </form>
    </aside>

    <!-- Area Baca Utama (Sesuai U19) -->
    <main class="flex-1 flex flex-col min-w-0">
        <!-- Topbar -->
        <header class="h-[84px] bg-white border-b border-brand-border flex items-center justify-between px-9 shrink-0">
            <p class="text-[13px] text-brand-muted">Langkah kecil, dukungan berarti.</p>

            <div class="flex items-center gap-4">
                @if ($isAdminPreview)
                    <a href="{{ route('admin.artikel.index') }}" class="text-[12px] font-semibold text-brand-purple hover:underline">
                        ← Kembali ke Admin (A15)
                    </a>
                @endif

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

        <!-- Konten Baca U19 -->
        <div class="p-9 flex flex-col gap-6">

            <!-- Pengantar Artikel (Sesuai U19) -->
            <div class="flex flex-col gap-2">
                <span class="text-[12px] text-brand-muted">Ruang saya / Artikel edukasi / U19</span>
                <h1 class="text-[30px] font-semibold text-brand-purple tracking-[-0.6px] leading-tight">
                    {{ $artikel->judul_artikel }}
                </h1>
                <p class="text-[13px] text-brand-muted">
                    {{ $artikel->penulis_display }} · 1 November 2026 · 6 menit baca
                </p>

                <!-- Baris Pill Kategori & Tombol Simpan / Kembali -->
                <div class="flex items-center gap-2.5 pt-2">
                    <span class="px-3.5 py-1.5 rounded-full bg-brand-purpleLight text-brand-purple text-[12px] font-semibold">
                        {{ $artikel->kategori_artikel }}
                    </span>

                    <button type="button" onclick="toggleSimpanArtikel(this)"
                        class="px-4 py-2 rounded-[10px] bg-brand-purple text-white text-[13px] font-semibold hover:opacity-90 transition-opacity">
                        Simpan artikel
                    </button>

                    <a href="{{ $isAdminPreview ? route('admin.artikel.index') : route('edukasi.index') }}"
                        class="px-4 py-2 rounded-[10px] bg-white border border-brand-border text-brand-dark text-[13px] font-semibold hover:bg-brand-bg transition-colors">
                        Kembali ke artikel
                    </a>
                </div>
            </div>

            <!-- Banner Lavender Bacaan Edukatif (Sesuai U19) -->
            <div class="bg-brand-purpleLight p-4 rounded-[14px] flex items-start gap-3">
                <div class="w-5 h-5 shrink-0 mt-0.5">
                    <img src="{{ asset('assets/icons/perlindungan-privasi.svg') }}" class="w-full h-full object-contain">
                </div>
                <div class="flex flex-col gap-0.5">
                    <span class="text-[13px] font-semibold text-brand-dark">Bacaan edukatif, bukan diagnosis</span>
                    <p class="text-[13px] text-brand-muted leading-snug">
                        Artikel ini tidak menentukan diagnosis atau menggantikan konsultasi profesional dan bantuan darurat. Kamu boleh berhenti membaca kapan saja bila terasa berat.
                    </p>
                </div>
            </div>

            <!-- Layout 2 Kolom U19 -->
            <div class="flex gap-6 items-start">

                <!-- Kolom Kiri: Isi Artikel Lengkap -->
                <div class="flex-1 flex flex-col gap-6 min-w-0">
                    <article class="bg-white border border-brand-border p-7 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">

                        <!-- Lead Paragraf Tebal -->
                        <p class="text-[14px] font-semibold text-brand-dark leading-relaxed">
                            {{ $artikel->ringkasan_display }}
                        </p>

                        <!-- Isi Artikel Terstruktur -->
                        <div class="artikel-prose">
                            @php
                                $inList = false;
                                $secIdx = 0;
                            @endphp
                            @foreach ($lines as $rawLine)
                                @php $line = trim($rawLine); @endphp
                                @if ($line === '')
                                    @if ($inList)
                                        </ul>
                                        @php $inList = false; @endphp
                                    @endif
                                @elseif (str_starts_with($line, '## '))
                                    @if ($inList)
                                        </ul>
                                        @php $inList = false; @endphp
                                    @endif
                                    @php $secIdx++; @endphp
                                    <h2 id="bagian-{{ $secIdx }}">{{ substr($line, 3) }}</h2>
                                @elseif (str_starts_with($line, '- ') || str_starts_with($line, '• '))
                                    @if (!$inList)
                                        <ul>
                                        @php $inList = true; @endphp
                                    @endif
                                    <li>{{ substr($line, 2) }}</li>
                                @else
                                    @if ($inList)
                                        </ul>
                                        @php $inList = false; @endphp
                                    @endif
                                    <p>{{ $line }}</p>
                                @endif
                            @endforeach
                            @if ($inList)
                                </ul>
                            @endif
                        </div>

                        <!-- Kotak Hijau Ingat Kembali di Dalam Kartu (Sesuai U19) -->
                        <div class="bg-brand-greenLight p-4 rounded-[12px] flex items-start gap-3 mt-2">
                            <div class="w-5 h-5 shrink-0 mt-0.5">
                                <img src="{{ asset('assets/icons/perlindungan-privasi.svg') }}" class="w-full h-full object-contain">
                            </div>
                            <div class="flex flex-col gap-0.5">
                                <span class="text-[13px] font-semibold text-brand-dark">Ingat kembali</span>
                                <p class="text-[12px] text-brand-muted leading-relaxed">
                                    Rasa tidak aman layak didengarkan. Kamu berhak menentukan batas dan mencari dukungan sesuai kebutuhanmu.
                                </p>
                            </div>
                        </div>

                        <!-- Tombol Bawah Kartu (Simpan artikel & Kembali ke katalog) -->
                        <div class="flex items-center gap-2.5 pt-2">
                            <button type="button" onclick="toggleSimpanArtikel(this)"
                                class="px-4 py-2 rounded-[10px] bg-brand-purple text-white text-[13px] font-semibold hover:opacity-90 transition-opacity">
                                Simpan artikel
                            </button>

                            <a href="{{ route('edukasi.index') }}"
                                class="px-4 py-2 rounded-[10px] bg-white border border-brand-border text-brand-dark text-[13px] font-semibold hover:bg-brand-bg transition-colors">
                                Kembali ke katalog
                            </a>
                        </div>

                        <p class="text-[12px] text-brand-muted pt-1">
                            Ditulis oleh {{ $artikel->penulis_display }} · Materi edukasi contoh · 1 November 2026
                        </p>
                    </article>
                </div>

                <!-- Kolom Kanan: Dalam Bacaan Ini, Artikel Terkait, Dukungan, & Bacaan Pribadi (Sesuai U19) -->
                <div class="w-[340px] flex flex-col gap-5 shrink-0">

                    <!-- Kartu 1: Dalam bacaan ini -->
                    <div class="bg-white border border-brand-border p-6 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-3.5">
                        <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.4px]">Dalam bacaan ini</h2>

                        <div class="divide-y divide-brand-border">
                            @foreach ($headings as $idx => $headingText)
                                <div class="py-2.5 first:pt-0 last:pb-0 flex flex-col gap-1">
                                    <span class="text-[13px] font-semibold text-brand-dark leading-snug">{{ $headingText }}</span>
                                    <a href="#bagian-{{ $idx + 1 }}" class="text-[12px] text-brand-muted hover:text-brand-purple">
                                        Baca bagian →
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Kartu 2: Artikel terkait -->
                    <div class="bg-white border border-brand-border p-6 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">
                        <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.4px]">Artikel terkait</h2>

                        <div class="flex flex-col gap-2 border-b border-brand-border pb-4">
                            <span class="text-[13px] font-semibold text-brand-dark">Batas sehat bukan berarti tidak peduli</span>
                            <span class="text-[12px] text-brand-muted">Kesehatan mental · 5 menit baca</span>
                            <div class="pt-1">
                                <a href="{{ route('edukasi.show', 7) }}"
                                    class="inline-flex items-center px-3.5 py-1.5 rounded-[10px] border border-brand-border bg-white text-[12px] font-semibold text-brand-dark hover:bg-brand-bg">
                                    Baca selengkapnya →
                                </a>
                            </div>
                        </div>

                        <div class="flex flex-col gap-2">
                            <span class="text-[13px] font-semibold text-brand-dark">Mendampingi teman tanpa menghakimi</span>
                            <span class="text-[12px] text-brand-muted">Dukungan sosial · 4 menit baca</span>
                            <div class="pt-1">
                                <a href="{{ route('edukasi.show', 9) }}"
                                    class="inline-flex items-center px-3.5 py-1.5 rounded-[10px] border border-brand-border bg-white text-[12px] font-semibold text-brand-dark hover:bg-brand-bg">
                                    Buka artikel terkait →
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Kartu 3: Dukungan yang bisa dipilih -->
                    <div class="bg-white border border-brand-border p-6 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-3.5">
                        <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.4px]">Dukungan yang bisa dipilih</h2>
                        <p class="text-[12px] text-brand-muted leading-relaxed">
                            Kamu tidak harus memahami semuanya sendiri. Tentukan pilihan yang nyaman dan aman untukmu.
                        </p>

                        <div class="flex flex-col items-start gap-2 pt-0.5">
                            <a href="#" class="px-4 py-2 rounded-[10px] border border-brand-border bg-white text-[12px] font-semibold text-brand-dark hover:bg-brand-bg transition-colors">
                                Lihat layanan bantuan
                            </a>
                            <a href="#" class="px-4 py-2 rounded-[10px] border border-brand-border bg-white text-[12px] font-semibold text-brand-dark hover:bg-brand-bg transition-colors">
                                Cari konsultasi
                            </a>
                        </div>
                    </div>

                    <!-- Kartu 4: Bacaan pribadi (Kotak Hijau Sesuai U19) -->
                    <div class="bg-brand-greenLight p-5 rounded-[16px] flex items-start gap-3">
                        <div class="w-5 h-5 shrink-0 mt-0.5">
                            <img src="{{ asset('assets/icons/perlindungan-privasi.svg') }}" class="w-full h-full object-contain">
                        </div>
                        <div class="flex flex-col gap-1">
                            <span class="text-[13px] font-semibold text-brand-dark">Bacaan pribadi</span>
                            <p class="text-[12px] text-brand-muted leading-relaxed">
                                Gunakan simpan untuk kembali membaca nanti. Tidak ada isi pengalaman pribadimu yang perlu dibagikan saat membaca artikel.
                            </p>
                        </div>
                    </div>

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
