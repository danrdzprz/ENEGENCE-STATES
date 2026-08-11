import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/sass/app.scss',
                'resources/js/app.js',
                'resources/js/pages/states.js',
                'resources/js/pages/cities.js',
            ],
            refresh: true,
        }),
    ],
    // server: {
    //     cors: {
    //         origin: '*', // Allows asset sharing across all domains while testing
    //     },
    //     allowedHosts: ['.ngrok-free.app'], // Wildcard rules allowing any ngrok session
    // }
    // server: {
    //     cors: true, // Allows CORS requests from your ngrok tunnel
    //     host: '0.0.0.0', // Exposes Vite on your local network
    //     hmr: {
    //         // Drop 'https://' from the front and trailing slashes from the back
    //         host: '8aad-187-251-213-150.ngrok-free.app',
    //         protocol: 'wss', // Secure WebSocket connection for Hot Module Replacement
    //     },
    // },
});
