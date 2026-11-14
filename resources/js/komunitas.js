/**
 * AMANKAN — Interaktivitas Halaman Pengelolaan Komunitas (Admin / A17)
 */

document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('searchKomunitasInput');
    const filterWilayah = document.getElementById('filterWilayah');
    const filterStatus = document.getElementById('filterStatus');
    const tableBody = document.getElementById('komunitasTableBody');
    const counterText = document.getElementById('komunitasCounterText');
    const emptyState = document.getElementById('emptyStateRow');

    // 1. Live Filter & Pencarian
    function applyFilters() {
        if (!tableBody) return;

        const query = (searchInput ? searchInput.value : '').toLowerCase().trim();
        const selectedWilayah = (filterWilayah ? filterWilayah.value : 'all').toLowerCase();
        const selectedStatus = (filterStatus ? filterStatus.value : 'all').toLowerCase();

        const rows = tableBody.querySelectorAll('tr[data-komunitas-row]');
        let visibleCount = 0;

        rows.forEach(row => {
            const nama = (row.getAttribute('data-nama') || '').toLowerCase();
            const wilayah = (row.getAttribute('data-wilayah') || '').toLowerCase();
            const status = (row.getAttribute('data-status') || '').toLowerCase();

            const matchQuery = !query || nama.includes(query) || wilayah.includes(query);
            const matchWilayah = (selectedWilayah === 'all') || (wilayah === selectedWilayah);
            const matchStatus = (selectedStatus === 'all') || (status === selectedStatus);

            if (matchQuery && matchWilayah && matchStatus) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        // Tampilkan state kosong jika 0 hasil
        if (emptyState) {
            emptyState.style.display = (visibleCount === 0) ? '' : 'none';
        }

        // Perbarui teks informasi jumlah data
        if (counterText) {
            const total = rows.length;
            if (visibleCount === 0) {
                counterText.textContent = `Tidak ada komunitas yang cocok · Total ${total} komunitas`;
            } else {
                counterText.textContent = `Menampilkan ${visibleCount} komunitas · 1–${visibleCount} dari ${total}`;
            }
        }
    }

    if (searchInput) {
        searchInput.addEventListener('input', applyFilters);
    }

    if (filterWilayah) {
        filterWilayah.addEventListener('change', applyFilters);
    }

    if (filterStatus) {
        filterStatus.addEventListener('change', applyFilters);
    }

    // 2. Klik Baris Tabel untuk Memperbarui Panel Sorotan (Detail Preview)
    const detailNama = document.getElementById('detailNamaKomunitas');
    const detailWilayah = document.getElementById('detailWilayahKomunitas');
    const detailDeskripsi = document.getElementById('detailDeskripsiKomunitas');
    const detailBtnPermintaan = document.getElementById('detailBtnPermintaan');
    const detailBtnEdit = document.getElementById('detailBtnEdit');

    const clickableRows = document.querySelectorAll('.komunitas-selectable-row');
    clickableRows.forEach(row => {
        row.addEventListener('click', function (e) {
            // Hindari trigger jika mengklik tombol aksi langsung
            if (e.target.closest('a') || e.target.closest('button')) {
                return;
            }

            clickableRows.forEach(r => r.classList.remove('bg-brand-purpleLight/40'));
            this.classList.add('bg-brand-purpleLight/40');

            const id = this.getAttribute('data-id');
            const nama = this.getAttribute('data-nama-display') || 'Komunitas';
            const wilayah = this.getAttribute('data-wilayah-display') || '-';
            const deskripsi = this.getAttribute('data-deskripsi') || 'Belum ada deskripsi komunitas.';
            const permintaanCount = this.getAttribute('data-permintaan-count') || '0';

            if (detailNama) detailNama.textContent = nama;
            if (detailWilayah) detailWilayah.textContent = `Wilayah: ${wilayah}`;
            if (detailDeskripsi) detailDeskripsi.textContent = deskripsi;

            if (detailBtnPermintaan && id) {
                detailBtnPermintaan.textContent = `Kelola ${permintaanCount} permintaan`;
                detailBtnPermintaan.href = `/admin/komunitas/${id}/permintaan`;
            }
            if (detailBtnEdit && id) {
                detailBtnEdit.href = `/admin/komunitas/${id}/edit`;
            }
        });
    });

    // 3. Tombol Ekspor Ringkasan (Interaksi feedback)
    const btnExport = document.getElementById('btnExportKomunitas');
    if (btnExport) {
        btnExport.addEventListener('click', function () {
            const originalText = this.innerHTML;
            this.innerHTML = `<span>Menyiapkan ekspor...</span>`;
            setTimeout(() => {
                this.innerHTML = originalText;
                alert('Ringkasan data agregat komunitas berhasil diunduh (Data Simulasi).');
            }, 800);
        });
    }

    // 4. Checkbox Aturan Pengelolaan
    const checkboxes = document.querySelectorAll('.custom-checkbox');
    checkboxes.forEach(cb => {
        cb.addEventListener('change', function () {
            // Simpan preferensi lokal admin jika diperlukan
            console.log(`Aturan ${this.id}: ${this.checked ? 'aktif' : 'nonaktif'}`);
        });
    });

    // 5. Interaktivitas Formulir Tambah / Edit Komunitas (A18)
    const inputKapasitas = document.getElementById('kapasitas');
    const kapasitasKet = document.getElementById('kapasitasKeterangan');
    if (inputKapasitas && kapasitasKet) {
        inputKapasitas.addEventListener('input', function () {
            const val = parseInt(this.value, 10) || 0;
            const aktif = 24;
            const sisa = Math.max(0, val - aktif);
            kapasitasKet.textContent = `${aktif} anggota aktif · ${sisa} tempat tersedia.`;
        });
    }

    const formKomunitas = document.getElementById('formKomunitas');
    if (formKomunitas) {
        formKomunitas.addEventListener('submit', function (e) {
            const checkDisclaimer = document.getElementById('checkDisclaimer');
            if (checkDisclaimer && !checkDisclaimer.checked) {
                e.preventDefault();
                alert('Silakan centang pernyataan bahwa deskripsi, agenda, dan aturan tidak memuat data sensitif.');
                checkDisclaimer.focus();
            }
        });
    }

    // 6. Interaktivitas Permintaan Anggota & Modal Dialog (A19)
    const searchPermintaan = document.getElementById('searchPermintaanInput');
    const tablePermintaanBody = document.getElementById('permintaanTableBody');

    function applyFilterPermintaan() {
        if (!tablePermintaanBody) return;
        const q = (searchPermintaan ? searchPermintaan.value : '').toLowerCase().trim();
        const rows = tablePermintaanBody.querySelectorAll('tr[data-permintaan-row]');
        let count = 0;
        rows.forEach(r => {
            const alias = (r.getAttribute('data-alias') || '').toLowerCase();
            const minat = (r.getAttribute('data-minat') || '').toLowerCase();
            const match = !q || alias.includes(q) || minat.includes(q);
            r.style.display = match ? '' : 'none';
            if (match) count++;
        });
        const counter = document.getElementById('permintaanCounterText');
        if (counter) {
            counter.textContent = `${count} dari ${rows.length} permintaan · Alias komunitas tidak ditautkan ke alias laporan atau konsultasi.`;
        }
    }

    if (searchPermintaan) {
        searchPermintaan.addEventListener('input', applyFilterPermintaan);
    }

    // Modal Konfirmasi Terima Anggota
    const modalConfirm = document.getElementById('modalKonfirmasiAnggota');
    const modalAlias = document.getElementById('modalConfirmAlias');
    const modalTitle = document.getElementById('modalConfirmTitle');
    const modalForm = document.getElementById('modalConfirmForm');
    const btnCloseModal = document.querySelectorAll('.btn-close-modal');

    function openConfirmModal(id, alias, komunitasNama) {
        if (!modalConfirm) return;
        if (modalAlias) modalAlias.textContent = alias;
        if (modalTitle) modalTitle.textContent = `Terima ${alias} sebagai anggota?`;
        if (modalForm && id) {
            modalForm.action = `/admin/komunitas/keanggotaan/${id}/setujui`;
        }
        modalConfirm.classList.add('show');
    }

    function closeModal() {
        if (modalConfirm) {
            modalConfirm.classList.remove('show');
        }
    }

    btnCloseModal.forEach(btn => btn.addEventListener('click', closeModal));
    if (modalConfirm) {
        modalConfirm.addEventListener('click', function (e) {
            if (e.target === this) closeModal();
        });
    }

    // Klik tombol "Terima" di tabel atau panel tinjauan
    document.querySelectorAll('.btn-terima-anggota').forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            const id = this.getAttribute('data-id') || '1';
            const alias = this.getAttribute('data-alias') || 'K-0031';
            const kom = this.getAttribute('data-komunitas') || 'Ruang Tumbuh Bandung';
            openConfirmModal(id, alias, kom);
        });
    });

    // Klik baris permintaan anggota untuk update panel tinjauan
    const rowsPermintaan = document.querySelectorAll('.permintaan-selectable-row');
    rowsPermintaan.forEach(r => {
        r.addEventListener('click', function (e) {
            if (e.target.closest('button') || e.target.closest('a')) return;
            rowsPermintaan.forEach(row => row.classList.remove('bg-brand-purpleLight/40'));
            this.classList.add('bg-brand-purpleLight/40');

            const id = this.getAttribute('data-id');
            const alias = this.getAttribute('data-alias');
            const minat = this.getAttribute('data-minat');
            const pernyataan = this.getAttribute('data-pernyataan');

            const tAlias = document.getElementById('tinjauAliasTitle');
            const tMinat = document.getElementById('tinjauMinatValue');
            const tPernyataan = document.getElementById('tinjauPernyataanValue');
            const btnTerima = document.getElementById('btnTinjauTerima');

            if (tAlias && alias) tAlias.textContent = `Tinjauan permintaan · ${alias}`;
            if (tMinat && minat) tMinat.textContent = minat;
            if (tPernyataan && pernyataan) tPernyataan.textContent = pernyataan;
            if (btnTerima) {
                btnTerima.setAttribute('data-id', id);
                btnTerima.setAttribute('data-alias', alias);
            }
        });
    });

    // Tombol Tolak
    const btnTolak = document.getElementById('btnTinjauTolak');
    const inputAlasan = document.getElementById('alasanTolakInput');
    if (btnTolak && inputAlasan) {
        btnTolak.addEventListener('click', function () {
            inputAlasan.focus();
            inputAlasan.classList.add('ring-2', 'ring-[#9b4658]');
            setTimeout(() => inputAlasan.classList.remove('ring-2', 'ring-[#9b4658]'), 1500);
        });
    }
});
