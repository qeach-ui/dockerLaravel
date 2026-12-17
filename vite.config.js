import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { fileURLToPath, URL } from 'node:url';

export default defineConfig({
    resolve: {
        alias: {
            jquery: fileURLToPath(new URL('./node_modules/jquery/dist/jquery.js', import.meta.url)),
            jQuery: fileURLToPath(new URL('./node_modules/jquery/dist/jquery.js', import.meta.url)),
        },
    },
    plugins: [
        laravel({
            input: [
                'resources/sass/app.scss',
                'resources/js/app.js',
                'resources/css/admin.css',
                'resources/js/admin.js',
            ],
            refresh: true,
        }),
    ],
    server: {
        host: '0.0.0.0',
        port: 5174,
        strictPort: true,
        origin: 'http://localhost:5174',
        cors: {
            origin: 'http://localhost:8080',
        },
        hmr: {
            host: 'localhost',
            clientPort: 5174,
        },
    },
});