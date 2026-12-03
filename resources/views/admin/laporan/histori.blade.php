@extends('layouts.admin')

@php
    $kodeLaporan = 'AMK-' . ($laporan->tanggal_laporan ? $laporan->tanggal_laporan->format('Y') : '2026') . '-' . str_pad($laporan->id_laporan, 4, '0', STR_PAD_LEFT);
    $aliasPelapor = 'P-' . str_pad($laporan->id_laporan, 4, '0', STR_PAD_LEFT);

    $labelStatus = match($laporan->status_laporan) {
        'diajukan'     => 'Menunggu verifikasi',
        'diverifikasi' => 'Dalam peninjauan',
        'diproses'     => 'Tindak lanjut',
        'selesai'      => 'Selesai',
        'ditolak'      => 'Perlu informasi tambahan',
        default        => ucfirst($laporan->status_laporan),
    };

    $daftarRiwayat = $laporan->riwayatPenanganan->sortBy('waktu_penanganan')->values();
@endphp

@section('title', 'Histori Laporan ' . $kodeLaporan)

@section('content')
<div class="px-9 py-7 flex flex-col gap-6">

    <!-- Header Halaman -->
    <div class="flex items-center justify-between">
        <div class="flex flex-col gap-1">
            <p class="text-[12px] text-brand-muted">Admin / Verifikasi laporan / A23</p>
            <h1 class="text-[28px] font-bold text-brand-dark tracking-tight">Histori laporan</h1>
            <p class="text-[13px] text-brand-muted">Jejak penanganan dan perubahan status · Waktu ditampilkan dalam WIB.</p>
        </div>
        <a href="{{ route('admin.laporan.show', $laporan->id_laporan) }}" class="px-4 py-2.5 rounded-xl border border-brand-border bg-white text-[12px] font-semibold text-brand-dark hover:bg-brand-bg">
            ← Kembali ke detail laporan
        </a>
    </div>

    <!-- Banner Ringkasan Laporan -->
    <div class="bg-brand-purpleLight border border-brand-border rounded-2xl px-6 py-5 flex items-center justify-between">
        <div class="flex items-center gap-4">
            <div class="w-10 h-10 rounded-full bg-white flex items-center justify-center">
                <img src="{{ asset('assets/icons/shield-check.svg') }}" alt="" class="w-5 h-5">
            </div>
            <div>
                <h2 class="text-[22px] font-bold text-brand-dark leading-tight">{{ $kodeLaporan }}</h2>
                <p class="text-[12px] text-brand-muted">
                    {{ $aliasPelapor }} · {{ $isAnonim ? 'Anonim' : ($laporan->pengguna->nama_pengguna ?? 'Pelapor') }} · {{ $laporan->jenis_kekerasan }} · {{ $laporan->lokasi_kejadian }} · Kejadian {{ $laporan->tanggal_kejadian ? $laporan->tanggal_kejadian->format('d F Y') : '-' }}
                </p>
            </div>
        </div>
        <span class="px-4 py-1.5 rounded-full bg-white text-brand-purple text-[12px] font-semibold">
            {{ $labelStatus }}
        </span>
    </div>

    <!-- Banner Privasi -->
    <div class="bg-brand-greenLight border border-[#d6e4da] rounded-2xl px-5 py-4 flex items-start gap-3.5">
        <img src="{{ asset('assets/icons/info-shield.svg') }}" alt="" class="w-5 h-5 mt-0.5 shrink-0">
        <div class="flex flex-col gap-0.5">
            <p class="text-[13px] font-semibold text-brand-dark">Identitas anonim tidak dibuka</p>
            <p class="text-[12px] text-brand-muted">Histori hanya memuat alias, aktor operasional, status, dan waktu. Catatan klinis serta jurnal tidak tersedia di ruang admin.</p>
        </div>
    </div>

    <!-- Tabel Log Penanganan -->
    <div class="bg-white border border-brand-border rounded-2xl p-6 flex flex-col gap-5">
        <h3 class="text-[16px] font-bold text-brand-dark">Log penanganan</h3>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-brand-bg text-[11px] font-semibold text-brand-muted border-b border-brand-border">
                        <th class="py-3 px-4 rounded-l-lg">Waktu / aktor</th>
                        <th class="py-3 px-4">Tindakan</th>
                        <th class="py-3 px-4">Status lama → baru</th>
                        <th class="py-3 px-4 rounded-r-lg">Visibilitas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-border text-[13px]">
                    <!-- Baris 1: Laporan Diterima Sistem -->
                    <tr>
                        <td class="py-4 px-4">
                            <div class="font-semibold text-brand-dark">{{ $laporan->tanggal_laporan ? $laporan->tanggal_laporan->format('d M · H.i') : '-' }}</div>
                            <div class="text-[12px] font-semibold text-brand-dark">Sistem</div>
                        </td>
                        <td class="py-4 px-4 text-brand-dark">Laporan diterima</td>
                        <td class="py-4 px-4 text-brand-dark">— → Menunggu verifikasi</td>
                        <td class="py-4 px-4 font-semibold text-brand-dark">Publik</td>
                    </tr>

                    @php $statusSebelumnya = 'Menunggu verifikasi'; @endphp
                    @foreach($daftarRiwayat as $rw)
                        @php
                            $statusBaruLabel = match($rw->status_laporan) {
                                'diajukan'     => 'Menunggu verifikasi',
                                'diverifikasi' => 'Dalam peninjauan',
                                'diproses'     => 'Tindak lanjut',
                                'selesai'      => 'Selesai',
                                'ditolak'      => 'Perlu info tambahan',
                                default        => ucfirst($rw->status_laporan),
                            };
                            $adaInternal = str_contains($rw->catatan ?? '', '[Catatan Internal]:');
                        @endphp
                        <tr>
                            <td class="py-4 px-4">
                                <div class="font-semibold text-brand-dark">{{ $rw->waktu_penanganan ? $rw->waktu_penanganan->format('d M · H.i') : '-' }}</div>
                                <div class="text-[12px] font-semibold text-brand-dark">{{ $rw->admin->nama_admin ?? 'Admin layanan' }}</div>
                            </td>
                            <td class="py-4 px-4 text-brand-dark">Pembaruan status & catatan penanganan</td>
                            <td class="py-4 px-4 text-brand-dark">{{ $statusSebelumnya }} → {{ $statusBaruLabel }}</td>
                            <td class="py-4 px-4 font-semibold text-brand-dark">{{ $adaInternal ? 'Internal + publik' : 'Publik' }}</td>
                        </tr>
                        @php $statusSebelumnya = $statusBaruLabel; @endphp
                    @endforeach
                </tbody>
            </table>
        </div>

        <p class="text-[11px] text-brand-muted">
            {{ $daftarRiwayat->count() + 1 }} peristiwa tercatat · Log tidak dapat disunting melalui halaman ini.
        </p>
    </div>

    <!-- Panel Bawah: Catatan Internal vs Pembaruan yang Terlihat oleh Pelapor -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div class="bg-white border border-brand-border rounded-2xl p-6 flex flex-col gap-4">
            <h3 class="text-[16px] font-bold text-brand-dark">Catatan internal petugas</h3>

            @forelse($daftarRiwayat as $rw)
                @php
                    $bagian = explode('[Catatan Internal]:', $rw->catatan ?? '');
                    $teksInternal = isset($bagian[1]) ? trim($bagian[1]) : trim($bagian[0]);
                @endphp
                <div class="border-b border-brand-border pb-3 last:border-b-0">
                    <span class="text-[11px] text-brand-muted block">
                        {{ $rw->waktu_penanganan ? $rw->waktu_penanganan->format('d F Y · H.i') : '-' }} · {{ $rw->admin->nama_admin ?? 'Admin layanan' }}
                    </span>
                    <p class="text-[13px] font-medium text-brand-dark mt-1">{{ $teksInternal }}</p>
                </div>
            @empty
                <p class="text-[12px] text-brand-muted">Belum ada catatan internal petugas untuk laporan ini.</p>
            @endforelse

            <div class="bg-brand-purpleLight/70 rounded-xl p-4 text-[12px] text-brand-dark mt-auto">
                <p class="font-semibold">Internal saja</p>
                <p class="text-brand-muted mt-0.5">Catatan internal tidak terlihat oleh pelapor dan tidak disertakan dalam notifikasi.</p>
            </div>
        </div>

        <div class="bg-white border border-brand-border rounded-2xl p-6 flex flex-col gap-4">
            <h3 class="text-[16px] font-bold text-brand-dark">Pembaruan yang terlihat oleh pelapor</h3>

            @php $riwayatTerbaru = $daftarRiwayat->last(); @endphp
            @if($riwayatTerbaru)
                @php
                    $bagianPublik = explode('[Catatan Internal]:', $riwayatTerbaru->catatan ?? '');
                    $teksPublik = trim($bagianPublik[0]);
                @endphp
                <div>
                    <span class="text-[11px] text-brand-muted block">
                        {{ $riwayatTerbaru->waktu_penanganan ? $riwayatTerbaru->waktu_penanganan->format('d F Y · H.i') : '-' }} · {{ $riwayatTerbaru->admin->nama_admin ?? 'Admin layanan' }}
                    </span>
                    <p class="text-[13px] font-bold text-brand-dark mt-1">Status: {{ $labelStatus }}</p>
                    <p class="text-[13px] text-brand-dark leading-relaxed mt-2">{{ $teksPublik }}</p>
                </div>
            @else
                <p class="text-[12px] text-brand-muted">Informasi awal sudah diterima sistem dan menunggu peninjauan petugas.</p>
            @endif

            <div class="pt-2 mt-auto">
                <a href="{{ route('admin.laporan.show', $laporan->id_laporan) }}" class="inline-flex items-center px-4 py-2.5 bg-brand-purple text-white rounded-xl text-[12px] font-semibold hover:opacity-95">
                    Kembali ke detail laporan
                </a>
            </div>
        </div>
    </div>

</div>
@endsection
