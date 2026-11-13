import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/welcome.css', 'resources/js/welcome.js',
                'resources/css/bantuan-darurat.css', 'resources/js/bantuan-darurat.js',
            ],
            refresh: true,
        }),
    ],
});
