/**
 * Circle Menu (Bloomin): a round button in the corner; on click, a circle
 * grows out of it until it fills the screen, and the links rise into place.
 * Hovering a link dims the others.
 */
import { useId, useLayoutEffect, type CSSProperties } from 'react';
import { barPosition, Cta, linkAttrs, Logo, navItems, navVars, useMenu, useScrollHide, type NavProps } from './shared';
import './CircleMenu.css';

interface Props extends NavProps {
  buttonSize?: number;
}

export default function CircleMenu(p: Props) {
  const items = navItems(p);
  const pos = barPosition({ position: 'overlay', ...p });
  const { open, setOpen, panel, toggle, close } = useMenu(450);
  const hidden = useScrollHide(pos !== 'static' && (p.hideOnScroll ?? false) && !open, p.height ?? 72);
  const id = useId();

  // The circle grows from the centre of the button.
  useLayoutEffect(() => {
    const b = toggle.current?.getBoundingClientRect();
    if (b && panel.current) {
      panel.current.style.setProperty('--cm-x', `${b.left + b.width / 2}px`);
      panel.current.style.setProperty('--cm-y', `${b.top + b.height / 2}px`);
    }
  }, [open]);

  const style = navVars(p, { '--cm-size': `${p.buttonSize ?? 56}px` });
  return (
    <div className="bm cm" style={style} data-pos={pos} data-hidden={hidden || undefined} data-open={open || undefined}>
      {pos === 'fixed' && <div className="bm-spacer" aria-hidden="true" />}
      <div className="bm-bar">
        <div className="bm-inner">
          <Logo p={p} onClick={close} />
          <div className="bm-end">
            <button ref={toggle} type="button" className="cm-button" aria-expanded={open} aria-controls={id} onClick={() => setOpen(o => !o)}>
              <span className="bm-burger-lines" aria-hidden="true">
                <i />
                <i />
              </span>
              <span className="bm-sr">{open ? p.closeLabel ?? 'Close' : p.menuLabel ?? 'Menu'}</span>
            </button>
          </div>
        </div>
      </div>
      <div ref={panel} id={id} className="cm-panel" aria-hidden={!open} inert={!open}>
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
        <div className="cm-foot" style={{ '--i': items.length } as CSSProperties}>
          <Cta p={p} onClick={close} />
        </div>
      </div>
    </div>
  );
}
