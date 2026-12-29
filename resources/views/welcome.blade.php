<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('partials.pwa-head')

    <meta
        name="description"
        content="AMANKAN adalah ruang aman bagi perempuan untuk mendapatkan informasi, pendampingan, dan kesempatan untuk berkembang."
    >

    <title>AMANKAN — Ruang Aman untuk Perempuan</title>

    @vite([
        'resources/css/welcome.css',
        'resources/js/welcome.js'
    ])
</head>

<body>

    <!-- =========================
         SKIP LINK
    ========================== -->
    <a class="skip-link" href="#main-content">
        Lewati ke konten utama
    </a>


    <!-- =========================
         HEADER & NAVIGATION
    ========================== -->
    <header class="site-header" id="top">

        <div class="container nav-container">

            <!-- Logo -->
            <a
                class="brand"
                href="#beranda"
                aria-label="AMANKAN, kembali ke beranda"
            >
                <span class="brand-mark" aria-hidden="true">
                    <img src="{{ asset('assets/icons/lambang.svg') }}" alt="">
                </span>

                <span class="brand-name">
                    AMAN<span>KAN</span>
                </span>
            </a>


            <!-- Mobile Navigation Toggle -->
            <button
                class="nav-toggle"
                type="button"
                aria-label="Buka navigasi"
                aria-expanded="false"
                aria-controls="primary-navigation"
            >
                <span></span>
                <span></span>
                <span></span>
            </button>


            <!-- Navigation Menu -->
            <nav
                class="primary-nav"
                id="primary-navigation"
                aria-label="Navigasi utama"
            >

                <a class="nav-link active" href="#beranda">
                    Beranda
                </a>

                <a class="nav-link" href="#tentang">
                    Tentang Kami
                </a>

                <a class="nav-link" href="#layanan">
                    Layanan
                </a>

                <a class="nav-link" href="#program">
                    Program
                </a>

                <a class="nav-link" href="#artikel">
                    Artikel
                </a>


                <!-- Authentication Buttons -->
                <div class="nav-actions">

                    <a
                        class="button button-quiet button-small"
                        href="{{ url('/login') }}"
                    >
                        Masuk
                    </a>

                    <a
                        class="button button-primary button-small"
                        href="{{ url('/register') }}"
                    >
                        Daftar
                    </a>

                </div>

            </nav>

        </div>

    </header>



    <!-- =========================
         MAIN CONTENT
    ========================== -->
    <main id="main-content">


        <!-- =========================
             HERO SECTION
        ========================== -->
        <section
            class="hero-section section"
            id="beranda"
        >

            <!-- Background Decoration -->
            <div
                class="hero-soft-shape hero-soft-shape-one"
                aria-hidden="true"
            ></div>

            <div
                class="hero-soft-shape hero-soft-shape-two"
                aria-hidden="true"
            ></div>


            <div class="container hero-grid">


                <!-- Hero Text -->
                <div class="hero-copy reveal">

                    <div class="eyebrow">
                        <span class="eyebrow-dot"></span>
                        Ruang aman untuk setiap perempuan
                    </div>


                    <h1>
                        Kamu berhak merasa
                        <span>aman, didengar,</span>
                        dan berdaya.
                    </h1>


                    <p class="hero-description">
                        Temukan informasi, pendampingan, dan kesempatan
                        untuk berkembang. AMANKAN hadir untuk menemani
                        setiap langkahmu, tanpa menghakimi.
                    </p>


                    <div class="hero-actions">

                        <a
                            class="button button-primary"
                            href="#layanan"
                        >
                            Jelajahi Layanan
                            <span aria-hidden="true">↗</span>
                        </a>

                        <a
                            class="text-link"
                            href="#tentang"
                        >
                            Kenali AMANKAN
                            <span aria-hidden="true">→</span>
                        </a>

                    </div>


                    <div class="hero-note">

                        <span class="note-icon" aria-hidden="true">
                            ♡
                        </span>

                        <span>
                            Ruang untuk bercerita, mendapatkan dukungan,
                            dan bertumbuh.
                        </span>

                    </div>

                </div>



                <!-- Hero Illustration -->
                <div
                    class="hero-art reveal reveal-delay"
                    aria-label="Ilustrasi ruang aman dan dukungan untuk perempuan"
                    role="img"
                >

                    <div class="art-orbit orbit-one"></div>
                    <div class="art-orbit orbit-two"></div>

                    <div class="art-sun"></div>


                    <!-- Decorative Plants -->
                    <div class="art-plant plant-left">
                        <i></i>
                        <i></i>
                        <i></i>
                        <b></b>
                    </div>

                    <div class="art-plant plant-right">
                        <i></i>
                        <i></i>
                        <i></i>
                        <b></b>
                    </div>


                    <!-- Window -->
                    <div class="art-window">
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>


                    <!-- First Illustration Character -->
                    <div class="art-person person-back">
                        <div class="person-hair"></div>
                        <div class="person-face"></div>
                        <div class="person-body"></div>
                    </div>


                    <!-- Second Illustration Character -->
                    <div class="art-person person-front">
                        <div class="person-hair"></div>
                        <div class="person-face"></div>
                        <div class="person-body"></div>
                    </div>


                    <!-- Floating Information Cards -->
                    <div class="floating-card card-trust">

                        <span class="floating-icon">
                            ✦
                        </span>

                        <span>
                            <strong>Didengar tanpa dihakimi</strong>
                            <small>Setiap cerita berarti</small>
                        </span>

                    </div>


                    <div class="floating-card card-private">

                        <span class="private-icon">
                            ♧
                        </span>

                        <span>
                            <strong>Privasi terjaga</strong>
                            <small>Ruang yang lebih aman</small>
                        </span>

                    </div>


                    <div class="art-caption">
                        Bersama, kita bisa bertumbuh.
                    </div>

                </div>

            </div>



            <!-- Trust Information -->
            <div class="container trust-row reveal">

                <div class="trust-item">

                    <span class="trust-icon">♡</span>

                    <span>
                        <strong>Berpusat pada perempuan</strong>
                        <small>Kebutuhanmu menjadi perhatian</small>
                    </span>

                </div>


                <div class="trust-item">

                    <span class="trust-icon">✧</span>

                    <span>
                        <strong>Ramah dan suportif</strong>
                        <small>Tanpa menghakimi</small>
                    </span>

                </div>


                <div class="trust-item">

                    <span class="trust-icon">⌑</span>

                    <span>
                        <strong>Informasi mudah diakses</strong>
                        <small>Dukungan dalam satu ruang</small>
                    </span>

                </div>

            </div>

        </section>



        <!-- =========================
             ABOUT SECTION
        ========================== -->
        <section
            class="about-section section"
            id="tentang"
        >

            <div class="container about-grid">


                <!-- About Illustration -->
                <div class="about-visual reveal">

                    <div class="about-blob"></div>


                    <div class="about-card about-card-main">

                        <span class="about-symbol">
                            A
                        </span>

                        <p>
                            Ruang aman untuk
                            <br>
                            <strong>didengar & bertumbuh.</strong>
                        </p>

                    </div>


                    <div class="about-sticker sticker-one">
                        Kamu tidak sendiri ♡
                    </div>

                    <div class="about-sticker sticker-two">
                        Dengar · Dampingi · Berdayakan
                    </div>

                </div>



                <!-- About Description -->
                <div class="about-copy reveal reveal-delay">

                    <span class="section-kicker">
                        Tentang AMANKAN
                    </span>

                    <h2>
                        Setiap perempuan layak mendapatkan
                        <span>ruang yang aman.</span>
                    </h2>

                    <p>
                        AMANKAN merupakan ruang digital yang dirancang
                        untuk membantu perempuan mengakses informasi,
                        layanan pendampingan, program pemberdayaan,
                        dan komunitas yang suportif.
                    </p>

                    <p>
                        Kami percaya setiap perempuan berhak didengar,
                        memperoleh dukungan, dan memiliki kesempatan
                        untuk menentukan masa depannya.
                    </p>

                    <a
                        class="text-link text-link-dark"
                        href="#layanan"
                    >
                        Jelajahi layanan kami
                        <span aria-hidden="true">→</span>
                    </a>

                </div>

            </div>

        </section>



        <!-- =========================
             SERVICES SECTION
        ========================== -->
        <section
            class="services-section section"
            id="layanan"
        >

            <div class="container">


                <!-- Section Heading -->
                <div class="section-heading reveal">

                    <span class="section-kicker">
                        Apa yang bisa kamu temukan?
                    </span>

                    <h2>
                        Dukungan yang dekat dengan
                        <span>kebutuhanmu.</span>
                    </h2>

                    <p>
                        Pilih layanan yang paling sesuai dengan
                        kebutuhanmu. Kamu bisa memulai dari langkah kecil.
                    </p>

                </div>



                <!-- Service Cards -->
                <div class="service-grid">


                    <!-- Service 1 -->
                    <article class="service-card service-pink reveal">

                        <div class="service-icon icon-pink">

                            <svg viewBox="0 0 48 48" fill="none">
                                <path
                                    d="M24 5 39 11v11c0 9.3-6 16.1-15 21-9-4.9-15-11.7-15-21V11l15-6Z"
                                    stroke="currentColor"
                                    stroke-width="2.2"
                                />
                                <path
                                    d="M24 32s-8-4.7-8-10a4.5 4.5 0 0 1 8-2.8 4.5 4.5 0 0 1 8 2.8c0 5.3-8 10-8 10Z"
                                    fill="currentColor"
                                />
                            </svg>

                        </div>

                        <span class="card-number">01</span>

                        <h3>Pelaporan Kekerasan</h3>

                        <p>
                            Sampaikan laporan melalui ruang yang
                            dirancang untuk membantu ceritamu didengar.
                        </p>

                        <a
                            href="{{ url('/login') }}"
                            class="card-link"
                            aria-label="Mulai pelaporan kekerasan"
                        >
                            Mulai sekarang <span>→</span>
                        </a>

                    </article>



                    <!-- Service 2 -->
                    <article class="service-card service-lilac reveal reveal-delay-1">

                        <div class="service-icon icon-lilac">

                            <svg viewBox="0 0 48 48" fill="none">
                                <path
                                    d="M24 39s-15-8.7-15-20a8 8 0 0 1 15-3.8A8 8 0 0 1 39 19c0 11.3-15 20-15 20Z"
                                    stroke="currentColor"
                                    stroke-width="2.2"
                                />
                                <path
                                    d="M17 24h14M24 17v14"
                                    stroke="currentColor"
                                    stroke-width="2.2"
                                    stroke-linecap="round"
                                />
                            </svg>

                        </div>

                        <span class="card-number">02</span>

                        <h3>Konsultasi & Pendampingan</h3>

                        <p>
                            Temukan jadwal konsultasi dan akses
                            pendampingan sesuai kebutuhanmu.
                        </p>

                        <a
                            href="{{ url('/login') }}"
                            class="card-link"
                            aria-label="Lihat konsultasi dan pendampingan"
                        >
                            Lihat layanan <span>→</span>
                        </a>

                    </article>



                    <!-- Service 3 -->
                    <article class="service-card service-peach reveal reveal-delay-2">

                        <div class="service-icon icon-peach">

                            <svg viewBox="0 0 48 48" fill="none">
                                <path
                                    d="M24 7v34M7 24h34"
                                    stroke="currentColor"
                                    stroke-width="3"
                                    stroke-linecap="round"
                                />
                                <circle
                                    cx="24"
                                    cy="24"
                                    r="18"
                                    stroke="currentColor"
                                    stroke-width="2.2"
                                />
                                <path
                                    d="M17 17h14v14H17z"
                                    stroke="currentColor"
                                    stroke-width="2"
                                />
                            </svg>

                        </div>

                        <span class="card-number">03</span>

                        <h3>Bantuan Darurat</h3>

                        <p>
                            Temukan pilihan layanan bantuan dan ajukan
                            bantuan saat kamu membutuhkannya.
                        </p>

                        <a
                            href="{{ url('/login') }}"
                            class="card-link"
                            aria-label="Akses bantuan darurat"
                        >
                            Akses bantuan <span>→</span>
                        </a>

                    </article>



                    <!-- Service 4 -->
                    <article class="service-card service-green reveal">

                        <div class="service-icon icon-green">

                            <svg viewBox="0 0 48 48" fill="none">
                                <path
                                    d="M8 39c2-10 8-15 16-15s14 5 16 15"
                                    stroke="currentColor"
                                    stroke-width="2.2"
                                    stroke-linecap="round"
                                />
                                <circle
                                    cx="24"
                                    cy="14"
                                    r="7"
                                    stroke="currentColor"
                                    stroke-width="2.2"
                                />
                                <path
                                    d="M7 10c3-4 7-5 11-4M41 10c-3-4-7-5-11-4"
                                    stroke="currentColor"
                                    stroke-width="2.2"
                                    stroke-linecap="round"
                                />
                            </svg>

                        </div>

                        <span class="card-number">04</span>

                        <h3>Program Pemberdayaan</h3>

                        <p>
                            Ikuti webinar dan kegiatan yang mendukung
                            pengetahuan serta kemandirianmu.
                        </p>

                        <a
                            href="#program"
                            class="card-link"
                            aria-label="Jelajahi program pemberdayaan"
                        >
                            Jelajahi program <span>→</span>
                        </a>

                    </article>

                </div>

            </div>

        </section>



        <!-- =========================
             USER JOURNEY SECTION
        ========================== -->
        <section class="journey-section section">

            <div class="container journey-grid">


                <!-- Journey Description -->
                <div class="journey-copy reveal">

                    <span class="section-kicker">
                        Mulai dari langkah kecil
                    </span>

                    <h2>
                        Perjalananmu,
                        <span>pilihanmu.</span>
                    </h2>

                    <p>
                        Gunakan AMANKAN sesuai kebutuhan dan kenyamananmu.
                        Tidak perlu terburu-buru untuk memulai.
                    </p>

                    <a
                        class="button button-primary"
                        href="{{ url('/register') }}"
                    >
                        Bergabung dengan AMANKAN
                        <span aria-hidden="true">↗</span>
                    </a>

                </div>



                <!-- Journey Steps -->
                <div class="journey-steps">


                    <article class="journey-step reveal">

                        <span class="step-index">01</span>

                        <div>
                            <h3>Pilih kebutuhanmu</h3>

                            <p>
                                Jelajahi layanan, informasi, atau program
                                yang kamu perlukan.
                            </p>
                        </div>

                        <span class="step-mark">✦</span>

                    </article>



                    <article class="journey-step reveal reveal-delay-1">

                        <span class="step-index">02</span>

                        <div>
                            <h3>Mulai sesuai kenyamanan</h3>

                            <p>
                                Isi informasi yang dibutuhkan dan pilih
                                langkah yang terasa tepat.
                            </p>
                        </div>

                        <span class="step-mark">♡</span>

                    </article>



                    <article class="journey-step reveal reveal-delay-2">

                        <span class="step-index">03</span>

                        <div>
                            <h3>Dapatkan dukungan</h3>

                            <p>
                                Pantau proses dan temukan akses dukungan
                                yang tersedia.
                            </p>
                        </div>

                        <span class="step-mark">↗</span>

                    </article>

                </div>

            </div>

        </section>



        <!-- =========================
             PROGRAM SECTION
        ========================== -->
        <section
            class="program-section section"
            id="program"
        >

            <div class="container">


                <!-- Section Heading -->
                <div class="section-heading section-heading-row reveal">

                    <div>
                        <span class="section-kicker">
                            Ruang untuk berkembang
                        </span>

                        <h2>
                            Temukan kesempatan
                            <span>bertumbuh.</span>
                        </h2>
                    </div>

                    <a
                        href="{{ url('/login') }}"
                        class="text-link text-link-dark"
                    >
                        Lihat semua program
                        <span aria-hidden="true">→</span>
                    </a>

                </div>



                <!-- Program Cards -->
                <div class="program-grid">


                    <!-- Program 1 -->
                    <article class="program-card reveal">

                        <div class="program-art program-art-one">

                            <span class="program-art-label">
                                BELAJAR BERSAMA
                            </span>

                            <div class="program-art-shape shape-one"></div>
                            <div class="program-art-shape shape-two"></div>

                            <span class="program-art-mark">✳</span>

                        </div>


                        <div class="program-content">

                            <span class="program-category">
                                Webinar & Kelas
                            </span>

                            <h3>
                                Tambah wawasan dan keterampilan baru
                            </h3>

                            <p>
                                Temukan kegiatan belajar yang mendukung
                                pengembangan dirimu.
                            </p>

                            <a
                                href="{{ url('/login') }}"
                                class="card-link"
                            >
                                Lihat program <span>→</span>
                            </a>

                        </div>

                    </article>



                    <!-- Program 2 -->
                    <article class="program-card reveal reveal-delay-1">

                        <div class="program-art program-art-two">

                            <span class="program-art-label">
                                TUMBUH BERSAMA
                            </span>

                            <div class="program-art-shape shape-three"></div>
                            <div class="program-art-shape shape-four"></div>

                            <span class="program-art-mark">♡</span>

                        </div>


                        <div class="program-content">

                            <span class="program-category">
                                Komunitas Perempuan
                            </span>

                            <h3>
                                Temukan ruang yang saling menguatkan
                            </h3>

                            <p>
                                Terhubung dengan komunitas dan perempuan
                                lainnya.
                            </p>

                            <a
                                href="{{ url('/login') }}"
                                class="card-link"
                            >
                                Jelajahi komunitas <span>→</span>
                            </a>

                        </div>

                    </article>



                    <!-- Program 3 -->
                    <article class="program-card reveal reveal-delay-2">

                        <div class="program-art program-art-three">

                            <span class="program-art-label">
                                KENALI DIRIMU
                            </span>

                            <div class="program-art-shape shape-five"></div>
                            <div class="program-art-shape shape-six"></div>

                            <span class="program-art-mark">✧</span>

                        </div>


                        <div class="program-content">

                            <span class="program-category">
                                Pengembangan Diri
                            </span>

                            <h3>
                                Bangun tujuan dan versi terbaik dirimu
                            </h3>

                            <p>
                                Mulai langkah pengembangan diri
                                dengan ritmemu sendiri.
                            </p>

                            <a
                                href="{{ url('/login') }}"
                                class="card-link"
                            >
                                Mulai perjalanan <span>→</span>
                            </a>

                        </div>

                    </article>

                </div>

            </div>

        </section>

       
        <!-- ARTIKEL EDUKASI -->
        <section class="articles-section" id="artikel">

            <div class="container">

                <!-- HEADER ARTIKEL -->
                <div class="articles-heading">

                    <div class="articles-heading-content">
                        <span class="section-kicker">
                            BEKAL UNTUK DIRIMU
                        </span>

                        <h2>
                            Memahami diri, mengenali hak.
                        </h2>
                    </div>

                    <a href="{{ url('/login') }}" class="card-link">
                        Semua Artikel <span>→</span>
                    </a>

                </div>

                <!-- DAFTAR ARTIKEL -->
                <div class="articles-grid">

                    <!-- ARTIKEL 1 -->
                    <article class="article-card">

                        <a href="{{ url('/login') }}" class="article-image-link">
                            <img
                                src="{{ asset('assets/images/welcome/artikel1.png') }}"
                                alt="Perempuan membaca buku di dekat jendela"
                                class="article-image"
                                loading="lazy"
                            >
                        </a>

                        <div class="article-content">

                            <span class="article-meta">
                                Perlindungan diri · 6 menit baca
                            </span>

                            <h3>
                                Mengenali kekerasan yang tak selalu terlihat
                            </h3>

                            <a href="{{ url('/login') }}" class="card-link">
                                Baca selengkapnya ↗
                            </a>

                        </div>

                    </article>

                    <!-- ARTIKEL 2 -->
                    <article class="article-card">

                        <a href="{{ url('/login') }}" class="article-image-link">
                            <img
                                src="{{ asset('assets/images/welcome/artikel2.png') }}"
                                alt="Cangkir teh dan buku catatan di atas meja"
                                class="article-image"
                                loading="lazy"
                            >
                        </a>

                        <div class="article-content">

                            <span class="article-meta">
                                Kesehatan mental · 5 menit baca
                            </span>

                            <h3>
                                Batas sehat bukan berarti tidak peduli
                            </h3>

                            <a href="{{ url('/login') }}" class="card-link">
                                Baca selengkapnya ↗
                            </a>

                        </div>

                    </article>

                    <!-- ARTIKEL 3 -->
                    <article class="article-card">

                        <a href="{{ url('/login') }}" class="article-image-link">
                            <img
                                src="{{ asset('assets/images/welcome/artikel3.png') }}"
                                alt="Perempuan mengelola keuangan dengan buku dan kalkulator"
                                class="article-image"
                                loading="lazy"
                            >
                        </a>

                        <div class="article-content">

                            <span class="article-meta">
                                Kemandirian · 7 menit baca
                            </span>

                            <h3>
                                Langkah pertama mengelola keuanganmu
                            </h3>

                            <a href="{{ url('/login') }}" class="card-link">
                                Baca selengkapnya ↗
                            </a>

                        </div>

                    </article>

                </div>

            </div>

        </section>



        <!-- =========================
             CLOSING SECTION
        ========================== -->
        <section class="closing-section">

            <div class="container closing-inner reveal">

                <div
                    class="closing-decoration"
                    aria-hidden="true"
                >
                    ✳
                </div>

                <span class="section-kicker">
                    Kamu tidak sendiri
                </span>

                <h2>
                    Setiap langkah kecil layak
                    <span>dirayakan.</span>
                </h2>

                <p>
                    Mulai temukan informasi, dukungan, dan kesempatan
                    yang kamu butuhkan bersama AMANKAN.
                </p>

                <a
                    class="button button-light"
                    href="{{ url('/register') }}"
                >
                    Mulai Bersama AMANKAN
                    <span aria-hidden="true">↗</span>
                </a>

            </div>

        </section>

    </main>



    <!-- =========================
         FOOTER
    ========================== -->
    <footer class="site-footer" id="footer">

        <div class="container footer-main">


            <!-- Footer Brand -->
            <div class="footer-brand-column">

                <a
                    class="brand brand-footer"
                    href="#beranda"
                >

                    <span class="brand-mark" aria-hidden="true">
                        <img src="{{ asset('assets/icons/lambang.svg') }}" alt="">
                    </span>

                    <span class="brand-name">
                        AMAN<span>KAN</span>
                    </span>

                </a>

                <p>
                    Ruang aman untuk perempuan mendapatkan informasi,
                    dukungan, dan kesempatan untuk berkembang.
                </p>

            </div>



            <!-- Footer Navigation -->
            <div class="footer-links">

                <h3>Navigasi</h3>

                <a href="#tentang">Tentang Kami</a>
                <a href="#layanan">Layanan</a>
                <a href="#program">Program</a>
                <a href="#artikel">Artikel</a>

            </div>



            <!-- Footer Authentication -->
            <div class="footer-links">

                <h3>Mulai di sini</h3>

                <a href="{{ url('/login') }}">Masuk</a>
                <a href="{{ url('/register') }}">Daftar</a>
                <a href="#layanan">Pusat Layanan</a>

            </div>



            <!-- Footer Contact -->
            <div class="footer-contact">

                <h3>Butuh bantuan segera?</h3>

                <p>
                    Jika kamu berada dalam situasi darurat,
                    hubungi layanan darurat resmi di wilayahmu.
                </p>

                <a
                    href="https://www.kemenpppa.go.id/"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    Informasi layanan resmi
                    <span>↗</span>
                </a>

            </div>

        </div>



        <!-- Copyright -->
        <div class="container footer-bottom">

            <span>
                © <span data-current-year>2026</span>
                AMANKAN. Semua hak dilindungi.
            </span>

            <a href="#top">
                Kembali ke atas ↑
            </a>

        </div>

    </footer>



    <!-- Back To Top Button -->
    <button
        class="back-to-top"
        type="button"
        aria-label="Kembali ke atas"
    >
        ↑
    </button>

    @include('partials.pwa-register')
</body>
</html>