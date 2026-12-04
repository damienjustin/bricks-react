/**
 * Image Reveal (Bloomin): a picture uncovered by a wipe when it scrolls into
 * view, settling from a slight zoom.
 */
import { useEffect, useRef, useState, type CSSProperties } from 'react';
import { DEMO_IMAGE } from './demo';
import { whenInView } from './inview';
import './ImageReveal.css';

interface Props {
  image?: string;
  alt?: string;
  direction?: 'up' | 'down' | 'left' | 'right';
  duration?: number;
  delay?: number;
  zoom?: boolean;
  curtain?: boolean;
  curtainColor?: string;
  ratio?: string;
  radius?: number;
  once?: boolean;
}

export default function ImageReveal(p: Props) {
  const { direction = 'up', duration = 1.2, delay = 0, zoom = true, curtain = true, ratio = '4/3', radius = 12, once = true } = p;
  const frame = useRef<HTMLDivElement>(null);
  const [shown, setShown] = useState(false);
  useEffect(() => (frame.current ? whenInView(frame.current, setShown, { once }) : undefined), [once]);

  const style = {
    '--ir-dur': `${Math.max(0, duration)}s`,
    '--ir-delay': `${Math.max(0, delay)}s`,
    '--ir-ratio': ratio,
    '--ir-radius': `${radius}px`,
    '--ir-curtain': p.curtainColor || '#111111'
  } as CSSProperties;

  return (
    <div ref={frame} className="ir" style={style} data-dir={direction} data-shown={shown || undefined} data-zoom={zoom || undefined} data-curtain={curtain || undefined}>
      <div className="ir-curtain" aria-hidden="true" />
      <div className="ir-clip">
        <img src={p.image || DEMO_IMAGE} alt={p.alt || ''} decoding="async" />
      </div>
    </div>
  );
}
