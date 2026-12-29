@extends('layouts.pengguna')
@section('title', 'Kontak darurat wilayah')
@push('styles')
    @include('partials.ruang-layanan')
@endpush
@section('content')
<main class="ruang">
    <header>
        <p class="text-xs"><a href="{{ route('pengguna.dashboard') }}">Ruang saya</a> / Bantuan darurat</p>
        <h1>Kontak darurat wilayah</h1>
        <p class="text-sm">Pilih wilayah untuk melihat contoh layanan darurat di daerah tersebut.</p>
    </header>
    @include('user.layanan-bantuan.peringatan')
    <form class="ruang-panel space-y-5" method="get">
        <h2>Pilih wilayah</h2>
        <div class="grid sm:grid-cols-2 gap-4">
            @foreach(['provinsi' => 'Provinsi', 'wilayah' => 'Kabupaten / kota'] as $kolom => $label)
                <label>{{ $label }}
                    <select class="ruang-input" name="{{ $kolom }}">
                        <option value="">Semua {{ strtolower($label) }}</option>
                        @foreach($pilihan[$kolom] as $nilai)
                            <option @selected(request($kolom) === $nilai)>{{ $nilai }}</option>
                        @endforeach
                    </select>
                </label>
            @endforeach
        </div>
        <div class="flex items-center gap-3 flex-wrap">
            <button class="ruang-utama">Tampilkan kontak</button>
            <section class="ruang-panel space-y-3">
        <h2>Sebelum mencari bantuan</h2>
        <p>Jika aman, siapkan lokasi, patokan terdekat, dan kebutuhan yang paling mendesak. Kamu tidak harus menceritakan semua pengalamanmu.</p>
    </section>
    <a class="ruang-tombol" href="{{ route('pengguna.layanan.darurat') }}">Atur ulang</a>
            <span class="ruang-tag bg-brand-purpleLight text-brand-purple">{{ $daftar->total() }} kontak simulasi</span>
        </div>
    </form>
    <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-5">
        @forelse($daftar as $item)
            <article class="ruang-panel flex flex-col items-start gap-4">
                <h2 class="flex items-center gap-3">
                    <img src="{{ asset('assets/icons/phone.svg') }}" width="20" alt="">{{ $item->kategori_layanan }}
                </h2>
                <span class="ruang-tag bg-brand-draftLight text-brand-draft">Instansi fiktif</span>
                <strong>{{ $item->nama_layanan }}</strong>
                <p>{{ Str::limit($item->keterangan_bersih ?? '', 120) }}</p>
                <dl class="w-full divide-y divide-brand-border">
                    <div class="py-4"><dt>Kontak simulasi tersamarkan</dt><dd>{{ $item->kontak_tersamar }}</dd></div>
                    <div class="py-4"><dt>Alamat contoh</dt><dd>{{ $item->alamat }}</dd></div>
                    <div class="py-4"><dt>Jam layanan</dt><dd>{{ $item->jam_operasional }}</dd></div>
                    <div class="py-4"><dt>Wilayah</dt><dd>{{ $item->wilayah }}, {{ $item->provinsi }}</dd></div>
                </dl>
                <a class="ruang-tombol mt-auto" href="{{ route('pengguna.layanan.show', $item) }}">Lihat detail layanan</a>
            </article>
        @empty
            <p class="ruang-panel col-span-full">Belum ada kontak darurat untuk wilayah ini. Coba pilih wilayah lain.</p>
        @endforelse
    </div>
    {{ $daftar->links() }}
    @if($jenisAktif->isNotEmpty())
        <section class="ruang-panel space-y-4">
            <h2>Jenis bantuan darurat</h2>
            <p>Kontak simulasi berikut berlaku umum dan tidak mengikuti filter wilayah.</p>
            <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-4">
                @foreach($jenisAktif as $jenis)
                    <article class="rounded-xl bg-brand-bg p-4 space-y-2">
                        <h3>{{ $jenis->nama_bantuan }}</h3>
                        <p>{{ $jenis->deskripsi }}</p>
                        <strong>{{ $jenis->kontak_tersamar }}</strong>
                    </article>
                @endforeach
            </div>
        </section>
    @endif
    <a class="ruang-tombol" href="{{ route('pengguna.layanan.index') }}">Kembali ke direktori</a>
</main>
@endsection
