document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('.registration-form-card form');
    const motivation = document.getElementById('motivasi');
    const submitButton = document.querySelector('.btn-submit-registration');

    // Penghitung karakter motivasi
    if (motivation) {
        const counter = document.createElement('small');

        counter.className = 'field-hint motivation-counter';
        counter.style.display = 'block';
        counter.style.textAlign = 'right';

        motivation.parentNode.appendChild(counter);

        function updateCounter() {
            counter.textContent = `${motivation.value.length}/1000 karakter`;
        }

        motivation.addEventListener('input', updateCounter);
        updateCounter();
    }

    // Konfirmasi dan pencegahan pengiriman berulang
    if (form && submitButton) {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                return;
            }

            const confirmed = window.confirm(
                'Apakah kamu yakin ingin mengirim pendaftaran program ini?'
            );

            if (!confirmed) {
                event.preventDefault();
                return;
            }

            submitButton.disabled = true;
            submitButton.textContent = 'Mengirim...';
        });
    }
});
