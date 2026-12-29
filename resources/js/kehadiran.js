/* =========================================================
   KEHADIRAN PESERTA - AMANKAN
   ========================================================= */

document.addEventListener('DOMContentLoaded', function () {

    const formKehadiran = document.querySelectorAll('.form-kehadiran');

    // Konfirmasi dan mencegah pengiriman form berulang.
    formKehadiran.forEach(function (form) {

        form.addEventListener('submit', function (event) {

            const selectStatus = form.querySelector(
                'select[name="status_kehadiran"]'
            );

            const tombolSimpan = form.querySelector(
                '.kehadiran-save-button'
            );

            if (!selectStatus || !tombolSimpan) {
                return;
            }

            const status = selectStatus.value;

            const labelStatus = {
                hadir: 'Hadir',
                tidak_hadir: 'Tidak hadir',
                belum: 'Belum dicatat'
            };

            const konfirmasi = window.confirm(
                `Apakah kamu yakin ingin mengubah status kehadiran menjadi "${labelStatus[status]}"?`
            );

            if (!konfirmasi) {
                event.preventDefault();
                return;
            }

            // Mencegah tombol diklik berulang.
            tombolSimpan.disabled = true;
            tombolSimpan.textContent = 'Menyimpan...';

        });

    });

});
