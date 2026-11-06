<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Program - AMANKAN</title>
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

            <!-- Manajemen Program (Aktif) -->
            <div class="flex flex-col gap-0.5 mt-1">
                <div class="flex items-center gap-2.5 h-[34px] px-3 text-brand-purple font-medium">
                    <img src="{{ asset('assets/icons/sprout.svg') }}" class="w-[18px] h-[18px]">
                    <span>Manajemen program</span>
                </div>
                <a href="{{ route('admin.program.index') }}" class="bg-brand-purpleLight pl-10 pr-2 py-1.5 rounded-[10px] text-[11px] font-semibold text-brand-purple">
                    Daftar program
                </a>
                <a href="{{ route('admin.program.create') }}" class="pl-10 pr-2 py-1.5 rounded-[10px] text-[11px] text-brand-muted hover:bg-brand-purpleLight hover:text-brand-purple transition-colors">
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

        <!-- Pesan Notifikasi Flash -->
        @if(session('success'))
        <div class="mx-9 mt-6 p-4 bg-brand-greenLight border border-[#d2e2d6] text-brand-green rounded-xl text-sm font-medium flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span>✓</span>
                <span>{{ session('success') }}</span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-brand-muted hover:text-brand-dark">×</button>
        </div>
        @endif

        <!-- Konten Halaman A04 — Manajemen Program -->
        <div class="p-9 flex flex-col gap-6">
            <!-- Pengantar & Breadcrumb -->
            <div class="flex flex-col gap-1.5">
                <span class="text-[12px] text-brand-muted">Admin / Daftar program</span>
                <h1 class="text-[30px] font-semibold text-brand-purple tracking-[-0.6px] leading-tight">Manajemen program</h1>
                <p class="text-[14px] text-brand-muted">Kelola kegiatan pemberdayaan, kuota, dan dampak perubahan pada peserta.</p>
            </div>

            <!-- Ringkasan Aktivitas (4 Kartu Metrik - Otomatis Sinkron dengan Isi Tabel) -->
            <div class="grid grid-cols-4 gap-4">
                <div class="bg-white border border-brand-border p-5 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-2">
                    <span class="text-[13px] text-brand-muted">Program aktif</span>
                    <span class="text-[30px] font-semibold text-brand-purple">{{ $totalAktif }}</span>
                    <span class="text-[12px] text-brand-muted">Pendaftaran dibuka / berlangsung</span>
                </div>

                <div class="bg-white border border-brand-border p-5 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-2">
                    <span class="text-[13px] text-brand-muted">Peserta diterima</span>
                    <span class="text-[30px] font-semibold text-brand-purple">{{ $totalPeserta }}</span>
                    <span class="text-[12px] text-brand-muted">Total dari seluruh program di tabel</span>
                </div>

                <div class="bg-white border border-brand-border p-5 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-2">
                    <span class="text-[13px] text-brand-muted">Menunggu keputusan</span>
                    <span class="text-[30px] font-semibold text-brand-purple">{{ $totalMenunggu }}</span>
                    <span class="text-[12px] text-brand-muted">Total menunggu di tabel</span>
                </div>

                <div class="bg-white border border-brand-border p-5 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-2">
                    <span class="text-[13px] text-brand-muted">Program selesai</span>
                    <span class="text-[30px] font-semibold text-brand-purple">{{ $totalSelesai }}</span>
                    <span class="text-[12px] text-brand-muted">Kegiatan terlaksana</span>
                </div>
            </div>

            <!-- Panel Utama Daftar Program -->
            <div class="bg-white border border-brand-border p-6 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">
                <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.6px]">Daftar program</h2>

                <!-- Aksi Halaman (+ Tambah Program Saja) -->
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.program.create') }}" class="inline-flex items-center justify-center h-[44px] px-[18px] bg-brand-purple text-white text-[13px] font-semibold rounded-[12px] hover:opacity-90 transition-opacity">
                        + Tambah program
                    </a>
                </div>

                <!-- Form Pencarian dan Filter -->
                <form action="{{ route('admin.program.index') }}" method="GET" class="flex gap-3 items-center">
                    <!-- Kolom Pencarian -->
                    <div class="flex-1 bg-white border border-brand-border rounded-[8px] px-3.5 py-2.5 flex items-center">
                        <span class="text-brand-muted mr-2">⌕</span>
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul atau ID program" class="w-full text-[13px] text-brand-dark focus:outline-none placeholder-brand-muted">
                    </div>

                    <!-- Dropdown Status -->
                    <div class="w-48 bg-white border border-brand-border rounded-[8px] px-3.5 py-2.5 relative">
                        <select name="status" onchange="this.form.submit()" class="w-full text-[13px] text-brand-muted bg-transparent focus:outline-none appearance-none pr-6 cursor-pointer">
                            <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>Semua status ⌄</option>
                            <option value="akan_datang" {{ request('status') == 'akan_datang' ? 'selected' : '' }}>Akan datang</option>
                            <option value="berlangsung" {{ request('status') == 'berlangsung' ? 'selected' : '' }}>Sedang berlangsung</option>
                            <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draf</option>
                        </select>
                        <span class="absolute right-3.5 top-3 text-brand-muted pointer-events-none text-xs">⌄</span>
                    </div>

                    <!-- Dropdown Periode Bulan Dinamis (Bisa Pilih Bulan Selain November) -->
                    <div class="w-52 bg-white border border-brand-border rounded-[8px] px-3.5 py-2.5 relative">
                        <select name="bulan" onchange="this.form.submit()" class="w-full text-[13px] text-brand-muted bg-transparent focus:outline-none appearance-none pr-6 cursor-pointer">
                            <option value="all" {{ request('bulan') == 'all' || !request('bulan') ? 'selected' : '' }}>Semua bulan ⌄</option>
                            @foreach($bulanList as $bln)
                                <option value="{{ $bln['value'] }}" {{ request('bulan') == $bln['value'] ? 'selected' : '' }}>
                                    {{ $bln['label'] }}
                                </option>
                            @endforeach
                        </select>
                        <span class="absolute right-3.5 top-3 text-brand-muted pointer-events-none text-xs">⌄</span>
                    </div>
                </form>

                <!-- Tabel Data -->
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-left">
                        <thead>
                            <tr class="bg-brand-bg text-[12px] font-semibold text-brand-muted rounded-[8px]">
                                <th class="p-3 w-[238px] rounded-l-[8px]">Program</th>
                                <th class="p-3 w-[170px]">Tanggal / metode</th>
                                <th class="p-3 w-[70px]">Kuota</th>
                                <th class="p-3 w-[80px]">Diterima</th>
                                <th class="p-3 w-[84px]">Menunggu</th>
                                <th class="p-3 w-[120px]">Status</th>
                                <th class="p-3 rounded-r-[8px]">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-brand-border text-[13px]">
                            @forelse($programs as $prog)
                            <tr class="hover:bg-brand-bg/50 transition-colors">
                                <!-- Program (Kode & Judul) -->
                                <td class="p-3 py-4">
                                    <div class="font-semibold text-brand-dark">PG-{{ str_pad($prog->id_program, 3, '0', STR_PAD_LEFT) }}</div>
                                    <div class="text-[11px] font-normal text-brand-muted mt-0.5">{{ $prog->nama_program }}</div>
                                </td>

                                <!-- Tanggal / Metode -->
                                <td class="p-3 py-4">
                                    <div class="text-brand-dark font-normal">
                                        {{ \Carbon\Carbon::parse($prog->tanggal_mulai)->translatedFormat('d M Y') }}
                                    </div>
                                    <div class="text-[11px] text-brand-muted capitalize mt-0.5">
                                        {{ substr($prog->waktu_mulai ?? '09:00', 0, 5) }}–{{ substr($prog->waktu_selesai ?? '12:00', 0, 5) }} WIB · {{ $prog->metode_program ?? 'Daring' }}
                                    </div>
                                </td>

                                <!-- Kuota & Sisa -->
                                <td class="p-3 py-4">
                                    <div class="text-brand-dark">{{ $prog->kapasitas }}</div>
                                    <div class="text-[11px] text-brand-muted">Sisa {{ max(0, $prog->kapasitas - $prog->diterima) }}</div>
                                </td>

                                <!-- Diterima (Sinkron dengan Total di Atas) -->
                                <td class="p-3 py-4 text-brand-dark font-medium">{{ $prog->diterima }}</td>

                                <!-- Menunggu (Sinkron dengan Total di Atas) -->
                                <td class="p-3 py-4 text-brand-dark font-medium">{{ $prog->menunggu }}</td>

                                <!-- Status Badge -->
                                <td class="p-3 py-4">
                                    @if($prog->status_program === 'berlangsung')
                                        <span class="inline-block bg-[#e6f4ea] text-[#137333] text-[11px] font-semibold px-2.5 py-1 rounded-full border border-[#ceead6]">
                                            Berlangsung
                                        </span>
                                    @elseif($prog->status_program === 'selesai')
                                        <span class="inline-block bg-brand-purpleLight text-brand-purple text-[11px] font-medium px-2.5 py-1 rounded-full">
                                            Selesai
                                        </span>
                                    @elseif($prog->status_program === 'draft')
                                        <span class="inline-block bg-brand-draftLight text-brand-draft text-[11px] font-medium px-2.5 py-1 rounded-full">
                                            Draf
                                        </span>
                                    @else
                                        <span class="inline-block bg-brand-greenLight text-brand-green text-[11px] font-medium px-2.5 py-1 rounded-full">
                                            Akan datang
                                        </span>
                                    @endif
                                </td>

                                <!-- Aksi (Edit & Hapus) -->
                                <td class="p-3 py-4 font-semibold">
                                    <div class="flex flex-col gap-1">
                                        <a href="{{ route('admin.program.edit', $prog->id_program) }}" class="text-brand-dark hover:text-brand-purple text-[13px] flex items-center gap-1">
                                            <span>Edit · Peserta</span>
                                            <span>→</span>
                                        </a>
                                        <form action="{{ route('admin.program.destroy', $prog->id_program) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus program ini?')" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-[11px] text-brand-muted hover:text-red-600 font-normal">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="p-8 text-center text-brand-muted">
                                    Tidak ada data program pada filter ini.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Kaki Aplikasi (Footer) -->
        <footer class="mt-auto px-9 py-6 flex justify-between text-[11px] text-brand-muted border-t border-brand-border/60">
            <span>© 2026 AMANKAN · Bertumbuh dengan dukungan</span>
            <span>Privasi · Pusat bantuan</span>
        </footer>
    </main>

</body>
</html>
