import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css', 
                'resources/js/app.js',
                'resources/js/pages/maps.js',
                'resources/js/pages/home.js',
                'resources/js/pages/tree.js',
                'resources/js/pages/admin-login.js',
                'resources/js/pages/admin-dashboard.js'
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
