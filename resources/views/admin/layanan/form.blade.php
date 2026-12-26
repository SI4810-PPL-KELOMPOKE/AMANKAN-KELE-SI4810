@extends('layouts.admin')

@section('title', $layanan ? 'Edit Layanan Bantuan' : 'Tambah Layanan Bantuan')

@section('content')
@php
    $isEdit = $layanan !== null;
    $selectedJenis = old('kategori_layanan', $layanan->kategori_layanan ?? ($jenisOptions[0] ?? 'Rumah sakit'));
    $selectedWilayah = old('wilayah', $layanan->wilayah ?? ($wilayahOptions[0] ?? 'Bandung'));
    $namaValue = old('nama_layanan', $layanan->nama_layanan ?? '');
    $alamatValue = old('alamat', $layanan->alamat ?? '');
    $jamValue = old('jam_operasional', $layanan->jam_operasional ?? '');
    $deskripsiValue = old('deskripsi', $layanan->keterangan_bersih ?? '');
    $kontakValue = old('kontak_simulasi', $layanan->kontak_simulasi ?? '');
    $sumberValue = old('sumber_informasi', $layanan->sumber_informasi ?? 'Dokumen simulasi AMANKAN / direktori-contoh-v1');
    $tanggalValue = old('tanggal_pemeriksaan', $layanan->tanggal_pemeriksaan ?? now()->translatedFormat('j F Y'));
    $pemeriksaValue = old('pemeriksa', $layanan->pemeriksa ?? 'Admin layanan (contoh)');
    $statusValue = old('status_entri', $layanan->status_key ?? 'aktif');
    $konfirmasiChecked = old('konfirmasi_simulasi', $isEdit ? '1' : '');
@endphp
<div class="p-9 flex flex-col gap-5">
    <!-- Breadcrumb & Header -->
    <div class="flex flex-col gap-1.5">
        <span class="text-[12px] text-brand-muted">Admin / Layanan &amp; kontak darurat / A13</span>
        <h1 class="text-[30px] font-semibold text-brand-purple tracking-[-0.6px] leading-tight">
            Tambah/edit layanan &amp; kontak darurat
        </h1>
        <p class="text-[14px] text-brand-muted">
            @if($isEdit)
                Edit {{ $layanan->kode_layanan }} · Direktori simulasi · Tidak digunakan untuk menghubungi layanan nyata.
            @else
                Tambah entri · Direktori simulasi · Tidak digunakan untuk menghubungi layanan nyata.
            @endif
        </p>
    </div>

    <!-- Banner Simulasi -->
    <div class="bg-[#faf4ea] border border-[#eedec5] rounded-[16px] px-5 py-4 flex items-start gap-3">
        <img src="{{ asset('assets/icons/shield-check.svg') }}" alt="Ikon peringatan" class="w-5 h-5 mt-0.5 shrink-0 opacity-80">
        <div class="flex flex-col gap-1">
            <span class="text-[13px] font-semibold text-brand-dark">Pemeriksaan di halaman ini hanya contoh</span>
            <p class="text-[12px] text-brand-muted leading-relaxed">
                Tidak ada klaim bahwa fasilitas, alamat, jam operasional, atau kontak ini benar-benar tersedia. Jangan mengganti kontak tersamarkan dengan nomor pribadi atau nomor darurat nyata.
            </p>
        </div>
    </div>

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-[14px] px-5 py-3.5 text-[13px]">
            <ul class="list-disc pl-5 space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ $isEdit ? route('admin.layanan.update', $layanan->id_layanan) : route('admin.layanan.store') }}"
          class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <!-- Kolom Kiri -->
        <div class="lg:col-span-8 flex flex-col gap-5">
            <!-- Kartu Informasi Layanan -->
            <div class="bg-white border border-brand-border rounded-[20px] p-6 shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">
                <h2 class="text-[16px] font-semibold text-brand-dark">Informasi layanan</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label for="inputJenis" class="text-[12px] font-semibold text-brand-dark">Jenis layanan · wajib</label>
                        <select id="inputJenis" name="kategori_layanan" required
                                class="h-[42px] bg-white border border-brand-border rounded-[10px] px-3.5 text-[13px] text-brand-dark focus:outline-none focus:border-brand-purple cursor-pointer">
                            @foreach($jenisOptions as $jenis)
                                <option value="{{ $jenis }}" {{ $selectedJenis === $jenis ? 'selected' : '' }}>{{ $jenis }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="inputNama" class="text-[12px] font-semibold text-brand-dark">Nama layanan · wajib</label>
                        <input type="text" id="inputNama" name="nama_layanan" value="{{ $namaValue }}" required maxlength="150"
                               placeholder="Contoh: RS Simulasi Sejahtera"
                               class="h-[42px] bg-white border border-brand-border rounded-[10px] px-3.5 text-[13px] text-brand-dark focus:outline-none focus:border-brand-purple">
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="inputAlamat" class="text-[12px] font-semibold text-brand-dark">Alamat · wajib</label>
                    <textarea id="inputAlamat" name="alamat" rows="3" required maxlength="255"
                              placeholder="Jalan Ilustrasi No. XX, Kawasan Contoh, Bandung (fiktif)"
                              class="bg-white border border-brand-border rounded-[10px] px-3.5 py-2.5 text-[13px] text-brand-dark focus:outline-none focus:border-brand-purple">{{ $alamatValue }}</textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label for="inputWilayah" class="text-[12px] font-semibold text-brand-dark">Wilayah · wajib</label>
                        <select id="inputWilayah" name="wilayah" required
                                class="h-[42px] bg-white border border-brand-border rounded-[10px] px-3.5 text-[13px] text-brand-dark focus:outline-none focus:border-brand-purple cursor-pointer">
                            @foreach($wilayahOptions as $wil)
                                <option value="{{ $wil }}" {{ $selectedWilayah === $wil ? 'selected' : '' }}>{{ $wil }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="inputJam" class="text-[12px] font-semibold text-brand-dark">Jam layanan · wajib</label>
                        <input type="text" id="inputJam" name="jam_operasional" value="{{ $jamValue }}" required maxlength="100"
                               placeholder="24 jam · Ilustrasi"
                               class="h-[42px] bg-white border border-brand-border rounded-[10px] px-3.5 text-[13px] text-brand-dark focus:outline-none focus:border-brand-purple">
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="inputDeskripsi" class="text-[12px] font-semibold text-brand-dark">Keterangan layanan</label>
                    <textarea id="inputDeskripsi" name="deskripsi" rows="3" maxlength="3000"
                              placeholder="Entri contoh untuk bantuan medis. Informasi ini tidak mewakili rumah sakit tertentu dan tidak menjamin layanan tersedia."
                              class="bg-white border border-brand-border rounded-[10px] px-3.5 py-2.5 text-[13px] text-brand-dark focus:outline-none focus:border-brand-purple">{{ $deskripsiValue }}</textarea>
                </div>
            </div>

            <!-- Kartu Kontak dan Sumber -->
            <div class="bg-white border border-brand-border rounded-[20px] p-6 shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">
                <h2 class="text-[16px] font-semibold text-brand-dark">Kontak dan sumber</h2>

                <div class="flex flex-col gap-1.5">
                    <label for="inputKontak" class="text-[12px] font-semibold text-brand-dark">Kontak simulasi · wajib</label>
                    <input type="text" id="inputKontak" name="kontak_simulasi" value="{{ $kontakValue }}" required maxlength="100"
                           placeholder="DUMMY-RS-01 · 08xx-xxxx-**01"
                           class="h-[42px] bg-white border border-brand-border rounded-[10px] px-3.5 text-[13px] text-brand-dark focus:outline-none focus:border-brand-purple">
                    <span class="text-[11px] text-brand-muted">Format tersamarkan; tidak dapat ditelepon.</span>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="inputSumber" class="text-[12px] font-semibold text-brand-dark">Sumber informasi · wajib</label>
                    <input type="text" id="inputSumber" name="sumber_informasi" value="{{ $sumberValue }}" required maxlength="200"
                           placeholder="Dokumen simulasi AMANKAN / direktori-contoh-v1"
                           class="h-[42px] bg-white border border-brand-border rounded-[10px] px-3.5 text-[13px] text-brand-dark focus:outline-none focus:border-brand-purple">
                    <span class="text-[11px] text-brand-muted">Sumber ilustratif, bukan rujukan terverifikasi layanan nyata.</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label for="inputTanggal" class="text-[12px] font-semibold text-brand-dark">Tanggal pemeriksaan contoh</label>
                        <input type="text" id="inputTanggal" name="tanggal_pemeriksaan" value="{{ $tanggalValue }}" maxlength="60"
                               placeholder="2 November 2026"
                               class="h-[42px] bg-white border border-brand-border rounded-[10px] px-3.5 text-[13px] text-brand-dark focus:outline-none focus:border-brand-purple">
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="inputPemeriksa" class="text-[12px] font-semibold text-brand-dark">Pemeriksa</label>
                        <input type="text" id="inputPemeriksa" name="pemeriksa" value="{{ $pemeriksaValue }}" maxlength="100"
                               placeholder="Admin layanan (contoh)"
                               class="h-[42px] bg-white border border-brand-border rounded-[10px] px-3.5 text-[13px] text-brand-dark focus:outline-none focus:border-brand-purple">
                    </div>
                </div>

                <div class="flex flex-col gap-1.5">
                    <span class="text-[12px] font-semibold text-brand-dark">Hasil pemeriksaan</span>
                    <div class="h-[42px] bg-[#faf8fb] border border-brand-border rounded-[10px] px-3.5 flex items-center justify-between text-[13px]">
                        <span class="text-brand-dark">Lengkap untuk pratinjau · Belum diverifikasi di dunia nyata</span>
                        <span class="text-[11px] text-brand-muted">Terkunci</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kolom Kanan -->
        <div class="lg:col-span-4 flex flex-col gap-5">
            <!-- Status Direktori -->
            <div class="bg-white border border-brand-border rounded-[20px] p-6 shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">
                <h2 class="text-[16px] font-semibold text-brand-dark">Status direktori</h2>

                <div class="flex flex-col gap-1.5">
                    <label for="inputStatus" class="text-[12px] font-semibold text-brand-dark">Status entri</label>
                    <select id="inputStatus" name="status_entri"
                            class="h-[42px] bg-white border border-brand-border rounded-[10px] px-3.5 text-[13px] text-brand-dark focus:outline-none focus:border-brand-purple cursor-pointer">
                        <option value="aktif" {{ $statusValue === 'aktif' ? 'selected' : '' }}>Aktif (contoh)</option>
                        <option value="perlu_pemeriksaan" {{ $statusValue === 'perlu_pemeriksaan' ? 'selected' : '' }}>Perlu pemeriksaan</option>
                        <option value="arsip" {{ $statusValue === 'arsip' ? 'selected' : '' }}>Diarsipkan</option>
                    </select>
                </div>

                <label class="flex items-start gap-2.5 text-[12px] text-brand-dark cursor-pointer select-none">
                    <input type="checkbox" name="konfirmasi_simulasi" value="1"
                           {{ $konfirmasiChecked ? 'checked' : '' }}
                           class="mt-0.5 w-4 h-4 rounded border-brand-border accent-brand-purple shrink-0">
                    <span class="leading-snug">Saya memahami seluruh data ini simulasi dan tidak mengklaim layanan nyata.</span>
                </label>

                <div class="flex flex-col items-start gap-2.5">
                    <button type="submit"
                            class="bg-brand-purple text-white text-[13px] font-semibold px-5 py-2.5 rounded-[12px] hover:opacity-95 transition-opacity">
                        Simpan layanan
                    </button>
                    <a href="{{ route('admin.layanan.index') }}"
                       class="bg-white border border-brand-border text-brand-dark text-[13px] font-semibold px-4 py-2 rounded-[12px] hover:bg-brand-bg transition-colors">
                        Batal
                    </a>
                </div>

                <p class="text-[11px] text-brand-muted leading-relaxed">
                    Aktif hanya berarti terlihat pada pratinjau direktori. Bukan penanda layanan darurat operasional.
                </p>
            </div>

            <!-- Pratinjau Kartu Layanan -->
            <div class="bg-white border border-brand-border rounded-[20px] p-6 shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-3">
                <h2 class="text-[16px] font-semibold text-brand-dark">Pratinjau kartu layanan</h2>

                <div>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-brand-purpleLight text-brand-purple text-[11px] font-semibold">
                        Data simulasi
                    </span>
                </div>

                <div class="flex flex-col gap-1">
                    <div id="previewNama" class="text-[15px] font-semibold text-brand-dark">
                        {{ $namaValue !== '' ? $namaValue : 'Nama layanan belum diisi' }}
                    </div>
                    <div id="previewSub" class="text-[12px] text-brand-muted">
                        {{ $selectedJenis }} · {{ $selectedWilayah }}
                    </div>
                    <div id="previewJam" class="text-[12px] text-brand-muted pt-1">
                        {{ $jamValue !== '' ? $jamValue : 'Jam layanan belum diisi' }}
                    </div>
                    <div id="previewKontak" class="text-[12px] font-medium text-brand-dark pt-0.5">
                        {{ $kontakValue !== '' ? $kontakValue : 'Kontak simulasi belum diisi' }}
                    </div>
                </div>

                <div class="pt-1">
                    <span class="inline-flex items-center px-4 py-2 rounded-[12px] bg-[#ede9ef] text-brand-muted text-[12px] font-semibold select-none">
                        Kontak tidak dapat dihubungi
                    </span>
                </div>
            </div>

            <!-- Validasi Kontak Aman -->
            <div class="bg-brand-greenLight border border-[#cfe0d5] rounded-[16px] p-4 flex items-start gap-2.5">
                <img src="{{ asset('assets/icons/shield-check.svg') }}" alt="" class="w-4 h-4 mt-0.5 shrink-0 opacity-80">
                <div class="flex flex-col gap-1">
                    <span class="text-[13px] font-semibold text-brand-dark">Validasi kontak aman</span>
                    <p class="text-[12px] text-brand-muted leading-relaxed">
                        Kontak harus memakai penanda DUMMY dan karakter tersamarkan. Simpan diblokir jika nomor dapat dihubungi atau sumber kosong.
                    </p>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    (function () {
        const namaInput = document.getElementById('inputNama');
        const jenisInput = document.getElementById('inputJenis');
        const wilayahInput = document.getElementById('inputWilayah');
        const jamInput = document.getElementById('inputJam');
        const kontakInput = document.getElementById('inputKontak');

        const previewNama = document.getElementById('previewNama');
        const previewSub = document.getElementById('previewSub');
        const previewJam = document.getElementById('previewJam');
        const previewKontak = document.getElementById('previewKontak');

        function syncPreview() {
            previewNama.textContent = namaInput.value.trim() || 'Nama layanan belum diisi';
            previewSub.textContent = (jenisInput.value || '-') + ' · ' + (wilayahInput.value || '-');
            previewJam.textContent = jamInput.value.trim() || 'Jam layanan belum diisi';
            previewKontak.textContent = kontakInput.value.trim() || 'Kontak simulasi belum diisi';
        }

        [namaInput, jenisInput, wilayahInput, jamInput, kontakInput].forEach(function (el) {
            if (el) {
                el.addEventListener('input', syncPreview);
                el.addEventListener('change', syncPreview);
            }
        });
    })();
</script>
@endsection
