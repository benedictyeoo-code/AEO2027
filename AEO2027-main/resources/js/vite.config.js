import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/competitions.css',
                'resources/css/CP.css',
                'resources/css/navbar.css',
                'resources/css/home.css',
                'resources/css/aboutUs.css',
                'resources/css/footer.css',
                'resources/js/app.js',
                'resources/js/home.js',
                'resources/js/competitions.js',
                'resources/js/history.js',
                'resources/js/Footer.js',
                'resources/js/CP.js',
            ],
            refresh: true,
        }),
    ],
});
