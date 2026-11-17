@extends('layouts.admin')

@section('title', 'Edit Program & Kuota')

@push('styles')
    @vite([
        'resources/css/program.css', 
        'resources/js/program.js'
    ])
@endpush

@section('content')
<!-- Formulir Edit Program A06 -->
<form action="{{ route('admin.program.update', $program->id_program) }}" method="POST" enctype="multipart/form-data" class="p-9 flex flex-col gap-6">
    @csrf
    @method('PUT')

    <!-- Pengantar Halaman -->
    <div class="flex flex-col gap-1.5">
        <span class="text-[12px] text-brand-muted">Admin / Edit program & kuota / A06</span>
        <h1 class="text-[30px] font-semibold text-brand-purple tracking-[-0.6px] leading-tight">Edit program & kuota</h1>
        <p class="text-[14px] text-brand-muted">
            {{ $program->kode_program }} · {{ $program->nama_program }}
        </p>
    </div>

    <!-- Notifikasi Error Validasi -->
    @if (isset($errors) && $errors->any())
    <div class="p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm shadow-sm">
        <div class="font-semibold mb-1">Perubahan tidak dapat disimpan:</div>
        <ul class="list-disc pl-5 space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- Ringkasan Aktivitas (4 Kartu Metrik dengan Kalkulator Sisa Kuota) -->
    <div class="grid grid-cols-4 gap-4">
        <div class="card-hover bg-white border border-brand-border p-5 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-2">
            <span class="text-[13px] text-brand-muted">Kuota total</span>
            <span id="metricKuota" class="text-[30px] font-semibold text-brand-purple">{{ $program->kapasitas }}</span>
            <span class="text-[12px] text-brand-muted">Batas minimum saat ini: {{ $diterima }}</span>
        </div>

        <div class="card-hover bg-white border border-brand-border p-5 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-2">
            <span class="text-[13px] text-brand-muted">Peserta diterima</span>
            <span class="text-[30px] font-semibold text-brand-purple">{{ $diterima }}</span>
            <span class="text-[12px] text-brand-muted">Peserta terverifikasi aktif</span>
        </div>

        <div class="card-hover bg-white border border-brand-border p-5 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-2">
            <span class="text-[13px] text-brand-muted">Menunggu</span>
            <span class="text-[30px] font-semibold text-brand-purple">{{ $menunggu }}</span>
            <span class="text-[12px] text-brand-muted">Belum diverifikasi</span>
        </div>

        <div class="card-hover bg-white border border-brand-border p-5 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-2">
            <span class="text-[13px] text-brand-muted">Sisa tempat</span>
            <span id="metricSisa" class="text-[30px] font-semibold text-brand-green">{{ $sisaTempat }}</span>
            <span class="text-[12px] text-brand-muted">Otomatis dihitung realtime</span>
        </div>
    </div>

    <!-- Layout 2 Kolom -->
    <div class="flex gap-6 items-start">
        
        <!-- Kolom Kiri: Formulir Edit -->
        <div class="flex-1 flex flex-col gap-6 min-w-0">
            
            <!-- Panel 1: Informasi Program -->
            <div class="bg-white border border-brand-border p-6 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">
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
                        <label class="text-[13px] font-semibold text-brand-dark">Jenis program · wajib</label>
                        <div class="relative">
                            <select name="jenis_program" required
                                class="input-focus w-full bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark appearance-none pr-8 cursor-pointer">
                                <option value="Pelatihan kewirausahaan" {{ old('jenis_program', $program->jenis_program) == 'Pelatihan kewirausahaan' ? 'selected' : '' }}>Pelatihan kewirausahaan</option>
                                <option value="Pelatihan wirausaha" {{ old('jenis_program', $program->jenis_program) == 'Pelatihan wirausaha' ? 'selected' : '' }}>Pelatihan wirausaha</option>
                                <option value="Lokakarya pemberdayaan" {{ old('jenis_program', $program->jenis_program) == 'Lokakarya pemberdayaan' ? 'selected' : '' }}>Lokakarya pemberdayaan</option>
                                <option value="Seminar literasi keuangan" {{ old('jenis_program', $program->jenis_program) == 'Seminar literasi keuangan' ? 'selected' : '' }}>Seminar literasi keuangan</option>
                                <option value="Pelatihan keterampilan" {{ old('jenis_program', $program->jenis_program) == 'Pelatihan keterampilan' ? 'selected' : '' }}>Pelatihan keterampilan</option>
                            </select>
                            <span class="absolute right-3.5 top-3.5 text-brand-muted pointer-events-none text-xs">⌄</span>
                        </div>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label class="text-[13px] font-semibold text-brand-dark">Fasilitator · wajib</label>
                        <input type="text" name="fasilitator" required
                            value="{{ old('fasilitator', $program->fasilitator) }}"
                            class="input-focus bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark">
                    </div>
                </div>

                <!-- Ganti Gambar Program -->
                <div class="flex flex-col gap-2">
                    <label class="text-[13px] font-semibold text-brand-dark">Gambar / Banner Program (POV Pengguna)</label>
                    <div class="flex items-center gap-4">
                        <img id="editGambarPreview" src="{{ $program->gambar_url }}" alt="{{ $program->nama_program }}" class="w-20 h-20 rounded-xl object-cover border border-brand-border shadow-sm">
                        <div class="flex-1 flex flex-col gap-1">
                            <input type="file" name="gambar" id="editGambarInput" accept="image/*"
                                class="input-focus bg-white border border-brand-border rounded-[8px] px-3.5 py-2 text-[12px] text-brand-muted file:mr-2 file:py-1 file:px-2.5 file:rounded file:border-0 file:text-[11px] file:font-semibold file:bg-brand-purpleLight file:text-brand-purple hover:file:opacity-90 cursor-pointer">
                            <span class="text-[11px] text-brand-muted">Pilih berkas baru untuk memperbarui poster (JPG, PNG, WEBP, maks 2MB).</span>
                        </div>
                    </div>
                </div>

                <!-- Deskripsi -->
                <div class="flex flex-col gap-1.5">
                    <label class="text-[13px] font-semibold text-brand-dark">Deskripsi · wajib</label>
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
            <div class="bg-white border border-brand-border p-6 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">
                <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.6px]">Jadwal, lokasi, dan kuota</h2>

                <!-- Baris Tanggal Mulai & Tanggal Selesai -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label class="text-[13px] font-semibold text-brand-dark">Tanggal mulai · wajib</label>
                        <input type="date" name="tanggal_mulai" required
                            value="{{ old('tanggal_mulai', $program->tanggal_mulai ? $program->tanggal_mulai->format('Y-m-d') : '') }}"
                            class="input-focus bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark">
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label class="text-[13px] font-semibold text-brand-dark">Tanggal selesai</label>
                        <input type="date" name="tanggal_selesai"
                            value="{{ old('tanggal_selesai', $program->tanggal_selesai ? $program->tanggal_selesai->format('Y-m-d') : '') }}"
                            class="input-focus bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark">
                    </div>
                </div>

                <!-- Baris Waktu & Metode -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label class="text-[13px] font-semibold text-brand-dark">Waktu kegiatan · wajib</label>
                        @php
                            $wkt = substr($program->waktu_mulai ?? '09:00', 0, 5) . '–' . substr($program->waktu_selesai ?? '12:00', 0, 5) . ' WIB';
                        @endphp
                        <input type="text" name="waktu_program" id="inputWaktu" required
                            value="{{ old('waktu_program', $wkt) }}"
                            class="input-focus bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark">
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label class="text-[13px] font-semibold text-brand-dark">Metode · wajib</label>
                        <div class="relative">
                            <select name="metode_program" required
                                class="input-focus w-full bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark appearance-none pr-8 cursor-pointer">
                                <option value="daring" {{ old('metode_program', $program->metode_program) == 'daring' ? 'selected' : '' }}>Daring (Online)</option>
                                <option value="luring" {{ old('metode_program', $program->metode_program) == 'luring' ? 'selected' : '' }}>Luring (Tatap Muka)</option>
                            </select>
                            <span class="absolute right-3.5 top-3.5 text-brand-muted pointer-events-none text-xs">⌄</span>
                        </div>
                    </div>
                </div>

                <!-- Baris Lokasi / Platform & Link Webinar -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label class="text-[13px] font-semibold text-brand-dark">Lokasi / platform · wajib</label>
                        <input type="text" name="lokasi_program" required
                            value="{{ old('lokasi_program', $program->lokasi_program ?? 'Ruang Daring AMANKAN') }}"
                            class="input-focus bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark">
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label class="text-[13px] font-semibold text-brand-dark">Tautan Webinar (Daring)</label>
                        <input type="text" name="link_webinar"
                            value="{{ old('link_webinar', $program->link_webinar) }}"
                            placeholder="https://meet.amankan.id/pg-..."
                            class="input-focus bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark">
                    </div>
                </div>

                <!-- Baris Kuota Total & Tenggat Pendaftaran -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label class="text-[13px] font-semibold text-brand-dark">Kuota total kapasitas · wajib</label>
                        <input type="number" name="kapasitas" id="inputEditKapasitas" data-diterima="{{ $diterima }}" min="{{ $diterima }}" required
                            value="{{ old('kapasitas', $program->kapasitas) }}"
                            class="input-focus bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark">
                        <span class="text-[12px] text-brand-muted">Batas minimal: {{ $diterima }} (jumlah peserta yang sudah berstatus diterima).</span>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label class="text-[13px] font-semibold text-brand-dark">Tenggat pendaftaran · wajib</label>
                        <input type="datetime-local" name="tenggat_pendaftaran" required
                            value="{{ old('tenggat_pendaftaran', $program->tenggat_pendaftaran ? $program->tenggat_pendaftaran->format('Y-m-d\TH:i') : '') }}"
                            class="input-focus bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark">
                    </div>
                </div>

                <!-- Status Program -->
                <div class="flex flex-col gap-1.5">
                    <label class="text-[13px] font-semibold text-brand-dark">Status Program</label>
                    <div class="relative">
                        <select name="status_program" class="input-focus w-full bg-white border border-brand-border rounded-[8px] px-3.5 py-3 text-[14px] text-brand-dark appearance-none pr-8 cursor-pointer">
                            <option value="draft" {{ old('status_program', $program->status_program) == 'draft' ? 'selected' : '' }}>Draf</option>
                            <option value="akan_datang" {{ old('status_program', $program->status_program) == 'akan_datang' ? 'selected' : '' }}>Akan datang</option>
                            <option value="berlangsung" {{ old('status_program', $program->status_program) == 'berlangsung' ? 'selected' : '' }}>Sedang berlangsung</option>
                            <option value="selesai" {{ old('status_program', $program->status_program) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="dibatalkan" {{ old('status_program', $program->status_program) == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                        </select>
                        <span class="absolute right-3.5 top-3.5 text-brand-muted pointer-events-none text-xs">⌄</span>
                    </div>
                </div>

            </div>
        </div>

        <!-- Kolom Kanan: Simpan Perubahan -->
        <div class="w-[340px] flex flex-col gap-6 shrink-0">
            
            <!-- Panel Simpan Perubahan -->
            <div class="bg-white border border-brand-border p-6 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">
                <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.6px]">Simpan perubahan</h2>

                <div>
                    <span class="status-pill status-{{ $program->status_program }}">
                        <span class="status-dot"></span> Status: {{ ucfirst(str_replace('_', ' ', $program->status_program)) }}
                    </span>
                </div>

                <p class="text-[13px] text-brand-muted leading-relaxed">
                    Perubahan kuota secara langsung memperbarui ketersediaan sisa tempat tanpa mengubah atau membatalkan status peserta yang telah terdaftar.
                </p>

                <!-- Tombol Aksi Halaman -->
                <div class="flex flex-col gap-2 pt-2">
                    <button type="submit" class="w-full h-[42px] bg-brand-purple text-white text-[13px] font-semibold rounded-[10px] hover:opacity-90 transition-opacity flex items-center justify-center shadow-sm">
                        Simpan perubahan
                    </button>

                    <a href="{{ route('admin.program.index') }}" class="w-full h-[42px] bg-white border border-brand-border text-brand-purple text-[13px] font-semibold rounded-[10px] hover:bg-brand-bg transition-colors flex items-center justify-center">
                        Batal
                    </a>
                </div>
            </div>

        </div>

    </div>
</form>
@endsection
