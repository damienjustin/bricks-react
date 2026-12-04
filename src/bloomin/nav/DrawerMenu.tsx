/**
 * Drawer Menu (Bloomin): a burger at any screen size opens a panel that
 * slides in from the side over a dimmed page: numbered links arriving one by
 * one, the call-to-action and a short note at the bottom.
 */
import { useId, type CSSProperties } from 'react';
import { barPosition, Burger, Cta, linkAttrs, Logo, navItems, navVars, useMenu, useScrollHide, type NavProps } from './shared';
import './DrawerMenu.css';

interface Props extends NavProps {
  side?: 'right' | 'left';
  panelWidth?: number;
  numbers?: boolean;
  footerText?: string;
  barCta?: boolean;
}

export default function DrawerMenu(p: Props) {
  const items = navItems(p);
  const pos = barPosition(p);
  const { open, setOpen, panel, toggle, close } = useMenu(400);
  const hidden = useScrollHide(pos !== 'static' && (p.hideOnScroll ?? true) && !open, p.height ?? 72);
  const id = useId();
  const style = navVars(p, { '--bm-bg': p.background || '#ffffff', '--dm-w': `${p.panelWidth ?? 480}px` });

  return (
    <div className="bm dm" style={style} data-pos={pos} data-hidden={hidden || undefined} data-open={open || undefined} data-side={p.side ?? 'right'}>
      {pos === 'fixed' && <div className="bm-spacer" aria-hidden="true" />}
      <div className="bm-bar">
        <div className="bm-inner">
          <Logo p={p} />
          <div className="bm-end">
            {(p.barCta ?? true) && <Cta p={p} className="dm-bar-cta" />}
            <Burger ref={toggle} p={p} open={open} controls={id} onClick={() => setOpen(true)} />
          </div>
        </div>
      </div>
      <div className="bm-scrim" aria-hidden="true" onClick={close} />
      <div ref={panel} id={id} className="dm-panel" role="dialog" aria-modal="true" aria-label={p.menuLabel ?? 'Menu'} aria-hidden={!open} inert={!open}>
        <div className="dm-head">
          <span>{p.menuLabel ?? 'Menu'}</span>
          <button type="button" className="dm-close" onClick={close} aria-label={p.closeLabel ?? 'Close'}>
            <svg viewBox="0 0 24 24" aria-hidden="true">
              <path d="M6 6l12 12M18 6 6 18" />
            </svg>
          </button>
        </div>
        <nav aria-label="Main" className="dm-nav">
          <ol>
            {items.map((it, i) => (
              <li key={i} style={{ '--i': i } as CSSProperties}>
                <a {...linkAttrs(it)} onClick={close}>
                  {(p.numbers ?? true) && <small>{String(i + 1).padStart(2, '0')}</small>}
                  <span>{it.label}</span>
                </a>
              </li>
            ))}
          </ol>
        </nav>
        <div className="dm-foot" style={{ '--i': items.length } as CSSProperties}>
          <Cta p={p} onClick={close} className="dm-cta" />
          {p.footerText && <p>{p.footerText}</p>}
        </div>
      </div>
    </div>
  );
}
