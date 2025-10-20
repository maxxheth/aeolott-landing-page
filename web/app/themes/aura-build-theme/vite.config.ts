import { defineConfig } from 'vite'
import tailwindcss from '@tailwindcss/vite';
import laravel from 'laravel-vite-plugin'

// Temporarily disable @roots/vite-plugin due to dependency conflict
// import { wordpressPlugin, wordpressThemeJson } from '@roots/vite-plugin';

export default defineConfig({
  server: {
    host: '0.0.0.0',
    port: 5173,
    strictPort: true,
    origin: 'http://aura.local:5173',
    cors: {
      origin: ['http://aura.local', 'http://aura.local:5173'],
      credentials: true,
    },
  },
  plugins: [
    tailwindcss(),
    laravel({
      input: [
        'resources/css/app.css',
        'resources/js/app.ts',  // Updated to TypeScript
        'resources/css/editor.css',
        'resources/js/editor.ts',  // Updated to TypeScript
      ],
      refresh: true,
    }),

    // Disabled due to dependency conflict with @wordpress/dependency-extraction-webpack-plugin
    // wordpressPlugin(),

    // Generate the theme.json file in the public/build/assets directory
    // based on the Tailwind config and the theme.json file from base theme folder
    // wordpressThemeJson({
    //   disableTailwindColors: false,
    //   disableTailwindFonts: false,
    //   disableTailwindFontSizes: false,
    // }),
  ],
  resolve: {
    alias: {
      '@scripts': '/resources/js',
      '@styles': '/resources/css',
      '@fonts': '/resources/fonts',
      '@images': '/resources/images',
    },
  },
})
