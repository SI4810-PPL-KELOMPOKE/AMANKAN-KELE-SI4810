@extends('layouts.admin')

@section('title', 'Daftar Peserta')

@section('content')
<div class="verifikasi-page px-9 py-8 space-y-6">
    {{-- Header halaman --}}
    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-brand-muted mb-2">
                <span>Manajemen program</span>
                <span>/</span>
                <span class="text-brand-purple font-medium">Peserta</span>
            </div>

            <h1 class="text-2xl font-bold text-brand-dark">
                Daftar Peserta
            </h1>

            <p class="text-sm text-brand-muted mt-1">
                Kelola pendaftaran dan verifikasi peserta program pemberdayaan.
            </p>
        </div>

        <a href="{{ route('admin.verifikasi-peserta.kehadiran', ['id_program' => request('id_program')]) }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-brand-border bg-white text-sm font-semibold text-brand-purple hover:bg-brand-purpleLight transition">
            <span>Daftar kehadiran</span>
            <span>→</span>
        </a>
    </div>

    {{-- Pilih program --}}
    <section class="bg-white border border-brand-border rounded-2xl p-5">
        <div class="flex items-center gap-2 mb-4">
            <div class="w-9 h-9 rounded-xl bg-brand-purpleLight flex items-center justify-center text-brand-purple">
                <span class="text-lg">▤</span>
            </div>
            <div>
                <h2 class="font-semibold text-sm text-brand-dark">Pilih Program</h2>
                <p class="text-xs text-brand-muted">Pilih program untuk melihat daftar pendaftarnya.</p>
            </div>
        </div>

        <form action="{{ route('admin.verifikasi-peserta.index') }}" method="GET">
            <div class="flex flex-col sm:flex-row gap-3">
                <select name="id_program"
                        class="flex-1 border border-brand-border rounded-xl px-4 py-3 text-sm text-brand-dark bg-white focus:outline-none focus:ring-2 focus:ring-brand-purple/20 focus:border-brand-purple"
                        onchange="this.form.submit()">
                    <option value="">Pilih program pemberdayaan</option>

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

                <div class="flex flex-wrap gap-2 text-xs">
                    <span class="px-3 py-2 rounded-lg bg-brand-purpleLight text-brand-purple font-semibold">
                        Kapasitas: {{ $program->kapasitas }} peserta
                    </span>
                    <span class="px-3 py-2 rounded-lg bg-brand-greenLight text-brand-green font-semibold">
                        Sisa kuota: {{ $sisaKuota }}
                    </span>
                </div>
            </div>
        </section>

        {{-- Statistik peserta --}}
        <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">

            <div class="bg-white border border-brand-border rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs text-brand-muted">Total pendaftaran</span>
                    <span class="w-9 h-9 rounded-xl bg-brand-purpleLight text-brand-purple flex items-center justify-center">▤</span>
                </div>
                <p class="text-2xl font-bold text-brand-dark mt-3">{{ $totalPendaftaran }}</p>
                <p class="text-xs text-brand-muted mt-1">Seluruh pendaftaran aktif</p>
            </div>

            <div class="bg-white border border-brand-border rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs text-brand-muted">Menunggu verifikasi</span>
                    <span class="w-9 h-9 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center">◷</span>
                </div>
                <p class="text-2xl font-bold text-amber-700 mt-3">{{ $totalMenunggu }}</p>
                <p class="text-xs text-brand-muted mt-1">Perlu ditinjau admin</p>
            </div>

            <div class="bg-white border border-brand-border rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs text-brand-muted">Diterima</span>
                    <span class="w-9 h-9 rounded-xl bg-brand-greenLight text-brand-green flex items-center justify-center">✓</span>
                </div>
                <p class="text-2xl font-bold text-brand-green mt-3">{{ $totalDiterima }}</p>
                <p class="text-xs text-brand-muted mt-1">Peserta terverifikasi</p>
            </div>

            <div class="bg-white border border-brand-border rounded-2xl p-5">
                <div class="flex items-center justify-between">
                    <span class="text-xs text-brand-muted">Ditolak</span>
                    <span class="w-9 h-9 rounded-xl bg-red-50 text-red-600 flex items-center justify-center">×</span>
                </div>
                <p class="text-2xl font-bold text-red-600 mt-3">{{ $totalDitolak }}</p>
                <p class="text-xs text-brand-muted mt-1">Pendaftaran tidak diterima</p>
            </div>

        </section>

        {{-- Navigasi kembali ke halaman utama daftar peserta --}}
        <div class="px-5 py-4 bg-white border border-brand-border rounded-xl">
            <a href="{{ route('admin.verifikasi-peserta.index') }}"
            class="inline-flex items-center gap-2 text-sm font-semibold text-brand-purple hover:text-brand-dark transition">

                <span class="text-lg">←</span>
                Kembali ke Daftar Peserta

            </a>
        </div>
        
        {{-- Tabel peserta --}}
        <section class="bg-white border border-brand-border rounded-2xl overflow-hidden">

            <div class="p-5 border-b border-brand-border">
                <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-4">
                    <div>
                        <h2 class="font-bold text-base text-brand-dark">Data Pendaftar</h2>
                        <p class="text-xs text-brand-muted mt-1">
                            Pilih peserta untuk melakukan verifikasi secara massal.
                        </p>
                    </div>

                    <form action="{{ route('admin.verifikasi-peserta.index') }}"
                          method="GET"
                          class="flex flex-col sm:flex-row gap-2">

                        <input type="hidden" name="id_program" value="{{ $program->id_program }}">

                        <input type="text"
                               name="q"
                               value="{{ request('q') }}"
                               placeholder="Cari nama atau ID peserta..."
                               class="w-full sm:w-64 px-4 py-2.5 border border-brand-border rounded-xl text-xs focus:outline-none focus:border-brand-purple">

                        <select name="status"
                                class="px-3 py-2.5 border border-brand-border rounded-xl text-xs bg-white focus:outline-none focus:border-brand-purple">
                            <option value="all">Semua status</option>
                            <option value="menunggu" {{ request('status') === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                            <option value="diterima" {{ request('status') === 'diterima' ? 'selected' : '' }}>Diterima</option>
                            <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                        </select>

                        <button type="submit"
                                class="px-4 py-2.5 rounded-xl bg-brand-purple text-white text-xs font-semibold hover:opacity-90">
                            Cari
                        </button>
                    </form>
                </div>
            </div>

            {{-- Aksi massal --}}
            <form action="{{ route('admin.verifikasi-peserta.updateStatusMassal') }}"
                  method="POST"
                  id="formVerifikasiMassal">
                @csrf
                @method('PATCH')

                <input type="hidden" name="id_program" value="{{ $program->id_program }}">

                <div class="px-5 py-3 bg-brand-bg/70 border-b border-brand-border flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div class="flex items-center gap-2">
                        <input type="checkbox"
                               id="pilihSemua"
                               class="w-4 h-4 rounded border-brand-border text-brand-purple focus:ring-brand-purple">

                        <label for="pilihSemua" class="text-xs text-brand-muted cursor-pointer">
                            Pilih semua peserta yang menunggu
                        </label>

                        <span id="jumlahTerpilih"
                              class="text-xs font-semibold text-brand-purple ml-1">
                            (0 dipilih)
                        </span>
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <button type="button"
                                data-status="diterima"
                                class="vp-verifikasi-button px-3 py-2 rounded-lg bg-brand-green text-white text-xs font-semibold hover:opacity-90 transition">
                            Terima peserta
                        </button>

                        <button type="button"
                                data-status="ditolak"
                                class="vp-verifikasi-button px-3 py-2 rounded-lg bg-white border border-red-200 text-red-600 text-xs font-semibold hover:bg-red-50 transition">
                            Tolak peserta
                        </button>
                    </div>
                </div>

                {{-- Tabel --}}
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-white">
                            <tr class="border-b border-brand-border">
                                <th class="px-5 py-4 w-12 text-center">
                                    <span class="sr-only">Pilih</span>
                                </th>
                                <th class="px-4 py-4 text-[11px] font-semibold text-brand-muted uppercase tracking-wider">Peserta</th>
                                <th class="px-4 py-4 text-[11px] font-semibold text-brand-muted uppercase tracking-wider">ID Pendaftaran</th>
                                <th class="px-4 py-4 text-[11px] font-semibold text-brand-muted uppercase tracking-wider">Tanggal Daftar</th>
                                <th class="px-4 py-4 text-[11px] font-semibold text-brand-muted uppercase tracking-wider">Status</th>
                                <th class="px-5 py-4 text-[11px] font-semibold text-brand-muted uppercase tracking-wider text-right">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-brand-border">

                            @forelse($peserta as $item)
                                <tr class="hover:bg-brand-bg/60 transition-colors">

                                    <td class="px-5 py-4 text-center">
                                        @if($item->status_pendaftaran === 'menunggu')
                                            <input type="checkbox"
                                                   name="ids[]"
                                                   value="{{ $item->id_pendaftaran }}"
                                                   class="pilihPeserta w-4 h-4 rounded border-brand-border text-brand-purple focus:ring-brand-purple">
                                        @else
                                            <span class="text-brand-border">—</span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-4">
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

                                    <td class="px-4 py-4">
                                        <span class="text-xs font-medium text-brand-dark">
                                            #{{ $item->id_pendaftaran }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-4">
                                        <span class="text-xs text-brand-muted">
                                            {{ $item->tanggal_daftar ? \Carbon\Carbon::parse($item->tanggal_daftar)->translatedFormat('d M Y') : '-' }}
                                        </span>
                                    </td>

                                    <td class="px-4 py-4">
                                        @if($item->status_pendaftaran === 'menunggu')
                                            <span class="inline-flex px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 text-[10px] font-semibold">
                                                Menunggu
                                            </span>
                                        @elseif($item->status_pendaftaran === 'diterima')
                                            <span class="inline-flex px-2.5 py-1 rounded-full bg-brand-greenLight text-brand-green text-[10px] font-semibold">
                                                Diterima
                                            </span>
                                        @elseif($item->status_pendaftaran === 'ditolak')
                                            <span class="inline-flex px-2.5 py-1 rounded-full bg-red-50 text-red-600 text-[10px] font-semibold">
                                                Ditolak
                                            </span>
                                        @else
                                            <span class="inline-flex px-2.5 py-1 rounded-full bg-gray-100 text-gray-600 text-[10px] font-semibold">
                                                {{ ucfirst($item->status_pendaftaran) }}
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-5 py-4 text-right">
                                        <a href="{{ route('admin.verifikasi-peserta.show', $item->id_pendaftaran) }}"
                                           class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-brand-border text-brand-purple text-[11px] font-semibold hover:bg-brand-purpleLight transition">
                                            Detail
                                            <span>→</span>
                                        </a>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="6" class="px-5 py-14 text-center">
                                        <div class="flex flex-col items-center">
                                            <div class="w-12 h-12 rounded-full bg-brand-purpleLight flex items-center justify-center text-brand-purple text-xl mb-3">
                                                ▤
                                            </div>
                                            <p class="text-sm font-semibold text-brand-dark">
                                                Belum ada data pendaftar
                                            </p>
                                            <p class="text-xs text-brand-muted mt-1">
                                                Data pendaftaran untuk program ini belum tersedia atau tidak sesuai pencarian.
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>
            </form>

            {{-- Pagination --}}
            @if(method_exists($peserta, 'links') && $peserta->hasPages())
                <div class="px-5 py-4 border-t border-brand-border">
                    {{ $peserta->links() }}
                </div>
            @endif

            <div class="px-5 py-3 border-t border-brand-border">
                <p class="text-[11px] text-brand-muted">
                    Menampilkan
                    <span class="font-semibold text-brand-dark">{{ $peserta->count() }}</span>
                    data pada halaman ini.
                    @if(method_exists($peserta, 'total'))
                        Total hasil pencarian: {{ $peserta->total() }} peserta.
                    @endif
                </p>
            </div>
        </section>

    
    @else

        {{-- Daftar seluruh program --}}
        <section class="space-y-4">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                <div>
                    <h2 class="text-lg font-bold text-brand-dark">
                        Daftar Program Pemberdayaan
                    </h2>
                    <p class="text-xs text-brand-muted mt-1">
                        Pilih program untuk melihat dan mengelola pendaftar.
                    </p>
                </div>

                <span class="text-xs font-semibold text-brand-purple">
                    {{ $programs->count() }} Program tersedia
                </span>
            </div>

            @if($programs->isNotEmpty())

                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">

                    @foreach($programs as $item)

                        <div class="bg-white border border-brand-border rounded-2xl p-5 hover:shadow-md transition flex flex-col">

                            {{-- Header kartu --}}
                            <div class="flex items-start justify-between gap-3">

                                <div class="w-11 h-11 rounded-xl bg-brand-purpleLight text-brand-purple flex items-center justify-center text-xl shrink-0">
                                    ▤
                                </div>

                                @php
                                    $statusLabel = [
                                        'akan_datang' => 'Akan datang',
                                        'berlangsung' => 'Berlangsung',
                                        'selesai' => 'Selesai',
                                        'draft' => 'Draf',
                                        'dibatalkan' => 'Dibatalkan',
                                    ];
                                @endphp

                                <span class="px-2.5 py-1 rounded-full text-[10px] font-semibold
                                    {{ $item->status_program === 'berlangsung'
                                        ? 'bg-green-50 text-green-700'
                                        : ($item->status_program === 'selesai'
                                            ? 'bg-gray-100 text-gray-600'
                                            : 'bg-purple-50 text-brand-purple') }}">
                                    {{ $statusLabel[$item->status_program] ?? ucfirst($item->status_program) }}
                                </span>

                            </div>

                            {{-- Informasi program --}}
                            <div class="mt-4 flex-1">

                                <p class="text-[10px] uppercase tracking-wider text-brand-muted font-semibold">
                                    {{ $item->kode_program ?? 'Program pemberdayaan' }}
                                </p>

                                <h3 class="text-base font-bold text-brand-dark mt-2 leading-snug">
                                    {{ $item->nama_program }}
                                </h3>

                                <p class="text-xs text-brand-muted mt-2">
                                    {{ $item->jenis_program ?? 'Program pemberdayaan' }}
                                </p>

                                <div class="mt-4 pt-4 border-t border-brand-border space-y-3">

                                    <div class="flex items-center justify-between text-xs">
                                        <span class="text-brand-muted">Kapasitas program</span>
                                        <span class="font-semibold text-brand-dark">
                                            {{ $item->kapasitas }} peserta
                                        </span>
                                    </div>

                                    <div class="flex items-center justify-between text-xs">
                                        <span class="text-brand-muted">Total pendaftar</span>
                                        <span class="font-semibold text-brand-dark">
                                            {{ $item->total_pendaftar }}
                                        </span>
                                    </div>

                                    <div class="grid grid-cols-3 gap-2">

                                        <div class="rounded-lg bg-amber-50 p-2">
                                            <p class="text-[10px] text-amber-700">Menunggu</p>
                                            <p class="text-base font-bold text-amber-700 mt-1">
                                                {{ $item->total_menunggu }}
                                            </p>
                                        </div>

                                        <div class="rounded-lg bg-green-50 p-2">
                                            <p class="text-[10px] text-green-700">Diterima</p>
                                            <p class="text-base font-bold text-green-700 mt-1">
                                                {{ $item->total_diterima }}
                                            </p>
                                        </div>

                                        <div class="rounded-lg bg-red-50 p-2">
                                            <p class="text-[10px] text-red-600">Ditolak</p>
                                            <p class="text-base font-bold text-red-600 mt-1">
                                                {{ $item->total_ditolak }}
                                            </p>
                                        </div>

                                    </div>

                                    <div class="flex items-center justify-between text-xs pt-1">
                                        <span class="text-brand-muted">Sisa kuota</span>
                                        <span class="font-semibold text-brand-green">
                                            {{ max(0, $item->kapasitas - $item->total_diterima - $item->total_menunggu) }}
                                        </span>
                                    </div>

                                </div>
                            </div>

                            {{-- Tombol lihat peserta --}}
                            <a href="{{ route('admin.verifikasi-peserta.index', ['id_program' => $item->id_program]) }}"
                            class="mt-5 w-full inline-flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-brand-purple text-white text-xs font-semibold hover:opacity-90 transition">

                                Lihat Peserta
                                <span>→</span>

                            </a>

                        </div>

                    @endforeach

                </div>

            @else

                <div class="bg-white border border-brand-border rounded-2xl p-12 text-center">
                    <div class="w-16 h-16 mx-auto rounded-2xl bg-brand-purpleLight text-brand-purple flex items-center justify-center text-2xl mb-4">
                        ▤
                    </div>

                    <h3 class="text-base font-bold text-brand-dark">
                        Belum Ada Program
                    </h3>

                    <p class="text-sm text-brand-muted mt-2">
                        Program pemberdayaan belum tersedia dalam sistem.
                    </p>
                </div>

            @endif

        </section>

    @endif
</div>
@endsection