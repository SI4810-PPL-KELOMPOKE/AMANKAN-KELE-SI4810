/**
 * AMANKAN — Jurnal Pribadi Pengguna (Daftar, Lihat, Tambah, Edit)
 * Figma Nodes: 295-403, 295-584, 295-743, 295-915
 */

document.addEventListener('DOMContentLoaded', function () {
    // 1. Filter & Pencarian Daftar Jurnal (Halaman Index)
    const searchInput = document.getElementById('searchJurnal');
    const perasaanFilter = document.getElementById('filterPerasaan');
    const rentangFilter = document.getElementById('filterRentang');
    const btnCari = document.getElementById('btnCariJurnal');
    const btnResetTop = document.getElementById('btnResetJurnalTop');
    const btnResetEmpty = document.getElementById('btnResetJurnalEmpty');

    const rows = Array.from(document.querySelectorAll('.jurnal-table-row[data-judul]'));
    const countBadge = document.getElementById('jurnalCountBadge');
    const counterText = document.getElementById('jurnalCounterText');
    const searchResultSection = document.getElementById('hasilPencarianSection');
    const activeFilterText = document.getElementById('activeFilterText');

    function matchesDateRange(dateStr, rangeVal) {
        if (!rangeVal || !dateStr) return true;
        const entryDate = new Date(dateStr + 'T00:00:00');
        const today = new Date();
        today.setHours(0, 0, 0, 0);

        if (rangeVal === '7d') {
            const limit = new Date(today);
            limit.setDate(today.getDate() - 7);
            return entryDate >= limit;
        }
        if (rangeVal === '30d') {
            const limit = new Date(today);
            limit.setDate(today.getDate() - 30);
            return entryDate >= limit;
        }
        if (rangeVal === 'month') {
            return (
                entryDate.getFullYear() === today.getFullYear() &&
                entryDate.getMonth() === today.getMonth()
            );
        }
        return true;
    }

    function applyJurnalFilters() {
        if (!rows.length) return;

        const keyword = searchInput ? searchInput.value.toLowerCase().trim() : '';
        const perasaan = perasaanFilter ? perasaanFilter.value.toLowerCase().trim() : '';
        const rentang = rentangFilter ? rentangFilter.value : '';

        let visibleCount = 0;

        rows.forEach(function (row) {
            const judul = (row.dataset.judul || '').toLowerCase();
            const isi = (row.dataset.isi || '').toLowerCase();
            const rowPerasaan = (row.dataset.perasaan || '').toLowerCase();
            const rowTanggal = row.dataset.tanggal || '';

            const matchKeyword = keyword === '' || judul.includes(keyword) || isi.includes(keyword);
            const matchPerasaan = perasaan === '' || rowPerasaan === perasaan;
            const matchTanggal = matchesDateRange(rowTanggal, rentang);

            const show = matchKeyword && matchPerasaan && matchTanggal;
            row.style.display = show ? 'grid' : 'none';
            if (show) visibleCount++;
        });

        const total = rows.length;
        if (countBadge) {
            countBadge.textContent = `${visibleCount} catatan pribadi`;
        }
        if (counterText) {
            counterText.textContent = `Menampilkan ${visibleCount} dari ${total} jurnal · Urutan terbaru`;
        }

        if (searchResultSection) {
            const isEmpty = visibleCount === 0;
            searchResultSection.style.display = isEmpty ? 'flex' : 'none';

            if (activeFilterText && isEmpty) {
                const keywordLabel = keyword !== '' ? `Kata kunci: ${searchInput.value.trim()}` : 'Semua kata kunci';
                const perasaanLabel = perasaan !== '' ? perasaanFilter.options[perasaanFilter.selectedIndex].text : 'Semua perasaan';
                const rentangLabel = rentang !== '' ? rentangFilter.options[rentangFilter.selectedIndex].text : 'Semua tanggal';
                activeFilterText.textContent = `${keywordLabel} · ${perasaanLabel} · ${rentangLabel}`;
            }
        }
    }

    function resetJurnalFilters() {
        if (searchInput) searchInput.value = '';
        if (perasaanFilter) perasaanFilter.value = '';
        if (rentangFilter) rentangFilter.value = '';
        applyJurnalFilters();
    }

    if (searchInput) searchInput.addEventListener('input', applyJurnalFilters);
    if (perasaanFilter) perasaanFilter.addEventListener('change', applyJurnalFilters);
    if (rentangFilter) rentangFilter.addEventListener('change', applyJurnalFilters);
    if (btnCari) btnCari.addEventListener('click', applyJurnalFilters);
    if (btnResetTop) btnResetTop.addEventListener('click', resetJurnalFilters);
    if (btnResetEmpty) btnResetEmpty.addEventListener('click', resetJurnalFilters);

    // 2. Hitung Kata Real-Time & Validasi Form (Tambah / Edit)
    const formJurnal = document.getElementById('formJurnal');
    const judulInput = document.getElementById('judulDiary');
    const tanggalInput = document.getElementById('tanggalDiary');
    const isiTextarea = document.getElementById('isiDiary');
    const wordCounterEl = document.getElementById('jurnalWordCounter');
    const formValidationAlert = document.getElementById('jurnalValidationAlert');
    const judulErrorEl = document.getElementById('judulDiaryError');
    const isiErrorEl = document.getElementById('isiDiaryError');
    const statusBannerEdit = document.getElementById('statusPenyuntinganBadge');

    let isFormDirty = false;

    function updateWordCount() {
        if (!isiTextarea || !wordCounterEl) return;
        const text = isiTextarea.value.trim();
        const count = text === '' ? 0 : text.split(/\s+/).length;
        const suffix = wordCounterEl.dataset.suffix || 'Hanya kamu yang dapat melihat';
        wordCounterEl.textContent = `${count} kata · ${suffix}`;
    }

    if (isiTextarea) {
        updateWordCount();
        isiTextarea.addEventListener('input', function () {
            isFormDirty = true;
            updateWordCount();
            if (isiTextarea.value.trim().length >= 3) {
                isiTextarea.classList.remove('is-invalid');
                if (isiErrorEl) isiErrorEl.style.display = 'none';
            }
        });
    }

    if (judulInput) {
        judulInput.addEventListener('input', function () {
            isFormDirty = true;
            if (judulInput.value.trim() !== '') {
                judulInput.classList.remove('is-invalid');
                if (judulErrorEl) judulErrorEl.style.display = 'none';
            }
        });
    }

    if (tanggalInput) {
        tanggalInput.addEventListener('change', function () {
            isFormDirty = true;
        });
    }

    document.querySelectorAll('.perasaan-pill-radio').forEach(function (radio) {
        radio.addEventListener('change', function () {
            isFormDirty = true;
        });
    });

    if (formJurnal) {
        formJurnal.addEventListener('submit', function (e) {
            let valid = true;

            if (judulInput && judulInput.value.trim() === '') {
                valid = false;
                judulInput.classList.add('is-invalid');
                if (judulErrorEl) judulErrorEl.style.display = 'block';
            }

            if (isiTextarea && isiTextarea.value.trim().length < 3) {
                valid = false;
                isiTextarea.classList.add('is-invalid');
                if (isiErrorEl) isiErrorEl.style.display = 'block';
            }

            if (!valid) {
                e.preventDefault();
                if (formValidationAlert) {
                    formValidationAlert.classList.add('visible');
                    formValidationAlert.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                }
            }
        });
    }

    // 3. Kontrol Modal (Tinggalkan Draf / Batalkan Perubahan / Hapus Permanen)
    function openModal(modal) {
        if (!modal) return;
        modal.classList.add('open');
        modal.setAttribute('aria-hidden', 'false');
    }

    function closeModal(modal) {
        if (!modal) return;
        modal.classList.remove('open');
        modal.setAttribute('aria-hidden', 'true');
    }

    document.querySelectorAll('[data-close-modal]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const target = document.getElementById(this.getAttribute('data-close-modal'));
            closeModal(target);
        });
    });

    document.querySelectorAll('.jurnal-modal-backdrop').forEach(function (backdrop) {
        backdrop.addEventListener('click', function (e) {
            if (e.target === backdrop) {
                closeModal(backdrop);
            }
        });
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('.jurnal-modal-backdrop.open').forEach(closeModal);
        }
    });

    // Tombol Batal pada Tambah / Edit
    const btnBatalForm = document.getElementById('btnBatalJurnal');
    const modalBatalForm = document.getElementById('modalBatalJurnal');
    const cancelFallbackUrl = btnBatalForm ? btnBatalForm.dataset.cancelUrl : null;

    if (btnBatalForm) {
        btnBatalForm.addEventListener('click', function () {
            if (isFormDirty || (judulInput && judulInput.value.trim() !== '' && modalBatalForm && modalBatalForm.dataset.mode === 'create')) {
                openModal(modalBatalForm);
            } else if (cancelFallbackUrl) {
                window.location.href = cancelFallbackUrl;
            }
        });
    }

    // Tombol Hapus (bisa dari tabel daftar, halaman lihat, atau halaman edit)
    const modalHapus = document.getElementById('modalHapusJurnal');
    const modalHapusDesc = document.getElementById('modalHapusDesc');
    const formHapus = document.getElementById('formHapusJurnal');

    document.querySelectorAll('[data-delete-jurnal]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const judul = this.dataset.judul || 'catatan ini';
            const deleteUrl = this.dataset.deleteUrl || '#';

            if (modalHapusDesc) {
                modalHapusDesc.textContent = `"${judul}" beserta isi dan perasaannya akan dihapus. Tindakan ini tidak dapat dibatalkan; salinan catatan tidak akan tersedia di daftar.`;
            }
            if (formHapus) {
                formHapus.action = deleteUrl;
            }
            openModal(modalHapus);
        });
    });

    // 4. Tutup Alert Flash
    document.querySelectorAll('.jurnal-alert-close').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const box = this.closest('.jurnal-alert');
            if (box) box.remove();
        });
    });

    if (statusBannerEdit && formJurnal) {
        formJurnal.addEventListener('input', function () {
            statusBannerEdit.textContent = 'Ada perubahan belum disimpan';
        });
    }
});
