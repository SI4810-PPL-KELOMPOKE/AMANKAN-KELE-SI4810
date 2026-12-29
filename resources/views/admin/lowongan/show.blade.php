@extends('layouts.admin')

@section('title', 'Detail Lowongan - ' . $lowongan->kode_lowongan)

@section('content')
<div class="p-9 flex flex-col gap-5">
    <!-- Breadcrumb & Header -->
    <div class="flex flex-col gap-1.5">
        <span class="text-[12px] text-brand-muted">Admin / Lowongan / Detail lowongan</span>
        <h1 class="text-[30px] font-semibold text-brand-purple tracking-[-0.6px] leading-tight">Detail lowongan</h1>
        <p class="text-[14px] text-brand-muted">
            {{ $lowongan->kode_lowongan }} · {{ $lowongan->judul_lowongan }} · {{ $lowongan->nama_perusahaan }}
        </p>
    </div>

    <!-- Bar Kembali -->
    <a href="{{ route('admin.lowongan.index') }}"
       class="bg-white border border-brand-border rounded-[14px] px-4 py-3 text-[13px] font-semibold text-brand-dark hover:bg-brand-bg transition-colors">
        ← Dashboard lowongan
    </a>

    <!-- Banner Status -->
    <div class="rounded-[18px] px-6 py-5 {{ $lowongan->status_key === 'aktif' ? 'bg-brand-greenLight' : ($lowongan->status_key === 'ditutup' ? 'bg-brand-purpleSoft' : 'bg-brand-purpleLight') }}">
        <p class="text-[15px] font-semibold text-brand-dark mb-1">
            @if($lowongan->status_key === 'aktif')
                Aktif · Terlihat oleh pengguna
            @elseif($lowongan->status_key === 'draf')
                Draf · Belum terlihat oleh pengguna
            @else
                Ditutup · Tidak menerima lamaran
            @endif
        </p>
        <p class="text-[12.5px] text-brand-muted">
            {{ $lowongan->pendaftaran_count }} pelamar · Batas {{ $lowongan->batas_pendaftaran_label }}
        </p>
    </div>

    <!-- 2 Kolom Detail -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-start">
        <div class="lg:col-span-2 bg-white border border-brand-border rounded-[20px] p-6 shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-5">
            <div>
                <h2 class="text-[15px] font-semibold text-brand-dark mb-2">Deskripsi</h2>
                <p class="text-[13px] text-brand-muted leading-relaxed whitespace-pre-line">{{ $lowongan->deskripsi_inti }}</p>
            </div>

            <div>
                <h2 class="text-[15px] font-semibold text-brand-dark mb-2">Kualifikasi</h2>
                <p class="text-[13px] text-brand-muted leading-relaxed whitespace-pre-line">{{ $lowongan->persyaratan ?: '-' }}</p>
            </div>

            <div>
                <h2 class="text-[15px] font-semibold text-brand-dark mb-2">Benefit</h2>
                <p class="text-[13px] text-brand-muted leading-relaxed whitespace-pre-line">{{ $lowongan->benefit ?: '-' }}</p>
            </div>
        </div>

        <div class="bg-white border border-brand-border rounded-[20px] p-6 shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-2">
            <h2 class="text-[15px] font-semibold text-brand-dark">{{ $lowongan->nama_perusahaan }}</h2>
            <p class="text-[13px] text-brand-muted leading-relaxed">
                {{ $lowongan->kategori_pekerjaan }} · {{ $lowongan->lokasi_ringkas }}<br>
                {{ $lowongan->jenis_pekerjaan }}<br>
                {{ $lowongan->kontak_rekrutmen ?: 'Kontak belum dicantumkan' }}
            </p>
        </div>
    </div>

    <!-- 3 Tombol Aksi Bawah -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
        <a href="{{ route('admin.lowongan.edit', $lowongan->id_lowongan) }}"
           class="h-[44px] bg-white border border-brand-border text-brand-dark text-[13px] font-semibold rounded-[10px] hover:bg-brand-bg transition-colors flex items-center px-4">
            Edit lowongan
        </a>

        @if($lowongan->status_key === 'aktif')
            <form action="{{ route('admin.lowongan.close', $lowongan->id_lowongan) }}" method="POST">
                @csrf
                <button type="submit"
                        class="w-full h-[44px] bg-brand-purple text-white text-[13px] font-semibold rounded-[10px] hover:opacity-90 transition-opacity cursor-pointer text-left px-4">
                    Tutup lowongan
                </button>
            </form>
        @else
            <form action="{{ route('admin.lowongan.publish', $lowongan->id_lowongan) }}" method="POST">
                @csrf
                <button type="submit"
                        class="w-full h-[44px] bg-brand-purple text-white text-[13px] font-semibold rounded-[10px] hover:opacity-90 transition-opacity cursor-pointer text-left px-4">
                    Publikasikan
                </button>
            </form>
        @endif

        <a href="{{ route('admin.lowongan.confirmDelete', $lowongan->id_lowongan) }}"
           class="h-[44px] bg-white border border-brand-border text-brand-dark text-[13px] font-semibold rounded-[10px] hover:bg-brand-bg transition-colors flex items-center px-4">
            {{ $lowongan->is_draf ? 'Hapus draf' : 'Hapus lowongan' }}
        </a>
    </div>
</div>
@endsection
