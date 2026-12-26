@extends('layouts.admin')

@section('title', 'Hapus Lowongan - ' . $lowongan->kode_lowongan)

@section('content')
@php
    $noun = $lowongan->is_draf ? 'draf' : 'lowongan';
@endphp
<div class="p-9 flex flex-col gap-5">
    <!-- Breadcrumb & Header -->
    <div class="flex flex-col gap-1.5">
        <span class="text-[12px] text-brand-muted">Admin / Lowongan / Hapus lowongan</span>
        <h1 class="text-[30px] font-semibold text-brand-purple tracking-[-0.6px] leading-tight">Hapus lowongan</h1>
        <p class="text-[14px] text-brand-muted">
            {{ $lowongan->kode_lowongan }} · {{ $lowongan->judul_lowongan }} · {{ $lowongan->nama_perusahaan }}
        </p>
    </div>

    <!-- Bar Kembali -->
    <a href="{{ route('admin.lowongan.index') }}"
       class="bg-white border border-brand-border rounded-[14px] px-4 py-3 text-[13px] font-semibold text-brand-dark hover:bg-brand-bg transition-colors">
        ← Dashboard lowongan
    </a>

    <!-- Kartu Konfirmasi Hapus -->
    <div class="bg-brand-purpleSoft border border-[#eed8dc] rounded-[20px] p-6 flex flex-col gap-4">
        <h2 class="text-[18px] font-semibold text-brand-dark">
            Hapus {{ $noun }} {{ $lowongan->kode_lowongan }}?
        </h2>

        <p class="text-[13px] font-semibold text-brand-dark">
            {{ $lowongan->judul_lowongan }} · {{ $lowongan->nama_perusahaan }}
        </p>

        @if($lowongan->pendaftaran_count > 0)
            <p class="text-[13px] text-[#9b4658] leading-relaxed">
                Lowongan ini sudah memiliki {{ $lowongan->pendaftaran_count }} pelamar sehingga tidak dapat dihapus. Silakan tutup lowongan melalui halaman detail agar tidak lagi menerima lamaran baru.
            </p>
        @else
            <p class="text-[13px] text-brand-muted leading-relaxed">
                {{ $lowongan->is_draf ? 'Draf belum dipublikasikan dan tidak memiliki pelamar.' : 'Lowongan ini tidak memiliki pelamar.' }} Penghapusan bersifat permanen. Lowongan dengan pelamar sebaiknya ditutup, bukan dihapus.
            </p>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 pt-1">
            @if($lowongan->pendaftaran_count > 0)
                <form action="{{ route('admin.lowongan.close', $lowongan->id_lowongan) }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="w-full h-[42px] bg-brand-purple text-white text-[13px] font-semibold rounded-[10px] hover:opacity-90 transition-opacity cursor-pointer text-left px-4">
                        Tutup lowongan saja
                    </button>
                </form>
            @else
                <form action="{{ route('admin.lowongan.destroy', $lowongan->id_lowongan) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="w-full h-[42px] bg-brand-purple text-white text-[13px] font-semibold rounded-[10px] hover:opacity-90 transition-opacity cursor-pointer text-left px-4">
                        Ya, hapus {{ $noun }}
                    </button>
                </form>
            @endif

            <a href="{{ route('admin.lowongan.show', $lowongan->id_lowongan) }}"
               class="h-[42px] bg-white border border-brand-border text-brand-dark text-[13px] font-semibold rounded-[10px] hover:bg-brand-bg transition-colors flex items-center px-4">
                Batal, simpan {{ $noun }}
            </a>
        </div>
    </div>
</div>
@endsection
