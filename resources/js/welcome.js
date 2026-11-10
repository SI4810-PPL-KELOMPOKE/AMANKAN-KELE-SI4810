'use strict';

/* ==================================================
   1. INITIALIZATION
================================================== */

document.addEventListener('DOMContentLoaded', () => {

    // Mengambil elemen yang digunakan.
    const elements = {
        header: document.querySelector('.site-header'),

        navToggle: document.querySelector('.nav-toggle'),

        navigation: document.querySelector('.primary-nav'),

        backToTop: document.querySelector('.back-to-top'),

        currentYear: document.querySelector('[data-current-year]')
    };


    // Menjalankan seluruh fungsi landing page.
    setCurrentYear(elements.currentYear);

    initializeMobileNavigation(
        elements.navToggle,
        elements.navigation
    );

    initializeScrollEffects(
        elements.header,
        elements.backToTop
    );

    initializeRevealAnimation();

    initializeActiveNavigation();

});



/* ==================================================
   2. FOOTER YEAR
================================================== */

/**
 * Mengatur tahun berjalan pada bagian footer.
 */
function setCurrentYear(element) {

    if (!element) {
        return;
    }

    element.textContent = new Date().getFullYear();

}



/* ==================================================
   3. MOBILE NAVIGATION
================================================== */

/**
 * Mengatur buka dan tutup menu navigasi pada layar kecil.
 */
function initializeMobileNavigation(toggleButton, navigation) {

    if (!toggleButton || !navigation) {
        return;
    }


    // Menutup navigasi.
    const closeNavigation = () => {

        toggleButton.setAttribute(
            'aria-expanded',
            'false'
        );

        toggleButton.setAttribute(
            'aria-label',
            'Buka navigasi'
        );

        navigation.classList.remove('is-open');

        document.body.classList.remove('nav-open');

    };


    // Membuka atau menutup navigasi.
    const toggleNavigation = () => {

        const isOpening =
            toggleButton.getAttribute('aria-expanded') !== 'true';


        toggleButton.setAttribute(
            'aria-expanded',
            String(isOpening)
        );


        toggleButton.setAttribute(
            'aria-label',
            isOpening
                ? 'Tutup navigasi'
                : 'Buka navigasi'
        );


        navigation.classList.toggle(
            'is-open',
            isOpening
        );


        document.body.classList.toggle(
            'nav-open',
            isOpening
        );

    };


    // Event klik tombol menu.
    toggleButton.addEventListener(
        'click',
        toggleNavigation
    );


    // Menutup menu setelah pengguna memilih navigasi.
    navigation.querySelectorAll('a').forEach((link) => {

        link.addEventListener(
            'click',
            closeNavigation
        );

    });


    // Menutup menu dengan tombol Escape.
    document.addEventListener('keydown', (event) => {

        if (event.key === 'Escape') {
            closeNavigation();
        }

    });


    // Menutup menu saat ukuran layar berubah.
    window.addEventListener('resize', () => {

        if (window.innerWidth > 800) {
            closeNavigation();
        }

    });

}



/* ==================================================
   4. SCROLL EFFECTS
================================================== */

/**
 * Mengatur efek header dan tombol kembali ke atas.
 */
function initializeScrollEffects(header, backToTopButton) {


    // Memperbarui tampilan berdasarkan posisi scroll.
    const updateScrollState = () => {

        const scrollPosition =
            window.scrollY ||
            document.documentElement.scrollTop;


        // Mengatur bayangan header.
        if (header) {

            header.classList.toggle(
                'is-scrolled',
                scrollPosition > 12
            );

        }


        // Menampilkan tombol kembali ke atas.
        if (backToTopButton) {

            backToTopButton.classList.toggle(
                'is-visible',
                scrollPosition > 500
            );

        }

    };


    // Menjalankan fungsi saat pertama kali halaman dimuat.
    updateScrollState();


    // Memantau perubahan posisi scroll.
    window.addEventListener(
        'scroll',
        updateScrollState,
        { passive: true }
    );


    // Mengatur tombol kembali ke atas.
    if (backToTopButton) {

        backToTopButton.addEventListener('click', () => {

            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });

        });

    }

}



/* ==================================================
   5. REVEAL ANIMATION
================================================== */

/**
 * Menampilkan elemen saat masuk ke area tampilan pengguna.
 */
function initializeRevealAnimation() {

    const revealElements =
        document.querySelectorAll('.reveal');


    // Jika browser tidak mendukung IntersectionObserver.
    if (!('IntersectionObserver' in window)) {

        revealElements.forEach((element) => {

            element.classList.add('is-visible');

        });

        return;

    }


    // Membuat observer untuk animasi.
    const revealObserver = new IntersectionObserver(

        (entries, observer) => {

            entries.forEach((entry) => {

                if (!entry.isIntersecting) {
                    return;
                }


                // Menampilkan elemen.
                entry.target.classList.add('is-visible');


                // Berhenti memantau elemen setelah ditampilkan.
                observer.unobserve(entry.target);

            });

        },

        {
            threshold: 0.12,

            rootMargin: '0px 0px -35px 0px'
        }

    );


    // Mendaftarkan seluruh elemen yang menggunakan class reveal.
    revealElements.forEach((element) => {

        revealObserver.observe(element);

    });

}



/* ==================================================
   6. ACTIVE NAVIGATION
================================================== */

/**
 * Menandai menu navigasi sesuai section yang sedang terlihat.
 */
function initializeActiveNavigation() {

    const sections =
        document.querySelectorAll('main section[id]');

    const navigationLinks =
        document.querySelectorAll('.nav-link[href^="#"]');


    // Validasi dukungan browser.
    if (
        !('IntersectionObserver' in window) ||
        !sections.length ||
        !navigationLinks.length
    ) {
        return;
    }


    // Membuat observer untuk setiap section.
    const sectionObserver = new IntersectionObserver(

        (entries) => {

            entries.forEach((entry) => {

                if (!entry.isIntersecting) {
                    return;
                }


                // Memperbarui menu aktif.
                navigationLinks.forEach((link) => {

                    const isActive =
                        link.getAttribute('href') ===
                        `#${entry.target.id}`;


                    link.classList.toggle(
                        'active',
                        isActive
                    );

                });

            });

        },

        {
            rootMargin: '-30% 0px -60% 0px'
        }

    );


    // Memantau seluruh section.
    sections.forEach((section) => {

        sectionObserver.observe(section);

    });

}
