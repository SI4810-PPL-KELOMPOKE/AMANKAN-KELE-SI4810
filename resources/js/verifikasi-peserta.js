/* =========================================================
   VERIFIKASI PESERTA - AMANKAN
   ========================================================= */

document.addEventListener('DOMContentLoaded', function () {
    const pilihSemua = document.getElementById('pilihSemua');
    const jumlahTerpilih = document.getElementById('jumlahTerpilih');
    const formMassal = document.getElementById('formVerifikasiMassal');

    // Event tombol verifikasi massal
    document.querySelectorAll('.vp-verifikasi-button').forEach(function (button) {
        button.addEventListener('click', function () {
            const status = this.dataset.status;
            window.kirimVerifikasiMassal(status);
        });
    });

    const checkboxPeserta = () => {
        return document.querySelectorAll('.pilihPeserta');
    };

    const checkboxTerpilih = () => {
        return document.querySelectorAll('.pilihPeserta:checked');
    };

    // Memperbarui jumlah peserta terpilih.
    function perbaruiPilihan() {
        const semua = checkboxPeserta();
        const terpilih = checkboxTerpilih();

        if (jumlahTerpilih) {
            jumlahTerpilih.textContent =
                `(${terpilih.length} dipilih)`;
        }

        if (pilihSemua) {
            pilihSemua.checked =
                semua.length > 0 &&
                terpilih.length === semua.length;

            pilihSemua.indeterminate =
                terpilih.length > 0 &&
                terpilih.length < semua.length;
        }
    }

    // Pilih seluruh peserta yang tersedia pada halaman.
    if (pilihSemua) {
        pilihSemua.addEventListener('change', function () {
            checkboxPeserta().forEach(function (checkbox) {
                checkbox.checked = pilihSemua.checked;
            });

            perbaruiPilihan();
        });
    }

    // Memantau perubahan checkbox individu.
    checkboxPeserta().forEach(function (checkbox) {
        checkbox.addEventListener('change', perbaruiPilihan);
    });

    // Memproses keputusan massal.
    window.kirimVerifikasiMassal = function (status) {
        if (!formMassal) {
            return;
        }

        const terpilih = checkboxTerpilih();

        if (terpilih.length === 0) {
            alert('Pilih minimal satu peserta terlebih dahulu.');
            return;
        }

        if (terpilih.length > 100) {
            alert('Maksimal 100 peserta dapat diproses sekaligus.');
            return;
        }

        if (!['diterima', 'ditolak'].includes(status)) {
            alert('Status verifikasi tidak valid.');
            return;
        }

        const kataAksi = status === 'diterima'
            ? 'menerima'
            : 'menolak';

        const konfirmasi = window.confirm(
            `Apakah kamu yakin ingin ${kataAksi} ${terpilih.length} peserta terpilih?`
        );

        if (!konfirmasi) {
            return;
        }

        // Hindari input status ganda.
        const statusLama = formMassal.querySelector(
            'input[name="status_pendaftaran"]'
        );

        if (statusLama) {
            statusLama.remove();
        }

        const inputStatus = document.createElement('input');
        inputStatus.type = 'hidden';
        inputStatus.name = 'status_pendaftaran';
        inputStatus.value = status;

        formMassal.appendChild(inputStatus);

        formMassal.submit();
    };

    // Inisialisasi tampilan.
    perbaruiPilihan();
});
