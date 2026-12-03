import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';
import { fileURLToPath } from 'node:url';

/**
 * Builds assets/dist/: a tiny runtime.js entry plus one lazy chunk per component.
 * `base: './'` makes every chunk and stylesheet resolve relative to runtime.js,
 * so the plugin works under any WordPress install path or CDN.
 */
export default defineConfig(({ mode }) => ({
  base: './',
  plugins: [react()],
  resolve: {
    alias: { '@rb': fileURLToPath(new URL('./vendor/react-bits/src', import.meta.url)) }
  },
  define: {
    'process.env.NODE_ENV': JSON.stringify(mode === 'development' ? 'development' : 'production')
  },
  build: {
    outDir: 'assets/dist',
    emptyOutDir: true,
    target: 'es2020',
    sourcemap: false,
    cssCodeSplit: true,
    manifest: true,
    modulePreload: { polyfill: false },
    chunkSizeWarningLimit: 1500,
    reportCompressedSize: false,
    rollupOptions: {
      input: { runtime: fileURLToPath(new URL('./src/runtime.ts', import.meta.url)) },
      output: {
        entryFileNames: '[name].js',
        chunkFileNames: 'chunks/[name]-[hash].js',
        assetFileNames: 'chunks/[name]-[hash][extname]',
        manualChunks(id) {
          if (id.includes('preload-helper') || id.includes('commonjsHelpers')) return 'helpers';
          if (!id.includes('node_modules')) return undefined;
          if (/node_modules\/(react|react-dom|scheduler)\//.test(id)) return 'react';
          if (/node_modules\/three\//.test(id)) return 'three';
          if (/node_modules\/(@react-three|three-stdlib|troika|camera-controls|maath|meshline)/.test(id)) return 'r3f';
          if (/node_modules\/gsap\//.test(id)) return 'gsap';
          if (/node_modules\/(motion|framer-motion|motion-dom|motion-utils)\//.test(id)) return 'motion';
          if (/node_modules\/ogl\//.test(id)) return 'ogl';
          if (/node_modules\/@hugeicons\//.test(id)) return 'icons';
          return undefined;
        }
      },
      onwarn(warning, warn) {
        if (warning.code === 'MODULE_LEVEL_DIRECTIVE') return; // 'use client'
        warn(warning);
      }
    }
  }
}));
