import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/css/refresh.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
});
