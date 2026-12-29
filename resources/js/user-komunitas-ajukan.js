/**
 * AMANKAN — Form Ajukan Keanggotaan Komunitas (Ruang Pengguna / U12)
 * Figma Node: 276-4534
 */

document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('formCalonAnggota');
    const selectKomunitas = document.getElementById('pilihKomunitas');
    const namaInput = document.getElementById('namaPanggilan');
    const domisiliInput = document.getElementById('wilayahDomisili');
    const alasanInput = document.getElementById('alasanBergabung');
    const consentCheckbox = document.getElementById('setujuPrivasi');

    const btnSubmit = document.getElementById('btnKirimPengajuan');
    const btnBatal = document.getElementById('btnBatalPengajuan');
    const btnBacaAturan = document.getElementById('btnBacaAturan');

    // Panel Validasi
    const validationPanel = document.getElementById('validationSummaryPanel');
    const validationAlasanBox = document.getElementById('validationAlasanBox');
    const validationAlasanMsg = document.getElementById('validationAlasanMsg');
    const validationConsentMsg = document.getElementById('validationConsentMsg');

    // Elemen Ringkasan Komunitas
    const breadcrumbKomunitas = document.getElementById('breadcrumbKomunitasLink');
    const statusTahapPill = document.getElementById('statusTahapPill');
    const summaryNama = document.getElementById('summaryNamaKomunitas');
    const summaryStatus = document.getElementById('summaryStatusKomunitas');
    const summaryWilayah = document.getElementById('summaryWilayahKomunitas');
    const summaryKontak = document.getElementById('summaryKontakKomunitas');
    const summaryKapasitas = document.getElementById('summaryKapasitasKomunitas');
    const modalAturanNama = document.getElementById('modalAturanKomunitasNama');

    // Modals
    const modalKirim = document.getElementById('modalKonfirmasiKirim');
    const modalBatal = document.getElementById('modalKonfirmasiBatal');
    const modalAturan = document.getElementById('modalAturanKomunitas');
    const btnConfirmKirim = document.getElementById('btnYaKirimPengajuan');
    const btnConfirmBatal = document.getElementById('btnYaBatalkan');

    let isDirty = false;
    let isSubmittingConfirmed = false;

    [namaInput, domisiliInput, alasanInput].forEach(function (el) {
        if (el) {
            el.addEventListener('input', function () {
                isDirty = true;
            });
        }
    });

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

    // Close handlers for all modals (close button, backdrop click, Escape)
    document.querySelectorAll('[data-close-modal]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const targetId = this.getAttribute('data-close-modal');
            closeModal(document.getElementById(targetId));
        });
    });

    [modalKirim, modalBatal, modalAturan].forEach(function (modal) {
        if (modal) {
            modal.addEventListener('click', function (e) {
                if (e.target === modal) {
                    closeModal(modal);
                }
            });
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeModal(modalKirim);
            closeModal(modalBatal);
            closeModal(modalAturan);
        }
    });

    // Update ringkasan saat memilih komunitas berbeda (ketika dropdown tersedia)
    function syncSelectedCommunity() {
        if (!selectKomunitas) return;
        const opt = selectKomunitas.options[selectKomunitas.selectedIndex];
        if (!opt) return;

        const nama = opt.dataset.nama || '';
        const wilayah = opt.dataset.wilayah || '';
        const kontak = opt.dataset.kontak || 'Koordinator melalui AMANKAN';
        const anggota = opt.dataset.anggota || '0';
        const joinUrl = opt.dataset.joinUrl || '#';
        const detailUrl = opt.dataset.detailUrl || '#';
        const memberStatus = opt.dataset.memberStatus || '';

        if (form) form.action = joinUrl;
        if (breadcrumbKomunitas) {
            breadcrumbKomunitas.textContent = nama;
            breadcrumbKomunitas.href = detailUrl;
        }
        if (summaryNama) summaryNama.textContent = nama;
        if (summaryWilayah) summaryWilayah.textContent = wilayah + ' · Daring dan luring';
        if (summaryKontak) summaryKontak.textContent = kontak;
        if (summaryKapasitas) summaryKapasitas.textContent = anggota + ' anggota aktif · Terbuka untuk anggota baru';
        if (modalAturanNama) modalAturanNama.textContent = nama;

        if (btnConfirmBatal) {
            btnConfirmBatal.href = detailUrl;
        }

        if (statusTahapPill) {
            statusTahapPill.className = 'status-pill';
            if (memberStatus === 'aktif') {
                statusTahapPill.classList.add('green');
                statusTahapPill.textContent = 'Sudah menjadi anggota';
            } else if (memberStatus === 'menunggu') {
                statusTahapPill.classList.add('amber');
                statusTahapPill.textContent = 'Menunggu persetujuan';
            } else {
                statusTahapPill.classList.add('amber');
                statusTahapPill.textContent = 'Belum dikirim';
            }
        }

        if (btnSubmit) {
            if (memberStatus === 'aktif') {
                btnSubmit.disabled = true;
                btnSubmit.textContent = 'Sudah menjadi anggota aktif';
            } else if (memberStatus === 'menunggu') {
                btnSubmit.disabled = true;
                btnSubmit.textContent = 'Permintaan sedang menunggu';
            } else {
                btnSubmit.disabled = false;
                btnSubmit.textContent = 'Kirim pengajuan';
            }
        }
    }

    if (selectKomunitas) {
        selectKomunitas.addEventListener('change', syncSelectedCommunity);
        syncSelectedCommunity();
    }

    // Validasi formulir sebelum membuka dialog konfirmasi kirim
    function validateForm() {
        let valid = true;

        const namaVal = namaInput ? namaInput.value.trim() : '';
        const domisiliVal = domisiliInput ? domisiliInput.value.trim() : '';
        const alasanVal = alasanInput ? alasanInput.value.trim() : '';
        const consentChecked = consentCheckbox ? consentCheckbox.checked : true;

        if (namaVal === '') {
            valid = false;
        }
        if (domisiliVal === '') {
            valid = false;
        }
        if (alasanVal.length < 5) {
            valid = false;
            if (alasanInput) alasanInput.classList.add('form-input-error');
            if (validationAlasanBox) validationAlasanBox.style.display = 'flex';
            if (validationAlasanMsg) {
                validationAlasanMsg.textContent = 'Tuliskan setidaknya satu kalimat tentang minatmu.';
            }
        } else {
            if (alasanInput) alasanInput.classList.remove('form-input-error');
            if (validationAlasanBox) validationAlasanBox.style.display = 'none';
        }

        if (!consentChecked) {
            valid = false;
            if (validationConsentMsg) validationConsentMsg.style.display = 'block';
        } else {
            if (validationConsentMsg) validationConsentMsg.style.display = 'none';
        }

        if (validationPanel) {
            validationPanel.classList.toggle('visible', !valid);
        }

        if (!valid && validationPanel) {
            validationPanel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        return valid;
    }

    if (form) {
        form.addEventListener('submit', function (e) {
            if (isSubmittingConfirmed) {
                return;
            }
            e.preventDefault();
            if (validateForm()) {
                openModal(modalKirim);
            }
        });
    }

    if (btnConfirmKirim && form) {
        btnConfirmKirim.addEventListener('click', function () {
            isSubmittingConfirmed = true;
            closeModal(modalKirim);
            form.submit();
        });
    }

    if (btnBatal) {
        btnBatal.addEventListener('click', function () {
            if (isDirty || (alasanInput && alasanInput.value.trim() !== '')) {
                openModal(modalBatal);
            } else if (btnConfirmBatal && btnConfirmBatal.href) {
                window.location.href = btnConfirmBatal.href;
            }
        });
    }

    if (btnBacaAturan) {
        btnBacaAturan.addEventListener('click', function () {
            openModal(modalAturan);
        });
    }

    if (alasanInput) {
        alasanInput.addEventListener('input', function () {
            if (alasanInput.value.trim().length >= 5) {
                alasanInput.classList.remove('form-input-error');
                if (consentCheckbox && consentCheckbox.checked && validationPanel) {
                    validationPanel.classList.remove('visible');
                }
            }
        });
    }

    if (consentCheckbox) {
        consentCheckbox.addEventListener('change', function () {
            if (consentCheckbox.checked) {
                if (validationConsentMsg) validationConsentMsg.style.display = 'none';
                if (alasanInput && alasanInput.value.trim().length >= 5 && validationPanel) {
                    validationPanel.classList.remove('visible');
                }
            }
        });
    }

    // Tutup Alert Flash
    document.querySelectorAll('.komunitas-alert-close').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const alertBox = this.closest('.komunitas-alert');
            if (alertBox) alertBox.remove();
        });
    });
});
