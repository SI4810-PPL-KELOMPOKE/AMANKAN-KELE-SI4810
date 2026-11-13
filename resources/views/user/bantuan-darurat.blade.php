<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Temukan kontak layanan di wilayahmu dan kenali alur pengajuan kebutuhan bantuan AMANKAN.">
    <meta name="theme-color" content="#493653">
    <title>Bantuan Darurat — AMANKAN</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/bantuan-darurat.css', 'resources/js/bantuan-darurat.js'])
</head>
<body>
    <a class="skip-link" href="#main-content">Lewati ke konten utama</a>
    <aside class="sidebar" id="sidebar" aria-label="Navigasi pengguna">
        <a class="brand" href="{{ route('home') }}" aria-label="AMANKAN, kembali ke beranda">
            <span class="brand-mark"><img src="{{ asset('assets/icons/emergency/sprout-logo.svg') }}" alt=""></span>
            <span>AMANKAN</span>
        </a>
        <div class="role"><p>RUANG PENGGUNA</p><strong>Ruang tumbuh bersama</strong></div>
        <nav class="user-nav" aria-label="Menu utama">
            @foreach ([
                ['layout-dashboard', 'Ringkasan', '/'],
                ['file-heart', 'Laporan saya', null],
                ['messages-square', 'Konsultasi', null],
                ['phone', 'Bantuan darurat', '/bantuan-darurat'],
                ['sprout', 'Pemberdayaan', '/#program'],
                ['users', 'Komunitas', null],
                ['book-open', 'Artikel edukasi', '/#artikel'],
                ['notebook-pen', 'Jurnal & target', null],
                ['briefcase-business', 'Lowongan kerja', null],
                ['star', 'Ulasan program', null],
            ] as [$icon, $label, $path])
                @if ($path)
                    <a href="{{ url($path) }}" @class(['nav-item', 'active' => $icon === 'phone']) @if($icon === 'phone') aria-current="page" @endif>
                        <img src="{{ asset('assets/icons/emergency/'.$icon.'.svg') }}" alt=""><span>{{ $label }}</span>
                    </a>
                @else
                    <button class="nav-item" type="button" data-unavailable="{{ $label }}">
                        <img src="{{ asset('assets/icons/emergency/'.$icon.'.svg') }}" alt=""><span>{{ $label }}</span>
                    </button>
                @endif
            @endforeach
        </nav>
        <div class="privacy-note">
            <img src="{{ asset('assets/icons/emergency/shield-check.svg') }}" alt="">
            <strong>Ruangmu, kendalimu.</strong><p>Bagikan hanya yang kamu rasa nyaman.</p>
        </div>
        <a class="quick-exit" href="https://www.google.com" data-quick-exit><img src="{{ asset('assets/icons/emergency/log-out.svg') }}" alt="">Keluar cepat ↗</a>
    </aside>
    <div class="workspace">
        <header class="account-bar">
            <button class="menu-toggle" type="button" aria-controls="sidebar" aria-expanded="false" aria-label="Buka navigasi">☰</button>
            <p class="account-motto">Langkah kecil, dukungan berarti.</p>
            <div class="account-actions">
                <span class="badge">Data contoh</span>
                <button class="icon-button" type="button" data-unavailable="Notifikasi" aria-label="Notifikasi"><img src="{{ asset('assets/icons/emergency/bell.svg') }}" alt=""></button>
                <span class="separator"></span><span class="avatar" aria-hidden="true">NR</span>
                <button class="profile-button" type="button" data-unavailable="Profil pengguna">Nara<img src="{{ asset('assets/icons/emergency/chevron-down-small.svg') }}" alt=""></button>
            </div>
        </header>
        <main id="main-content" class="page-content">
            <div class="page-heading"><p class="breadcrumb">Dukungan / Bantuan darurat</p><h1>Utamakan keselamatanmu.</h1><p>Temukan kontak bantuan dan sampaikan kebutuhanmu dengan jelas.</p></div>
            <div class="notice notice-danger">
                <img src="{{ asset('assets/icons/emergency/phone-alert.svg') }}" alt="">
                <div><strong>Jika kamu dalam bahaya langsung</strong><p>AMANKAN tidak terhubung langsung ke layanan darurat. Dalam bahaya langsung, hubungi layanan darurat setempat.</p></div>
            </div>
            <section class="panel contacts-panel" aria-labelledby="contacts-title">
                <h2 id="contacts-title">Kontak layanan di wilayahmu</h2>
                <div class="field-row">
                    <div class="field"><label for="province">Provinsi</label><select id="province"><option>Jawa Barat</option><option>DKI Jakarta</option><option>Jawa Tengah</option><option>Jawa Timur</option></select></div>
                    <div class="field"><label for="city">Kabupaten/kota</label><select id="city"><option>Kota Bandung</option><option>Kota Bekasi</option><option>Kota Bogor</option><option>Kabupaten Bandung</option></select></div>
                </div>
                <div class="service-grid">
                    @foreach ([['shield', 'Polisi', 'Bantuan keamanan'], ['ambulance', 'Ambulans', 'Kedaruratan medis'], ['flame', 'Pemadam kebakaran', 'Kebakaran & penyelamatan']] as [$icon, $service, $description])
                        <article class="service-card"><img src="{{ asset('assets/icons/emergency/'.$icon.'.svg') }}" alt=""><h3>{{ $service }}</h3><p>{{ $description }}</p><button class="button button-secondary" type="button" data-service="{{ $service }}">Lihat kontak wilayah</button></article>
                    @endforeach
                </div>
                <p class="small muted">Pilih wilayah untuk melihat sumber kontak resmi. Nomor lokal tidak ditampilkan sebelum ketersediaannya diverifikasi.</p>
            </section>
            <div class="request-grid">
                <section class="panel" aria-labelledby="request-title">
                    <h2 id="request-title">Ajukan kebutuhan bantuan</h2>
                    <p class="muted">Pengajuan ini ditinjau admin AMANKAN, bukan perintah pengiriman petugas dan bukan pengganti panggilan darurat.</p>
                    <form id="emergency-form">
                        <fieldset id="request-fields" disabled>
                        <div class="field"><label for="assistance">Jenis kebutuhan · wajib</label><select id="assistance" name="assistance" required><option>Pendampingan akses layanan</option><option>Informasi layanan perlindungan</option><option>Rujukan layanan kesehatan</option><option>Kebutuhan bantuan lainnya</option></select></div>
                        <div class="field"><label for="region">Wilayah bantuan · wajib</label><input id="region" name="region" value="Kota Bandung, Jawa Barat" required maxlength="150" autocomplete="off"></div>
                        <div class="field"><label for="location">Lokasi / patokan · wajib</label><input id="location" name="location" placeholder="Tuliskan lokasi yang diperlukan untuk peninjauan" required maxlength="255" autocomplete="off"></div>
                        <div class="field"><label for="needs">Ceritakan kebutuhanmu · wajib</label><textarea id="needs" name="needs" placeholder="Bantuan apa yang kamu perlukan saat ini?" required maxlength="3000" rows="4"></textarea></div>
                        <div class="field-row">
                            <div class="field"><label for="contact">Kontak yang aman · wajib</label><input id="contact" name="contact" placeholder="Email atau nomor yang dapat dihubungi" required maxlength="150" autocomplete="off" aria-describedby="contact-hint"></div>
                            <div class="field"><label for="safe-time">Waktu aman dihubungi · wajib</label><input id="safe-time" name="safe_time" placeholder="Contoh: 09.00–12.00 WIB" required maxlength="100" autocomplete="off"></div>
                        </div>
                        <label class="consent"><input type="checkbox" id="consent" name="consent" required><span>Saya memahami pengajuan ditinjau admin dan tidak menjamin pengiriman bantuan atau waktu kedatangan.</span></label>
                        <button class="button button-primary" type="submit"><img src="{{ asset('assets/icons/emergency/send.svg') }}" alt="">Kirim pengajuan bantuan</button>
                        <p id="contact-hint" class="small muted">Periksa kontakmu agar admin dapat menghubungi dengan cara yang kamu setujui.</p>
                        <p class="demo-note small">Mode contoh: formulir ini hanya simulasi. Data tidak disimpan atau dikirim ke admin.</p>
                        <p id="form-feedback" class="form-feedback" role="status" hidden></p>
                        </fieldset>
                    </form>
                    <noscript><p>Aktifkan JavaScript untuk mencoba simulasi formulir. Pengajuan daring belum tersedia.</p></noscript>
                </section>
                <aside class="tracking-column" aria-label="Pelacakan pengajuan contoh">
                    <section class="panel tracking-panel">
                        <h2>Tracking pengajuan contoh</h2><span class="badge badge-waiting">Menunggu peninjauan</span>
                        <h3 class="tracking-id">BT-2026-0031</h3><p class="small muted">2 November 2026 · 09.30 WIB</p>
                        <ol class="timeline">
                            @foreach ([
                                ['check', 'Pengajuan diterima', '09.30', 'Kebutuhan tercatat di AMANKAN.'],
                                ['clock', 'Ditinjau admin', 'Menunggu', 'Admin memeriksa kebutuhan dan kontak aman.'],
                                ['clock', 'Informasi tindak lanjut', 'Belum tersedia', 'Catatan rujukan atau pilihan layanan ditampilkan di sini.'],
                                ['clock', 'Pengajuan ditutup', 'Belum selesai', 'Ringkasan hasil peninjauan tersedia setelah proses selesai.'],
                            ] as [$icon, $title, $time, $description])
                                <li><span @class(['stage-icon', 'complete' => $icon === 'check'])><img src="{{ asset('assets/icons/emergency/'.$icon.'.svg') }}" alt=""></span><div class="stage-detail"><div class="stage-heading"><strong>{{ $title }}</strong><small>{{ $time }}</small></div><p>{{ $description }}</p></div></li>
                            @endforeach
                        </ol>
                        <p class="small muted">Tidak ada pelacakan lokasi langsung atau estimasi kedatangan. Ini bukan konfirmasi bantuan nyata.</p>
                    </section>
                    <div class="notice notice-support"><img src="{{ asset('assets/icons/emergency/hand-heart.svg') }}" alt=""><div><strong>Bila aman dilakukan</strong><p>Dekati orang yang kamu percaya dan siapkan informasi lokasi saat menghubungi layanan setempat.</p></div></div>
                </aside>
            </div>
        </main>
        <footer class="app-footer"><p>© {{ date('Y') }} AMANKAN · Bertumbuh dengan dukungan</p><div><button type="button" data-info="privacy">Privasi</button><span> · </span><button type="button" data-info="help">Pusat bantuan</button></div></footer>
    </div>
    <dialog id="info-dialog" aria-labelledby="dialog-title"><h2 id="dialog-title"></h2><p id="dialog-description"></p><a id="dialog-source" target="_blank" rel="noopener noreferrer" hidden>Buka sumber resmi ↗</a><form method="dialog"><button class="button button-primary">Tutup</button></form></dialog>
</body>
</html>
