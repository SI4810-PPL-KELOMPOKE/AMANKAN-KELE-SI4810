@extends('layouts.admin')

@section('title', 'Detail Peserta')

@section('content')
<div class="verifikasi-page px-9 py-8 space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <a href="{{ route('admin.verifikasi-peserta.index', ['id_program' => $program->id_program]) }}"
               class="text-xs text-brand-muted hover:text-brand-purple">
                ← Kembali ke daftar peserta
            </a>

            <h1 class="text-2xl font-bold text-brand-dark mt-3">
                Detail Peserta
            </h1>

            <p class="text-sm text-brand-muted mt-1">
                Periksa informasi pendaftaran sebelum memberikan keputusan.
            </p>
        </div>

        <span class="px-4 py-2 rounded-full text-xs font-semibold
            {{ $pendaftaran->status_pendaftaran === 'diterima'
                ? 'bg-green-100 text-green-700'
                : ($pendaftaran->status_pendaftaran === 'ditolak'
                    ? 'bg-red-100 text-red-700'
                    : 'bg-yellow-100 text-yellow-700') }}">
            {{ ucfirst($pendaftaran->status_pendaftaran) }}
        </span>
    </div>

    {{-- Informasi program --}}
    <section class="bg-white border border-brand-border rounded-2xl p-6">
        <h2 class="font-bold text-base text-brand-dark mb-4">
            Informasi Program
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <p class="text-xs text-brand-muted">Nama Program</p>
                <p class="text-sm font-semibold text-brand-dark mt-1">
                    {{ $program->nama_program }}
                </p>
            </div>

            <div>
                <p class="text-xs text-brand-muted">Kapasitas Program</p>
                <p class="text-sm font-semibold text-brand-dark mt-1">
                    {{ $program->kapasitas }} peserta
                </p>
            </div>

            <div>
                <p class="text-xs text-brand-muted">Peserta Diterima</p>
                <p class="text-sm font-semibold text-brand-dark mt-1">
                    {{ $totalDiterima }} peserta
                </p>
            </div>

            <div>
                <p class="text-xs text-brand-muted">Peserta Menunggu</p>
                <p class="text-sm font-semibold text-brand-dark mt-1">
                    {{ $totalMenunggu }} peserta
                </p>
            </div>

            <div>
                <p class="text-xs text-brand-muted">Sisa Kuota</p>
                <p class="text-sm font-semibold text-brand-dark mt-1">
                    {{ $sisaKuota }} peserta
                </p>
            </div>
        </div>
    </section>

    {{-- Informasi peserta --}}
    <section class="bg-white border border-brand-border rounded-2xl p-6">
        <h2 class="font-bold text-base text-brand-dark mb-5">
            Informasi Pendaftar
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div>
                <p class="text-xs text-brand-muted">ID Pendaftaran</p>
                <p class="text-sm font-semibold text-brand-dark mt-1">
                    #{{ $pendaftaran->id_pendaftaran }}
                </p>
            </div>

            <div>
                <p class="text-xs text-brand-muted">Nama Pengguna</p>
                <p class="text-sm font-semibold text-brand-dark mt-1">
                    {{ $pendaftaran->pengguna->nama_pengguna ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-brand-muted">Alias Peserta</p>
                <p class="text-sm font-semibold text-brand-dark mt-1">
                    {{ $pendaftaran->alias_peserta ?: '-' }}
                </p>
            </div>

            <div>
                <p class="text-xs text-brand-muted">Wilayah Domisili</p>
                <p class="text-sm font-semibold text-brand-dark mt-1">
                    {{ $pendaftaran->wilayah_domisili }}
                </p>
            </div>

            <div>
                <p class="text-xs text-brand-muted">Tanggal Pendaftaran</p>
                <p class="text-sm font-semibold text-brand-dark mt-1">
                    {{ \Carbon\Carbon::parse($pendaftaran->tanggal_daftar)->format('d F Y, H:i') }}
                </p>
            </div>

            <div>
                <p class="text-xs text-brand-muted">Persetujuan Aturan</p>
                <p class="text-sm font-semibold text-brand-dark mt-1">
                    {{ $pendaftaran->persetujuan_aturan ? 'Disetujui' : 'Belum disetujui' }}
                </p>
            </div>

        </div>

        <div class="mt-5 pt-5 border-t border-brand-border">
            <p class="text-xs text-brand-muted">Motivasi Mengikuti Program</p>

            <p class="text-sm text-brand-dark mt-2 leading-relaxed">
                {{ $pendaftaran->motivasi ?: 'Tidak ada motivasi yang dicantumkan.' }}
            </p>
        </div>
    </section>

    {{-- Keputusan verifikasi --}}
    <section class="bg-white border border-brand-border rounded-2xl p-6">
        <h2 class="font-bold text-base text-brand-dark">
            Keputusan Verifikasi
        </h2>

        <p class="text-xs text-brand-muted mt-1 mb-5">
            Tentukan hasil verifikasi berdasarkan informasi pendaftaran peserta.
        </p>

        @if ($pendaftaran->status_pendaftaran === 'menunggu')

            <form action="{{ route('admin.verifikasi-peserta.updateStatus', $pendaftaran->id_pendaftaran) }}"
                  method="POST"
                  id="formKeputusanPeserta">

                @csrf
                @method('PATCH')

                <div class="flex flex-col sm:flex-row gap-3">
                    <button type="submit"
                            name="status_pendaftaran"
                            value="diterima"
                            class="flex-1 px-5 py-3 rounded-xl bg-brand-green text-white text-sm font-semibold hover:opacity-90 transition"
                            onclick="return confirm('Apakah kamu yakin ingin menerima peserta ini?')">
                        Terima Peserta
                    </button>

                    <button type="submit"
                            name="status_pendaftaran"
                            value="ditolak"
                            class="flex-1 px-5 py-3 rounded-xl border border-red-200 bg-white text-red-600 text-sm font-semibold hover:bg-red-50 transition"
                            onclick="return confirm('Apakah kamu yakin ingin menolak pendaftaran ini?')">
                        Tolak Peserta
                    </button>
                </div>
            </form>

        @else

            <div class="rounded-xl bg-gray-50 border border-brand-border p-4">
                <p class="text-sm font-semibold text-brand-dark">
                    Pendaftaran sudah diproses.
                </p>

                <p class="text-xs text-brand-muted mt-1">
                    Status saat ini:
                    {{ ucfirst($pendaftaran->status_pendaftaran) }}.
                    Keputusan tidak dapat diubah melalui halaman ini.
                </p>
            </div>

        @endif
    </section>

</div>
@endsection
