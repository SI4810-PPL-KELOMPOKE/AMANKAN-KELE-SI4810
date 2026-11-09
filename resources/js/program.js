
document.addEventListener('DOMContentLoaded', function () {
    // 1. Live Search & Filter Status Tabs di Bawah Header
    const searchInput = document.getElementById('searchProgramInput');
    const tableBody = document.getElementById('programTableBody');
    const filterTabs = document.querySelectorAll('.filter-tab');
    let currentStatus = 'all';

    function applyFilters() {
        if (!tableBody) return;
        const query = searchInput ? searchInput.value.toLowerCase().trim() : '';
        const rows = tableBody.querySelectorAll('tr[data-search]');

        rows.forEach(row => {
            const text = (row.getAttribute('data-search') || '').toLowerCase();
            const status = row.getAttribute('data-status') || '';

            const matchesQuery = query === '' || text.includes(query);
            const matchesStatus = currentStatus === 'all' || status === currentStatus;

            row.style.display = (matchesQuery && matchesStatus) ? '' : 'none';
        });
    }

    if (filterTabs.length > 0) {
        filterTabs.forEach(tab => {
            tab.addEventListener('click', function () {
                filterTabs.forEach(t => t.classList.remove('active'));
                this.classList.add('active');
                currentStatus = this.getAttribute('data-status') || 'all';
                applyFilters();
            });
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', applyFilters);
    }

    // 2. Live Sync Pratinjau Form Tambah Program (Termasuk Gambar)
    const formTambah = document.getElementById('formTambahProgram');
    if (formTambah) {
        const inputJudul = document.getElementById('inputJudul');
        const inputFasilitator = document.getElementById('inputFasilitator');
        const inputJenis = document.getElementById('inputJenis');
        const inputTanggal = document.getElementById('inputTanggal');
        const inputWaktu = document.getElementById('inputWaktu');
        const inputKuota = document.getElementById('inputKuota');
        const inputGambar = document.getElementById('inputGambar');

        const prevJudul = document.getElementById('prevJudul');
        const prevFasilitator = document.getElementById('prevFasilitator');
        const prevJadwal = document.getElementById('prevJadwal');
        const prevKuota = document.getElementById('prevKuota');
        const prevGambar = document.getElementById('prevGambar');

        function syncPreview() {
            if (prevJudul && inputJudul) {
                prevJudul.textContent = inputJudul.value.trim() || 'Judul Program Baru';
            }
            if (prevFasilitator && inputFasilitator) {
                prevFasilitator.textContent = inputFasilitator.value.trim() || 'Fasilitator / Narasumber';
            }
            if (prevJadwal && inputTanggal) {
                const tgl = inputTanggal.value || 'Tanggal kegiatan';
                const wkt = inputWaktu && inputWaktu.value ? ` • ${inputWaktu.value}` : '';
                prevJadwal.textContent = `${tgl}${wkt}`;
            }
            if (prevKuota && inputKuota) {
                prevKuota.textContent = inputKuota.value ? `${inputKuota.value} Peserta` : '0 Peserta';
            }
        }

        [inputJudul, inputFasilitator, inputJenis, inputTanggal, inputWaktu, inputKuota].forEach(el => {
            if (el) el.addEventListener('input', syncPreview);
        });

        // Live Preview Gambar yang diunggah
        if (inputGambar && prevGambar) {
            inputGambar.addEventListener('change', function () {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        prevGambar.src = e.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            });
        }
    }

    // 3. Kalkulator Sisa Kuota Real-time di Form Edit
    const inputEditKapasitas = document.getElementById('inputEditKapasitas');
    const metricKuota = document.getElementById('metricKuota');
    const metricSisa = document.getElementById('metricSisa');
    const editGambarInput = document.getElementById('editGambarInput');
    const editGambarPreview = document.getElementById('editGambarPreview');

    if (inputEditKapasitas) {
        const diterima = parseInt(inputEditKapasitas.getAttribute('data-diterima')) || 0;

        inputEditKapasitas.addEventListener('input', function () {
            const val = parseInt(this.value) || 0;
            const sisa = Math.max(0, val - diterima);

            if (metricKuota) metricKuota.textContent = val;
            if (metricSisa) metricSisa.textContent = sisa;
        });
    }

    if (editGambarInput && editGambarPreview) {
        editGambarInput.addEventListener('change', function () {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    editGambarPreview.src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });
    }
});

// Helper Preset Jam
window.setJamPreset = function (val) {
    const inputWaktu = document.getElementById('inputWaktu');
    if (inputWaktu) {
        inputWaktu.value = val;
        inputWaktu.dispatchEvent(new Event('input'));
    }
};

// Helper Submit Draf
window.setDrafAction = function () {
    const actionInput = document.getElementById('formAction');
    const form = document.getElementById('formTambahProgram');
    if (actionInput && form) {
        actionInput.value = 'draft';
        form.submit();
    }
};
