import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
            ],
            refresh: true,
        }),
        vue()
    ],
    server: {
        host: '0.0.0.0',
        port: 5173,
        hmr: {
            // Use an environment variable so HMR connects to the correct IP on LAN
            // Set VITE_HMR_HOST in your environment to the host IP (e.g. 192.168.1.103)
            host: process.env.VITE_HMR_HOST || process.env.HOST || 'localhost'
        }
    },
});
