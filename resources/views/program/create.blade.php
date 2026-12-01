@extends('layouts.admin')

@section('title', 'Tambah Program Baru')

@push('styles')
    @vite([
        'resources/css/program.css', 
        'resources/js/program.js'
    ])
@endpush

@section('content')
<!-- Formulir Tambah Program A05 -->
<form id="formTambahProgram" action="{{ route('admin.program.store') }}" method="POST" enctype="multipart/form-data" class="p-9 flex flex-col gap-6">
    @csrf
    <input type="hidden" name="action" id="formAction" value="publish">

    <!-- Pengantar Halaman -->
    <div class="flex flex-col gap-1.5">
        <span class="text-[12px] text-brand-muted">Admin / Tambah program / A05</span>
        <h1 class="text-[30px] font-semibold text-brand-purple tracking-[-0.6px] leading-tight">Tambah program</h1>
        <p class="text-[14px] text-brand-muted">Buat kegiatan pemberdayaan baru · Lengkapi data informasi, jadwal, dan kuota peserta.</p>
    </div>

    <!-- Notifikasi Error Validasi -->
    @if (isset($errors) && $errors->any())
    <div class="p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm shadow-sm">
        <div class="font-semibold mb-1">Harap periksa isian formulir:</div>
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
            <div class="bg-white border border-brand-border p-6 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">
                <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.6px]">Informasi program</h2>

                <!-- Judul Program -->
                <div class="flex flex-col gap-1.5">
                    <label class="text-[13px] font-semibold text-brand-dark">Judul program · wajib</label>
                    <input type="text" name="nama_program" id="inputJudul" required
                        value="{{ old('nama_program') }}"
                        placeholder="Masukkan judul kegiatan pemberdayaan"
                        class="input-focus bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark">
                </div>

                <!-- Baris Jenis & Fasilitator -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label class="text-[13px] font-semibold text-brand-dark">Jenis program · wajib</label>
                        <div class="relative">
                            <select name="jenis_program" id="inputJenis" required
                                class="input-focus w-full bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark appearance-none pr-8 cursor-pointer">
                                <option value="" disabled {{ old('jenis_program') ? '' : 'selected' }}>Pilih jenis program</option>
                                <option value="Pelatihan kewirausahaan" {{ old('jenis_program') == 'Pelatihan kewirausahaan' ? 'selected' : '' }}>Pelatihan kewirausahaan</option>
                                <option value="Pelatihan wirausaha" {{ old('jenis_program') == 'Pelatihan wirausaha' ? 'selected' : '' }}>Pelatihan wirausaha</option>
                                <option value="Lokakarya pemberdayaan" {{ old('jenis_program') == 'Lokakarya pemberdayaan' ? 'selected' : '' }}>Lokakarya pemberdayaan</option>
                                <option value="Seminar literasi keuangan" {{ old('jenis_program') == 'Seminar literasi keuangan' ? 'selected' : '' }}>Seminar literasi keuangan</option>
                                <option value="Pelatihan keterampilan" {{ old('jenis_program') == 'Pelatihan keterampilan' ? 'selected' : '' }}>Pelatihan keterampilan</option>
                            </select>
                            <span class="absolute right-3.5 top-3.5 text-brand-muted pointer-events-none text-xs">⌄</span>
                        </div>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label class="text-[13px] font-semibold text-brand-dark">Fasilitator · wajib</label>
                        <input type="text" name="fasilitator" id="inputFasilitator" required
                            value="{{ old('fasilitator') }}"
                            placeholder="Nama pembicara / narasumber"
                            class="input-focus bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark">
                    </div>
                </div>

                <!-- Upload Gambar Program -->
                <div class="flex flex-col gap-1.5">
                    <label class="text-[13px] font-semibold text-brand-dark">Gambar / Banner Program (POV Pengguna)</label>
                    <input type="file" name="gambar" id="inputGambar" accept="image/*"
                        class="input-focus bg-white border border-brand-border rounded-[8px] px-3.5 py-2.5 text-[13px] text-brand-muted file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-[12px] file:font-semibold file:bg-brand-purpleLight file:text-brand-purple hover:file:opacity-90 cursor-pointer">
                    <span class="text-[11px] text-brand-muted">Format: JPG, PNG, atau WEBP (maks. 2MB). Ditampilkan pada katalog pengguna.</span>
                </div>

                <!-- Deskripsi -->
                <div class="flex flex-col gap-1.5">
                    <label class="text-[13px] font-semibold text-brand-dark">Deskripsi · wajib</label>
                    <textarea name="deskripsi" id="inputDeskripsi" rows="3" required
                        placeholder="Jelaskan tujuan, materi, dan manfaat kegiatan..."
                        class="input-focus bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark leading-relaxed">{{ old('deskripsi') }}</textarea>
                </div>

                <!-- Syarat Peserta -->
                <div class="flex flex-col gap-1.5">
                    <label class="text-[13px] font-semibold text-brand-dark">Syarat peserta</label>
                    <textarea name="syarat_peserta" id="inputSyarat" rows="2"
                        placeholder="Ketentuan atau kriteria bagi calon peserta (misal: usia, komitmen sesi)..."
                        class="input-focus bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark leading-relaxed">{{ old('syarat_peserta') }}</textarea>
                </div>
            </div>

            <!-- Panel 2: Jadwal dan Pendaftaran -->
            <div class="bg-white border border-brand-border p-6 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">
                <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.6px]">Jadwal dan kuota</h2>

                <!-- Baris Tanggal Mulai & Tanggal Selesai -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label class="text-[13px] font-semibold text-brand-dark">Tanggal mulai · wajib</label>
                        <input type="date" name="tanggal_mulai" id="inputTanggal" required
                            value="{{ old('tanggal_mulai') }}"
                            class="input-focus bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark">
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label class="text-[13px] font-semibold text-brand-dark">Tanggal selesai (opsional)</label>
                        <input type="date" name="tanggal_selesai" id="inputTanggalSelesai"
                            value="{{ old('tanggal_selesai') }}"
                            class="input-focus bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark">
                        <span class="text-[11px] text-brand-muted">Kosongkan jika kegiatan berlangsung 1 hari.</span>
                    </div>
                </div>

                <!-- Baris Waktu & Metode -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label class="text-[13px] font-semibold text-brand-dark">Waktu · wajib</label>
                        <input type="text" name="waktu_program" id="inputWaktu" required
                            value="{{ old('waktu_program', '09.00–11.00 WIB') }}"
                            placeholder="09.00–11.00 WIB"
                            class="input-focus bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark">
                        <div class="flex gap-1.5 pt-0.5">
                            <span onclick="setJamPreset('09.00–11.00 WIB')" class="chip-btn cursor-pointer">09.00–11.00 WIB</span>
                            <span onclick="setJamPreset('13.30–15.30 WIB')" class="chip-btn cursor-pointer">13.30–15.30 WIB</span>
                        </div>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label class="text-[13px] font-semibold text-brand-dark">Metode pelaksanaan · wajib</label>
                        <div class="relative">
                            <select name="metode_program" id="inputMetode" required
                                class="input-focus w-full bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark appearance-none pr-8 cursor-pointer">
                                <option value="" disabled {{ old('metode_program') ? '' : 'selected' }}>Pilih metode</option>
                                <option value="daring" {{ old('metode_program') == 'daring' ? 'selected' : '' }}>Daring (Online)</option>
                                <option value="luring" {{ old('metode_program') == 'luring' ? 'selected' : '' }}>Luring (Tatap Muka)</option>
                            </select>
                            <span class="absolute right-3.5 top-3.5 text-brand-muted pointer-events-none text-xs">⌄</span>
                        </div>
                    </div>
                </div>

                <!-- Baris Lokasi & Link Webinar -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label class="text-[13px] font-semibold text-brand-dark">Lokasi / Platform · wajib</label>
                        <input type="text" name="lokasi_program" id="inputLokasi" required
                            value="{{ old('lokasi_program', 'Ruang Daring AMANKAN') }}"
                            placeholder="Ruang Daring AMANKAN / Aula Desa"
                            class="input-focus bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark">
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label class="text-[13px] font-semibold text-brand-dark">Tautan Webinar (Daring)</label>
                        <input type="text" name="link_webinar" id="inputLinkWebinar"
                            value="{{ old('link_webinar') }}"
                            placeholder="https://meet.amankan.id/pg-..."
                            class="input-focus bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark">
                    </div>
                </div>

                <!-- Baris Kuota Total & Tenggat Pendaftaran -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label class="text-[13px] font-semibold text-brand-dark">Kuota total kapasitas · wajib</label>
                        <input type="number" name="kapasitas" id="inputKuota" min="1" required
                            value="{{ old('kapasitas', 30) }}"
                            placeholder="Contoh: 30"
                            class="input-focus bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark">
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label class="text-[13px] font-semibold text-brand-dark">Tenggat pendaftaran · wajib</label>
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
            <div class="bg-white border border-brand-border p-6 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">
                <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.6px]">Status publikasi</h2>

                <div>
                    <span class="status-pill status-draft">
                        <span class="status-dot"></span> Nomor Kode: {{ $nextCode }}
                    </span>
                </div>

                <p class="text-[13px] text-brand-muted leading-relaxed">
                    Program dengan status <strong>Draf</strong> hanya dapat dilihat oleh admin. Pilih <strong>Terbitkan program</strong> agar kegiatan dapat diakses calon peserta.
                </p>

                <!-- Pilihan Persetujuan Privasi -->
                <div class="flex gap-2.5 items-start">
                    <input type="checkbox" id="checkPersetujuan" checked required
                        class="mt-1 w-4 h-4 rounded text-brand-purple focus:ring-brand-purple border-brand-border cursor-pointer">
                    <label for="checkPersetujuan" class="text-[12px] text-brand-dark leading-snug cursor-pointer">
                        Deskripsi dan syarat peserta tidak meminta data pribadi sensitif di luar kebutuhan acara.
                    </label>
                </div>

                <!-- Tombol Aksi Halaman -->
                <div class="flex flex-col gap-2 pt-2">
                    <button type="submit" class="w-full h-[42px] bg-brand-purple text-white text-[13px] font-semibold rounded-[10px] hover:opacity-90 transition-opacity flex items-center justify-center shadow-sm">
                        Terbitkan program
                    </button>

                    <button type="button" onclick="setDrafAction()" class="w-full h-[42px] bg-white border border-brand-border text-brand-purple text-[13px] font-semibold rounded-[10px] hover:bg-brand-bg transition-colors flex items-center justify-center">
                        Simpan sebagai draf
                    </button>

                    <a href="{{ route('admin.program.index') }}" class="text-center text-[13px] text-brand-muted hover:text-brand-dark py-1">
                        Batal
                    </a>
                </div>
            </div>

            <!-- Panel 2: Pratinjau Langsung (POV Pengguna) -->
            <div class="bg-white border border-brand-border p-6 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-[15px] font-semibold text-brand-purple">Pratinjau kartu program</h2>
                    <span class="text-[11px] text-brand-muted">POV Calon Peserta</span>
                </div>

                <div class="border border-brand-border rounded-[16px] overflow-hidden bg-white shadow-sm flex flex-col">
                    <div class="w-full h-[140px] bg-brand-purpleLight relative overflow-hidden">
                        <img id="prevGambar" src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?w=600&auto=format&fit=crop&q=80" alt="Pratinjau" class="w-full h-full object-cover">
                        <span class="absolute top-2.5 left-2.5 bg-white/90 backdrop-blur-sm text-brand-purple text-[10px] font-semibold px-2 py-0.5 rounded-full">
                            {{ $nextCode }}
                        </span>
                    </div>

                    <div class="p-4 flex flex-col gap-2">
                        <span id="prevJenis" class="text-[11px] font-medium text-brand-purple">Kategori Program</span>
                        <h4 id="prevJudul" class="text-[14px] font-bold text-brand-dark line-clamp-2 leading-snug">Judul Program Baru</h4>
                        <p id="prevFasilitator" class="text-[12px] text-brand-muted line-clamp-1">Fasilitator / Narasumber</p>
                        
                        <div class="pt-2 border-t border-brand-border/60 flex items-center justify-between text-[11px] text-brand-muted">
                            <span id="prevJadwal">Tanggal kegiatan</span>
                            <span id="prevKuota" class="font-semibold text-brand-purple">30 Peserta</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
</form>

@endsection
