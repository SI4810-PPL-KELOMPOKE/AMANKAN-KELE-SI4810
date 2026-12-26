<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('partials.pwa-head')
    <meta name="description" content="Buat akun AMANKAN untuk mengakses dukungan, layanan konseling, dan kesempatan bertumbuh secara aman.">
    <title>Registrasi Akun — AMANKAN</title>

    @vite([
        'resources/css/login-admin.css',
    ])

    <style>
        .form-helper {
            display: block;
            font-size: 11.5px;
            color: var(--muted);
            margin-top: 6px;
            line-height: 1.45;
        }

        .terms-group {
            margin: 18px 0 22px;
        }

        .terms-label {
            display: flex;
            align-items: flex-start;
            gap: 9px;
            font-size: 12.5px;
            color: var(--ink);
            line-height: 1.45;
            cursor: pointer;
            user-select: none;
        }

        .terms-label .remember-checkbox {
            margin-top: 2px;
            flex-shrink: 0;
        }

        .auth-privacy-note {
            text-align: center;
            font-size: 11.5px;
            color: var(--muted);
            line-height: 1.5;
            margin-top: 4px;
        }
    </style>
</head>

<body>

    <div class="auth-layout">

        <!-- ==========================================
             PANEL KIRI: BRANDING & ILUSTRASI AMANKAN
        =========================================== -->
        <aside class="auth-aside" aria-label="Informasi ruang aman AMANKAN">

            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="auth-brand" aria-label="AMANKAN, kembali ke beranda">
                <svg class="auth-brand-badge" viewBox="0 0 34 38" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M0 15C0 6.71573 6.71573 0 15 0H19C27.2843 0 34 6.71573 34 15V33C34 35.7614 31.7614 38 29 38H15C6.71573 38 0 31.2843 0 23V15Z" fill="#DBA2AA" />
                    <mask id="lambang_sprout_mask_reg" fill="white">
                        <path d="M19.25 15.9883V12.8889C19.25 11.5923 19.7241 10.3488 20.568 9.43192C21.4119 8.51508 22.5565 8 23.75 8H25.4375C25.5867 8 25.7298 8.06438 25.8352 8.17899C25.9407 8.2936 26 8.44903 26 8.61111V10.4444C26 11.7411 25.5259 12.9846 24.682 13.9014C23.8381 14.8183 22.6935 15.3333 21.5 15.3333C20.7032 15.3333 19.9283 15.5629 19.25 15.9883C18.9123 16.2001 18.5985 16.4605 18.318 16.7653C17.4741 17.6821 17 18.9256 17 20.2222C16.1643 20.9032 15.1706 21.3178 14.1302 21.4198C13.0897 21.5217 12.0438 21.3068 11.1094 20.7993C10.1751 20.2917 9.38928 19.5115 8.84009 18.5461C8.2909 17.5807 8 16.4682 8 15.3333C8.8357 14.6524 9.82943 14.2377 10.8698 14.1358C11.9103 14.0339 12.9562 14.2487 13.8906 14.7563C14.8249 15.2638 15.6107 16.044 16.1599 17.0094C16.7091 17.9748 17 19.0873 17 20.2222C17 18.9256 17.4741 17.6821 18.318 16.7653C18.5985 16.4605 18.9123 16.2001 19.25 15.9883Z" />
                    </mask>
                    <path d="M19.25 15.9883H19.75V15.0845L18.9843 15.5647L19.25 15.9883ZM18.318 16.7653L17.9501 16.4266L17.9501 16.4266L18.318 16.7653ZM19.25 15.9884H19.75V15.9883H19.25H18.75V15.9884H19.25ZM19.25 15.9883L18.9843 15.5647C18.6084 15.8005 18.2604 16.0896 17.9501 16.4266L18.318 16.7653L18.6859 17.1039C18.9367 16.8314 19.2162 16.5997 19.5157 16.4119L19.25 15.9883ZM18.318 16.7653L17.9501 16.4266C17.0175 17.4398 16.5 18.8058 16.5 20.2222H17H17.5C17.5 19.0455 17.9307 17.9244 18.6859 17.1039L18.318 16.7653ZM17 20.2222H16.5C16.5 21.5267 16.803 22.507 17.0845 23.4244C17.3655 24.3404 17.625 25.1933 17.625 26.3333H18.125H18.625C18.625 25.0289 18.322 24.0485 18.0405 23.1311C17.7595 22.2152 17.5 21.3622 17.5 20.2222H17ZM18.125 26.3333H17.625C17.625 27.5572 17.2594 28.7442 16.5885 29.7159L17 30L17.4115 30.2841C18.2011 29.1402 18.625 27.754 18.625 26.3333H18.125ZM9.125 30V30.5H17V30V29.5H9.125V30ZM17 30V30.5H24.875V30V29.5H17V30ZM19.25 15.9883H18.25V17.7959L19.7813 16.8355L19.25 15.9883ZM20.568 9.43192L19.8323 8.75468V8.75468L20.568 9.43192ZM25.8352 8.17899L25.0995 8.85622L25.0995 8.85623L25.8352 8.17899ZM17 20.2222L17.6317 20.9975L18 20.6973V20.2222H17ZM16.1599 17.0094L15.2907 17.5039V17.5039L16.1599 17.0094ZM13.8906 14.7563L13.4132 15.635L13.4132 15.635L13.8906 14.7563ZM10.8698 14.1358L10.7723 13.1406H10.7723L10.8698 14.1358ZM8 15.3333L7.36833 14.5581L7 14.8582V15.3333H8ZM8.84009 18.5461L7.97089 19.0406H7.97089L8.84009 18.5461ZM11.1094 20.7993L10.6321 21.678V21.678L11.1094 20.7993ZM14.1302 21.4198L14.2277 22.415H14.2277L14.1302 21.4198ZM19.25 15.9883H20.25V12.8889H19.25H18.25V15.9883H19.25ZM19.25 12.8889H20.25C20.25 11.832 20.6372 10.8333 21.3038 10.1092L20.568 9.43192L19.8323 8.75468C18.811 9.86421 18.25 11.3526 18.25 12.8889H19.25ZM20.568 9.43192L21.3038 10.1092C21.9678 9.38778 22.8497 9 23.75 9V8V7C22.2633 7 20.8561 7.64237 19.8323 8.75468L20.568 9.43192ZM23.75 8V9H25.4375V8V7H23.75V8ZM25.4375 8V9C25.2935 9 25.1739 8.93709 25.0995 8.85622L25.8352 8.17899L26.571 7.50176C26.2856 7.19168 25.8799 7 25.4375 7V8ZM25.8352 8.17899L25.0995 8.85623C25.0276 8.77815 25 8.68873 25 8.61111H26H27C27 8.20933 26.8539 7.80904 26.571 7.50175L25.8352 8.17899ZM26 8.61111H25V10.4444H26H27V8.61111H26ZM26 10.4444H25C25 11.5014 24.6128 12.5 23.9462 13.2242L24.682 13.9014L25.4177 14.5786C26.439 13.4691 27 11.9808 27 10.4444H26ZM24.682 13.9014L23.9462 13.2242C23.2822 13.9456 22.4003 14.3333 21.5 14.3333V15.3333V16.3333C22.9867 16.3333 24.3939 15.691 25.4177 14.5786L24.682 13.9014ZM21.5 15.3333V14.3333C20.5092 14.3333 19.551 14.6191 18.7187 15.1411L19.25 15.9883L19.7813 16.8355C20.3056 16.5067 20.8972 16.3333 21.5 16.3333V15.3333ZM17 20.2222H18C18 18.9179 17.666 17.6345 17.0291 16.515L16.1599 17.0094L15.2907 17.5039C15.7522 18.3152 16 19.2567 16 20.2222H17ZM16.1599 17.0094L17.0291 16.515C16.392 15.395 15.4737 14.4782 14.3679 13.8776L13.8906 14.7563L13.4132 15.635C14.1762 16.0494 14.8294 16.693 15.2907 17.5039L16.1599 17.0094ZM13.8906 14.7563L14.3679 13.8776C13.2611 13.2763 12.0153 13.0188 10.7723 13.1406L10.8698 14.1358L10.9673 15.131C11.8052 15.049 12.6514 15.2211 13.4132 15.635L13.8906 14.7563ZM10.8698 14.1358L10.7723 13.1406C9.52974 13.2623 8.35153 13.757 7.36833 14.5581L8 15.3333L8.63167 16.1086C9.31988 15.5478 10.1291 15.2132 10.9673 15.131L10.8698 14.1358ZM8 15.3333H7C7 16.6377 7.33403 17.9211 7.97089 19.0406L8.84009 18.5461L9.70929 18.0517C9.24776 17.2404 9 16.2988 9 15.3333H8ZM8.84009 18.5461L7.97089 19.0406C8.608 20.1606 9.52635 21.0774 10.6321 21.678L11.1094 20.7993L11.5868 19.9206C10.8238 19.5061 10.1706 18.8625 9.70929 18.0517L8.84009 18.5461ZM11.1094 20.7993L10.6321 21.678C11.7389 22.2792 12.9847 22.5368 14.2277 22.415L14.1302 21.4198L14.0327 20.4245C13.1948 20.5066 12.3487 20.3344 11.5868 19.9206L11.1094 20.7993ZM14.1302 21.4198L14.2277 22.415C15.4703 22.2933 16.6485 21.7986 17.6317 20.9975L17 20.2222L16.3683 19.447C15.6801 20.0078 14.8709 20.3424 14.0327 20.4245L14.1302 21.4198Z" fill="#473651" mask="url(#lambang_sprout_mask_reg)" />
                </svg>
                <span class="auth-brand-name">AMANKAN</span>
            </a>

            <!-- Tengah: Ilustrasi Orbit Bulan & Tunas + Pesan Utama -->
            <div class="auth-aside-center">
                <div class="auth-illustration" aria-hidden="true">
                    <svg viewBox="0 0 300 280" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="164" cy="140" r="108" stroke="#DBA2AA" stroke-width="1.2" />
                        <path fill-rule="evenodd" clip-rule="evenodd"
                            d="M193.963 102.771C179.961 78.3991 153.663 62 123.5 62C78.4888 62 42 98.4888 42 143.5C42 188.511 78.4888 225 123.5 225C153.663 225 179.961 208.601 193.963 184.229C182.226 195.847 166.085 203 148.25 203C112.213 203 83 173.787 83 137.75C83 101.713 112.213 72.5 148.25 72.5C166.085 72.5 182.226 79.6531 193.963 91.271V102.771Z"
                            fill="#86A795" />
                        <circle cx="144" cy="143.5" r="56" fill="#473651" />
                        <circle cx="236" cy="70" r="30" fill="#DBA2AA" />
                        <g transform="translate(97, 89) scale(2.75)">
                            <mask id="hero_sprout_mask_reg" fill="white">
                                <path d="M19.25 15.9883V12.8889C19.25 11.5923 19.7241 10.3488 20.568 9.43192C21.4119 8.51508 22.5565 8 23.75 8H25.4375C25.5867 8 25.7298 8.06438 25.8352 8.17899C25.9407 8.2936 26 8.44903 26 8.61111V10.4444C26 11.7411 25.5259 12.9846 24.682 13.9014C23.8381 14.8183 22.6935 15.3333 21.5 15.3333C20.7032 15.3333 19.9283 15.5629 19.25 15.9883C18.9123 16.2001 18.5985 16.4605 18.318 16.7653C17.4741 17.6821 17 18.9256 17 20.2222C16.1643 20.9032 15.1706 21.3178 14.1302 21.4198C13.0897 21.5217 12.0438 21.3068 11.1094 20.7993C10.1751 20.2917 9.38928 19.5115 8.84009 18.5461C8.2909 17.5807 8 16.4682 8 15.3333C8.8357 14.6524 9.82943 14.2377 10.8698 14.1358C11.9103 14.0339 12.9562 14.2487 13.8906 14.7563C14.8249 15.2638 15.6107 16.044 16.1599 17.0094C16.7091 17.9748 17 19.0873 17 20.2222C17 18.9256 17.4741 17.6821 18.318 16.7653C18.5985 16.4605 18.9123 16.2001 19.25 15.9883Z" />
                            </mask>
                            <path d="M19.25 15.9883H19.75V15.0845L18.9843 15.5647L19.25 15.9883ZM18.318 16.7653L17.9501 16.4266L17.9501 16.4266L18.318 16.7653ZM19.25 15.9884H19.75V15.9883H19.25H18.75V15.9884H19.25ZM19.25 15.9883L18.9843 15.5647C18.6084 15.8005 18.2604 16.0896 17.9501 16.4266L18.318 16.7653L18.6859 17.1039C18.9367 16.8314 19.2162 16.5997 19.5157 16.4119L19.25 15.9883ZM18.318 16.7653L17.9501 16.4266C17.0175 17.4398 16.5 18.8058 16.5 20.2222H17H17.5C17.5 19.0455 17.9307 17.9244 18.6859 17.1039L18.318 16.7653ZM17 20.2222H16.5C16.5 21.5267 16.803 22.507 17.0845 23.4244C17.3655 24.3404 17.625 25.1933 17.625 26.3333H18.125H18.625C18.625 25.0289 18.322 24.0485 18.0405 23.1311C17.7595 22.2152 17.5 21.3622 17.5 20.2222H17ZM18.125 26.3333H17.625C17.625 27.5572 17.2594 28.7442 16.5885 29.7159L17 30L17.4115 30.2841C18.2011 29.1402 18.625 27.754 18.625 26.3333H18.125ZM9.125 30V30.5H17V30V29.5H9.125V30ZM17 30V30.5H24.875V30V29.5H17V30ZM19.25 15.9883H18.25V17.7959L19.7813 16.8355L19.25 15.9883ZM20.568 9.43192L19.8323 8.75468V8.75468L20.568 9.43192ZM25.8352 8.17899L25.0995 8.85622L25.0995 8.85623L25.8352 8.17899ZM17 20.2222L17.6317 20.9975L18 20.6973V20.2222H17ZM16.1599 17.0094L15.2907 17.5039V17.5039L16.1599 17.0094ZM13.8906 14.7563L13.4132 15.635L13.4132 15.635L13.8906 14.7563ZM10.8698 14.1358L10.7723 13.1406H10.7723L10.8698 14.1358ZM8 15.3333L7.36833 14.5581L7 14.8582V15.3333H8ZM8.84009 18.5461L7.97089 19.0406H7.97089L8.84009 18.5461ZM11.1094 20.7993L10.6321 21.678V21.678L11.1094 20.7993ZM14.1302 21.4198L14.2277 22.415H14.2277L14.1302 21.4198ZM19.25 15.9883H20.25V12.8889H19.25H18.25V15.9883H19.25ZM19.25 12.8889H20.25C20.25 11.832 20.6372 10.8333 21.3038 10.1092L20.568 9.43192L19.8323 8.75468C18.811 9.86421 18.25 11.3526 18.25 12.8889H19.25ZM20.568 9.43192L21.3038 10.1092C21.9678 9.38778 22.8497 9 23.75 9V8V7C22.2633 7 20.8561 7.64237 19.8323 8.75468L20.568 9.43192ZM23.75 8V9H25.4375V8V7H23.75V8ZM25.4375 8V9C25.2935 9 25.1739 8.93709 25.0995 8.85622L25.8352 8.17899L26.571 7.50176C26.2856 7.19168 25.8799 7 25.4375 7V8ZM25.8352 8.17899L25.0995 8.85623C25.0276 8.77815 25 8.68873 25 8.61111H26H27C27 8.20933 26.8539 7.80904 26.571 7.50175L25.8352 8.17899ZM26 8.61111H25V10.4444H26H27V8.61111H26ZM26 10.4444H25C25 11.5014 24.6128 12.5 23.9462 13.2242L24.682 13.9014L25.4177 14.5786C26.439 13.4691 27 11.9808 27 10.4444H26ZM24.682 13.9014L23.9462 13.2242C23.2822 13.9456 22.4003 14.3333 21.5 14.3333V15.3333V16.3333C22.9867 16.3333 24.3939 15.691 25.4177 14.5786L24.682 13.9014ZM21.5 15.3333V14.3333C20.5092 14.3333 19.551 14.6191 18.7187 15.1411L19.25 15.9883L19.7813 16.8355C20.3056 16.5067 20.8972 16.3333 21.5 16.3333V15.3333ZM17 20.2222H18C18 18.9179 17.666 17.6345 17.0291 16.515L16.1599 17.0094L15.2907 17.5039C15.7522 18.3152 16 19.2567 16 20.2222H17ZM16.1599 17.0094L17.0291 16.515C16.392 15.395 15.4737 14.4782 14.3679 13.8776L13.8906 14.7563L13.4132 15.635C14.1762 16.0494 14.8294 16.693 15.2907 17.5039L16.1599 17.0094ZM13.8906 14.7563L14.3679 13.8776C13.2611 13.2763 12.0153 13.0188 10.7723 13.1406L10.8698 14.1358L10.9673 15.131C11.8052 15.049 12.6514 15.2211 13.4132 15.635L13.8906 14.7563ZM10.8698 14.1358L10.7723 13.1406C9.52974 13.2623 8.35153 13.757 7.36833 14.5581L8 15.3333L8.63167 16.1086C9.31988 15.5478 10.1291 15.2132 10.9673 15.131L10.8698 14.1358ZM8 15.3333H7C7 16.6377 7.33403 17.9211 7.97089 19.0406L8.84009 18.5461L9.70929 18.0517C9.24776 17.2404 9 16.2988 9 15.3333H8ZM8.84009 18.5461L7.97089 19.0406C8.608 20.1606 9.52635 21.0774 10.6321 21.678L11.1094 20.7993L11.5868 19.9206C10.8238 19.5061 10.1706 18.8625 9.70929 18.0517L8.84009 18.5461ZM11.1094 20.7993L10.6321 21.678C11.7389 22.2792 12.9847 22.5368 14.2277 22.415L14.1302 21.4198L14.0327 20.4245C13.1948 20.5066 12.3487 20.3344 11.5868 19.9206L11.1094 20.7993ZM14.1302 21.4198L14.2277 22.415C15.4703 22.2933 16.6485 21.7986 17.6317 20.9975L17 20.2222L16.3683 19.447C15.6801 20.0078 14.8709 20.3424 14.0327 20.4245L14.1302 21.4198Z" fill="white" mask="url(#hero_sprout_mask_reg)" />
                        </g>
                    </svg>
                </div>

                <h1 class="auth-aside-title">
                    Ruang untuk menjadi dirimu sendiri.
                </h1>

                <p class="auth-aside-desc">
                    Kamu berhak didengar dan memilih langkahmu. Mulai perlahan, sesuai yang terasa nyaman.
                </p>
            </div>

            <!-- Catatan Keamanan Perangkat -->
            <div class="auth-aside-note">
                <svg class="auth-aside-note-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                    <path d="m9 12 2 2 4-4" />
                </svg>
                <p class="auth-aside-note-text">
                    Menggunakan perangkat bersama? Keluar dari akun setelah selesai dan hindari menyimpan kata sandi.
                </p>
            </div>

        </aside>

        <!-- ==========================================
             PANEL KANAN: FORMULIR REGISTRASI AKUN
        =========================================== -->
        <main class="auth-main" id="main-content">

            <div class="auth-container">

                <!-- Tautan Kembali ke Beranda -->
                <div class="auth-topbar">
                    <a href="{{ route('home') }}" class="back-home-link">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M19 12H5" />
                            <path d="m12 19-7-7 7-7" />
                        </svg>
                        <span>Kembali ke beranda</span>
                    </a>
                </div>

                <section class="auth-card" aria-labelledby="registerHeading">

                    <span class="auth-eyebrow">SELAMAT DATANG DI AMANKAN</span>

                    <h2 id="registerHeading" class="auth-heading">Mulai langkah pertamamu.</h2>

                    <p class="auth-subtitle">
                        Buat akun untuk mengakses dukungan dan kesempatan bertumbuh.
                    </p>

                    <form action="{{ route('register.process') }}" method="POST" novalidate>
                        @csrf

                        <!-- Input Nama Panggilan -->
                        <div class="form-group">
                            <label for="nama_pengguna" class="form-label">Nama panggilan · wajib</label>
                            <div class="input-wrapper">
                                <input
                                    type="text"
                                    id="nama_pengguna"
                                    name="nama_pengguna"
                                    class="form-input @error('nama_pengguna') is-invalid @enderror"
                                    placeholder="Nara"
                                    value="{{ old('nama_pengguna') }}"
                                    required
                                    maxlength="100"
                                    autocomplete="nickname"
                                    autofocus
                                >
                            </div>
                            @error('nama_pengguna')
                                <span class="field-error">{{ $message }}</span>
                            @else
                                <span class="form-helper">Tidak perlu menggunakan nama lengkap.</span>
                            @enderror
                        </div>

                        <!-- Input Email -->
                        <div class="form-group">
                            <label for="email" class="form-label">Email · wajib</label>
                            <div class="input-wrapper">
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    class="form-input @error('email') is-invalid @enderror"
                                    placeholder="nara@email.com"
                                    value="{{ old('email') }}"
                                    required
                                    maxlength="100"
                                    autocomplete="email"
                                >
                            </div>
                            @error('email')
                                <span class="field-error">{{ $message }}</span>
                            @else
                                <span class="form-helper">Gunakan email yang dapat kamu akses secara pribadi.</span>
                            @enderror
                        </div>

                        <!-- Input Kata Sandi -->
                        <div class="form-group">
                            <label for="password" class="form-label">Kata sandi · wajib</label>
                            <div class="input-wrapper">
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-input form-input-password @error('password') is-invalid @enderror"
                                    placeholder="Minimal 8 karakter"
                                    required
                                    autocomplete="new-password"
                                >
                                <button
                                    type="button"
                                    id="togglePasswordBtn"
                                    class="password-toggle-btn"
                                    aria-label="Tampilkan kata sandi"
                                >
                                    <svg data-eye-off viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49" />
                                        <path d="M14.084 14.158a3 3 0 0 1-4.242-4.242" />
                                        <path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143" />
                                        <path d="m2 2 20 20" />
                                    </svg>
                                    <svg data-eye-on class="is-hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                </button>
                            </div>
                            @error('password')
                                <span class="field-error">{{ $message }}</span>
                            @else
                                <span class="form-helper">Minimal 8 karakter, gabungkan huruf dan angka.</span>
                            @enderror
                        </div>

                        <!-- Input Konfirmasi Kata Sandi -->
                        <div class="form-group">
                            <label for="password_confirmation" class="form-label">Konfirmasi kata sandi · wajib</label>
                            <div class="input-wrapper">
                                <input
                                    type="password"
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    class="form-input form-input-password @error('password_confirmation') is-invalid @enderror"
                                    placeholder="Ketik ulang kata sandi"
                                    required
                                    autocomplete="new-password"
                                >
                                <button
                                    type="button"
                                    id="togglePasswordConfirmBtn"
                                    class="password-toggle-btn"
                                    aria-label="Tampilkan konfirmasi kata sandi"
                                >
                                    <svg data-eye-off viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M10.733 5.076a10.744 10.744 0 0 1 11.205 6.575 1 1 0 0 1 0 .696 10.747 10.747 0 0 1-1.444 2.49" />
                                        <path d="M14.084 14.158a3 3 0 0 1-4.242-4.242" />
                                        <path d="M17.479 17.499a10.75 10.75 0 0 1-15.417-5.151 1 1 0 0 1 0-.696 10.75 10.75 0 0 1 4.446-5.143" />
                                        <path d="m2 2 20 20" />
                                    </svg>
                                    <svg data-eye-on class="is-hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                </button>
                            </div>
                            @error('password_confirmation')
                                <span class="field-error" id="passwordConfirmError">{{ $message }}</span>
                            @else
                                <span class="field-error is-hidden" id="passwordConfirmMismatch">Kata sandinya belum sama. Coba ketik kembali dengan perlahan.</span>
                            @enderror
                        </div>

                        <!-- Persetujuan Privasi & Syarat Penggunaan -->
                        <div class="terms-group">
                            <label for="persetujuan" class="terms-label">
                                <input
                                    type="checkbox"
                                    id="persetujuan"
                                    name="persetujuan"
                                    value="1"
                                    class="remember-checkbox"
                                    {{ old('persetujuan') ? 'checked' : '' }}
                                    required
                                >
                                <span>Saya telah membaca Kebijakan Privasi dan menyetujui Syarat Penggunaan AMANKAN.</span>
                            </label>
                            @error('persetujuan')
                                <span class="field-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Tombol Buat Akun -->
                        <button type="submit" class="btn-primary-auth">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M5 12h14" />
                                <path d="m12 5 7 7-7 7" />
                            </svg>
                            <span>Buat akun</span>
                        </button>
                    </form>

                    <!-- Ajakan Masuk Akun -->
                    <p class="auth-register-prompt">
                        Sudah punya akun?
                        <a href="{{ route('login') }}">Masuk</a>
                    </p>

                    <p class="auth-privacy-note">
                        Identitas laporan dapat disembunyikan dengan memilih opsi anonim saat melapor.
                    </p>

                </section>

                <!-- Footer Tautan Bawah -->
                <footer class="auth-footer">
                    <a href="{{ route('home') }}#tentang">Privasi &amp; syarat penggunaan</a>
                    <a href="{{ route('home') }}#layanan">Pusat bantuan</a>
                </footer>

            </div>

        </main>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            function bindToggle(inputId, btnId) {
                const input = document.getElementById(inputId);
                const btn = document.getElementById(btnId);
                if (!input || !btn) return;

                const eyeOff = btn.querySelector('[data-eye-off]');
                const eyeOn = btn.querySelector('[data-eye-on]');

                btn.addEventListener('click', function () {
                    const isPassword = input.getAttribute('type') === 'password';
                    input.setAttribute('type', isPassword ? 'text' : 'password');
                    if (eyeOff && eyeOn) {
                        eyeOff.classList.toggle('is-hidden', isPassword);
                        eyeOn.classList.toggle('is-hidden', !isPassword);
                    }
                });
            }

            bindToggle('password', 'togglePasswordBtn');
            bindToggle('password_confirmation', 'togglePasswordConfirmBtn');

            const passInput = document.getElementById('password');
            const confirmInput = document.getElementById('password_confirmation');
            const mismatchText = document.getElementById('passwordConfirmMismatch');

            if (passInput && confirmInput && mismatchText) {
                function checkMatch() {
                    const val = confirmInput.value;
                    if (val.length > 0 && val !== passInput.value) {
                        confirmInput.classList.add('is-invalid');
                        mismatchText.classList.remove('is-hidden');
                    } else {
                        confirmInput.classList.remove('is-invalid');
                        mismatchText.classList.add('is-hidden');
                    }
                }

                confirmInput.addEventListener('input', checkMatch);
                passInput.addEventListener('input', checkMatch);
            }
        });
    </script>

    @include('partials.pwa-register')
</body>

</html>
