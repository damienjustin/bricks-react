/**
 * Dropdown Navbar (Bloomin): a bar whose links can hold sub-links (WordPress
 * sub-items, or the "Sub-links" of each repeater row) in a card that drops
 * down on hover, focus or tap, its rows sliding in one by one. On small
 * screens, a panel slides down with the sub-links folded under each link.
 */
import { useEffect, useId, useRef, useState, type CSSProperties } from 'react';
import { barPosition, Burger, Cta, linkAttrs, Logo, navItems, navVars, useMenu, useNarrow, useScrollHide, type NavProps } from './shared';
import './DropdownNav.css';

interface Props extends NavProps {
  dropdownBackground?: string;
  dropdownColor?: string;
}

const Chevron = () => (
  <svg viewBox="0 0 12 12" aria-hidden="true">
    <path d="M2.5 4.5 6 8l3.5-3.5" />
  </svg>
);

export default function DropdownNav(p: Props) {
  const items = navItems(p);
  const pos = barPosition(p);
  const narrow = useNarrow(p.breakpoint ?? 900);
  const { open, setOpen, panel, toggle, close } = useMenu(350);
  const hidden = useScrollHide(pos !== 'static' && (p.hideOnScroll ?? true) && !open, p.height ?? 72);
  const id = useId();
  const [drop, setDrop] = useState(-1);
  const [fold, setFold] = useState(-1);
  const timer = useRef(0);
  const nav = useRef<HTMLElement>(null);

  // Escape or a click elsewhere closes the dropdown.
  useEffect(() => {
    if (drop < 0) return;
    const onKey = (e: KeyboardEvent) => e.key === 'Escape' && setDrop(-1);
    const onDown = (e: PointerEvent) => !nav.current?.contains(e.target as Node) && setDrop(-1);
    document.addEventListener('keydown', onKey);
    document.addEventListener('pointerdown', onDown);
    return () => {
      document.removeEventListener('keydown', onKey);
      document.removeEventListener('pointerdown', onDown);
    };
  }, [drop]);

  const enter = (i: number) => {
    clearTimeout(timer.current);
    setDrop(i);
  };
  const leave = () => {
    clearTimeout(timer.current);
    timer.current = window.setTimeout(() => setDrop(-1), 160);
  };

  const style = navVars(p, {
    '--bm-bg': p.background || '#ffffff',
    '--dn-bg': p.dropdownBackground || '#ffffff',
    '--dn-fg': p.dropdownColor || '#111111'
  });

  return (
    <div className="bm dn" style={style} data-pos={pos} data-hidden={hidden || undefined} data-open={open || undefined} data-narrow={narrow || undefined}>
      {pos === 'fixed' && <div className="bm-spacer" aria-hidden="true" />}
      <div className="bm-bar">
        <div className="bm-inner">
          <Logo p={p} onClick={close} />
          {!narrow && (
            <nav ref={nav} className="dn-nav" aria-label="Main">
              <ul className="dn-list">
                {items.map((it, i) => {
                  const subs = it.children || [];
                  if (!subs.length)
                    return (
                      <li key={i}>
                        <a className="bm-line" {...linkAttrs(it)}>
                          {it.label}
                        </a>
                      </li>
                    );
                  return (
                    <li key={i} className="dn-parent" data-drop={drop === i || undefined} onPointerEnter={e => e.pointerType === 'mouse' && enter(i)} onPointerLeave={e => e.pointerType === 'mouse' && leave()}>
                      {it.link && it.link !== '#' ? (
                        <a className="bm-line" {...linkAttrs(it)}>
                          {it.label}
                        </a>
                      ) : (
                        <span className="dn-label">{it.label}</span>
                      )}
                      <button type="button" className="dn-chevron" aria-expanded={drop === i} aria-controls={`${id}d${i}`} aria-label={it.label} onClick={() => setDrop(d => (d === i ? -1 : i))}>
                        <Chevron />
                      </button>
                      <div className="dn-drop" id={`${id}d${i}`}>
                        <ul>
                          {subs.map((s, j) => (
                            <li key={j} style={{ '--j': j } as CSSProperties}>
                              <a {...linkAttrs(s)} onClick={() => setDrop(-1)}>
                                {s.label}
                                <span aria-hidden="true">→</span>
                              </a>
                            </li>
                          ))}
                        </ul>
                      </div>
                    </li>
                  );
                })}
              </ul>
            </nav>
          )}
          <div className="bm-end">
            {!narrow && <Cta p={p} />}
            {narrow && <Burger ref={toggle} p={p} open={open} controls={id} onClick={() => setOpen(o => !o)} />}
          </div>
        </div>
      </div>
      {narrow && (
        <div ref={panel} id={id} className="dn-panel" aria-hidden={!open} inert={!open}>
          <nav aria-label="Main">
            <ul>
              {items.map((it, i) => {
                const subs = it.children || [];
                return (
                  <li key={i} style={{ '--i': i } as CSSProperties} data-fold={fold === i || undefined}>
                    <div className="dn-row">
                      <a {...linkAttrs(it)} onClick={close}>
                        {it.label}
                      </a>
                      {subs.length > 0 && (
                        <button type="button" className="dn-chevron" aria-expanded={fold === i} aria-label={it.label} onClick={() => setFold(f => (f === i ? -1 : i))}>
                          <Chevron />
                        </button>
                      )}
                    </div>
                    {subs.length > 0 && (
                      <div className="dn-fold">
                        <ul>
                          {subs.map((s, j) => (
                            <li key={j}>
                              <a {...linkAttrs(s)} onClick={close}>
                                {s.label}
                              </a>
                            </li>
                          ))}
                        </ul>
                      </div>
                    )}
                  </li>
                );
              })}
            </ul>
          </nav>
          <Cta p={p} onClick={close} className="dn-panel-cta" />
        </div>
      )}
    </div>
  );
}
