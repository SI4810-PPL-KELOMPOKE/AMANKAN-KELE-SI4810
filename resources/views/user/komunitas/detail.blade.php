@extends('layouts.pengguna')

@section('title', $komunitas->nama_komunitas . ' - Komunitas')

@push('styles')
<style>
    {!! file_get_contents(resource_path('css/user-komunitas.css')) !!}
</style>
@endpush

@section('content')
<div class="komunitas-page">

    <!-- Header Detail Komunitas -->
    <div class="komunitas-header">
        <div class="komunitas-intro">
            <nav class="komunitas-breadcrumb" aria-label="Breadcrumb">
                <span>Pemberdayaan</span>
                <span>/</span>
                <a href="{{ route('pengguna.komunitas.index') }}">Komunitas</a>
                <span>/</span>
                <span>{{ $komunitas->nama_komunitas }}</span>
            </nav>
            <h1 class="komunitas-title">{{ $komunitas->nama_komunitas }}</h1>
            <p class="komunitas-subtitle">
                {{ $komunitas->wilayah }} · {{ $komunitas->total_anggota ?? 0 }} anggota aktif tergabung dalam lingkar dukungan ini.
            </p>
        </div>

        <a href="{{ route('pengguna.komunitas.index') }}" class="btn-back-komunitas">
            ← Kembali ke daftar komunitas
        </a>
    </div>

    <!-- Flash Message -->
    @if(session('success'))
        <div class="komunitas-alert success" role="alert">
            <span>{{ session('success') }}</span>
            <button type="button" class="komunitas-alert-close" aria-label="Tutup">&times;</button>
        </div>
    @endif

    @if(session('error'))
        <div class="komunitas-alert error" role="alert">
            <span>{{ session('error') }}</span>
            <button type="button" class="komunitas-alert-close" aria-label="Tutup">&times;</button>
        </div>
    @endif

    <!-- Konten Detail & Pengajuan Keanggotaan -->
    @include('user.komunitas._detail_dan_permohonan', [
        'activeKomunitas' => $komunitas,
        'pengguna' => $pengguna,
        'activeKeanggotaan' => $keanggotaan,
        'showFullDetailLink' => false,
    ])

    <!-- Rekomendasi Komunitas Lainnya -->
    @if(isset($komunitasLain) && $komunitasLain->isNotEmpty())
        <section class="other-communities-section" aria-labelledby="headingKomunitasLain">
            <h2 id="headingKomunitasLain" class="other-communities-title">Komunitas aktif lainnya</h2>

            <div class="komunitas-cards-grid">
                @foreach($komunitasLain as $item)
                    @php
                        $membership = isset($keanggotaanMap) ? $keanggotaanMap->get($item->id_komunitas) : null;
                        $memberStatus = $membership->status_keanggotaan ?? '';
                    @endphp

                    @include('user.komunitas._komunitas_card', [
                        'item' => $item,
                        'memberStatus' => $memberStatus,
                        'isSelected' => false,
                    ])
                @endforeach
            </div>
        </section>
    @endif

</div>
@endsection

@push('scripts')
<script>
    {!! file_get_contents(resource_path('js/user-komunitas.js')) !!}
</script>
@endpush
