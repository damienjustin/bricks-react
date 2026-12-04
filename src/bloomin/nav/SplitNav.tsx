/**
 * Split Navbar (Bloomin): the logo in the middle, the links shared out on
 * either side. Each link's letters roll up one after the other on hover. On
 * small screens, a full-screen menu fades in, its links focusing from a blur.
 */
import { useId, type CSSProperties } from 'react';
import { barPosition, Burger, Cta, linkAttrs, Logo, navItems, navVars, useMenu, useNarrow, useScrollHide, type NavItem, type NavProps } from './shared';
import './SplitNav.css';

/** Letters that roll up one by one on hover. */
const Letters = ({ text = '' }: { text?: string }) => (
  <span className="sn-letters" aria-label={text}>
    {[...text].map((ch, i) => (
      <span key={i} aria-hidden="true" style={{ '--c': i } as CSSProperties}>
        {ch === ' ' ? ' ' : ch}
      </span>
    ))}
  </span>
);

export default function SplitNav(p: NavProps) {
  const items = navItems(p);
  const pos = barPosition(p);
  const narrow = useNarrow(p.breakpoint ?? 900);
  const { open, setOpen, panel, toggle, close } = useMenu(350);
  const hidden = useScrollHide(pos !== 'static' && (p.hideOnScroll ?? true) && !open, p.height ?? 72);
  const id = useId();
  const half = Math.ceil(items.length / 2);
  const side = (list: NavItem[], cls: string) => (
    <ul className={`sn-side ${cls}`}>
      {list.map((it, i) => (
        <li key={i}>
          <a {...linkAttrs(it)}>
            <Letters text={it.label} />
          </a>
        </li>
      ))}
    </ul>
  );

  return (
    <div className="bm sn" style={navVars(p, { '--bm-bg': p.background || '#ffffff' })} data-pos={pos} data-hidden={hidden || undefined} data-open={open || undefined} data-narrow={narrow || undefined}>
      {pos === 'fixed' && <div className="bm-spacer" aria-hidden="true" />}
      <div className="bm-bar">
        {narrow ? (
          <div className="bm-inner">
            <Logo p={p} onClick={close} />
            <div className="bm-end">
              <Burger ref={toggle} p={p} open={open} controls={id} onClick={() => setOpen(o => !o)} />
            </div>
          </div>
        ) : (
          <nav className="bm-inner sn-inner" aria-label="Main">
            {side(items.slice(0, half), 'sn-left')}
            <Logo p={p} />
            <div className="sn-right">
              {side(items.slice(half), '')}
              <Cta p={p} />
            </div>
          </nav>
        )}
      </div>
      {narrow && (
        <div ref={panel} id={id} className="sn-panel" aria-hidden={!open} inert={!open}>
          <nav aria-label="Main">
            <ul>
              {items.map((it, i) => (
                <li key={i} style={{ '--i': i } as CSSProperties}>
                  <a {...linkAttrs(it)} onClick={close}>
                    {it.label}
                  </a>
                </li>
              ))}
            </ul>
          </nav>
          <div style={{ '--i': items.length } as CSSProperties} className="sn-panel-end">
            <Cta p={p} onClick={close} />
          </div>
        </div>
      )}
    </div>
  );
}
