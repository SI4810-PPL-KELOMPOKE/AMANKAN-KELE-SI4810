<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Program & Kuota - AMANKAN</title>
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
                    class="pl-10 pr-2 py-1.5 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-purpleLight hover:text-brand-purple transition-colors">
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

        <!-- Formulir Edit Program A06 -->
        <form action="{{ route('admin.program.update', $program->id_program) }}" method="POST"
            enctype="multipart/form-data" class="p-9 flex flex-col gap-6">
            @csrf
            @method('PUT')

            <!-- Pengantar Halaman -->
            <div class="flex flex-col gap-1.5">
                <span class="text-[12px] text-brand-muted">Admin / Edit program & kuota / A06</span>
                <h1 class="text-[30px] font-semibold text-brand-purple tracking-[-0.6px] leading-tight">Edit program &
                    kuota</h1>
                <p class="text-[14px] text-brand-muted">
                    PG-{{ str_pad($program->id_program, 3, '0', STR_PAD_LEFT) }} · {{ $program->nama_program }}
                </p>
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

            <!-- Ringkasan Aktivitas (4 Kartu Metrik dengan Kalkulator Sisa Kuota) -->
            <div class="grid grid-cols-4 gap-4">
                <div
                    class="card-hover bg-white border border-brand-border p-5 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-2">
                    <span class="text-[13px] text-brand-muted">Kuota total</span>
                    <span id="metricKuota"
                        class="text-[30px] font-semibold text-brand-purple">{{ $program->kapasitas }}</span>
                    <span class="text-[12px] text-brand-muted">Batas minimum: {{ $diterima }}</span>
                </div>

                <div
                    class="card-hover bg-white border border-brand-border p-5 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-2">
                    <span class="text-[13px] text-brand-muted">Diterima</span>
                    <span class="text-[30px] font-semibold text-brand-purple">{{ $diterima }}</span>
                    <span class="text-[12px] text-brand-muted">Peserta aktif</span>
                </div>

                <div
                    class="card-hover bg-white border border-brand-border p-5 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-2">
                    <span class="text-[13px] text-brand-muted">Menunggu</span>
                    <span class="text-[30px] font-semibold text-brand-purple">{{ $menunggu }}</span>
                    <span class="text-[12px] text-brand-muted">Belum mengurangi kuota</span>
                </div>

                <div
                    class="card-hover bg-white border border-brand-border p-5 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-2">
                    <span class="text-[13px] text-brand-muted">Sisa tempat</span>
                    <span id="metricSisa" class="text-[30px] font-semibold text-brand-purple">{{ $sisaTempat }}</span>
                    <span class="text-[12px] text-brand-muted">Otomatis dihitung realtime</span>
                </div>
            </div>

            <!-- Layout 2 Kolom -->
            <div class="flex gap-6 items-start">

                <!-- Kolom Kiri: Formulir Edit -->
                <div class="flex-1 flex flex-col gap-6 min-w-0">

                    <!-- Panel 1: Informasi Program -->
                    <div
                        class="bg-white border border-brand-border p-6 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">
                        <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.6px]">Informasi program</h2>

                        <!-- Judul Program -->
                        <div class="flex flex-col gap-1.5">
                            <label class="text-[13px] font-semibold text-brand-dark">Judul program · wajib</label>
                            <input type="text" name="nama_program" required
                                value="{{ old('nama_program', $program->nama_program) }}"
                                class="input-focus bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark">
                        </div>

                        <!-- Baris Jenis & Fasilitator -->
                        <div class="grid grid-cols-2 gap-4">
                            <div class="flex flex-col gap-1.5">
                                <label class="text-[13px] font-semibold text-brand-dark">Jenis program</label>
                                <div class="relative">
                                    <select name="jenis_program" required
                                        class="input-focus w-full bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark appearance-none pr-8 cursor-pointer">
                                        <option value="Pelatihan kewirausahaan" {{ old('jenis_program', $program->jenis_program) == 'Pelatihan kewirausahaan' ? 'selected' : '' }}>
                                            Pelatihan kewirausahaan</option>
                                        <option value="Pelatihan wirausaha" {{ old('jenis_program', $program->jenis_program) == 'Pelatihan wirausaha' ? 'selected' : '' }}>
                                            Pelatihan wirausaha</option>
                                        <option value="Lokakarya pemberdayaan" {{ old('jenis_program', $program->jenis_program) == 'Lokakarya pemberdayaan' ? 'selected' : '' }}>
                                            Lokakarya pemberdayaan</option>
                                        <option value="Seminar literasi keuangan" {{ old('jenis_program', $program->jenis_program) == 'Seminar literasi keuangan' ? 'selected' : '' }}>
                                            Seminar literasi keuangan</option>
                                    </select>
                                    <span
                                        class="absolute right-3.5 top-3.5 text-brand-muted pointer-events-none text-xs">⌄</span>
                                </div>
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label class="text-[13px] font-semibold text-brand-dark">Fasilitator</label>
                                <input type="text" name="fasilitator" required
                                    value="{{ old('fasilitator', $program->fasilitator) }}"
                                    class="input-focus bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark">
                            </div>
                        </div>

                        <!-- Ganti Gambar Program -->
                        <div class="flex flex-col gap-2">
                            <label class="text-[13px] font-semibold text-brand-dark">Gambar Program (POV
                                Pengguna)</label>
                            <div class="flex items-center gap-4">
                                <img id="editGambarPreview" src="{{ $program->gambar_url }}"
                                    alt="{{ $program->nama_program }}"
                                    class="w-20 h-20 rounded-xl object-cover border border-brand-border shadow-sm">
                                <div class="flex-1 flex flex-col gap-1">
                                    <input type="file" name="gambar" id="editGambarInput" accept="image/*"
                                        class="input-focus bg-white border border-brand-border rounded-[8px] px-3.5 py-2 text-[12px] text-brand-muted file:mr-2 file:py-1 file:px-2.5 file:rounded file:border-0 file:text-[11px] file:font-semibold file:bg-brand-purpleLight file:text-brand-purple hover:file:opacity-90 cursor-pointer">
                                    <span class="text-[11px] text-brand-muted">Pilih gambar baru untuk mengganti gambar
                                        saat ini.</span>
                                </div>
                            </div>
                        </div>

                        <!-- Deskripsi -->
                        <div class="flex flex-col gap-1.5">
                            <label class="text-[13px] font-semibold text-brand-dark">Deskripsi</label>
                            <textarea name="deskripsi" rows="3" required
                                class="input-focus bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark leading-relaxed">{{ old('deskripsi', $program->deskripsi) }}</textarea>
                        </div>

                        <!-- Syarat Peserta -->
                        <div class="flex flex-col gap-1.5">
                            <label class="text-[13px] font-semibold text-brand-dark">Syarat peserta</label>
                            <textarea name="syarat_peserta" rows="2"
                                class="input-focus bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark leading-relaxed">{{ old('syarat_peserta', $program->syarat_peserta) }}</textarea>
                        </div>
                    </div>

                    <!-- Panel 2: Jadwal, Lokasi, dan Kuota -->
                    <div
                        class="bg-white border border-brand-border p-6 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">
                        <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.6px]">Jadwal, lokasi, dan
                            kuota</h2>

                        <!-- Baris Tanggal & Waktu Program -->
                        <div class="grid grid-cols-2 gap-4">
                            <div class="flex flex-col gap-1.5">
                                <label class="text-[13px] font-semibold text-brand-dark">Tanggal program</label>
                                <input type="date" name="tanggal_mulai" required
                                    value="{{ old('tanggal_mulai', $program->tanggal_mulai) }}"
                                    class="input-focus bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark">
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label class="text-[13px] font-semibold text-brand-dark">Waktu</label>
                                @php
                                    $wkt = substr($program->waktu_mulai ?? '09:00', 0, 5) . '–' . substr($program->waktu_selesai ?? '12:00', 0, 5) . ' WIB';
                                @endphp
                                <input type="text" name="waktu_program" id="inputWaktu" required
                                    value="{{ old('waktu_program', $wkt) }}"
                                    class="input-focus bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark">
                            </div>
                        </div>

                        <!-- Baris Metode & Lokasi/Platform -->
                        <div class="grid grid-cols-2 gap-4">
                            <div class="flex flex-col gap-1.5">
                                <label class="text-[13px] font-semibold text-brand-dark">Metode</label>
                                <div class="relative">
                                    <select name="metode_program" required
                                        class="input-focus w-full bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark appearance-none pr-8 cursor-pointer">
                                        <option value="daring" {{ old('metode_program', $program->metode_program) == 'daring' ? 'selected' : '' }}>Daring</option>
                                        <option value="luring" {{ old('metode_program', $program->metode_program) == 'luring' ? 'selected' : '' }}>Luring</option>
                                    </select>
                                    <span
                                        class="absolute right-3.5 top-3.5 text-brand-muted pointer-events-none text-xs">⌄</span>
                                </div>
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label class="text-[13px] font-semibold text-brand-dark">Lokasi / platform</label>
                                <input type="text" name="lokasi_program" required
                                    value="{{ old('lokasi_program', $program->lokasi_program ?? $program->link_webinar) }}"
                                    class="input-focus bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark">
                            </div>
                        </div>

                        <!-- Baris Kuota Total & Tenggat Pendaftaran -->
                        <div class="grid grid-cols-2 gap-4">
                            <div class="flex flex-col gap-1.5">
                                <label class="text-[13px] font-semibold text-brand-dark">Kuota total · wajib</label>
                                <input type="number" name="kapasitas" id="inputEditKapasitas"
                                    data-diterima="{{ $diterima }}" min="{{ $diterima }}" required
                                    value="{{ old('kapasitas', $program->kapasitas) }}"
                                    class="input-focus bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark">
                                <span class="text-[12px] text-brand-muted">Batas minimal: {{ $diterima }} peserta
                                    diterima.</span>
                            </div>

                            <div class="flex flex-col gap-1.5">
                                <label class="text-[13px] font-semibold text-brand-dark">Tenggat pendaftaran</label>
                                <input type="datetime-local" name="tenggat_pendaftaran" required
                                    value="{{ old('tenggat_pendaftaran', date('Y-m-d\TH:i', strtotime($program->tenggat_pendaftaran ?? now()))) }}"
                                    class="input-focus bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark">
                            </div>
                        </div>

                        <!-- Status Program -->
                        <div class="flex flex-col gap-1.5">
                            <label class="text-[13px] font-semibold text-brand-dark">Status Program</label>
                            <div class="relative">
                                <select name="status_program"
                                    class="input-focus w-full bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark appearance-none pr-8 cursor-pointer">
                                    <option value="draft" {{ old('status_program', $program->status_program) == 'draft' ? 'selected' : '' }}>Draf</option>
                                    <option value="akan_datang" {{ old('status_program', $program->status_program) == 'akan_datang' ? 'selected' : '' }}>Akan datang
                                    </option>
                                    <option value="berlangsung" {{ old('status_program', $program->status_program) == 'berlangsung' ? 'selected' : '' }}>Sedang berlangsung
                                    </option>
                                    <option value="selesai" {{ old('status_program', $program->status_program) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                    <option value="dibatalkan" {{ old('status_program', $program->status_program) == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                                </select>
                                <span
                                    class="absolute right-3.5 top-3.5 text-brand-muted pointer-events-none text-xs">⌄</span>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Kolom Kanan: Simpan Perubahan -->
                <div class="w-[340px] flex flex-col gap-6 shrink-0">

                    <!-- Panel Simpan Perubahan -->
                    <div
                        class="bg-white border border-brand-border p-6 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">
                        <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.6px]">Simpan perubahan</h2>

                        <div>
                            <span class="status-pill status-akan_datang">
                                <span class="status-dot"></span> Status:
                                {{ ucfirst(str_replace('_', ' ', $program->status_program)) }}
                            </span>
                        </div>

                        <p class="text-[13px] text-brand-muted leading-relaxed">
                            Perubahan kuota secara langsung memperbarui ketersediaan sisa tempat tanpa mengubah data
                            peserta yang telah terdaftar.
                        </p>

                        <!-- Tombol Aksi Halaman -->
                        <div class="flex flex-col gap-2 pt-2">
                            <button type="submit"
                                class="w-full h-[42px] bg-brand-purple text-white text-[13px] font-semibold rounded-[10px] hover:opacity-90 transition-opacity flex items-center justify-center">
                                Simpan perubahan
                            </button>

                            <a href="{{ route('admin.program.index') }}"
                                class="w-full h-[42px] bg-white border border-brand-border text-brand-purple text-[13px] font-semibold rounded-[10px] hover:bg-brand-bg transition-colors flex items-center justify-center">
                                Batal
                            </a>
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