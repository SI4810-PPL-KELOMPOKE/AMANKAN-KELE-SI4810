/**
 * Interaksi Halaman Login Admin & Pemulihan Kata Sandi — AMANKAN
 */
document.addEventListener('DOMContentLoaded', function () {
    // 1. Toggle Tampilkan / Sembunyikan Kata Sandi
    const passwordInput = document.getElementById('password');
    const togglePasswordBtn = document.getElementById('togglePasswordBtn');
    const iconEyeOff = document.getElementById('iconEyeOff');
    const iconEyeOn = document.getElementById('iconEyeOn');

    if (passwordInput && togglePasswordBtn) {
        togglePasswordBtn.addEventListener('click', function () {
            const isPassword = passwordInput.getAttribute('type') === 'password';
            passwordInput.setAttribute('type', isPassword ? 'text' : 'password');

            if (iconEyeOff && iconEyeOn) {
                iconEyeOff.classList.toggle('is-hidden', isPassword);
                iconEyeOn.classList.toggle('is-hidden', !isPassword);
            }

            togglePasswordBtn.setAttribute(
                'aria-label',
                isPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'
            );
        });
    }

    // 2. Peralihan Panel Login <-> Pemulihan Kata Sandi
    const loginPanel = document.getElementById('loginPanel');
    const recoveryPanel = document.getElementById('recoveryPanel');
    const openRecoveryBtn = document.getElementById('openRecoveryBtn');
    const backToLoginBtn = document.getElementById('backToLoginBtn');
    const recoveryForm = document.getElementById('recoveryForm');
    const recoveryFeedbackBox = document.getElementById('recoveryFeedbackBox');
    const recoveryCountdown = document.getElementById('recoveryCountdown');
    const emailLoginInput = document.getElementById('email');
    const emailRecoveryInput = document.getElementById('recoveryEmail');

    let countdownInterval = null;

    function startCountdown(seconds) {
        if (!recoveryCountdown) return;
        if (countdownInterval) clearInterval(countdownInterval);

        let remaining = seconds;
        const updateText = () => {
            const mins = String(Math.floor(remaining / 60)).padStart(2, '0');
            const secs = String(remaining % 60).padStart(2, '0');
            recoveryCountdown.textContent = 'Kirim ulang dalam ' + mins + ':' + secs;
        };

        updateText();
        countdownInterval = setInterval(function () {
            remaining -= 1;
            if (remaining <= 0) {
                clearInterval(countdownInterval);
                recoveryCountdown.textContent = 'Kamu dapat mengirim ulang tautan pemulihan sekarang.';
                return;
            }
            updateText();
        }, 1000);
    }

    if (openRecoveryBtn && loginPanel && recoveryPanel) {
        openRecoveryBtn.addEventListener('click', function (e) {
            e.preventDefault();
            if (emailLoginInput && emailRecoveryInput && emailLoginInput.value && !emailRecoveryInput.value) {
                emailRecoveryInput.value = emailLoginInput.value;
            }
            loginPanel.classList.add('is-hidden');
            recoveryPanel.classList.remove('is-hidden');
            startCountdown(59);
        });
    }

    if (backToLoginBtn && loginPanel && recoveryPanel) {
        backToLoginBtn.addEventListener('click', function (e) {
            e.preventDefault();
            recoveryPanel.classList.add('is-hidden');
            loginPanel.classList.remove('is-hidden');
            if (countdownInterval) clearInterval(countdownInterval);
        });
    }

    if (recoveryForm) {
        recoveryForm.addEventListener('submit', function (e) {
            e.preventDefault();
            if (recoveryFeedbackBox) {
                recoveryFeedbackBox.style.boxShadow = '0 0 0 2px rgba(73, 54, 83, 0.18)';
                setTimeout(function () {
                    recoveryFeedbackBox.style.boxShadow = 'none';
                }, 600);
            }
            startCountdown(59);
        });
    }
});

