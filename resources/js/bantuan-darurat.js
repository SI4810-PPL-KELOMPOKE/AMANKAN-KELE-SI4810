'use strict';

const province = document.querySelector('#province');
const city = document.querySelector('#city');
const region = document.querySelector('#region');
const cities = {
    'Jawa Barat': ['Kota Bandung', 'Kota Bekasi', 'Kota Bogor', 'Kabupaten Bandung'],
    'DKI Jakarta': ['Jakarta Pusat', 'Jakarta Selatan', 'Jakarta Barat', 'Jakarta Timur', 'Jakarta Utara', 'Kepulauan Seribu'],
    'Jawa Tengah': ['Kota Semarang', 'Kota Surakarta', 'Kabupaten Banyumas'],
    'Jawa Timur': ['Kota Surabaya', 'Kota Malang', 'Kota Kediri'],
};

const dialog = document.querySelector('#info-dialog');
const dialogTitle = document.querySelector('#dialog-title');
const dialogDescription = document.querySelector('#dialog-description');
const dialogSource = document.querySelector('#dialog-source');
let dialogTrigger;

function showInfo(title, description, source) {
    dialogTrigger = document.activeElement;
    dialogTitle.textContent = title;
    dialogDescription.textContent = description;
    dialogSource.hidden = !source;
    if (source) dialogSource.href = source;
    else dialogSource.removeAttribute('href');
    dialog.showModal();
}

dialog.addEventListener('close', () => dialogTrigger?.focus());

function updateRegion() {
    region.value = `${city.value}, ${province.value}`;
}

province.addEventListener('change', () => {
    city.replaceChildren(...cities[province.value].map(name => new Option(name, name)));
    updateRegion();
});
city.addEventListener('change', updateRegion);

// The design uses unverified regional contacts. Never invent phone numbers.
document.querySelectorAll('[data-service]').forEach(button => {
    button.addEventListener('click', () => showInfo(
        `${button.dataset.service} · ${city.value}`,
        `Kontak ${button.dataset.service.toLowerCase()} untuk ${city.value}, ${province.value} belum tersedia dan belum diverifikasi di AMANKAN. Periksa direktori layanan pada situs pemerintah daerah sebelum menghubungi.`,
    ));
});

document.querySelectorAll('[data-unavailable]').forEach(button => {
    button.addEventListener('click', () => showInfo(button.dataset.unavailable, 'Fitur ini belum tersedia pada tampilan contoh. Kamu tetap dapat mencoba halaman Bantuan Darurat.'));
});

document.querySelector('[data-info="privacy"]').addEventListener('click', () => showInfo('Privasi', 'Formulir contoh ini tidak menyimpan data di perangkat dan tidak mengirim data ke admin. Bagikan hanya informasi yang kamu rasa nyaman.'));
document.querySelector('[data-info="help"]').addEventListener('click', () => showInfo('Pusat bantuan', 'Pilih wilayah untuk memeriksa ketersediaan kontak, lalu isi formulir untuk mencoba alur pengajuan. Pengajuan dan tracking pada halaman ini merupakan contoh, bukan layanan bantuan nyata.'));

const form = document.querySelector('#emergency-form');
// Keep the form disabled until its simulation handler is attached.
form.addEventListener('submit', event => {
    event.preventDefault();
    const contact = document.querySelector('#contact');
    contact.setCustomValidity('');
    const value = contact.value.trim();
    const email = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const phone = /^\+?[\d\s()-]{8,25}$/;
    if (!email.test(value) && !phone.test(value)) {
        contact.setCustomValidity('Masukkan alamat email atau nomor telepon yang valid.');
        contact.reportValidity();
        return;
    }
    for (const input of form.querySelectorAll('input[required]:not([type="checkbox"]), textarea[required]')) {
        if (!input.value.trim()) {
            input.setCustomValidity('Lengkapi kolom ini.');
            input.reportValidity();
            return;
        }
    }
    const feedback = document.querySelector('#form-feedback');
    feedback.textContent = 'Simulasi selesai. Data tidak disimpan atau dikirim ke admin. Tracking di samping tetap merupakan data contoh.';
    feedback.hidden = false;
});
form.addEventListener('input', event => {
    if (typeof event.target.setCustomValidity === 'function') event.target.setCustomValidity('');
    document.querySelector('#form-feedback').hidden = true;
});
document.querySelector('#request-fields').disabled = false;

const menuToggle = document.querySelector('.menu-toggle');
const sidebar = document.querySelector('#sidebar');
function closeMenu() {
    sidebar.classList.remove('is-open');
    menuToggle.setAttribute('aria-expanded', 'false');
    menuToggle.setAttribute('aria-label', 'Buka navigasi');
}
menuToggle.addEventListener('click', () => {
    const open = sidebar.classList.toggle('is-open');
    menuToggle.setAttribute('aria-expanded', String(open));
    menuToggle.setAttribute('aria-label', open ? 'Tutup navigasi' : 'Buka navigasi');
});
document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && sidebar.classList.contains('is-open') && !dialog.open) {
        closeMenu();
        menuToggle.focus();
    }
});
document.addEventListener('click', event => {
    if (!sidebar.contains(event.target) && !menuToggle.contains(event.target)) closeMenu();
});
window.matchMedia('(min-width: 801px)').addEventListener('change', closeMenu);
document.querySelector('[data-quick-exit]').addEventListener('click', event => {
    event.preventDefault();
    form.reset();
    window.location.replace('https://www.google.com');
});
