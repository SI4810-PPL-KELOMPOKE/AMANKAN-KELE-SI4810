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
});
