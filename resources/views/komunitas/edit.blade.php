@extends('layouts.admin')
@section('title', 'Edit Komunitas')
@section('content')
        <!-- Formulir Edit Komunitas (A18 Sesuai Prototype Figma) -->
        <form action="{{ route('adminkomunitas.update', $komunitas->id_komunitas) }}" method="POST" id="formKomunitas" class="p-9 flex flex-col gap-[26px]">
            @csrf
            @method('PUT')

            <!-- Pengantar Halaman -->
            <div class="flex flex-col gap-1.5">
                <span class="text-[12px] text-brand-muted">Admin / Komunitas</span>
                <h1 class="text-[30px] font-semibold text-brand-purple tracking-[-0.6px] leading-[1.25]">
                    Edit komunitas
                </h1>
                <p class="text-[14px] text-brand-muted leading-[1.55]">
                    Contoh formulir terisi · {{ $komunitas->nama_komunitas ?? 'Ruang Tumbuh Bandung' }} · Perubahan belum disimpan.
                </p>
            </div>

            <!-- Kolom Konten & Pengaturan (Grid 2 Kolom) -->
            <div class="flex flex-col lg:flex-row gap-6 items-start">

                <!-- Kolom Kiri: Informasi Komunitas -->
                <div class="flex-1 w-full bg-white border border-brand-border rounded-[20px] p-6 shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-5">
                    <h3 class="text-[19px] font-semibold text-brand-purple tracking-[-0.5px]">
                        Informasi komunitas
                    </h3>

                    <!-- Nama Komunitas -->
                    <div class="flex flex-col gap-2">
                        <label for="nama_komunitas" class="text-[13px] font-semibold text-brand-dark">
                            Nama komunitas <span class="text-brand-muted font-normal">· wajib</span>
                        </label>
                        <input
                            type="text"
                            name="nama_komunitas"
                            id="nama_komunitas"
                            placeholder="Ruang Tumbuh Bandung"
                            value="{{ old('nama_komunitas', $komunitas->nama_komunitas ?? 'Ruang Tumbuh Bandung') }}"
                            required
                            class="input-control w-full min-h-[48px]"
                        >
                        @if(isset($errors) && $errors->has('nama_komunitas'))
                            <p class="text-xs text-red-500">{{ $errors->first('nama_komunitas') }}</p>
                        @endif
                    </div>

                    <!-- Wilayah & Minat Utama -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Wilayah -->
                        <div class="flex flex-col gap-2">
                            <label for="wilayah" class="text-[13px] font-semibold text-brand-dark">
                                Wilayah <span class="text-brand-muted font-normal">· wajib</span>
                            </label>
                            <div class="relative">
                                @php
                                    $currentWilayah = old('wilayah', $komunitas->wilayah ?? 'Kota Bandung');
                                @endphp
                                <select name="wilayah" id="wilayah" required class="input-control w-full min-h-[48px] pr-8 appearance-none cursor-pointer">
                                    <option value="Kota Bandung" {{ $currentWilayah == 'Kota Bandung' || $currentWilayah == 'Bandung' ? 'selected' : '' }}>Kota Bandung</option>
                                    <option value="Kota Cimahi" {{ $currentWilayah == 'Kota Cimahi' || $currentWilayah == 'Cimahi' ? 'selected' : '' }}>Kota Cimahi</option>
                                    <option value="Kabupaten Garut" {{ $currentWilayah == 'Kabupaten Garut' || $currentWilayah == 'Garut' ? 'selected' : '' }}>Kabupaten Garut</option>
                                    <option value="Kota Bogor" {{ $currentWilayah == 'Kota Bogor' ? 'selected' : '' }}>Kota Bogor</option>
                                    <option value="Daring / Nasional" {{ $currentWilayah == 'Daring / Nasional' ? 'selected' : '' }}>Daring / Nasional</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none">
                                    <img src="{{ asset('assets/icons/chevron-down.svg') }}" class="w-4 h-4 opacity-60" alt="">
                                </div>
                            </div>
                            @if(isset($errors) && $errors->has('wilayah'))
                                <p class="text-xs text-red-500">{{ $errors->first('wilayah') }}</p>
                            @endif
                        </div>

                        <!-- Minat Utama -->
                        <div class="flex flex-col gap-2">
                            <label for="minat_utama" class="text-[13px] font-semibold text-brand-dark">
                                Minat utama <span class="text-brand-muted font-normal">· wajib</span>
                            </label>
                            <div class="relative">
                                <select name="minat_utama" id="minat_utama" class="input-control w-full min-h-[48px] pr-8 appearance-none cursor-pointer">
                                    <option value="Relasi & emosi" selected>Relasi & emosi</option>
                                    <option value="Dukungan sebaya">Dukungan sebaya</option>
                                    <option value="Kemandirian">Kemandirian</option>
                                    <option value="Pengelolaan stres">Pengelolaan stres</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none">
                                    <img src="{{ asset('assets/icons/chevron-down.svg') }}" class="w-4 h-4 opacity-60" alt="">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Deskripsi Komunitas -->
                    <div class="flex flex-col gap-2">
                        <label for="deskripsi" class="text-[13px] font-semibold text-brand-dark">
                            Deskripsi <span class="text-brand-muted font-normal">· wajib</span>
                        </label>
                        <textarea
                            name="deskripsi"
                            id="deskripsi"
                            rows="4"
                            placeholder="Ruang dukungan sebaya untuk belajar mengenali emosi, menetapkan batas sehat, dan berbagi langkah kecil dalam suasana saling menghormati."
                            class="input-control w-full p-3.5 leading-[1.55]"
                        >{{ old('deskripsi', $komunitas->deskripsi ?? 'Ruang dukungan sebaya untuk belajar mengenali emosi, menetapkan batas sehat, dan berbagi langkah kecil dalam suasana saling menghormati.') }}</textarea>
                        @if(isset($errors) && $errors->has('deskripsi'))
                            <p class="text-xs text-red-500">{{ $errors->first('deskripsi') }}</p>
                        @endif
                    </div>

                    <!-- Koordinator melalui Platform -->
                    <div class="flex flex-col gap-1.5">
                        <label for="kontak" class="text-[13px] font-semibold text-brand-dark">
                            Koordinator melalui platform <span class="text-brand-muted font-normal">· wajib</span>
                        </label>
                        <div class="relative">
                            <input
                                type="text"
                                name="kontak"
                                id="kontak"
                                placeholder="Tim komunitas Bandung"
                                value="{{ old('kontak', $komunitas->kontak ?? 'Tim komunitas Bandung') }}"
                                class="input-control w-full min-h-[48px]"
                            >
                        </div>
                        <p class="text-[12px] text-brand-muted leading-tight">
                            Hubungi melalui pesan platform. Kontak pribadi tidak ditampilkan.
                        </p>
                    </div>

                    <!-- Agenda Terdekat -->
                    <div class="flex flex-col gap-2">
                        <label for="agenda" class="text-[13px] font-semibold text-brand-dark">
                            Agenda terdekat
                        </label>
                        <textarea
                            name="agenda"
                            id="agenda"
                            rows="3"
                            class="input-control w-full p-3.5 leading-[1.55]"
                        >{{ old('agenda', "7 November 2026 · 09.00–10.00 WIB · Daring\nBerbagi langkah kecil: mengenali kebutuhan dan dukungan.") }}</textarea>
                    </div>

                </div>

                <!-- Kolom Kanan: Pengaturan Keanggotaan & Tindakan -->
                <div class="w-full lg:w-[360px] flex flex-col gap-6 shrink-0">

                    <!-- Panel Pengaturan Keanggotaan -->
                    <div class="bg-white border border-brand-border rounded-[20px] p-6 shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-5">
                        <h3 class="text-[19px] font-semibold text-brand-purple tracking-[-0.5px]">
                            Pengaturan keanggotaan
                        </h3>

                        <!-- Kapasitas Anggota -->
                        <div class="flex flex-col gap-1.5">
                            <label for="kapasitas" class="text-[13px] font-semibold text-brand-dark">
                                Kapasitas anggota <span class="text-brand-muted font-normal">· wajib</span>
                            </label>
                            <input
                                type="number"
                                id="kapasitas"
                                name="kapasitas"
                                min="5"
                                max="200"
                                value="{{ old('kapasitas', 30) }}"
                                class="input-control w-full min-h-[48px]"
                            >
                            <p id="kapasitasKeterangan" class="text-[12px] text-brand-muted leading-tight">
                                24 anggota aktif · 6 tempat tersedia.
                            </p>
                        </div>

                        <!-- Status Komunitas -->
                        <div class="flex flex-col gap-1.5">
                            <label for="status_komunitas" class="text-[13px] font-semibold text-brand-dark">
                                Status komunitas <span class="text-brand-muted font-normal">· wajib</span>
                            </label>
                            <div class="relative">
                                @php
                                    $currentStatus = old('status_komunitas', $komunitas->status_komunitas ?? 'aktif');
                                @endphp
                                <select name="status_komunitas" id="status_komunitas" required class="input-control w-full min-h-[48px] pr-8 appearance-none cursor-pointer">
                                    <option value="aktif" {{ $currentStatus == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                    <option value="nonaktif" {{ $currentStatus == 'nonaktif' ? 'selected' : '' }}>Nonaktif / Draf</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none">
                                    <img src="{{ asset('assets/icons/chevron-down.svg') }}" class="w-4 h-4 opacity-60" alt="">
                                </div>
                            </div>
                        </div>

                        <!-- Pilihan Persetujuan -->
                        <label class="flex items-start gap-2.5 cursor-pointer">
                            <input type="checkbox" id="checkPersetujuan" class="custom-checkbox mt-0.5" checked>
                            <span class="text-[13px] text-brand-dark leading-[1.55]">
                                Persetujuan admin untuk anggota baru
                            </span>
                        </label>

                        <label class="flex items-start gap-2.5 cursor-pointer">
                            <input type="checkbox" id="checkAlias" class="custom-checkbox mt-0.5" checked>
                            <span class="text-[13px] text-brand-dark leading-[1.55]">
                                Tampilkan hanya alias anggota
                            </span>
                        </label>
                    </div>

                    <!-- Panel Simpan Perubahan -->
                    <div class="bg-white border border-brand-border rounded-[20px] p-6 shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">
                        <h3 class="text-[19px] font-semibold text-brand-purple tracking-[-0.5px]">
                            Simpan perubahan
                        </h3>
                        <p class="text-[13px] text-brand-dark leading-[1.55]">
                            Pengaturan berlaku setelah disimpan. Anggota menerima notifikasi umum jika ada perubahan agenda.
                        </p>

                        <div class="flex flex-wrap gap-2.5 pt-1">
                            <button type="submit" class="w-full h-[42px] bg-brand-purple text-white text-[13px] font-semibold rounded-[10px] hover:opacity-90 transition-opacity flex items-center justify-center">
                                Simpan komunitas
                            </button>
                        </div>
                        <div>
                        <a href="{{ route('adminkomunitas.index') }}" class="w-full h-[36px] text-brand-muted text-[13px] hover:text-brand-dark flex items-center justify-center">
                                Batalkan
                        </a>
                        </div>
                    </div>

                </div>

            </div>

            <!-- Panel Bawah: Aturan Ruang Wajib -->
            <div class="bg-white border border-brand-border rounded-[20px] p-6 shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">
                <h3 class="text-[19px] font-semibold text-brand-purple tracking-[-0.5px]">
                    Aturan ruang · wajib
                </h3>

                <div class="flex flex-col gap-2">
                    <label class="text-[13px] font-semibold text-brand-dark">Aturan komunitas</label>
                    <div class="bg-white border border-brand-border rounded-[8px] p-3.5 text-[13px] text-brand-dark leading-[1.55] flex flex-col gap-1">
                        <p>1. Jaga kerahasiaan dan gunakan alias.</p>
                        <p>2. Berbagi sesuai kenyamanan, tanpa tekanan untuk bercerita.</p>
                        <p>3. Hindari penilaian, promosi, dan penyebaran kontak.</p>
                        <p>4. Laporkan konten yang mengganggu melalui platform.</p>
                        <p>5. Komunitas bukan layanan darurat atau terapi individual.</p>
                    </div>
                </div>

                <label class="flex items-start gap-2.5 cursor-pointer pt-1">
                    <input type="checkbox" id="checkDisclaimer" required class="custom-checkbox mt-0.5" checked>
                    <span class="text-[13px] text-brand-dark leading-[1.55]">
                        Saya memastikan deskripsi, agenda, dan aturan tidak memuat data sensitif.
                    </span>
                </label>
            </div>

        </form>
@endsection
@push('styles')
<style type="text/tailwindcss">
    .input-control {
        @apply bg-white border border-brand-border rounded-[10px] px-3.5 py-2.5 text-[14px] text-brand-dark
               placeholder:text-brand-muted focus:outline-none focus:border-brand-purple focus:ring-2 focus:ring-brand-purpleLight;
    }
    .custom-checkbox {
        @apply w-4 h-4 cursor-pointer accent-[#493653];
    }
</style>
@endpush
