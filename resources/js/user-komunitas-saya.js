/**
 * AMANKAN — Komunitas Saya & Status Keanggotaan (Ruang Pengguna / U13)
 * Figma Node: 276-4740
 */

document.addEventListener('DOMContentLoaded', function () {
    const tabs = Array.from(document.querySelectorAll('.saya-tab-btn'));
    const rows = Array.from(document.querySelectorAll('.saya-table-row[data-status]'));
    const searchInput = document.getElementById('searchKomunitasSaya');
    const wilayahSelect = document.getElementById('filterWilayahSaya');
    const emptyBox = document.getElementById('sayaEmptyState');
    const emptyDesc = document.getElementById('sayaEmptyDesc');
    const btnResetFilter = document.getElementById('btnResetFilterSaya');

    // Panel detail terpilih di bawah tabel
    const detailPanel = document.getElementById('sayaDetailPanel');
    const detailNama = document.getElementById('sayaDetailNama');
    const detailBadge = document.getElementById('sayaDetailBadge');
    const detailMeta = document.getElementById('sayaDetailMeta');
    const detailDesc = document.getElementById('sayaDetailDesc');
    const detailLink = document.getElementById('sayaDetailLink');

    // Modal keluar komunitas
    const modalKeluar = document.getElementById('modalKonfirmasiKeluar');
    const modalKeluarTitle = document.getElementById('modalKeluarTitle');
    const formKeluar = document.getElementById('formKeluarKomunitas');

    let activeStatus = 'semua';

    function applyFilters() {
        if (!rows.length) return;

        const keyword = searchInput ? searchInput.value.toLowerCase().trim() : '';
        const wilayah = wilayahSelect ? wilayahSelect.value.toLowerCase().trim() : '';

        let visibleCount = 0;

        rows.forEach(function (row) {
            const status = (row.dataset.status || '').toLowerCase();
            const nama = (row.dataset.nama || '').toLowerCase();
            const rowWilayah = (row.dataset.wilayah || '').toLowerCase();

            const matchTab = activeStatus === 'semua' || status === activeStatus;
            const matchKeyword = keyword === '' || nama.includes(keyword) || rowWilayah.includes(keyword);
            const matchWilayah = wilayah === '' || rowWilayah === wilayah;

            const show = matchTab && matchKeyword && matchWilayah;
            row.style.display = show ? 'grid' : 'none';

            if (show) {
                visibleCount++;
            }
        });

        if (emptyBox) {
            emptyBox.classList.toggle('visible', visibleCount === 0);
            if (emptyDesc && visibleCount === 0) {
                if (keyword !== '') {
                    emptyDesc.textContent = `Tidak ada keanggotaan untuk pencarian "${searchInput.value.trim()}". Coba nama atau wilayah lain.`;
                } else {
                    emptyDesc.textContent = 'Tidak ada keanggotaan yang cocok dengan filter status atau wilayah yang dipilih.';
                }
            }
        }
    }

    function selectRowDetail(row) {
        if (!row || !detailPanel) return;

        rows.forEach(function (item) {
            item.classList.remove('is-selected');
        });
        row.classList.add('is-selected');

        const nama = row.dataset.namaDisplay || '';
        const status = row.dataset.status || 'menunggu';
        const alias = row.dataset.aliasDisplay || '';
        const keterangan = row.dataset.keterangan || '';
        const detailUrl = row.dataset.detailUrl || '#';

        if (detailNama) detailNama.textContent = nama;
        if (detailMeta) detailMeta.textContent = alias;
        if (detailDesc) detailDesc.textContent = keterangan;
        if (detailLink) detailLink.href = detailUrl;

        if (detailBadge) {
            detailBadge.className = 'status-pill';
            if (status === 'aktif') {
                detailBadge.classList.add('green');
                detailBadge.textContent = 'Anggota aktif';
            } else if (status === 'ditolak') {
                detailBadge.classList.add('rose');
                detailBadge.textContent = 'Pengajuan ditolak';
            } else {
                detailBadge.classList.add('amber');
                detailBadge.textContent = 'Menunggu persetujuan';
            }
        }
    }

    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            tabs.forEach(function (t) {
                t.classList.remove('active');
            });
            this.classList.add('active');
            activeStatus = this.dataset.filterStatus || 'semua';
            applyFilters();
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', applyFilters);
    }

    if (wilayahSelect) {
        wilayahSelect.addEventListener('change', applyFilters);
    }

    if (btnResetFilter) {
        btnResetFilter.addEventListener('click', function () {
            if (searchInput) searchInput.value = '';
            if (wilayahSelect) wilayahSelect.value = '';
            activeStatus = 'semua';
            tabs.forEach(function (t) {
                t.classList.toggle('active', t.dataset.filterStatus === 'semua');
            });
            applyFilters();
        });
    }

    // Klik baris atau tombol "Lihat pengajuan" / "Lihat alasan" untuk pratinjau detail
    rows.forEach(function (row) {
        row.addEventListener('click', function (e) {
            if (e.target.closest('.btn-row-danger') || e.target.closest('a')) {
                return;
            }
            selectRowDetail(row);
        });
    });

    document.querySelectorAll('[data-preview-row]').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            const row = this.closest('.saya-table-row');
            selectRowDetail(row);
            if (detailPanel) {
                detailPanel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        });
    });

    // Modal Konfirmasi Keluar Komunitas
    function openLeaveModal(namaKomunitas, leaveUrl) {
        if (!modalKeluar) return;
        if (modalKeluarTitle) {
            modalKeluarTitle.textContent = `Keluar dari ${namaKomunitas}?`;
        }
        if (formKeluar) {
            formKeluar.action = leaveUrl;
        }
        modalKeluar.classList.add('open');
        modalKeluar.setAttribute('aria-hidden', 'false');
    }

    function closeLeaveModal() {
        if (!modalKeluar) return;
        modalKeluar.classList.remove('open');
        modalKeluar.setAttribute('aria-hidden', 'true');
    }

    document.querySelectorAll('[data-leave-btn]').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            const nama = this.dataset.namaKomunitas || 'komunitas ini';
            const url = this.dataset.leaveUrl || '#';
            openLeaveModal(nama, url);
        });
    });

    document.querySelectorAll('[data-close-modal="modalKonfirmasiKeluar"]').forEach(function (btn) {
        btn.addEventListener('click', closeLeaveModal);
    });

    if (modalKeluar) {
        modalKeluar.addEventListener('click', function (e) {
            if (e.target === modalKeluar) {
                closeLeaveModal();
            }
        });
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeLeaveModal();
        }
    });

    // Tutup Alert Flash
    document.querySelectorAll('.komunitas-alert-close').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const alertBox = this.closest('.komunitas-alert');
            if (alertBox) alertBox.remove();
        });
    });
});
