// script interaktif pelaporan kekerasan AMANKAN

const STORAGE_KEY_REPORTS = 'amankan_reports_v1';
const STORAGE_KEY_DRAFT   = 'amankan_laporan_draft_v1';

// data contoh laporan awal
const DEFAULT_REPORTS = [
    {
        id: 'AMK-2026-0142',
        rawId: 142,
        tanggal: '2 Nov 2026 · 08.40 WIB',
        tanggalKejadian: '1 November 2026',
        perkiraanWaktu: 'Sekitar 19.00 WIB',
        jenis: 'Kekerasan psikis',
        lokasi: 'Area permukiman di Kota Bandung, Kota Bandung, Jawa Barat',
        kronologi: 'Pada 1 November 2026, saya menerima ucapan merendahkan dan tekanan berulang dalam percakapan di lingkungan tempat tinggal. Saya merasa tidak nyaman dan ingin memperoleh pendampingan untuk menentukan langkah selanjutnya.',
        isAnonim: true,
        status: 'dalam_peninjauan',
        statusLabel: 'Dalam peninjauan',
        bukti: []
    }
];

document.addEventListener('DOMContentLoaded', function () {
    initQuickExit();
    initSampleData();
    initLocationCascade();
    initFileUpload();
    initAnonymityToggle();
    initDraftStorage();
    initModals();

    // Page-specific initializers
    if (document.getElementById('reportsTableBody')) {
        renderReportsTable();
    }
    if (document.getElementById('reportDetailContainer')) {
        renderReportDetail();
    }
    if (document.getElementById('confirmSummaryBox')) {
        renderConfirmPage();
    }
});

// 1. tombol keluar cepat
function initQuickExit() {
    const exitButtons = [
        document.getElementById('btnQuickExit'),
        document.getElementById('btnQuickExitMobile')
    ];

    exitButtons.forEach(btn => {
        if (!btn) return;
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            window.location.replace('https://www.google.com');
        });
    });
}

// 2. isi data contoh otomatis
function initSampleData() {
    const sampleBtns = [
        document.getElementById('btnSampleDataDesktop'),
        document.getElementById('btnSampleDataMobile')
    ];

    sampleBtns.forEach(btn => {
        if (!btn) return;
        btn.addEventListener('click', function () {
            const form = document.getElementById('formLaporan');
            if (!form) {
                // If on index, redirect to create with query
                const isLaravel = window.location.pathname.includes('/laporan') || window.location.port === '8000';
                window.location.href = isLaravel ? '/laporan/create?autofill=true' : 'create.html?autofill=true';
                return;
            }

            fillSampleData();

            btn.classList.add('active');
            setTimeout(() => btn.classList.remove('active'), 800);
        });
    });

    // Check if redirected with ?autofill=true
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('autofill') === 'true') {
        fillSampleData();
    }
}

function fillSampleData() {
    const jenisKekerasan = document.getElementById('jenis_kekerasan');
    if (jenisKekerasan) jenisKekerasan.value = 'Kekerasan psikis';

    const tanggalKejadian = document.getElementById('tanggal_kejadian');
    if (tanggalKejadian) tanggalKejadian.value = '2026-11-01';

    const perkiraanWaktu = document.getElementById('perkiraan_waktu');
    if (perkiraanWaktu) perkiraanWaktu.value = 'Sekitar 19.00 WIB';

    const provinsi = document.getElementById('provinsi');
    if (provinsi) {
        provinsi.value = 'Jawa Barat';
        provinsi.dispatchEvent(new Event('change'));
    }

    const kabupatenKota = document.getElementById('kabupaten_kota');
    if (kabupatenKota) {
        setTimeout(() => {
            kabupatenKota.value = 'Kota Bandung';
            updateCombinedLocation();
        }, 50);
    }

    const lokasiDetail = document.getElementById('lokasi_detail');
    if (lokasiDetail) {
        lokasiDetail.value = 'Area permukiman di Kota Bandung';
        lokasiDetail.dispatchEvent(new Event('input'));
    }

    const kronologi = document.getElementById('kronologi');
    if (kronologi) {
        kronologi.value = 'Pada 1 November 2026, saya menerima ucapan merendahkan dan tekanan berulang dalam percakapan di lingkungan tempat tinggal. Saya merasa tidak nyaman dan ingin memperoleh pendampingan untuk menentukan langkah selanjutnya.';
    }

    const checkSetuju = document.getElementById('persetujuan');
    if (checkSetuju) checkSetuju.checked = true;

    // Isi jawaban pertanyaan dinamis jika ada
    document.querySelectorAll('input[name^="jawaban["], textarea[name^="jawaban["], select[name^="jawaban["]').forEach((el) => {
        if (el.type === 'radio') {
            if (el.value.toLowerCase().includes('tidak') || el.value.toLowerCase().includes('ada')) {
                el.checked = true;
            }
        } else if (el.type === 'checkbox') {
            el.checked = true;
        } else if (el.tagName === 'SELECT' && el.options.length > 1) {
            el.selectedIndex = 1;
        } else if (el.tagName === 'TEXTAREA' && !el.value) {
            el.value = 'Keterangan tambahan: situasi saat ini terkendali.';
        }
    });

    updateCombinedLocation();
}

// 3. pilihan kabupaten berdasarkan provinsi
const KABUPATEN_DATA = {
    'Jawa Barat': ['Kota Bandung', 'Kabupaten Bandung', 'Kabupaten Bandung Barat', 'Kota Cimahi', 'Kota Bogor', 'Kabupaten Bogor', 'Kota Bekasi', 'Kabupaten Bekasi', 'Kota Depok', 'Kota Cirebon', 'Kota Tasikmalaya', 'Kota Sukabumi'],
    'DKI Jakarta': ['Jakarta Pusat', 'Jakarta Selatan', 'Jakarta Barat', 'Jakarta Timur', 'Jakarta Utara', 'Kepulauan Seribu'],
    'Jawa Tengah': ['Kota Semarang', 'Kota Surakarta (Solo)', 'Kota Magelang', 'Kabupaten Banyumas', 'Kabupaten Kudus'],
    'Jawa Timur': ['Kota Surabaya', 'Kota Malang', 'Kabupaten Sidoarjo', 'Kabupaten Jember', 'Kota Batu'],
    'DI Yogyakarta': ['Kota Yogyakarta', 'Kabupaten Sleman', 'Kabupaten Bantul', 'Kabupaten Gunungkidul', 'Kabupaten Kulon Progo'],
    'Banten': ['Kota Tangerang', 'Kota Tangerang Selatan', 'Kota Serang', 'Kota Cilegon', 'Kabupaten Tangerang']
};

function initLocationCascade() {
    const provSelect = document.getElementById('provinsi');
    const kabSelect = document.getElementById('kabupaten_kota');
    const lokasiDetail = document.getElementById('lokasi_detail');

    if (!provSelect || !kabSelect) return;

    provSelect.addEventListener('change', function () {
        const prov = this.value;
        kabSelect.innerHTML = '<option value="">Pilih Kabupaten / Kota</option>';

        if (prov && KABUPATEN_DATA[prov]) {
            KABUPATEN_DATA[prov].forEach(kota => {
                const opt = document.createElement('option');
                opt.value = kota;
                opt.textContent = kota;
                kabSelect.appendChild(opt);
            });
        }

        updateCombinedLocation();
    });

    kabSelect.addEventListener('change', updateCombinedLocation);
    if (lokasiDetail) {
        lokasiDetail.addEventListener('input', updateCombinedLocation);
    }
}

function updateCombinedLocation() {
    const provSelect = document.getElementById('provinsi');
    const kabSelect = document.getElementById('kabupaten_kota');
    const lokasiDetail = document.getElementById('lokasi_detail');
    const targetInput = document.getElementById('lokasi_kejadian');

    if (!targetInput) return;

    const parts = [];
    if (lokasiDetail && lokasiDetail.value.trim()) parts.push(lokasiDetail.value.trim());
    if (kabSelect && kabSelect.value) parts.push(kabSelect.value);
    if (provSelect && provSelect.value) parts.push(provSelect.value);

    targetInput.value = parts.join(', ');
}

// 4. upload file bukti
let selectedFiles = [];

function initFileUpload() {
    const dropzone = document.getElementById('uploadDropzone');
    const fileInput = document.getElementById('bukti');
    const previewContainer = document.getElementById('filePreviewList');

    if (!dropzone || !fileInput) return;

    dropzone.addEventListener('click', (e) => {
        if (e.target !== fileInput) {
            fileInput.click();
        }
    });

    ['dragenter', 'dragover'].forEach(name => {
        dropzone.addEventListener(name, (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropzone.classList.add('dragover');
        });
    });

    ['dragleave', 'drop'].forEach(name => {
        dropzone.addEventListener(name, (e) => {
            e.preventDefault();
            e.stopPropagation();
            dropzone.classList.remove('dragover');
        });
    });

    dropzone.addEventListener('drop', (e) => {
        const dt = e.dataTransfer;
        if (dt && dt.files && dt.files.length > 0) {
            try {
                fileInput.files = dt.files;
            } catch (err) {}
            handleNewFiles(dt.files);
        }
    });

    fileInput.addEventListener('change', () => {
        if (fileInput.files && fileInput.files.length > 0) {
            handleNewFiles(fileInput.files);
        }
    });

    function handleNewFiles(files) {
        const maxBytes = 10 * 1024 * 1024;
        const allowedExt = ['jpg', 'jpeg', 'png', 'pdf', 'mp3'];

        selectedFiles = []; // replace with newly selected

        for (let i = 0; i < files.length; i++) {
            const f = files[i];
            const ext = f.name.split('.').pop().toLowerCase();

            if (!allowedExt.includes(ext)) {
                alert(`Format file "${f.name}" tidak didukung. Harap unggah JPG, PNG, PDF, atau MP3.`);
                continue;
            }

            if (f.size > maxBytes) {
                alert(`Ukuran file "${f.name}" melebihi batas 10 MB.`);
                continue;
            }

            let thumbUrl = null;
            if (f.type.startsWith('image/')) {
                try {
                    thumbUrl = URL.createObjectURL(f);
                } catch (e) {}
            }

            selectedFiles.push({
                file: f,
                name: f.name,
                size: (f.size / 1024 / 1024).toFixed(2) + ' MB',
                thumbUrl: thumbUrl
            });
        }

        renderPreview();
    }

    function renderPreview() {
        if (!previewContainer) return;
        previewContainer.innerHTML = '';

        selectedFiles.forEach((item, index) => {
            const previewEl = document.createElement('div');
            previewEl.className = 'file-preview-item';
            previewEl.style.display = 'flex';
            previewEl.style.alignItems = 'center';
            previewEl.style.justifyContent = 'space-between';
            previewEl.style.padding = '8px 12px';
            previewEl.style.background = '#faf6f9';
            previewEl.style.borderRadius = '8px';
            previewEl.style.border = '1px solid var(--border-card)';
            previewEl.style.marginBottom = '6px';

            const leftBox = document.createElement('div');
            leftBox.style.display = 'flex';
            leftBox.style.alignItems = 'center';
            leftBox.style.gap = '10px';

            if (item.thumbUrl) {
                const img = document.createElement('img');
                img.src = item.thumbUrl;
                img.style.width = '38px';
                img.style.height = '38px';
                img.style.objectFit = 'cover';
                img.style.borderRadius = '6px';
                img.style.border = '1px solid #ddd';
                leftBox.appendChild(img);
            } else {
                leftBox.innerHTML += `
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                `;
            }

            const infoBox = document.createElement('div');
            infoBox.innerHTML = `
                <div style="font-size: 13px; font-weight: 600; color: var(--text-main);">${escapeHtml(item.name)}</div>
                <div style="font-size: 11px; color: var(--text-light);">${item.size}</div>
            `;
            leftBox.appendChild(infoBox);

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'file-remove-btn';
            removeBtn.innerText = '✕';
            removeBtn.style.background = 'none';
            removeBtn.style.border = 'none';
            removeBtn.style.color = '#e04f5f';
            removeBtn.style.fontSize = '14px';
            removeBtn.style.cursor = 'pointer';
            removeBtn.style.padding = '4px 8px';

            removeBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                selectedFiles.splice(index, 1);
                try {
                    const dt = new DataTransfer();
                    selectedFiles.forEach(sf => dt.items.add(sf.file));
                    fileInput.files = dt.files;
                } catch (err) {}
                renderPreview();
            });

            previewEl.appendChild(leftBox);
            previewEl.appendChild(removeBtn);
            previewContainer.appendChild(previewEl);
        });
    }
}

// 5. ubah status anonim
function initAnonymityToggle() {
    const badge = document.getElementById('anonymityBadge');
    const inputAnonim = document.getElementById('is_anonim');

    if (!badge) return;

    badge.addEventListener('click', function () {
        const isActive = this.getAttribute('data-active') === 'true';
        const nextState = !isActive;

        this.setAttribute('data-active', nextState ? 'true' : 'false');
        if (nextState) {
            this.textContent = 'Aktif';
            this.style.background = '#ebf5ee';
            this.style.color = '#206236';
            this.style.borderColor = '#d0ecda';
            if (inputAnonim) inputAnonim.value = '1';
        } else {
            this.textContent = 'Nonaktif';
            this.style.background = '#f2ecef';
            this.style.color = '#726770';
            this.style.borderColor = '#e4dbe0';
            if (inputAnonim) inputAnonim.value = '0';
        }
    });
}

// 6. simpan draf di localstorage
function initDraftStorage() {
    const btnSimpanDraf = document.getElementById('btnSimpanDraf');
    const form = document.getElementById('formLaporan');
    const rowDraft = document.getElementById('rowDraftLaporan');
    const badgeDraft = document.getElementById('badgeDraftCount');

    // 1. Cek & pulihkan isian di form laporan
    if (form) {
        const savedDraft = localStorage.getItem(STORAGE_KEY_DRAFT);
        if (savedDraft) {
            try {
                const data = JSON.parse(savedDraft);
                const kronologi = document.getElementById('kronologi');
                if (kronologi && !kronologi.value.trim() && data.kronologi) {
                    restoreDraftValues(data);
                }
            } catch (err) {
                console.warn('Draft parse error:', err);
            }
        }
    }

    // 2. Cek status draf di halaman Laporan Saya (index)
    if (rowDraft) {
        const savedDraft = localStorage.getItem(STORAGE_KEY_DRAFT);
        if (savedDraft) {
            try {
                const data = JSON.parse(savedDraft);
                rowDraft.style.display = '';
                if (badgeDraft) badgeDraft.style.display = '';
                const savedEl = document.getElementById('draftSavedAt');
                if (savedEl && data.saved_at) {
                    const d = new Date(data.saved_at);
                    savedEl.textContent = 'Diubah ' + d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' }) + ' · ' +
                        d.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) + ' WIB';
                }
            } catch (err) {
                rowDraft.style.display = 'none';
                if (badgeDraft) badgeDraft.style.display = 'none';
            }
        } else {
            rowDraft.style.display = 'none';
            if (badgeDraft) badgeDraft.style.display = 'none';
        }
    }

    if (btnSimpanDraf) {
        btnSimpanDraf.addEventListener('click', function (e) {
            e.preventDefault();
            saveDraft();
        });
    }

    // 3. Tombol konfirmasi hapus draf di popup modal
    const btnConfirmHapusDraf = document.getElementById('btnConfirmHapusDraf');
    if (btnConfirmHapusDraf) {
        btnConfirmHapusDraf.addEventListener('click', function () {
            localStorage.removeItem(STORAGE_KEY_DRAFT);
            localStorage.removeItem('amankan_laporan_draft_v1');
            localStorage.removeItem('amk_draft_laporan');
            sessionStorage.removeItem(STORAGE_KEY_DRAFT);

            // Sembunyikan baris draf dan badge draf secara instan di UI
            if (rowDraft) rowDraft.style.display = 'none';
            if (badgeDraft) badgeDraft.style.display = 'none';

            // Tutup modal popup
            const modal = document.getElementById('modalHapusDraf');
            if (modal) modal.classList.remove('active');

            alert('Draf laporan berhasil dihapus.');
        });
    }
}

function saveDraft() {
    const data = {
        jenis_kekerasan: document.getElementById('jenis_kekerasan')?.value || '',
        tanggal_kejadian: document.getElementById('tanggal_kejadian')?.value || '',
        perkiraan_waktu: document.getElementById('perkiraan_waktu')?.value || '',
        provinsi: document.getElementById('provinsi')?.value || '',
        kabupaten_kota: document.getElementById('kabupaten_kota')?.value || '',
        lokasi_detail: document.getElementById('lokasi_detail')?.value || '',
        lokasi_kejadian: document.getElementById('lokasi_kejadian')?.value || '',
        kronologi: document.getElementById('kronologi')?.value || '',
        saved_at: new Date().toISOString()
    };

    localStorage.setItem(STORAGE_KEY_DRAFT, JSON.stringify(data));
    alert('Draf laporan berhasil disimpan di perangkatmu. Kamu dapat melanjutkannya kapan saja.');
}

function restoreDraftValues(data) {
    if (data.jenis_kekerasan && document.getElementById('jenis_kekerasan')) {
        document.getElementById('jenis_kekerasan').value = data.jenis_kekerasan;
    }
    if (data.tanggal_kejadian && document.getElementById('tanggal_kejadian')) {
        document.getElementById('tanggal_kejadian').value = data.tanggal_kejadian;
    }
    if (data.perkiraan_waktu && document.getElementById('perkiraan_waktu')) {
        document.getElementById('perkiraan_waktu').value = data.perkiraan_waktu;
    }
    if (data.provinsi && document.getElementById('provinsi')) {
        document.getElementById('provinsi').value = data.provinsi;
        document.getElementById('provinsi').dispatchEvent(new Event('change'));
    }
    if (data.kabupaten_kota && document.getElementById('kabupaten_kota')) {
        setTimeout(() => {
            document.getElementById('kabupaten_kota').value = data.kabupaten_kota;
            updateCombinedLocation();
        }, 50);
    }
    if (data.lokasi_detail && document.getElementById('lokasi_detail')) {
        document.getElementById('lokasi_detail').value = data.lokasi_detail;
    }
    if (data.kronologi && document.getElementById('kronologi')) {
        document.getElementById('kronologi').value = data.kronologi;
    }
    updateCombinedLocation();
}

// 7. popup dialog & submit
function initModals() {
    document.querySelectorAll('[data-modal-target]').forEach(trigger => {
        trigger.addEventListener('click', function (e) {
            e.preventDefault();
            const targetId = this.getAttribute('data-modal-target');

            // Jika trigger adalah pembuka modal kirim laporan, validasi input dasar terlebih dahulu
            if (targetId === 'modalKirimLaporan') {
                const form = document.getElementById('formLaporan');
                if (form) {
                    updateCombinedLocation();
                    const persetujuan = document.getElementById('persetujuan');
                    if (persetujuan && !persetujuan.checked) {
                        alert('Mohon centang persetujuan sebelum mengirim laporan.');
                        persetujuan.focus();
                        return;
                    }

                    const jenis = document.getElementById('jenis_kekerasan')?.value;
                    const tgl = document.getElementById('tanggal_kejadian')?.value;
                    const kronologi = document.getElementById('kronologi')?.value;

                    if (!jenis || !tgl || !kronologi) {
                        alert('Harap lengkapi semua isian wajib (Jenis kekerasan, Tanggal kejadian, dan Kronologi) sebelum mengirim.');
                        return;
                    }
                }
                populateModalSummary();
            }

            const modal = document.getElementById(targetId);
            if (modal) {
                modal.classList.add('active');
            }
        });
    });

    document.querySelectorAll('.modal-close-btn, [data-modal-close]').forEach(btn => {
        btn.addEventListener('click', function () {
            const modal = this.closest('.modal-overlay');
            if (modal) modal.classList.remove('active');
        });
    });

    document.querySelectorAll('.modal-overlay').forEach(overlay => {
        overlay.addEventListener('click', function (e) {
            if (e.target === this) this.classList.remove('active');
        });
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('.modal-overlay.active').forEach(m => m.classList.remove('active'));
        }
    });

    const btnSubmitFinal = document.getElementById('btnSubmitFinal');
    if (btnSubmitFinal) {
        btnSubmitFinal.addEventListener('click', function () {
            submitReport();
        });
    }
}

function populateModalSummary() {
    updateCombinedLocation();
    const jenis = document.getElementById('jenis_kekerasan')?.value || '-';
    const wilayah = document.getElementById('lokasi_kejadian')?.value || document.getElementById('kabupaten_kota')?.value || document.getElementById('provinsi')?.value || 'Kota Bandung';
    const anonim = (document.getElementById('anonymityBadge')?.getAttribute('data-active') !== 'false') ? 'Anonim' : 'Nama terdaftar';

    const modalJenis = document.getElementById('modalPreviewJenis');
    if (modalJenis) modalJenis.textContent = jenis;

    const modalWilayah = document.getElementById('modalPreviewWilayah');
    if (modalWilayah) modalWilayah.textContent = wilayah;

    const modalAnonim = document.getElementById('modalPreviewAnonim');
    if (modalAnonim) modalAnonim.textContent = anonim;
}

function submitReport() {
    const form = document.getElementById('formLaporan');
    if (!form) return;

    updateCombinedLocation();

    const persetujuan = document.getElementById('persetujuan');
    if (persetujuan && !persetujuan.checked) {
        alert('Mohon centang persetujuan sebelum mengirim laporan.');
        persetujuan.focus();
        return;
    }

    const jenisKekerasan = document.getElementById('jenis_kekerasan')?.value;
    const tanggalKejadian = document.getElementById('tanggal_kejadian')?.value;
    let lokasiKejadian = document.getElementById('lokasi_kejadian')?.value;
    if (!lokasiKejadian || !lokasiKejadian.trim()) {
        const detail = document.getElementById('lokasi_detail')?.value || '';
        const kab = document.getElementById('kabupaten_kota')?.value || '';
        const prov = document.getElementById('provinsi')?.value || '';
        lokasiKejadian = [detail, kab, prov].filter(Boolean).join(', ');
        if (document.getElementById('lokasi_kejadian')) {
            document.getElementById('lokasi_kejadian').value = lokasiKejadian;
        }
    }
    const kronologi = document.getElementById('kronologi')?.value;

    if (!jenisKekerasan || !tanggalKejadian || !kronologi) {
        alert('Harap lengkapi semua kolom wajib.');
        return;
    }

    // Bersihkan draf lokal
    localStorage.removeItem(STORAGE_KEY_DRAFT);

    // Cek apakah berjalan di lingkungan Laravel backend
    const formAction = form.getAttribute('action') || '';
    const isLaravel = formAction && !formAction.endsWith('.html') && formAction !== '#';

    if (isLaravel) {
        const btnSubmit = document.getElementById('btnSubmitFinal');
        if (btnSubmit) {
            btnSubmit.disabled = true;
            btnSubmit.textContent = 'Mengirim laporan...';
        }
        form.submit();
        return;
    }

    // Fallback mode standalone frontend (demo tanpa server)
    const rawId = Math.floor(100 + Math.random() * 900);
    const newId = `AMK-${new Date().getFullYear()}-${String(rawId).padStart(4, '0')}`;
    const now = new Date();
    const dateFormatted = now.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric' }) +
        ' · ' + now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) + ' WIB';

    const newReport = {
        id: newId,
        rawId: rawId,
        tanggal: dateFormatted,
        tanggalKejadian: tanggalKejadian,
        perkiraanWaktu: document.getElementById('perkiraan_waktu')?.value || '-',
        jenis: jenisKekerasan,
        lokasi: lokasiKejadian,
        kronologi: kronologi,
        isAnonim: document.getElementById('anonymityBadge')?.getAttribute('data-active') !== 'false',
        status: 'diajukan',
        statusLabel: 'Dalam peninjauan',
        bukti: selectedFiles.slice()
    };

    const existing = getStoredReports();
    existing.unshift(newReport);
    localStorage.setItem(STORAGE_KEY_REPORTS, JSON.stringify(existing));
    sessionStorage.setItem('amankan_last_submitted', JSON.stringify(newReport));

    window.location.href = 'confirm.html';
}

// 8. tampilkan tabel laporan & detail
function getStoredReports() {
    const data = localStorage.getItem(STORAGE_KEY_REPORTS);
    if (!data) {
        localStorage.setItem(STORAGE_KEY_REPORTS, JSON.stringify(DEFAULT_REPORTS));
        return DEFAULT_REPORTS;
    }
    try {
        return JSON.parse(data);
    } catch {
        return DEFAULT_REPORTS;
    }
}

function renderReportsTable() {
    const tbody = document.getElementById('reportsTableBody');
    if (!tbody) return;

    const reports = getStoredReports();
    const urlParams = new URLSearchParams(window.location.search);
    const filterStatus = urlParams.get('status') || '';
    const filterCari = (urlParams.get('cari') || '').toLowerCase().trim();

    let filtered = reports.filter(r => {
        let matchStatus = true;
        let matchCari = true;

        if (filterStatus) {
            if (filterStatus === 'diajukan') {
                matchStatus = (r.status === 'diajukan' || r.status === 'dalam_peninjauan');
            } else {
                matchStatus = (r.status === filterStatus);
            }
        }

        if (filterCari) {
            matchCari = r.id.toLowerCase().includes(filterCari);
        }

        return matchStatus && matchCari;
    });

    tbody.innerHTML = '';

    if (filtered.length === 0) {
        const trEmpty = document.createElement('tr');
        trEmpty.innerHTML = `
            <td colspan="5" style="text-align: center; padding: 48px 20px; background: #faf8fb;">
                <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 10px;">
                    <div style="width: 54px; height: 54px; border-radius: 50%; background: #f3ebf6; display: flex; align-items: center; justify-content: center; color: var(--amk-purple);">
                        <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                            <line x1="8" y1="11" x2="14" y2="11"></line>
                        </svg>
                    </div>
                    <div style="font-size: 15px; font-weight: 700; color: var(--text-main);">
                        Tidak ada laporan ditemukan
                    </div>
                    <div style="font-size: 13px; color: var(--text-muted); max-width: 420px; line-height: 1.5;">
                        ${filterStatus ? `Belum ada laporan dengan status "<strong>${escapeHtml(filterStatus)}</strong>" (misal: belum ada yang diproses atau disetujui petugas).` :
                          (filterCari ? `Tidak ada laporan yang cocok dengan kata kunci pencarian "<strong>${escapeHtml(filterCari)}</strong>".` :
                          'Kamu belum memiliki riwayat pengajuan laporan kekerasan.')}
                    </div>
                    ${(filterStatus || filterCari) ? `
                        <a href="index.html" class="btn-secondary-amk" style="margin-top: 6px; font-size: 12.5px; padding: 6px 16px;">
                            Atur ulang filter
                        </a>
                    ` : `
                        <a href="create.html" class="btn-primary-amk" style="margin-top: 6px; font-size: 12.5px; padding: 6px 16px;">
                            + Buat laporan baru
                        </a>
                    `}
                </div>
            </td>
        `;
        tbody.appendChild(trEmpty);
    }

    filtered.forEach(item => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td>
                <span class="table-id-badge">${escapeHtml(item.id)}</span>
            </td>
            <td>
                ${escapeHtml(item.tanggal)}
            </td>
            <td>
                ${item.isAnonim ? `Anonim · P-${String(item.rawId).padStart(4, '0')}` : 'Nama terdaftar'}
            </td>
            <td>
                <span class="status-badge ${item.status}">${escapeHtml(item.statusLabel || 'Dalam peninjauan')}</span>
            </td>
            <td style="text-align: right;">
                <a href="show.html?id=${encodeURIComponent(item.id)}" class="btn-table-action">
                    Buka laporan
                </a>
            </td>
        `;
        tbody.appendChild(tr);
    });

    // Check draft
    const draft = localStorage.getItem(STORAGE_KEY_DRAFT);
    const rowDraft = document.getElementById('rowDraftLaporan');
    const badgeDraft = document.getElementById('badgeDraftCount');

    if (draft && rowDraft) {
        try {
            const dData = JSON.parse(draft);
            rowDraft.style.display = '';
            const savedEl = document.getElementById('draftSavedAt');
            if (savedEl && dData.saved_at) {
                const d = new Date(dData.saved_at);
                savedEl.textContent = 'Diubah ' + d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' }) + ' · ' +
                    d.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) + ' WIB';
            }
            if (badgeDraft) badgeDraft.style.display = '';
        } catch {}
    } else {
        if (rowDraft) rowDraft.style.display = 'none';
        if (badgeDraft) badgeDraft.style.display = 'none';
    }

    const note = document.getElementById('tableCountNote');
    if (note) {
        note.textContent = `${filtered.length + (draft ? 1 : 0)} item ditampilkan · Draf belum dikirim dan belum ditinjau petugas.`;
    }
}

function renderReportDetail() {
    const urlParams = new URLSearchParams(window.location.search);
    const reportId = urlParams.get('id') || 'AMK-2026-0142';

    const reports = getStoredReports();
    const item = reports.find(r => r.id === reportId) || reports[0] || DEFAULT_REPORTS[0];

    const elId = document.getElementById('detailReportId');
    if (elId) elId.textContent = item.id;

    const elBadgeId = document.getElementById('badgeReportId');
    if (elBadgeId) elBadgeId.textContent = item.id;

    const elJenis = document.getElementById('detailJenis');
    if (elJenis) elJenis.textContent = item.jenis;

    const elTanggalKejadian = document.getElementById('detailTanggalKejadian');
    if (elTanggalKejadian) elTanggalKejadian.textContent = item.tanggalKejadian;

    const elPerkiraanWaktu = document.getElementById('detailPerkiraanWaktu');
    if (elPerkiraanWaktu) elPerkiraanWaktu.textContent = item.perkiraanWaktu || 'Tidak dicatat';

    const elLokasi = document.getElementById('detailLokasi');
    if (elLokasi) elLokasi.textContent = item.lokasi;

    const elIdentitas = document.getElementById('detailIdentitas');
    if (elIdentitas) {
        elIdentitas.textContent = item.isAnonim
            ? `Anonim · P-${String(item.rawId).padStart(4, '0')} · Nama dan kontak tidak ditampilkan`
            : 'Nama terdaftar';
    }

    const elKronologi = document.getElementById('detailKronologi');
    if (elKronologi) elKronologi.textContent = item.kronologi;

    const elTanggalKirim = document.getElementById('detailTanggalKirim');
    if (elTanggalKirim) elTanggalKirim.textContent = item.tanggal;

    const elStatus = document.getElementById('detailStatusBadge');
    if (elStatus) {
        elStatus.className = `status-badge ${item.status}`;
        elStatus.textContent = item.statusLabel || 'Dalam peninjauan';
    }

    const elBuktiContainer = document.getElementById('detailBuktiContainer');
    if (elBuktiContainer) {
        if (item.bukti && item.bukti.length > 0) {
            elBuktiContainer.innerHTML = item.bukti.map(b => `
                <div style="display: flex; align-items: center; justify-content: space-between; padding: 10px 14px; background: #fbf6f9; border-radius: var(--radius-sm); border: 1px solid var(--border-card); margin-bottom: 8px;">
                    <div style="display: flex; align-items: center; gap: 10px; font-size: 13px;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                        <span>${escapeHtml(b.name)}</span>
                    </div>
                    <span style="font-size: 12px; color: var(--text-light);">${b.size || ''}</span>
                </div>
            `).join('');
        } else {
            elBuktiContainer.innerHTML = `
                <div style="border: 1.5px dashed var(--border-input); border-radius: var(--radius-md); padding: 24px; text-align: center; background: #fdfcfd;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin: 0 auto 8px; color: var(--text-light); display: block;">
                        <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                    <div style="font-size: 13.5px; font-weight: 600; color: var(--text-main); margin-bottom: 4px;">
                        Tidak ada bukti dilampirkan
                    </div>
                    <div style="font-size: 12px; color: var(--text-muted);">
                        Laporan ini dikirim tanpa berkas. Bukti bukan syarat untuk mulai bercerita.
                    </div>
                </div>
            `;
        }
    }
}

function renderConfirmPage() {
    const raw = sessionStorage.getItem('amankan_last_submitted');
    let report = null;
    if (raw) {
        try { report = JSON.parse(raw); } catch {}
    }

    const titleEl = document.getElementById('confirmPageTitle');
    const idEl = document.getElementById('confirmReportId');
    const jenisEl = document.getElementById('confirmJenis');
    const tanggalEl = document.getElementById('confirmTanggal');
    const lokasiEl = document.getElementById('confirmLokasi');
    const anonimEl = document.getElementById('confirmAnonim');
    const detailLink = document.getElementById('confirmDetailLink');

    if (report) {
        if (titleEl) titleEl.innerHTML = 'Laporan berhasil dikirim ✓';
        if (idEl) idEl.textContent = report.id;
        if (jenisEl) jenisEl.textContent = report.jenis;
        if (tanggalEl) tanggalEl.textContent = report.tanggalKejadian;
        if (lokasiEl) lokasiEl.textContent = report.lokasi;
        if (anonimEl) anonimEl.textContent = report.isAnonim ? 'Anonim aktif' : 'Nama terdaftar';
        if (detailLink) detailLink.href = `show.html?id=${encodeURIComponent(report.id)}`;
    }
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text || '';
    return div.innerHTML;
}
