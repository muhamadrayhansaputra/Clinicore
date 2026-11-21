import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';
import { templateCompilerOptions } from '@tresjs/core';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/js/app.js',
                'resources/js/filament/hotspot-editor.js',
                'resources/css/filament/hotspot-editor.css',
            ],
            refresh: true,
        }),
        vue({
            ...templateCompilerOptions,
            template: {
                ...templateCompilerOptions.template,
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
    ],
});
