import { defineConfig } from 'vite'
import laravel from 'laravel-vite-plugin'

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
            ],
            refresh: true,
        }),
    ],
    server: {
        host: '0.0.0.0',   // 👈 ห้ามใช้ true
        port: 5173,
        strictPort: true,
        hmr: {
            host: 'localhost', // 👈 สำคัญมาก
            port: 5173,
        },
    },
})
