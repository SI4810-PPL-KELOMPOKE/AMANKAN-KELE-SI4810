/**
 * AMANKAN — Dashboard Admin Script
 * Figma Node: 6-6496
 */

document.addEventListener('DOMContentLoaded', function () {
    // 1. Profile Dropdown Toggle
    const profileToggle = document.getElementById('profileToggleBtn');
    const profileDropdown = document.getElementById('profileDropdown');

    if (profileToggle && profileDropdown) {
        profileToggle.addEventListener('click', function (e) {
            e.stopPropagation();
            profileDropdown.classList.toggle('hidden');
        });

        document.addEventListener('click', function (e) {
            if (!profileDropdown.contains(e.target) && !profileToggle.contains(e.target)) {
                profileDropdown.classList.add('hidden');
            }
        });
    }

    // 2. Notification Popover Toggle
    const notifBtn = document.getElementById('notifBtn');
    const notifPopover = document.getElementById('notifPopover');

    if (notifBtn && notifPopover) {
        notifBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            notifPopover.classList.toggle('hidden');
        });

        document.addEventListener('click', function (e) {
            if (!notifPopover.contains(e.target) && !notifBtn.contains(e.target)) {
                notifPopover.classList.add('hidden');
            }
        });
    }

    // 3. Quick Exit (Keluar Cepat)
    const quickExitBtn = document.getElementById('quickExitBtn');
    if (quickExitBtn) {
        quickExitBtn.addEventListener('click', function (e) {
            e.preventDefault();
            // Redirect immediately to neutral safe site for privacy/safety
            window.location.replace('https://www.google.com');
        });
    }

    // 4. Bar Chart Interaction
    const chartBars = document.querySelectorAll('.chart-bar-container');
    const chartInfo = document.getElementById('chartActiveInfo');

    chartBars.forEach(function (bar) {
        bar.addEventListener('mouseenter', function () {
            const count = this.getAttribute('data-count') || '';
            const month = this.getAttribute('data-month') || '';
            if (chartInfo) {
                chartInfo.textContent = `${month}: ${count} laporan`;
            }
        });

        bar.addEventListener('mouseleave', function () {
            if (chartInfo) {
                chartInfo.textContent = 'Jumlah laporan contoh, bukan ukuran keberhasilan layanan';
            }
        });
    });

    // 5. Table Row click highlight
    const reportRows = document.querySelectorAll('.report-row');
    reportRows.forEach(function (row) {
        row.addEventListener('click', function (e) {
            // If not clicked directly on a link
            if (e.target.tagName.toLowerCase() !== 'a') {
                const link = this.querySelector('a');
                if (link) {
                    window.location.href = link.href;
                }
            }
        });
    });

    // 6. Dynamic Date fallback (if needed)
    const dateLabel = document.getElementById('dashboardCurrentDate');
    if (dateLabel && !dateLabel.dataset.custom) {
        const options = { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' };
        const today = new Date();
        try {
            const dateStr = today.toLocaleDateString('id-ID', options);
            dateLabel.textContent = `${dateStr} · Pantau antrean dan koordinasikan tindak lanjut.`;
        } catch (e) {
            // Keep default text
        }
    }
});
