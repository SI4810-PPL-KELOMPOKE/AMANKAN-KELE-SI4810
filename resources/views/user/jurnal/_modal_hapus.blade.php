<!-- Modal Konfirmasi Hapus Jurnal Permanen -->
<div id="modalHapusJurnal" class="jurnal-modal-backdrop" role="dialog" aria-modal="true" aria-hidden="true" aria-labelledby="modalHapusTitle">
    <div class="jurnal-modal-frame">
        <div class="jurnal-modal-card">
            <div class="jurnal-modal-header">
                <h2 id="modalHapusTitle" class="jurnal-modal-title">Hapus jurnal permanen?</h2>
                <button type="button" class="jurnal-modal-close" data-close-modal="modalHapusJurnal" aria-label="Tutup">
                    <img src="{{ asset('assets/icons/x.svg') }}" alt="">
                </button>
            </div>
            <p id="modalHapusDesc" class="jurnal-modal-desc">
                Catatan beserta isi dan perasaannya akan dihapus. Tindakan ini tidak dapat dibatalkan; salinan catatan tidak akan tersedia di daftar.
            </p>
            <form id="formHapusJurnal" method="POST" action="#" class="jurnal-modal-actions">
                @csrf
                @method('DELETE')
                <button type="button" class="btn-jurnal-outline" data-close-modal="modalHapusJurnal">
                    Batal
                </button>
                <button type="submit" class="btn-jurnal-danger-soft">
                    Hapus permanen
                </button>
            </form>
        </div>
    </div>
</div>
