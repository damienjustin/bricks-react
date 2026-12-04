/**
 * Testimonials (Bloomin): one quote at a time, with its author, crossfading
 * or sliding to the next. Autoplay pauses on hover and focus; swipe, arrows
 * and dots move by hand.
 */
import { useEffect, useRef, useState, type CSSProperties } from 'react';
import './Testimonials.css';

interface Item {
  quote?: string;
  name?: string;
  role?: string;
  photo?: string;
}

interface Props {
  items?: Item[];
  autoplay?: boolean;
  interval?: number;
  transition?: 'fade' | 'slide';
  arrows?: boolean;
  dots?: boolean;
  align?: 'center' | 'left';
  quoteSize?: number;
  color?: string;
  mutedColor?: string;
  accent?: string;
  quoteMark?: boolean;
}

export default function Testimonials(p: Props) {
  const { items = [], autoplay = true, interval = 6, transition = 'fade', arrows = true, dots = true, align = 'center', quoteMark = true } = p;
  const list = items.filter(i => i.quote);
  const n = list.length;
  const [index, setIndex] = useState(0);
  const [paused, setPaused] = useState(false);
  const swipe = useRef<{ x: number; id: number } | null>(null);
  const go = (i: number) => n && setIndex(((i % n) + n) % n);

  useEffect(() => {
    if (!autoplay || paused || n < 2 || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    const t = window.setTimeout(() => setIndex(i => (i + 1) % n), Math.max(1, interval) * 1000);
    return () => clearTimeout(t);
  }, [autoplay, paused, n, interval, index]);

  if (!n) return null;
  const style = {
    '--bt-size': `${p.quoteSize ?? 28}px`,
    '--bt-color': p.color || 'currentColor',
    '--bt-muted': p.mutedColor || 'color-mix(in srgb, currentColor 60%, transparent)',
    '--bt-accent': p.accent || 'currentColor',
    '--bt-index': index,
    '--bt-dur': `${Math.max(1, interval)}s`
  } as CSSProperties;

  return (
    <section
      className="bt"
      style={style}
      data-transition={transition}
      data-align={align}
      data-paused={paused || !autoplay || undefined}
      aria-roledescription="carousel"
      onMouseEnter={() => setPaused(true)}
      onMouseLeave={() => setPaused(false)}
      onFocus={() => setPaused(true)}
      onBlur={() => setPaused(false)}
      onPointerDown={e => (swipe.current = { x: e.clientX, id: e.pointerId })}
      onPointerUp={e => {
        const s = swipe.current;
        swipe.current = null;
        if (!s || s.id !== e.pointerId) return;
        const dx = e.clientX - s.x;
        if (Math.abs(dx) > 40) go(index + (dx < 0 ? 1 : -1));
      }}
    >
      {quoteMark && (
        <svg className="bt-mark" viewBox="0 0 48 36" aria-hidden="true">
          <path d="M0 36V22C0 9 7 2 19 0l2 5C14 7 11 12 11 18h9v18H0Zm27 0V22C27 9 34 2 46 0l2 5c-7 2-10 7-10 13h9v18H27Z" />
        </svg>
      )}
      <div className="bt-track" aria-live={paused ? 'polite' : 'off'}>
        {list.map((it, i) => (
          <figure className="bt-slide" key={i} data-active={i === index || undefined} aria-hidden={i !== index} role="group" aria-roledescription="slide" aria-label={`${i + 1} / ${n}`}>
            <blockquote className="bt-quote">
              <p>{it.quote}</p>
            </blockquote>
            {(it.name || it.role || it.photo) && (
              <figcaption className="bt-author">
                {it.photo && <img src={it.photo} alt="" />}
                <span>
                  {it.name && <strong>{it.name}</strong>}
                  {it.role && <span>{it.role}</span>}
                </span>
              </figcaption>
            )}
          </figure>
        ))}
      </div>
      {n > 1 && (arrows || dots) && (
        <div className="bt-nav">
          {arrows && (
            <button type="button" className="bt-arrow" aria-label="Previous" onClick={() => go(index - 1)}>
              <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M15 5l-7 7 7 7" />
              </svg>
            </button>
          )}
          {dots && (
            <div className="bt-dots">
              {list.map((_, i) => (
                <button type="button" key={i} className="bt-dot" aria-label={`${i + 1} / ${n}`} aria-current={i === index || undefined} onClick={() => go(i)}>
                  <i key={i === index ? index : undefined} />
                </button>
              ))}
            </div>
          )}
          {arrows && (
            <button type="button" className="bt-arrow" aria-label="Next" onClick={() => go(index + 1)}>
              <svg viewBox="0 0 24 24" aria-hidden="true">
                <path d="M9 5l7 7-7 7" />
              </svg>
            </button>
          )}
        </div>
      )}
    </section>
  );
}
