@extends('layouts.admin')

@php
    $isEdit = !is_null($pertanyaan);
    $opsiText = '';
    if ($isEdit && !empty($pertanyaan->pilihan_jawaban)) {
        $decoded = json_decode($pertanyaan->pilihan_jawaban, true);
        $opsiText = is_array($decoded) ? implode("\n", $decoded) : $pertanyaan->pilihan_jawaban;
    }
@endphp

@section('title', ($isEdit ? 'Edit Pertanyaan' : 'Tambah Pertanyaan') . ' Laporan')

@section('content')
<div class="px-9 py-7 flex flex-col gap-6">

    <!-- Header Halaman -->
    <div class="flex items-center justify-between">
        <div class="flex flex-col gap-1">
            <p class="text-[12px] text-brand-muted">Admin / Tambah/edit pertanyaan / A03</p>
            <h1 class="text-[28px] font-bold text-brand-dark tracking-tight">{{ $isEdit ? 'Edit pertanyaan' : 'Tambah/edit pertanyaan' }}</h1>
            <p class="text-[13px] text-brand-muted">Pertanyaan tambahan pada formulir pelaporan kekerasan.</p>
        </div>
        <a href="{{ route('admin.pertanyaan.index') }}" class="px-4 py-2.5 rounded-xl border border-brand-border bg-white text-[12px] font-semibold text-brand-dark hover:bg-brand-bg">
            ← Kembali ke pengaturan pertanyaan
        </a>
    </div>

    <!-- Banner Field Inti Privasi Terkunci -->
    <div class="bg-brand-greenLight border border-[#d6e4da] rounded-2xl px-5 py-4 flex items-start gap-3.5">
        <img src="{{ asset('assets/icons/shield-check.svg') }}" alt="" class="w-5 h-5 mt-0.5 shrink-0">
        <div class="flex flex-col gap-0.5">
            <p class="text-[13px] font-semibold text-brand-dark">Field inti privasi terkunci</p>
            <p class="text-[12px] text-brand-muted">Bukti tidak dapat diwajibkan. Opsi anonim dan perlindungan identitas tidak bisa dihapus, diganti menjadi identitas terbuka, atau dipaksa nonanonim.</p>
        </div>
    </div>

    @if($errors->any())
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-[12px]">
            <p class="font-semibold mb-1">Periksa kembali isian formulir:</p>
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        method="POST"
        action="{{ $isEdit ? route('admin.pertanyaan.update', $pertanyaan->id_pertanyaan) : route('admin.pertanyaan.store') }}"
        class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start"
    >
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <!-- KOLOM KIRI: Form Rincian Pertanyaan (2/3 Lebar) -->
        <div class="lg:col-span-2 flex flex-col gap-6">
            <div class="bg-white border border-brand-border rounded-2xl p-6 flex flex-col gap-5">
                <div class="flex items-center justify-between">
                    <h2 class="text-[16px] font-bold text-brand-dark">Rincian pertanyaan</h2>
                    <span class="px-3 py-1 rounded-full bg-brand-draftLight text-brand-draft text-[11px] font-semibold">
                        Pertanyaan tambahan
                    </span>
                </div>

                <!-- Label Pertanyaan -->
                <div class="flex flex-col gap-1.5">
                    <label class="text-[12px] font-semibold text-brand-dark">Label pertanyaan · wajib</label>
                    <input
                        type="text"
                        name="teks_pertanyaan"
                        id="inputLabelPertanyaan"
                        value="{{ old('teks_pertanyaan', $pertanyaan->teks_pertanyaan ?? 'Dukungan apa yang kamu butuhkan saat ini?') }}"
                        required
                        placeholder="Contoh: Dukungan apa yang kamu butuhkan saat ini?"
                        class="h-11 px-4 rounded-xl border border-brand-border text-[13px] focus:outline-none focus:border-brand-purple"
                    >
                    <span class="text-[11px] text-brand-muted">Gunakan bahasa sederhana dan tidak menghakimi.</span>
                </div>

                <!-- Tipe Jawaban & Urutan Tampil -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label class="text-[12px] font-semibold text-brand-dark">Tipe jawaban · wajib</label>
                        @php $tipeSaatIni = old('tipe_isian', $pertanyaan->tipe_isian ?? 'checkbox'); @endphp
                        <select
                            name="tipe_isian"
                            id="selectTipeIsian"
                            class="h-11 px-3.5 rounded-xl border border-brand-border text-[13px] bg-white focus:outline-none focus:border-brand-purple"
                        >
                            <option value="checkbox" {{ $tipeSaatIni === 'checkbox' ? 'selected' : '' }}>Pilihan jamak (Checkbox)</option>
                            <option value="pilihan_ganda" {{ $tipeSaatIni === 'pilihan_ganda' ? 'selected' : '' }}>Pilihan tunggal (Radio / Dropdown)</option>
                            <option value="teks" {{ $tipeSaatIni === 'teks' ? 'selected' : '' }}>Teks singkat</option>
                            <option value="paragraf" {{ $tipeSaatIni === 'paragraf' ? 'selected' : '' }}>Teks panjang (Paragraf)</option>
                            <option value="tanggal" {{ $tipeSaatIni === 'tanggal' ? 'selected' : '' }}>Tanggal</option>
                            <option value="angka" {{ $tipeSaatIni === 'angka' ? 'selected' : '' }}>Angka</option>
                        </select>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label class="text-[12px] font-semibold text-brand-dark">Urutan tampil</label>
                        <input
                            type="number"
                            name="urutan"
                            min="1"
                            value="{{ old('urutan', $urutanBerikutnya ?? 7) }}"
                            class="h-11 px-4 rounded-xl border border-brand-border text-[13px] focus:outline-none focus:border-brand-purple"
                        >
                    </div>
                </div>

                <!-- Pilihan Jawaban (Satu Opsi per Baris) -->
                <div class="flex flex-col gap-1.5" id="wrapperPilihanJawaban">
                    <label class="text-[12px] font-semibold text-brand-dark">Pilihan jawaban · satu opsi per baris</label>
                    <textarea
                        name="pilihan_jawaban"
                        id="inputPilihanJawaban"
                        rows="4"
                        placeholder="Informasi pendampingan&#10;Dukungan psikologis&#10;Informasi bantuan hukum&#10;Belum tahu / ingin berdiskusi"
                        class="p-3.5 rounded-xl border border-brand-border text-[13px] focus:outline-none focus:border-brand-purple"
                    >{{ old('pilihan_jawaban', $opsiText ?: "Informasi pendampingan\nDukungan psikologis\nInformasi bantuan hukum\nBelum tahu / ingin berdiskusi") }}</textarea>
                </div>

                <!-- Wajib Diisi & Status Aktif -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1.5">
                        <label class="text-[12px] font-semibold text-brand-dark">Wajib diisi</label>
                        @php $wajibSaatIni = (int) old('wajib_diisi', $pertanyaan ? (int) $pertanyaan->wajib_diisi : 0); @endphp
                        <select name="wajib_diisi" id="selectWajibDiisi" class="h-11 px-3.5 rounded-xl border border-brand-border text-[13px] bg-white">
                            <option value="0" {{ $wajibSaatIni === 0 ? 'selected' : '' }}>Tidak · Opsional</option>
                            <option value="1" {{ $wajibSaatIni === 1 ? 'selected' : '' }}>Ya · Wajib diisi</option>
                        </select>
                        <span class="text-[11px] text-brand-muted">Jangan mewajibkan informasi tambahan yang tidak diperlukan.</span>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label class="text-[12px] font-semibold text-brand-dark">Status pertanyaan</label>
                        @php $aktifSaatIni = (int) old('status_aktif', $pertanyaan ? (int) $pertanyaan->status_aktif : 1); @endphp
                        <select name="status_aktif" class="h-11 px-3.5 rounded-xl border border-brand-border text-[13px] bg-white">
                            <option value="1" {{ $aktifSaatIni === 1 ? 'selected' : '' }}>Aktif (Tampil di formulir pengguna)</option>
                            <option value="0" {{ $aktifSaatIni === 0 ? 'selected' : '' }}>Draf / Nonaktif</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Kartu Aturan yang Dilindungi -->
            <div class="bg-white border border-brand-border rounded-2xl p-6 flex flex-col gap-3">
                <h3 class="text-[16px] font-bold text-brand-dark">Aturan yang dilindungi</h3>

                <div class="flex items-center justify-between h-10 px-4 rounded-xl bg-brand-bg border border-brand-border text-[12px]">
                    <span class="text-brand-dark font-medium">Bukti pendukung: Selalu opsional</span>
                    <span class="text-brand-muted">Terkunci</span>
                </div>
                <div class="flex items-center justify-between h-10 px-4 rounded-xl bg-brand-bg border border-brand-border text-[12px]">
                    <span class="text-brand-dark font-medium">Pilihan anonim: Tetap tersedia · Identitas terlindungi</span>
                    <span class="text-brand-muted">Terkunci</span>
                </div>
                <div class="flex items-center justify-between h-10 px-4 rounded-xl bg-brand-bg border border-brand-border text-[12px]">
                    <span class="text-brand-dark font-medium">Field inti laporan: Jenis, tanggal, wilayah, kronologi tetap tersedia</span>
                    <span class="text-brand-muted">Terkunci</span>
                </div>
            </div>
        </div>

        <!-- KOLOM KANAN: Pratinjau untuk Pelapor & Tombol Simpan -->
        <div class="flex flex-col gap-5 sticky top-6">
            <div class="bg-white border border-brand-border rounded-2xl p-6 flex flex-col gap-4">
                <h3 class="text-[16px] font-bold text-brand-dark">Pratinjau untuk pelapor</h3>

                <p id="previewLabel" class="text-[14px] font-bold text-brand-dark">
                    {{ old('teks_pertanyaan', $pertanyaan->teks_pertanyaan ?? 'Dukungan apa yang kamu butuhkan saat ini?') }}
                </p>

                <div>
                    <span id="previewBadgeWajib" class="px-3 py-1 rounded-full bg-brand-purpleLight text-brand-purple text-[11px] font-semibold">
                        {{ ($pertanyaan && $pertanyaan->wajib_diisi) ? 'Wajib diisi' : 'Opsional' }}
                    </span>
                </div>

                <p class="text-[12px] text-brand-muted">
                    Pilih yang terasa sesuai. Kamu boleh melewati pertanyaan ini atau mengubah kebutuhanmu nanti.
                </p>

                <div id="previewOpsiContainer" class="flex flex-col gap-2 text-[13px] text-brand-dark"></div>
            </div>

            <div class="bg-white border border-brand-border rounded-2xl p-6 flex flex-col gap-4">
                <h3 class="text-[16px] font-bold text-brand-dark">Simpan pertanyaan</h3>

                <label class="flex items-start gap-2.5 text-[12px] text-brand-dark cursor-pointer">
                    <input type="checkbox" required checked class="mt-0.5 accent-brand-purple">
                    <span>Bahasa sudah ditinjau dan tidak meminta identitas sensitif.</span>
                </label>

                <div class="flex items-center gap-2.5">
                    <button type="submit" class="flex-1 h-11 bg-brand-purple text-white rounded-xl text-[13px] font-semibold hover:opacity-95">
                        {{ $isEdit ? 'Simpan perubahan' : 'Simpan pertanyaan' }}
                    </button>
                    <a href="{{ route('admin.pertanyaan.index') }}" class="px-4 h-11 rounded-xl border border-brand-border flex items-center justify-center text-[13px] font-semibold text-brand-dark hover:bg-brand-bg">
                        Batal
                    </a>
                </div>
            </div>
        </div>
    </form>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const inputLabel = document.getElementById('inputLabelPertanyaan');
    const selectTipe = document.getElementById('selectTipeIsian');
    const inputPilihan = document.getElementById('inputPilihanJawaban');
    const selectWajib = document.getElementById('selectWajibDiisi');
    const previewLabel = document.getElementById('previewLabel');
    const previewBadge = document.getElementById('previewBadgeWajib');
    const previewOpsi = document.getElementById('previewOpsiContainer');

    function renderPreview() {
        previewLabel.textContent = inputLabel.value.trim() || 'Tulis label pertanyaan...';
        previewBadge.textContent = selectWajib.value === '1' ? 'Wajib diisi' : 'Opsional';

        const tipe = selectTipe.value;
        previewOpsi.innerHTML = '';

        if (tipe === 'checkbox' || tipe === 'pilihan_ganda') {
            const baris = inputPilihan.value.split(/\r?\n/).map(s => s.trim()).filter(Boolean);
            baris.forEach((opsi, idx) => {
                const div = document.createElement('label');
                div.className = 'flex items-center gap-2.5 text-[13px] text-brand-dark';
                div.innerHTML = `<input type="${tipe === 'checkbox' ? 'checkbox' : 'radio'}" name="preview_opt" ${idx === 0 ? 'checked' : ''} class="accent-brand-purple"> <span>${opsi}</span>`;
                previewOpsi.appendChild(div);
            });
        } else if (tipe === 'paragraf') {
            previewOpsi.innerHTML = '<textarea rows="3" disabled placeholder="Pelapor menuliskan jawaban di sini..." class="w-full p-3 rounded-xl border border-brand-border bg-brand-bg text-[12px]"></textarea>';
        } else {
            previewOpsi.innerHTML = `<input type="${tipe === 'tanggal' ? 'date' : (tipe === 'angka' ? 'number' : 'text')}" disabled placeholder="Jawaban singkat pelapor..." class="w-full h-10 px-3 rounded-xl border border-brand-border bg-brand-bg text-[12px]">`;
        }
    }

    [inputLabel, selectTipe, inputPilihan, selectWajib].forEach(el => {
        if (el) el.addEventListener('input', renderPreview);
        if (el) el.addEventListener('change', renderPreview);
    });

    renderPreview();
});
</script>
@endpush
@endsection
