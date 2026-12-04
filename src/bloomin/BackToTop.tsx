/**
 * Back To Top (Bloomin): a round button in a corner of the window, shown once
 * the visitor has scrolled a little, with a ring that fills with the reading
 * progress. One click glides back to the top.
 */
import { useEffect, useRef, useState, type CSSProperties } from 'react';
import { onScrollProgress } from './scroll';
import './BackToTop.css';

interface Props {
  label?: string;
  showAfter?: number;
  side?: 'right' | 'left';
  offset?: number;
  size?: number;
  background?: string;
  color?: string;
  ring?: boolean;
  ringColor?: string;
}

const R = 22;
const LENGTH = 2 * Math.PI * R;

export default function BackToTop(p: Props) {
  const { label = 'Back to top', showAfter = 400, side = 'right', ring = true } = p;
  const builder = Boolean(window.rbbConfig?.builder);
  const [shown, setShown] = useState(builder);
  const circle = useRef<SVGCircleElement>(null);

  useEffect(
    () =>
      onScrollProgress((progress, y) => {
        if (!builder) setShown(y > showAfter);
        circle.current?.style.setProperty('stroke-dashoffset', String(LENGTH * (1 - progress)));
      }),
    [showAfter, builder]
  );

  const style = {
    '--bb-size': `${p.size ?? 52}px`,
    '--bb-offset': `${p.offset ?? 24}px`,
    '--bb-bg': p.background || '#111111',
    '--bb-fg': p.color || '#ffffff',
    '--bb-ring': p.ringColor || p.color || '#ffffff'
  } as CSSProperties;

  return (
    <button
      type="button"
      className="bb"
      style={style}
      data-side={side}
      data-shown={shown || undefined}
      tabIndex={shown ? 0 : -1}
      aria-label={label}
      onClick={() => {
        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        window.scrollTo({ top: 0, behavior: reduce ? 'auto' : 'smooth' });
      }}
    >
      {ring && (
        <svg className="bb-ring" viewBox="0 0 48 48" aria-hidden="true">
          <circle ref={circle} cx="24" cy="24" r={R} style={{ strokeDasharray: LENGTH, strokeDashoffset: LENGTH }} />
        </svg>
      )}
      <svg className="bb-arrow" viewBox="0 0 24 24" aria-hidden="true">
        <path d="M12 19V5M5 12l7-7 7 7" />
      </svg>
    </button>
  );
}
