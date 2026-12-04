/**
 * Pill Navbar (Bloomin): the links sit in a floating pill; a highlight glides
 * under the link the pointer is on and settles back on the current page.
 * On small screens the pill folds into a button that opens a card.
 */
import { useId, useLayoutEffect, useRef, useState, type CSSProperties } from 'react';
import { barPosition, Burger, Cta, isCurrent, linkAttrs, Logo, navItems, navVars, useMenu, useNarrow, useScrollHide, type NavProps } from './shared';
import './PillNav.css';

interface Props extends NavProps {
  pillBackground?: string;
  highlight?: string;
  highlightText?: string;
}

export default function PillNav(p: Props) {
  const items = navItems(p);
  const pos = barPosition(p);
  const narrow = useNarrow(p.breakpoint ?? 900);
  const { open, setOpen, panel, toggle, close } = useMenu(250);
  const hidden = useScrollHide(pos !== 'static' && (p.hideOnScroll ?? true) && !open, p.height ?? 72);
  const id = useId();
  const [hover, setHover] = useState(-1);
  const pill = useRef<HTMLUListElement>(null);
  const current = items.findIndex(i => isCurrent(i.link));
  const target = hover >= 0 ? hover : current;

  useLayoutEffect(() => {
    const ul = pill.current;
    if (!ul) return;
    const place = () => {
      const a = ul.querySelectorAll<HTMLElement>(':scope > li > a')[target] || null;
      ul.style.setProperty('--pn-o', a ? '1' : '0');
      if (a) {
        ul.style.setProperty('--pn-x', `${a.offsetLeft}px`);
        ul.style.setProperty('--pn-w', `${a.offsetWidth}px`);
      }
    };
    place();
    const ro = new ResizeObserver(place);
    ro.observe(ul);
    return () => ro.disconnect();
  }, [target, items.length, narrow]);

  const style = navVars(p, {
    '--pn-pill': p.pillBackground || '#ffffff',
    '--pn-hl': p.highlight || '#111111',
    '--pn-hl-fg': p.highlightText || '#ffffff'
  });

  return (
    <div className="bm pn" style={style} data-pos={pos} data-hidden={hidden || undefined} data-open={open || undefined} data-narrow={narrow || undefined}>
      {pos === 'fixed' && <div className="bm-spacer" aria-hidden="true" />}
      <div className="bm-bar">
        <div className="bm-inner pn-inner">
          <Logo p={p} onClick={close} />
          {!narrow && items.length > 0 && (
            <nav aria-label="Main" className="pn-nav">
              <ul ref={pill} className="pn-pill" onPointerLeave={() => setHover(-1)}>
                <span className="pn-hl" aria-hidden="true" />
                {items.map((it, i) => (
                  <li key={i}>
                    <a {...linkAttrs(it)} data-lit={i === target || undefined} onPointerEnter={() => setHover(i)} onFocus={() => setHover(i)} onBlur={() => setHover(-1)}>
                      {it.label}
                    </a>
                  </li>
                ))}
              </ul>
            </nav>
          )}
          <div className="bm-end">
            {!narrow && <Cta p={p} />}
            {narrow && <Burger ref={toggle} p={p} open={open} controls={id} onClick={() => setOpen(o => !o)} className="pn-toggle" />}
          </div>
        </div>
      </div>
      {narrow && (
        <>
          <div className="bm-scrim" aria-hidden="true" onClick={close} />
          <div ref={panel} id={id} className="pn-card" aria-hidden={!open} inert={!open}>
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
            <Cta p={p} onClick={close} className="pn-card-cta" />
          </div>
        </>
      )}
    </div>
  );
}
