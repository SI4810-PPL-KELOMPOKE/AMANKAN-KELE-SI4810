<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Komunitas (A18) — AMANKAN</title>

    <!-- Google Font Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS (CDN dengan Konfigurasi Desain AMANKAN) -->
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

    <!-- Asset CSS Modul Komunitas -->
    <style>
        {!! file_get_contents(resource_path('css/komunitas.css')) !!}
    </style>
</head>
<body class="bg-brand-bg font-sans text-brand-dark antialiased min-h-screen flex">

    <!-- ==========================================
         1. SIDEBAR NAVIGASI ADMIN
    =========================================== -->
    <aside class="sidebar-admin w-[244px] bg-white border-r border-brand-border flex flex-col gap-7 px-5 py-[30px] shrink-0 min-h-screen sticky top-0 self-start">
        
        <!-- Logo AMANKAN -->
        <a href="{{ route('home') }}" class="flex items-center gap-2.5">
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

        <!-- Menu Utama & Submenu Navigasi -->
        <nav class="flex flex-col gap-[3px] flex-1 text-[13px]">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 min-h-[42px] px-3 py-1 rounded-[10px] text-brand-muted hover:bg-brand-bg transition-colors">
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

            <!-- Komunitas (Aktif) -->
            <div class="flex flex-col mt-1">
                <a href="{{ url('/admin/komunitas') }}" class="flex items-center gap-2.5 min-h-[42px] px-3 py-1 rounded-[10px] text-brand-purple font-semibold">
                    <img src="{{ asset('assets/icons/heart-handshake.svg') }}" class="w-[18px] h-[18px]" alt="Komunitas">
                    <span>Komunitas</span>
                </a>
               <a href="{{ route('adminkomunitas.index') }}" class="pl-10 pr-2 py-1.5 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-purpleLight hover:text-brand-purple transition-colors">
                    Daftar Komunitas
                </a>

                <a href="{{ route('adminkomunitas.create') }}" class="pl-10 pr-2 py-1.5 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-purpleLight hover:text-brand-purple transition-colors">
                    Tambah Komunitas
                </a>

                <a href="{{ route('adminkomunitas.permintaan.semua') }}" class="pl-10 pr-2 py-1.5 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-purpleLight hover:text-brand-purple transition-colors">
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
            <p class="font-semibold text-[12px] text-brand-dark leading-[1.55]">
                Ruangmu, kendalimu.
            </p>
            <p class="font-normal text-[12px] text-brand-muted leading-[1.55]">
                Identitas anonim dilindungi. Catatan klinis dan jurnal tidak tersedia.
            </p>
        </div>

        <!-- Keluar Cepat -->
        <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-[13px] text-brand-dark hover:text-brand-purple transition-colors pt-2">
            <img src="{{ asset('assets/icons/log-out.svg') }}" class="w-[18px] h-[18px]" alt="Keluar">
            <span>Keluar cepat ↗</span>
        </a>
    </aside>

    <!-- ==========================================
         2. AREA KERJA KONTEN UTAMA
    =========================================== -->
    <main class="flex-1 flex flex-col min-w-0">

        <!-- Bilah Akun Atas (Header Bar) -->
        <header class="bg-white border-b border-brand-border h-[84px] px-9 flex items-center justify-between shrink-0">
            <p class="text-[13px] text-brand-muted">
                Langkah kecil, dukungan berarti.
            </p>

            <div class="flex items-center gap-4">
                <button class="w-5 h-5 flex items-center justify-center text-brand-muted hover:text-brand-dark">
                    <img src="{{ asset('assets/icons/notifikasi.svg') }}" class="w-4 h-4 object-contain">
                </button>

                <div class="w-px h-6 bg-brand-border"></div>

                <div class="flex items-center gap-2.5 cursor-pointer">
                    <div class="w-[34px] h-[34px] rounded-full bg-brand-purpleSoft flex items-center justify-center text-brand-purple font-semibold text-[12px]">
                        AD
                    </div>
                    <span class="text-[13px] font-semibold text-brand-dark">Admin</span>
                    <img src="{{ asset('assets/icons/chevron-down.svg') }}" class="w-[15px] h-[15px] opacity-70" alt="Dropdown">
                </div>
            </div>
        </header>

        <!-- Formulir Edit Komunitas (A18 Sesuai Prototype Figma) -->
        <form action="{{ route('adminkomunitas.update', $komunitas->id_komunitas) }}" method="POST" id="formKomunitas" class="p-9 flex flex-col gap-[26px]">
            @csrf
            @method('PUT')

            <!-- Pengantar Halaman -->
            <div class="flex flex-col gap-1.5">
                <span class="text-[12px] text-brand-muted">Admin / Komunitas</span>
                <h1 class="text-[30px] font-semibold text-brand-purple tracking-[-0.6px] leading-[1.25]">
                    Edit komunitas
                </h1>
                <p class="text-[14px] text-brand-muted leading-[1.55]">
                    Contoh formulir terisi · {{ $komunitas->nama_komunitas ?? 'Ruang Tumbuh Bandung' }} · Perubahan belum disimpan.
                </p>
            </div>

            <!-- Informasi Pendamping (Bangun Ruang Aman) -->
            <div class="bg-brand-greenLight p-[18px] rounded-[12px] flex items-start gap-3">
                <div class="w-[22px] h-[22px] shrink-0 mt-0.5">
                    <img src="{{ asset('assets/icons/info-shield.svg') }}" class="w-full h-full" alt="Info">
                </div>
                <div class="flex flex-col gap-1 leading-[1.55]">
                    <h4 class="text-[14px] font-semibold text-brand-dark">
                        Bangun ruang yang aman untuk anggota
                    </h4>
                    <p class="text-[13px] text-brand-muted">
                        Gunakan deskripsi dan agenda umum. Jangan menyertakan identitas, kontak pribadi, atau cerita sensitif anggota.
                    </p>
                </div>
            </div>

            <!-- Kolom Konten & Pengaturan (Grid 2 Kolom) -->
            <div class="flex flex-col lg:flex-row gap-6 items-start">

                <!-- Kolom Kiri: Informasi Komunitas -->
                <div class="flex-1 w-full bg-white border border-brand-border rounded-[20px] p-6 shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-5">
                    <h3 class="text-[19px] font-semibold text-brand-purple tracking-[-0.5px]">
                        Informasi komunitas
                    </h3>

                    <!-- Nama Komunitas -->
                    <div class="flex flex-col gap-2">
                        <label for="nama_komunitas" class="text-[13px] font-semibold text-brand-dark">
                            Nama komunitas <span class="text-brand-muted font-normal">· wajib</span>
                        </label>
                        <input
                            type="text"
                            name="nama_komunitas"
                            id="nama_komunitas"
                            placeholder="Ruang Tumbuh Bandung"
                            value="{{ old('nama_komunitas', $komunitas->nama_komunitas ?? 'Ruang Tumbuh Bandung') }}"
                            required
                            class="input-control w-full min-h-[48px]"
                        >
                        @if(isset($errors) && $errors->has('nama_komunitas'))
                            <p class="text-xs text-red-500">{{ $errors->first('nama_komunitas') }}</p>
                        @endif
                    </div>

                    <!-- Wilayah & Minat Utama -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Wilayah -->
                        <div class="flex flex-col gap-2">
                            <label for="wilayah" class="text-[13px] font-semibold text-brand-dark">
                                Wilayah <span class="text-brand-muted font-normal">· wajib</span>
                            </label>
                            <div class="relative">
                                @php
                                    $currentWilayah = old('wilayah', $komunitas->wilayah ?? 'Kota Bandung');
                                @endphp
                                <select name="wilayah" id="wilayah" required class="input-control w-full min-h-[48px] pr-8 appearance-none cursor-pointer">
                                    <option value="Kota Bandung" {{ $currentWilayah == 'Kota Bandung' || $currentWilayah == 'Bandung' ? 'selected' : '' }}>Kota Bandung</option>
                                    <option value="Kota Cimahi" {{ $currentWilayah == 'Kota Cimahi' || $currentWilayah == 'Cimahi' ? 'selected' : '' }}>Kota Cimahi</option>
                                    <option value="Kabupaten Garut" {{ $currentWilayah == 'Kabupaten Garut' || $currentWilayah == 'Garut' ? 'selected' : '' }}>Kabupaten Garut</option>
                                    <option value="Kota Bogor" {{ $currentWilayah == 'Kota Bogor' ? 'selected' : '' }}>Kota Bogor</option>
                                    <option value="Daring / Nasional" {{ $currentWilayah == 'Daring / Nasional' ? 'selected' : '' }}>Daring / Nasional</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none">
                                    <img src="{{ asset('assets/icons/chevron-down.svg') }}" class="w-4 h-4 opacity-60" alt="">
                                </div>
                            </div>
                            @if(isset($errors) && $errors->has('wilayah'))
                                <p class="text-xs text-red-500">{{ $errors->first('wilayah') }}</p>
                            @endif
                        </div>

                        <!-- Minat Utama -->
                        <div class="flex flex-col gap-2">
                            <label for="minat_utama" class="text-[13px] font-semibold text-brand-dark">
                                Minat utama <span class="text-brand-muted font-normal">· wajib</span>
                            </label>
                            <div class="relative">
                                <select name="minat_utama" id="minat_utama" class="input-control w-full min-h-[48px] pr-8 appearance-none cursor-pointer">
                                    <option value="Relasi & emosi" selected>Relasi & emosi</option>
                                    <option value="Dukungan sebaya">Dukungan sebaya</option>
                                    <option value="Kemandirian">Kemandirian</option>
                                    <option value="Pengelolaan stres">Pengelolaan stres</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none">
                                    <img src="{{ asset('assets/icons/chevron-down.svg') }}" class="w-4 h-4 opacity-60" alt="">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Deskripsi Komunitas -->
                    <div class="flex flex-col gap-2">
                        <label for="deskripsi" class="text-[13px] font-semibold text-brand-dark">
                            Deskripsi <span class="text-brand-muted font-normal">· wajib</span>
                        </label>
                        <textarea
                            name="deskripsi"
                            id="deskripsi"
                            rows="4"
                            placeholder="Ruang dukungan sebaya untuk belajar mengenali emosi, menetapkan batas sehat, dan berbagi langkah kecil dalam suasana saling menghormati."
                            class="input-control w-full p-3.5 leading-[1.55]"
                        >{{ old('deskripsi', $komunitas->deskripsi ?? 'Ruang dukungan sebaya untuk belajar mengenali emosi, menetapkan batas sehat, dan berbagi langkah kecil dalam suasana saling menghormati.') }}</textarea>
                        @if(isset($errors) && $errors->has('deskripsi'))
                            <p class="text-xs text-red-500">{{ $errors->first('deskripsi') }}</p>
                        @endif
                    </div>

                    <!-- Koordinator melalui Platform -->
                    <div class="flex flex-col gap-1.5">
                        <label for="kontak" class="text-[13px] font-semibold text-brand-dark">
                            Koordinator melalui platform <span class="text-brand-muted font-normal">· wajib</span>
                        </label>
                        <div class="relative">
                            <input
                                type="text"
                                name="kontak"
                                id="kontak"
                                placeholder="Tim komunitas Bandung"
                                value="{{ old('kontak', $komunitas->kontak ?? 'Tim komunitas Bandung') }}"
                                class="input-control w-full min-h-[48px]"
                            >
                        </div>
                        <p class="text-[12px] text-brand-muted leading-tight">
                            Hubungi melalui pesan platform. Kontak pribadi tidak ditampilkan.
                        </p>
                    </div>

                    <!-- Agenda Terdekat -->
                    <div class="flex flex-col gap-2">
                        <label for="agenda" class="text-[13px] font-semibold text-brand-dark">
                            Agenda terdekat
                        </label>
                        <textarea
                            name="agenda"
                            id="agenda"
                            rows="3"
                            class="input-control w-full p-3.5 leading-[1.55]"
                        >{{ old('agenda', "7 November 2026 · 09.00–10.00 WIB · Daring\nBerbagi langkah kecil: mengenali kebutuhan dan dukungan.") }}</textarea>
                    </div>

                </div>

                <!-- Kolom Kanan: Pengaturan Keanggotaan & Tindakan -->
                <div class="w-full lg:w-[360px] flex flex-col gap-6 shrink-0">

                    <!-- Panel Pengaturan Keanggotaan -->
                    <div class="bg-white border border-brand-border rounded-[20px] p-6 shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-5">
                        <h3 class="text-[19px] font-semibold text-brand-purple tracking-[-0.5px]">
                            Pengaturan keanggotaan
                        </h3>

                        <!-- Kapasitas Anggota -->
                        <div class="flex flex-col gap-1.5">
                            <label for="kapasitas" class="text-[13px] font-semibold text-brand-dark">
                                Kapasitas anggota <span class="text-brand-muted font-normal">· wajib</span>
                            </label>
                            <input
                                type="number"
                                id="kapasitas"
                                name="kapasitas"
                                min="5"
                                max="200"
                                value="{{ old('kapasitas', 30) }}"
                                class="input-control w-full min-h-[48px]"
                            >
                            <p id="kapasitasKeterangan" class="text-[12px] text-brand-muted leading-tight">
                                24 anggota aktif · 6 tempat tersedia.
                            </p>
                        </div>

                        <!-- Status Komunitas -->
                        <div class="flex flex-col gap-1.5">
                            <label for="status_komunitas" class="text-[13px] font-semibold text-brand-dark">
                                Status komunitas <span class="text-brand-muted font-normal">· wajib</span>
                            </label>
                            <div class="relative">
                                @php
                                    $currentStatus = old('status_komunitas', $komunitas->status_komunitas ?? 'aktif');
                                @endphp
                                <select name="status_komunitas" id="status_komunitas" required class="input-control w-full min-h-[48px] pr-8 appearance-none cursor-pointer">
                                    <option value="aktif" {{ $currentStatus == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                    <option value="nonaktif" {{ $currentStatus == 'nonaktif' ? 'selected' : '' }}>Nonaktif / Draf</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none">
                                    <img src="{{ asset('assets/icons/chevron-down.svg') }}" class="w-4 h-4 opacity-60" alt="">
                                </div>
                            </div>
                        </div>

                        <!-- Pilihan Persetujuan -->
                        <label class="flex items-start gap-2.5 cursor-pointer">
                            <input type="checkbox" id="checkPersetujuan" class="custom-checkbox mt-0.5" checked>
                            <span class="text-[13px] text-brand-dark leading-[1.55]">
                                Persetujuan admin untuk anggota baru
                            </span>
                        </label>

                        <label class="flex items-start gap-2.5 cursor-pointer">
                            <input type="checkbox" id="checkAlias" class="custom-checkbox mt-0.5" checked>
                            <span class="text-[13px] text-brand-dark leading-[1.55]">
                                Tampilkan hanya alias anggota
                            </span>
                        </label>
                    </div>

                    <!-- Panel Simpan Perubahan -->
                    <div class="bg-white border border-brand-border rounded-[20px] p-6 shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">
                        <h3 class="text-[19px] font-semibold text-brand-purple tracking-[-0.5px]">
                            Simpan perubahan
                        </h3>
                        <p class="text-[13px] text-brand-dark leading-[1.55]">
                            Pengaturan berlaku setelah disimpan. Anggota menerima notifikasi umum jika ada perubahan agenda.
                        </p>

                        <div class="flex flex-wrap gap-2.5 pt-1">
                            <button type="submit" class="w-full h-[42px] bg-brand-purple text-white text-[13px] font-semibold rounded-[10px] hover:opacity-90 transition-opacity flex items-center justify-center">
                                Simpan komunitas
                            </button>
                        </div>
                        <div>
                        <a href="{{ route('adminkomunitas.index') }}" class="w-full h-[36px] text-brand-muted text-[13px] hover:text-brand-dark flex items-center justify-center">
                                Batalkan
                        </a>
                        </div>
                    </div>

                </div>

            </div>

            <!-- Panel Bawah: Aturan Ruang Wajib -->
            <div class="bg-white border border-brand-border rounded-[20px] p-6 shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">
                <h3 class="text-[19px] font-semibold text-brand-purple tracking-[-0.5px]">
                    Aturan ruang · wajib
                </h3>

                <div class="flex flex-col gap-2">
                    <label class="text-[13px] font-semibold text-brand-dark">Aturan komunitas</label>
                    <div class="bg-white border border-brand-border rounded-[8px] p-3.5 text-[13px] text-brand-dark leading-[1.55] flex flex-col gap-1">
                        <p>1. Jaga kerahasiaan dan gunakan alias.</p>
                        <p>2. Berbagi sesuai kenyamanan, tanpa tekanan untuk bercerita.</p>
                        <p>3. Hindari penilaian, promosi, dan penyebaran kontak.</p>
                        <p>4. Laporkan konten yang mengganggu melalui platform.</p>
                        <p>5. Komunitas bukan layanan darurat atau terapi individual.</p>
                    </div>
                </div>

                <label class="flex items-start gap-2.5 cursor-pointer pt-1">
                    <input type="checkbox" id="checkDisclaimer" required class="custom-checkbox mt-0.5" checked>
                    <span class="text-[13px] text-brand-dark leading-[1.55]">
                        Saya memastikan deskripsi, agenda, dan aturan tidak memuat data sensitif.
                    </span>
                </label>
            </div>

        </form>

        <!-- Kaki Aplikasi (Footer) -->
        <footer class="mt-auto px-9 py-[22px] flex items-center justify-between text-[11px] text-brand-muted">
            <span>© 2026 AMANKAN · Bertumbuh dengan dukungan</span>
            <span>Privasi · Pusat bantuan</span>
        </footer>

    </main>

    <!-- Asset Script JS Interaktif Modul Komunitas -->
    <script>
        {!! file_get_contents(resource_path('js/komunitas.js')) !!}
    </script>
</body>
</html>
