import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';
import { fileURLToPath } from 'node:url';
import path from 'node:path';
import type { Plugin } from 'vite';

const FONTS = fileURLToPath(new URL('./src/fonts', import.meta.url));
const FONT_LIB = fileURLToPath(new URL('./src/lib/fonts.ts', import.meta.url));

/**
 * Replaces the Google Fonts links of React Bits with the fonts bundled in
 * src/fonts (see src/lib/fonts.ts). Fails the build if a link is left, so a
 * React Bits update cannot silently bring remote fonts back.
 */
const RANGES = {
  latin: 'U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD',
  'latin-ext': 'U+0100-02BA,U+02BD-02C5,U+02C7-02CC,U+02CE-02D7,U+02DD-02FF,U+0304,U+0308,U+0329,U+1D00-1DBF,U+1E00-1E9F,U+1EF2-1EFF,U+2020,U+20A0-20AB,U+20AD-20C0,U+2113,U+2C60-2C7F,U+A720-A7FF'
};

function localFonts(): Plugin {
  const GOOGLE = /https:\/\/fonts\.googleapis\.com\/css2\?family=([A-Za-z+]+)[^'"`)\s]*/g;
  const key = (family: string) => family.replace(/\+/g, '-').toLowerCase();
  return {
    name: 'local-fonts',
    enforce: 'pre',
    transform(code, id) {
      if (!/\/vendor\/(react-bits|crafterui)\//.test(id) || !code.includes('fonts.googleapis.com')) return null;
      const file = id.split('?')[0];
      if (file.endsWith('.css')) {
        // @import url('https://fonts.googleapis.com/...') becomes local @font-face rules.
        return code.replace(/@import\s+url\(\s*['"]?https:\/\/fonts\.googleapis\.com\/css2\?family=([A-Za-z+]+)[^)]*\)\s*;?/g, (_m, family) => {
          const name = key(family);
          const rel = (f: string) => path.relative(path.dirname(file), path.join(FONTS, f)).split(path.sep).join('/');
          const descriptors = name === 'roboto-flex' ? 'font-weight:100 1000;font-stretch:25% 151%;' : 'font-weight:300 900;';
          return (['latin-ext', 'latin'] as const)
            .map(sub => `@font-face{font-family:'${family.replace(/\+/g, ' ')}';${descriptors}font-display:swap;src:url('${rel(`${name}-${sub}.woff2`)}') format('woff2');unicode-range:${RANGES[sub]};}`)
            .join('\n');
        });
      }
      let out = code
        // CrafterUI writes `@import url('https://fonts.googleapis.com/...')` inside a <style> template literal.
        .replace(/@import url\((['"])https:\/\/fonts\.googleapis\.com\/css2\?family=([A-Za-z+]+)[^'"]*\1\);/g, (_m, q, family) => `@import url(${q}\${__rbbLocalFontCss(${JSON.stringify(key(family))})}${q});`)
        // CircularGallery parses stylesheets itself; let it recognise the blob: URL.
        .replace("url.includes('fonts.googleapis.com')", "(url.includes('fonts.googleapis.com') || url.startsWith('blob:'))")
        .replace(new RegExp(`(['"\`])${GOOGLE.source}\\1`, 'g'), (_m, _q, family) => `__rbbLocalFontCss(${JSON.stringify(key(family))})`);
      if (/['"`]https:\/\/fonts\.googleapis\.com/.test(out)) this.error(`Remote Google Fonts link left in ${file}`);
      return `import { localFontCss as __rbbLocalFontCss } from ${JSON.stringify(FONT_LIB)};\n` + out;
    }
  };
}

/**
 * Builds assets/dist/: a tiny runtime.js entry plus one lazy chunk per component.
 * `base: './'` makes every chunk and stylesheet resolve relative to runtime.js,
 * so the plugin works under any WordPress install path or CDN.
 */
export default defineConfig(({ mode }) => ({
  base: './',
  plugins: [localFonts(), react()],
  resolve: {
    alias: [
      { find: '@rb', replacement: fileURLToPath(new URL('./vendor/react-bits/src', import.meta.url)) },
      // CrafterUI: its own imports (`@/lib/utils`, `@/registry/crafterui/ui/…`) and ours (`@cui/ui/…`).
      { find: '@cui', replacement: fileURLToPath(new URL('./vendor/crafterui/registry/crafterui', import.meta.url)) },
      { find: /^@\//, replacement: fileURLToPath(new URL('./vendor/crafterui/', import.meta.url)) },
      { find: /^next-themes$/, replacement: fileURLToPath(new URL('./src/crafterui/next-themes.ts', import.meta.url)) }
    ]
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
          // CrafterUI's shared pieces: cn() and the scoped Tailwind stylesheet.
          if (id.includes('/vendor/crafterui/lib/') || id.includes('/src/generated/crafterui.css')) return 'crafterui';
          if (!id.includes('node_modules')) return undefined;
          if (/node_modules\/(react|react-dom|scheduler)\//.test(id)) return 'react';
          if (/node_modules\/three\//.test(id)) return 'three';
          if (/node_modules\/(@react-three|three-stdlib|troika|camera-controls|maath|meshline)/.test(id)) return 'r3f';
          if (/node_modules\/gsap\//.test(id)) return 'gsap';
          if (/node_modules\/(motion|framer-motion|motion-dom|motion-utils)\//.test(id)) return 'motion';
          if (/node_modules\/ogl\//.test(id)) return 'ogl';
          if (/node_modules\/@hugeicons\//.test(id)) return 'icons';
          if (/node_modules\/(@radix-ui|@floating-ui)\//.test(id)) return 'radix';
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
