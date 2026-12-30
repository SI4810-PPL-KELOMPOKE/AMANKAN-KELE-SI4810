@extends('layouts.admin')

@section('title', 'Jadwal Konsultasi')

@section('content')
@php
    $kartu = 'bg-white border border-brand-border rounded-[20px] p-6 shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)]';
    $btnUtama = 'inline-flex items-center justify-center h-[42px] px-4 rounded-[12px] bg-brand-purple text-white text-[13px] font-semibold hover:opacity-90';
    $btnKedua = 'inline-flex items-center justify-center h-[42px] px-4 rounded-[12px] border border-brand-border bg-white text-brand-dark text-[13px] font-semibold hover:border-brand-purple';
    $btnAktif = 'inline-flex items-center justify-center h-[42px] px-4 rounded-[12px] bg-brand-purple text-white text-[13px] font-semibold';
    $input = 'h-[44px] w-full px-3.5 rounded-[8px] border border-brand-border bg-white text-[13px] focus:outline-none focus:border-brand-purple';
    $warnaStatus = [
        'tersedia' => 'bg-brand-greenLight text-brand-green',
        'penuh' => 'bg-brand-purpleLight text-brand-purple',
        'dibatalkan' => 'bg-[#f5f2f4] text-brand-muted',
    ];
    $labelStatus = \App\Http\Controllers\Admin\JadwalKonsultasiController::STATUS;
    $filterDasar = array_filter(['psikolog' => $idPsikolog, 'status' => $status, 'tampilan' => $tampilan === 'daftar' ? 'daftar' : null]);
    $rentang = fn ($j) => str_replace(':', '.', substr($j->waktu_mulai, 0, 5)) . '–' . str_replace(':', '.', substr($j->waktu_selesai, 0, 5));
    $sesiHariTerpilih = $perHari->get($hariTerpilih, collect());
    $daftarTabel = $tampilan === 'daftar' ? $jadwals : $sesiHariTerpilih;
@endphp

<div class="p-9 flex flex-col gap-6">
    <div class="flex flex-col gap-1.5">
        <span class="text-[12px] text-brand-muted">Admin / Jadwal konsultasi</span>
        <h1 class="text-[30px] font-semibold text-brand-purple tracking-[-0.6px] leading-tight">Jadwal konsultasi</h1>
        <p class="text-[14px] text-brand-muted">
            {{ $awalPekan->translatedFormat('F Y') }} · Koordinasi waktu dan penugasan psikolog, bukan ruang pencatatan klinis.
        </p>
    </div>

    <div class="bg-brand-greenLight rounded-[12px] p-[18px] flex gap-3 items-start">
        <img src="{{ asset('assets/icons/shield-check.svg') }}" alt="" class="w-[20px] h-[20px] mt-0.5">
        <div class="flex flex-col gap-1">
            <h2 class="text-[14px] font-semibold">Akses admin hanya untuk penjadwalan</h2>
            <p class="text-[13px] text-brand-muted">Tampilkan psikolog, waktu, kapasitas, dan status. Jurnal pengguna serta catatan klinis tidak tersedia bagi admin.</p>
        </div>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @foreach([['Jadwal pekan ini', $ringkasan['total']], ['Tersedia', $ringkasan['tersedia']], ['Penuh', $ringkasan['penuh']], ['Dibatalkan', $ringkasan['dibatalkan']]] as [$label, $angka])
            <div class="bg-white border border-brand-border p-5 rounded-[20px] flex flex-col gap-1">
                <span class="text-[13px] text-brand-muted">{{ $label }}</span>
                <span class="text-[28px] font-semibold text-brand-purple">{{ $angka }}</span>
            </div>
        @endforeach
    </div>

    <section class="{{ $kartu }} flex flex-col gap-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.6px]">
                Kalender pekan · {{ $awalPekan->translatedFormat('j') }}–{{ $akhirPekan->translatedFormat('j F Y') }}
            </h2>
            <a href="{{ route('admin.jadwal.create') }}" class="{{ $btnUtama }}">+ Tambah jadwal</a>
        </div>

        <form method="GET" action="{{ route('admin.jadwal.index') }}" class="grid grid-cols-1 md:grid-cols-[1fr_1fr_auto] gap-3">
            <input type="hidden" name="pekan" value="{{ $awalPekan->toDateString() }}">
            @if($tampilan === 'daftar')<input type="hidden" name="tampilan" value="daftar">@endif
            <select name="psikolog" class="{{ $input }}" aria-label="Filter psikolog">
                <option value="">Semua psikolog</option>
                @foreach($psikologs as $p)
                    <option value="{{ $p->id_psikolog }}" @selected((string) $idPsikolog === (string) $p->id_psikolog)>{{ $p->nama_psikolog }}</option>
                @endforeach
            </select>
            <select name="status" class="{{ $input }}" aria-label="Filter status">
                <option value="">Status: semua</option>
                @foreach($labelStatus as $nilai => $label)
                    <option value="{{ $nilai }}" @selected($status === $nilai)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="{{ $btnKedua }}">Terapkan</button>
        </form>

        <div class="flex flex-wrap gap-2.5">
            <a href="{{ route('admin.jadwal.index', $filterDasar + ['pekan' => $awalPekan->copy()->subWeek()->toDateString()]) }}" class="{{ $btnKedua }}">‹ Pekan sebelumnya</a>
            <a href="{{ route('admin.jadwal.index', $filterDasar) }}" class="{{ $btnKedua }}">Hari ini</a>
            <a href="{{ route('admin.jadwal.index', $filterDasar + ['pekan' => $awalPekan->copy()->addWeek()->toDateString()]) }}" class="{{ $btnKedua }}">Pekan berikutnya ›</a>
            <a href="{{ route('admin.jadwal.index', array_merge($filterDasar, ['pekan' => $awalPekan->toDateString(), 'tampilan' => null])) }}" class="{{ $tampilan === 'kalender' ? $btnAktif : $btnKedua }}">Kalender</a>
            <a href="{{ route('admin.jadwal.index', array_merge($filterDasar, ['pekan' => $awalPekan->toDateString(), 'tampilan' => 'daftar'])) }}" class="{{ $tampilan === 'daftar' ? $btnAktif : $btnKedua }}">Daftar</a>
        </div>

        @if($tampilan === 'kalender')
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-7 gap-2.5">
                @foreach($hariPekan as $hari)
                    @php
                        $tgl = $hari->toDateString();
                        $sesiHari = $perHari->get($tgl, collect());
                        $aktif = $tgl === $hariTerpilih;
                    @endphp
                    <a href="{{ route('admin.jadwal.index', $filterDasar + ['pekan' => $awalPekan->toDateString(), 'hari' => $tgl]) }}"
                       class="min-h-[180px] rounded-[14px] p-3 flex flex-col gap-2 {{ $aktif ? 'bg-brand-purpleLight' : 'bg-brand-bg hover:bg-brand-purpleLight/60' }}">
                        <span class="text-[12px] font-semibold">{{ $hari->translatedFormat('D, j M') }}</span>
                        @forelse($sesiHari as $j)
                            <span class="bg-white rounded-[10px] p-2.5 flex flex-col gap-0.5 text-[12px] {{ $j->status_jadwal === 'dibatalkan' ? 'opacity-60 line-through' : '' }}">
                                <span class="font-semibold">{{ $rentang($j) }}</span>
                                <span class="text-brand-muted">{{ explode(',', $j->psikolog->nama_psikolog ?? '-')[0] }}</span>
                                <span class="text-brand-muted">{{ $j->jumlah_aktif }}/{{ $j->kapasitas }} · {{ $labelStatus[$j->status_jadwal] ?? $j->status_jadwal }}</span>
                            </span>
                        @empty
                            <span class="text-[12px] text-brand-muted">Tidak ada sesi</span>
                        @endforelse
                    </a>
                @endforeach
            </div>
        @endif
    </section>

    <section class="{{ $kartu }} flex flex-col gap-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.6px]">
                @if($tampilan === 'daftar')
                    Semua jadwal · {{ $awalPekan->translatedFormat('j M') }}–{{ $akhirPekan->translatedFormat('j M Y') }}
                @else
                    {{ \Carbon\Carbon::parse($hariTerpilih)->translatedFormat('l, j F') }} · Sesi terjadwal
                @endif
            </h2>
            @if($tampilan === 'kalender')
                <a href="{{ route('admin.jadwal.create', ['tanggal' => $hariTerpilih]) }}" class="{{ $btnKedua }}">+ Jadwal di hari ini</a>
            @endif
        </div>

        @if($daftarTabel->isEmpty())
            <div class="bg-brand-bg rounded-[14px] p-5 flex flex-col gap-2">
                <p class="text-[14px] font-semibold">Belum ada jadwal konsultasi</p>
                <p class="text-[13px] text-brand-muted">Tidak ada jadwal pada filter ini. Ubah tanggal atau filter, atau tambahkan jadwal baru.</p>
                @if($idPsikolog || $status)
                    <a href="{{ route('admin.jadwal.index', ['pekan' => $awalPekan->toDateString()]) }}" class="text-[13px] font-semibold text-brand-purple hover:underline">Hapus filter →</a>
                @endif
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-[13px]">
                    <thead>
                        <tr class="bg-brand-bg text-left text-[12px]">
                            <th class="px-3 py-3 font-semibold rounded-l-[10px]">Tanggal</th>
                            <th class="px-3 py-3 font-semibold">Psikolog</th>
                            <th class="px-3 py-3 font-semibold">Waktu WIB</th>
                            <th class="px-3 py-3 font-semibold">Terisi / kapasitas</th>
                            <th class="px-3 py-3 font-semibold">Status</th>
                            <th class="px-3 py-3 font-semibold rounded-r-[10px]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($daftarTabel as $j)
                            <tr class="border-b border-brand-border">
                                <td class="px-3 py-4">{{ \Carbon\Carbon::parse($j->tanggal_konsultasi)->translatedFormat('D, j M Y') }}</td>
                                <td class="px-3 py-4">{{ $j->psikolog->nama_psikolog ?? '-' }}</td>
                                <td class="px-3 py-4">{{ $rentang($j) }}</td>
                                <td class="px-3 py-4">{{ $j->jumlah_aktif }} / {{ $j->kapasitas }}</td>
                                <td class="px-3 py-4">
                                    <span class="text-[12px] px-2.5 py-1 rounded-full {{ $warnaStatus[$j->status_jadwal] ?? '' }}">{{ $labelStatus[$j->status_jadwal] ?? $j->status_jadwal }}</span>
                                </td>
                                <td class="px-3 py-4">
                                    <div class="flex items-center gap-3 font-semibold">
                                        <a href="{{ route('admin.jadwal.edit', $j->id_jadwal) }}" class="text-brand-purple hover:underline">Ubah</a>
                                        <form method="POST" action="{{ route('admin.jadwal.destroy', $j->id_jadwal) }}"
                                              onsubmit="return confirm('Hapus jadwal {{ \Carbon\Carbon::parse($j->tanggal_konsultasi)->translatedFormat('j M Y') }} {{ $rentang($j) }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-[#9b2c45] hover:underline">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <p class="text-[12px] text-brand-muted">
            Bentrok waktu dicegah saat menyimpan: satu psikolog tidak bisa memiliki dua jadwal yang beririsan pada hari yang sama.
            Jadwal yang sudah memiliki permintaan tidak dapat dihapus; ubah statusnya menjadi Dibatalkan.
        </p>
    </section>
</div>
@endsection
