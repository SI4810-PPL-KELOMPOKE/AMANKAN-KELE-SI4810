@extends('layouts.pengguna')

@section('title', 'Edit Target Diri - ' . $target->judul_target)

@push('styles')
<style>
    {!! file_get_contents(resource_path('css/user-target.css')) !!}
</style>
@endpush

@section('content')
<div class="target-page">

    <!-- Header -->
    <div class="target-header">
        <nav class="target-breadcrumb" aria-label="Breadcrumb">
            <span>Ruang saya</span>
            <span>/</span>
            <a href="{{ route('pengguna.target.index') }}">Target pribadi</a>
            <span>/</span>
            <span>Edit target diri</span>
        </nav>
        <h1 class="target-title">Edit target diri</h1>
        <p class="target-subtitle">
            Langkah kecil yang kamu pilih sendiri, tanpa tuntutan.
        </p>
    </div>

    <!-- Navigasi Atas (295-1365) -->
    <div class="target-top-nav-grid">
        <a href="{{ route('pengguna.target.index') }}" class="target-nav-card">
            ← Pusat halaman pengguna
        </a>
        <a href="{{ route('pengguna.dashboard') }}" class="target-nav-card">
            Dashboard saya
        </a>
    </div>

    <!-- Banner Privasi -->
    <div class="target-notice">
        <div class="target-notice-body">
            <strong>Hanya untukmu</strong>
            <p>Nama target, tenggat, dan progres tidak terlihat oleh admin, psikolog, atau komunitas.</p>
        </div>
    </div>

    <!-- Form Edit Target -->
    <form id="formTargetDiri" method="POST" action="{{ route('pengguna.target.update', $target->id_target) }}" style="display: flex; flex-direction: column; gap: 22px;" novalidate>
        @csrf
        @method('PUT')

        @include('user.target._form_target', [
            'target' => $target,
            'satuanOptions' => $satuanOptions,
        ])

        <!-- Bar Aksi Bawah -->
        <div class="target-bottom-bar">
            <a href="{{ route('pengguna.target.index') }}" class="btn-target-outline">
                Batal
            </a>
            <button type="submit" class="btn-target-primary">
                Simpan target
            </button>
        </div>
    </form>

</div>
@endsection

@push('scripts')
<script>
    {!! file_get_contents(resource_path('js/user-target.js')) !!}
</script>
@endpush
