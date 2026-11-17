import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                    'resources/css/welcome.css', 
                    'resources/js/welcome.js',

                    'resources/css/dashboard-psikolog',
                    'resources/js/dashboard-psikolog',

                    'resources/css/program.css',
                    'resources/js/program.css',

                    'resources/css/admin.css',
                    'resources/js/admin.js',
                ],
            refresh: true,
        }),
    ],
});
