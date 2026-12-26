@extends('layouts.admin')

@section('title', $lowongan ? 'Pelamar ' . $lowongan->kode_lowongan : 'Pelamar & Seleksi')

@section('content')
<div class="p-9 flex flex-col gap-5">
    <div class="flex flex-col gap-1.5">
        <span class="text-[12px] text-brand-muted">Admin / Lowongan / Pelamar &amp; seleksi</span>
        <h1 class="text-[30px] font-semibold text-brand-purple tracking-[-0.6px] leading-tight">
            {{ $lowongan ? 'Pelamar ' . $lowongan->kode_lowongan : 'Pelamar & seleksi' }}
        </h1>
        <p class="text-[14px] text-brand-muted">
            {{ $lowongan ? ($lowongan->judul_lowongan . ' · ' . $lowongan->nama_perusahaan) : 'Daftar lamaran kerja masuk dari seluruh lowongan.' }}
        </p>
    </div>

    <a href="{{ route('admin.lowongan.index') }}"
       class="bg-white border border-brand-border rounded-[14px] px-4 py-3 text-[13px] font-semibold text-brand-dark hover:bg-brand-bg transition-colors">
        ← Dashboard lowongan
    </a>

    <div class="bg-white border border-brand-border rounded-[20px] p-6 shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-[18px] font-semibold text-brand-purple">Daftar pelamar</h2>

            <form method="GET"
                  action="{{ $lowongan ? route('admin.lowongan.pelamar', $lowongan->id_lowongan) : route('admin.lowongan.pelamar.semua') }}"
                  class="flex items-center gap-2.5">
                <select name="status" onchange="this.form.submit()"
                        class="h-[38px] bg-white border border-brand-border rounded-[10px] px-3 text-[13px] text-brand-dark cursor-pointer">
                    <option value="">Semua status</option>
                    @foreach($statusOptions as $key => $label)
                        <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @if(request('status'))
                    <a href="{{ $lowongan ? route('admin.lowongan.pelamar', $lowongan->id_lowongan) : route('admin.lowongan.pelamar.semua') }}"
                       class="text-[12px] text-brand-purple hover:underline">Reset</a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] border-collapse text-left">
                <thead>
                    <tr class="bg-brand-purpleLight text-[12px] font-semibold text-brand-dark">
                        <th class="px-4 py-3 rounded-l-[10px]">Lamaran / tanggal</th>
                        <th class="px-4 py-3">Pelamar / posisi</th>
                        <th class="px-4 py-3">Ringkasan</th>
                        <th class="px-4 py-3">CV</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 rounded-r-[10px]">Keputusan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lamarans as $lamaran)
                        <tr class="border-b border-brand-border/60">
                            <td class="px-4 py-4 align-top whitespace-nowrap">
                                <span class="text-[13px] font-semibold text-brand-dark block">{{ $lamaran->kode_lamaran }}</span>
                                <span class="text-[12px] text-brand-muted">{{ $lamaran->tanggal_daftar_label }}</span>
                            </td>
                            <td class="px-4 py-4 align-top">
                                <span class="text-[13px] font-semibold text-brand-dark block">{{ $lamaran->pengguna->nama_pengguna ?? 'Pengguna' }}</span>
                                <span class="text-[12px] text-brand-muted">
                                    {{ $lamaran->lowongan->judul_lowongan ?? '-' }}
                                </span>
                            </td>
                            <td class="px-4 py-4 align-top text-[12.5px] text-brand-dark max-w-[260px] whitespace-pre-line">
                                {{ \Illuminate\Support\Str::limit($lamaran->pengalaman_kerja, 160) }}
                            </td>
                            <td class="px-4 py-4 align-top whitespace-nowrap">
                                <a href="{{ route('admin.lowongan.lihatCv', $lamaran->id_lamaran) }}"
                                   target="_blank"
                                   class="inline-flex items-center px-3 py-1.5 rounded-[8px] border border-brand-border text-[12px] font-semibold text-brand-purple hover:bg-brand-purpleLight transition-colors">
                                    Lihat PDF
                                </a>
                            </td>
                            <td class="px-4 py-4 align-top whitespace-nowrap text-[12.5px] font-medium text-brand-dark">
                                {{ $lamaran->status_label }}
                            </td>
                            <td class="px-4 py-4 align-top whitespace-nowrap">
                                <form action="{{ route('admin.lowongan.updateStatusLamaran', $lamaran->id_lamaran) }}" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status_lamaran"
                                            class="h-[34px] bg-white border border-brand-border rounded-[8px] px-2.5 text-[12px] text-brand-dark cursor-pointer">
                                        @foreach($statusOptions as $key => $label)
                                            <option value="{{ $key }}" {{ $lamaran->status_lamaran === $key ? 'selected' : '' }}>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit"
                                            class="h-[34px] px-3 rounded-[8px] bg-brand-purple text-white text-[12px] font-semibold hover:opacity-90 transition-opacity cursor-pointer">
                                        Simpan
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center text-brand-muted text-[13px]">
                                Belum ada pelamar yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($lamarans->hasPages())
            <div class="pt-2">{{ $lamarans->links() }}</div>
        @endif
    </div>
</div>
@endsection
