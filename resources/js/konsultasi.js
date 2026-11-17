// USR-02 Pendaftaran Konsultasi dan Pendampingan

document.addEventListener('DOMContentLoaded', () => {
    // Sidebar di layar kecil
    const toggle = document.getElementById('kslMenuToggle');
    const sidebar = document.getElementById('sidebar');
    if (toggle && sidebar) {
        toggle.addEventListener('click', () => sidebar.classList.toggle('open'));
    }

    // Pilih tanggal -> tampilkan jam pada tanggal tersebut
    const dateButtons = document.querySelectorAll('[data-ksl-date]');
    const slotGroups = document.querySelectorAll('[data-ksl-slots]');

    const tampilkanTanggal = (tanggal) => {
        dateButtons.forEach((btn) => {
            const aktif = btn.dataset.kslDate === tanggal;
            btn.classList.toggle('active', aktif);
            btn.setAttribute('aria-pressed', aktif ? 'true' : 'false');
        });
        slotGroups.forEach((group) => {
            group.hidden = group.dataset.kslSlots !== tanggal;
        });
    };

    dateButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            tampilkanTanggal(btn.dataset.kslDate);
            // Pilih jam pertama di tanggal itu jika belum ada yang dipilih
            const group = document.querySelector(`[data-ksl-slots="${btn.dataset.kslDate}"]`);
            const terpilih = group && group.querySelector('input:checked');
            if (group && !terpilih) {
                const pertama = group.querySelector('input[name="id_jadwal"]');
                if (pertama) {
                    pertama.checked = true;
                    pertama.dispatchEvent(new Event('change', { bubbles: true }));
                }
            }
        });
    });

    if (dateButtons.length) {
        const awal = document.querySelector('[data-ksl-date].active') || dateButtons[0];
        tampilkanTanggal(awal.dataset.kslDate);
    }

    // Ringkasan jadwal terpilih di atas tombol kirim
    const ringkasan = document.getElementById('kslRingkasanJadwal');
    document.querySelectorAll('input[name="id_jadwal"]').forEach((input) => {
        input.addEventListener('change', () => {
            if (ringkasan && input.checked) {
                ringkasan.textContent = input.dataset.label || '';
            }
        });
    });

    // Dialog konfirmasi batal
    document.querySelectorAll('[data-ksl-open-dialog]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const dialog = document.getElementById(btn.dataset.kslOpenDialog);
            if (dialog && typeof dialog.showModal === 'function') {
                dialog.showModal();
            }
        });
    });

    document.querySelectorAll('[data-ksl-close-dialog]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const dialog = btn.closest('dialog');
            if (dialog) {
                dialog.close();
            }
        });
    });
});
