/**
 * Image Menu (Bloomin): a full-screen menu in two halves, the links on one
 * side and, on the other, a picture for each link that takes over when its
 * link is hovered.
 */
import { useId, useState, type CSSProperties } from 'react';
import { DEMO_IMAGE } from '../demo';
import { barPosition, Burger, Cta, isCurrent, linkAttrs, Logo, navItems, navVars, useMenu, useScrollHide, type NavProps } from './shared';
import './ImageMenu.css';

interface Props extends NavProps {
  images?: string[];
}

export default function ImageMenu(p: Props) {
  const items = navItems(p);
  const pos = barPosition(p);
  const { open, setOpen, panel, toggle, close } = useMenu(450);
  const hidden = useScrollHide(pos !== 'static' && (p.hideOnScroll ?? true) && !open, p.height ?? 72);
  const id = useId();
  const start = Math.max(0, items.findIndex(i => isCurrent(i.link)));
  const [active, setActive] = useState(start);
  const pics = items.map((it, i) => it.image || p.images?.[i] || '');

  return (
    <div className="bm im" style={navVars(p, { '--bm-bg': p.background || '#ffffff' })} data-pos={pos} data-hidden={hidden || undefined} data-open={open || undefined}>
      {pos === 'fixed' && <div className="bm-spacer" aria-hidden="true" />}
      <div className="bm-bar">
        <div className="bm-inner">
          <Logo p={p} onClick={close} />
          <div className="bm-end">
            <Burger ref={toggle} p={p} open={open} controls={id} onClick={() => setOpen(o => !o)} />
          </div>
        </div>
      </div>
      <div ref={panel} id={id} className="im-panel" aria-hidden={!open} inert={!open}>
        <div className="im-links">
          <nav aria-label="Main">
            <ul onPointerLeave={() => setActive(start)}>
              {items.map((it, i) => (
                <li key={i} style={{ '--i': i } as CSSProperties}>
                  <a {...linkAttrs(it)} data-active={i === active || undefined} onPointerEnter={() => setActive(i)} onFocus={() => setActive(i)} onClick={close}>
                    {it.label}
                  </a>
                </li>
              ))}
            </ul>
          </nav>
          <div className="im-foot" style={{ '--i': items.length } as CSSProperties}>
            <Cta p={p} onClick={close} />
          </div>
        </div>
        <div className="im-media" aria-hidden="true">
          {items.map((_, i) => (
            <img
              key={i}
              src={pics[i] || DEMO_IMAGE}
              alt=""
              loading="lazy"
              data-active={i === active || undefined}
              style={pics[i] ? undefined : { filter: `hue-rotate(${i * 55}deg)` }}
            />
          ))}
        </div>
      </div>
    </div>
  );
}
