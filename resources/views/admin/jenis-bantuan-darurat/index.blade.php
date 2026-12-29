@extends('layouts.admin')
@section('title', 'Jenis bantuan darurat')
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
        <h1>Jenis bantuan darurat</h1>
        <p class="text-sm">Kelola jenis bantuan dan kontak simulasi untuk pengguna.</p>
    </header>
    <aside class="ruang-info bg-brand-draftLight">
        <img src="{{ asset('assets/icons/shield-check.svg') }}" alt="" width="20">
        <p>Gunakan data simulasi. Jenis yang sudah dipakai dalam pengajuan hanya dapat dinonaktifkan.</p>
    </aside>
    <div class="grid grid-cols-3 gap-3">
        @foreach(['Semua jenis' => $jumlah->sum(), 'Aktif' => $jumlah->get('aktif', 0), 'Nonaktif' => $jumlah->get('nonaktif', 0)] as $label => $angka)
            <div class="ruang-panel"><p>{{ $label }}</p><strong class="text-2xl text-brand-purple">{{ $angka }}</strong></div>
        @endforeach
    </div>
    <section class="ruang-panel space-y-5">
        <h2>Daftar jenis dan kontak</h2>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.jenis-bantuan-darurat.create') }}" class="ruang-utama">+ Tambah jenis bantuan</a>
            <a href="{{ route('admin.layanan.index') }}" class="ruang-tombol">Direktori layanan</a>
        </div>
        <form class="flex flex-wrap gap-3 items-end" method="get">
            <label class="flex-1">Nama jenis
                <input type="search" name="cari" class="ruang-input" value="{{ request('cari') }}" maxlength="50" placeholder="Cari jenis bantuan">
            </label>
            <label>Status
                <select name="status" class="ruang-input">
                    <option value="">Semua</option>
                    <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
                    <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
                </select>
            </label>
            <button class="ruang-utama">Cari</button>
            <a href="{{ route('admin.jenis-bantuan-darurat.index') }}" class="ruang-tombol">Atur ulang</a>
        </form>
        <div class="overflow-x-auto">
            <table class="ruang-table min-w-[680px]">
                <thead class="bg-brand-bg text-brand-muted">
                    <tr><th>Jenis bantuan</th><th>Kontak simulasi</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse($daftar as $jenis)
                        <tr>
                            <td class="w-1/3"><strong>{{ $jenis->nama_bantuan }}</strong><p>{{ Str::limit($jenis->deskripsi ?? '', 100) }}</p></td>
                            <td>{{ $jenis->kontak_tersamar }}</td>
                            <td><span class="ruang-tag {{ $jenis->status_bantuan === 'aktif' ? 'bg-brand-greenLight text-brand-green' : 'bg-brand-purpleLight text-brand-purple' }}">{{ ucfirst($jenis->status_bantuan) }}</span></td>
                            <td><a class="font-semibold text-brand-purple hover:underline" href="{{ route('admin.jenis-bantuan-darurat.edit', $jenis) }}">Edit</a>
                                <details class="mt-2">
                                    <summary class="cursor-pointer text-red-800">Hapus</summary>
                                    <form method="post" action="{{ route('admin.jenis-bantuan-darurat.destroy', $jenis) }}" class="mt-3 space-y-2">
                                        @csrf
                                        @method('DELETE')
                                        <p>Hapus {{ $jenis->nama_bantuan }}?</p>
                                        <button name="konfirmasi" value="1" class="ruang-tombol">Ya, hapus</button>
                                        <button type="button" onclick="this.closest('details').open=false">Batal</button>
                                    </form>
                                </details>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4">Tidak ada jenis bantuan yang sesuai.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $daftar->links() }}
    </section>
</div>
@endsection
