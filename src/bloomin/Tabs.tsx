/**
 * Tabs (Bloomin): tab buttons with a sliding indicator; each panel is a Bricks
 * element dropped inside, in the same order as the tab names.
 */
import { useLayoutEffect, useId, useRef, useState, type CSSProperties, type KeyboardEvent, type ReactNode } from 'react';
import './Tabs.css';

interface Props {
  tabs?: string[];
  children?: ReactNode;
  indicator?: 'pill' | 'underline';
  align?: 'start' | 'center' | 'stretch';
  color?: string;
  activeColor?: string;
  accent?: string;
  trackColor?: string;
  gap?: number;
}

export default function Tabs(p: Props) {
  const { tabs = [], indicator = 'pill', align = 'start', gap = 32 } = p;
  const panels = (Array.isArray(p.children) ? p.children : p.children ? [p.children] : []) as ReactNode[];
  const count = Math.max(tabs.length, panels.length);
  const names = Array.from({ length: count }, (_, i) => tabs[i] || `Tab ${i + 1}`);
  const [active, setActive] = useState(0);
  const id = useId();
  const list = useRef<HTMLDivElement>(null);
  const buttons = useRef<(HTMLButtonElement | null)[]>([]);
  const current = Math.min(active, Math.max(0, count - 1));

  // Indicator under (or behind) the active tab.
  useLayoutEffect(() => {
    const place = () => {
      const b = buttons.current[current];
      if (!b || !list.current) return;
      list.current.style.setProperty('--tb-x', `${b.offsetLeft}px`);
      list.current.style.setProperty('--tb-w', `${b.offsetWidth}px`);
    };
    place();
    const ro = new ResizeObserver(place);
    if (list.current) ro.observe(list.current);
    return () => ro.disconnect();
  }, [current, count, names.join('|')]);

  const onKey = (e: KeyboardEvent) => {
    const moves: Record<string, number> = { ArrowRight: 1, ArrowLeft: -1, Home: -current, End: count - 1 - current };
    if (!(e.key in moves)) return;
    e.preventDefault();
    const next = (current + moves[e.key] + count) % count;
    setActive(next);
    buttons.current[next]?.focus();
  };

  const style = {
    '--tb-color': p.color || 'color-mix(in srgb, currentColor 60%, transparent)',
    '--tb-active': p.activeColor || (indicator === 'pill' ? '#ffffff' : 'currentColor'),
    '--tb-accent': p.accent || '#111111',
    '--tb-track': p.trackColor || (indicator === 'pill' ? 'color-mix(in srgb, currentColor 8%, transparent)' : 'color-mix(in srgb, currentColor 15%, transparent)'),
    '--tb-gap': `${gap}px`
  } as CSSProperties;

  return (
    <div className="tb" style={style} data-indicator={indicator} data-align={align}>
      <div ref={list} className="tb-list" role="tablist" onKeyDown={onKey}>
        <span className="tb-indicator" aria-hidden="true" />
        {names.map((name, i) => (
          <button
            key={i}
            ref={el => {
              buttons.current[i] = el;
            }}
            type="button"
            role="tab"
            id={`${id}t${i}`}
            aria-selected={i === current}
            aria-controls={`${id}p${i}`}
            tabIndex={i === current ? 0 : -1}
            className="tb-tab"
            onClick={() => setActive(i)}
          >
            {name}
          </button>
        ))}
      </div>
      {panels.map((panel, i) => (
        <div key={i} className="tb-panel" role="tabpanel" id={`${id}p${i}`} aria-labelledby={`${id}t${i}`} hidden={i !== current}>
          {panel}
        </div>
      ))}
    </div>
  );
}
