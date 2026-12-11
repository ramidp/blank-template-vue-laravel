import inertia from '@inertiajs/vite';
import tailwindcss from '@tailwindcss/vite';
import vue from '@vitejs/plugin-vue';
import laravel from 'laravel-vite-plugin';
import { defineConfig } from 'vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                // Public site (Vue + Inertia). Site styles are plain CSS in public/css.
                'resources/js/app.js',
                // Filament admin theme (the only place Tailwind is used, required by Curator)
                'resources/css/filament/admin/theme.css',
            ],
            refresh: true,
        }),
        // Resolves pages from resources/js/pages and handles SSR (dev + build) automatically
        inertia(),
        vue({
            template: {
                // Keep absolute URLs like /images/logo.svg as plain URLs (served from public/)
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
        // Only processes the Filament theme file; the public site never imports Tailwind
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
