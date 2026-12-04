/**
 * Fonts that React Bits, CrafterUI and Hyperiux load from Google Fonts, shipped with the plugin
 * instead: no request to Google (privacy, ad blockers, offline intranets).
 * Vite copies the woff2 files to assets/dist and resolves their URLs from
 * this module's own URL, so they work under any install path.
 *
 * Components receive a blob: stylesheet URL where they expect a Google Fonts
 * link (see the `local-fonts` plugin in vite.config.ts).
 */
import robotoFlexLatin from '../fonts/roboto-flex-latin.woff2?url';
import robotoFlexLatinExt from '../fonts/roboto-flex-latin-ext.woff2?url';
import figtreeLatin from '../fonts/figtree-latin.woff2?url';
import figtreeLatinExt from '../fonts/figtree-latin-ext.woff2?url';
import caveatLatin from '../fonts/caveat-latin.woff2?url';
import caveatLatinExt from '../fonts/caveat-latin-ext.woff2?url';
import instrumentLatin from '../fonts/instrument-serif-latin.woff2?url';
import instrumentLatinExt from '../fonts/instrument-serif-latin-ext.woff2?url';
import instrumentItalicLatin from '../fonts/instrument-serif-italic-latin.woff2?url';
import instrumentItalicLatinExt from '../fonts/instrument-serif-italic-latin-ext.woff2?url';

const LATIN =
  'U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD';
const LATIN_EXT =
  'U+0100-02BA,U+02BD-02C5,U+02C7-02CC,U+02CE-02D7,U+02DD-02FF,U+0304,U+0308,U+0329,U+1D00-1DBF,U+1E00-1E9F,U+1EF2-1EFF,U+2020,U+20A0-20AB,U+20AD-20C0,U+2113,U+2C60-2C7F,U+A720-A7FF';

type Face = { family: string; descriptors: string; files: [string, string][]; more?: Omit<Face, 'family' | 'more'>[] };

const FONTS: Record<string, Face> = {
  'roboto-flex': {
    family: 'Roboto Flex',
    descriptors: 'font-style:oblique 0deg 10deg;font-weight:100 1000;font-stretch:25% 151%;',
    files: [[robotoFlexLatinExt, LATIN_EXT], [robotoFlexLatin, LATIN]]
  },
  figtree: {
    family: 'Figtree',
    descriptors: 'font-style:normal;font-weight:300 900;',
    files: [[figtreeLatinExt, LATIN_EXT], [figtreeLatin, LATIN]]
  },
  // CrafterUI Handwritten Response.
  caveat: {
    family: 'Caveat',
    descriptors: 'font-style:normal;font-weight:500;',
    files: [[caveatLatinExt, LATIN_EXT], [caveatLatin, LATIN]]
  },
  // Hyperiux Parallax Strip Slider.
  'instrument-serif': {
    family: 'Instrument Serif',
    descriptors: 'font-style:normal;font-weight:400;',
    files: [[instrumentLatinExt, LATIN_EXT], [instrumentLatin, LATIN]],
    more: [{ descriptors: 'font-style:italic;font-weight:400;', files: [[instrumentItalicLatinExt, LATIN_EXT], [instrumentItalicLatin, LATIN]] }]
  }
};

const abs = (url: string) => new URL(url, import.meta.url).href;

const css = (key: string) => {
  const font = FONTS[key];
  return [font, ...(font.more || [])]
    .flatMap(face =>
      face.files.map(
        ([file, range]) =>
          `@font-face{font-family:'${font.family}';${face.descriptors}font-display:swap;` +
          `src:url(${abs(file)}) format('woff2');unicode-range:${range};}`
      )
    )
    .join('\n');
};

const urls: Record<string, string> = {};

/** Stylesheet URL (blob:) with the @font-face rules of a bundled font. */
export function localFontCss(key: keyof typeof FONTS & string): string {
  return (urls[key] ||= URL.createObjectURL(new Blob([css(key)], { type: 'text/css' })));
}

const linked = new Set<string>();

/** Adds the @font-face rules of a bundled font to the page, once. */
export function loadLocalFont(key: keyof typeof FONTS & string): void {
  if (linked.has(key) || typeof document === 'undefined') return;
  linked.add(key);
  const link = document.createElement('link');
  link.rel = 'stylesheet';
  link.href = localFontCss(key);
  document.head.appendChild(link);
}
