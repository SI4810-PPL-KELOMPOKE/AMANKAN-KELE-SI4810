@php $kodeHapus = \App\Models\CatatanKonsultasi::kodeSesi($catatan->permintaan); @endphp

<dialog id="dialogHapusCatatan" aria-labelledby="dialogHapusJudul"
        class="rounded-[20px] p-0 w-[calc(100%-32px)] max-w-[640px] shadow-[0_20px_60px_rgba(52,44,56,0.25)] backdrop:bg-[rgba(52,44,56,0.45)]"
        @if($errors->has('alasan_penghapusan')) data-buka-otomatis @endif>
    <form method="POST" action="{{ route('psikolog.catatan.destroy', $catatan->id_catatan) }}" class="p-[24px] flex flex-col gap-[14px]">
        @csrf
        @method('DELETE')
        <div class="flex items-start justify-between gap-[12px]">
            <h2 id="dialogHapusJudul" class="text-[20px] font-semibold text-brand-purple tracking-[-0.6px]">Hapus catatan {{ $kodeHapus }}?</h2>
            <button type="button" data-tutup-dialog aria-label="Tutup" class="text-[20px] leading-none text-brand-muted">&times;</button>
        </div>
        <p class="text-[13px] leading-[1.6]">
            Catatan sesi {{ \App\Models\CatatanKonsultasi::aliasSesi($catatan->permintaan) }} akan dihapus. Tindakan ini tidak membatalkan sesi.
            Alasan, penulis, dan waktu penghapusan tetap dicatat untuk audit.
        </p>
        <label class="flex flex-col gap-[8px]">
            <span class="text-[13px] font-semibold">Alasan penghapusan · wajib</span>
            <input type="text" name="alasan_penghapusan" maxlength="255" required minlength="5"
                   value="{{ old('alasan_penghapusan') }}"
                   class="w-full min-h-[44px] px-[14px] rounded-[12px] border border-brand-border text-[13px] focus:outline-none focus:border-brand-purple"
                   placeholder="Contoh: catatan tersimpan ganda">
            @error('alasan_penghapusan')<span class="text-[12px] text-[#9b2c45]">{{ $message }}</span>@enderror
        </label>
        <div class="flex justify-end gap-[10px]">
            <button type="button" data-tutup-dialog
                    class="inline-flex items-center min-h-[42px] px-[18px] rounded-[12px] border border-brand-border bg-white text-[13px] font-semibold">Batal</button>
            <button type="submit"
                    class="inline-flex items-center min-h-[42px] px-[18px] rounded-[12px] bg-[#9b2c45] text-white text-[13px] font-semibold hover:opacity-90">Ya, hapus catatan</button>
        </div>
    </form>
</dialog>

@push('scripts')
<script>
    document.querySelectorAll('[data-buka-dialog]').forEach((tombol) => {
        tombol.addEventListener('click', () => {
            const dialog = document.getElementById(tombol.dataset.bukaDialog);
            if (dialog && dialog.showModal) dialog.showModal();
        });
    });
    document.querySelectorAll('[data-tutup-dialog]').forEach((tombol) => {
        tombol.addEventListener('click', () => tombol.closest('dialog').close());
    });
    document.querySelectorAll('dialog[data-buka-otomatis]').forEach((dialog) => {
        if (dialog.showModal) dialog.showModal();
    });
</script>
@endpush
