import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';
import { fileURLToPath } from 'node:url';
import path from 'node:path';
import fs from 'node:fs';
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
      if (!/\/vendor\/(react-bits|crafterui|hyperiux)\//.test(id) || !code.includes('fonts.googleapis.com')) return null;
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
 * Tags the parts of components that Bricks styles (`parts` in the manifests,
 * listed per file by tools/generate.mjs) with data-rbb-part="…". Each part is
 * the JSX element whose opening tag holds its `match` string, found exactly
 * once, or the build fails. Inline font sizes and colours of a part move to CSS variables
 * (rules in src/crafterui/tailwind.css) so Bricks settings can override them.
 */
const ROOT = fileURLToPath(new URL('.', import.meta.url));
const PARTS = path.join(ROOT, 'src/generated/parts.json');

/** Index just past the expression starting at `from`, stopping at a top-level `stop` character. */
function scan(code: string, from: number, stop: string): number {
  let depth = 0;
  for (let i = from; i < code.length; i++) {
    const ch = code[i];
    if (ch === '"' || ch === "'" || ch === '`') {
      i = code.indexOf(ch, i + 1);
      if (i < 0) return code.length;
      continue;
    }
    if ('({['.includes(ch)) depth++;
    else if (depth === 0 && stop.includes(ch)) return i;
    else if (')}]'.includes(ch)) depth--;
  }
  return code.length;
}

/** Moves `fontSize` and `color` of an inline style object to --rbb-fs / --rbb-c. */
function moveInlineStyle(tag: string): { tag: string; attrs: string } {
  const at = tag.indexOf('style={{');
  if (at < 0) return { tag, attrs: '' };
  const open = at + 'style={'.length;
  const close = scan(tag, open + 1, '}');
  let obj = tag.slice(open + 1, close);
  let attrs = '';
  const swap = (prop: string, cssVar: string, wrap: (v: string) => string, attr: string) => {
    const m = new RegExp(`(^|[\\s,])${prop}\\s*:`).exec(obj);
    if (!m) return;
    const start = m.index + m[1].length;
    const valueStart = start + m[0].length - m[1].length;
    const valueEnd = scan(obj, valueStart, ',}');
    obj = obj.slice(0, start) + `"${cssVar}": ${wrap(obj.slice(valueStart, valueEnd).trim())}` + obj.slice(valueEnd);
    attrs += ` ${attr}`;
  };
  swap('fontSize', '--rbb-fs', v => `__rbbPx(${v})`, 'data-rbb-fs');
  swap('color', '--rbb-c', v => v, 'data-rbb-c');
  return { tag: tag.slice(0, open + 1) + obj + tag.slice(close), attrs };
}

function rbbParts(): Plugin {
  let parts: Record<string, { key: string; match: string }[]> = {};
  return {
    name: 'rbb-parts',
    enforce: 'pre',
    buildStart() {
      parts = fs.existsSync(PARTS) ? JSON.parse(fs.readFileSync(PARTS, 'utf8')) : {};
    },
    transform(code, id) {
      const file = path.relative(ROOT, id.split('?')[0]).split(path.sep).join('/');
      const list = parts[file];
      if (!list) return null;
      let out = code;
      let px = false;
      for (const { key, match } of list) {
        const at = out.indexOf(match);
        if (at < 0 || out.indexOf(match, at + 1) >= 0) this.error(`Part "${key}" of ${file}: "${match}" must occur exactly once`);
        // The opening tag around the match: from its className, else from the tag name.
        let cls = out.lastIndexOf('className=', at);
        let lead = '';
        if (cls < 0 || /<|\/>/.test(out.slice(cls, at))) {
          // No className: right after the tag name (`<span>` included).
          const open = out.lastIndexOf('<', at);
          const name = open < 0 ? null : /^<([A-Za-z][\w.]*)[\s>/]/.exec(out.slice(open, at + match.length + 1));
          if (!name || scan(out, open + 1, '>') < at) this.error(`Part "${key}" of ${file}: "${match}" is not inside an opening tag`);
          cls = open + 1 + name![1].length;
          lead = ' ';
        }
        const end = scan(out, cls, '>');
        const moved = moveInlineStyle(out.slice(cls, end));
        px ||= moved.tag.includes('__rbbPx(');
        out = out.slice(0, cls) + `${lead}data-rbb-part="${key}"${moved.attrs} ` + moved.tag.replace(/^\s+/, '') + out.slice(end);
      }
      if (px) out += `\nconst __rbbPx = (v: unknown) => (typeof v === 'number' ? v + 'px' : v);\n`;
      return { code: out, map: null };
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
  plugins: [localFonts(), rbbParts(), react()],
  resolve: {
    alias: [
      { find: '@rb', replacement: fileURLToPath(new URL('./vendor/react-bits/src', import.meta.url)) },
      // CrafterUI: its own imports (`@/lib/utils`, `@/registry/crafterui/ui/…`) and ours (`@cui/ui/…`).
      { find: '@cui', replacement: fileURLToPath(new URL('./vendor/crafterui/registry/crafterui', import.meta.url)) },
      { find: /^@\//, replacement: fileURLToPath(new URL('./vendor/crafterui/', import.meta.url)) },
      { find: /^next-themes$/, replacement: fileURLToPath(new URL('./src/crafterui/next-themes.ts', import.meta.url)) },
      // Hyperiux effects (`@hx/<category>/<name>`) and stand-ins for the Next.js pieces they import.
      // Some import GSAP's UMD builds (gsap/dist/…): the ES modules instead, one copy of GSAP.
      { find: /^gsap\/dist\/gsap(\.js)?$/, replacement: 'gsap' },
      { find: /^gsap\/dist\/(\w+)(\.js)?$/, replacement: 'gsap/$1' },
      { find: '@hx', replacement: fileURLToPath(new URL('./vendor/hyperiux/effects', import.meta.url)) },
      { find: /^next\/font\/google$/, replacement: fileURLToPath(new URL('./src/hyperiux/next-font.ts', import.meta.url)) },
      { find: /^next-transition-router$/, replacement: fileURLToPath(new URL('./src/hyperiux/next-transition-router.ts', import.meta.url)) },
      { find: /^lenis\/react$/, replacement: fileURLToPath(new URL('./src/hyperiux/lenis-react.ts', import.meta.url)) }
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
          // Hyperiux: the scoped preflight every effect shares (each has its own utilities).
          if (id.includes('/src/generated/hyperiux-css/base.css')) return 'hyperiux';
          if (!id.includes('node_modules')) return undefined;
          if (/node_modules\/(react|react-dom|scheduler)\//.test(id)) return 'react';
          if (/node_modules\/three\//.test(id)) return 'three';
          if (/node_modules\/(@react-three|three-stdlib|troika|camera-controls|maath|meshline)/.test(id)) return 'r3f';
          // GSAP plugins in chunks of their own: a page only downloads those its elements use.
          const plugin = id.match(/node_modules\/gsap\/(ScrollTrigger|SplitText|Flip|CustomEase|Draggable|InertiaPlugin|Observer|ScrollToPlugin|MotionPathPlugin)\.js/);
          if (plugin) return `gsap-${plugin[1].toLowerCase()}`;
          if (/node_modules\/gsap\//.test(id)) return 'gsap';
          if (/node_modules\/(motion|framer-motion|motion-dom|motion-utils)\//.test(id)) return 'motion';
          if (/node_modules\/ogl\//.test(id)) return 'ogl';
          if (/node_modules\/@hugeicons\//.test(id)) return 'icons';
          if (/node_modules\/(@radix-ui|@floating-ui)\//.test(id)) return 'radix';
          if (/node_modules\/@base-ui\//.test(id)) return 'base-ui';
          if (/node_modules\/(postprocessing|@react-three\/postprocessing|n8ao)\//.test(id)) return 'postprocessing';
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
