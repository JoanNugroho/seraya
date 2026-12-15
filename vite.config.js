import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js', 'resources/js/aplikasi.js'],
            refresh: true,
            fonts: [
                bunny('Plus Jakarta Sans', {
                    weights: [400, 500, 600, 700],
                }),
                // Figtree: khusus teks langkah di section "Cara kerjanya"
                bunny('Figtree', {
                    weights: [400, 600],
                }),
                bunny('Young Serif', {
                    weights: [400],
                }),
            ],
        }),
        tailwindcss(),
    ],
    build: {
        // Three.js (~134 kB gzip) dimuat terpisah, hanya saat gulungan kain 3D dipakai.
        chunkSizeWarningLimit: 600,
    },
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
