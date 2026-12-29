import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/welcome.css',
                'resources/js/welcome.js',

                'resources/css/login-admin.css',
                'resources/js/login-admin.js',

                'resources/css/dashboard-admin.css',
                'resources/js/dashboard-admin.js',

                'resources/css/dashboard-psikolog.css',
                'resources/js/dashboard-psikolog.js',

                'resources/css/program.css',
                'resources/js/program.js',
                
                'resources/css/komunitas.css',
                'resources/js/komunitas.js',

                'resources/css/overview-program.css',
                'resources/js/overview-program.js',

                'resources/css/pendaftaran-program.css',
                'resources/js/pendaftaran-program.js',

                'resources/css/riwayat-pendaftaran.css',
                'resources/js/riwayat-pendaftaran.js',

                'resources/css/verifikasi-peserta.css',
                'resources/js/verifikasi-peserta.js',

                'resources/css/kehadiran.css',
                'resources/js/kehadiran.js',
            ],
            refresh: true,
        }),
    ],
});
