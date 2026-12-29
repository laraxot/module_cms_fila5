import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/lib/wmenu/style.css',
                'resources/lib/wmenu/scripts.js',
            ],
            refresh: true,
        }),
    ],
});
