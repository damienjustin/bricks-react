/**
 * Navigation Bar (Bloomin): logo, links and a call-to-action button. Fixed to
 * the top, it steps aside while the visitor scrolls down and comes back as
 * soon as they scroll up. Under the breakpoint, the links move into a
 * full-screen menu: the panel wipes down and the links rise one by one.
 */
import { useEffect, useId, useRef, useState, type CSSProperties } from 'react';
import './NavigationBar.css';

interface Item {
  label?: string;
  link?: string;
  newTab?: boolean;
}

interface Props {
  logo?: string;
  logoText?: string;
  logoLink?: string;
  menu?: Item[];
  links?: Item[];
  ctaLabel?: string;
  ctaLink?: string;
  menuLabel?: string;
  closeLabel?: string;
  align?: 'left' | 'center' | 'right';
  background?: string;
  color?: string;
  accent?: string;
  accentText?: string;
  panelBackground?: string;
  panelColor?: string;
  blur?: boolean;
  border?: boolean;
  height?: number;
  fontSize?: number;
  panelFontSize?: number;
  ctaRadius?: number;
  logoHeight?: number;
  maxWidth?: number;
  paddingX?: number;
  position?: 'fixed' | 'static';
  hideOnScroll?: boolean;
  breakpoint?: number;
  stagger?: number;
  barStyle?: 'bar' | 'floating';
  mobileMenu?: 'fullscreen' | 'dropdown';
  floatGap?: number;
  barRadius?: number;
}

/** Whether a link points at the page being viewed. */
function isCurrent(href?: string) {
  if (!href || href.startsWith('#')) return false;
  try {
    const u = new URL(href, window.location.href);
    const strip = (p: string) => p.replace(/\/+$/, '') || '/';
    return u.origin === window.location.origin && strip(u.pathname) === strip(window.location.pathname) && !u.hash;
  } catch {
    return false;
  }
}

const narrow = (breakpoint: number) => typeof window !== 'undefined' && window.innerWidth < breakpoint;

/** Label that rolls to a copy of itself on hover. */
const Roll = ({ text }: { text: string }) => (
  <span className="bn-roll">
    <span>{text}</span>
    <span aria-hidden="true">{text}</span>
  </span>
);

export default function NavigationBar(p: Props) {
  const {
    logo,
    logoText = 'Studio',
    logoLink,
    menu,
    links = [],
    ctaLabel = '',
    ctaLink,
    menuLabel = 'Menu',
    closeLabel = 'Close',
    align = 'center',
    height = 72,
    breakpoint = 900,
    hideOnScroll = true,
    stagger = 0.06,
    barStyle = 'bar',
    mobileMenu = 'fullscreen'
  } = p;
  const builder = Boolean(window.rbbConfig?.builder);
  const fixed = (p.position ?? 'fixed') === 'fixed' && !builder;
  const items = (menu?.length ? menu : links).filter(i => i.label);
  const id = useId();

  const [mobile, setMobile] = useState(() => narrow(breakpoint));
  const [open, setOpen] = useState(false);
  const [hidden, setHidden] = useState(false);
  const toggle = useRef<HTMLButtonElement>(null);
  const panel = useRef<HTMLDivElement>(null);
  const wasOpen = useRef(false);

  // Desktop or mobile layout, following the window width.
  useEffect(() => {
    const mq = window.matchMedia(`(max-width: ${Math.max(0, breakpoint - 0.02)}px)`);
    const update = () => {
      setMobile(mq.matches);
      if (!mq.matches) setOpen(false);
    };
    update();
    mq.addEventListener('change', update);
    return () => mq.removeEventListener('change', update);
  }, [breakpoint]);

  // Hide while scrolling down, show again on the way up.
  useEffect(() => {
    if (!fixed || !hideOnScroll) {
      setHidden(false);
      return;
    }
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
  }, [fixed, hideOnScroll, height]);

  // Open menu: the page stays still, Escape closes, focus moves in and back.
  useEffect(() => {
    if (!open) {
      if (wasOpen.current) toggle.current?.focus({ preventScroll: true });
      wasOpen.current = false;
      return;
    }
    wasOpen.current = true;
    setHidden(false);
    const html = document.documentElement;
    const before = html.style.overflow;
    if (!builder) html.style.overflow = 'hidden';
    const onKey = (e: KeyboardEvent) => e.key === 'Escape' && setOpen(false);
    document.addEventListener('keydown', onKey);
    const first = panel.current?.querySelector<HTMLElement>('a');
    const t = window.setTimeout(() => first?.focus({ preventScroll: true }), 250);
    return () => {
      html.style.overflow = before;
      document.removeEventListener('keydown', onKey);
      clearTimeout(t);
    };
  }, [open, builder]);

  const style = {
    '--bn-h': `${height}px`,
    '--bn-bg': p.background || '#ffffff',
    '--bn-fg': p.color || '#111111',
    '--bn-accent': p.accent || '#111111',
    '--bn-accent-fg': p.accentText || '#ffffff',
    '--bn-panel-bg': p.panelBackground || '#111111',
    '--bn-panel-fg': p.panelColor || '#ffffff',
    '--bn-fs': `${p.fontSize ?? 15}px`,
    '--bn-panel-fs': `${p.panelFontSize ?? 56}px`,
    '--bn-radius': `${p.ctaRadius ?? 999}px`,
    '--bn-logo-h': `${p.logoHeight ?? 28}px`,
    '--bn-max': p.maxWidth ? `${p.maxWidth}px` : 'none',
    '--bn-px': `${p.paddingX ?? 24}px`,
    '--bn-stagger': `${Math.max(0, stagger)}s`,
    '--bn-gap': barStyle === 'floating' ? `${p.floatGap ?? 12}px` : '0px',
    '--bn-bar-radius': `${p.barRadius ?? 16}px`
  } as CSSProperties;

  const linkProps = (it: Item) => ({
    href: it.link || '#',
    ...(it.newTab ? { target: '_blank', rel: 'noopener' } : {}),
    ...(isCurrent(it.link) ? { 'aria-current': 'page' as const } : {})
  });
  const close = () => setOpen(false);

  return (
    <div
      className="bn"
      style={style}
      data-fixed={fixed || undefined}
      data-hidden={hidden || undefined}
      data-open={open || undefined}
      data-mobile={mobile || undefined}
      data-blur={p.blur || undefined}
      data-border={p.border === false ? undefined : true}
      data-style={barStyle}
      data-menu={mobileMenu}
    >
      {fixed && <div className="bn-spacer" aria-hidden="true" />}
      <div className="bn-bar">
        <div className="bn-inner" data-align={align}>
          <a className="bn-logo" href={logoLink || '/'} onClick={close}>
            {logo ? <img src={logo} alt={logoText || ''} /> : <span>{logoText}</span>}
          </a>
          {!mobile && items.length > 0 && (
            <nav className="bn-links" aria-label="Main">
              <ul>
                {items.map((it, i) => (
                  <li key={i}>
                    <a {...linkProps(it)}>{it.label}</a>
                  </li>
                ))}
              </ul>
            </nav>
          )}
          <div className="bn-end">
            {!mobile && ctaLabel && (
              <a className="bn-cta" href={ctaLink || '#'}>
                <Roll text={ctaLabel} />
              </a>
            )}
            {mobile && (items.length > 0 || ctaLabel) && (
              <button ref={toggle} type="button" className="bn-toggle" aria-expanded={open} aria-controls={id} onClick={() => setOpen(o => !o)}>
                <span className="bn-toggle-text" aria-hidden="true">
                  <span>{menuLabel}</span>
                  <span>{closeLabel}</span>
                </span>
                <span className="bn-burger" aria-hidden="true">
                  <i />
                  <i />
                </span>
                <span className="bn-sr">{open ? closeLabel : menuLabel}</span>
              </button>
            )}
          </div>
        </div>
      </div>
      {mobile && mobileMenu === 'dropdown' && <div className="bn-backdrop" aria-hidden="true" onClick={close} />}
      {mobile && (
        <div ref={panel} id={id} className="bn-panel" aria-hidden={!open} inert={!open}>
          <nav aria-label="Main">
            <ul>
              {items.map((it, i) => (
                <li key={i} style={{ '--i': i } as CSSProperties}>
                  <a {...linkProps(it)} onClick={close}>
                    {it.label}
                  </a>
                </li>
              ))}
            </ul>
          </nav>
          {ctaLabel && (
            <div className="bn-panel-end" style={{ '--i': items.length } as CSSProperties}>
              <a className="bn-cta" href={ctaLink || '#'} onClick={close}>
                <Roll text={ctaLabel} />
              </a>
            </div>
          )}
        </div>
      )}
    </div>
  );
}
