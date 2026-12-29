/**
 * AMANKAN — Target Pribadi Pengguna (Daftar, Update Progres, Tambah, Edit)
 * Figma Nodes: 295-1098, 295-1628, 295-1365
 */

document.addEventListener('DOMContentLoaded', function () {
    // 1. Panel Update Progres (Halaman Index)
    const updatePanel = document.getElementById('panelUpdateProgres');
    const updateForm = document.getElementById('formUpdateProgres');
    const updateBadge = document.getElementById('updateTargetBadge');
    const inputProgres = document.getElementById('inputProgresSaatIni');
    const inputTotalDisplay = document.getElementById('inputTotalTargetDisplay');
    const inputCatatan = document.getElementById('inputCatatanLangkah');
    const calcFormulaText = document.getElementById('calcFormulaText');
    const progresValidationBox = document.getElementById('progresValidationBox');
    const progresValidationMsg = document.getElementById('progresValidationMsg');
    const btnBatalProgres = document.getElementById('btnBatalProgres');
    const targetCards = Array.from(document.querySelectorAll('.target-panel[data-target-id]'));

    let activeTotal = updateForm ? parseInt(updateForm.dataset.total || '1', 10) : 1;
    let activeSatuan = updateForm ? (updateForm.dataset.satuan || 'hari') : 'hari';
    let initialProgres = inputProgres ? parseInt(inputProgres.value || '0', 10) : 0;

    function updateCalcText() {
        if (!inputProgres || !calcFormulaText) return;
        const val = parseInt(inputProgres.value || '0', 10);
        const safeTotal = Math.max(1, activeTotal);
        const pct = Math.min(100, Math.max(0, Math.round((val / safeTotal) * 100)));

        calcFormulaText.textContent = `${isNaN(val) ? 0 : val} ÷ ${safeTotal} × 100 = ${pct}%. Perbarui hanya langkah yang sudah kamu lakukan.`;

        const isOutOfRange = isNaN(val) || val < 0 || val > safeTotal;
        inputProgres.classList.toggle('is-invalid', isOutOfRange);

        if (progresValidationBox && progresValidationMsg) {
            if (isOutOfRange) {
                progresValidationBox.classList.add('visible');
                progresValidationMsg.textContent = `Progres tidak boleh melebihi total ${safeTotal} ${activeSatuan.toLowerCase()}. Masukkan angka 0–${safeTotal}.`;
            } else {
                progresValidationBox.classList.remove('visible');
            }
        }
    }

    if (inputProgres) {
        inputProgres.addEventListener('input', updateCalcText);
    }

    document.querySelectorAll('[data-open-update]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const card = this.closest('.target-panel[data-target-id]');
            if (!card || !updateForm) return;

            targetCards.forEach(function (c) {
                c.classList.remove('is-active-target');
            });
            card.classList.add('is-active-target');

            const judul = card.dataset.judul || '';
            const total = parseInt(card.dataset.total || '1', 10);
            const progres = parseInt(card.dataset.progres || '0', 10);
            const satuan = card.dataset.satuan || 'Hari';
            const catatan = card.dataset.catatan || '';
            const progresUrl = card.dataset.progresUrl || '#';

            activeTotal = total;
            activeSatuan = satuan;
            initialProgres = progres;

            updateForm.action = progresUrl;
            updateForm.dataset.total = String(total);
            updateForm.dataset.satuan = satuan;

            if (updateBadge) updateBadge.textContent = judul;
            if (inputProgres) inputProgres.value = progres;
            if (inputTotalDisplay) inputTotalDisplay.value = `${total} ${satuan.toLowerCase()}`;
            if (inputCatatan) inputCatatan.value = catatan;

            updateCalcText();

            if (updatePanel) {
                updatePanel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        });
    });

    if (updateForm) {
        updateForm.addEventListener('submit', function (e) {
            const val = inputProgres ? parseInt(inputProgres.value || '0', 10) : 0;
            if (isNaN(val) || val < 0 || val > activeTotal) {
                e.preventDefault();
                updateCalcText();
                if (inputProgres) inputProgres.focus();
            }
        });
    }

    if (btnBatalProgres) {
        btnBatalProgres.addEventListener('click', function () {
            if (inputProgres) inputProgres.value = initialProgres;
            updateCalcText();
        });
    }

    // 2. Modal Konfirmasi Hapus Target
    const modalHapus = document.getElementById('modalHapusTarget');
    const modalHapusDesc = document.getElementById('modalHapusTargetDesc');
    const formHapus = document.getElementById('formHapusTarget');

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

    document.querySelectorAll('[data-delete-target]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const judul = this.dataset.judul || 'target ini';
            const deleteUrl = this.dataset.deleteUrl || '#';

            if (modalHapusDesc) {
                modalHapusDesc.textContent = `Target "${judul}" dan riwayat progresnya akan dihapus permanen. Jurnalmu tidak ikut terhapus.`;
            }
            if (formHapus) {
                formHapus.action = deleteUrl;
            }
            openModal(modalHapus);
        });
    });

    document.querySelectorAll('[data-close-modal]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            closeModal(document.getElementById(this.getAttribute('data-close-modal')));
        });
    });

    if (modalHapus) {
        modalHapus.addEventListener('click', function (e) {
            if (e.target === modalHapus) closeModal(modalHapus);
        });
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeModal(modalHapus);
    });

    // 3. Kalkulasi Live pada Halaman Tambah & Edit Target
    const formTarget = document.getElementById('formTargetDiri');
    const fieldTotal = document.getElementById('totalLangkah');
    const fieldProgres = document.getElementById('progresSaatIni');
    const fieldSatuan = document.getElementById('satuanTarget');
    const liveSummaryText = document.getElementById('liveTargetProgressSummary');
    const liveProgresError = document.getElementById('liveProgresError');

    function syncFormSummary() {
        if (!fieldTotal || !fieldProgres || !liveSummaryText) return;

        const total = Math.max(1, parseInt(fieldTotal.value || '1', 10));
        const progres = Math.max(0, parseInt(fieldProgres.value || '0', 10));
        const satuan = fieldSatuan ? fieldSatuan.value.toLowerCase() : 'hari';
        const pct = Math.min(100, Math.round((progres / total) * 100));

        liveSummaryText.textContent = `${progres} dari ${total} ${satuan} · ${pct}%`;

        const invalid = progres > total;
        fieldProgres.classList.toggle('is-invalid', invalid);
        if (liveProgresError) {
            liveProgresError.style.display = invalid ? 'block' : 'none';
        }
    }

    [fieldTotal, fieldProgres, fieldSatuan].forEach(function (el) {
        if (el) {
            el.addEventListener('input', syncFormSummary);
            el.addEventListener('change', syncFormSummary);
        }
    });

    if (formTarget) {
        syncFormSummary();
        formTarget.addEventListener('submit', function (e) {
            const total = fieldTotal ? parseInt(fieldTotal.value || '0', 10) : 0;
            const progres = fieldProgres ? parseInt(fieldProgres.value || '0', 10) : 0;
            if (total < 1 || progres < 0 || progres > total) {
                e.preventDefault();
                syncFormSummary();
                if (fieldProgres) fieldProgres.focus();
            }
        });
    }

    // 4. Tutup Alert Flash
    document.querySelectorAll('.target-alert-close').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const box = this.closest('.target-alert');
            if (box) box.remove();
        });
    });
});
