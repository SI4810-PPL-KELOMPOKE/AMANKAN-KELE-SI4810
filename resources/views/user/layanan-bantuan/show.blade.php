@extends('layouts.pengguna')
@section('title', 'Detail layanan bantuan')
@push('styles')
    @include('partials.ruang-layanan')
@endpush
@section('content')
@php
    $kembali = route('pengguna.layanan.index', request()->only('cari','kategori_layanan','wilayah','jam_operasional','page'));
@endphp
<main class="ruang">
    <header>
        <p class="text-xs">Ruang saya / <a href="{{ $kembali }}">Layanan bantuan</a> / Detail</p>
        <h1>Detail layanan bantuan</h1>
        <p class="text-sm">Kenali layanan dan kebutuhan akses sebelum menentukan langkahmu.</p>
    </header>
    @include('user.layanan-bantuan.peringatan')
    <div class="grid gap-6 lg:grid-cols-[2fr_1fr]">
        <div class="min-w-0 space-y-6">
            <section class="ruang-panel space-y-4">
                <h2>{{ $layanan->nama_layanan }}</h2>
                <span class="ruang-tag bg-brand-greenLight text-brand-green">{{ $layanan->kategori_layanan }}</span>
                <dl class="divide-y divide-brand-border">
                    <div class="py-4"><dt>Alamat contoh</dt><dd>{{ $layanan->alamat }}</dd></div>
                    <div class="py-4"><dt>Layanan yang digambarkan</dt><dd class="whitespace-pre-line">{{ $layanan->keterangan_bersih ?: 'Belum ada keterangan.' }}</dd></div>
                    <div class="py-4"><dt>Jam layanan</dt><dd>{{ $layanan->jam_operasional ?: 'Belum tersedia' }}</dd></div>
                    <div class="pt-4"><dt>Sumber informasi</dt><dd>{{ $layanan->sumber_informasi ?: 'Belum tersedia' }}</dd></div>
                </dl>
            </section>
            <section class="ruang-panel space-y-4">
                <h2>Aksesibilitas &amp; persiapan</h2>
                <p>Catat kebutuhanmu, termasuk akses fisik, pendamping, atau bantuan komunikasi. Tanyakan ketersediaannya kepada instansi melalui kanal resmi.</p>
                <p>Jangan kirim dokumen pribadi ke kontak simulasi.</p>
                <a class="ruang-tombol" href="{{ $kembali }}">Kembali ke direktori</a>
            </section>
        </div>
        <aside class="min-w-0 space-y-6">
            <section class="ruang-panel space-y-4">
                <h2>Kontak layanan simulasi</h2>
                <span class="ruang-tag bg-brand-draftLight text-brand-draft">Nomor tersamarkan</span>
                <p>{{ $layanan->kontak_tersamar }} · tidak dapat dihubungi</p>
                <div class="border-y border-brand-border py-4">
                    <strong>Wilayah</strong>
                    <p>{{ $layanan->wilayah ?? 'Belum tersedia' }} {{ $layanan->provinsi }}</p>
                </div>
                <a href="{{ route('pengguna.layanan.darurat', $layanan->only('provinsi', 'wilayah')) }}" class="ruang-tombol">Kontak darurat wilayah →</a>
            </section>
            @if($terkait)
                <section class="ruang-panel space-y-4">
                    <h2>Layanan terkait</h2>
                    <h3>{{ $terkait->nama_layanan }}</h3>
                    <p>{{ $terkait->alamat }}</p>
                    <p>{{ $terkait->kontak_tersamar }} · {{ $terkait->jam_operasional }}</p>
                    <a class="ruang-tombol" href="{{ route('pengguna.layanan.show', $terkait) }}">Lihat detail layanan</a>
                </section>
            @endif
        </aside>
    </div>
</main>
@endsection
