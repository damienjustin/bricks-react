/**
 * Stand-in for `next/font/google` (Hyperiux effects are written for Next.js):
 * the font comes from the copy shipped with the plugin (src/lib/fonts.ts),
 * applied by a class defined in src/hyperiux/tailwind.css.
 */
import { loadLocalFont } from '../lib/fonts';

type NextFont = { className: string; style: { fontFamily: string }; variable: string };

export function Roboto_Flex(_options?: unknown): NextFont {
  loadLocalFont('roboto-flex');
  return { className: 'rbb-font-roboto-flex', style: { fontFamily: "'Roboto Flex', sans-serif" }, variable: '' };
}
