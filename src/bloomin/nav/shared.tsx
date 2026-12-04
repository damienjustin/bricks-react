/**
 * What the Bloomin menus share: their links (a WordPress menu or a repeater),
 * the logo, the call-to-action, the burger, hiding while scrolling down, and
 * the open-menu behaviour (page held still, Escape, focus in and back).
 */
import { forwardRef, useEffect, useRef, useState, type CSSProperties, type ReactNode } from 'react';
import './shared.css';

export interface NavItem {
  label?: string;
  link?: string;
  newTab?: boolean;
  image?: string;
  icon?: ReactNode;
  children?: NavItem[];
  /** Repeater sub-links ("Label | URL" lines). */
  sub?: { label?: string; href?: string }[];
}

export interface NavProps {
  logo?: string;
  logoText?: string;
  logoLink?: string;
  menu?: NavItem[];
  links?: NavItem[];
  ctaLabel?: string;
  ctaLink?: string;
  menuLabel?: string;
  closeLabel?: string;
  background?: string;
  color?: string;
  accent?: string;
  accentText?: string;
  panelBackground?: string;
  panelColor?: string;
  height?: number;
  fontSize?: number;
  logoHeight?: number;
  maxWidth?: number;
  paddingX?: number;
  position?: 'fixed' | 'overlay' | 'static';
  hideOnScroll?: boolean;
  breakpoint?: number;
  stagger?: number;
}

export const inBuilder = () => Boolean(window.rbbConfig?.builder);

/** Links of the menu: the WordPress menu when one is chosen, else the repeater. */
export function navItems(p: NavProps): NavItem[] {
  const list = p.menu?.length ? p.menu : p.links || [];
  return list
    .filter(i => i.label)
    .map(i => ({
      ...i,
      children: i.children?.length ? i.children : (i.sub || []).filter(s => s.label).map(s => ({ label: s.label, link: s.href }))
    }));
}

/** Whether a link points at the page being viewed. */
export function isCurrent(href?: string) {
  if (!href || href.startsWith('#')) return false;
  try {
    const u = new URL(href, window.location.href);
    const strip = (s: string) => s.replace(/\/+$/, '') || '/';
    return u.origin === window.location.origin && strip(u.pathname) === strip(window.location.pathname) && !u.hash;
  } catch {
    return false;
  }
}

export const linkAttrs = (it: NavItem) => ({
  href: it.link || '#',
  ...(it.newTab ? { target: '_blank', rel: 'noopener' } : {}),
  ...(isCurrent(it.link) ? { 'aria-current': 'page' as const } : {})
});

/** Under the breakpoint (window width), or always when breakpoint is Infinity. */
export function useNarrow(breakpoint: number) {
  const [narrow, setNarrow] = useState(() => window.innerWidth < breakpoint);
  useEffect(() => {
    if (!Number.isFinite(breakpoint)) return setNarrow(true);
    const mq = window.matchMedia(`(max-width: ${Math.max(0, breakpoint - 0.02)}px)`);
    const update = () => setNarrow(mq.matches);
    update();
    mq.addEventListener('change', update);
    return () => mq.removeEventListener('change', update);
  }, [breakpoint]);
  return narrow;
}

/** True while the visitor scrolls down (past the bar), false as soon as they scroll up. */
export function useScrollHide(enabled: boolean, height: number) {
  const [hidden, setHidden] = useState(false);
  useEffect(() => {
    if (!enabled) return setHidden(false);
    let last = window.scrollY;
    const onScroll = () => {
      const y = window.scrollY;
      if (y <= height) setHidden(false);
      else if (y > last + 6) setHidden(true);
      else if (y < last - 6) setHidden(false);
      last = y;
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    return () => window.removeEventListener('scroll', onScroll);
  }, [enabled, height]);
  return hidden;
}

/** Open menu: page held still, Escape closes, focus moves to the first link and back to the toggle. */
export function useMenu(focusDelay = 300) {
  const [open, setOpen] = useState(false);
  const panel = useRef<HTMLDivElement>(null);
  const toggle = useRef<HTMLButtonElement>(null);
  const wasOpen = useRef(false);
  useEffect(() => {
    if (!open) {
      if (wasOpen.current) toggle.current?.focus({ preventScroll: true });
      wasOpen.current = false;
      return;
    }
    wasOpen.current = true;
    const html = document.documentElement;
    const before = html.style.overflow;
    if (!inBuilder()) html.style.overflow = 'hidden';
    const onKey = (e: KeyboardEvent) => e.key === 'Escape' && setOpen(false);
    document.addEventListener('keydown', onKey);
    const t = window.setTimeout(() => panel.current?.querySelector<HTMLElement>('a, button')?.focus({ preventScroll: true }), focusDelay);
    return () => {
      html.style.overflow = before;
      document.removeEventListener('keydown', onKey);
      clearTimeout(t);
    };
  }, [open, focusDelay]);
  return { open, setOpen, panel, toggle, close: () => setOpen(false) };
}

/** CSS variables every menu understands. */
export function navVars(p: NavProps, extra: Record<string, string | number | undefined> = {}): CSSProperties {
  const vars: Record<string, string | number | undefined> = {
    '--bm-h': `${p.height ?? 72}px`,
    '--bm-bg': p.background || 'transparent',
    '--bm-fg': p.color || '#111111',
    '--bm-accent': p.accent || '#111111',
    '--bm-accent-fg': p.accentText || '#ffffff',
    '--bm-panel-bg': p.panelBackground || '#111111',
    '--bm-panel-fg': p.panelColor || '#ffffff',
    '--bm-fs': `${p.fontSize ?? 15}px`,
    '--bm-logo-h': `${p.logoHeight ?? 28}px`,
    '--bm-max': p.maxWidth ? `${p.maxWidth}px` : 'none',
    '--bm-px': `${p.paddingX ?? 24}px`,
    '--bm-stagger': `${Math.max(0, p.stagger ?? 0.06)}s`,
    ...extra
  };
  return Object.fromEntries(Object.entries(vars).filter(([, v]) => v !== undefined)) as CSSProperties;
}

/** Where the bar sits: fixed (keeping its space), over the page, or in the flow. In the builder, always in the flow. */
export const barPosition = (p: NavProps) => (inBuilder() ? 'static' : p.position ?? 'fixed');

export function Logo({ p, onClick }: { p: NavProps; onClick?: () => void }) {
  const text = p.logoText ?? 'Studio';
  return (
    <a className="bm-logo" href={p.logoLink || '/'} onClick={onClick}>
      {p.logo ? <img src={p.logo} alt={text} /> : <span>{text}</span>}
    </a>
  );
}

/** Label that rolls to a copy of itself on hover. */
export const Roll = ({ text }: { text?: string }) => (
  <span className="bm-roll">
    <span>{text}</span>
    <span aria-hidden="true">{text}</span>
  </span>
);

export function Cta({ p, className = '', onClick }: { p: NavProps; className?: string; onClick?: () => void }) {
  if (!p.ctaLabel) return null;
  return (
    <a className={`bm-cta ${className}`} href={p.ctaLink || '#'} onClick={onClick}>
      <Roll text={p.ctaLabel} />
    </a>
  );
}

interface BurgerProps {
  open: boolean;
  onClick: () => void;
  controls: string;
  p: NavProps;
  showText?: boolean;
  className?: string;
}

/** Menu button: two lines that cross, with a label rolling from "Menu" to "Close". */
export const Burger = forwardRef<HTMLButtonElement, BurgerProps>(function Burger({ open, onClick, controls, p, showText = true, className = '' }, ref) {
  const menu = p.menuLabel ?? 'Menu';
  const close = p.closeLabel ?? 'Close';
  return (
    <button ref={ref} type="button" className={`bm-burger ${className}`} aria-expanded={open} aria-controls={controls} onClick={onClick} data-open={open || undefined}>
      {showText && (
        <span className="bm-burger-text" aria-hidden="true">
          <span>{menu}</span>
          <span>{close}</span>
        </span>
      )}
      <span className="bm-burger-lines" aria-hidden="true">
        <i />
        <i />
      </span>
      <span className="bm-sr">{open ? close : menu}</span>
    </button>
  );
});
