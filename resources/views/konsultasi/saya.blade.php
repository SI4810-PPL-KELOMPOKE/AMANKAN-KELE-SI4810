@extends('layouts.pengguna')

@section('title', 'Konsultasi Saya')

@section('content')
@php
    $total = $jumlah->sum();
    $tabs = [
        '' => 'Semua · ' . $total,
        'menunggu' => 'Menunggu · ' . ($jumlah['menunggu'] ?? 0),
        'disetujui' => 'Terkonfirmasi · ' . ($jumlah['disetujui'] ?? 0),
        'selesai' => 'Selesai · ' . ($jumlah['selesai'] ?? 0),
        'dibatalkan' => 'Dibatalkan · ' . ($jumlah['dibatalkan'] ?? 0),
    ];
@endphp
<div class="max-w-[1124px] flex flex-col gap-[28px]">

    <div class="flex flex-col gap-[8px]">
        <p class="text-[12px] text-brand-muted">
            <a href="{{ route('konsultasi.index') }}" class="hover:underline">Konsultasi</a> / Konsultasi saya
        </p>
        <h1 class="text-[32px] font-semibold text-brand-purple tracking-[-1px] leading-[1.2]">Konsultasi saya &amp; status</h1>
        <p class="text-[14px] text-brand-muted">Pantau permintaan dan jadwal sesi tanpa menampilkan isi percakapan.</p>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-[12px]">
        <nav class="flex flex-wrap gap-[10px]" aria-label="Filter status">
            @foreach($tabs as $nilai => $label)
                <a href="{{ route('konsultasi.saya', array_filter(['status' => $nilai, 'cari' => $cari, 'rentang' => $rentang])) }}"
                   class="ksl-tab {{ $status === $nilai ? 'active' : '' }}">{{ $label }}</a>
            @endforeach
        </nav>
        <a href="{{ route('konsultasi.index') }}" class="ksl-btn-primary">Cari psikolog</a>
    </div>

    <section class="ksl-card p-[24px] flex flex-col gap-[18px]">
        <h2 class="text-[19px] font-semibold text-brand-purple">Daftar konsultasi</h2>

        <form method="GET" action="{{ route('konsultasi.saya') }}" class="grid grid-cols-1 md:grid-cols-[1fr_1fr_1fr_auto] gap-[14px] items-end">
            <label class="flex flex-col gap-[8px]">
                <span class="text-[13px] font-semibold">Cari ID / pendamping</span>
                <input type="search" name="cari" value="{{ $cari }}" class="ksl-input" placeholder="ID atau nama psikolog">
            </label>
            <label class="flex flex-col gap-[8px]">
                <span class="text-[13px] font-semibold">Rentang jadwal</span>
                <select name="rentang" class="ksl-input">
                    <option value="">Semua tanggal</option>
                    <option value="mendatang" @selected($rentang === 'mendatang')>Mendatang</option>
                    <option value="lampau" @selected($rentang === 'lampau')>Sudah lewat</option>
                </select>
            </label>
            <label class="flex flex-col gap-[8px]">
                <span class="text-[13px] font-semibold">Status</span>
                <select name="status" class="ksl-input">
                    <option value="">Semua status</option>
                    @foreach(\App\Models\PermintaanKonsultasi::LABEL_STATUS as $nilai => $label)
                        <option value="{{ $nilai }}" @selected($status === $nilai)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <button type="submit" class="ksl-btn-secondary">Terapkan</button>
        </form>

        @if($permintaans->isEmpty())
            <div class="border border-dashed border-brand-border rounded-[16px] p-[22px] flex flex-col gap-[10px]">
                @if($cari !== '' || $status !== '' || $rentang !== '')
                    <p class="text-[15px] font-semibold">Tidak ada hasil{{ $cari !== '' ? ' untuk ' . $cari : '' }}</p>
                    <p class="text-[13px] text-brand-muted">Tidak ada konsultasi yang sesuai dengan pencarian dan filter ini.</p>
                    <a href="{{ route('konsultasi.saya') }}" class="ksl-btn-secondary self-start">Atur ulang filter</a>
                @else
                    <p class="text-[15px] font-semibold">Belum ada konsultasi</p>
                    <p class="text-[13px] text-brand-muted">Pilih psikolog dan jadwal untuk mengajukan konsultasi pertamamu.</p>
                    <a href="{{ route('konsultasi.index') }}" class="ksl-btn-primary self-start">Cari psikolog</a>
                @endif
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="ksl-table min-w-[720px]">
                    <thead>
                        <tr>
                            <th>ID konsultasi</th>
                            <th>Pendamping</th>
                            <th>Jadwal / WIB</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($permintaans as $item)
                            <tr>
                                <td class="font-semibold">{{ $item->kode }}</td>
                                <td>{{ $item->jadwal->psikolog->nama_psikolog ?? '-' }}</td>
                                <td>
                                    {{ \Carbon\Carbon::parse($item->jadwal->tanggal_konsultasi)->translatedFormat('j M Y') }}<br>
                                    <span class="text-brand-muted">{{ $item->jadwal->rentangWaktu() }}</span>
                                </td>
                                <td><span class="ksl-badge ksl-badge-{{ $item->status_permintaan }}">{{ $item->label_status }}</span></td>
                                <td>
                                    <a href="{{ route('konsultasi.detail', $item->id_permintaan) }}" class="ksl-btn-secondary">
                                        {{ $item->status_permintaan === 'menunggu' ? 'Lihat pengajuan' : 'Detail sesi' }}
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div>{{ $permintaans->links() }}</div>
        @endif

        <p class="text-[12px] text-brand-muted">Alias psikolog untuk tiap konsultasi memakai format P-0000, berbeda dari alias laporan anonim.</p>
    </section>
</div>
@endsection
