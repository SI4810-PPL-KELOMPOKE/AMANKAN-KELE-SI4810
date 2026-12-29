/**
 * AMANKAN — Artikel Edukasi Interactivity (A15, A16, U19, Katalog Edukasi)
 */

let currentPage = 1;
const rowsPerPage = 5;

document.addEventListener('DOMContentLoaded', function () {
    initDaftarArtikel();
    initEditorArtikel();
    initKatalogEdukasi();
});

/* ==========================================================================
   1. HALAMAN DAFTAR ARTIKEL EDUKASI (A15)
   ========================================================================== */
function initDaftarArtikel() {
    const searchInput = document.getElementById('searchInput');
    const filterKategori = document.getElementById('filterKategori');
    const filterStatus = document.getElementById('filterStatus');

    if (!searchInput && !filterKategori && !filterStatus) {
        return;
    }

    const triggerFilter = () => {
        currentPage = 1;
        applyArtikelFilter();
    };

    if (searchInput) searchInput.addEventListener('input', triggerFilter);
    if (filterKategori) filterKategori.addEventListener('change', triggerFilter);
    if (filterStatus) filterStatus.addEventListener('change', triggerFilter);

    applyArtikelFilter();
}

function applyArtikelFilter() {
    const searchInput = document.getElementById('searchInput');
    const filterKategori = document.getElementById('filterKategori');
    const filterStatus = document.getElementById('filterStatus');
    const rows = Array.from(document.querySelectorAll('.artikel-row'));
    const emptyStateRow = document.getElementById('emptySearchRow');
    const emptyStateCard = document.getElementById('emptySearchCard');
    const infoRange = document.getElementById('paginationInfo');
    const btnPrev = document.getElementById('btnPrevPage');
    const btnNext = document.getElementById('btnNextPage');

    if (!rows.length && !emptyStateRow) return;

    const q = (searchInput ? searchInput.value : '').toLowerCase().trim();
    const kat = (filterKategori ? filterKategori.value : '').toLowerCase().trim();
    const stat = (filterStatus ? filterStatus.value : '').toLowerCase().trim();

    const matchedRows = rows.filter((row) => {
        const judul = (row.getAttribute('data-judul') || '').toLowerCase();
        const penulis = (row.getAttribute('data-penulis') || '').toLowerCase();
        const rowKat = (row.getAttribute('data-kategori') || '').toLowerCase();
        const rowStat = (row.getAttribute('data-status') || '').toLowerCase();

        const matchQ = !q || judul.includes(q) || penulis.includes(q) || rowKat.includes(q);
        const matchKat = !kat || rowKat === kat;
        const matchStat = !stat || rowStat === stat;

        return matchQ && matchKat && matchStat;
    });

    const totalMatched = matchedRows.length;
    const totalPages = Math.max(1, Math.ceil(totalMatched / rowsPerPage));
    if (currentPage > totalPages) currentPage = totalPages;

    const startIdx = (currentPage - 1) * rowsPerPage;
    const endIdx = startIdx + rowsPerPage;

    rows.forEach((row) => {
        row.style.display = 'none';
    });

    matchedRows.slice(startIdx, endIdx).forEach((row) => {
        row.style.display = '';
    });

    if (totalMatched === 0) {
        if (emptyStateRow) emptyStateRow.classList.remove('hidden');
        if (emptyStateCard) emptyStateCard.classList.add('ring-2', 'ring-brand-purple/30');
        if (infoRange) infoRange.textContent = 'Menampilkan 0 dari 0 artikel';
    } else {
        if (emptyStateRow) emptyStateRow.classList.add('hidden');
        if (emptyStateCard) emptyStateCard.classList.remove('ring-2', 'ring-brand-purple/30');
        const showStart = startIdx + 1;
        const showEnd = Math.min(endIdx, totalMatched);
        if (infoRange) {
            infoRange.textContent = `Menampilkan ${showStart}–${showEnd} dari ${totalMatched} artikel`;
        }
    }

    if (btnPrev) {
        btnPrev.disabled = currentPage <= 1 || totalMatched === 0;
        btnPrev.classList.toggle('opacity-40', btnPrev.disabled);
        btnPrev.classList.toggle('cursor-not-allowed', btnPrev.disabled);
    }

    if (btnNext) {
        btnNext.disabled = currentPage >= totalPages || totalMatched === 0;
        btnNext.classList.toggle('opacity-40', btnNext.disabled);
        btnNext.classList.toggle('cursor-not-allowed', btnNext.disabled);
    }
}

window.changeArtikelPage = function (delta) {
    currentPage += delta;
    if (currentPage < 1) currentPage = 1;
    applyArtikelFilter();
};

window.resetArtikelFilter = function () {
    const searchInput = document.getElementById('searchInput');
    const filterKategori = document.getElementById('filterKategori');
    const filterStatus = document.getElementById('filterStatus');

    if (searchInput) searchInput.value = '';
    if (filterKategori) filterKategori.value = '';
    if (filterStatus) filterStatus.value = '';

    currentPage = 1;
    applyArtikelFilter();
};

window.toggleKelolaArsip = function () {
    const filterStatus = document.getElementById('filterStatus');
    if (!filterStatus) return;

    if (filterStatus.value === 'arsip') {
        filterStatus.value = '';
    } else {
        filterStatus.value = 'arsip';
    }
    currentPage = 1;
    applyArtikelFilter();
};

/* Modal Konfirmasi Hapus Artikel (A15) */
window.openDeleteModal = function (id, judul, status, actionUrl) {
    const modal = document.getElementById('modalDeleteArtikel');
    const form = document.getElementById('formDeleteArtikel');
    const titleEl = document.getElementById('deleteModalTitle');
    const descEl = document.getElementById('deleteModalDesc');
    const statusBoxEl = document.getElementById('deleteModalStatusInfo');
    const resultEl = document.getElementById('deleteModalResultInfo');
    const confirmBtnEl = document.getElementById('deleteModalConfirmBtn');

    if (!modal || !form) return;

    form.setAttribute('action', actionUrl);

    const isDraft = status === 'draft';
    const isTerbit = status === 'terbit';

    if (titleEl) {
        titleEl.textContent = isDraft ? 'Hapus draf artikel?' : 'Hapus artikel edukasi?';
    }
    if (descEl) {
        descEl.textContent = `Artikel "${judul}" akan dihapus dari daftar editorial. Tindakan ini tidak dapat dibatalkan.`;
    }
    if (statusBoxEl) {
        if (isDraft) {
            statusBoxEl.textContent = 'Status saat ini: Draf · Belum terlihat oleh pembaca. Untuk artikel yang sudah terbit, gunakan Arsip jika ingin menyembunyikan tanpa menghapus riwayat.';
        } else if (isTerbit) {
            statusBoxEl.textContent = 'Status saat ini: Terbit · Terlihat oleh pembaca. Pertimbangkan menggunakan fitur Arsip jika hanya ingin menyembunyikan artikel dari daftar publik.';
        } else {
            statusBoxEl.textContent = 'Status saat ini: Arsip · Tidak tampil di daftar publik. Menghapus artikel akan menghilangkan data secara permanen.';
        }
    }
    if (resultEl) {
        resultEl.textContent = isDraft
            ? 'Hasil setelah konfirmasi: draf dihapus dan daftar artikel diperbarui. Tidak ada notifikasi kepada pengguna karena artikel belum pernah terbit.'
            : 'Hasil setelah konfirmasi: artikel dihapus permanen dan daftar editorial diperbarui.';
    }
    if (confirmBtnEl) {
        confirmBtnEl.textContent = isDraft ? 'Ya, hapus draf' : 'Ya, hapus artikel';
    }

    modal.classList.remove('hidden');
    modal.classList.add('flex');
};

window.closeDeleteModal = function () {
    const modal = document.getElementById('modalDeleteArtikel');
    if (!modal) return;
    modal.classList.add('hidden');
    modal.classList.remove('flex');
};

/* ==========================================================================
   2. HALAMAN EDITOR ARTIKEL EDUKASI (A16)
   ========================================================================== */
function initEditorArtikel() {
    const inputJudul = document.getElementById('inputJudul');
    const inputKategori = document.getElementById('inputKategori');
    const inputPenulis = document.getElementById('inputPenulis');
    const inputRingkasan = document.getElementById('inputRingkasan');
    const inputIsi = document.getElementById('inputIsiArtikel');
    const richEditor = document.getElementById('richEditorArea');

    if (!inputJudul && !inputIsi) return;

    if (richEditor && inputIsi) {
        richEditor.innerHTML = renderSimpleMarkdown(inputIsi.value);

        richEditor.addEventListener('input', function () {
            inputIsi.value = htmlToMarkdown(richEditor);
            syncPreview();
        });
    }

    const syncPreview = () => {
        const judul = (inputJudul && inputJudul.value.trim()) ? inputJudul.value.trim() : 'Mengenali kekerasan nonfisik';
        const kategori = (inputKategori && inputKategori.value) ? inputKategori.value : 'Relasi aman';
        const penulis = (inputPenulis && inputPenulis.value.trim()) ? inputPenulis.value.trim() : 'Tim Edukasi AMANKAN';
        const ringkasan = (inputRingkasan && inputRingkasan.value.trim())
            ? inputRingkasan.value.trim()
            : 'Kekerasan tidak selalu meninggalkan luka yang terlihat. Kenali pola yang membuatmu merasa tidak aman dan pelajari pilihan mencari dukungan sesuai kendalimu.';
        const isi = (inputIsi && inputIsi.value.trim()) ? inputIsi.value.trim() : '';

        const prevJudul = document.getElementById('prevJudul');
        const prevKategori = document.getElementById('prevKategori');
        const prevPenulis = document.getElementById('prevPenulis');
        const prevRingkasan = document.getElementById('prevRingkasan');
        const subtitleJudul = document.getElementById('editorSubtitleJudul');
        const publishModalDesc = document.getElementById('publishModalDesc');

        if (prevJudul) prevJudul.textContent = judul;
        if (prevKategori) prevKategori.textContent = kategori;
        if (prevPenulis) prevPenulis.textContent = penulis;
        if (prevRingkasan) prevRingkasan.textContent = ringkasan;
        if (subtitleJudul) subtitleJudul.textContent = judul;
        if (publishModalDesc) {
            publishModalDesc.textContent = `"${judul}" akan dipublikasikan atas nama ${penulis}.`;
        }

        const modalPrevJudul = document.getElementById('modalPrevJudul');
        const modalPrevKategori = document.getElementById('modalPrevKategori');
        const modalPrevPenulis = document.getElementById('modalPrevPenulis');
        const modalPrevRingkasan = document.getElementById('modalPrevRingkasan');
        const modalPrevIsi = document.getElementById('modalPrevIsi');

        if (modalPrevJudul) modalPrevJudul.textContent = judul;
        if (modalPrevKategori) modalPrevKategori.textContent = kategori;
        if (modalPrevPenulis) modalPrevPenulis.textContent = penulis;
        if (modalPrevRingkasan) modalPrevRingkasan.textContent = ringkasan;
        if (modalPrevIsi) modalPrevIsi.innerHTML = renderSimpleMarkdown(isi);
    };

    [inputJudul, inputKategori, inputPenulis, inputRingkasan, inputIsi].forEach((el) => {
        if (el) {
            el.addEventListener('input', syncPreview);
            el.addEventListener('change', syncPreview);
        }
    });

    syncPreview();
}

function htmlToMarkdown(container) {
    const blocks = [];
    container.childNodes.forEach((node) => {
        if (node.nodeType === Node.TEXT_NODE) {
            const t = node.textContent.trim();
            if (t) blocks.push(t);
        } else if (node.nodeType === Node.ELEMENT_NODE) {
            const tag = node.tagName.toLowerCase();
            const text = node.innerText.trim();
            if (!text) return;
            if (tag === 'h2' || tag === 'h3') {
                blocks.push(`## ${text}`);
            } else if (tag === 'ul') {
                const items = Array.from(node.querySelectorAll('li')).map((li) => `- ${li.innerText.trim()}`);
                blocks.push(items.join('\n'));
            } else {
                blocks.push(text);
            }
        }
    });
    return blocks.join('\n\n');
}

function renderSimpleMarkdown(text) {
    if (!text) return '<p class="text-brand-muted italic">Belum ada isi artikel.</p>';
    const lines = text.split('\n');
    let html = '';
    let inList = false;

    lines.forEach((rawLine) => {
        const line = rawLine.trim();
        if (!line) {
            if (inList) {
                html += '</ul>';
                inList = false;
            }
            return;
        }

        const escaped = line
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
            .replace(/\*(.+?)\*/g, '<em>$1</em>');

        if (escaped.startsWith('## ')) {
            if (inList) {
                html += '</ul>';
                inList = false;
            }
            html += `<h2>${escaped.substring(3)}</h2>`;
        } else if (escaped.startsWith('- ') || escaped.startsWith('• ')) {
            if (!inList) {
                html += '<ul>';
                inList = true;
            }
            html += `<li>${escaped.substring(2)}</li>`;
        } else {
            if (inList) {
                html += '</ul>';
                inList = false;
            }
            html += `<p>${escaped}</p>`;
        }
    });

    if (inList) {
        html += '</ul>';
    }
    return html;
}

/* Toolbar Pemformatan Teks Editor (A16) */
window.formatEditorText = function (type) {
    const richEditor = document.getElementById('richEditorArea');
    const textarea = document.getElementById('inputIsiArtikel');

    if (richEditor) {
        richEditor.focus();
        if (type === 'bold') {
            document.execCommand('bold', false, null);
        } else if (type === 'italic') {
            document.execCommand('italic', false, null);
        } else if (type === 'list') {
            document.execCommand('insertUnorderedList', false, null);
        } else if (type === 'h2') {
            const h2 = document.createElement('h2');
            h2.textContent = 'Subjudul bagian baru';
            richEditor.appendChild(h2);
        } else if (type === 'link') {
            const p = document.createElement('p');
            p.innerHTML = '<a href="/edukasi" class="text-brand-purple font-semibold underline">Lihat panduan edukasi terkait</a>';
            richEditor.appendChild(p);
        }
        if (textarea) {
            textarea.value = htmlToMarkdown(richEditor);
            textarea.dispatchEvent(new Event('input'));
        }
        return;
    }
};

/* Simpan sebagai Draf */
window.submitAsDraft = function () {
    const form = document.getElementById('formEditorArtikel');
    const actionInput = document.getElementById('formAction');
    const richEditor = document.getElementById('richEditorArea');
    const textarea = document.getElementById('inputIsiArtikel');

    if (richEditor && textarea) {
        textarea.value = htmlToMarkdown(richEditor);
    }

    if (!form || !actionInput) return;

    actionInput.value = 'draft';
    if (typeof form.requestSubmit === 'function') {
        form.requestSubmit();
    } else {
        form.submit();
    }
};

/* Modal Konfirmasi Terbitkan Artikel (A16) */
window.openPublishModal = function () {
    const form = document.getElementById('formEditorArtikel');
    const checkAkurasi = document.getElementById('checkAkurasi');
    const richEditor = document.getElementById('richEditorArea');
    const textarea = document.getElementById('inputIsiArtikel');

    if (richEditor && textarea) {
        textarea.value = htmlToMarkdown(richEditor);
    }

    if (form && !form.checkValidity()) {
        form.reportValidity();
        return;
    }

    if (checkAkurasi && !checkAkurasi.checked) {
        checkAkurasi.focus();
        alert('Mohon centang pernyataan verifikasi akurasi bahasa dan keamanan data terlebih dahulu.');
        return;
    }

    const modal = document.getElementById('modalPublishArtikel');
    if (!modal) return;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
};

window.closePublishModal = function () {
    const modal = document.getElementById('modalPublishArtikel');
    if (!modal) return;
    modal.classList.add('hidden');
    modal.classList.remove('flex');
};

window.confirmPublishSubmit = function () {
    const form = document.getElementById('formEditorArtikel');
    const actionInput = document.getElementById('formAction');
    if (!form || !actionInput) return;

    actionInput.value = 'publish';
    form.submit();
};

/* Modal Pratinjau Artikel Langsung di Editor (A16) */
window.openPreviewModal = function () {
    const modal = document.getElementById('modalPreviewArtikel');
    if (!modal) return;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
};

window.closePreviewModal = function () {
    const modal = document.getElementById('modalPreviewArtikel');
    if (!modal) return;
    modal.classList.add('hidden');
    modal.classList.remove('flex');
};

/* ==========================================================================
   3. HALAMAN KATALOG EDUKASI PENGGUNA (/edukasi) & PEMBACA (U19)
   ========================================================================== */
function initKatalogEdukasi() {
    const katalogSearch = document.getElementById('katalogSearchInput');
    const katalogKategori = document.getElementById('katalogSelectKategori');
    if (!katalogSearch && !katalogKategori) return;

    const filterCards = () => {
        const q = (katalogSearch ? katalogSearch.value : '').toLowerCase().trim();
        const kat = (katalogKategori ? katalogKategori.value : '').toLowerCase().trim();
        const cards = document.querySelectorAll('.katalog-artikel-card');

        cards.forEach((card) => {
            const judul = (card.getAttribute('data-judul') || '').toLowerCase();
            const cardKat = (card.getAttribute('data-kategori') || '').toLowerCase();
            const matchQ = !q || judul.includes(q) || cardKat.includes(q);
            const matchKat = !kat || cardKat === kat;
            card.style.display = (matchQ && matchKat) ? '' : 'none';
        });
    };

    if (katalogSearch) katalogSearch.addEventListener('input', filterCards);
    if (katalogKategori) katalogKategori.addEventListener('change', filterCards);
}

window.setKatalogPill = function (kategoriValue) {
    const select = document.getElementById('katalogSelectKategori');
    if (!select) return;
    select.value = kategoriValue;
    select.dispatchEvent(new Event('change'));
};

window.toggleSimpanArtikel = function (btn) {
    if (!btn) return;
    const isSaved = btn.getAttribute('data-saved') === 'true';
    if (isSaved) {
        btn.setAttribute('data-saved', 'false');
        btn.textContent = 'Simpan artikel';
    } else {
        btn.setAttribute('data-saved', 'true');
        btn.textContent = '✓ Tersimpan di bacaan pribadi';
    }
};
