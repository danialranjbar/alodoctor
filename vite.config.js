import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/js/jquery.js',
                'resources/js/app.js',
                'resources/js/nicepage.js',
                'resources/css/app.css',
                'resources/css/fonts.css',
                'resources/css/nicepage.css',
                'resources/css/Home.css',
                'resources/css/custom.css',
                'resources/css/responsive.css',
            ],
            refresh: true,
        }),
    ],
});
