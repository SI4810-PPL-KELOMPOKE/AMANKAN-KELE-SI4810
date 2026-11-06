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
</head>
<body class="bg-brand-bg font-sans text-brand-dark antialiased min-h-screen flex">

    <!-- Navigasi Samping (Sidebar) -->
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
            <span class="text-[11px] font-normal text-brand-muted tracking-wider">RUANG ADMIN</span>
            <span class="text-[13px] font-semibold text-brand-dark">Pengelola AMANKAN</span>
        </div>

        <!-- Menu Utama -->
        <nav class="flex flex-col gap-1.5 flex-1 text-[13px]">
            <!-- Ringkasan -->
            <a href="#" class="flex items-center gap-2.5 h-[34px] px-3 rounded-lg text-brand-muted hover:bg-brand-bg hover:text-brand-dark transition-colors">
                <img src="{{ asset('assets/icons/layout-dashboard.svg') }}" class="w-[18px] h-[18px] opacity-70">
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

            <!-- Manajemen Program (Submenu Tambah Program Aktif) -->
            <div class="flex flex-col gap-0.5 mt-1">
                <div class="flex items-center gap-2.5 h-[34px] px-3 text-brand-purple font-medium">
                    <img src="{{ asset('assets/icons/sprout.svg') }}" class="w-[18px] h-[18px]">
                    <span>Manajemen program</span>
                </div>
                <a href="{{ route('admin.program.index') }}" class="pl-10 pr-2 py-1.5 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-purpleLight hover:text-brand-purple transition-colors">
                    Daftar program
                </a>
                <a href="{{ route('admin.program.create') }}" class="bg-brand-purpleLight pl-10 pr-2 py-1.5 rounded-[10px] text-[11px] font-semibold text-brand-purple">
                    Tambah program
                </a>
            </div>

            <!-- Peserta -->
            <div class="flex flex-col gap-0.5 mt-1">
                <div class="flex items-center gap-2.5 h-[34px] px-3 text-brand-muted">
                    <img src="{{ asset('assets/icons/users.svg') }}" class="w-[18px] h-[18px] opacity-70">
                    <span>Peserta</span>
                </div>
                <a href="#" class="pl-10 pr-2 py-1 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-bg">Daftar peserta</a>
                <a href="#" class="pl-10 pr-2 py-1 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-bg">Detail & keputusan</a>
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

            <!-- Komunitas -->
            <div class="flex items-center gap-2.5 h-[34px] px-3 text-brand-muted hover:bg-brand-bg rounded-lg">
                <img src="{{ asset('assets/icons/heart-handshake.svg') }}" class="w-[18px] h-[18px] opacity-70">
                <span>Komunitas</span>
            </div>

            <!-- Pengaduan -->
            <div class="flex items-center gap-2.5 h-[34px] px-3 text-brand-muted hover:bg-brand-bg rounded-lg">
                <img src="{{ asset('assets/icons/message-square-warning.svg') }}" class="w-[18px] h-[18px] opacity-70">
                <span>Pengaduan</span>
            </div>

            <!-- Profil -->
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

        <a href="#" class="text-[13px] text-brand-dark hover:text-brand-purple transition-colors pt-1">
            Keluar cepat ↗
        </a>
    </aside>

    <!-- Area Kerja Utama -->
    <main class="flex-1 flex flex-col min-w-0">
        <!-- Bilah Akun (Topbar) -->
        <header class="h-[84px] bg-white border-b border-brand-border flex items-center justify-between px-9 shrink-0">
            <p class="text-[13px] text-brand-muted">Langkah kecil, dukungan berarti.</p>

            <div class="flex items-center gap-4">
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

        <!-- Formulir Tambah Program A05 -->
        <form id="formTambahProgram" action="{{ route('admin.program.store') }}" method="POST" class="p-9 flex flex-col gap-6">
            @csrf
            <input type="hidden" name="action" id="formAction" value="publish">

            <!-- Pengantar Halaman -->
            <div class="flex flex-col gap-1.5">
                <span class="text-[12px] text-brand-muted">Admin / Tambah program / A05</span>
                <h1 class="text-[30px] font-semibold text-brand-purple tracking-[-0.6px] leading-tight">Tambah program</h1>
                <p class="text-[14px] text-brand-muted">Buat kegiatan baru · Lengkapi data sebelum menerbitkan pendaftaran.</p>
            </div>

            <!-- Notifikasi Error Validasi -->
            @if ($errors->any())
            <div class="p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <!-- Layout 2 Kolom -->
            <div class="flex gap-4.5 items-start">
                
                <!-- Kolom Kiri: Formulir Input -->
                <div class="flex-1 flex flex-col gap-6">
                    
                    <!-- Panel 1: Informasi Program -->
                    <div class="bg-white border border-brand-border p-6 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4.5">
                        <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.6px]">Informasi program</h2>

                        <!-- Judul Program -->
                        <div class="flex flex-col gap-1.5">
                            <label class="text-[13px] font-semibold text-brand-dark">Judul program · wajib</label>
                            <input type="text" name="nama_program" id="inputJudul" required
                                value="{{ old('nama_program') }}"
                                placeholder="Masukkan judul program"
                                class="bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark focus:outline-none focus:border-brand-purple">
                        </div>

                        <!-- Baris Jenis & Fasilitator -->
                        <div class="grid grid-cols-2 gap-4.5">
                            <div class="flex flex-col gap-1.5">
                                <label class="text-[13px] font-semibold text-brand-dark">Jenis program · wajib</label>
                                <div class="relative">
                                    <select name="jenis_program" id="inputJenis" required
                                        class="w-full bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark focus:outline-none focus:border-brand-purple appearance-none">
                                        <option value="" disabled {{ old('jenis_program') ? '' : 'selected' }}>Pilih jenis program ⌄</option>
                                        <option value="Lokakarya pemberdayaan" {{ old('jenis_program') == 'Lokakarya pemberdayaan' ? 'selected' : '' }}>Lokakarya pemberdayaan</option>
                                        <option value="Pelatihan keterampilan" {{ old('jenis_program') == 'Pelatihan keterampilan' ? 'selected' : '' }}>Pelatihan keterampilan</option>
                                        <option value="Pelatihan kewirausahaan" {{ old('jenis_program') == 'Pelatihan kewirausahaan' ? 'selected' : '' }}>Pelatihan kewirausahaan</option>
                                        <option value="Seminar literasi keuangan" {{ old('jenis_program') == 'Seminar literasi keuangan' ? 'selected' : '' }}>Seminar literasi keuangan</option>
                                        <option value="Konseling kelompok" {{ old('jenis_program') == 'Konseling kelompok' ? 'selected' : '' }}>Konseling kelompok</option>
                                    </select>
                                    <span class="absolute right-3.5 top-3.5 text-brand-muted pointer-events-none text-xs">⌄</span>
                                </div>
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label class="text-[13px] font-semibold text-brand-dark">Fasilitator · wajib</label>
                                <input type="text" name="fasilitator" id="inputFasilitator" required
                                    value="{{ old('fasilitator') }}"
                                    placeholder="Nama tim atau fasilitator"
                                    class="bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark focus:outline-none focus:border-brand-purple">
                            </div>
                        </div>

                        <!-- Deskripsi -->
                        <div class="flex flex-col gap-1.5">
                            <label class="text-[13px] font-semibold text-brand-dark">Deskripsi · wajib</label>
                            <textarea name="deskripsi" id="inputDeskripsi" rows="3" required
                                placeholder="Jelaskan tujuan dan isi kegiatan..."
                                class="bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark focus:outline-none focus:border-brand-purple leading-relaxed">{{ old('deskripsi') }}</textarea>
                        </div>

                        <!-- Syarat Peserta -->
                        <div class="flex flex-col gap-1.5">
                            <label class="text-[13px] font-semibold text-brand-dark">Syarat peserta</label>
                            <textarea name="syarat_peserta" id="inputSyarat" rows="2"
                                placeholder="Ketentuan atau kriteria peserta..."
                                class="bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark focus:outline-none focus:border-brand-purple leading-relaxed">{{ old('syarat_peserta') }}</textarea>
                        </div>
                    </div>

                    <!-- Panel 2: Jadwal dan Pendaftaran -->
                    <div class="bg-white border border-brand-border p-6 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4.5">
                        <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.6px]">Jadwal dan pendaftaran</h2>

                        <!-- Baris Tanggal & Waktu (Text Box) -->
                        <div class="grid grid-cols-2 gap-4.5">
                            <div class="flex flex-col gap-1.5">
                                <label class="text-[13px] font-semibold text-brand-dark">Tanggal · wajib</label>
                                <input type="date" name="tanggal_mulai" id="inputTanggal" required
                                    value="{{ old('tanggal_mulai') }}"
                                    class="bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark focus:outline-none focus:border-brand-purple">
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label class="text-[13px] font-semibold text-brand-dark">Waktu · wajib</label>
                                <input type="text" name="waktu_program" id="inputWaktu" required
                                    value="{{ old('waktu_program') }}"
                                    placeholder="09.00–11.00 WIB"
                                    class="bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark focus:outline-none focus:border-brand-purple">
                            </div>
                        </div>

                        <!-- Baris Metode & Lokasi/Platform -->
                        <div class="grid grid-cols-2 gap-4.5">
                            <div class="flex flex-col gap-1.5">
                                <label class="text-[13px] font-semibold text-brand-dark">Metode · wajib</label>
                                <div class="relative">
                                    <select name="metode_program" id="inputMetode" required
                                        class="w-full bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark focus:outline-none focus:border-brand-purple appearance-none">
                                        <option value="" disabled {{ old('metode_program') ? '' : 'selected' }}>Pilih metode ⌄</option>
                                        <option value="daring" {{ old('metode_program') == 'daring' ? 'selected' : '' }}>Daring</option>
                                        <option value="luring" {{ old('metode_program') == 'luring' ? 'selected' : '' }}>Luring</option>
                                    </select>
                                    <span class="absolute right-3.5 top-3.5 text-brand-muted pointer-events-none text-xs">⌄</span>
                                </div>
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label class="text-[13px] font-semibold text-brand-dark">Lokasi / platform · wajib</label>
                                <input type="text" name="lokasi_program" id="inputLokasi" required
                                    value="{{ old('lokasi_program') }}"
                                    placeholder="Contoh: Ruang Daring AMANKAN / Aula Pertemuan"
                                    class="bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark focus:outline-none focus:border-brand-purple">
                            </div>
                        </div>

                        <!-- Baris Kuota Total & Tenggat Pendaftaran -->
                        <div class="grid grid-cols-2 gap-4.5">
                            <div class="flex flex-col gap-1.5">
                                <label class="text-[13px] font-semibold text-brand-dark">Kuota total · wajib</label>
                                <input type="number" name="kapasitas" id="inputKuota" min="1" required
                                    value="{{ old('kapasitas') }}"
                                    placeholder="Contoh: 40"
                                    class="bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark focus:outline-none focus:border-brand-purple">
                                <span class="text-[12px] text-brand-muted">Valid · Bilangan bulat lebih dari 0.</span>
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label class="text-[13px] font-semibold text-brand-dark">Tenggat pendaftaran · wajib</label>
                                <input type="datetime-local" name="tenggat_pendaftaran" id="inputTenggat" required
                                    value="{{ old('tenggat_pendaftaran') }}"
                                    class="bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark focus:outline-none focus:border-brand-purple">
                                <span class="text-[12px] text-brand-muted">Valid · Sebelum program dimulai.</span>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Kolom Kanan: Status Publikasi & Pratinjau -->
                <div class="w-[360px] flex flex-col gap-6 shrink-0">
                    
                    <!-- Panel 1: Status Publikasi -->
                    <div class="bg-white border border-brand-border p-6 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">
                        <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.6px]">Status publikasi</h2>

                        <div>
                            <span class="inline-block bg-brand-draftLight text-brand-draft text-[11px] font-medium px-2.5 py-1 rounded-full">
                                Draf
                            </span>
                        </div>

                        <div class="text-[13px] font-semibold text-brand-dark">
                            {{ $nextCode }} · Program baru
                        </div>

                        <p class="text-[13px] text-brand-muted leading-relaxed">
                            Draf hanya terlihat oleh admin. Program belum muncul di daftar kegiatan pengguna.
                        </p>

                        <!-- Pilihan Persetujuan Privasi -->
                        <div class="flex gap-2.5 items-start">
                            <input type="checkbox" id="checkPersetujuan" checked required
                                class="mt-1 w-4 h-4 rounded text-brand-purple focus:ring-brand-purple border-brand-border">
                            <label for="checkPersetujuan" class="text-[13px] text-brand-dark leading-snug cursor-pointer">
                                Deskripsi dan syarat tidak meminta informasi sensitif.
                            </label>
                        </div>

                        <!-- Tombol Aksi Halaman -->
                        <div class="flex flex-col gap-2.5 mt-2">
                            <!-- Simpan Draf -->
                            <button type="button" onclick="submitDraft()" class="w-full h-[44px] bg-white border border-brand-border text-brand-purple text-[13px] font-semibold rounded-[12px] hover:bg-brand-bg transition-colors flex items-center justify-center">
                                Simpan draf
                            </button>

                            <!-- Terbitkan Program (Membuka Modal) -->
                            <button type="button" onclick="openConfirmModal()" class="w-full h-[44px] bg-brand-purple text-white text-[13px] font-semibold rounded-[12px] hover:opacity-90 transition-opacity flex items-center justify-center">
                                Terbitkan program
                            </button>

                            <!-- Batal -->
                            <a href="{{ route('admin.program.index') }}" class="w-full h-[44px] bg-white border border-brand-border text-brand-purple text-[13px] font-semibold rounded-[12px] hover:bg-brand-bg transition-colors flex items-center justify-center">
                                Batal
                            </a>
                        </div>
                    </div>

                    <!-- Panel 2: Pratinjau Singkat -->
                    <div class="bg-white border border-brand-border p-6 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-3">
                        <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.6px]">Pratinjau singkat</h2>

                        <p id="previewJudul" class="text-[16px] font-semibold text-brand-dark leading-snug">
                            (Judul program)
                        </p>

                        <p id="previewJadwal" class="text-[13px] font-normal text-brand-dark">
                            (Tanggal & waktu program)
                        </p>

                        <p id="previewMeta" class="text-[13px] font-normal text-brand-muted">
                            (Metode · Kuota · Jenis)
                        </p>

                        <button type="button" onclick="openConfirmModal()" class="w-full h-[44px] bg-white border border-brand-border text-brand-purple text-[13px] font-semibold rounded-[12px] hover:bg-brand-bg transition-colors mt-2">
                            Lihat pratinjau →
                        </button>
                    </div>

                </div>

            </div>
        </form>

        <!-- Kaki Aplikasi (Footer) -->
        <footer class="mt-auto px-9 py-6 flex justify-between text-[11px] text-brand-muted border-t border-brand-border/60">
            <span>© 2026 AMANKAN · Bertumbuh dengan dukungan</span>
            <span>Privasi · Pusat bantuan</span>
        </footer>
    </main>

    <!-- Modal Dialog Konfirmasi Publikasi -->
    <div id="modalKonfirmasi" class="fixed inset-0 bg-[#342c38]/40 backdrop-blur-sm z-50 flex items-center justify-center hidden">
        <div class="w-[650px] bg-white border border-brand-border rounded-[20px] p-7 shadow-[0px_14px_48px_0px_rgba(73,54,83,0.15)] flex flex-col gap-4.5 animate-in fade-in zoom-in-95 duration-150">
            <!-- Header Modal -->
            <div class="flex justify-between items-start">
                <h3 id="modalTitle" class="text-[19px] font-semibold text-brand-purple tracking-[-0.6px]">
                    Terbitkan program {{ $nextCode }}?
                </h3>
                <button type="button" onclick="closeConfirmModal()" class="text-brand-muted hover:text-brand-dark text-[22px] leading-none">
                    ×
                </button>
            </div>

            <!-- Pesan Pengantar -->
            <p id="modalDescription" class="text-[14px] text-brand-dark leading-relaxed">
                <strong id="modalNamaProgram">Program Baru</strong> akan tampil di daftar program pengguna dan dapat menerima pendaftaran.
            </p>

            <!-- Box Dampak Tindakan -->
            <div class="bg-brand-purpleLight p-4 rounded-[12px] text-[13px] text-brand-dark leading-relaxed">
                <p id="modalDetailDampak">
                    Program akan dibuka untuk pengguna AMANKAN.
                </p>
            </div>

            <p class="text-[12px] text-brand-muted leading-relaxed">
                Hasil setelah konfirmasi: status Draf → Terbit. Pesan hasil: “Program berhasil diterbitkan.”
            </p>

            <!-- Tombol Aksi Modal -->
            <div class="flex items-center gap-3 pt-2">
                <button type="button" onclick="closeConfirmModal()" class="h-[44px] px-[18px] bg-white border border-brand-border text-brand-purple text-[13px] font-semibold rounded-[12px] hover:bg-brand-bg transition-colors">
                    Batal
                </button>
                <button type="button" onclick="executePublish()" class="h-[44px] px-[18px] bg-brand-purple text-white text-[13px] font-semibold rounded-[12px] hover:opacity-90 transition-opacity">
                    Ya, terbitkan program
                </button>
            </div>
        </div>
    </div>

    <!-- Script JavaScript untuk Interaktivitas & Live Preview -->
    <script>
        function updateLivePreview() {
            const judul = document.getElementById('inputJudul').value || '(Judul program)';
            const jenis = document.getElementById('inputJenis').value || '(Jenis)';
            const tgl = document.getElementById('inputTanggal').value;
            const waktu = document.getElementById('inputWaktu').value || '(Waktu)';
            const metode = document.getElementById('inputMetode').value || '(Metode)';
            const kuota = document.getElementById('inputKuota').value || '0';

            let formattedTgl = tgl;
            if (tgl) {
                const dateObj = new Date(tgl);
                formattedTgl = dateObj.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
            } else {
                formattedTgl = '(Tanggal)';
            }

            document.getElementById('previewJudul').textContent = judul;
            document.getElementById('previewJadwal').textContent = `${formattedTgl} · ${waktu}`;
            document.getElementById('previewMeta').textContent = `${metode.charAt(0).toUpperCase() + metode.slice(1)} · Kuota ${kuota} peserta · ${jenis}`;
        }

        ['inputJudul', 'inputJenis', 'inputTanggal', 'inputWaktu', 'inputMetode', 'inputKuota'].forEach(id => {
            const el = document.getElementById(id);
            if (el) {
                el.addEventListener('input', updateLivePreview);
                el.addEventListener('change', updateLivePreview);
            }
        });

        // Buka Modal Konfirmasi
        function openConfirmModal() {
            const form = document.getElementById('formTambahProgram');
            if (!form.checkValidity()) {
                form.reportValidity();
                return;
            }

            const judul = document.getElementById('inputJudul').value;
            const tgl = document.getElementById('inputTanggal').value;
            const waktu = document.getElementById('inputWaktu').value;
            const metode = document.getElementById('inputMetode').value;
            const kuota = document.getElementById('inputKuota').value;

            document.getElementById('modalNamaProgram').textContent = judul;
            
            let formattedTgl = tgl;
            if (tgl) {
                const dateObj = new Date(tgl);
                formattedTgl = dateObj.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' });
            }

            document.getElementById('modalDetailDampak').textContent = 
                `${formattedTgl} · ${waktu} · ${metode.charAt(0).toUpperCase() + metode.slice(1)} · Kuota ${kuota}. Audiens: pengguna AMANKAN; tidak menampilkan daftar peserta.`;

            document.getElementById('modalKonfirmasi').classList.remove('hidden');
        }

        function closeConfirmModal() {
            document.getElementById('modalKonfirmasi').classList.add('hidden');
        }

        function executePublish() {
            document.getElementById('formAction').value = 'publish';
            document.getElementById('formTambahProgram').submit();
        }

        function submitDraft() {
            document.getElementById('formAction').value = 'draft';
            document.getElementById('formTambahProgram').submit();
        }

        updateLivePreview();
    </script>

</body>
</html>
