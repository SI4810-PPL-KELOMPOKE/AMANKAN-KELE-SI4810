document.addEventListener('DOMContentLoaded', function () {

    /* =====================================
       1. SEARCH DAN FILTER KATALOG
    ===================================== */

    const searchInput = document.getElementById('searchProgram');
    const categoryFilter = document.getElementById('filterKategori');
    const methodFilter = document.getElementById('filterMetode');

    const cards = document.querySelectorAll('.catalog-card');
    const emptyResult = document.getElementById('noSearchResult');


    function filterPrograms() {

        const keyword = searchInput.value.toLowerCase().trim();

        const category = categoryFilter.value.toLowerCase();

        const method = methodFilter.value.toLowerCase();

        let visibleCount = 0;


        cards.forEach(function (card) {

            const name = card.dataset.search || '';

            const cardCategory = card.dataset.category || '';

            const cardMethod = card.dataset.method || '';


            const matchKeyword = name.includes(keyword);

            const matchCategory =
                !category || cardCategory === category;

            const matchMethod =
                !method || cardMethod === method;


            const isVisible =
                matchKeyword && matchCategory && matchMethod;


            card.hidden = !isVisible;

            if (isVisible) {
                visibleCount++;
            }

        });


        if (emptyResult) {
            emptyResult.hidden = visibleCount !== 0;
        }

    }


    if (searchInput) {
        searchInput.addEventListener('input', filterPrograms);
    }

    if (categoryFilter) {
        categoryFilter.addEventListener('change', filterPrograms);
    }

    if (methodFilter) {
        methodFilter.addEventListener('change', filterPrograms);
    }



    /* =====================================
       2. MODAL DETAIL PROGRAM
    ===================================== */

    const modal = document.getElementById('programDetailModal');

    const detailButtons = document.querySelectorAll('.btn-detail');


    const modalFields = {
        title: document.getElementById('modalTitle'),
        category: document.getElementById('modalCategory'),
        description: document.getElementById('modalDescription'),
        date: document.getElementById('modalDate'),
        time: document.getElementById('modalTime'),
        method: document.getElementById('modalMethod'),
        location: document.getElementById('modalLocation'),
        facilitator: document.getElementById('modalFacilitator'),
        requirement: document.getElementById('modalRequirement')
    };


    function openModal(data) {

        modalFields.title.textContent = data.detailTitle || '-';

        modalFields.category.textContent = data.detailCategory || '-';

        modalFields.description.textContent =
            data.detailDescription || 'Belum ada deskripsi program.';

        modalFields.date.textContent = data.detailDate || '-';

        modalFields.time.textContent = data.detailTime || '-';

        modalFields.method.textContent = data.detailMethod || '-';

        modalFields.location.textContent = data.detailLocation || 'Informasi menyusul';

        modalFields.facilitator.textContent =
            data.detailFacilitator || 'Informasi menyusul';

        modalFields.requirement.textContent =
            data.detailRequirement || 'Tidak ada persyaratan khusus.';


        modal.classList.add('active');

        document.body.style.overflow = 'hidden';

    }


    detailButtons.forEach(function (button) {

        button.addEventListener('click', function () {

            openModal(button.dataset);

        });

    });


    function closeModal() {

        modal.classList.remove('active');

        document.body.style.overflow = '';

    }


    if (modal) {

        modal.querySelectorAll('[data-close-modal]').forEach(function (element) {

            element.addEventListener('click', closeModal);

        });


        document.addEventListener('keydown', function (event) {

            if (
                event.key === 'Escape' &&
                modal.classList.contains('active')
            ) {
                closeModal();
            }

        });

    }



    /* =====================================
       3. NAVIGASI OVERVIEW
    ===================================== */

    const navigationLinks = document.querySelectorAll('.overview-nav-link');


    navigationLinks.forEach(function (link) {

        link.addEventListener('click', function () {

            navigationLinks.forEach(function (item) {
                item.classList.remove('active');
            });

            link.classList.add('active');

        });

    });



    /* =====================================
       4. TOMBOL ULASAN
    ===================================== */

    const reviewLink = document.querySelector(
        '.overview-nav-link[href="#ulasan"]'
    );

    if (reviewLink) {

        reviewLink.addEventListener('click', function (event) {

            event.preventDefault();

            alert(
                'Fitur ulasan program akan tersedia pada halaman ulasan program.'
            );

        });

    }


});