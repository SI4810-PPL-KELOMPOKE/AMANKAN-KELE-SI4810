<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="AMANKAN, platform dukungan dan pemberdayaan perempuan. Kenali ruang edukasi, komunitas, dan pengembangan diri kami.">
    <meta name="theme-color" content="#174c40">
    <title>AMANKAN — Ruang untuk tumbuh bersama</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a class="skip-link" href="#utama">Langsung ke konten</a>
    <header class="site-header wrap">
        <a class="brand" href="/" aria-label="AMANKAN, beranda"><span class="brand-icon" aria-hidden="true">a</span> AMANKAN<span class="brand-dot">.</span></a>
        <nav aria-label="Navigasi utama">
            <a href="#tentang">Tentang kami</a>
            <a href="#ruang">Ruang AMANKAN <span aria-hidden="true">↗</span></a>
        </nav>
    </header>

    <main id="utama">
        <section class="hero wrap" aria-labelledby="hero-title">
            <div class="hero-copy">
                <p class="eyebrow"><span class="small-dot"></span> DUKUNGAN · EDUKASI · PEMBERDAYAAN</p>
                <h1 id="hero-title">Kamu berharga.<br>Kamu berhak<br><em>bertumbuh.</em></h1>
                <p class="intro">Setiap perempuan punya cerita dan kesempatan untuk berkembang. AMANKAN hadir dengan gagasan ruang dukungan, pengetahuan, dan kebersamaan.</p>
                <a class="button" href="#ruang">Kenali AMANKAN <span aria-hidden="true">↗</span></a>
                <p class="hero-note">Dimulai dari langkah kecil, bersama.</p>
            </div>
            <div class="hero-art" aria-hidden="true">
                <div class="art-label">RUANG UNTUK MENJADI DIRIMU</div>
                <div class="sun"></div><div class="arch arch-back"></div><div class="arch arch-front"></div>
                <div class="leaf leaf-one"></div><div class="leaf leaf-two"></div>
                <div class="art-message"><span>01 / TUMBUH BERSAMA</span><strong>Setiap langkahmu<br>punya arti.</strong></div>
                <div class="art-badge">Saling mendukung<br>Saling menguatkan</div>
            </div>
        </section>

        <section id="tentang" class="about-band">
            <div class="wrap about-inner">
                <p class="eyebrow">MENGENAL AMANKAN</p>
                <h2>Satu ruang.<br>Banyak kesempatan.</h2>
                <p>AMANKAN adalah project platform dukungan dan pemberdayaan perempuan. Kami mengembangkan tempat untuk belajar, terhubung, dan menemukan kesempatan baru.</p>
            </div>
        </section>

        <section id="ruang" class="spaces wrap" aria-labelledby="spaces-title">
            <div class="section-heading"><div><p class="eyebrow">RUANG AMANKAN</p><h2 id="spaces-title">Tumbuh dengan caramu.</h2></div><p>Arah pengembangan platform kami.</p></div>
            <div class="cards">
                <article class="card"><span class="card-number">01</span><h3>Edukasi &amp; dukungan</h3><p>Ruang pengetahuan untuk mengenal diri, memahami hak, dan menemukan informasi dukungan.</p><span class="card-status">Dalam pengembangan</span></article>
                <article class="card"><span class="card-number">02</span><h3>Program pemberdayaan</h3><p>Kesempatan mengembangkan keterampilan dan potensi melalui kegiatan serta pembelajaran.</p><span class="card-status">Dalam pengembangan</span></article>
                <article class="card"><span class="card-number">03</span><h3>Komunitas perempuan</h3><p>Tempat untuk saling mengenal, berbagi pengalaman, dan membangun hubungan yang mendukung.</p><span class="card-status">Dalam pengembangan</span></article>
            </div>
            <p class="development-note">Website ini masih dalam pengembangan. Pendaftaran, konsultasi, dan pelaporan belum tersedia.</p>
        </section>
    </main>
    <footer class="wrap site-footer"><a class="brand" href="/">AMANKAN<span class="brand-dot">.</span></a><p>Project kelompok SI4810 · {{ date('Y') }}</p><a href="#utama">Kembali ke atas ↑</a></footer>
</body>
</html>
