# Menjalankan AMANKAN

Halaman awal AMANKAN tersedia di `/`. Fitur pendaftaran, konsultasi, dan pelaporan belum diimplementasikan. Halaman awal tidak membaca database. Database tetap perlu dikonfigurasi sebelum mengaktifkan fitur yang menyimpan data.

## Di laptop

Kebutuhan: PHP 8.2, Composer, serta Node.js 22.12+ atau 24.

1. Jika belum ada `.env`, salin `.env.example` menjadi `.env`. Jangan menimpa `.env` yang sudah diisi.
2. Jalankan `composer install`.
3. Untuk instalasi lokal baru dengan `APP_KEY` kosong, jalankan `php artisan key:generate`.
4. Jalankan `npm ci` lalu `npm run build`.
5. Isi koneksi database pada `.env` setelah nama database dan akun kelompok dikonfirmasi dosen.
6. Jalankan `php artisan serve`, lalu buka `http://127.0.0.1:8000`.

## Di Laravel Cloud (dilakukan pemilik aplikasi)

Gunakan aplikasi yang sudah mempunyai domain `si4810-amankan.laravel.cloud`. Tidak perlu membuat aplikasi atau database baru.

- Repository: `SI4810-PPL-KELOMPOKE/AMANKAN-KELE-SI4810`.
- Branch: `main`.
- Runtime: PHP 8.2; Node.js 22.12+ atau 24 untuk build frontend.
- Gunakan `.env.production.example` sebagai daftar konfigurasi, lalu isi nilai sebenarnya di Environment Variables. File contoh tidak dimuat otomatis oleh Laravel Cloud.
- Pertahankan `APP_KEY` yang sudah disediakan Laravel Cloud. Jangan mengganti key pada setiap deploy.
- Gunakan `APP_DEBUG=false` dan `LOG_CHANNEL=stderr`.
- Gunakan `SESSION_DRIVER=cookie`, `CACHE_DRIVER=file`, `QUEUE_CONNECTION=sync` bila layanan Redis atau tabel session/cache belum disediakan. File cache bersifat sementara; tidak untuk menyimpan data pengguna.

Build commands:

```sh
composer install --no-dev --prefer-dist --no-interaction --optimize-autoloader
npm ci --include=dev
npm run build
php artisan optimize
```

Deploy commands: untuk halaman awal belum diperlukan migration atau seeding. Jika sebelumnya sudah ada perintah migration, pemilik perlu memeriksa koneksi dan target database sebelum menjalankannya. Jangan menjalankan `migrate:fresh` pada database bersama.

Klik Deploy setelah menyimpan konfigurasi. Jika push-to-deploy aktif pada branch `main`, push ke branch ini akan memulai deployment otomatis.

## Database dari dosen

Masukkan `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`. URL phpMyAdmin bukan host database. Project mendukung `DB_URL` maupun `DATABASE_URL` sebagai alternatif; jangan membiarkan URL lama menimpa rincian koneksi yang baru.

Pengujian koneksi tanggal 9 November 2026 mencapai server MySQL, tetapi akun yang diberikan ditolak dengan kode 1045 (Access denied). Nama database kelompok juga belum dikonfirmasi. Pemilik server perlu mengonfirmasi akun, password, nama database, dan izin koneksi dari Laravel Cloud. Tidak ada tabel atau data server yang diubah selama pemeriksaan.

Setelah konfigurasi benar, `php artisan migrate:status` dapat dipakai untuk memeriksa koneksi dan status migration. Jika tabel migrations belum tersedia, tinjau isi database dan migration sebelum memutuskan apakah migration perlu dijalankan. Halaman awal tidak memerlukan tabel aplikasi.

Jangan upload `.env` atau password ke GitHub. Berikan credential yang benar kepada pengelola deployment melalui jalur privat. Sebaiknya gunakan akun khusus database kelompok daripada akun root server bersama.

## Memeriksa hasil

- `npm run build` harus berhasil dan menghasilkan `public/build/manifest.json`.
- `php artisan test` memeriksa halaman utama; pengujian menggunakan SQLite sementara, bukan database dosen.
- URL publik harus mengembalikan HTTP 200 dan judul AMANKAN, dengan CSS/JS termuat.
- Jika masih 500, pemilik aplikasi perlu membuka Application Logs dan melihat error terbaru. Kode GitHub tidak dapat mengatur Environment Variables pada akun Laravel Cloud tanpa akses pemilik.

Referensi: https://laravel.com/cloud/docs/deployments dan https://laravel.com/cloud/docs/environments.
