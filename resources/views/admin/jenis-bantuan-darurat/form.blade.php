@extends('layouts.admin')
@section('title', 'Kelola jenis bantuan darurat')
@push('styles')
    @include('partials.ruang-layanan')
    <style>
        @media (max-width: 900px) {
            body > aside, body > main > header > p { display: none !important; }
            body > main > header { justify-content: flex-end !important; }
        }
    </style>
@endpush
@section('content')
<div class="ruang p-4 lg:p-9">
    <header>
        <p class="text-xs"><a href="{{ route('admin.dashboard') }}">Admin</a> / <a href="{{ route('admin.layanan.index') }}">Layanan bantuan</a> / Jenis bantuan darurat</p>
        <h1>{{ $jenis->exists ? 'Edit' : 'Tambah' }} jenis bantuan darurat</h1>
    </header>
    @if($errors->any())
        <ul role="alert" class="rounded-xl bg-brand-purpleSoft p-5 text-red-900">
            @foreach($errors->all() as $pesan)
                <li>{{ $pesan }}</li>
            @endforeach
        </ul>
    @endif
    <aside class="ruang-info bg-brand-draftLight">
        <strong>Data simulasi</strong>
        <p>Jangan masukkan nomor pribadi atau nomor darurat asli.</p>
    </aside>
    <form id="jenis-form" method="post" action="{{ $jenis->exists ? route('admin.jenis-bantuan-darurat.update', $jenis) : route('admin.jenis-bantuan-darurat.store') }}" class="grid lg:grid-cols-[2fr_1fr] items-start gap-5">
        @csrf
        @if($jenis->exists)
            @method('PUT')
        @endif
        <section class="ruang-panel space-y-5">
            <h2>Informasi jenis bantuan</h2>
            <label>Nama jenis bantuan
                <input class="ruang-input" name="nama_bantuan" required maxlength="50" placeholder="Contoh: Ambulans" value="{{ old('nama_bantuan', $jenis->nama_bantuan) }}">
            </label>
            <label>Kontak simulasi
                <input class="ruang-input" name="nomor_darurat" required maxlength="20" placeholder="DUMMY-AM-01 **01" value="{{ old('nomor_darurat', $jenis->nomor_darurat) }}">
            </label>
            <p>Gunakan format DUMMY-AM-01 **01. Jangan masukkan nomor telepon asli.</p>
            <label>Keterangan
                <textarea class="ruang-input" name="deskripsi" rows="4" maxlength="1500">{{ old('deskripsi', $jenis->deskripsi) }}</textarea>
            </label>
        </section>
        <div class="space-y-5">
        <section class="ruang-panel space-y-5">
            <h2>Status jenis bantuan</h2>
            <label>Status
                <select class="ruang-input" name="status_bantuan">
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif" @selected(old('status_bantuan', $jenis->status_bantuan) === 'nonaktif')>Nonaktif</option>
                </select>
            </label>
            <p>Hanya jenis aktif yang muncul di bagian jenis bantuan pada halaman kontak darurat.</p>
            <div class="flex flex-wrap gap-3">
                <button class="ruang-utama">Simpan jenis</button>
                <a href="{{ route('admin.jenis-bantuan-darurat.index') }}" class="ruang-tombol">Batal</a>
            </div>
        </section>
        <aside class="ruang-panel space-y-3">
            <h2>Pratinjau kartu</h2>
            <span class="ruang-tag bg-brand-draftLight text-brand-draft">Data simulasi</span>
            <h3 id="jenis-nama"></h3>
            <p id="jenis-keterangan" class="whitespace-pre-line"></p>
            <p>Kontak tidak dapat dihubungi.</p>
        </aside>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const jenisForm = document.getElementById('jenis-form');
    function tampilkanJenis() {
        document.getElementById('jenis-nama').textContent = jenisForm.elements.nama_bantuan.value || 'Nama bantuan';
        document.getElementById('jenis-keterangan').textContent = jenisForm.elements.deskripsi.value;
    }
    jenisForm.addEventListener('input', tampilkanJenis);
    tampilkanJenis();
</script>
@endpush
