@extends('layouts.admin')

@section('title', 'Daftar Kehadiran')

@section('content')
<div class="verifikasi-page kehadiran-page px-9 py-8 space-y-6">

    {{-- =====================================================
         HEADER
    ====================================================== --}}
    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">

        <div>
            <div class="flex items-center gap-2 text-xs text-brand-muted mb-2">
                <a href="{{ route('admin.verifikasi-peserta.index') }}"
                   class="hover:text-brand-purple">
                    Manajemen program
                </a>

                <span>/</span>

                <span class="text-brand-purple font-medium">
                    Kehadiran
                </span>
            </div>

            <h1 class="text-2xl font-bold text-brand-dark">
                Daftar Kehadiran
            </h1>

            <p class="text-sm text-brand-muted mt-1">
                Kelola dan catat kehadiran peserta program pemberdayaan.
            </p>
        </div>

        <a href="{{ route('admin.verifikasi-peserta.index', ['id_program' => request('id_program')]) }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-brand-border bg-white text-sm font-semibold text-brand-purple hover:bg-brand-purpleLight transition">
            ← Daftar Peserta
        </a>

    </div>


    {{-- =====================================================
         FILTER PROGRAM
    ====================================================== --}}
    <section class="bg-white border border-brand-border rounded-2xl p-5">

        <div class="flex items-center gap-2 mb-4">

            <div class="w-9 h-9 rounded-xl bg-brand-purpleLight flex items-center justify-center text-brand-purple">
                ▤
            </div>

            <div>
                <h2 class="font-semibold text-sm text-brand-dark">
                    Pilih Program
                </h2>

                <p class="text-xs text-brand-muted">
                    Pilih program untuk melihat daftar kehadiran peserta.
                </p>
            </div>

        </div>

        <form action="{{ route('admin.verifikasi-peserta.kehadiran') }}"
              method="GET">

            <div class="flex flex-col sm:flex-row gap-3">

                <select name="id_program"
                        class="kehadiran-select flex-1 px-4 py-3 text-sm">

                    <option value="">
                        Pilih program pemberdayaan
                    </option>

                    @foreach($programs as $item)

                        <option value="{{ $item->id_program }}"
                            {{ (string) request('id_program') === (string) $item->id_program ? 'selected' : '' }}>
                            {{ $item->nama_program }}
                        </option>

                    @endforeach

                </select>

                <button type="submit"
                        class="px-5 py-3 rounded-xl bg-brand-purple text-white text-sm font-semibold hover:opacity-90 transition">
                    Tampilkan
                </button>

            </div>

        </form>

    </section>


    {{-- =====================================================
         KETIKA PROGRAM DIPILIH
    ====================================================== --}}
    @if($program)

        {{-- Informasi program --}}
        <section class="bg-white border border-brand-border rounded-2xl p-5">

            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

                <div>
                    <span class="text-[11px] uppercase tracking-wider font-semibold text-brand-muted">
                        Program terpilih
                    </span>

                    <h2 class="text-lg font-bold text-brand-dark mt-1">
                        {{ $program->nama_program }}
                    </h2>

                    <p class="text-xs text-brand-muted mt-1">
                        {{ $program->kode_program ?? 'Program pemberdayaan' }}
                    </p>
                </div>

                <span class="px-3 py-2 rounded-lg bg-brand-purpleLight text-brand-purple text-xs font-semibold">
                    Kapasitas: {{ $program->kapasitas }} peserta
                </span>

            </div>

        </section>


        {{-- =================================================
             STATISTIK KEHADIRAN
        ================================================== --}}
        <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

            <div class="bg-white border border-brand-border rounded-2xl p-5">

                <p class="text-xs text-brand-muted">
                    Peserta diterima
                </p>

                <p class="text-2xl font-bold text-brand-dark mt-3">
                    {{ $totalDiterima }}
                </p>

                <p class="text-xs text-brand-muted mt-1">
                    Total peserta terverifikasi
                </p>

            </div>


            <div class="bg-white border border-brand-border rounded-2xl p-5">

                <p class="text-xs text-brand-muted">
                    Hadir
                </p>

                <p class="text-2xl font-bold text-brand-green mt-3">
                    {{ $totalHadir }}
                </p>

                <p class="text-xs text-brand-muted mt-1">
                    Peserta yang hadir
                </p>

            </div>


            <div class="bg-white border border-brand-border rounded-2xl p-5">

                <p class="text-xs text-brand-muted">
                    Tidak hadir
                </p>

                <p class="text-2xl font-bold text-red-600 mt-3">
                    {{ $totalTidakHadir }}
                </p>

                <p class="text-xs text-brand-muted mt-1">
                    Peserta yang tidak hadir
                </p>

            </div>


            <div class="bg-white border border-brand-border rounded-2xl p-5">

                <p class="text-xs text-brand-muted">
                    Belum dicatat
                </p>

                <p class="text-2xl font-bold text-amber-700 mt-3">
                    {{ $totalBelumDicatat }}
                </p>

                <p class="text-xs text-brand-muted mt-1">
                    Menunggu pencatatan kehadiran
                </p>

            </div>

        </section>

        {{-- Navigasi kembali ke halaman utama kehadiran --}}
        <div class="px-5 py-4 border-b border-brand-border bg-white">
            <a href="{{ route('admin.verifikasi-peserta.kehadiran') }}"
                 class="inline-flex items-center gap-2 text-sm font-semibold text-brand-purple hover:text-brand-dark transition">

                 <span class="text-lg">←</span>
                    Kembali ke Daftar Kehadiran

            </a>
        </div>

        {{-- =================================================
             TABEL KEHADIRAN PESERTA
        ================================================== --}}
        <section class="bg-white border border-brand-border rounded-2xl overflow-hidden">

            {{-- Header tabel dan filter --}}
            <div class="p-5 border-b border-brand-border">

                <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-4">

                    <div>
                        <h2 class="font-bold text-base text-brand-dark">
                            Data Kehadiran Peserta
                        </h2>

                        <p class="text-xs text-brand-muted mt-1">
                            Hanya peserta yang sudah diterima yang ditampilkan.
                        </p>
                    </div>


                    {{-- Pencarian dan filter kehadiran --}}
                    <form action="{{ route('admin.verifikasi-peserta.kehadiran') }}"
                          method="GET"
                          class="flex flex-col sm:flex-row gap-2">

                        <input type="hidden"
                               name="id_program"
                               value="{{ $program->id_program }}">

                        <input type="text"
                               name="q"
                               value="{{ request('q') }}"
                               placeholder="Cari nama atau ID peserta..."
                               class="kehadiran-input w-full sm:w-56 px-4 py-2.5 text-xs">

                        <select name="kehadiran"
                                class="kehadiran-select px-3 py-2.5 text-xs">

                            <option value="all">
                                Semua kehadiran
                            </option>

                            <option value="belum"
                                {{ request('kehadiran') === 'belum' ? 'selected' : '' }}>
                                Belum dicatat
                            </option>

                            <option value="hadir"
                                {{ request('kehadiran') === 'hadir' ? 'selected' : '' }}>
                                Hadir
                            </option>

                            <option value="tidak_hadir"
                                {{ request('kehadiran') === 'tidak_hadir' ? 'selected' : '' }}>
                                Tidak hadir
                            </option>

                        </select>

                        <button type="submit"
                                class="px-4 py-2.5 rounded-xl bg-brand-purple text-white text-xs font-semibold hover:opacity-90">
                            Cari
                        </button>

                    </form>

                </div>

            </div>

            {{-- Isi tabel --}}
            <div class="overflow-x-auto">

                <table class="w-full text-left">

                    <thead class="bg-white">

                        <tr class="border-b border-brand-border">

                            <th class="px-5 py-4 text-[11px] font-semibold text-brand-muted uppercase tracking-wider">
                                Peserta
                            </th>

                            <th class="px-4 py-4 text-[11px] font-semibold text-brand-muted uppercase tracking-wider">
                                ID Pendaftaran
                            </th>

                            <th class="px-4 py-4 text-[11px] font-semibold text-brand-muted uppercase tracking-wider">
                                Tanggal Daftar
                            </th>

                            <th class="px-4 py-4 text-[11px] font-semibold text-brand-muted uppercase tracking-wider">
                                Status Kehadiran
                            </th>

                            <th class="px-5 py-4 text-[11px] font-semibold text-brand-muted uppercase tracking-wider text-right">
                                Aksi
                            </th>

                        </tr>

                    </thead>


                    <tbody class="divide-y divide-brand-border">

                        @forelse($peserta as $item)

                            <tr class="hover:bg-brand-bg/60 transition-colors">

                                {{-- Informasi peserta --}}
                                <td class="px-5 py-4">

                                    <div class="flex items-center gap-3">

                                        <div class="w-9 h-9 rounded-full bg-brand-purpleLight text-brand-purple flex items-center justify-center text-xs font-bold shrink-0">
                                            {{ strtoupper(substr($item->alias_peserta ?: ($item->pengguna->nama_pengguna ?? 'P'), 0, 1)) }}
                                        </div>

                                        <div class="min-w-0">

                                            <p class="text-xs font-semibold text-brand-dark">
                                                {{ $item->alias_peserta ?: ($item->pengguna->nama_pengguna ?? 'Nama tidak tersedia') }}
                                            </p>

                                            <p class="text-[11px] text-brand-muted mt-1">
                                                {{ $item->pengguna->email ?? 'Email tidak tersedia' }}
                                            </p>

                                        </div>

                                    </div>

                                </td>


                                {{-- ID pendaftaran --}}
                                <td class="px-4 py-4">

                                    <span class="text-xs font-medium text-brand-dark">
                                        #{{ $item->id_pendaftaran }}
                                    </span>

                                </td>


                                {{-- Tanggal daftar --}}
                                <td class="px-4 py-4">

                                    <span class="text-xs text-brand-muted">
                                        {{ $item->tanggal_daftar ? \Carbon\Carbon::parse($item->tanggal_daftar)->translatedFormat('d M Y') : '-' }}
                                    </span>

                                </td>


                                {{-- Status kehadiran --}}
                                <td class="px-4 py-4">

                                    @if($item->status_kehadiran === 'hadir')

                                        <span class="inline-flex px-2.5 py-1 rounded-full status-hadir text-[10px] font-semibold">
                                            Hadir
                                        </span>

                                    @elseif($item->status_kehadiran === 'tidak_hadir')

                                        <span class="inline-flex px-2.5 py-1 rounded-full status-tidak-hadir text-[10px] font-semibold">
                                            Tidak hadir
                                        </span>

                                    @else

                                        <span class="inline-flex px-2.5 py-1 rounded-full status-belum text-[10px] font-semibold">
                                            Belum dicatat
                                        </span>

                                    @endif

                                </td>


                                {{-- Form pembaruan kehadiran --}}
                                <td class="px-5 py-4">

                                    <form action="{{ route('admin.verifikasi-peserta.updateKehadiran', $item->id_pendaftaran) }}"
                                          method="POST"
                                          class="form-kehadiran flex flex-col sm:flex-row justify-end gap-2">

                                        @csrf
                                        @method('PATCH')

                                        <select name="status_kehadiran"
                                                class="kehadiran-select px-3 py-2 text-xs">

                                            <option value="belum"
                                                {{ $item->status_kehadiran === 'belum' ? 'selected' : '' }}>
                                                Belum dicatat
                                            </option>

                                            <option value="hadir"
                                                {{ $item->status_kehadiran === 'hadir' ? 'selected' : '' }}>
                                                Hadir
                                            </option>

                                            <option value="tidak_hadir"
                                                {{ $item->status_kehadiran === 'tidak_hadir' ? 'selected' : '' }}>
                                                Tidak hadir
                                            </option>

                                        </select>

                                        <button type="submit"
                                                class="kehadiran-save-button">
                                            Simpan
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5" class="px-5 py-14 text-center">

                                    <div class="flex flex-col items-center">

                                        <div class="w-12 h-12 rounded-full bg-brand-purpleLight flex items-center justify-center text-brand-purple text-xl mb-3">
                                            ▤
                                        </div>

                                        <p class="text-sm font-semibold text-brand-dark">
                                            Belum ada peserta diterima
                                        </p>

                                        <p class="text-xs text-brand-muted mt-1">
                                            Belum ada peserta yang memenuhi kriteria pencarian atau filter kehadiran.
                                        </p>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- Pagination --}}
            @if($peserta->hasPages())

                <div class="px-5 py-4 border-t border-brand-border">
                    {{ $peserta->links() }}
                </div>

            @endif


            {{-- Informasi jumlah data --}}
            <div class="px-5 py-3 border-t border-brand-border">

                <p class="text-[11px] text-brand-muted">

                    Menampilkan

                    <span class="font-semibold text-brand-dark">
                        {{ $peserta->count() }}
                    </span>

                    data pada halaman ini.

                    Total peserta:
                    {{ $peserta->total() }}.

                </p>

            </div>

        </section>


    @else

        {{-- =================================================
             DAFTAR PROGRAM KETIKA BELUM DIPILIH
        ================================================== --}}
        <section class="space-y-5">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">

                <div>
                    <h2 class="text-lg font-bold text-brand-dark">
                        Daftar Program Pemberdayaan
                    </h2>

                    <p class="text-xs text-brand-muted mt-1">
                        Pilih program untuk mengelola kehadiran pesertanya.
                    </p>
                </div>

                <span class="text-xs font-semibold text-brand-purple">
                    {{ $programs->count() }} Program
                </span>

            </div>


            @if($programs->isNotEmpty())

                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 items-stretch">

                    @foreach($programs as $item)

                        {{-- Kartu program --}}
                        <div class="kehadiran-program-card">

                            {{-- Ikon program --}}
                            <div class="kehadiran-program-icon">
                                ▤
                            </div>


                            {{-- Nama program --}}
                            <h3 class="kehadiran-program-title">
                                {{ $item->nama_program }}
                            </h3>


                            {{-- Kode program --}}
                            <p class="kehadiran-program-code">
                                {{ $item->kode_program ?? 'Program pemberdayaan' }}
                            </p>


                            {{-- Informasi program --}}
                            <div class="kehadiran-program-info">

                                <div class="kehadiran-info-row">

                                    <span class="kehadiran-info-label">
                                        Kapasitas
                                    </span>

                                    <span class="kehadiran-info-value">
                                        {{ $item->kapasitas }} peserta
                                    </span>

                                </div>


                                <div class="kehadiran-info-row">

                                    <span class="kehadiran-info-label">
                                        Peserta diterima
                                    </span>

                                    <span class="kehadiran-info-value text-brand-green">
                                        {{ $item->total_diterima }}
                                    </span>

                                </div>


                                <div class="kehadiran-info-row">

                                    <span class="kehadiran-info-label">
                                        Sudah hadir
                                    </span>

                                    <span class="kehadiran-info-value text-brand-green">
                                        {{ $item->total_hadir }}
                                    </span>

                                </div>


                                <div class="kehadiran-info-row">

                                    <span class="kehadiran-info-label">
                                        Belum dicatat
                                    </span>

                                    <span class="kehadiran-info-value text-amber-700">
                                        {{ max(0, $item->total_diterima - $item->total_hadir - $item->total_tidak_hadir) }}
                                    </span>

                                </div>

                            </div>


                            {{-- Tombol kelola kehadiran --}}
                            <a href="{{ route('admin.verifikasi-peserta.kehadiran', ['id_program' => $item->id_program]) }}"
                               class="kehadiran-action">

                                Kelola Kehadiran
                                <span>→</span>

                            </a>

                        </div>

                    @endforeach

                </div>

            @else

                {{-- Kondisi belum ada program --}}
                <div class="bg-white border border-brand-border rounded-2xl p-12 text-center">

                    <div class="w-14 h-14 mx-auto rounded-2xl bg-brand-purpleLight text-brand-purple flex items-center justify-center text-2xl mb-4">
                        ▤
                    </div>

                    <h3 class="text-base font-bold text-brand-dark">
                        Belum Ada Program
                    </h3>

                    <p class="text-sm text-brand-muted mt-2">
                        Program pemberdayaan belum tersedia.
                    </p>

                </div>

            @endif

        </section>

    @endif

</div>
@endsection
