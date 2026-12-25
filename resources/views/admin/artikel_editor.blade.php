<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editor Artikel - AMANKAN</title>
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

    @php
        $defaultJudul = $isEdit ? $artikel->judul_artikel : 'Mengenali kekerasan nonfisik';
        $defaultKategori = $isEdit ? $artikel->kategori_artikel : 'Relasi aman';
        $defaultPenulis = $isEdit ? ($artikel->penulis === 'Tim Edukasi' ? 'Tim Edukasi AMANKAN' : $artikel->penulis_display) : 'Tim Edukasi AMANKAN';
        $defaultRingkasan = $isEdit
            ? $artikel->ringkasan_display
            : 'Kekerasan tidak selalu meninggalkan luka yang terlihat. Kenali pola yang membuatmu merasa tidak aman dan pelajari pilihan mencari dukungan sesuai kendalimu.';
        $defaultIsi = $isEdit
            ? $artikel->isi_artikel
            : "## Mengenali pola yang tidak sehat\n\nKekerasan nonfisik dapat berupa penghinaan berulang, ancaman, manipulasi perasaan, atau pembatasan akses pada dukungan dan keuangan. Pola ini sering berkembang perlahan dan mengikis rasa aman, bukan hanya satu peristiwa. Kamu tidak harus memberi label pada situasi untuk mulai mencari informasi.\n\n## Utamakan rasa aman dan pilihanmu\n\nJika percakapan terasa menekan, kamu boleh mengambil jeda atau mencari tempat yang aman menurut keadaanmu. Tidak semua situasi aman untuk dihadapi secara langsung. Pilih langkah yang paling memungkinkan bagimu dan hindari menyimpan rencana di perangkat yang dipantau orang lain jika itu membuatmu tidak aman.\n\n## Mencari dukungan tanpa dipaksa bercerita\n\nKamu dapat menghubungi orang tepercaya atau mencari informasi pendampingan profesional. Sampaikan hanya informasi yang terasa nyaman. Mintalah penjelasan tentang privasi, pilihan layanan, dan apa yang akan terjadi selanjutnya sebelum menyetujui langkah apa pun.";

        $currentStatus = $isEdit ? $artikel->status_artikel : 'draft';
        $statusMap = [
            'draft' => ['label' => 'Draf', 'class' => 'bg-brand-draftLight text-brand-draft'],
            'terbit' => ['label' => 'Terbit', 'class' => 'bg-brand-greenLight text-brand-green'],
            'arsip' => ['label' => 'Arsip', 'class' => 'bg-brand-purpleLight text-brand-purple'],
        ];
        $st = $statusMap[$currentStatus] ?? $statusMap['draft'];
    @endphp

    <!-- Sidebar Sesuai Mockup A16 -->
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

            <!-- Artikel (Aktif sesuai A16) -->
            <div class="flex flex-col gap-0.5 mt-0.5">
                <div class="flex items-center gap-2.5 h-[32px] px-3 text-brand-purple font-medium">
                    <img src="{{ asset('assets/icons/book-open.svg') }}" class="w-[17px] h-[17px]">
                    <span>Artikel</span>
                </div>
                <a href="{{ route('admin.artikel.index') }}" class="pl-10 pr-2 py-1 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-purpleLight hover:text-brand-purple transition-colors">
                    Artikel edukasi
                </a>
                <a href="{{ $isEdit ? route('admin.artikel.edit', $artikel->id_artikel) : route('admin.artikel.create') }}" class="bg-brand-purpleLight pl-10 pr-2 py-1.5 rounded-[10px] text-[11px] font-semibold text-brand-purple">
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
        <!-- Topbar (Sesuai A16 dengan badge Data contoh) -->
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

        <!-- Formulir Editor Artikel A16 -->
        <form id="formEditorArtikel"
            action="{{ $isEdit ? route('admin.artikel.update', $artikel->id_artikel) : route('admin.artikel.store') }}"
            method="POST"
            enctype="multipart/form-data"
            class="p-9 flex flex-col gap-6">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif
            <input type="hidden" name="action" id="formAction" value="draft">

            <!-- Pengantar Halaman -->
            <div class="flex flex-col gap-1.5">
                <span class="text-[12px] text-brand-muted">Admin / Editor artikel / A16</span>
                <h1 class="text-[30px] font-semibold text-brand-purple tracking-[-0.6px] leading-tight">Editor artikel</h1>
                <p class="text-[14px] text-brand-muted">
                    <span id="editorSubtitleJudul">{{ $defaultJudul }}</span>
                    · Draf editorial · Perubahan belum terlihat oleh pembaca.
                </p>
            </div>

            <!-- Banner Pengingat Privasi Atas (Sesuai A16) -->
            <div class="bg-brand-greenLight p-4 rounded-[14px] flex items-start gap-3">
                <div class="w-5 h-5 shrink-0 mt-0.5">
                    <img src="{{ asset('assets/icons/perlindungan-privasi.svg') }}" class="w-full h-full object-contain">
                </div>
                <div class="flex flex-col gap-0.5">
                    <span class="text-[13px] font-semibold text-brand-dark">Konten edukasi, bukan publikasi kasus</span>
                    <p class="text-[13px] text-brand-muted leading-snug">
                        Gunakan contoh umum tanpa mengutip laporan pengguna. Periksa kembali judul, ringkasan, dan isi agar tidak mengandung identitas, alamat aman, atau kronologi sensitif.
                    </p>
                </div>
            </div>

            <!-- Notifikasi Error Validasi -->
            @if (isset($errors) && $errors->any())
            <div class="p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <!-- Layout 2 Kolom -->
            <div class="flex gap-6 items-start">

                <!-- Kolom Kiri: Informasi Artikel & Isi Artikel -->
                <div class="flex-1 flex flex-col gap-6 min-w-0">

                    <!-- Panel 1: Informasi Artikel (Sesuai A16) -->
                    <div class="bg-white border border-brand-border p-6 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">
                        <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.6px]">Informasi artikel</h2>

                        <!-- Judul -->
                        <div class="flex flex-col gap-1.5">
                            <label for="inputJudul" class="text-[12px] font-semibold text-brand-dark">Judul · wajib</label>
                            <input type="text" name="judul_artikel" id="inputJudul" required
                                value="{{ old('judul_artikel', $defaultJudul) }}"
                                placeholder="Mengenali kekerasan nonfisik"
                                class="input-focus bg-white border border-brand-border rounded-[10px] px-3.5 py-2.5 text-[14px] text-brand-dark">
                        </div>

                        <!-- Kategori & Penulis -->
                        <div class="grid grid-cols-2 gap-4">
                            <div class="flex flex-col gap-1.5">
                                <label for="inputKategori" class="text-[12px] font-semibold text-brand-dark">Kategori · wajib</label>
                                <div class="relative">
                                    <select name="kategori_artikel" id="inputKategori" required
                                        class="input-focus w-full bg-white border border-brand-border rounded-[10px] px-3.5 py-2.5 text-[14px] text-brand-dark appearance-none pr-8 cursor-pointer">
                                        @foreach ($kategoriList as $kat)
                                            <option value="{{ $kat }}" {{ old('kategori_artikel', $defaultKategori) === $kat ? 'selected' : '' }}>
                                                {{ $kat }} ⌄
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label for="inputPenulis" class="text-[12px] font-semibold text-brand-dark">Penulis · wajib</label>
                                <input type="text" name="penulis" id="inputPenulis" required
                                    value="{{ old('penulis', $defaultPenulis) }}"
                                    placeholder="Tim Edukasi AMANKAN"
                                    class="input-focus bg-white border border-brand-border rounded-[10px] px-3.5 py-2.5 text-[14px] text-brand-dark">
                            </div>
                        </div>

                        <!-- Ringkasan -->
                        <div class="flex flex-col gap-1.5">
                            <label for="inputRingkasan" class="text-[12px] font-semibold text-brand-dark">Ringkasan · wajib</label>
                            <textarea name="ringkasan" id="inputRingkasan" rows="3" required
                                placeholder="Kekerasan tidak selalu meninggalkan luka yang terlihat..."
                                class="input-focus bg-white border border-brand-border rounded-[10px] px-3.5 py-2.5 text-[14px] text-brand-dark leading-relaxed">{{ old('ringkasan', $defaultRingkasan) }}</textarea>
                        </div>
                    </div>

                    <!-- Panel 2: Isi Artikel · Wajib (Sesuai A16) -->
                    <div class="bg-white border border-brand-border p-6 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">
                        <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.6px]">Isi artikel · wajib</h2>

                        <!-- Baris Toolbar Abu-abu Hangat (Sesuai A16: Paragraf v, B, I, • Daftar, Tautan) -->
                        <div class="bg-[#f3eeec] rounded-[10px] px-4 py-2.5 flex items-center gap-5 text-[13px] text-brand-dark">
                            <button type="button" onclick="formatEditorText('h2')" class="hover:text-brand-purple transition-colors flex items-center gap-1">
                                <span>Paragraf</span>
                                <span class="text-[11px] text-brand-muted">⌄</span>
                            </button>
                            <button type="button" onclick="formatEditorText('bold')" class="font-bold hover:text-brand-purple transition-colors">
                                B
                            </button>
                            <button type="button" onclick="formatEditorText('italic')" class="italic hover:text-brand-purple transition-colors">
                                I
                            </button>
                            <button type="button" onclick="formatEditorText('list')" class="hover:text-brand-purple transition-colors">
                                • Daftar
                            </button>
                            <button type="button" onclick="formatEditorText('link')" class="hover:text-brand-purple transition-colors">
                                Tautan
                            </button>
                        </div>

                        <!-- Area Editor Visual Kaya (Sesuai A16) + Sinkronisasi ke Textarea Form -->
                        <div id="richEditorArea" contenteditable="true"
                            class="artikel-prose min-h-[280px] focus:outline-none rounded-[10px] py-1"></div>

                        <textarea name="isi_artikel" id="inputIsiArtikel" class="hidden" required>{{ old('isi_artikel', $defaultIsi) }}</textarea>

                        <!-- Catatan Kaki Panel Isi Artikel (Sesuai A16) -->
                        <p class="text-[12px] text-brand-muted leading-relaxed pt-1">
                            Materi edukasi umum ini bukan diagnosis atau pengganti pertolongan profesional. Tidak menggunakan kisah pengguna. Jika ada bahaya segera, pertimbangkan bantuan setempat yang benar-benar tersedia dan aman diakses.
                        </p>
                    </div>

                </div>

                <!-- Kolom Kanan: Pengaturan Publikasi & Pratinjau (Sesuai A16) -->
                <div class="w-[340px] flex flex-col gap-6 shrink-0">

                    <!-- Panel 1: Pengaturan Publikasi -->
                    <div class="bg-white border border-brand-border p-6 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">
                        <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.6px]">Pengaturan publikasi</h2>

                        <div>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-semibold {{ $st['class'] }}">
                                {{ $st['label'] }}
                            </span>
                        </div>

                        <p class="text-[12px] text-brand-muted">
                            Disimpan {{ $isEdit ? $artikel->waktu_simpan_display : '2 Nov 2026, 10.20 WIB' }} · Admin
                        </p>

                        <!-- Checkbox Pernyataan Verifikasi -->
                        <label for="checkAkurasi" class="flex gap-2.5 items-start cursor-pointer">
                            <input type="checkbox" id="checkAkurasi" checked
                                class="mt-0.5 w-4 h-4 rounded accent-[#493653] border-brand-border cursor-pointer">
                            <span class="text-[12px] text-brand-dark leading-snug">
                                Saya sudah memeriksa akurasi bahasa dan tidak memuat data kasus sensitif.
                            </span>
                        </label>

                        <!-- Tombol Aksi Publikasi (Sesuai Urutan & Lebar Pill A16) -->
                        <div class="flex flex-col items-start gap-2.5 pt-1">
                            <button type="button" onclick="submitAsDraft()"
                                class="px-4 py-2 bg-white border border-brand-border text-brand-dark text-[13px] font-semibold rounded-[10px] hover:bg-brand-bg transition-colors">
                                Simpan draf
                            </button>

                            <button type="button" onclick="openPreviewModal()"
                                class="px-4 py-2 bg-white border border-brand-border text-brand-dark text-[13px] font-semibold rounded-[10px] hover:bg-brand-bg transition-colors">
                                Pratinjau artikel
                            </button>

                            <button type="button" onclick="openPublishModal()"
                                class="px-4 py-2 bg-brand-purple text-white text-[13px] font-semibold rounded-[10px] hover:opacity-90 transition-opacity">
                                Terbitkan
                            </button>

                            <a href="{{ route('admin.artikel.index') }}"
                                class="px-4 py-2 bg-white border border-brand-border text-brand-dark text-[13px] font-semibold rounded-[10px] hover:bg-brand-bg transition-colors inline-flex items-center">
                                Kembali ke daftar
                            </a>
                        </div>

                        <p class="text-[12px] text-brand-muted leading-relaxed">
                            Publikasi memerlukan konfirmasi audiens. Draf tetap privat sampai dikonfirmasi.
                        </p>
                    </div>

                    <!-- Panel 2: Kartu Pratinjau Pembaca (Sesuai Kolom Kanan Bawah A16) -->
                    <div class="bg-white border border-brand-border p-6 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-3">
                        <span id="prevKategori" class="text-[12px] font-medium text-brand-muted">
                            {{ $defaultKategori }}
                        </span>

                        <h3 id="prevJudul" class="text-[19px] font-semibold text-brand-purple tracking-[-0.4px] leading-snug">
                            {{ $defaultJudul }}
                        </h3>

                        <p id="prevRingkasan" class="text-[13px] text-brand-muted leading-relaxed">
                            {{ $defaultRingkasan }}
                        </p>

                        <p class="text-[13px] text-brand-muted leading-relaxed pt-1">
                            Penghinaan berulang dan pembatasan dukungan dapat memengaruhi rasa aman. Kamu berhak mencari informasi sesuai pilihanmu.
                        </p>
                    </div>

                </div>

            </div>
        </form>

        <!-- Footer -->
        <footer class="mt-auto px-9 py-6 flex justify-between text-[11px] text-brand-muted border-t border-brand-border/60">
            <span>© 2026 AMANKAN · Bertumbuh dengan dukungan</span>
            <span>Privasi · Pusat bantuan</span>
        </footer>
    </main>

    <!-- Modal Konfirmasi Terbitkan Artikel (Sesuai A16 — Terbitkan artikel edukasi?) -->
    <div id="modalPublishArtikel" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#342c38]/40 backdrop-blur-[1px] p-4">
        <div class="bg-white border border-brand-border rounded-[20px] shadow-2xl w-full max-w-[460px] p-6 flex flex-col gap-4">
            <div class="flex items-start justify-between gap-3">
                <h3 class="text-[19px] font-semibold text-brand-purple tracking-[-0.4px]">
                    Terbitkan artikel edukasi?
                </h3>
                <button type="button" onclick="closePublishModal()" class="text-brand-muted hover:text-brand-dark text-lg leading-none">
                    ×
                </button>
            </div>

            <p id="publishModalDesc" class="text-[13px] text-brand-dark leading-relaxed">
                "{{ $defaultJudul }}" akan dipublikasikan atas nama {{ $defaultPenulis }}.
            </p>

            <div class="bg-brand-purpleLight rounded-[12px] p-4 text-[12px] text-brand-dark leading-relaxed">
                Audiens: semua pengunjung halaman edukasi, termasuk yang belum masuk akun. Konten berupa panduan umum; tidak memuat kasus, identitas, atau catatan konsultasi pengguna.
            </div>

            <p class="text-[12px] text-brand-muted leading-relaxed">
                Hasil setelah konfirmasi: status berubah Draf → Terbit, artikel muncul di daftar edukasi dan waktu publikasi tercatat. Contoh pesan hasil: "Artikel berhasil diterbitkan."
            </p>

            <div class="flex items-center justify-start gap-2.5 pt-1">
                <button type="button" onclick="closePublishModal()"
                    class="px-4 py-2 rounded-[10px] border border-brand-border bg-white text-[13px] font-semibold text-brand-dark hover:bg-brand-bg transition-colors">
                    Batal
                </button>
                <button type="button" onclick="confirmPublishSubmit()"
                    class="px-4 py-2 rounded-[10px] bg-brand-purple text-white text-[13px] font-semibold hover:opacity-90 transition-opacity">
                    Ya, terbitkan artikel
                </button>
            </div>

            <span class="text-[11px] text-brand-muted">
                Pratinjau konfirmasi · Tidak ada tindakan nyata pada data contoh.
            </span>
        </div>
    </div>

    <!-- Modal Pratinjau Artikel Langsung -->
    <div id="modalPreviewArtikel" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#342c38]/40 backdrop-blur-[1px] p-4">
        <div class="bg-white border border-brand-border rounded-[20px] shadow-2xl w-full max-w-[680px] max-h-[85vh] overflow-y-auto p-7 flex flex-col gap-4">
            <div class="flex items-center justify-between border-b border-brand-border pb-3">
                <div class="flex items-center gap-2">
                    <span id="modalPrevKategori" class="text-[11px] font-semibold px-2.5 py-1 rounded-full bg-brand-purpleLight text-brand-purple">
                        {{ $defaultKategori }}
                    </span>
                    <span class="text-[12px] text-brand-muted">Pratinjau Pembaca</span>
                </div>
                <button type="button" onclick="closePreviewModal()" class="text-brand-muted hover:text-brand-dark text-xl leading-none">
                    ×
                </button>
            </div>

            <h2 id="modalPrevJudul" class="text-[26px] font-semibold text-brand-purple tracking-[-0.5px] leading-snug">
                {{ $defaultJudul }}
            </h2>

            <p class="text-[12px] text-brand-muted">
                Ditulis oleh <span id="modalPrevPenulis" class="font-medium text-brand-dark">{{ $defaultPenulis }}</span> · 5 menit baca
            </p>

            <div class="bg-brand-bg border border-brand-border rounded-[12px] p-4 text-[13px] text-brand-dark leading-relaxed" id="modalPrevRingkasan">
                {{ $defaultRingkasan }}
            </div>

            <div id="modalPrevIsi" class="artikel-prose pt-1"></div>

            <div class="bg-brand-greenLight p-4 rounded-[12px] text-[12px] text-brand-dark leading-relaxed mt-2">
                <strong>Catatan privasi & keamanan:</strong> Artikel ini bersifat informatif dan edukatif umum. Kamu memegang kendali penuh atas langkah yang nyaman untukmu.
            </div>

            <div class="flex justify-end pt-2">
                <button type="button" onclick="closePreviewModal()"
                    class="px-4 py-2 rounded-[10px] bg-brand-purple text-white text-[13px] font-semibold hover:opacity-90">
                    Tutup pratinjau
                </button>
            </div>
        </div>
    </div>

</body>
</html>
