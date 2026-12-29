@extends('layouts.pengguna')

@section('title', 'Komunitas')

@push('styles')
<style>
    {!! file_get_contents(resource_path('css/user-komunitas.css')) !!}
</style>
@endpush

@section('content')
<div class="komunitas-page">

    <!-- Judul Halaman -->
    <div class="komunitas-header">
        <div class="komunitas-intro">
            <nav class="komunitas-breadcrumb" aria-label="Breadcrumb">
                <span>Pemberdayaan</span>
                <span>/</span>
                <span>Komunitas</span>
            </nav>
            <h1 class="komunitas-title">Temukan lingkar dukunganmu.</h1>
            <p class="komunitas-subtitle">
                Berbagi pengalaman, belajar keterampilan, dan bertumbuh bersama perempuan di wilayahmu.
            </p>
        </div>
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

    <!-- Pencarian & Filter Wilayah -->
    <div class="komunitas-filter-grid">
        <div class="filter-field">
            <label for="searchKomunitas">Cari komunitas</label>
            <div class="input-box">
                <img src="{{ asset('assets/icons/search.svg') }}" alt="" class="input-icon-left">
                <input
                    id="searchKomunitas"
                    type="text"
                    class="input-control has-left-icon"
                    placeholder="Nama atau minat komunitas"
                    autocomplete="off"
                >
            </div>
        </div>

        <div class="filter-field">
            <label for="filterWilayah">Wilayah</label>
            <div class="input-box">
                <select id="filterWilayah" class="select-control">
                    <option value="">Semua Wilayah</option>
                    @foreach($wilayahList as $wilayah)
                        <option value="{{ strtolower($wilayah) }}">{{ $wilayah }}</option>
                    @endforeach
                </select>
                <img src="{{ asset('assets/icons/chevron-down.svg') }}" alt="" class="select-chevron">
            </div>
        </div>
    </div>

    <!-- Daftar Komunitas Pilihan -->
    @if($komunitas->isEmpty())
        <div class="komunitas-empty-state visible">
            Belum ada komunitas aktif yang tersedia saat ini.
        </div>
    @else
        <div class="komunitas-cards-grid">
            @foreach($komunitas as $item)
                @php
                    $membership = $keanggotaanMap->get($item->id_komunitas);
                    $memberStatus = $membership->status_keanggotaan ?? '';
                    $isSelected = $selectedKomunitas && $selectedKomunitas->id_komunitas === $item->id_komunitas;
                @endphp

                @include('user.komunitas._komunitas_card', [
                    'item' => $item,
                    'memberStatus' => $memberStatus,
                    'isSelected' => $isSelected,
                ])
            @endforeach
        </div>

        <div id="komunitasEmptyState" class="komunitas-empty-state">
            Tidak ada komunitas yang sesuai dengan kata kunci atau wilayah yang dipilih.
        </div>
    @endif

    <!-- Bagian Detail & Pengajuan Keanggotaan Komunitas Terpilih -->
    @if($selectedKomunitas)
        @php
            $activeKeanggotaan = $keanggotaanMap->get($selectedKomunitas->id_komunitas);
        @endphp

        @include('user.komunitas._detail_dan_permohonan', [
            'activeKomunitas' => $selectedKomunitas,
            'pengguna' => $pengguna,
            'activeKeanggotaan' => $activeKeanggotaan,
            'showFullDetailLink' => true,
        ])
    @endif

</div>
@endsection

@push('scripts')
<script>
    {!! file_get_contents(resource_path('js/user-komunitas.js')) !!}
</script>
@endpush
