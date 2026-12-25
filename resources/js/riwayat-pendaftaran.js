document.addEventListener('click', function (event) {
    const closeButton = event.target.closest('.history-alert-close');

    if (!closeButton) return;

    const alert = closeButton.closest('.history-alert');

    if (!alert) return;

    alert.classList.add('is-closing');

    window.setTimeout(function () {
        alert.remove();
    }, 220);
});

// Konfirmasi pembatalan pendaftaran.
document.addEventListener('submit', function (event) {
    const form = event.target;

    if (!form.matches('form[data-cancel-form]')) {
        return;
    }

    const dikonfirmasi = window.confirm(
        'Apakah kamu yakin ingin membatalkan pendaftaran ini?'
    );

    if (!dikonfirmasi) {
        event.preventDefault();
        return;
    }

    const button = form.querySelector('button[type="submit"]');

    if (button) {
        button.disabled = true;
        button.textContent = 'Memproses...';
    }
});