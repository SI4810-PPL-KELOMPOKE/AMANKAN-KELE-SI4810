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

    <!-- Sidebar Sesuai Mockup A15 -->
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
            <span class="text-[11px] font-normal text-brand-muted tracking-wider">RUANG ADMIN</span>
            <span class="text-[13px] font-semibold text-brand-dark">Pengelola AMANKAN</span>
        </div>

        <!-- Menu Utama -->
        <nav class="flex flex-col gap-1 flex-1 text-[13px]">
            <a href="#" class="flex items-center gap-2.5 h-[32px] px-3 rounded-lg text-brand-muted hover:bg-brand-bg hover:text-brand-dark transition-colors">
                <img src="{{ asset('assets/icons/layout-dashboard.svg') }}" class="w-[17px] h-[17px] opacity-70">
                <span>Ringkasan</span>
            </a>

            <!-- Verifikasi Laporan -->
            <div class="flex flex-col gap-0.5 mt-0.5">
                <div class="flex items-center gap-2.5 h-[32px] px-3 text-brand-muted">
                    <img src="{{ asset('assets/icons/clipboard-check.svg') }}" class="w-[17px] h-[17px] opacity-70">
                    <span>Verifikasi laporan</span>
                </div>
                <a href="#" class="pl-10 pr-2 py-1 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-bg">Daftar laporan</a>
                <a href="#" class="pl-10 pr-2 py-1 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-bg">Pengaturan pertanyaan</a>
                <a href="#" class="pl-10 pr-2 py-1 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-bg">Tambah/edit pertanyaan</a>
            </div>

            <!-- Manajemen Program -->
            <div class="flex flex-col gap-0.5 mt-0.5">
                <a href="{{ route('admin.program.index') }}" class="flex items-center gap-2.5 h-[32px] px-3 text-brand-muted hover:bg-brand-bg rounded-lg transition-colors">
                    <img src="{{ asset('assets/icons/sprout.svg') }}" class="w-[17px] h-[17px] opacity-70">
                    <span>Manajemen program</span>
                </a>
                <a href="{{ route('admin.program.index') }}" class="pl-10 pr-2 py-1 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-bg">Daftar program</a>
                <a href="{{ route('admin.program.create') }}" class="pl-10 pr-2 py-1 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-bg">Tambah program</a>
                <a href="{{ route('admin.program.index') }}" class="pl-10 pr-2 py-1 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-bg">Edit program & kuota</a>
            </div>

            <!-- Peserta -->
            <div class="flex flex-col gap-0.5 mt-0.5">
                <div class="flex items-center gap-2.5 h-[32px] px-3 text-brand-muted">
                    <img src="{{ asset('assets/icons/users.svg') }}" class="w-[17px] h-[17px] opacity-70">
                    <span>Peserta</span>
                </div>
                <a href="#" class="pl-10 pr-2 py-1 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-bg">Daftar peserta</a>
                <a href="#" class="pl-10 pr-2 py-1 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-bg">Detail & keputusan</a>
                <a href="#" class="pl-10 pr-2 py-1 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-bg">Kehadiran</a>
            </div>

            <!-- Jadwal Konsultasi -->
            <div class="flex flex-col gap-0.5 mt-0.5">
                <div class="flex items-center gap-2.5 h-[32px] px-3 text-brand-muted">
                    <img src="{{ asset('assets/icons/calendar-days.svg') }}" class="w-[17px] h-[17px] opacity-70">
                    <span>Jadwal konsultasi</span>
                </div>
                <a href="#" class="pl-10 pr-2 py-1 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-bg">Jadwal psikolog</a>
                <a href="#" class="pl-10 pr-2 py-1 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-bg">Permintaan konsultasi</a>
            </div>

            <!-- Layanan Bantuan -->
            <div class="flex flex-col gap-0.5 mt-0.5">
                <div class="flex items-center gap-2.5 h-[32px] px-3 text-brand-muted">
                    <img src="{{ asset('assets/icons/phone.svg') }}" class="w-[17px] h-[17px] opacity-70">
                    <span>Layanan bantuan</span>
                </div>
                <a href="#" class="pl-10 pr-2 py-1 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-bg">Direktori layanan</a>
                <a href="#" class="pl-10 pr-2 py-1 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-bg">Layanan & kontak darurat</a>
                <a href="#" class="pl-10 pr-2 py-1 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-bg">Pengajuan bantuan</a>
            </div>

            <!-- Artikel (Aktif sesuai A15) -->
            <div class="flex flex-col gap-0.5 mt-0.5">
                <div class="flex items-center gap-2.5 h-[32px] px-3 text-brand-purple font-medium">
                    <img src="{{ asset('assets/icons/book-open.svg') }}" class="w-[17px] h-[17px]">
                    <span>Artikel</span>
                </div>
                <a href="{{ route('admin.artikel.index') }}" class="bg-brand-purpleLight pl-10 pr-2 py-1.5 rounded-[10px] text-[11px] font-semibold text-brand-purple">
                    Artikel edukasi
                </a>
                <a href="{{ route('admin.artikel.create') }}" class="pl-10 pr-2 py-1 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-purpleLight hover:text-brand-purple transition-colors">
                    Editor artikel
                </a>
            </div>

            <!-- Komunitas -->
            <div class="flex flex-col gap-0.5 mt-0.5">
                <div class="flex items-center gap-2.5 h-[32px] px-3 text-brand-muted">
                    <img src="{{ asset('assets/icons/heart-handshake.svg') }}" class="w-[17px] h-[17px] opacity-70">
                    <span>Komunitas</span>
                </div>
                <a href="#" class="pl-10 pr-2 py-1 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-bg">Kelola komunitas</a>
            </div>

            <!-- Pengaduan -->
            <div class="flex flex-col gap-0.5 mt-0.5">
                <div class="flex items-center gap-2.5 h-[32px] px-3 text-brand-muted">
                    <img src="{{ asset('assets/icons/message-square-warning.svg') }}" class="w-[17px] h-[17px] opacity-70">
                    <span>Pengaduan</span>
                </div>
                <a href="#" class="pl-10 pr-2 py-1 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-bg">Daftar pengaduan</a>
            </div>

            <!-- Profil -->
            <div class="flex flex-col gap-0.5 mt-0.5">
                <div class="flex items-center gap-2.5 h-[32px] px-3 text-brand-muted">
                    <img src="{{ asset('assets/icons/user-round.svg') }}" class="w-[17px] h-[17px] opacity-70">
                    <span>Profil</span>
                </div>
                <a href="#" class="pl-10 pr-2 py-1 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-bg">Profil admin</a>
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

        <form action="{{ route('admin.logout') }}" method="POST" class="inline pt-1">
            @csrf
            <button type="submit" class="text-[13px] text-brand-dark hover:text-brand-purple transition-colors cursor-pointer bg-transparent border-0 p-0 font-normal">
                Keluar cepat ↗
            </button>
        </form>
    </aside>

    <!-- Area Kerja Utama -->
    <main class="flex-1 flex flex-col min-w-0">
        <!-- Topbar (Sesuai A15 dengan badge Data contoh) -->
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
                        AD
                    </div>
                    <span class="text-[13px] font-semibold text-brand-dark">Admin</span>
                    <span class="text-[14px] text-brand-purple">⌄</span>
                </div>
            </div>
        </header>

        <!-- Konten Halaman A15 -->
        <div class="p-9 flex flex-col gap-6">

            <!-- Pengantar Halaman -->
            <div class="flex flex-col gap-1.5">
                <span class="text-[12px] text-brand-muted">Admin / Artikel edukasi / A15</span>
                <h1 class="text-[30px] font-semibold text-brand-purple tracking-[-0.6px] leading-tight">Artikel edukasi</h1>
                <p class="text-[14px] text-brand-muted">Kelola materi edukasi yang aman, relevan, dan tidak mengungkap kasus sensitif.</p>
            </div>

            <!-- Alert Notifikasi Sukses -->
            @if (session('success'))
            <div class="p-4 bg-brand-greenLight border border-brand-green/30 text-brand-green rounded-[14px] text-[13px] font-medium flex items-center justify-between">
                <span>{{ session('success') }}</span>
                <button type="button" onclick="this.parentElement.remove()" class="text-brand-green font-bold px-2">×</button>
            </div>
            @endif

            <!-- 4 Kartu Metrik Ringkasan (A15) -->
            <div class="grid grid-cols-4 gap-4">
                <div class="card-hover bg-white border border-brand-border p-5 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-2">
                    <span class="text-[13px] text-brand-muted">Artikel</span>
                    <span class="text-[30px] font-semibold text-brand-purple leading-none">{{ $totalArtikel }}</span>
                    <span class="text-[12px] text-brand-muted">Seluruh konten contoh</span>
                </div>

                <div class="card-hover bg-white border border-brand-border p-5 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-2">
                    <span class="text-[13px] text-brand-muted">Draf</span>
                    <span class="text-[30px] font-semibold text-brand-purple leading-none">{{ $totalDraft }}</span>
                    <span class="text-[12px] text-brand-muted">Hanya terlihat oleh admin</span>
                </div>

                <div class="card-hover bg-white border border-brand-border p-5 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-2">
                    <span class="text-[13px] text-brand-muted">Terbit</span>
                    <span class="text-[30px] font-semibold text-brand-purple leading-none">{{ $totalTerbit }}</span>
                    <span class="text-[12px] text-brand-muted">Terlihat oleh pembaca</span>
                </div>

                <div class="card-hover bg-white border border-brand-border p-5 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-2">
                    <span class="text-[13px] text-brand-muted">Diarsipkan</span>
                    <span class="text-[30px] font-semibold text-brand-purple leading-none">{{ $totalArsip }}</span>
                    <span class="text-[12px] text-brand-muted">Tidak tampil di daftar publik</span>
                </div>
            </div>

            <!-- Panel Utama: Daftar Editorial (Sesuai A15) -->
            <div class="bg-white border border-brand-border p-6 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">

                <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.6px]">Daftar editorial</h2>

                <!-- Baris Tombol + Tambah Artikel & Kelola Arsip (di kiri bawah judul sesuai A15) -->
                <div class="flex items-center gap-2.5">
                    <a href="{{ route('admin.artikel.create') }}" class="bg-brand-purple text-white text-[13px] font-semibold px-4 py-2 rounded-[10px] hover:opacity-90 transition-opacity">
                        + Tambah artikel
                    </a>
                    <button type="button" onclick="toggleKelolaArsip()" class="bg-white border border-brand-border text-brand-dark text-[13px] font-semibold px-4 py-2 rounded-[10px] hover:bg-brand-bg transition-colors">
                        Kelola arsip
                    </button>
                </div>

                <!-- Baris Filter 3 Kolom -->
                <div class="grid grid-cols-3 gap-3">
                    <!-- Cari Judul Artikel -->
                    <div class="relative">
                        <input type="text" id="searchInput" value="{{ $filterSearch }}" placeholder="⌕ Cari judul artikel"
                            class="input-focus w-full bg-white border border-brand-border rounded-[10px] px-3.5 py-2.5 text-[13px] text-brand-dark placeholder-brand-muted">
                    </div>

                    <!-- Filter Kategori -->
                    <div class="relative">
                        <select id="filterKategori" class="input-focus w-full bg-white border border-brand-border rounded-[10px] px-3.5 py-2.5 text-[13px] text-brand-dark appearance-none pr-8 cursor-pointer">
                            <option value="">Semua kategori ⌄</option>
                            @foreach ($kategoriList as $kat)
                                <option value="{{ strtolower($kat) }}" {{ strtolower($filterKategori) === strtolower($kat) ? 'selected' : '' }}>
                                    {{ $kat }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Filter Status -->
                    <div class="relative">
                        <select id="filterStatus" class="input-focus w-full bg-white border border-brand-border rounded-[10px] px-3.5 py-2.5 text-[13px] text-brand-dark appearance-none pr-8 cursor-pointer">
                            <option value="">Semua status ⌄</option>
                            <option value="draft" {{ $filterStatus === 'draft' ? 'selected' : '' }}>Draf</option>
                            <option value="terbit" {{ $filterStatus === 'terbit' ? 'selected' : '' }}>Terbit</option>
                            <option value="arsip" {{ $filterStatus === 'arsip' ? 'selected' : '' }}>Arsip</option>
                        </select>
                    </div>
                </div>

                <!-- Tabel Daftar Editorial -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-[#f3eeec] text-[12px] font-medium text-brand-muted">
                                <th class="py-3 px-3 rounded-l-[10px] w-[36%]">Judul</th>
                                <th class="py-3 px-3 w-[16%]">Kategori</th>
                                <th class="py-3 px-3 w-[14%]">Penulis</th>
                                <th class="py-3 px-3 w-[10%]">Status</th>
                                <th class="py-3 px-3 w-[12%]">Diperbarui</th>
                                <th class="py-3 px-3 rounded-r-[10px] w-[12%]">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="artikelTableBody" class="divide-y divide-brand-border text-[13px]">
                            @foreach ($artikels as $item)
                            @php
                                $statusMap = [
                                    'draft' => ['label' => 'Draf', 'class' => 'bg-brand-draftLight text-brand-draft'],
                                    'terbit' => ['label' => 'Terbit', 'class' => 'bg-brand-greenLight text-brand-green'],
                                    'arsip' => ['label' => 'Arsip', 'class' => 'bg-brand-purpleLight text-brand-purple'],
                                ];
                                $st = $statusMap[$item->status_artikel] ?? $statusMap['draft'];
                            @endphp
                            <tr class="artikel-row table-row-hover"
                                data-judul="{{ strtolower($item->judul_artikel) }}"
                                data-kategori="{{ strtolower($item->kategori_artikel) }}"
                                data-penulis="{{ strtolower($item->penulis_display) }}"
                                data-status="{{ strtolower($item->status_artikel) }}">

                                <!-- Kolom Judul -->
                                <td class="py-4 px-3 align-middle">
                                    <a href="{{ route('admin.artikel.edit', $item->id_artikel) }}" class="font-semibold text-brand-dark hover:text-brand-purple transition-colors">
                                        {{ $item->judul_artikel }}
                                    </a>
                                </td>

                                <!-- Kolom Kategori -->
                                <td class="py-4 px-3 align-middle text-brand-dark">
                                    {{ $item->kategori_artikel }}
                                </td>

                                <!-- Kolom Penulis -->
                                <td class="py-4 px-3 align-middle text-brand-dark">
                                    {{ $item->penulis_display }}
                                </td>

                                <!-- Kolom Status -->
                                <td class="py-4 px-3 align-middle">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-semibold {{ $st['class'] }}">
                                        {{ $st['label'] }}
                                    </span>
                                </td>

                                <!-- Kolom Diperbarui -->
                                <td class="py-4 px-3 align-middle text-brand-dark">
                                    {{ $item->tanggal_display }}
                                </td>

                                <!-- Kolom Aksi -->
                                <td class="py-4 px-3 align-middle">
                                    <div class="flex flex-col gap-0.5 text-[12px] leading-snug">
                                        <div class="flex items-center gap-1 font-semibold text-brand-purple">
                                            <a href="{{ route('admin.artikel.edit', $item->id_artikel) }}" class="hover:underline">Edit</a>
                                            <span>·</span>
                                            <a href="{{ route('admin.artikel.show', $item->id_artikel) }}" class="hover:underline">Preview →</a>
                                        </div>

                                        <div class="flex items-center gap-1 text-brand-muted">
                                            @if ($item->status_artikel === 'terbit')
                                                <form action="{{ route('admin.artikel.archive', $item->id_artikel) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" class="hover:underline hover:text-brand-purple">Arsip</button>
                                                </form>
                                                <span>·</span>
                                            @elseif ($item->status_artikel === 'arsip')
                                                <form action="{{ route('admin.artikel.archive', $item->id_artikel) }}" method="POST" class="inline">
                                                    @csrf
                                                    <input type="hidden" name="target_status" value="draft">
                                                    <button type="submit" class="hover:underline hover:text-brand-purple">Pulihkan</button>
                                                </form>
                                                <span>·</span>
                                            @endif

                                            <button type="button"
                                                onclick="openDeleteModal({{ $item->id_artikel }}, @js($item->judul_artikel), @js($item->status_artikel), @js(route('admin.artikel.destroy', $item->id_artikel)))"
                                                class="hover:underline hover:text-brand-purple text-left">
                                                Hapus
                                            </button>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach

                            <!-- Baris Kosong ketika filter tidak menemukan artikel -->
                            <tr id="emptySearchRow" class="hidden">
                                <td colspan="6" class="py-6 px-3 text-center text-[13px] text-brand-muted">
                                    Tidak ada judul yang cocok dengan pencarian ini.
                                    <button type="button" onclick="resetArtikelFilter()" class="ml-1 font-semibold text-brand-purple hover:underline">
                                        Hapus filter →
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Baris Footer Pagination Tabel (Sesuai A15) -->
                <div class="pt-3 border-t border-brand-border/60 flex items-center justify-between text-[12px] text-brand-muted">
                    <span id="paginationInfo">Menampilkan 1–5 dari {{ $totalArtikel }} artikel</span>
                    <div class="flex items-center gap-2">
                        <button type="button" id="btnPrevPage" onclick="changeArtikelPage(-1)"
                            class="px-3.5 py-1.5 rounded-[10px] border border-brand-border bg-white text-brand-dark font-semibold hover:bg-brand-bg transition-colors">
                            ‹ Sebelumnya
                        </button>
                        <button type="button" id="btnNextPage" onclick="changeArtikelPage(1)"
                            class="px-3.5 py-1.5 rounded-[10px] border border-brand-border bg-white text-brand-dark font-semibold hover:bg-brand-bg transition-colors">
                            Berikutnya ›
                        </button>
                    </div>
                </div>
            </div>

            <!-- Panel Contoh Keadaan Pencarian Kosong (Sesuai A15) -->
            <div id="emptySearchCard" class="bg-white border border-brand-border p-6 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-3 transition-all">
                <div class="flex flex-col gap-1">
                    <h3 class="text-[19px] font-semibold text-brand-purple tracking-[-0.4px]">Contoh keadaan pencarian kosong</h3>
                    <p class="text-[13px] text-brand-muted">Pencarian: "dukungan di tempat kerja" · Semua kategori</p>
                </div>

                <div class="bg-[#f5efed] rounded-[14px] p-5 flex flex-col gap-1.5">
                    <span class="text-[13px] font-semibold text-brand-dark">Artikel tidak ditemukan</span>
                    <p class="text-[13px] text-brand-muted leading-relaxed">
                        Tidak ada judul yang cocok dengan pencarian ini. Ubah kata kunci atau hapus filter; artikel yang sudah ada tidak terhapus.
                    </p>
                    <div class="pt-0.5">
                        <button type="button" onclick="resetArtikelFilter()" class="text-[13px] font-semibold text-brand-purple hover:underline">
                            Hapus filter →
                        </button>
                    </div>
                </div>
            </div>

            <!-- Banner Pengingat Privasi Bawah (Sesuai A15) -->
            <div class="bg-brand-greenLight p-4 rounded-[14px] flex items-start gap-3">
                <div class="w-5 h-5 shrink-0 mt-0.5">
                    <img src="{{ asset('assets/icons/perlindungan-privasi.svg') }}" class="w-full h-full object-contain">
                </div>
                <div class="flex flex-col gap-0.5">
                    <span class="text-[13px] font-semibold text-brand-dark">Periksa sebelum publikasi</span>
                    <p class="text-[13px] text-brand-muted leading-snug">
                        Gunakan penjelasan edukatif umum. Jangan memuat identitas, tangkapan layar laporan, kutipan kronologi, lokasi aman, atau riwayat konsultasi pengguna.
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

    <!-- Modal Konfirmasi Hapus Artikel (Sesuai A15 — Hapus draf artikel?) -->
    <div id="modalDeleteArtikel" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#342c38]/40 backdrop-blur-[1px] p-4">
        <div class="bg-white border border-brand-border rounded-[20px] shadow-2xl w-full max-w-[460px] p-6 flex flex-col gap-4">
            <div class="flex items-start justify-between gap-3">
                <h3 id="deleteModalTitle" class="text-[19px] font-semibold text-brand-purple tracking-[-0.4px]">
                    Hapus draf artikel?
                </h3>
                <button type="button" onclick="closeDeleteModal()" class="text-brand-muted hover:text-brand-dark text-lg leading-none">
                    ×
                </button>
            </div>

            <p id="deleteModalDesc" class="text-[13px] text-brand-dark leading-relaxed">
                Artikel "Membangun rutinitas yang mendukung" akan dihapus dari daftar editorial. Tindakan ini tidak dapat dibatalkan.
            </p>

            <div id="deleteModalStatusInfo" class="bg-brand-purpleSoft/80 rounded-[12px] p-4 text-[12px] text-brand-dark leading-relaxed">
                Status saat ini: Draf · Belum terlihat oleh pembaca. Untuk artikel yang sudah terbit, gunakan Arsip jika ingin menyembunyikan tanpa menghapus riwayat.
            </div>

            <p id="deleteModalResultInfo" class="text-[12px] text-brand-muted leading-relaxed">
                Hasil setelah konfirmasi: draf dihapus dan daftar artikel diperbarui. Tidak ada notifikasi kepada pengguna karena artikel belum pernah terbit.
            </p>

            <form id="formDeleteArtikel" method="POST" action="" class="flex items-center justify-start gap-2.5 pt-1">
                @csrf
                @method('DELETE')
                <button type="button" onclick="closeDeleteModal()"
                    class="px-4 py-2 rounded-[10px] border border-brand-border bg-white text-[13px] font-semibold text-brand-dark hover:bg-brand-bg transition-colors">
                    Batal
                </button>
                <button type="submit" id="deleteModalConfirmBtn"
                    class="px-4 py-2 rounded-[10px] border border-[#c87d87] bg-white text-[13px] font-semibold text-[#9e2a2b] hover:bg-[#fdf2f4] transition-colors">
                    Ya, hapus draf
                </button>
            </form>

            <span class="text-[11px] text-brand-muted">
                Pratinjau konfirmasi · Tidak ada tindakan nyata pada data contoh.
            </span>
        </div>
    </div>

</body>
</html>
