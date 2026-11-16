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
                Detail terbatas untuk petugas penanganan · Pembaruan terakhir {{ $laporan->tanggal_laporan ? $laporan->tanggal_laporan->format('d M Y, H.i') . ' WIB' : '-' }}
            </p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="{{ route('admin.laporan.histori', $laporan->id_laporan) }}" class="px-4 py-2.5 rounded-xl border border-brand-border bg-white text-[12px] font-semibold text-brand-dark hover:bg-brand-bg">
                Lihat histori lengkap →
            </a>
            <a href="{{ route('admin.laporan.index') }}" class="px-4 py-2.5 rounded-xl border border-brand-border bg-white text-[12px] font-semibold text-brand-muted hover:text-brand-dark">
                ← Kembali ke daftar
            </a>
        </div>
    </div>

    <!-- Banner Kode Laporan & Status -->
    <div class="bg-brand-purpleLight border border-brand-border rounded-2xl px-6 py-5 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center">
                <img src="{{ asset('assets/icons/shield-check.svg') }}" alt="" class="w-5 h-5">
            </div>
            <div>
                <h2 class="text-[22px] font-bold text-brand-dark leading-tight">{{ $kodeLaporan }}</h2>
                <p class="text-[12px] text-brand-muted">
                    Alias {{ $aliasPelapor }} · {{ $isAnonim ? 'Identitas disembunyikan · Anonim' : ($laporan->pengguna->nama_pengguna ?? 'Pelapor Terdaftar') }}
                </p>
            </div>
        </div>
        <span class="px-4 py-1.5 rounded-full bg-white text-brand-purple text-[12px] font-semibold">
            {{ $labelStatus }}
        </span>
    </div>

    <!-- Banner Pengingat Privasi -->
    <div class="bg-brand-greenLight border border-[#d6e4da] rounded-2xl px-5 py-4 flex items-start gap-3.5">
        <img src="{{ asset('assets/icons/info-shield.svg') }}" alt="" class="w-5 h-5 mt-0.5 shrink-0">
        <div class="flex flex-col gap-0.5">
            <p class="text-[13px] font-semibold text-brand-dark">Identitas anonim tidak dibuka & bukti bersifat opsional</p>
            <p class="text-[12px] text-brand-muted">Tidak adanya lampiran bukan alasan penolakan otomatis. Gunakan kanal pembaruan laporan untuk berkomunikasi dengan pelapor.</p>
        </div>
    </div>

    <!-- Grid 2 Kolom: Kiri (Informasi & Histori), Kanan (Form Keputusan Verifikasi) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

        <!-- KOLOM KIRI (2/3 Lebar) -->
        <div class="lg:col-span-2 flex flex-col gap-6">

            <!-- Kartu Informasi Kejadian -->
            <div class="bg-white border border-brand-border rounded-2xl p-6 flex flex-col gap-5">
                <h3 class="text-[16px] font-bold text-brand-dark">Informasi kejadian</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-[13px]">
                    <div>
                        <span class="text-[11px] text-brand-muted block">Jenis kekerasan</span>
                        <span class="font-semibold text-brand-dark">{{ $laporan->jenis_kekerasan }}</span>
                    </div>
                    <div>
                        <span class="text-[11px] text-brand-muted block">Tanggal kejadian</span>
                        <span class="font-semibold text-brand-dark">{{ $laporan->tanggal_kejadian ? $laporan->tanggal_kejadian->format('d F Y') : '-' }}</span>
                    </div>
                    <div class="md:col-span-2">
                        <span class="text-[11px] text-brand-muted block">Wilayah kejadian</span>
                        <span class="font-semibold text-brand-dark">{{ $laporan->lokasi_kejadian }}</span>
                    </div>
                </div>

                <hr class="border-brand-border">

                <!-- Kronologi -->
                <div class="flex flex-col gap-2">
                    <span class="text-[13px] font-bold text-brand-dark">Kronologi · akses terbatas</span>
                    <div class="bg-brand-bg border border-brand-border rounded-xl p-4 text-[13px] text-brand-dark leading-relaxed whitespace-pre-line">{{ $laporan->kronologi }}</div>
                </div>

                <!-- Jawaban Pertanyaan Tambahan Formulir -->
                @if($laporan->jawabanLaporan && $laporan->jawabanLaporan->count() > 0)
                    <hr class="border-brand-border">
                    <div class="flex flex-col gap-3">
                        <span class="text-[13px] font-bold text-brand-dark">Informasi tambahan dari formulir</span>
                        @foreach($laporan->jawabanLaporan as $jwb)
                            <div class="bg-brand-bg/60 rounded-xl p-3.5 border border-brand-border/70">
                                <span class="text-[11px] text-brand-muted block">{{ $jwb->pertanyaanLaporan->teks_pertanyaan ?? 'Pertanyaan tambahan' }}</span>
                                <span class="text-[13px] font-medium text-brand-dark">{{ $jwb->isi_jawaban ?: '-' }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif

                <hr class="border-brand-border">

                <!-- Bukti Pendukung -->
                <div class="flex flex-col gap-2">
                    <span class="text-[13px] font-bold text-brand-dark">Bukti pendukung</span>
                    @if($laporan->buktiLaporan && $laporan->buktiLaporan->count() > 0)
                        <div class="flex flex-col gap-2">
                            @foreach($laporan->buktiLaporan as $bukti)
                                <div class="flex items-center justify-between bg-brand-bg rounded-xl px-4 py-3 border border-brand-border text-[12px]">
                                    <div>
                                        <span class="font-semibold text-brand-dark">{{ $bukti->nama_file }}</span>
                                        <span class="text-brand-muted ml-2">({{ $bukti->jenis_file ?? 'berkas' }})</span>
                                    </div>
                                    <a href="{{ asset('storage/' . $bukti->path_file) }}" target="_blank" class="font-semibold text-brand-purple hover:underline">
                                        Lihat berkas ↗
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-[12px] text-brand-muted">Tidak dilampirkan · Bukti bersifat opsional. Ketiadaan bukti bukan alasan otomatis untuk menolak laporan.</p>
                    @endif
                </div>
            </div>

            <!-- Kartu Ringkasan Histori Penanganan -->
            <div class="bg-white border border-brand-border rounded-2xl p-6 flex flex-col gap-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-[16px] font-bold text-brand-dark">Histori penanganan</h3>
                    <a href="{{ route('admin.laporan.histori', $laporan->id_laporan) }}" class="text-[12px] font-semibold text-brand-purple hover:underline">
                        Buka log lengkap →
                    </a>
                </div>

                <div class="flex flex-col gap-3">
                    <!-- Log Awal Saat Laporan Masuk -->
                    <div class="flex items-start justify-between gap-4 p-3.5 rounded-xl bg-brand-bg/60 border border-brand-border/70">
                        <div class="flex items-start gap-3">
                            <span class="w-6 h-6 rounded-full bg-brand-greenLight text-brand-green flex items-center justify-center text-[11px] font-bold shrink-0">✓</span>
                            <div>
                                <p class="text-[13px] font-semibold text-brand-dark">Laporan diterima sistem</p>
                                <p class="text-[12px] text-brand-muted">Sistem mencatat laporan dari alias {{ $aliasPelapor }}.</p>
                            </div>
                        </div>
                        <span class="text-[11px] text-brand-muted shrink-0">{{ $laporan->tanggal_laporan ? $laporan->tanggal_laporan->format('d M · H.i') : '-' }}</span>
                    </div>

                    @foreach($laporan->riwayatPenanganan->sortBy('waktu_penanganan') as $rw)
                        <div class="flex items-start justify-between gap-4 p-3.5 rounded-xl bg-brand-bg/60 border border-brand-border/70">
                            <div class="flex items-start gap-3">
                                <span class="w-6 h-6 rounded-full bg-brand-greenLight text-brand-green flex items-center justify-center text-[11px] font-bold shrink-0">✓</span>
                                <div>
                                    <p class="text-[13px] font-semibold text-brand-dark">
                                        Status diperbarui: {{ ucfirst($rw->status_laporan) }}
                                        <span class="font-normal text-brand-muted">oleh {{ $rw->admin->nama_admin ?? 'Admin layanan' }}</span>
                                    </p>
                                    <p class="text-[12px] text-brand-muted whitespace-pre-line mt-0.5">{{ $rw->catatan }}</p>
                                </div>
                            </div>
                            <span class="text-[11px] text-brand-muted shrink-0">{{ $rw->waktu_penanganan ? $rw->waktu_penanganan->format('d M · H.i') : '-' }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>

        <!-- KOLOM KANAN: Form Verifikasi & Pembaruan Status (UC-13) -->
        <div class="bg-white border border-brand-border rounded-2xl p-6 flex flex-col gap-5 sticky top-6">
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

                <!-- Pilihan Status Penanganan -->
                <div class="flex flex-col gap-1.5">
                    <label class="text-[12px] font-semibold text-brand-dark">Status penanganan · wajib</label>
                    <select name="status_laporan" required class="h-10 px-3 rounded-xl border border-brand-border text-[13px] bg-white focus:outline-none focus:border-brand-purple">
                        <option value="diajukan" {{ old('status_laporan', $laporan->status_laporan) === 'diajukan' ? 'selected' : '' }}>Menunggu verifikasi (diajukan)</option>
                        <option value="diverifikasi" {{ old('status_laporan', $laporan->status_laporan) === 'diverifikasi' ? 'selected' : '' }}>Verifikasi → Dalam peninjauan (diverifikasi)</option>
                        <option value="diproses" {{ old('status_laporan', $laporan->status_laporan) === 'diproses' ? 'selected' : '' }}>Tindak lanjut penanganan (diproses)</option>
                        <option value="selesai" {{ old('status_laporan', $laporan->status_laporan) === 'selesai' ? 'selected' : '' }}>Penanganan selesai (selesai)</option>
                        <option value="ditolak" {{ old('status_laporan', $laporan->status_laporan) === 'ditolak' ? 'selected' : '' }}>Perlu informasi tambahan / Ditolak (ditolak)</option>
                    </select>
                </div>

                <!-- Petugas Penanggung Jawab -->
                <div class="flex flex-col gap-1.5">
                    <label class="text-[12px] font-semibold text-brand-dark">Petugas penanggung jawab · wajib</label>
                    <select name="id_admin" class="h-10 px-3 rounded-xl border border-brand-border text-[13px] bg-white focus:outline-none focus:border-brand-purple">
                        @forelse($daftarAdmin as $adm)
                            <option value="{{ $adm->id_admin }}">{{ $adm->nama_admin }}</option>
                        @empty
                            <option value="">Admin layanan</option>
                        @endforelse
                    </select>
                </div>

                <!-- Catatan Internal -->
                <div class="flex flex-col gap-1.5">
                    <label class="text-[12px] font-semibold text-brand-dark">Catatan internal · opsional</label>
                    <textarea
                        name="catatan_internal"
                        rows="3"
                        placeholder="Catatan khusus petugas berwenang (misal: koordinasi pendampingan awal)..."
                        class="p-3 rounded-xl border border-brand-border text-[12px] focus:outline-none focus:border-brand-purple"
                    >{{ old('catatan_internal') }}</textarea>
                    <span class="text-[11px] text-brand-muted">Catatan internal hanya untuk petugas berwenang.</span>
                </div>

                <!-- Catatan untuk Pelapor (Wajib sesuai UC-13) -->
                <div class="flex flex-col gap-1.5">
                    <label class="text-[12px] font-semibold text-brand-dark">Catatan penanganan untuk pelapor · wajib</label>
                    <textarea
                        name="catatan"
                        rows="4"
                        required
                        placeholder="Sampaikan pembaruan yang jelas, empatik, dan langkah yang dapat dipilih pelapor..."
                        class="p-3 rounded-xl border border-brand-border text-[12px] focus:outline-none focus:border-brand-purple"
                    >{{ old('catatan') }}</textarea>
                </div>

                <!-- Checkbox Konfirmasi Privasi -->
                <label class="flex items-start gap-2.5 text-[12px] text-brand-dark cursor-pointer">
                    <input type="checkbox" required checked class="mt-0.5 accent-brand-purple">
                    <span>Saya sudah memeriksa catatan dan tidak menyertakan identitas sensitif yang tidak diperlukan.</span>
                </label>

                <button type="submit" class="w-full h-11 bg-brand-purple text-white rounded-xl text-[13px] font-semibold hover:opacity-95 transition-opacity">
                    Simpan pembaruan
                </button>

                <p class="text-[11px] text-brand-muted leading-relaxed">
                    Setiap perubahan merekam petugas, status, catatan, dan waktu penanganan ke riwayat laporan.
                </p>
            </form>
        </div>

    </div>

</div>
@endsection