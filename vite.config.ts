import { wayfinder } from '@laravel/vite-plugin-wayfinder';
import tailwindcss from '@tailwindcss/vite';
import vue from '@vitejs/plugin-vue';
import laravel from 'laravel-vite-plugin';
import { defineConfig, loadEnv } from 'vite';
import path from 'path';

export default defineConfig(({ mode }) => {
    // Vite does not expose .env to the config via process.env, and the node
    // container only receives the variables declared in docker-compose.yml.
    // Load .env explicitly (it is bind-mounted at /var/www) and let real
    // environment variables take precedence.
    const env = { ...loadEnv(mode, process.cwd(), ''), ...process.env };

    const host = env.VITE_HMR_HOST || 'localhost';
    const vitePort = Number(env.FORWARD_VITE_PORT) || 5173;
    const appPort = Number(env.FORWARD_NGINX_PORT) || 8080;

    return {
        server: {
            host: '0.0.0.0',
            port: vitePort,
            // Only this port is published by docker; fail loudly instead of
            // silently falling back to an unreachable one.
            strictPort: true,
            origin: `http://${host}:${vitePort}`,
            cors: {
                origin: `http://${host}:${appPort}`,
            },
            hmr: {
                host,
                port: vitePort,
                protocol: 'ws',
            },
            watch: {
                usePolling: true,
                interval: 1000,
                ignored: ['**/storage/framework/views/**', '**/vendor/**'],
            },
        },
        plugins: [
            laravel({
                input: ['resources/js/app.ts'],
                ssr: 'resources/js/ssr.ts',
                refresh: true,
            }),
            tailwindcss(),
            wayfinder({
                formVariants: true,
                // In the split docker setup Vite runs in the node container, which has
                // no PHP. The php container generates these files (see `make wayfinder`),
                // so the plugin's own invocation is turned into a no-op there via
                // WAYFINDER_COMMAND=true. Local (non-docker) dev keeps the default.
                command:
                    env.WAYFINDER_COMMAND ?? 'php artisan wayfinder:generate',
            }),
            vue({
                template: {
                    transformAssetUrls: {
                        base: null,
                        includeAbsolute: false,
                    },
                },
            }),
        ],
        resolve: {
            alias: {
                '@': path.resolve(__dirname, './resources/js'),
            },
        },
    };
});
