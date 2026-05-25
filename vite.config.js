import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/js/app.js',
                // Global App Theme
                'resources/css/app_theme.css',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
