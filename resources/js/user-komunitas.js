/**
 * AMANKAN — Ruang Pengguna: Komunitas & Detail Komunitas
 * Figma Node: 276-4116
 */

document.addEventListener('DOMContentLoaded', function () {
    // 1. Pencarian & Filter Wilayah Komunitas (Halaman Index)
    const searchInput = document.getElementById('searchKomunitas');
    const wilayahSelect = document.getElementById('filterWilayah');
    const cards = Array.from(document.querySelectorAll('.komunitas-card[data-id]'));
    const emptyState = document.getElementById('komunitasEmptyState');

    function filterKomunitas() {
        if (!cards.length) return;

        const keyword = searchInput ? searchInput.value.toLowerCase().trim() : '';
        const wilayah = wilayahSelect ? wilayahSelect.value.toLowerCase().trim() : '';

        let visibleCount = 0;

        cards.forEach(function (card) {
            const nama = (card.dataset.nama || '').toLowerCase();
            const deskripsi = (card.dataset.deskripsi || '').toLowerCase();
            const cardWilayah = (card.dataset.wilayah || '').toLowerCase();

            const matchKeyword =
                keyword === '' ||
                nama.includes(keyword) ||
                deskripsi.includes(keyword) ||
                cardWilayah.includes(keyword);

            const matchWilayah =
                wilayah === '' || cardWilayah === wilayah;

            const isVisible = matchKeyword && matchWilayah;
            card.style.display = isVisible ? 'flex' : 'none';

            if (isVisible) {
                visibleCount++;
            }
        });

        if (emptyState) {
            emptyState.classList.toggle('visible', visibleCount === 0);
        }
    }

    if (searchInput) {
        searchInput.addEventListener('input', filterKomunitas);
    }

    if (wilayahSelect) {
        wilayahSelect.addEventListener('change', filterKomunitas);
    }

    // 2. Sinkronisasi Pratinjau Detail & Form Keanggotaan saat memilih kartu (Index)
    const previewContainer = document.getElementById('detailDanPermohonan');
    const detailNama = document.getElementById('detailNamaKomunitas');
    const detailDeskripsi = document.getElementById('detailDeskripsiKomunitas');
    const detailWilayah = document.getElementById('detailWilayahKomunitas');
    const detailAnggota = document.getElementById('detailAnggotaKomunitas');
    const detailKontak = document.getElementById('detailKontakKomunitas');
    const detailFullLink = document.getElementById('detailFullLink');
    const joinForm = document.getElementById('formAjukanKeanggotaan');
    const inputDomisili = document.getElementById('wilayahDomisili');
    const requestStatusBadge = document.getElementById('permintaanStatusBadge');
    const requestKomunitasNama = document.getElementById('permintaanKomunitasNama');
    const requestStatusDesc = document.getElementById('permintaanStatusDesc');

    function selectCommunityPreview(card) {
        if (!card || !previewContainer) return;

        cards.forEach(function (item) {
            item.classList.remove('is-selected');
        });
        card.classList.add('is-selected');

        const nama = card.dataset.namaDisplay || '';
        const deskripsi = card.dataset.deskripsiDisplay || '';
        const wilayah = card.dataset.wilayahDisplay || '';
        const kontak = card.dataset.kontakDisplay || 'Kirim pesan melalui kanal komunitas AMANKAN';
        const totalAnggota = card.dataset.anggota || '0';
        const detailUrl = card.dataset.detailUrl || '#';
        const joinUrl = card.dataset.joinUrl || '#';
        const memberStatus = card.dataset.memberStatus || '';

        if (detailNama) detailNama.textContent = nama;
        if (detailDeskripsi) detailDeskripsi.textContent = deskripsi;
        if (detailWilayah) detailWilayah.textContent = wilayah + ' · Pertemuan daring dan luring';
        if (detailAnggota) detailAnggota.textContent = totalAnggota + ' anggota aktif · Terbuka untuk anggota baru';
        if (detailKontak) detailKontak.textContent = kontak;
        if (detailFullLink) detailFullLink.href = detailUrl;
        if (joinForm) joinForm.action = joinUrl;
        if (inputDomisili && !inputDomisili.dataset.userEdited) {
            inputDomisili.value = wilayah;
        }

        if (requestKomunitasNama) {
            requestKomunitasNama.textContent = nama;
        }

        if (requestStatusBadge && requestStatusDesc) {
            requestStatusBadge.className = 'status-pill';
            if (memberStatus === 'aktif') {
                requestStatusBadge.classList.add('green');
                requestStatusBadge.textContent = 'Anggota aktif';
                requestStatusDesc.textContent = 'Kamu sudah tergabung sebagai anggota aktif di komunitas ini.';
            } else if (memberStatus === 'menunggu') {
                requestStatusBadge.classList.add('amber');
                requestStatusBadge.textContent = 'Menunggu persetujuan';
                requestStatusDesc.textContent = 'Permohonanmu sedang ditinjau oleh koordinator komunitas.';
            } else {
                requestStatusBadge.classList.add('purple');
                requestStatusBadge.textContent = 'Siap diajukan';
                requestStatusDesc.textContent = 'Isi formulir pengajuan di atas untuk mengajukan keanggotaan komunitas ini.';
            }
        }
    }

    if (inputDomisili) {
        inputDomisili.addEventListener('input', function () {
            inputDomisili.dataset.userEdited = 'true';
        });
    }

    // Klik pada kartu (selain tombol Lihat komunitas) mengganti pratinjau di bawah
    cards.forEach(function (card) {
        card.addEventListener('click', function (e) {
            if (e.target.closest('a, button')) {
                return;
            }
            selectCommunityPreview(card);
        });
    });

    // 3. Validasi Formulir Pengajuan Keanggotaan
    if (joinForm) {
        const consentCheckbox = document.getElementById('setujuPrivasi');
        const consentError = document.getElementById('consentError');

        joinForm.addEventListener('submit', function (e) {
            const namaInput = document.getElementById('namaPanggilan');
            const domisiliInput = document.getElementById('wilayahDomisili');
            const alasanInput = document.getElementById('alasanBergabung');

            let isValid = true;

            if (namaInput && namaInput.value.trim() === '') {
                namaInput.focus();
                isValid = false;
            } else if (domisiliInput && domisiliInput.value.trim() === '') {
                domisiliInput.focus();
                isValid = false;
            } else if (alasanInput && alasanInput.value.trim() === '') {
                alasanInput.focus();
                isValid = false;
            }

            if (consentCheckbox && !consentCheckbox.checked) {
                isValid = false;
                if (consentError) {
                    consentError.textContent = 'Centang persetujuan privasi dan kesepakatan komunitas terlebih dahulu.';
                    consentError.style.display = 'block';
                }
            } else if (consentError) {
                consentError.style.display = 'none';
            }

            if (!isValid) {
                e.preventDefault();
            }
        });

        if (consentCheckbox && consentError) {
            consentCheckbox.addEventListener('change', function () {
                if (consentCheckbox.checked) {
                    consentError.style.display = 'none';
                }
            });
        }
    }

    // 4. Tutup Alert Flash
    document.querySelectorAll('.komunitas-alert-close').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const alertBox = this.closest('.komunitas-alert');
            if (alertBox) {
                alertBox.remove();
            }
        });
    });
});
