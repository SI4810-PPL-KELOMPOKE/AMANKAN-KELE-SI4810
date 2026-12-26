@extends('layouts.admin')

@section('title', 'Layanan Bantuan')

@section('content')
<div class="p-9 flex flex-col gap-5">
    <!-- Breadcrumb & Header -->
    <div class="flex flex-col gap-1.5">
        <span class="text-[12px] text-brand-muted">Admin / Direktori layanan / A12</span>
        <h1 class="text-[30px] font-semibold text-brand-purple tracking-[-0.6px] leading-tight">Layanan bantuan</h1>
        <p class="text-[14px] text-brand-muted">
            Direktori rujukan dan kontak darurat · Data simulasi, bukan daftar layanan nyata.
        </p>
    </div>

    <!-- Banner Informasi Dummy -->
    <div class="bg-[#faf4ea] border border-[#eedec5] rounded-[16px] px-5 py-4 flex items-start gap-3">
        <img src="{{ asset('assets/icons/shield-check.svg') }}" alt="Ikon peringatan" class="w-5 h-5 mt-0.5 shrink-0 opacity-80">
        <div class="flex flex-col gap-1">
            <span class="text-[13px] font-semibold text-brand-dark">Seluruh kontak adalah dummy tersamarkan</span>
            <p class="text-[12px] text-brand-muted leading-relaxed">
                Nama, alamat, dan kontak dibuat khusus untuk desain. Status pemeriksaan hanya contoh administratif dan tidak menjamin ketersediaan atau kecepatan respons layanan nyata.
            </p>
        </div>
    </div>

    <!-- 4 Kartu Ringkasan Metrik -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white border border-brand-border rounded-[18px] p-5 flex flex-col gap-1.5">
            <span class="text-[12px] text-brand-muted">Entri direktori</span>
            <span class="text-[28px] font-semibold text-brand-dark leading-tight">{{ $totalEntri }}</span>
            <span class="text-[11px] text-brand-muted">Semua data simulasi</span>
        </div>

        <div class="bg-white border border-brand-border rounded-[18px] p-5 flex flex-col gap-1.5">
            <span class="text-[12px] text-brand-muted">Aktif (contoh)</span>
            <span class="text-[28px] font-semibold text-brand-dark leading-tight">{{ $totalAktif }}</span>
            <span class="text-[11px] text-brand-muted">Tersedia pada pratinjau</span>
        </div>

        <div class="bg-white border border-brand-border rounded-[18px] p-5 flex flex-col gap-1.5">
            <span class="text-[12px] text-brand-muted">Perlu pemeriksaan</span>
            <span class="text-[28px] font-semibold text-brand-dark leading-tight">{{ $totalPerluPemeriksaan }}</span>
            <span class="text-[11px] text-brand-muted">Kontak belum ditinjau ulang</span>
        </div>

        <div class="bg-white border border-brand-border rounded-[18px] p-5 flex flex-col gap-1.5">
            <span class="text-[12px] text-brand-muted">Diarsipkan</span>
            <span class="text-[28px] font-semibold text-brand-dark leading-tight">{{ $totalDiarsipkan }}</span>
            <span class="text-[11px] text-brand-muted">Tidak tampil di direktori pengguna</span>
        </div>
    </div>

    <!-- Daftar Layanan dan Kontak -->
    <div class="bg-white border border-brand-border rounded-[20px] p-6 shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">
        <div class="flex flex-col gap-3">
            <h2 class="text-[16px] font-semibold text-brand-dark">Daftar layanan dan kontak</h2>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('admin.layanan.create') }}"
                   class="inline-flex items-center gap-1.5 bg-brand-purple text-white text-[13px] font-semibold px-4 py-2.5 rounded-[12px] hover:opacity-95 transition-opacity">
                    + Tambah layanan
                </a>

                @if(request('status') === 'arsip')
                    <a href="{{ route('admin.layanan.index') }}"
                       class="inline-flex items-center bg-brand-purpleLight border border-brand-purple/20 text-brand-purple text-[13px] font-semibold px-4 py-2.5 rounded-[12px] transition-colors">
                        Tampilkan semua
                    </a>
                @else
                    <a href="{{ route('admin.layanan.index', ['status' => 'arsip']) }}"
                       class="inline-flex items-center bg-white border border-brand-border text-brand-dark text-[13px] font-semibold px-4 py-2.5 rounded-[12px] hover:bg-brand-bg transition-colors">
                        Lihat arsip
                    </a>
                @endif
            </div>
        </div>

        <!-- Bar Filter -->
        <form method="GET" action="{{ route('admin.layanan.index') }}" id="layananFilterForm"
              class="grid grid-cols-1 md:grid-cols-4 gap-3 pt-1">
            <div class="relative">
                <img src="{{ asset('assets/icons/search.svg') }}" alt=""
                     class="w-4 h-4 opacity-50 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none">
                <input type="text" name="q" value="{{ request('q') }}"
                       placeholder="Cari nama layanan"
                       class="w-full h-[40px] bg-white border border-brand-border rounded-[10px] pl-9 pr-3.5 text-[13px] text-brand-dark focus:outline-none focus:border-brand-purple">
            </div>

            <select name="kategori" onchange="this.form.submit()"
                    class="h-[40px] bg-white border border-brand-border rounded-[10px] px-3.5 text-[13px] text-brand-dark focus:outline-none focus:border-brand-purple cursor-pointer">
                <option value="">Semua jenis</option>
                @foreach($jenisOptions as $jenis)
                    <option value="{{ $jenis }}" {{ request('kategori') === $jenis ? 'selected' : '' }}>{{ $jenis }}</option>
                @endforeach
            </select>

            <select name="wilayah" onchange="this.form.submit()"
                    class="h-[40px] bg-white border border-brand-border rounded-[10px] px-3.5 text-[13px] text-brand-dark focus:outline-none focus:border-brand-purple cursor-pointer">
                <option value="">Wilayah: semua</option>
                @foreach($wilayahOptions as $wil)
                    <option value="{{ $wil }}" {{ request('wilayah') === $wil ? 'selected' : '' }}>{{ $wil }}</option>
                @endforeach
            </select>

            <select name="status" onchange="this.form.submit()"
                    class="h-[40px] bg-white border border-brand-border rounded-[10px] px-3.5 text-[13px] text-brand-dark focus:outline-none focus:border-brand-purple cursor-pointer">
                <option value="">Status: semua</option>
                <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="perlu_pemeriksaan" {{ request('status') === 'perlu_pemeriksaan' ? 'selected' : '' }}>Perlu pemeriksaan</option>
                <option value="arsip" {{ request('status') === 'arsip' ? 'selected' : '' }}>Diarsipkan</option>
            </select>
        </form>

        @if($layanans->count() > 0)
            <!-- Tabel Data -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#f4eff5] text-[12px] font-semibold text-brand-dark">
                            <th class="py-3 px-4 rounded-l-[10px]">Nama / jenis</th>
                            <th class="py-3 px-4">Wilayah</th>
                            <th class="py-3 px-4">Kontak simulasi</th>
                            <th class="py-3 px-4">Jam layanan</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4 rounded-r-[10px]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-brand-border text-[13px]">
                        @foreach($layanans as $item)
                            @php
                                $kontakParts = $item->kontak_display_parts;
                                $badgeClass = match ($item->status_key) {
                                    'aktif' => 'bg-brand-greenLight text-brand-green',
                                    'perlu_pemeriksaan' => 'bg-brand-purpleLight text-brand-purple',
                                    default => 'bg-brand-draftLight text-brand-draft',
                                };
                            @endphp
                            <tr class="hover:bg-brand-bg/50 transition-colors">
                                <td class="py-3.5 px-4">
                                    <div class="font-semibold text-brand-dark">{{ $item->kode_layanan }} · {{ $item->nama_layanan }}</div>
                                    <div class="text-[11px] text-brand-muted">{{ $item->kategori_layanan }}</div>
                                </td>
                                <td class="py-3.5 px-4 text-brand-dark">
                                    {{ $item->wilayah }}
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="text-brand-dark font-medium">{{ $kontakParts['primary'] }}</div>
                                    @if($kontakParts['secondary'] !== '')
                                        <div class="text-[11px] text-brand-muted">{{ $kontakParts['secondary'] }}</div>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="text-brand-dark">{{ $item->jam_operasional ?: 'Belum diisi' }}</div>
                                    <div class="text-[11px] text-brand-muted">Contoh</div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $badgeClass }}">
                                        {{ $item->status_label }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="flex flex-col items-start gap-0.5">
                                        <a href="{{ route('admin.layanan.edit', $item->id_layanan) }}"
                                           class="text-[12px] font-semibold text-brand-dark hover:text-brand-purple transition-colors">
                                            Edit →
                                        </a>
                                        <form method="POST" action="{{ route('admin.layanan.toggleArchive', $item->id_layanan) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="text-[11px] text-brand-muted hover:text-brand-purple transition-colors">
                                                {{ $item->status_key === 'arsip' ? 'Pulihkan' : 'Arsip' }}
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Footer Tabel & Paginasi -->
            <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-brand-border text-[12px] text-brand-muted">
                <span>
                    Menampilkan {{ $layanans->firstItem() }}–{{ $layanans->lastItem() }} dari {{ $layanans->total() }} entri
                </span>

                @if($layanans->hasPages())
                    <div class="flex items-center gap-1.5">
                        @if($layanans->onFirstPage())
                            <span class="px-3 py-1.5 rounded-[10px] border border-brand-border text-brand-muted/50 cursor-not-allowed">‹ Sebelumnya</span>
                        @else
                            <a href="{{ $layanans->previousPageUrl() }}"
                               class="px-3 py-1.5 rounded-[10px] border border-brand-border text-brand-dark hover:bg-brand-bg transition-colors">‹ Sebelumnya</a>
                        @endif

                        @for($page = 1; $page <= $layanans->lastPage(); $page++)
                            @if($page == $layanans->currentPage())
                                <span class="w-8 h-8 inline-flex items-center justify-center rounded-[10px] bg-brand-purple text-white font-semibold">{{ $page }}</span>
                            @else
                                <a href="{{ $layanans->url($page) }}"
                                   class="w-8 h-8 inline-flex items-center justify-center rounded-[10px] border border-brand-border text-brand-dark hover:bg-brand-bg transition-colors">{{ $page }}</a>
                            @endif
                        @endfor

                        @if($layanans->hasMorePages())
                            <a href="{{ $layanans->nextPageUrl() }}"
                               class="px-3 py-1.5 rounded-[10px] border border-brand-border text-brand-dark hover:bg-brand-bg transition-colors">Berikutnya ›</a>
                        @else
                            <span class="px-3 py-1.5 rounded-[10px] border border-brand-border text-brand-muted/50 cursor-not-allowed">Berikutnya ›</span>
                        @endif
                    </div>
                @endif
            </div>
        @else
            <!-- State Kosong / Filter Tanpa Data -->
            <div class="bg-[#fcf9fb] border border-brand-border rounded-[16px] p-5 flex flex-col gap-1.5 mt-1">
                <span class="text-[14px] font-semibold text-brand-dark">Tidak ada layanan yang cocok</span>
                @if($hasActiveFilters)
                    <p class="text-[12px] text-brand-muted">
                        Belum ada entri untuk kombinasi filter ini. Hapus filter atau tambahkan layanan baru.
                    </p>
                    <a href="{{ route('admin.layanan.index') }}"
                       class="text-[12px] font-semibold text-brand-purple hover:underline mt-1 w-fit">
                        Hapus filter →
                    </a>
                @else
                    <p class="text-[12px] text-brand-muted">
                        Direktori layanan bantuan masih kosong. Tambahkan layanan pertama untuk mulai mengelola informasi rujukan.
                    </p>
                    <a href="{{ route('admin.layanan.create') }}"
                       class="text-[12px] font-semibold text-brand-purple hover:underline mt-1 w-fit">
                        + Tambah layanan →
                    </a>
                @endif
            </div>
        @endif
    </div>

    <p class="text-[12px] text-brand-muted">
        Mengarsipkan menyembunyikan entri dari direktori pengguna tanpa menghapus riwayat. Halaman ini bukan pusat dispatch atau layanan panggilan darurat.
    </p>
</div>
@endsection
