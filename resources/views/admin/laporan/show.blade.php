@extends('layouts.admin')

@php
    $kodeLaporan = 'AMK-' . ($laporan->tanggal_laporan ? $laporan->tanggal_laporan->format('Y') : '2026') . '-' . str_pad($laporan->id_laporan, 4, '0', STR_PAD_LEFT);
    $aliasPelapor = 'P-' . str_pad($laporan->id_laporan, 4, '0', STR_PAD_LEFT);

    $labelStatus = match($laporan->status_laporan) {
        'diajukan'     => 'Menunggu verifikasi',
        'diverifikasi' => 'Dalam peninjauan',
        'diproses'     => 'Tindak lanjut',
        'selesai'      => 'Selesai',
        'ditolak'      => 'Perlu informasi tambahan',
        default        => ucfirst($laporan->status_laporan),
    };

    $daftarRiwayat = $laporan->riwayatPenanganan->sortBy('waktu_penanganan')->values();
    $riwayatTerbaru = $daftarRiwayat->last();
    $catatanPublikTerbaru = 'Informasi awal sudah kami terima. Kamu tidak perlu mengirim ulang laporan. Bila ada kebutuhan tambahan yang ingin disampaikan, gunakan kolom pembaruan laporan.';
    if ($riwayatTerbaru && !empty($riwayatTerbaru->catatan)) {
        $pecahCatatan = explode('[Catatan Internal]:', $riwayatTerbaru->catatan);
        if (!empty(trim($pecahCatatan[0]))) {
            $catatanPublikTerbaru = trim($pecahCatatan[0]);
        }
    }
@endphp

@section('title', 'Verifikasi Laporan ' . $kodeLaporan)

@section('content')
<div class="px-9 py-7 flex flex-col gap-6">

    <!-- Header Halaman -->
    <div class="flex items-center justify-between">
        <div class="flex flex-col gap-1">
            <p class="text-[12px] text-brand-muted">Admin / Verifikasi laporan / {{ $kodeLaporan }}</p>
            <h1 class="text-[28px] font-bold text-brand-dark tracking-tight">Tinjau dengan cermat, tangani dengan empati.</h1>
            <p class="text-[13px] text-brand-muted">
                Detail terbatas untuk petugas penanganan · Pembaruan terakhir {{ $laporan->tanggal_laporan ? $laporan->tanggal_laporan->format('d F Y, H.i') . ' WIB' : '2 November 2026, 09.15 WIB' }}
            </p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="{{ route('admin.laporan.histori', $laporan->id_laporan) }}" class="px-4 py-2.5 rounded-xl border border-brand-border bg-white text-[12px] font-semibold text-brand-dark hover:bg-brand-bg">
                Histori laporan →
            </a>
            <a href="{{ route('admin.laporan.index') }}" class="px-4 py-2.5 rounded-xl border border-brand-border bg-white text-[12px] font-semibold text-brand-muted hover:text-brand-dark">
                ← Daftar laporan
            </a>
        </div>
    </div>

    <!-- Banner Ungu Kode Laporan & Status (Sesuai Mockup) -->
    <div class="bg-brand-purpleLight border border-brand-border rounded-2xl px-6 py-5 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <div class="w-11 h-11 rounded-full bg-white/80 flex items-center justify-center text-brand-purple shrink-0">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 12C2 6.5 6.5 2 12 2a10 10 0 0 1 8 4"/>
                    <path d="M5 19.5C5.5 18 6 15 6 12c0-.7.12-1.37.34-2"/>
                    <path d="M17.29 21.02c.12-.6.43-2.3.5-3.02"/>
                    <path d="M12 10a2 2 0 0 0-2 2c0 1.02-.1 2.51-.26 4"/>
                    <path d="M8.65 22c.21-.66.45-1.32.57-2"/>
                    <path d="M14 13.12c0 2.38 0 6.38-1 8.88"/>
                    <path d="M2 16h.01"/>
                    <path d="M21.8 16c.2-2 .131-5.354 0-6"/>
                    <path d="M9 6.8a6 6 0 0 1 9 5.2c0 .47 0 1.17-.02 2"/>
                </svg>
            </div>
            <div>
                <h2 class="text-[22px] font-bold text-brand-dark leading-tight">{{ $kodeLaporan }}</h2>
                <p class="text-[12px] text-brand-muted mt-0.5">
                    Alias {{ $aliasPelapor }} · {{ $isAnonim ? 'Identitas disembunyikan · Anonim' : ($laporan->pengguna->nama_pengguna ?? 'Identitas disembunyikan · Anonim') }}
                </p>
            </div>
        </div>
        <span class="px-4 py-1.5 rounded-full bg-white/90 text-brand-purple text-[12px] font-semibold">
            {{ $labelStatus }}
        </span>
    </div>

    <!-- Banner Privasi Dinamis (Sesuai Status Anonim) -->
    @if($isAnonim)
    <div class="bg-brand-greenLight border border-[#d6e4da] rounded-2xl px-5 py-4 flex items-start gap-3.5">
        <svg class="w-5 h-5 text-brand-green mt-0.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
        </svg>
        <div class="flex flex-col gap-0.5">
            <p class="text-[13px] font-semibold text-brand-dark">Identitas anonim tidak dibuka</p>
            <p class="text-[12px] text-brand-muted">Gunakan kanal pembaruan laporan untuk berkomunikasi. Jangan menambahkan nama, alamat aman, atau informasi identitas ke dalam catatan yang tidak diperlukan.</p>
        </div>
    </div>
    @else
    <div class="bg-brand-purpleLight/40 border border-brand-border rounded-2xl px-5 py-4 flex items-start gap-3.5">
        <svg class="w-5 h-5 text-brand-purple mt-0.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
            <circle cx="12" cy="7" r="4"/>
        </svg>
        <div class="flex flex-col gap-0.5">
            <p class="text-[13px] font-semibold text-brand-dark">Identitas pelapor terbuka</p>
            <p class="text-[12px] text-brand-muted">Pelapor mengizinkan identitas akunnya ditampilkan kepada petugas: <strong class="text-brand-dark">{{ $laporan->pengguna->nama_pengguna ?? 'Pengguna' }}</strong> (Email: {{ $laporan->pengguna->email ?? '-' }} · Kontak: {{ $laporan->pengguna->nomor_hp ?? '-' }}).</p>
        </div>
    </div>
    @endif

    <!-- Grid 2 Kolom Sesuai Mockup -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

        <!-- KOLOM KIRI (2/3 Lebar): Informasi Kejadian, Histori Penanganan, Catatan yang Terlihat oleh Pelapor -->
        <div class="lg:col-span-2 flex flex-col gap-6">

            <!-- 1. Kartu Informasi Kejadian -->
            <div class="bg-white border border-brand-border rounded-2xl p-6 flex flex-col gap-5">
                <h3 class="text-[16px] font-bold text-brand-dark">Informasi kejadian</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-[13px]">
                    <div>
                        <span class="text-[11px] text-brand-muted block mb-0.5">Jenis kekerasan</span>
                        <span class="font-bold text-brand-dark">{{ $laporan->jenis_kekerasan }}</span>
                    </div>
                    <div>
                        <span class="text-[11px] text-brand-muted block mb-0.5">Tanggal & perkiraan waktu</span>
                        <span class="font-bold text-brand-dark">
                            {{ $laporan->tanggal_kejadian ? $laporan->tanggal_kejadian->format('j M Y') : '-' }} · {{ $laporan->tanggal_laporan ? $laporan->tanggal_laporan->format('H.i') . ' WIB' : '19.00 WIB' }}
                        </span>
                    </div>
                    <div class="md:col-span-2 pt-1">
                        <span class="text-[12px] font-bold text-brand-dark block mb-0.5">Wilayah kejadian</span>
                        <span class="text-[13px] text-brand-muted">{{ $laporan->lokasi_kejadian }}</span>
                    </div>
                </div>

                <hr class="border-brand-border">

                <!-- Kronologi -->
                <div class="flex flex-col gap-2.5">
                    <span class="text-[14px] font-bold text-brand-dark">Kronologi · akses terbatas</span>
                    <div class="bg-brand-bg border border-brand-border rounded-xl p-4 flex flex-col gap-2">
                        <p class="text-[13px] text-brand-dark leading-relaxed whitespace-pre-line">{{ $laporan->kronologi }}</p>
                        <span class="text-[11px] text-brand-muted">Ringkasan laporan untuk penanganan petugas. Tidak memuat nama atau lokasi rinci bila anonim.</span>
                    </div>
                </div>

                <!-- Jawaban Pertanyaan Tambahan Formulir (Bila Ada) -->
                @if($laporan->jawabanLaporan && $laporan->jawabanLaporan->count() > 0)
                    <hr class="border-brand-border">
                    <div class="flex flex-col gap-3">
                        <span class="text-[13px] font-bold text-brand-dark">Jawaban formulir tambahan</span>
                        @foreach($laporan->jawabanLaporan as $jwb)
                            <div class="bg-brand-bg/60 rounded-xl p-3.5 border border-brand-border/70">
                                <span class="text-[11px] text-brand-muted block">{{ $jwb->pertanyaanLaporan->teks_pertanyaan ?? 'Pertanyaan tambahan' }}</span>
                                <span class="text-[13px] font-medium text-brand-dark">{{ $jwb->isi_jawaban ?: '-' }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- Bukti Pendukung -->
                <div class="flex flex-col gap-1.5 pt-1">
                    <span class="text-[13px] font-bold text-brand-dark">Bukti pendukung</span>
                    @if($laporan->buktiLaporan && $laporan->buktiLaporan->count() > 0)
                        <div class="flex flex-col gap-2 mt-1">
                            @foreach($laporan->buktiLaporan as $bukti)
                                <div class="flex items-center justify-between bg-brand-bg rounded-xl px-4 py-3 border border-brand-border text-[12px]">
                                    <span class="font-semibold text-brand-dark">{{ $bukti->nama_file }}</span>
                                    <a href="{{ asset('storage/' . $bukti->path_file) }}" target="_blank" class="font-semibold text-brand-purple hover:underline">
                                        Lihat berkas ↗
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-[12px] text-brand-muted border-b border-brand-border pb-3">Tidak dilampirkan · Bukti bersifat opsional</p>
                    @endif
                    <p class="text-[11px] text-brand-muted pt-1">Ketiadaan bukti bukan alasan otomatis untuk menolak laporan.</p>
                </div>
            </div>

            <!-- 2. Kartu Histori Penanganan -->
            <div class="bg-white border border-brand-border rounded-2xl p-6 flex flex-col gap-4">
                <h3 class="text-[16px] font-bold text-brand-dark">Histori penanganan</h3>

                <div class="flex flex-col gap-4">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-full bg-brand-greenLight text-brand-green flex items-center justify-center text-[11px] font-bold shrink-0">✓</span>
                            <div>
                                <p class="text-[13px] font-bold text-brand-dark">Laporan diterima</p>
                                <p class="text-[12px] text-brand-muted">Sistem mencatat laporan dari alias {{ $aliasPelapor }}.</p>
                            </div>
                        </div>
                        <span class="text-[11px] text-brand-muted shrink-0">{{ $laporan->tanggal_laporan ? $laporan->tanggal_laporan->format('d M · H.i') : '02 Nov · 08.40' }}</span>
                    </div>

                    <div class="flex items-start justify-between gap-4">
                        <div class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-full bg-brand-greenLight text-brand-green flex items-center justify-center text-[11px] font-bold shrink-0">✓</span>
                            <div>
                                <p class="text-[13px] font-bold text-brand-dark">Ditugaskan ke petugas</p>
                                <p class="text-[12px] text-brand-muted">Admin layanan mengambil peninjauan awal.</p>
                            </div>
                        </div>
                        <span class="text-[11px] text-brand-muted shrink-0">{{ $laporan->tanggal_laporan ? $laporan->tanggal_laporan->copy()->addMinutes(20)->format('d M · H.i') : '02 Nov · 09.00' }}</span>
                    </div>

                    @forelse($daftarRiwayat as $rw)
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex items-start gap-3">
                                <span class="w-6 h-6 rounded-full bg-brand-greenLight text-brand-green flex items-center justify-center text-[11px] font-bold shrink-0">✓</span>
                                <div>
                                    <p class="text-[13px] font-bold text-brand-dark">Status diperbarui</p>
                                    <p class="text-[12px] text-brand-muted">{{ ucfirst($rw->status_laporan) }}. Catatan penerimaan dibagikan kepada pelapor.</p>
                                </div>
                            </div>
                            <span class="text-[11px] text-brand-muted shrink-0">{{ $rw->waktu_penanganan ? $rw->waktu_penanganan->format('d M · H.i') : '02 Nov · 09.15' }}</span>
                        </div>
                    @empty
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex items-start gap-3">
                                <span class="w-6 h-6 rounded-full bg-brand-greenLight text-brand-green flex items-center justify-center text-[11px] font-bold shrink-0">✓</span>
                                <div>
                                    <p class="text-[13px] font-bold text-brand-dark">Status diperbarui</p>
                                    <p class="text-[12px] text-brand-muted">{{ $labelStatus }}. Catatan penerimaan dibagikan kepada pelapor.</p>
                                </div>
                            </div>
                            <span class="text-[11px] text-brand-muted shrink-0">02 Nov · 09.15</span>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- 3. Kartu Catatan yang Terlihat oleh Pelapor (Sesuai Mockup) -->
            <div class="bg-white border border-brand-border rounded-2xl p-6 flex flex-col gap-2">
                <h3 class="text-[16px] font-bold text-brand-dark">Catatan yang terlihat oleh pelapor</h3>
                <span class="text-[11px] text-brand-muted">
                    {{ $riwayatTerbaru?->waktu_penanganan ? $riwayatTerbaru->waktu_penanganan->format('d F Y · H.i') . ' WIB' : '2 November 2026 · 09.15 WIB' }} · {{ $riwayatTerbaru?->admin?->nama_admin ?? 'Admin layanan' }}
                </span>
                <p class="text-[13px] text-brand-dark leading-relaxed mt-1">
                    {{ $catatanPublikTerbaru }}
                </p>
            </div>

        </div>

        <!-- KOLOM KANAN: Form Verifikasi & Pembaruan + Kartu Pilihan Status -->
        <div class="flex flex-col gap-5 sticky top-6">

            <div class="bg-white border border-brand-border rounded-2xl p-6 flex flex-col gap-5">
                <h3 class="text-[16px] font-bold text-brand-dark">Verifikasi & pembaruan</h3>

                @if($errors->any())
                    <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-700 text-[12px]">
                        <p class="font-semibold mb-1">Periksa kembali isianmu:</p>
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.laporan.updateStatus', $laporan->id_laporan) }}" class="flex flex-col gap-4">
                    @csrf
                    @method('PUT')

                    <!-- Status Penanganan -->
                    <div class="flex flex-col gap-1.5">
                        <label class="text-[12px] font-semibold text-brand-dark">Status penanganan · wajib</label>
                        <select name="status_laporan" required class="h-11 px-3.5 rounded-xl border border-brand-border text-[13px] bg-white focus:outline-none focus:border-brand-purple">
                            <option value="diajukan" {{ old('status_laporan', $laporan->status_laporan) === 'diajukan' ? 'selected' : '' }}>Menunggu verifikasi</option>
                            <option value="diverifikasi" {{ old('status_laporan', $laporan->status_laporan) === 'diverifikasi' ? 'selected' : '' }}>Dalam peninjauan</option>
                            <option value="diproses" {{ old('status_laporan', $laporan->status_laporan) === 'diproses' ? 'selected' : '' }}>Tindak lanjut</option>
                            <option value="selesai" {{ old('status_laporan', $laporan->status_laporan) === 'selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="ditolak" {{ old('status_laporan', $laporan->status_laporan) === 'ditolak' ? 'selected' : '' }}>Perlu informasi tambahan / Ditolak</option>
                        </select>
                    </div>

                    <!-- Petugas Penanggung Jawab -->
                    <div class="flex flex-col gap-1.5">
                        <label class="text-[12px] font-semibold text-brand-dark">Petugas penanggung jawab · wajib</label>
                        <select name="id_admin" class="h-11 px-3.5 rounded-xl border border-brand-border text-[13px] bg-white focus:outline-none focus:border-brand-purple">
                            <option value="">Admin layanan</option>
                            @foreach($daftarAdmin as $adm)
                                <option value="{{ $adm->id_admin }}" {{ old('id_admin') == $adm->id_admin ? 'selected' : '' }}>{{ $adm->nama_admin }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Catatan Internal -->
                    <div class="flex flex-col gap-1.5">
                        <label class="text-[12px] font-semibold text-brand-dark">Catatan internal · wajib</label>
                        <textarea
                            name="catatan_internal"
                            rows="3"
                            placeholder="Informasi awal telah ditinjau. Siapkan pilihan pendampingan yang sesuai tanpa meminta pelapor mengulang cerita."
                            class="p-3.5 rounded-xl border border-brand-border text-[12px] focus:outline-none focus:border-brand-purple"
                        >{{ old('catatan_internal', 'Informasi awal telah ditinjau. Siapkan pilihan pendampingan yang sesuai tanpa meminta pelapor mengulang cerita.') }}</textarea>
                        <span class="text-[11px] text-brand-muted">Catatan internal hanya untuk petugas berwenang.</span>
                    </div>

                    <!-- Catatan untuk Pelapor -->
                    <div class="flex flex-col gap-1.5">
                        <label class="text-[12px] font-semibold text-brand-dark">Catatan untuk pelapor · wajib</label>
                        <textarea
                            name="catatan"
                            rows="3"
                            required
                            placeholder="Sampaikan pembaruan yang jelas, empatik, dan langkah yang dapat dipilih pelapor."
                            class="p-3.5 rounded-xl border border-brand-border text-[12px] focus:outline-none focus:border-brand-purple"
                        >{{ old('catatan') }}</textarea>
                    </div>

                    <!-- Checkbox Konfirmasi -->
                    <label class="flex items-start gap-2.5 text-[12px] text-brand-dark cursor-pointer">
                        <input type="checkbox" required checked class="mt-0.5 accent-brand-purple">
                        <span>Saya sudah memeriksa catatan dan tidak menyertakan identitas sensitif yang tidak diperlukan.</span>
                    </label>

                    <button type="submit" class="w-full h-11 bg-brand-purple text-white rounded-xl text-[13px] font-semibold hover:opacity-95 flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                            <polyline points="17 21 17 13 7 13 7 21"/>
                            <polyline points="7 3 7 8 15 8"/>
                        </svg>
                        <span>Simpan pembaruan</span>
                    </button>

                    <p class="text-[11px] text-brand-muted leading-relaxed">
                        Setiap perubahan merekam petugas, status, catatan, dan waktu. Tidak ada perubahan sebelum disimpan.
                    </p>
                </form>
            </div>

            <!-- Kartu Hijau Pilihan Status (Sesuai Mockup) -->
            <div class="bg-brand-greenLight border border-[#d6e4da] rounded-2xl p-5 flex items-start gap-3">
                <img src="{{ asset('assets/icons/shield-check.svg') }}" alt="" class="w-4 h-4 mt-0.5 shrink-0">
                <div class="flex flex-col gap-1">
                    <span class="text-[12px] font-bold text-brand-dark">Pilihan status</span>
                    <p class="text-[11px] text-brand-muted leading-relaxed">
                        Menunggu verifikasi → Dalam peninjauan → Tindak lanjut → Selesai. Jika informasi perlu dilengkapi, berikan alasan yang manusiawi.
                    </p>
                </div>
            </div>

        </div>

    </div>

</div>
@endsection
