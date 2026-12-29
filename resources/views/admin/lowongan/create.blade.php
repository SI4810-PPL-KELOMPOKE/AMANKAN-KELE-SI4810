@extends('layouts.admin')

@section('title', 'Tambah Lowongan')

@section('content')
<form action="{{ route('admin.lowongan.store') }}" method="POST" class="p-9 flex flex-col gap-5">
    @csrf

    <!-- Breadcrumb & Header -->
    <div class="flex flex-col gap-1.5">
        <span class="text-[12px] text-brand-muted">Admin / Lowongan / Tambah lowongan</span>
        <h1 class="text-[30px] font-semibold text-brand-purple tracking-[-0.6px] leading-tight">Tambah lowongan</h1>
        <p class="text-[14px] text-brand-muted">{{ $nextCode }} · Lowongan baru</p>
    </div>

    <!-- Bar Kembali -->
    <a href="{{ route('admin.lowongan.index') }}"
       class="bg-white border border-brand-border rounded-[14px] px-4 py-3 text-[13px] font-semibold text-brand-dark hover:bg-brand-bg transition-colors">
        ← Dashboard lowongan
    </a>

    @if ($errors->any())
        <div class="p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm">
            <div class="font-semibold mb-1">Periksa kembali pengisian formulir:</div>
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Card Form -->
    <div class="bg-white border border-brand-border rounded-[20px] p-6 shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">
        <h2 class="text-[18px] font-semibold text-brand-purple">Informasi perusahaan dan posisi</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label for="nama_perusahaan" class="text-[12.5px] font-semibold text-brand-dark">Nama perusahaan *</label>
                <input type="text" id="nama_perusahaan" name="nama_perusahaan" required
                       value="{{ old('nama_perusahaan') }}"
                       placeholder="Rumah Kriya Lestari"
                       class="h-[42px] bg-white border border-brand-border rounded-[10px] px-3.5 text-[13.5px] text-brand-dark focus:outline-none focus:border-brand-purple">
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="judul_lowongan" class="text-[12.5px] font-semibold text-brand-dark">Posisi pekerjaan *</label>
                <input type="text" id="judul_lowongan" name="judul_lowongan" required
                       value="{{ old('judul_lowongan') }}"
                       placeholder="Asisten produksi kriya"
                       class="h-[42px] bg-white border border-brand-border rounded-[10px] px-3.5 text-[13.5px] text-brand-dark focus:outline-none focus:border-brand-purple">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label for="kategori" class="text-[12.5px] font-semibold text-brand-dark">Kategori *</label>
                <select id="kategori" name="kategori" required
                        class="h-[42px] bg-white border border-brand-border rounded-[10px] px-3.5 text-[13.5px] text-brand-dark focus:outline-none focus:border-brand-purple cursor-pointer">
                    @foreach($kategoriOptions as $kat)
                        <option value="{{ $kat }}" {{ old('kategori') === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="lokasi" class="text-[12.5px] font-semibold text-brand-dark">Lokasi *</label>
                <input type="text" id="lokasi" name="lokasi" required
                       value="{{ old('lokasi') }}"
                       placeholder="Kota Bandung"
                       class="h-[42px] bg-white border border-brand-border rounded-[10px] px-3.5 text-[13.5px] text-brand-dark focus:outline-none focus:border-brand-purple">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label for="jenis_pekerjaan" class="text-[12.5px] font-semibold text-brand-dark">Jenis pekerjaan *</label>
                <select id="jenis_pekerjaan" name="jenis_pekerjaan" required
                        class="h-[42px] bg-white border border-brand-border rounded-[10px] px-3.5 text-[13.5px] text-brand-dark focus:outline-none focus:border-brand-purple cursor-pointer">
                    @foreach($jenisOptions as $jns)
                        <option value="{{ $jns }}" {{ old('jenis_pekerjaan') === $jns ? 'selected' : '' }}>{{ $jns }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="batas_pendaftaran" class="text-[12.5px] font-semibold text-brand-dark">Batas lamaran *</label>
                <input type="date" id="batas_pendaftaran" name="batas_pendaftaran" required
                       value="{{ old('batas_pendaftaran') }}"
                       class="h-[42px] bg-white border border-brand-border rounded-[10px] px-3.5 text-[13.5px] text-brand-dark focus:outline-none focus:border-brand-purple">
            </div>
        </div>

        <div class="flex flex-col gap-1.5">
            <label for="deskripsi_pekerjaan" class="text-[12.5px] font-semibold text-brand-dark">Deskripsi pekerjaan *</label>
            <textarea id="deskripsi_pekerjaan" name="deskripsi_pekerjaan" rows="3" required
                      placeholder="Membantu persiapan bahan, produksi kriya, pemeriksaan hasil, dan pencatatan stok harian."
                      class="bg-white border border-brand-border rounded-[10px] px-3.5 py-2.5 text-[13.5px] text-brand-dark focus:outline-none focus:border-brand-purple">{{ old('deskripsi_pekerjaan') }}</textarea>
        </div>

        <div class="flex flex-col gap-1.5">
            <label for="persyaratan" class="text-[12.5px] font-semibold text-brand-dark">Kualifikasi *</label>
            <textarea id="persyaratan" name="persyaratan" rows="3" required
                      placeholder="SMA/SMK atau setara. Teliti, mampu bekerja sama, dan bersedia mengikuti pelatihan produksi."
                      class="bg-white border border-brand-border rounded-[10px] px-3.5 py-2.5 text-[13.5px] text-brand-dark focus:outline-none focus:border-brand-purple">{{ old('persyaratan') }}</textarea>
        </div>

        <div class="flex flex-col gap-1.5">
            <label for="benefit" class="text-[12.5px] font-semibold text-brand-dark">Benefit</label>
            <textarea id="benefit" name="benefit" rows="2"
                      placeholder="Pelatihan awal, pendampingan kerja, dan jadwal kerja yang jelas."
                      class="bg-white border border-brand-border rounded-[10px] px-3.5 py-2.5 text-[13.5px] text-brand-dark focus:outline-none focus:border-brand-purple">{{ old('benefit') }}</textarea>
        </div>

        <div class="flex flex-col gap-1.5">
            <label for="kontak_rekrutmen" class="text-[12.5px] font-semibold text-brand-dark">Kontak rekrutmen perusahaan</label>
            <input type="text" id="kontak_rekrutmen" name="kontak_rekrutmen"
                   value="{{ old('kontak_rekrutmen') }}"
                   placeholder="rekrutmen@perusahaan.id"
                   class="h-[42px] bg-white border border-brand-border rounded-[10px] px-3.5 text-[13.5px] text-brand-dark focus:outline-none focus:border-brand-purple">
        </div>

        <p class="text-[11.5px] text-brand-muted pt-1">
            * Wajib diisi · Publikasi memerlukan konfirmasi melalui halaman detail lowongan.
        </p>
    </div>

    <!-- 2 Tombol Bawah -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
        <button type="submit"
                class="h-[44px] bg-brand-purple text-white text-[13px] font-semibold rounded-[10px] hover:opacity-90 transition-opacity cursor-pointer text-left px-4">
            Simpan sebagai draf
        </button>
        <a href="{{ route('admin.lowongan.index') }}"
           class="h-[44px] bg-white border border-brand-border text-brand-dark text-[13px] font-semibold rounded-[10px] hover:bg-brand-bg transition-colors flex items-center px-4">
            Batal
        </a>
    </div>
</form>
@endsection
