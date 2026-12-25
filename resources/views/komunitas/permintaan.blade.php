@extends('layouts.admin')
@section('title', 'Permintaan Anggota')
@section('content')

@php
    $kapasitas = $komunitas->kapasitas ?? 30;
    $pertama   = $permintaan->first();

    $urlTerima = \Illuminate\Support\Facades\Route::has('adminkomunitas.setujuiAnggota')
        ? route('adminkomunitas.setujuiAnggota', '__ID__') : '#';
    $urlTolak  = \Illuminate\Support\Facades\Route::has('adminkomunitas.tolakAnggota')
        ? route('adminkomunitas.tolakAnggota', '__ID__') : '#';
@endphp

    <!-- Asset CSS Modul Komunitas -->
    @vite([
        'resources/css/komunitas.css', 
        'resources/js/komunitas.js'
    ])

<div class="p-9 flex flex-col gap-[26px]">

    <!-- Pengantar halaman -->
    <div class="flex flex-col gap-1.5">
        <a href="{{ route('adminkomunitas.permintaan.semua') }}" class="text-[12px] text-brand-purple hover:underline w-fit">
            ← Kembali ke daftar komunitas
        </a>
        <span class="text-[12px] text-brand-muted">Admin / Komunitas / Permintaan anggota</span>
        <h1 class="text-[30px] font-semibold text-brand-purple tracking-[-0.6px] leading-[1.25]">
            Permintaan anggota
        </h1>
        <p class="text-[14px] text-brand-muted leading-[1.55]">
            {{ $komunitas->nama_komunitas }} · {{ $permintaan->count() }} permintaan menunggu ·
            {{ $komunitas->total_anggota ?? 0 }} dari {{ $kapasitas }} tempat terisi.
        </p>
    </div>

    <!-- Antrean keanggotaan -->
    <div class="bg-white border border-brand-border rounded-[20px] p-6 shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">
        <h3 class="text-[19px] font-semibold text-brand-purple tracking-[-0.5px]">Antrean keanggotaan</h3>

        <!-- Pencarian -->
        <div class="relative w-full">
            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                <img src="{{ asset('assets/icons/search.svg') }}" class="w-[17px] h-[17px] opacity-60" alt="Cari">
            </div>
            <input
                type="text"
                id="searchPermintaanInput"
                placeholder="Cari alias anggota"
                class="w-full h-[44px] pl-10 pr-3.5 bg-white border border-brand-border rounded-[10px] text-[14px] text-brand-dark placeholder:text-brand-muted focus:outline-none focus:border-brand-purple focus:ring-2 focus:ring-brand-purpleLight"
            >
        </div>

        <!-- Tabel -->
        <div class="overflow-x-auto w-full">
            <table class="w-full min-w-[720px] border-collapse text-left">
                <thead>
                    <tr class="bg-brand-bg">
                        <th class="px-4 py-3 text-[12px] font-semibold text-brand-muted text-left rounded-l-[8px]">Alias</th>
                        <th class="px-4 py-3 text-[12px] font-semibold text-brand-muted text-left">Minat</th>
                        <th class="px-4 py-3 text-[12px] font-semibold text-brand-muted text-left">Diajukan</th>
                        <th class="px-4 py-3 text-[12px] font-semibold text-brand-muted text-left">Status</th>
                        <th class="px-4 py-3 text-[12px] font-semibold text-brand-muted text-left rounded-r-[8px]">Aksi</th>
                    </tr>
                </thead>
                <tbody id="permintaanTableBody">
                    @forelse($permintaan as $item)
                        <tr
                            class="border-b border-brand-border/60 cursor-pointer transition-colors hover:bg-brand-bg/60 {{ $loop->first ? 'bg-brand-purpleLight/40' : '' }}"
                            data-permintaan-row
                            data-id="{{ $item->id_keanggotaan }}"
                            data-alias="{{ $item->alias_code }}"
                            data-minat="{{ $item->minat ?? '-' }}"
                            data-pernyataan="{{ $item->pernyataan ?? 'Tidak ada pernyataan.' }}"
                        >
                            <td class="px-4 py-4 align-middle">
                                <span class="font-semibold text-brand-dark text-[13px]">{{ $item->alias_code }}</span>
                            </td>
                            <td class="px-4 py-4 align-middle text-[13px] text-brand-dark">{{ $item->minat ?? '-' }}</td>
                            <td class="px-4 py-4 align-middle text-[13px] text-brand-dark whitespace-nowrap">
                                {{ optional($item->created_at)->translatedFormat('j M · H.i') }}
                            </td>
                            <td class="px-4 py-4 align-middle">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[12px] font-semibold bg-brand-draftLight text-brand-draft">
                                    Menunggu
                                </span>
                            </td>
                            <td class="px-4 py-4 align-middle">
                                <div class="flex items-center gap-3 whitespace-nowrap">
                                    <button type="button" data-aksi="terima"
                                            class="text-[13px] font-semibold text-brand-purple hover:underline">
                                        Terima
                                    </button>
                                    <span class="text-brand-border">·</span>
                                    <button type="button" data-aksi="tolak"
                                            class="text-[13px] font-semibold text-[#9b4658] hover:underline">
                                        Tolak
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-8 text-brand-muted text-[13px]">
                                Belum ada permintaan yang menunggu untuk komunitas ini.
                            </td>
                        </tr>
                    @endforelse

                    <tr id="emptySearchRow" style="display: none;">
                        <td colspan="5" class="text-center py-8 text-brand-muted text-[13px]">
                            Tidak ada alias yang cocok dengan pencarian.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <p id="permintaanCounterText" class="text-[13px] text-brand-muted leading-[1.55]">
            {{ $permintaan->count() }} dari {{ $permintaan->count() }} permintaan · Alias komunitas tidak ditautkan ke alias laporan atau konsultasi.
        </p>
    </div>

    @if($pertama)
    <!-- Panel bawah -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">

        <!-- Tinjauan permintaan -->
        <div class="bg-white border border-brand-border rounded-[20px] p-6 shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">
            <h3 id="tinjauAliasTitle" class="text-[19px] font-semibold text-brand-purple tracking-[-0.5px]">
                Tinjauan permintaan · {{ $pertama->alias_code }}
            </h3>

            <div class="flex flex-col gap-1 leading-[1.55]">
                <span class="text-[12px] text-brand-muted">Komunitas tujuan</span>
                <span class="text-[14px] font-semibold text-brand-dark">{{ $komunitas->nama_komunitas }}</span>
            </div>

            <div class="flex flex-col gap-1 leading-[1.55]">
                <span class="text-[12px] text-brand-muted">Minat yang dipilih</span>
                <span id="tinjauMinatValue" class="text-[14px] font-semibold text-brand-dark">{{ $pertama->minat ?? '-' }}</span>
            </div>

            <p id="tinjauPernyataanValue" class="text-[13px] text-brand-dark leading-[1.55]">
                {{ $pertama->pernyataan ?? 'Tidak ada pernyataan.' }}
            </p>

            <div class="flex flex-wrap gap-2.5 pt-2">
                <button type="button" id="btnTinjauTerima"
                        class="h-[42px] px-5 bg-brand-purple text-white text-[13px] font-semibold rounded-[10px] hover:opacity-90 transition-opacity">
                    Terima anggota
                </button>
                <button type="button" id="btnTinjauTolak"
                        class="h-[42px] px-5 bg-white border border-[#e3c4cb] text-[#9b4658] text-[13px] font-semibold rounded-[10px] hover:bg-[#fbf3f4] transition-colors">
                    Tolak dengan alasan
                </button>
            </div>

            <p class="text-[13px] text-brand-muted leading-[1.55] pt-1 border-t border-brand-border/60">
                Keputusan belum dikirim. Status saat ini tetap Menunggu.
            </p>
        </div>

        <!-- Alasan penolakan -->
        <div class="bg-white border border-brand-border rounded-[20px] p-6 shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">
            <h3 class="text-[19px] font-semibold text-brand-purple tracking-[-0.5px]">Alasan jika ditolak / ditunda</h3>

            <div class="flex flex-col gap-1.5">
                <label for="alasanTolakInput" class="text-[13px] font-semibold text-brand-dark">
                    Alasan untuk pemohon <span class="text-brand-muted font-normal">· wajib jika menolak</span>
                </label>
                <textarea
                    id="alasanTolakInput"
                    rows="3"
                    placeholder="Pilih alasan yang jelas dan tidak menghakimi"
                    class="w-full p-3.5 bg-white border border-brand-border rounded-[10px] text-[14px] text-brand-dark leading-[1.55] placeholder:text-brand-muted focus:outline-none focus:border-brand-purple focus:ring-2 focus:ring-brand-purpleLight"
                ></textarea>
                <p id="alasanError" class="hidden text-[12px] text-red-600">Alasan wajib diisi jika menolak permintaan.</p>
                <p class="text-[12px] text-brand-muted leading-tight">
                    Jangan mendasarkan penolakan pada cerita sensitif atau meminta identitas asli.
                </p>
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="pilihanDukungan" class="text-[13px] font-semibold text-brand-dark">Pilihan dukungan lain</label>
                <div class="relative">
                    <select id="pilihanDukungan"
                            class="w-full min-h-[48px] pl-3.5 pr-9 bg-white border border-brand-border rounded-[10px] text-[14px] text-brand-dark appearance-none cursor-pointer focus:outline-none focus:border-brand-purple focus:ring-2 focus:ring-brand-purpleLight">
                        <option value="agenda">Tawarkan agenda komunitas berikutnya</option>
                        <option value="edukasi">Arahkan ke materi artikel edukasi</option>
                        <option value="antrean">Tawarkan antrean daftar tunggu sesi baru</option>
                    </select>
                    <div class="absolute inset-y-0 right-0 pr-3.5 flex items-center pointer-events-none">
                        <img src="{{ asset('assets/icons/chevron-down.svg') }}" class="w-4 h-4 opacity-60" alt="">
                    </div>
                </div>
            </div>

            <p class="text-[13px] text-brand-muted leading-[1.55] pt-1 border-t border-brand-border/60">
                Notifikasi hanya menyebut adanya pembaruan keanggotaan.
            </p>
        </div>
    </div>

    <!-- Form tersembunyi untuk menolak -->
    <form id="formTolak" method="POST" action="#" data-url-template="{{ $urlTolak }}" class="hidden">
        @csrf
        @method('PATCH')
        <input type="hidden" name="alasan_penolakan" id="formTolakAlasan">
        <input type="hidden" name="pilihan_dukungan" id="formTolakDukungan">
    </form>

    <!-- MODAL KONFIRMASI TERIMA -->
    <div id="modalKonfirmasiAnggota" class="hidden fixed inset-0 z-50 items-center justify-center bg-black/40 p-4">
        <div class="bg-white rounded-[20px] w-full max-w-[460px] p-6 shadow-xl flex flex-col gap-4">

            <div class="flex items-center gap-3">
                <div class="w-6 h-6 shrink-0">
                    <img src="{{ asset('assets/icons/shield-check.svg') }}" class="w-full h-full" alt="">
                </div>
                <h3 id="modalConfirmTitle" class="flex-1 text-[19px] font-semibold text-brand-purple tracking-[-0.5px]">
                    Terima anggota?
                </h3>
                <button type="button" data-close-modal class="p-1 hover:opacity-70 transition-opacity">
                    <img src="{{ asset('assets/icons/x.svg') }}" class="w-4 h-4" alt="Tutup">
                </button>
            </div>

            <p class="text-[13px] text-brand-dark leading-[1.55]">
                Alias <span id="modalConfirmAlias" class="font-semibold text-brand-purple"></span>
                akan bergabung ke {{ $komunitas->nama_komunitas }}.
                Kapasitas menjadi {{ ($komunitas->total_anggota ?? 0) + 1 }} dari {{ $kapasitas }} anggota.
                Tidak ada kontak pribadi yang dibagikan.
            </p>

            <div class="bg-brand-bg border border-brand-border rounded-[12px] p-3.5 flex flex-col gap-1">
                <span class="text-[12px] text-brand-muted">Notifikasi kepada pemohon</span>
                <span class="text-[14px] font-semibold text-brand-dark">
                    Status keanggotaanmu telah diperbarui. Lihat di platform.
                </span>
            </div>

            <form id="modalConfirmForm" method="POST" action="#" data-url-template="{{ $urlTerima }}"
                  class="flex items-center justify-end gap-2.5 pt-2">
                @csrf
                @method('PATCH')
                <button type="button" data-close-modal
                        class="h-[42px] px-5 bg-white border border-brand-border text-brand-purple text-[13px] font-semibold rounded-[10px] hover:bg-brand-bg transition-colors">
                    Batal
                </button>
                <button type="submit"
                        class="h-[42px] px-5 bg-brand-purple text-white text-[13px] font-semibold rounded-[10px] hover:opacity-90 transition-opacity">
                    Ya, terima anggota
                </button>
            </form>
        </div>
    </div>
    @endif

</div>
@endsection

@push('scripts')
<script>
(function () {
    const rows      = Array.from(document.querySelectorAll('[data-permintaan-row]'));
    const search    = document.getElementById('searchPermintaanInput');
    const emptyRow  = document.getElementById('emptySearchRow');
    const counter   = document.getElementById('permintaanCounterText');
    const total     = rows.length;

    // Panel tinjauan (hanya ada jika ada permintaan)
    const titleEl   = document.getElementById('tinjauAliasTitle');
    const minatEl   = document.getElementById('tinjauMinatValue');
    const pernyEl   = document.getElementById('tinjauPernyataanValue');
    const btnTerima = document.getElementById('btnTinjauTerima');
    const btnTolak  = document.getElementById('btnTinjauTolak');
    const alasan    = document.getElementById('alasanTolakInput');
    const alasanErr = document.getElementById('alasanError');
    const dukungan  = document.getElementById('pilihanDukungan');

    const modal      = document.getElementById('modalKonfirmasiAnggota');
    const modalTitle = document.getElementById('modalConfirmTitle');
    const modalAlias = document.getElementById('modalConfirmAlias');
    const modalForm  = document.getElementById('modalConfirmForm');
    const formTolak  = document.getElementById('formTolak');

    let aktif = rows[0] || null;

    function pilih(row) {
        if (!row || !titleEl) return;
        aktif = row;
        rows.forEach(r => r.classList.remove('bg-brand-purpleLight/40'));
        row.classList.add('bg-brand-purpleLight/40');
        titleEl.textContent = 'Tinjauan permintaan · ' + row.dataset.alias;
        minatEl.textContent = row.dataset.minat;
        pernyEl.textContent = row.dataset.pernyataan;
        alasanErr.classList.add('hidden');
    }

    function bukaModal(row) {
        if (!modal) return;
        modalTitle.textContent = 'Terima ' + row.dataset.alias + ' sebagai anggota?';
        modalAlias.textContent = row.dataset.alias;
        modalForm.action = modalForm.dataset.urlTemplate.replace('__ID__', row.dataset.id);
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function tutupModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function tolak(row) {
        if (!alasan.value.trim()) {
            alasanErr.classList.remove('hidden');
            alasan.classList.add('border-red-400');
            alasan.focus();
            return;
        }
        alasan.classList.remove('border-red-400');
        document.getElementById('formTolakAlasan').value   = alasan.value.trim();
        document.getElementById('formTolakDukungan').value = dukungan.value;
        formTolak.action = formTolak.dataset.urlTemplate.replace('__ID__', row.dataset.id);
        formTolak.submit();
    }

    // Klik baris / tombol di baris
    rows.forEach(function (row) {
        row.addEventListener('click', function (e) {
            const tombol = e.target.closest('[data-aksi]');
            pilih(row);
            if (!tombol) return;
            if (tombol.dataset.aksi === 'terima') bukaModal(row);
            if (tombol.dataset.aksi === 'tolak')  { alasan.focus(); alasan.scrollIntoView({ behavior: 'smooth', block: 'center' }); }
        });
    });

    // Tombol di panel tinjauan
    if (btnTerima) btnTerima.addEventListener('click', () => aktif && bukaModal(aktif));
    if (btnTolak)  btnTolak.addEventListener('click',  () => aktif && tolak(aktif));

    // Tutup modal
    if (modal) {
        modal.querySelectorAll('[data-close-modal]').forEach(b => b.addEventListener('click', tutupModal));
        modal.addEventListener('click', e => { if (e.target === modal) tutupModal(); });
        document.addEventListener('keydown', e => { if (e.key === 'Escape') tutupModal(); });
    }

    // Pencarian alias
    if (search) {
        search.addEventListener('input', function () {
            const q = this.value.trim().toLowerCase();
            let tampil = 0;
            rows.forEach(function (row) {
                const cocok = !q || row.dataset.alias.toLowerCase().includes(q);
                row.style.display = cocok ? '' : 'none';
                if (cocok) tampil++;
            });
            emptyRow.style.display = (total > 0 && tampil === 0) ? '' : 'none';
            counter.textContent = tampil + ' dari ' + total +
                ' permintaan · Alias komunitas tidak ditautkan ke alias laporan atau konsultasi.';
        });
    }
})();
</script>
@endpush
