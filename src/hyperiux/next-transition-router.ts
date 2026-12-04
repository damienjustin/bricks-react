/**
 * Stand-in for `next-transition-router`, for the Hyperiux page transitions on
 * a classic (multi-page) WordPress site:
 *
 * - `leave` plays when the visitor follows a link to another page of the site,
 *   then the browser navigates;
 * - on the next page, `enter` plays. The page stays hidden until then (class
 *   rbb-transitioning, set early by the inline script Assets prints in the
 *   head when the site uses a transition), so it does not flash before being
 *   covered.
 */
import { createElement, Fragment, useEffect, useRef, type ReactNode } from 'react';

type Hook = (next: () => void, from?: string, to?: string) => void | (() => void);

interface Props {
  children?: ReactNode;
  leave?: Hook;
  enter?: Hook;
  auto?: boolean;
}

const FLAG = 'rbbTransition';
const HIDDEN = 'rbb-transitioning';

function takeFlag(): boolean {
  try {
    const set = sessionStorage.getItem(FLAG) === '1';
    sessionStorage.removeItem(FLAG);
    return set;
  } catch {
    return false;
  }
}

/** Link to another page of this site, followed in the same tab without modifier keys. */
function target(e: MouseEvent): URL | null {
  if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return null;
  const a = (e.target as Element | null)?.closest?.('a[href]') as HTMLAnchorElement | null;
  if (!a || a.hasAttribute('download') || (a.target && a.target !== '_self') || a.closest('[data-no-transition], .rbb-no-transition')) return null;
  const url = new URL(a.href, location.href);
  if (url.origin !== location.origin || !/^https?:$/.test(url.protocol)) return null;
  if (url.pathname === location.pathname && url.search === location.search) return null; // same page, anchors
  if (/\/wp-admin\/|\/wp-login\.php|\.(pdf|zip|jpe?g|png|webp|gif|svg|mp4|mp3)$/i.test(url.pathname)) return null;
  return url;
}

export function TransitionRouter({ children, leave, enter }: Props) {
  const hooks = useRef({ leave, enter });
  hooks.current = { leave, enter };

  useEffect(() => {
    const root = document.documentElement;
    const builder = Boolean((window as unknown as { rbbConfig?: { builder?: boolean } }).rbbConfig?.builder);
    let cleanup: void | (() => void);
    let leaving = false;
    const reveal = () => root.classList.remove(HIDDEN);

    const arrive = () => {
      // After the component's own effects have placed its cells.
      requestAnimationFrame(() => {
        const run = hooks.current.enter;
        if (run) cleanup = run(reveal, document.referrer ? new URL(document.referrer).pathname : undefined, location.pathname);
        reveal();
      });
    };
    if (takeFlag() || root.classList.contains(HIDDEN)) arrive();

    const onClick = (e: MouseEvent) => {
      if (leaving || builder || !hooks.current.leave) return;
      const url = target(e);
      if (!url) return;
      e.preventDefault();
      leaving = true;
      let gone = false;
      const go = () => {
        if (gone) return;
        gone = true;
        try {
          sessionStorage.setItem(FLAG, '1');
        } catch {
          /* private mode: no enter animation on the next page */
        }
        location.href = url.href;
      };
      cleanup = hooks.current.leave(go, location.pathname, url.pathname);
      window.setTimeout(go, 4000); // whatever happens to the animation
    };
    // Back/forward cache: the page comes back as it was left, covered.
    const onShow = (e: PageTransitionEvent) => {
      if (!e.persisted) return;
      leaving = false;
      takeFlag();
      arrive();
    };

    document.addEventListener('click', onClick);
    window.addEventListener('pageshow', onShow);
    return () => {
      document.removeEventListener('click', onClick);
      window.removeEventListener('pageshow', onShow);
      if (typeof cleanup === 'function') cleanup();
      reveal();
    };
  }, []);

  return createElement(Fragment, null, children);
}
