@extends('layouts.pengguna')

@section('title', 'Riwayat Pendaftaran')

@push('styles')
    @vite(['resources/css/overview-program.css', 'resources/css/riwayat-pendaftaran.css', 'resources/js/riwayat-pendaftaran.js'])
@endpush

@section('content')

@php
    $riwayatPendaftaran = $riwayatPendaftaran ?? collect();

    $formatTanggal = function ($tanggal) {
        if (!$tanggal) {
            return '-';
        }

        try {
            return \Carbon\Carbon::parse($tanggal)
                ->locale('id')
                ->translatedFormat('d M Y');
        } catch (\Throwable $e) {
            return '-';
        }
    };

    $statusLabels = [
        'menunggu' => [
            'label' => 'Menunggu Verifikasi',
            'class' => 'waiting',
            'note' => 'Pendaftaranmu sudah tercatat dan sedang menunggu pemeriksaan admin.',
        ],
        'diterima' => [
            'label' => 'Diterima',
            'class' => 'accepted',
            'note' => 'Pendaftaranmu diterima. Periksa kembali jadwal dan informasi program.',
        ],
        'ditolak' => [
            'label' => 'Ditolak',
            'class' => 'rejected',
            'note' => 'Pendaftaran belum dapat diterima oleh pengelola program.',
        ],
        'dibatalkan' => [
            'label' => 'Dibatalkan',
            'class' => 'cancelled',
            'note' => 'Pendaftaran ini telah dibatalkan.',
        ],
    ];
@endphp

<div class="history-page">

    {{-- HEADER --}}
    <section class="history-heading">
        <div class="history-breadcrumb">
            Ruang saya / Program Pemberdayaan / Riwayat Pendaftaran
        </div>

        <h1>Riwayat Pendaftaran</h1>
        <p>Pantau program yang pernah kamu daftarkan dan perkembangan status pendaftarannya.</p>
    </section>

    {{-- NOTIFIKASI --}}
    @if(session('success'))
        <div class="history-alert success" role="status">
            <span class="history-alert-message">{{ session('success') }}</span>
            <button type="button" class="history-alert-close" aria-label="Tutup notifikasi">&times;</button>
        </div>
    @endif

    @if(session('error'))
        <div class="history-alert error" role="alert">
            <span class="history-alert-message">{{ session('error') }}</span>
            <button type="button" class="history-alert-close" aria-label="Tutup notifikasi">&times;</button>
        </div>
    @endif

    {{-- RINGKASAN --}}
    <section class="history-stats" aria-label="Ringkasan pendaftaran">
        <article class="history-stat">
            <span>Total pendaftaran</span>
            <strong>{{ $totalPendaftaran ?? 0 }}</strong>
        </article>

        <article class="history-stat">
            <span>Menunggu verifikasi</span>
            <strong>{{ $totalMenunggu ?? 0 }}</strong>
        </article>

        <article class="history-stat">
            <span>Diterima</span>
            <strong>{{ $totalDiterima ?? 0 }}</strong>
        </article>

        <article class="history-stat">
            <span>Ditolak</span>
            <strong>{{ $totalDitolak ?? 0 }}</strong>
        </article>

        <article class="history-stat">
            <span>Dibatalkan</span>
            <strong>{{ $totalDibatalkan ?? 0 }}</strong>
        </article>
    </section>

    {{-- DAFTAR RIWAYAT --}}
    <section class="history-panel">
        <div class="history-panel-header">
            <div>
                <h2>Daftar pendaftaranmu</h2>
                <p>Riwayat ditampilkan dari pendaftaran terbaru.</p>
            </div>

            <span class="history-count">
                {{ method_exists($riwayatPendaftaran, 'total') ? $riwayatPendaftaran->total() : $riwayatPendaftaran->count() }} data
            </span>
        </div>

        @forelse($riwayatPendaftaran as $item)
            @php
                $program = $item->program;
                $status = $statusLabels[$item->status_pendaftaran] ?? [
                    'label' => ucfirst(str_replace('_', ' ', $item->status_pendaftaran ?? 'Tidak diketahui')),
                    'class' => 'unknown',
                    'note' => 'Status pendaftaran belum tersedia.',
                ];
            @endphp

            <article class="history-item">
                <div class="history-item-top">
                    <div class="history-program-info">
                        <div class="history-program-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24">
                                <path d="M12 21v-8"></path>
                                <path d="M12 13c-4.5 0-7-2.5-7-7 4.5 0 7 2.5 7 7Z"></path>
                                <path d="M12 16c0-4.5 2.5-7 7-7 0 4.5-2.5 7-7 7Z"></path>
                            </svg>
                        </div>

                        <div class="history-program-text">
                            <h3>{{ $program->nama_program ?? 'Program tidak ditemukan' }}</h3>
                            <p>
                                {{ $program->jenis_program ?? 'Program pemberdayaan' }}
                                @if($item->alias_peserta)
                                    · Atas nama {{ $item->alias_peserta }}
                                @endif
                            </p>
                        </div>
                    </div>

                    <span class="history-status {{ $status['class'] }}">
                        {{ $status['label'] }}
                    </span>
                </div>

                <div class="history-item-details">
                    <div class="history-detail">
                        <span>Tanggal pendaftaran</span>
                        <strong>{{ $formatTanggal($item->tanggal_daftar) }}</strong>
                    </div>

                    <div class="history-detail">
                        <span>Jadwal program</span>
                        <strong>{{ $formatTanggal($program->tanggal_mulai ?? null) }}</strong>
                    </div>

                    <div class="history-detail">
                        <span>Metode kegiatan</span>
                        <strong>{{ !empty($program->metode_program) ? ucfirst($program->metode_program) : '-' }}</strong>
                    </div>
                </div>

                <p class="history-status-note">{{ $status['note'] }}</p>
                
                @if($item->status_pendaftaran === 'menunggu')
                    <form
                        action="{{ route('pengguna.program.batalkan', $item->id_pendaftaran) }}"
                        method="POST"
                        class="history-cancel-form"
                        data-cancel-form
                    >
                        @csrf
                        @method('PATCH')

                        <button type="submit" class="history-cancel-button">
                            Batalkan pendaftaran
                        </button>
                    </form>
                @endif
            </article>
        @empty
            <div class="history-empty">
                <div class="history-empty-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24">
                        <path d="M7 3h8l4 4v14H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"></path>
                        <path d="M15 3v5h5"></path>
                        <path d="M9 13h6M9 17h6"></path>
                    </svg>
                </div>

                <h3>Belum ada riwayat pendaftaran</h3>
                <p>
                    Kamu belum mendaftarkan diri pada program pemberdayaan.
                    Jelajahi katalog program untuk menemukan kegiatan yang sesuai dengan minatmu.
                </p>

                <a href="{{ route('pengguna.program.index') }}">
                    Jelajahi program
                </a>
            </div>
        @endforelse

        {{-- PAGINATION --}}
        @if(method_exists($riwayatPendaftaran, 'hasPages') && $riwayatPendaftaran->hasPages())
            <div class="history-pagination">
                {{ $riwayatPendaftaran->links() }}
            </div>
        @endif
    </section>

</div>

@endsection