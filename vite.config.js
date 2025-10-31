import { defineConfig } from 'vite'
import laravel, { refreshPaths } from 'laravel-vite-plugin'
import tailwindcss from '@tailwindcss/vite'
import { viteStaticCopy } from 'vite-plugin-static-copy'
import { glob } from 'glob'

const applicationAssets = await glob('resources/*/{app,theme}.{css,js}', {
    ignore: 'node_modules/**',
})

// Check if there are any images to copy
const imagesExist = await glob('resources/images/*.{svg,png,jpg,webp,jpeg}').then(files => files.length > 0)
const faviconExists = await glob('resources/images/favicon/*').then(files => files.length > 0)

// Build copy targets only if files exist
const copyTargets = []
if (imagesExist) {
    copyTargets.push({
        src: 'resources/images/*.{svg,png,jpg,webp,jpeg}',
        dest: 'images'
    })
}
if (faviconExists) {
    copyTargets.push({
        src: 'resources/images/favicon/*',
        dest: 'images/favicon'
    })
}

export default defineConfig({
    server: process.env.DDEV_PRIMARY_URL ? {
        // DDEV-specific configuration
        host: '0.0.0.0',
        port: 5173,
        strictPort: true,
        origin: `${process.env.DDEV_PRIMARY_URL.replace(/:\d+$/, '')}:5173`,
        cors: {
            origin: /https?:\/\/([A-Za-z0-9\-\.]+)?(\.ddev\.site)(?::\d+)?$/,
        },
    } : {
        // Production/standard configuration
        host: 'localhost',
        port: 5173,
    },

    plugins: [
        laravel({
            hotFile: 'storage/vite.hot',
            buildDirectory: 'build',

            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                ...applicationAssets,
            ],
            refresh: [...refreshPaths, 'app/Livewire/**'],
        }),
        ...(copyTargets.length > 0 ? [viteStaticCopy({
            targets: copyTargets,
            structured: false
        })] : []),
        tailwindcss(),
    ],
})
