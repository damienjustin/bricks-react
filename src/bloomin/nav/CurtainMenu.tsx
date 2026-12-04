/**
 * Curtain Menu (Bloomin): opening drops layers of color one after the other
 * like curtains, the last one carrying large numbered links on ruled lines;
 * a link slides aside on hover to make room for an arrow.
 */
import { useId, type CSSProperties } from 'react';
import { barPosition, Burger, Cta, linkAttrs, Logo, navItems, navVars, useMenu, useScrollHide, type NavProps } from './shared';
import './CurtainMenu.css';

interface Props extends NavProps {
  layers?: string[];
  uppercase?: boolean;
}

export default function CurtainMenu(p: Props) {
  const items = navItems(p);
  const pos = barPosition(p);
  const { open, setOpen, panel, toggle, close } = useMenu(600);
  const hidden = useScrollHide(pos !== 'static' && (p.hideOnScroll ?? true) && !open, p.height ?? 72);
  const id = useId();
  const layers = p.layers?.length ? p.layers : ['#FFB38A', '#FF7A6B'];
  const n = layers.length;
  const style = navVars(p, { '--bm-bg': p.background || '#ffffff', '--ct-n': n });

  return (
    <div className="bm ct" style={style} data-pos={pos} data-hidden={hidden || undefined} data-open={open || undefined} data-upper={p.uppercase || undefined}>
      {pos === 'fixed' && <div className="bm-spacer" aria-hidden="true" />}
      <div className="bm-bar">
        <div className="bm-inner">
          <Logo p={p} onClick={close} />
          <div className="bm-end">
            <Burger ref={toggle} p={p} open={open} controls={id} onClick={() => setOpen(o => !o)} />
          </div>
        </div>
      </div>
      {layers.map((c, i) => (
        <div key={i} className="ct-layer" aria-hidden="true" style={{ '--l': i, background: c } as CSSProperties} />
      ))}
      <div ref={panel} id={id} className="ct-panel" aria-hidden={!open} inert={!open}>
        <nav aria-label="Main">
          <ul>
            {items.map((it, i) => (
              <li key={i} style={{ '--i': i } as CSSProperties}>
                <a {...linkAttrs(it)} onClick={close}>
                  <small>{String(i + 1).padStart(2, '0')}</small>
                  <span>{it.label}</span>
                  <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M5 12h14M13 6l6 6-6 6" />
                  </svg>
                </a>
              </li>
            ))}
          </ul>
        </nav>
        <div className="ct-foot" style={{ '--i': items.length } as CSSProperties}>
          <Cta p={p} onClick={close} />
        </div>
      </div>
    </div>
  );
}
