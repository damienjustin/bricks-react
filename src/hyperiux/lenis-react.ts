/**
 * Stand-in for `lenis/react`. A few Hyperiux demos wrap themselves in a
 * page-wide smooth scroll (<ReactLenis root>, even an infinite one): on a
 * Bricks page that would take over the scrolling of the whole site, so the
 * effect renders without it. useLenis() hands over the site's own Lenis
 * instance when there is one (window.lenis), so drawers can still pause it.
 */
import type { ReactNode } from 'react';

type LenisLike = { stop: () => void; start: () => void; [key: string]: unknown };

export function ReactLenis({ children }: { children?: ReactNode; [key: string]: unknown }) {
  return children ?? null;
}

export function useLenis(_callback?: unknown): LenisLike | undefined {
  const lenis = typeof window !== 'undefined' ? (window as unknown as { lenis?: LenisLike }).lenis : undefined;
  return lenis && typeof lenis.stop === 'function' && typeof lenis.start === 'function' ? lenis : undefined;
}
