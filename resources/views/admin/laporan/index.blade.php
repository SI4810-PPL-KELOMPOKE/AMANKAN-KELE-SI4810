@extends('layouts.admin')

@section('title', 'Daftar Laporan Kekerasan')

@section('content')
<div class="px-9 py-7 flex flex-col gap-6">

    <!-- Header Halaman -->
    <div class="flex flex-col gap-1">
        <p class="text-[12px] text-brand-muted">Admin / Daftar laporan / A01</p>
        <h1 class="text-[28px] font-bold text-brand-dark tracking-tight">Daftar laporan</h1>
        <p class="text-[13px] text-brand-muted">Kelola antrean laporan kekerasan sesuai kewenangan penanganan.</p>
    </div>

    <!-- Banner Perlindungan Privasi Anonim (KNF-02 & UC-13) -->
    <div class="bg-brand-greenLight border border-[#d6e4da] rounded-2xl px-5 py-4 flex items-start gap-3.5">
        <img src="{{ asset('assets/icons/shield-check.svg') }}" alt="" class="w-5 h-5 mt-0.5 shrink-0">
        <div class="flex flex-col gap-0.5">
            <p class="text-[13px] font-semibold text-brand-dark">Identitas anonim tidak bisa dibuka</p>
            <p class="text-[12px] text-brand-muted">Daftar hanya menampilkan ID dan alias. Identitas laporan anonim tetap dilindungi, termasuk bagi admin. Gunakan kanal pembaruan laporan untuk berkomunikasi.</p>
        </div>
    </div>

    <!-- 4 Kartu Statistik Ringkasan -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white border border-brand-border rounded-2xl p-5 flex flex-col gap-1.5">
            <span class="text-[12px] text-brand-muted">Laporan periode ini</span>
            <span class="text-[30px] font-bold text-brand-dark leading-none">{{ $statistik['total'] }}</span>
            <span class="text-[11px] text-brand-muted">Total laporan tercatat</span>
        </div>

        <div class="bg-white border border-brand-border rounded-2xl p-5 flex flex-col gap-1.5">
            <span class="text-[12px] text-brand-muted">Menunggu verifikasi</span>
            <span class="text-[30px] font-bold text-brand-dark leading-none">{{ $statistik['menunggu_verifikasi'] }}</span>
            <span class="text-[11px] text-brand-muted">Perlu peninjauan awal</span>
        </div>

        <div class="bg-white border border-brand-border rounded-2xl p-5 flex flex-col gap-1.5">
            <span class="text-[12px] text-brand-muted">Dalam peninjauan</span>
            <span class="text-[30px] font-bold text-brand-dark leading-none">{{ $statistik['dalam_peninjauan'] }}</span>
            <span class="text-[11px] text-brand-muted">Sedang ditindaklanjuti</span>
        </div>

        <div class="bg-white border border-brand-border rounded-2xl p-5 flex flex-col gap-1.5">
            <span class="text-[12px] text-brand-muted">Selesai</span>
            <span class="text-[30px] font-bold text-brand-dark leading-none">{{ $statistik['selesai'] }}</span>
            <span class="text-[11px] text-brand-muted">Status penanganan tercatat</span>
        </div>
    </div>

    <!-- Kartu Tabel Antrean Laporan & Filter -->
    <div class="bg-white border border-brand-border rounded-2xl p-6 flex flex-col gap-5">
        <div class="flex items-center justify-between">
            <h2 class="text-[16px] font-bold text-brand-dark">Antrean laporan</h2>
            <a href="{{ route('admin.pertanyaan.index') }}" class="text-[12px] font-semibold text-brand-purple hover:underline">
                Pengaturan pertanyaan formulir →
            </a>
        </div>

        <!-- Form Filter & Pencarian -->
        <form method="GET" action="{{ route('admin.laporan.index') }}" class="grid grid-cols-1 md:grid-cols-5 gap-3">
            <input
                type="text"
                name="q"
                value="{{ request('q') }}"
                placeholder="Cari ID, jenis, atau wilayah..."
                class="h-10 px-3.5 rounded-xl border border-brand-border text-[12px] focus:outline-none focus:border-brand-purple"
            >

            <select name="jenis" class="h-10 px-3 rounded-xl border border-brand-border text-[12px] bg-white">
                <option value="">Semua jenis</option>
                <option value="Fisik" {{ request('jenis') === 'Fisik' ? 'selected' : '' }}>Kekerasan fisik</option>
                <option value="Psikis" {{ request('jenis') === 'Psikis' ? 'selected' : '' }}>Kekerasan psikis</option>
                <option value="Seksual" {{ request('jenis') === 'Seksual' ? 'selected' : '' }}>Kekerasan seksual</option>
                <option value="Ekonomi" {{ request('jenis') === 'Ekonomi' ? 'selected' : '' }}>Kekerasan ekonomi</option>
                <option value="Siber" {{ request('jenis') === 'Siber' ? 'selected' : '' }}>Kekerasan berbasis siber</option>
            </select>

            <select name="status" class="h-10 px-3 rounded-xl border border-brand-border text-[12px] bg-white">
                <option value="">Semua status</option>
                <option value="diajukan" {{ request('status') === 'diajukan' ? 'selected' : '' }}>Menunggu verifikasi</option>
                <option value="diverifikasi" {{ request('status') === 'diverifikasi' ? 'selected' : '' }}>Dalam peninjauan</option>
                <option value="diproses" {{ request('status') === 'diproses' ? 'selected' : '' }}>Tindak lanjut</option>
                <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Perlu info / Ditolak</option>
            </select>

            <select name="urutkan" class="h-10 px-3 rounded-xl border border-brand-border text-[12px] bg-white">
                <option value="terbaru" {{ request('urutkan', 'terbaru') === 'terbaru' ? 'selected' : '' }}>Urutkan: terbaru</option>
                <option value="terlama" {{ request('urutkan') === 'terlama' ? 'selected' : '' }}>Urutkan: terlama</option>
            </select>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 h-10 bg-brand-purple text-white rounded-xl text-[12px] font-semibold hover:opacity-95">
                    Terapkan
                </button>
                @if(request()->hasAny(['q', 'jenis', 'status', 'urutkan']))
                <a href="{{ route('admin.laporan.index') }}" class="px-3 h-10 border border-brand-border rounded-xl text-[12px] flex items-center justify-center text-brand-muted hover:text-brand-dark">
                    Reset
                </a>
                @endif
            </div>
        </form>

        <!-- Tabel Antrean Laporan -->
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-brand-bg text-[11px] font-semibold text-brand-muted border-b border-brand-border">
                        <th class="py-3 px-4 rounded-l-lg">ID laporan</th>
                        <th class="py-3 px-4">Alias / Pelapor</th>
                        <th class="py-3 px-4">Jenis</th>
                        <th class="py-3 px-4">Wilayah</th>
                        <th class="py-3 px-4">Dikirim</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Petugas</th>
                        <th class="py-3 px-4 rounded-r-lg">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-border text-[13px]">
                    @forelse($daftarLaporan as $item)
                        @php
                            $kodeLaporan = 'AMK-' . ($item->tanggal_laporan ? $item->tanggal_laporan->format('Y') : '2026') . '-' . str_pad($item->id_laporan, 4, '0', STR_PAD_LEFT);
                            $aliasPelapor = 'P-' . str_pad($item->id_laporan, 4, '0', STR_PAD_LEFT);
                            $apakahAnonim = str_contains(strtolower($item->kronologi ?? ''), 'anonim');
                            $riwayatTerakhir = $item->riwayatPenanganan->sortByDesc('waktu_penanganan')->first();
                            $namaPetugas = $riwayatTerakhir?->admin?->nama_admin ?? 'Belum ditugaskan';

                            $labelStatus = match($item->status_laporan) {
                                'diajukan'     => ['teks' => 'Menunggu verifikasi', 'class' => 'bg-brand-draftLight text-brand-draft'],
                                'diverifikasi' => ['teks' => 'Dalam peninjauan', 'class' => 'bg-brand-purpleLight text-brand-purple'],
                                'diproses'     => ['teks' => 'Tindak lanjut', 'class' => 'bg-brand-purpleSoft text-brand-purple'],
                                'selesai'      => ['teks' => 'Selesai', 'class' => 'bg-brand-greenLight text-brand-green'],
                                'ditolak'      => ['teks' => 'Perlu info tambahan', 'class' => 'bg-red-50 text-red-700'],
                                default        => ['teks' => ucfirst($item->status_laporan), 'class' => 'bg-gray-100 text-gray-700'],
                            };
                        @endphp
                        <tr class="hover:bg-brand-bg/50 transition-colors">
                            <td class="py-4 px-4 font-bold text-brand-dark">{{ $kodeLaporan }}</td>
                            <td class="py-4 px-4">
                                <div class="font-medium text-brand-dark">{{ $aliasPelapor }}</div>
                                <div class="text-[11px] text-brand-muted">{{ $apakahAnonim ? 'Anonim' : ($item->pengguna->nama_pengguna ?? 'Anonim') }}</div>
                            </td>
                            <td class="py-4 px-4 text-brand-dark">{{ $item->jenis_kekerasan }}</td>
                            <td class="py-4 px-4 text-brand-dark">{{ \Illuminate\Support\Str::limit($item->lokasi_kejadian, 28) }}</td>
                            <td class="py-4 px-4">
                                <div class="text-brand-dark">{{ $item->tanggal_laporan ? $item->tanggal_laporan->format('d M Y') : '-' }}</div>
                                <div class="text-[11px] text-brand-muted">{{ $item->tanggal_laporan ? $item->tanggal_laporan->format('H.i') . ' WIB' : '' }}</div>
                            </td>
                            <td class="py-4 px-4">
                                <span class="px-3 py-1 rounded-full text-[11px] font-semibold {{ $labelStatus['class'] }}">
                                    {{ $labelStatus['teks'] }}
                                </span>
                            </td>
                            <td class="py-4 px-4 text-brand-dark">{{ $namaPetugas }}</td>
                            <td class="py-4 px-4">
                                <a href="{{ route('admin.laporan.show', $item->id_laporan) }}" class="font-semibold text-brand-dark hover:text-brand-purple">
                                    Detail →
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-10 text-center text-brand-muted text-[13px]">
                                Belum ada data laporan kekerasan yang sesuai dengan filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Panel Bawah: Laporan Terpilih & Catatan Akses Aman -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div class="bg-white border border-brand-border rounded-2xl p-6 flex flex-col gap-3">
            @if($laporanTerpilih)
                @php
                    $kodePilih = 'AMK-' . ($laporanTerpilih->tanggal_laporan ? $laporanTerpilih->tanggal_laporan->format('Y') : '2026') . '-' . str_pad($laporanTerpilih->id_laporan, 4, '0', STR_PAD_LEFT);
                    $aliasPilih = 'P-' . str_pad($laporanTerpilih->id_laporan, 4, '0', STR_PAD_LEFT);
                @endphp
                <h3 class="text-[16px] font-bold text-brand-dark">Laporan terpilih · {{ $kodePilih }}</h3>
                <p class="text-[12px] font-semibold text-brand-dark">
                    Alias {{ $aliasPilih }} · {{ $laporanTerpilih->jenis_kekerasan }}
                </p>
                <p class="text-[12px] text-brand-muted leading-relaxed">
                    Kejadian {{ $laporanTerpilih->tanggal_kejadian ? $laporanTerpilih->tanggal_kejadian->format('d M Y') : '-' }} · {{ $laporanTerpilih->lokasi_kejadian }}.
                </p>
                <div class="pt-1">
                    <a href="{{ route('admin.laporan.show', $laporanTerpilih->id_laporan) }}" class="inline-flex items-center px-4 py-2.5 bg-brand-purple text-white rounded-xl text-[12px] font-semibold hover:opacity-95">
                        Buka detail laporan →
                    </a>
                </div>
            @else
                <h3 class="text-[16px] font-bold text-brand-dark">Laporan terpilih</h3>
                <p class="text-[12px] text-brand-muted">Pilih salah satu laporan pada tabel di atas untuk meninjau detailnya.</p>
            @endif
        </div>

        <div class="bg-white border border-brand-border rounded-2xl p-6 flex flex-col gap-2.5">
            <h3 class="text-[16px] font-bold text-brand-dark">Catatan akses aman</h3>
            <p class="text-[12px] text-brand-muted leading-relaxed">
                Detail hanya dibuka untuk penanganan yang menjadi kewenanganmu. Tidak ada aksi untuk membuka identitas anonim.
            </p>
            <p class="text-[12px] text-brand-muted leading-relaxed">
                Bukti yang tidak dilampirkan tidak menjadi alasan otomatis untuk menolak laporan.
            </p>
        </div>
    </div>

</div>
@endsection