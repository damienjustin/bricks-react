/**
 * Scroll Progress (Bloomin): a thin bar along the top (or bottom) of the
 * window that fills as the visitor reads down the page.
 */
import { useEffect, useRef, type CSSProperties } from 'react';
import { onScrollProgress } from './scroll';
import './ScrollProgress.css';

interface Props {
  color?: string;
  track?: string;
  thickness?: number;
  position?: 'top' | 'bottom';
  rounded?: boolean;
}

export default function ScrollProgress({ color, track, thickness = 4, position = 'top', rounded = false }: Props) {
  const bar = useRef<HTMLDivElement>(null);
  useEffect(() => onScrollProgress(p => bar.current?.style.setProperty('--bp', String(p))), []);
  const style = {
    '--bp-color': color || '#111111',
    '--bp-track': track || 'transparent',
    '--bp-h': `${thickness}px`
  } as CSSProperties;
  return (
    <div className="bp" style={style} data-position={position} data-rounded={rounded || undefined} aria-hidden="true">
      <div ref={bar} className="bp-bar" />
    </div>
  );
}
