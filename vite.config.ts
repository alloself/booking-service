import { fileURLToPath, URL } from 'node:url'

import tailwindcss from '@tailwindcss/vite'
import vue from '@vitejs/plugin-vue'
import laravel from 'laravel-vite-plugin'
import { defineConfig } from 'vite'

export default defineConfig({
    plugins: [laravel({ input: ['resources/spa/app/main.ts'] }), tailwindcss(), vue()],
    resolve: {
        alias: {
            '@': fileURLToPath(new URL('./resources/spa', import.meta.url)),
        },
    },
    define: {
        __INTLIFY_JIT_COMPILATION__: true,
    },
    server: {
        watch: { ignored: ['**/storage/framework/views/**'] },
    },
})
