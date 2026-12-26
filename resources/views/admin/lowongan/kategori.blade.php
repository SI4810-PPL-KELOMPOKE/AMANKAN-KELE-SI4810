@extends('layouts.admin')

@section('title', 'Kategori Pekerjaan')

@section('content')
@php
    $defaultSelected = $kategoriList->last();
@endphp
<div class="p-9 flex flex-col gap-5">
    <!-- Breadcrumb & Header -->
    <div class="flex flex-col gap-1.5">
        <span class="text-[12px] text-brand-muted">Admin / Lowongan / Kategori pekerjaan</span>
        <h1 class="text-[30px] font-semibold text-brand-purple tracking-[-0.6px] leading-tight">Kategori pekerjaan</h1>
        <p class="text-[14px] text-brand-muted">Kelola pengelompokan lowongan agar mudah ditemukan.</p>
    </div>

    <!-- Bar Kembali -->
    <a href="{{ route('admin.lowongan.index') }}"
       class="bg-white border border-brand-border rounded-[14px] px-4 py-3 text-[13px] font-semibold text-brand-dark hover:bg-brand-bg transition-colors">
        ← Dashboard lowongan
    </a>

    <!-- Kartu Tabel Kategori -->
    <div class="bg-white border border-brand-border rounded-[20px] p-6 shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">
        <div class="overflow-x-auto">
            <table class="w-full border-separate border-spacing-y-2.5 text-left">
                <thead>
                    <tr class="bg-brand-purpleLight text-[12px] font-semibold text-brand-dark">
                        <th class="px-4 py-3 rounded-l-[10px]">Kategori</th>
                        <th class="px-4 py-3">Lowongan aktif</th>
                        <th class="px-4 py-3 rounded-r-[10px]">Status</th>
                    </tr>
                </thead>
                <tbody id="kategoriTableBody">
                    @foreach($kategoriList as $kat)
                        @php
                            $isSelected = $defaultSelected && $defaultSelected->slug === $kat->slug;
                        @endphp
                        <tr
                            class="cursor-pointer transition-colors {{ $isSelected ? 'ring-1 ring-brand-purple/40 bg-brand-purpleLight/20' : 'hover:bg-brand-bg/60' }}"
                            data-kat-row
                            data-slug="{{ $kat->slug }}"
                            data-nama="{{ $kat->nama }}"
                            data-status="{{ $kat->aktif ? 'aktif' : 'tidak_aktif' }}"
                        >
                            <td class="px-4 py-3.5 text-[13px] font-medium text-brand-dark border-y border-l border-brand-border rounded-l-[10px]">
                                {{ $kat->nama }}
                            </td>
                            <td class="px-4 py-3.5 text-[13px] text-brand-dark border-y border-brand-border">
                                {{ $kat->lowongan_aktif }}
                            </td>
                            <td class="px-4 py-3.5 text-[13px] text-brand-dark border-y border-r border-brand-border rounded-r-[10px]">
                                {{ $kat->aktif ? 'Aktif' : 'Tidak aktif' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- 3 Tombol Aksi Bawah -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 pt-1">
            <button type="button" id="btnOpenTambahKategori"
                    class="h-[42px] bg-brand-purple text-white text-[13px] font-semibold rounded-[10px] hover:opacity-90 transition-opacity cursor-pointer text-left px-4">
                Tambah kategori
            </button>

            <button type="button" id="btnOpenEditKategori"
                    class="h-[42px] bg-white border border-brand-border text-brand-dark text-[13px] font-semibold rounded-[10px] hover:bg-brand-bg transition-colors cursor-pointer text-left px-4">
                Edit {{ $defaultSelected->nama ?? 'Kategori' }}
            </button>

            <form id="formDeleteKategori"
                  action="{{ $defaultSelected ? route('admin.lowongan.kategori.destroy', $defaultSelected->slug) : '#' }}"
                  method="POST"
                  onsubmit="return confirm('Hapus kategori yang dipilih?')">
                @csrf
                @method('DELETE')
                <button type="submit" id="btnDeleteKategori"
                        class="w-full h-[42px] bg-white border border-brand-border text-brand-dark text-[13px] font-semibold rounded-[10px] hover:bg-brand-bg transition-colors cursor-pointer text-left px-4">
                    Hapus {{ $defaultSelected->nama ?? 'Kategori' }}
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Modal Tambah Kategori -->
<div id="modalTambahKategori" class="hidden fixed inset-0 z-50 bg-black/40 items-center justify-center p-4">
    <div class="bg-white border border-brand-border rounded-[18px] p-6 w-full max-w-md shadow-xl">
        <h3 class="text-[17px] font-semibold text-brand-purple mb-4">Tambah kategori pekerjaan</h3>
        <form action="{{ route('admin.lowongan.kategori.store') }}" method="POST" class="flex flex-col gap-4">
            @csrf
            <div class="flex flex-col gap-1.5">
                <label class="text-[12.5px] font-semibold text-brand-dark">Nama kategori *</label>
                <input type="text" name="nama_kategori" required placeholder="Contoh: Teknologi"
                       class="border border-brand-border rounded-[8px] px-3.5 py-2.5 text-[13.5px] text-brand-dark focus:outline-none focus:border-brand-purple">
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-[12.5px] font-semibold text-brand-dark">Status *</label>
                <select name="status_kategori" class="border border-brand-border rounded-[8px] px-3.5 py-2.5 text-[13.5px] text-brand-dark">
                    <option value="aktif">Aktif</option>
                    <option value="tidak_aktif">Tidak aktif</option>
                </select>
            </div>
            <div class="flex justify-end gap-2.5 pt-2">
                <button type="button" data-close-modal="modalTambahKategori"
                        class="px-4 py-2 rounded-[10px] border border-brand-border text-[13px] font-semibold text-brand-dark">Batal</button>
                <button type="submit"
                        class="px-4 py-2 rounded-[10px] bg-brand-purple text-white text-[13px] font-semibold">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Kategori -->
<div id="modalEditKategori" class="hidden fixed inset-0 z-50 bg-black/40 items-center justify-center p-4">
    <div class="bg-white border border-brand-border rounded-[18px] p-6 w-full max-w-md shadow-xl">
        <h3 class="text-[17px] font-semibold text-brand-purple mb-4">Edit kategori pekerjaan</h3>
        <form id="formEditKategori" action="{{ $defaultSelected ? route('admin.lowongan.kategori.update', $defaultSelected->slug) : '#' }}" method="POST" class="flex flex-col gap-4">
            @csrf
            @method('PUT')
            <div class="flex flex-col gap-1.5">
                <label class="text-[12.5px] font-semibold text-brand-dark">Nama kategori *</label>
                <input type="text" id="editNamaKategori" name="nama_kategori" required
                       value="{{ $defaultSelected->nama ?? '' }}"
                       class="border border-brand-border rounded-[8px] px-3.5 py-2.5 text-[13.5px] text-brand-dark focus:outline-none focus:border-brand-purple">
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-[12.5px] font-semibold text-brand-dark">Status *</label>
                <select id="editStatusKategori" name="status_kategori" class="border border-brand-border rounded-[8px] px-3.5 py-2.5 text-[13.5px] text-brand-dark">
                    <option value="aktif">Aktif</option>
                    <option value="tidak_aktif">Tidak aktif</option>
                </select>
            </div>
            <div class="flex justify-end gap-2.5 pt-2">
                <button type="button" data-close-modal="modalEditKategori"
                        class="px-4 py-2 rounded-[10px] border border-brand-border text-[13px] font-semibold text-brand-dark">Batal</button>
                <button type="submit"
                        class="px-4 py-2 rounded-[10px] bg-brand-purple text-white text-[13px] font-semibold">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const rows = document.querySelectorAll('[data-kat-row]');
    const btnEdit = document.getElementById('btnOpenEditKategori');
    const btnDelete = document.getElementById('btnDeleteKategori');
    const formEdit = document.getElementById('formEditKategori');
    const formDelete = document.getElementById('formDeleteKategori');
    const editNama = document.getElementById('editNamaKategori');
    const editStatus = document.getElementById('editStatusKategori');
    const updateUrlTpl = @json(route('admin.lowongan.kategori.update', '__SLUG__'));
    const deleteUrlTpl = @json(route('admin.lowongan.kategori.destroy', '__SLUG__'));

    function selectRow(row) {
        rows.forEach(r => r.classList.remove('ring-1', 'ring-brand-purple/40', 'bg-brand-purpleLight/20'));
        row.classList.add('ring-1', 'ring-brand-purple/40', 'bg-brand-purpleLight/20');

        const slug = row.dataset.slug;
        const nama = row.dataset.nama;
        const status = row.dataset.status;

        btnEdit.textContent = 'Edit ' + nama;
        btnDelete.textContent = 'Hapus ' + nama;
        formEdit.action = updateUrlTpl.replace('__SLUG__', slug);
        formDelete.action = deleteUrlTpl.replace('__SLUG__', slug);
        editNama.value = nama;
        editStatus.value = status;
    }

    rows.forEach(row => {
        row.addEventListener('click', () => selectRow(row));
    });

    const openModal = (id) => {
        const m = document.getElementById(id);
        m.classList.remove('hidden');
        m.classList.add('flex');
    };
    const closeModal = (id) => {
        const m = document.getElementById(id);
        m.classList.add('hidden');
        m.classList.remove('flex');
    };

    document.getElementById('btnOpenTambahKategori')?.addEventListener('click', () => openModal('modalTambahKategori'));
    btnEdit?.addEventListener('click', () => openModal('modalEditKategori'));
    document.querySelectorAll('[data-close-modal]').forEach(btn => {
        btn.addEventListener('click', () => closeModal(btn.dataset.closeModal));
    });
});
</script>
@endpush
