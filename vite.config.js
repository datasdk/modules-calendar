import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    build: {
        outDir: '../../public/build-calendar',
        emptyOutDir: true,
        manifest: true,
        minify: 'esbuild', // eller 'terser' hvis du vil have terser
    },
    plugins: [
        laravel({
            publicDirectory: '../../public',
            buildDirectory: 'build-calendar',
            input: [
                __dirname + '/resources/assets/sass/app.scss',
                __dirname + '/resources/assets/js/app.js'
            ],
            refresh: true,
        }),
    ],
});
