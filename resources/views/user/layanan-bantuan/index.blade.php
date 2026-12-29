@extends('layouts.pengguna')
@section('title', 'Direktori layanan bantuan')
@push('styles')
    @include('partials.ruang-layanan')
@endpush
@section('content')
<main class="ruang">
    <header>
        <p class="text-xs"><a href="{{ route('pengguna.dashboard') }}">Ruang saya</a> / Layanan bantuan / Direktori</p>
        <h1>Direktori layanan bantuan</h1>
        <p class="text-sm">Temukan jenis layanan, wilayah, dan jam layanan yang sesuai kebutuhanmu.</p>
    </header>
    @include('user.layanan-bantuan.peringatan')
    <form class="ruang-panel space-y-5" method="get">
        <h2>Cari layanan</h2>
        <div class="grid sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <label>Nama layanan
                <input type="search" class="ruang-input" placeholder="Cari instansi" name="cari" value="{{ request('cari') }}" maxlength="150">
            </label>
            @foreach(['kategori_layanan' => 'Jenis layanan', 'wilayah' => 'Wilayah', 'jam_operasional' => 'Jam layanan'] as $kolom => $label)
                <label>{{ $label }}
                    <select name="{{ $kolom }}" class="ruang-input">
                        <option value="">Semua {{ strtolower($label) }}</option>
                        @foreach($pilihan[$kolom] as $nilai)
                            <option @selected(request($kolom) === $nilai)>{{ $nilai }}</option>
                        @endforeach
                    </select>
                </label>
            @endforeach
        </div>
        <div class="flex gap-3 flex-wrap items-center">
            <button class="ruang-utama">Cari layanan</button>
            <a class="ruang-tombol" href="{{ route('pengguna.layanan.index') }}">Atur ulang</a>
            <span class="ruang-tag bg-brand-purpleLight text-brand-purple">{{ $daftar->total() }} layanan contoh</span>
        </div>
    </form>
    @if(request()->anyFilled(['cari', 'kategori_layanan', 'wilayah', 'jam_operasional']))
        <div class="ruang-info bg-brand-greenLight" role="status">
            Filter diperbarui. Ditemukan {{ $daftar->total() }} layanan yang sesuai.
        </div>
    @endif
    <section class="ruang-panel space-y-4">
        <h2>Hasil layanan @if(request('wilayah')) · {{ request('wilayah') }} @endif</h2>
        @if($daftar->isEmpty())
            <div class="rounded-xl border border-dashed border-brand-border bg-brand-bg p-5">
                <strong>{{ request()->hasAny(['cari','kategori_layanan','wilayah','jam_operasional']) ? 'Layanan tidak ditemukan' : 'Informasi layanan bantuan belum tersedia' }}</strong>
                <p class="my-2">Coba kata kunci lain atau ubah filter wilayah dan jam layanan.</p>
                <a href="{{ route('pengguna.layanan.index') }}" class="font-semibold text-brand-purple underline">Hapus filter</a>
            </div>
        @else
            <table class="ruang-table max-lg:block">
                <thead class="max-lg:hidden bg-brand-purpleLight text-brand-purple">
                    <tr><th>Nama / jenis</th><th>Alamat contoh</th><th>Kontak tersamarkan</th><th>Jam layanan</th><th>Aksi</th></tr>
                </thead>
                <tbody class="max-lg:block">
                    @foreach($daftar as $item)
                        <tr class="max-lg:grid max-lg:border-b max-lg:py-3 max-lg:[&>td]:border-0 max-lg:[&>td]:p-1">
                            <td class="lg:w-[24%]"><strong class="block mb-2">{{ $item->nama_layanan }}</strong>
                                <span class="ruang-tag bg-brand-greenLight text-brand-green">{{ $item->kategori_layanan }}</span>
                            </td>
                            <td class="lg:w-1/4">{{ $item->alamat }}</td>
                            <td>{{ $item->kontak_tersamar }}</td>
                            <td>{{ $item->jam_operasional ?? 'Belum tersedia' }}</td>
                            <td><a class="ruang-tombol whitespace-nowrap" href="{{ route('pengguna.layanan.show', ['id' => $item->getKey()] + request()->only('cari','kategori_layanan','wilayah','jam_operasional','page')) }}">Buka detail</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $daftar->links() }}
        @endif
        <a class="inline-block font-semibold text-brand-purple hover:underline" href="{{ route('pengguna.layanan.darurat', ['wilayah' => request('wilayah')]) }}">Kontak darurat wilayah →</a>
    </section>
</main>
@endsection
