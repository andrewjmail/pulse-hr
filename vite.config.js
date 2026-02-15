import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
server: {
        host: '0.0.0.0', // Listen on all interfaces within the 'node' container
        port: 5173,
        hmr: {
            host: 'localhost', // The browser on Windows connects via 'localhost'
        },
    },
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],
});
