/**
 * AMANKAN — Materi Psikoedukasi Interactivity (P08, P09, P10, P11)
 */

document.addEventListener('DOMContentLoaded', function () {
    initDaftarMateriP08();
    initFormMateriP10P11();
});

/* ==========================================================================
   1. P08 — DAFTAR MATERI PSIKOEDUKASI (FILTER, MODAL HAPUS, KARTU BAWAH)
   ========================================================================== */
function initDaftarMateriP08() {
    const searchInput = document.getElementById('materiSearchInput');
    const filterKategori = document.getElementById('materiFilterKategori');
    const filterStatus = document.getElementById('materiFilterStatus');

    if (!searchInput && !filterKategori && !filterStatus) return;

    const applyFilter = () => {
        const q = (searchInput ? searchInput.value : '').toLowerCase().trim();
        const kat = (filterKategori ? filterKategori.value : '').toLowerCase().trim();
        const stat = (filterStatus ? filterStatus.value : '').toLowerCase().trim();

        const rows = Array.from(document.querySelectorAll('.materi-table-row'));
        const emptyRow = document.getElementById('materiEmptyRow');
        const countLabel = document.getElementById('materiCountLabel');

        let visibleCount = 0;
        rows.forEach((row) => {
            const judul = (row.getAttribute('data-judul') || '').toLowerCase();
            const rowKat = (row.getAttribute('data-kategori') || '').toLowerCase();
            const rowStat = (row.getAttribute('data-status') || '').toLowerCase();

            const matchQ = !q || judul.includes(q) || rowKat.includes(q);
            const matchKat = !kat || rowKat === kat;
            const matchStat = !stat || rowStat === stat;

            const show = matchQ && matchKat && matchStat;
            row.style.display = show ? '' : 'none';
            if (show) visibleCount++;
        });

        if (emptyRow) {
            emptyRow.classList.toggle('hidden', visibleCount > 0);
        }
        if (countLabel) {
            countLabel.textContent = `${visibleCount} materi`;
        }
    };

    if (searchInput) searchInput.addEventListener('input', applyFilter);
    if (filterKategori) filterKategori.addEventListener('change', applyFilter);
    if (filterStatus) filterStatus.addEventListener('change', applyFilter);

    // Toggle tombol Publikasi pada kartu "Draf perlu dilengkapi" di P08
    const checkSiapPublikasi = document.getElementById('checkLampiranSiapP08');
    const btnQuickPublikasi = document.getElementById('btnQuickPublikasiP08');
    const noteQuickPublikasi = document.getElementById('noteQuickPublikasiP08');

    if (checkSiapPublikasi && btnQuickPublikasi) {
        const syncQuickBtn = () => {
            const ready = checkSiapPublikasi.checked;
            btnQuickPublikasi.disabled = !ready;
            btnQuickPublikasi.classList.toggle('opacity-50', !ready);
            btnQuickPublikasi.classList.toggle('cursor-not-allowed', !ready);
            if (noteQuickPublikasi) {
                noteQuickPublikasi.textContent = ready
                    ? 'Siap dipublikasikan setelah konfirmasi audience.'
                    : 'Publikasi belum tersedia sebelum isian dan lampiran lengkap.';
            }
        };
        checkSiapPublikasi.addEventListener('change', syncQuickBtn);
        syncQuickBtn();
    }
}

window.resetMateriFilter = function () {
    const searchInput = document.getElementById('materiSearchInput');
    const filterKategori = document.getElementById('materiFilterKategori');
    const filterStatus = document.getElementById('materiFilterStatus');

    if (searchInput) searchInput.value = '';
    if (filterKategori) filterKategori.value = '';
    if (filterStatus) filterStatus.value = '';

    if (searchInput) searchInput.dispatchEvent(new Event('input'));
};

/* Modal Hapus Materi (P08 & P11) */
window.openDeleteMateriModal = function (judul, status, actionUrl) {
    const modal = document.getElementById('modalDeleteMateri');
    const form = document.getElementById('formDeleteMateri');
    const titleEl = document.getElementById('deleteMateriTitle');
    const descEl = document.getElementById('deleteMateriDesc');
    const btnEl = document.getElementById('deleteMateriConfirmBtn');

    if (!modal || !form) return;

    form.setAttribute('action', actionUrl);
    const isDraft = status === 'draft';

    if (titleEl) {
        titleEl.textContent = isDraft ? 'Hapus draf materi?' : 'Hapus materi psikoedukasi?';
    }
    if (descEl) {
        descEl.textContent = isDraft
            ? `Draf "${judul}" akan dihapus dari daftar. Materi ini belum terbit dan tidak terlihat oleh pengguna. Tindakan ini memerlukan konfirmasi.`
            : `Materi "${judul}" akan dihapus secara permanen dari pustaka materi psikoedukasi. Tindakan ini memerlukan konfirmasi.`;
    }
    if (btnEl) {
        btnEl.textContent = isDraft ? 'Ya, hapus draf' : 'Ya, hapus materi';
    }

    modal.classList.remove('hidden');
    modal.classList.add('flex');
};

window.closeDeleteMateriModal = function () {
    const modal = document.getElementById('modalDeleteMateri');
    if (!modal) return;
    modal.classList.add('hidden');
    modal.classList.remove('flex');
};

/* Modal Arsipkan Materi (P08 & P09) */
window.openArchiveMateriModal = function (judul, status, actionUrl) {
    const modal = document.getElementById('modalArchiveMateri');
    const form = document.getElementById('formArchiveMateri');
    const descEl = document.getElementById('archiveMateriDesc');

    if (!modal || !form) return;
    form.setAttribute('action', actionUrl);

    if (descEl) {
        const statusLabel = status === 'terbit' ? 'Terbit' : 'Draf';
        descEl.textContent = `${judul} tidak lagi ditampilkan di pustaka pengguna setelah diarsipkan. Materi tetap tersimpan untuk pengelolaan. Status saat ini masih ${statusLabel}.`;
    }

    modal.classList.remove('hidden');
    modal.classList.add('flex');
};

window.closeArchiveMateriModal = function () {
    const modal = document.getElementById('modalArchiveMateri');
    if (!modal) return;
    modal.classList.add('hidden');
    modal.classList.remove('flex');
};

/* ==========================================================================
   2. P10 & P11 — FORM TAMBAH, EDIT, VALIDASI BERKAS 10 MB, & LIVE PREVIEW
   ========================================================================== */
function initFormMateriP10P11() {
    const inputJudul = document.getElementById('inputJudulMateri');
    const inputKategori = document.getElementById('inputKategoriMateri');
    const inputRingkasan = document.getElementById('inputRingkasanMateri');
    const inputIsi = document.getElementById('inputIsiMateri');
    const inputAudience = document.getElementById('inputAudienceMateri');
    const fileInput = document.getElementById('inputLampiranMateri');
    const dropzone = document.getElementById('materiDropzone');

    if (!inputJudul && !fileInput) return;

    const syncLivePreview = () => {
        const judul = (inputJudul && inputJudul.value.trim()) ? inputJudul.value.trim() : 'Menyampaikan kebutuhan dengan batas sehat';
        const kategori = (inputKategori && inputKategori.value) ? inputKategori.value : 'Relasi & komunikasi';
        const audience = (inputAudience && inputAudience.value) ? inputAudience.value : 'Pengguna AMANKAN';
        const isi = (inputIsi && inputIsi.value.trim()) ? inputIsi.value.trim() : '';
        const ringkasan = (inputRingkasan && inputRingkasan.value.trim())
            ? inputRingkasan.value.trim()
            : (isi ? isi.split('\n')[0].substring(0, 160) : 'Mengenali kebutuhan dan berlatih menyampaikannya dengan kalimat yang menghargai diri serta orang lain.');

        const prevJudul = document.getElementById('prevJudulMateri');
        const prevKategori = document.getElementById('prevKategoriMateri');
        const prevRingkasan = document.getElementById('prevRingkasanMateri');
        const prevAudience = document.getElementById('prevAudienceMateri');

        if (prevJudul) prevJudul.textContent = judul;
        if (prevKategori) prevKategori.textContent = kategori;
        if (prevRingkasan) prevRingkasan.textContent = ringkasan;
        if (prevAudience) prevAudience.textContent = audience;

        // Sinkronisasi teks modal publikasi P11
        const pubModalDesc = document.getElementById('publishMateriModalDesc');
        const currentFileLabel = document.getElementById('currentLampiranName')?.getAttribute('data-filename') || 'lampiran materi';
        if (pubModalDesc) {
            pubModalDesc.textContent = `"${judul}" beserta ${currentFileLabel} akan terlihat oleh audience ${audience}. Status baru menjadi Terbit setelah konfirmasi, bukan saat melengkapi formulir.`;
        }

        // Sinkronisasi modal pratinjau penuh
        const modalPrevJudul = document.getElementById('modalPrevJudulMateri');
        const modalPrevKategori = document.getElementById('modalPrevKategoriMateri');
        const modalPrevRingkasan = document.getElementById('modalPrevRingkasanMateri');
        const modalPrevIsi = document.getElementById('modalPrevIsiMateri');

        if (modalPrevJudul) modalPrevJudul.textContent = judul;
        if (modalPrevKategori) modalPrevKategori.textContent = kategori;
        if (modalPrevRingkasan) modalPrevRingkasan.textContent = ringkasan;
        if (modalPrevIsi) modalPrevIsi.innerText = isi || 'Belum ada isi materi.';
    };

    [inputJudul, inputKategori, inputRingkasan, inputIsi, inputAudience].forEach((el) => {
        if (el) {
            el.addEventListener('input', syncLivePreview);
            el.addEventListener('change', syncLivePreview);
        }
    });

    if (fileInput) {
        fileInput.addEventListener('change', function () {
            handleLampiranValidation(this);
        });
    }

    if (dropzone && fileInput) {
        ['dragenter', 'dragover'].forEach((evtName) => {
            dropzone.addEventListener(evtName, (e) => {
                e.preventDefault();
                e.stopPropagation();
                dropzone.classList.add('dragover');
            });
        });
        ['dragleave', 'drop'].forEach((evtName) => {
            dropzone.addEventListener(evtName, (e) => {
                e.preventDefault();
                e.stopPropagation();
                dropzone.classList.remove('dragover');
            });
        });
        dropzone.addEventListener('drop', (e) => {
            if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files.length > 0) {
                fileInput.files = e.dataTransfer.files;
                handleLampiranValidation(fileInput);
            }
        });
    }

    syncLivePreview();
}

function handleLampiranValidation(fileInput) {
    const errorBox = document.getElementById('lampiranErrorBox');
    const errorDetail = document.getElementById('lampiranErrorDetail');
    const chosenLabel = document.getElementById('lampiranChosenLabel');
    const prevLampiranStatus = document.getElementById('prevLampiranStatus');
    const currentFileEl = document.getElementById('currentLampiranName');

    if (!fileInput.files || !fileInput.files[0]) {
        return;
    }

    const file = fileInput.files[0];
    const maxBytes = 10 * 1024 * 1024; // 10 MB
    const allowedExt = ['pdf', 'jpg', 'jpeg', 'png'];
    const ext = (file.name.split('.').pop() || '').toLowerCase();

    if (file.size > maxBytes || !allowedExt.includes(ext)) {
        const sizeMb = (file.size / (1024 * 1024)).toFixed(1);
        if (errorBox) errorBox.classList.remove('hidden');
        if (errorDetail) {
            if (file.size > maxBytes) {
                errorDetail.textContent = `${file.name} · ${sizeMb} MB melebihi batas 10 MB. Kompres berkas atau pilih PDF, JPG, PNG lain. Berkas ini belum dilampirkan.`;
            } else {
                errorDetail.textContent = `${file.name} memiliki format yang tidak didukung. Pilih berkas PDF, JPG, atau PNG maksimal 10 MB. Berkas ini belum dilampirkan.`;
            }
        }
        fileInput.value = '';
        return;
    }

    // Berkas valid
    if (errorBox) errorBox.classList.add('hidden');
    const sizeKb = Math.max(1, Math.round(file.size / 1024));
    const sizeText = sizeKb >= 1024 ? `${(sizeKb / 1024).toFixed(1)} MB` : `${sizeKb} KB`;
    const extUpper = ext.toUpperCase();

    if (chosenLabel) {
        chosenLabel.textContent = `${file.name} · ${sizeText} · Siap digunakan`;
    }
    if (prevLampiranStatus) {
        prevLampiranStatus.textContent = `${file.name} · ${extUpper} · ${sizeText}`;
    }
    if (currentFileEl) {
        currentFileEl.setAttribute('data-filename', file.name);
    }
}

/* Modal Preview Materi di P10 & P11 */
window.openPreviewMateriModal = function () {
    const modal = document.getElementById('modalPreviewMateri');
    if (!modal) return;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
};

window.closePreviewMateriModal = function () {
    const modal = document.getElementById('modalPreviewMateri');
    if (!modal) return;
    modal.classList.add('hidden');
    modal.classList.remove('flex');
};

/* Modal Konfirmasi Publikasikan Materi di P11 */
window.openPublishMateriModal = function () {
    const form = document.getElementById('formEditMateri');
    if (form && !form.checkValidity()) {
        form.reportValidity();
        return;
    }

    const modal = document.getElementById('modalPublishMateri');
    if (!modal) return;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
};

window.closePublishMateriModal = function () {
    const modal = document.getElementById('modalPublishMateri');
    if (!modal) return;
    modal.classList.add('hidden');
    modal.classList.remove('flex');
};

window.confirmPublishMateriSubmit = function () {
    const checkConfirm = document.getElementById('checkConfirmPublishModal');
    if (checkConfirm && !checkConfirm.checked) {
        checkConfirm.focus();
        alert('Mohon centang konfirmasi audience dan kerahasiaan data sebelum mempublikasikan materi.');
        return;
    }

    const form = document.getElementById('formEditMateri');
    const actionInput = document.getElementById('editMateriAction');
    if (!form || !actionInput) return;

    actionInput.value = 'publish';
    form.submit();
};

/* Modal Pratinjau PDF Contoh di P09 bila berkas fisik adalah data contoh seeder */
window.openSamplePdfModal = function () {
    const modal = document.getElementById('modalSamplePdf');
    if (!modal) return;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
};

window.closeSamplePdfModal = function () {
    const modal = document.getElementById('modalSamplePdf');
    if (!modal) return;
    modal.classList.add('hidden');
    modal.classList.remove('flex');
};

