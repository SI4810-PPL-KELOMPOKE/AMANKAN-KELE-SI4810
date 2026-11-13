<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Program - AMANKAN</title>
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
    <!-- CSS dari resources/css/program.css -->
    <style>
        {!! file_get_contents(resource_path('css/program.css')) !!}
    </style>
    <!-- JS dari resources/js/program.js -->
    <script>
        {!! file_get_contents(resource_path('js/program.js')) !!}
    </script>
</head>

<body class="bg-brand-bg font-sans text-brand-dark antialiased min-h-screen flex">

    <!-- Sidebar -->
    <aside
        class="w-[244px] bg-white border-r border-brand-border flex flex-col gap-6 p-5 py-7 shrink-0 min-h-screen sticky top-0 self-start">
        <!-- Logo AMANKAN -->
        <div class="flex items-center gap-2.5">
            <div class="w-[34px] h-[38px] shrink-0">
                <img src="{{ asset('assets/icons/lambang.svg') }}" alt="Lambang AMANKAN"
                    class="w-full h-full object-contain">
            </div>
            <span class="font-bold text-[22px] tracking-[1.4px] text-brand-purple">AMANKAN</span>
        </div>

        <!-- Peran -->
        <div class="flex flex-col gap-1 leading-tight">
            <span class="text-[11px] font-normal text-brand-muted tracking-wider">RUANG ADMIN</span>
            <span class="text-[13px] font-semibold text-brand-dark">Pengelola AMANKAN</span>
        </div>

        <!-- Menu Utama -->
        <nav class="flex flex-col gap-1.5 flex-1 text-[13px]">
            <a href="#"
                class="flex items-center gap-2.5 h-[34px] px-3 rounded-lg text-brand-muted hover:bg-brand-bg hover:text-brand-dark transition-colors">
                <img src="{{ asset('assets/icons/layout-dashboard.svg') }}" class="w-[18px] h-[18px] opacity-70">
                <span>Ringkasan</span>
            </a>

            <!-- Verifikasi Laporan -->
            <div class="flex flex-col gap-0.5">
                <div class="flex items-center gap-2.5 h-[34px] px-3 text-brand-muted">
                    <img src="{{ asset('assets/icons/clipboard-check.svg') }}" class="w-[18px] h-[18px] opacity-70">
                    <span>Verifikasi laporan</span>
                </div>
                <a href="#" class="pl-10 pr-2 py-1 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-bg">Daftar
                    laporan</a>
                <a href="#"
                    class="pl-10 pr-2 py-1 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-bg">Pengaturan
                    pertanyaan</a>
            </div>

            <!-- Manajemen Program (Aktif) -->
            <div class="flex flex-col gap-0.5 mt-1">
                <div class="flex items-center gap-2.5 h-[34px] px-3 text-brand-purple font-medium">
                    <img src="{{ asset('assets/icons/sprout.svg') }}" class="w-[18px] h-[18px]">
                    <span>Manajemen program</span>
                </div>
                <a href="{{ route('admin.program.index') }}"
                    class="pl-10 pr-2 py-1.5 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-purpleLight hover:text-brand-purple transition-colors">
                    Daftar program
                </a>
                <a href="{{ route('admin.program.create') }}"
                    class="bg-brand-purpleLight pl-10 pr-2 py-1.5 rounded-[10px] text-[11px] font-semibold text-brand-purple">
                    Tambah program
                </a>
            </div>

            <!-- Peserta -->
            <div class="flex flex-col gap-0.5 mt-1">
                <div class="flex items-center gap-2.5 h-[34px] px-3 text-brand-muted">
                    <img src="{{ asset('assets/icons/users.svg') }}" class="w-[18px] h-[18px] opacity-70">
                    <span>Peserta</span>
                </div>
                <a href="#" class="pl-10 pr-2 py-1 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-bg">Daftar
                    peserta</a>
                <a href="#" class="pl-10 pr-2 py-1 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-bg">Detail
                    & keputusan</a>
                <a href="#"
                    class="pl-10 pr-2 py-1 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-bg">Kehadiran</a>
            </div>

            <div class="flex items-center gap-2.5 h-[34px] px-3 text-brand-muted hover:bg-brand-bg rounded-lg">
                <img src="{{ asset('assets/icons/calendar-days.svg') }}" class="w-[18px] h-[18px] opacity-70">
                <span>Jadwal konsultasi</span>
            </div>

            <div class="flex items-center gap-2.5 h-[34px] px-3 text-brand-muted hover:bg-brand-bg rounded-lg">
                <img src="{{ asset('assets/icons/phone.svg') }}" class="w-[18px] h-[18px] opacity-70">
                <span>Layanan bantuan</span>
            </div>

            <div class="flex items-center gap-2.5 h-[34px] px-3 text-brand-muted hover:bg-brand-bg rounded-lg">
                <img src="{{ asset('assets/icons/book-open.svg') }}" class="w-[18px] h-[18px] opacity-70">
                <span>Artikel</span>
            </div>

            <div class="flex items-center gap-2.5 h-[34px] px-3 text-brand-muted hover:bg-brand-bg rounded-lg">
                <img src="{{ asset('assets/icons/heart-handshake.svg') }}" class="w-[18px] h-[18px] opacity-70">
                <span>Komunitas</span>
            </div>

            <div class="flex items-center gap-2.5 h-[34px] px-3 text-brand-muted hover:bg-brand-bg rounded-lg">
                <img src="{{ asset('assets/icons/message-square-warning.svg') }}" class="w-[18px] h-[18px] opacity-70">
                <span>Pengaduan</span>
            </div>

            <div class="flex items-center gap-2.5 h-[34px] px-3 text-brand-muted hover:bg-brand-bg rounded-lg">
                <img src="{{ asset('assets/icons/user-round.svg') }}" class="w-[18px] h-[18px] opacity-70">
                <span>Profil</span>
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


        <form action="{{ route('admin.logout') }}" method="POST" class="pt-1">
            @csrf
            <button type="submit" class="text-[13px] text-brand-dark hover:text-brand-purple transition-colors"
                onclick="return confirm('Apakah kamu yakin ingin keluar?')">
                Keluar ↗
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

                <div class="flex items-center gap-2.5 cursor-pointer">
                    <div
                        class="w-[34px] h-[34px] rounded-full bg-brand-purpleSoft flex items-center justify-center text-brand-purple text-[12px] font-semibold">
                        AD
                    </div>
                    <span class="text-[13px] font-semibold text-brand-dark">Admin</span>
                    <span class="text-[14px] text-brand-purple">⌄</span>
                </div>
            </div>
        </header>

        <!-- Formulir Tambah Program A05 -->
        <form id="formTambahProgram" action="{{ route('admin.program.store') }}" method="POST"
            enctype="multipart/form-data" class="p-9 flex flex-col gap-6">
            @csrf
            <input type="hidden" name="action" id="formAction" value="publish">

            <!-- Pengantar Halaman -->
            <div class="flex flex-col gap-1.5">
                <span class="text-[12px] text-brand-muted">Admin / Tambah program / A05</span>
                <h1 class="text-[30px] font-semibold text-brand-purple tracking-[-0.6px] leading-tight">Tambah program
                </h1>
                <p class="text-[14px] text-brand-muted">Buat kegiatan baru · Lengkapi data dan unggah poster/gambar
                    program.</p>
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

                <!-- Kolom Kiri: Formulir Input -->
                <div class="flex-1 flex flex-col gap-6 min-w-0">

                    <!-- Panel 1: Informasi Program -->
                    <div
                        class="bg-white border border-brand-border p-6 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">
                        <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.6px]">Informasi program</h2>

                        <!-- Judul Program -->
                        <div class="flex flex-col gap-1.5">
                            <label class="text-[13px] font-semibold text-brand-dark">Judul program · wajib</label>
                            <input type="text" name="nama_program" id="inputJudul" required
                                value="{{ old('nama_program') }}" placeholder="Masukkan judul kegiatan"
                                class="input-focus bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark">
                        </div>

                        <!-- Baris Jenis & Fasilitator -->
                        <div class="grid grid-cols-2 gap-4">
                            <div class="flex flex-col gap-1.5">
                                <label class="text-[13px] font-semibold text-brand-dark">Jenis program · wajib</label>
                                <div class="relative">
                                    <select name="jenis_program" id="inputJenis" required
                                        class="input-focus w-full bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark appearance-none pr-8 cursor-pointer">
                                        <option value="" disabled {{ old('jenis_program') ? '' : 'selected' }}>Pilih
                                            jenis program</option>
                                        <option value="Pelatihan kewirausahaan" {{ old('jenis_program') == 'Pelatihan kewirausahaan' ? 'selected' : '' }}>Pelatihan kewirausahaan</option>
                                        <option value="Pelatihan wirausaha" {{ old('jenis_program') == 'Pelatihan wirausaha' ? 'selected' : '' }}>Pelatihan wirausaha</option>
                                        <option value="Lokakarya pemberdayaan" {{ old('jenis_program') == 'Lokakarya pemberdayaan' ? 'selected' : '' }}>Lokakarya pemberdayaan</option>
                                        <option value="Seminar literasi keuangan" {{ old('jenis_program') == 'Seminar literasi keuangan' ? 'selected' : '' }}>Seminar literasi keuangan</option>
                                    </select>
                                    <span
                                        class="absolute right-3.5 top-3.5 text-brand-muted pointer-events-none text-xs">⌄</span>
                                </div>
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label class="text-[13px] font-semibold text-brand-dark">Fasilitator · wajib</label>
                                <input type="text" name="fasilitator" id="inputFasilitator" required
                                    value="{{ old('fasilitator') }}" placeholder="Nama pembicara / narasumber"
                                    class="input-focus bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark">
                            </div>
                        </div>

                        <!-- Upload Gambar Program -->
                        <div class="flex flex-col gap-1.5">
                            <label class="text-[13px] font-semibold text-brand-dark">Gambar / Banner Program (POV
                                Pengguna)</label>
                            <input type="file" name="gambar" id="inputGambar" accept="image/*"
                                class="input-focus bg-white border border-brand-border rounded-[8px] px-3.5 py-2.5 text-[13px] text-brand-muted file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-[12px] file:font-semibold file:bg-brand-purpleLight file:text-brand-purple hover:file:opacity-90 cursor-pointer">
                            <span class="text-[11px] text-brand-muted">Format: JPG, PNG, atau WEBP. Gambar ini akan
                                tampil di katalog pengguna.</span>
                        </div>

                        <!-- Deskripsi -->
                        <div class="flex flex-col gap-1.5">
                            <label class="text-[13px] font-semibold text-brand-dark">Deskripsi · wajib</label>
                            <textarea name="deskripsi" id="inputDeskripsi" rows="3" required
                                placeholder="Jelaskan tujuan dan isi kegiatan..."
                                class="input-focus bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark leading-relaxed">{{ old('deskripsi') }}</textarea>
                        </div>

                        <!-- Syarat Peserta -->
                        <div class="flex flex-col gap-1.5">
                            <label class="text-[13px] font-semibold text-brand-dark">Syarat peserta</label>
                            <textarea name="syarat_peserta" id="inputSyarat" rows="2"
                                placeholder="Ketentuan atau kriteria peserta..."
                                class="input-focus bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark leading-relaxed">{{ old('syarat_peserta') }}</textarea>
                        </div>
                    </div>

                    <!-- Panel 2: Jadwal dan Pendaftaran -->
                    <div
                        class="bg-white border border-brand-border p-6 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">
                        <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.6px]">Jadwal dan pendaftaran
                        </h2>

                        <!-- Baris Tanggal & Waktu -->
                        <div class="grid grid-cols-2 gap-4">
                            <div class="flex flex-col gap-1.5">
                                <label class="text-[13px] font-semibold text-brand-dark">Tanggal · wajib</label>
                                <input type="date" name="tanggal_mulai" id="inputTanggal" required
                                    value="{{ old('tanggal_mulai') }}"
                                    class="input-focus bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark">
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label class="text-[13px] font-semibold text-brand-dark">Waktu · wajib</label>
                                <input type="text" name="waktu_program" id="inputWaktu" required
                                    value="{{ old('waktu_program') }}" placeholder="09.00–11.00 WIB"
                                    class="input-focus bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark">
                                <div class="flex gap-1.5 pt-0.5">
                                    <span onclick="setJamPreset('09.00–11.00 WIB')" class="chip-btn">09.00–11.00
                                        WIB</span>
                                    <span onclick="setJamPreset('13.30–15.30 WIB')" class="chip-btn">13.30–15.30
                                        WIB</span>
                                </div>
                            </div>
                        </div>

                        <!-- Baris Metode & Lokasi/Platform -->
                        <div class="grid grid-cols-2 gap-4">
                            <div class="flex flex-col gap-1.5">
                                <label class="text-[13px] font-semibold text-brand-dark">Metode · wajib</label>
                                <div class="relative">
                                    <select name="metode_program" id="inputMetode" required
                                        class="input-focus w-full bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark appearance-none pr-8 cursor-pointer">
                                        <option value="" disabled {{ old('metode_program') ? '' : 'selected' }}>Pilih
                                            metode</option>
                                        <option value="daring" {{ old('metode_program') == 'daring' ? 'selected' : '' }}>
                                            Daring</option>
                                        <option value="luring" {{ old('metode_program') == 'luring' ? 'selected' : '' }}>
                                            Luring</option>
                                    </select>
                                    <span
                                        class="absolute right-3.5 top-3.5 text-brand-muted pointer-events-none text-xs">⌄</span>
                                </div>
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label class="text-[13px] font-semibold text-brand-dark">Lokasi / platform ·
                                    wajib</label>
                                <input type="text" name="lokasi_program" id="inputLokasi" required
                                    value="{{ old('lokasi_program') }}" placeholder="Ruang Daring AMANKAN / Aula"
                                    class="input-focus bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark">
                            </div>
                        </div>

                        <!-- Baris Kuota Total & Tenggat Pendaftaran -->
                        <div class="grid grid-cols-2 gap-4">
                            <div class="flex flex-col gap-1.5">
                                <label class="text-[13px] font-semibold text-brand-dark">Kuota total · wajib</label>
                                <input type="number" name="kapasitas" id="inputKuota" min="1" required
                                    value="{{ old('kapasitas') }}" placeholder="Contoh: 40"
                                    class="input-focus bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark">
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label class="text-[13px] font-semibold text-brand-dark">Tenggat pendaftaran ·
                                    wajib</label>
                                <input type="datetime-local" name="tenggat_pendaftaran" id="inputTenggat" required
                                    value="{{ old('tenggat_pendaftaran') }}"
                                    class="input-focus bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark">
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Kolom Kanan: Status Publikasi & Pratinjau POV Pengguna -->
                <div class="w-[340px] flex flex-col gap-6 shrink-0">

                    <!-- Panel 1: Status Publikasi -->
                    <div
                        class="bg-white border border-brand-border p-6 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">
                        <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.6px]">Status publikasi</h2>

                        <div>
                            <span class="status-pill status-draft">
                                <span class="status-dot"></span> Draf Baru ({{ $nextCode }})
                            </span>
                        </div>

                        <p class="text-[13px] text-brand-muted leading-relaxed">
                            Draf hanya terlihat oleh admin. Program akan tampil untuk pendaftar jika Anda memilih
                            Terbitkan.
                        </p>

                        <!-- Pilihan Persetujuan Privasi -->
                        <div class="flex gap-2.5 items-start">
                            <input type="checkbox" id="checkPersetujuan" checked required
                                class="mt-1 w-4 h-4 rounded text-brand-purple focus:ring-brand-purple border-brand-border cursor-pointer">
                            <label for="checkPersetujuan"
                                class="text-[12px] text-brand-dark leading-snug cursor-pointer">
                                Deskripsi dan syarat tidak meminta informasi sensitif.
                            </label>
                        </div>

                        <!-- Tombol Aksi Halaman -->
                        <div class="flex flex-col gap-2 pt-2">
                            <button type="submit"
                                class="w-full h-[42px] bg-brand-purple text-white text-[13px] font-semibold rounded-[10px] hover:opacity-90 transition-opacity flex items-center justify-center">
                                Terbitkan program
                            </button>

                            <button type="button" onclick="setDrafAction()"
                                class="w-full h-[42px] bg-white border border-brand-border text-brand-purple text-[13px] font-semibold rounded-[10px] hover:bg-brand-bg transition-colors flex items-center justify-center">
                                Simpan sebagai draf
                            </button>

                            <a href="{{ route('admin.program.index') }}"
                                class="w-full h-[36px] text-brand-muted text-[13px] hover:text-brand-dark flex items-center justify-center">
                                Batalkan
                            </a>
                        </div>
                    </div>

                    <!-- Panel 2: Live Sync Pratinjau POV Pengguna -->
                    <div
                        class="bg-white border border-brand-border p-6 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-3">
                        <div class="flex justify-between items-center">
                            <h2 class="text-[16px] font-semibold text-brand-purple tracking-[-0.4px]">POV Pengguna
                                (Kartu)</h2>
                            <span class="text-[11px] font-mono text-brand-muted">{{ $nextCode }}</span>
                        </div>

                        <div
                            class="p-3 bg-brand-bg rounded-xl border border-brand-border flex flex-col gap-2 text-[13px]">
                            <!-- Gambar Pratinjau -->
                            <img id="prevGambar"
                                src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=600&auto=format&fit=crop&q=80"
                                alt="Preview Gambar"
                                class="w-full h-32 object-cover rounded-lg border border-brand-border">

                            <p id="prevJudul" class="font-bold text-brand-dark leading-snug">
                                (Judul program)
                            </p>
                            <p id="prevFasilitator" class="text-[11px] text-brand-muted">
                                Fasilitator / Narasumber
                            </p>
                            <div
                                class="border-t border-brand-border/70 pt-2 flex justify-between text-[11px] text-brand-dark mt-1">
                                <span id="prevJadwal">Tanggal & waktu</span>
                                <span id="prevKuota" class="font-semibold text-brand-purple">0 Kuota</span>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </form>

        <!-- Footer -->
        <footer
            class="mt-auto px-9 py-6 flex justify-between text-[11px] text-brand-muted border-t border-brand-border/60">
            <span>© 2026 AMANKAN · Bertumbuh dengan dukungan</span>
            <span>Privasi · Pusat bantuan</span>
        </footer>
    </main>

</body>

</html>