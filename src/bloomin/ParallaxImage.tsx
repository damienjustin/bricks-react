/**
 * Parallax Image (Bloomin): a picture that drifts more slowly than the page
 * inside its frame, for depth while scrolling.
 */
import { useEffect, useRef, type CSSProperties } from 'react';
import { DEMO_IMAGE } from './demo';
import './ParallaxImage.css';

interface Props {
  image?: string;
  alt?: string;
  strength?: number;
  ratio?: string;
  radius?: number;
  zoom?: number;
}

export default function ParallaxImage({ image, alt = '', strength = 20, ratio = '16/9', radius = 12, zoom = 1 }: Props) {
  const frame = useRef<HTMLDivElement>(null);
  const img = useRef<HTMLImageElement>(null);

  useEffect(() => {
    const el = frame.current;
    if (!el || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    let raf = 0;
    let visible = false;
    const update = () => {
      raf = 0;
      const r = el.getBoundingClientRect();
      const vh = window.innerHeight;
      // -1 when the frame enters at the bottom, 1 when it leaves at the top.
      const t = Math.max(-1, Math.min(1, (vh / 2 - (r.top + r.height / 2)) / ((vh + r.height) / 2)));
      img.current?.style.setProperty('--py', String(t));
    };
    const schedule = () => {
      if (visible && !raf) raf = requestAnimationFrame(update);
    };
    const io = new IntersectionObserver(([e]) => {
      visible = e.isIntersecting;
      schedule();
    });
    io.observe(el);
    update();
    window.addEventListener('scroll', schedule, { passive: true });
    window.addEventListener('resize', schedule);
    return () => {
      io.disconnect();
      cancelAnimationFrame(raf);
      window.removeEventListener('scroll', schedule);
      window.removeEventListener('resize', schedule);
    };
  }, []);

  const s = Math.max(0, Math.min(60, strength)) / 100;
  const style = {
    '--pi-ratio': ratio,
    '--pi-radius': `${radius}px`,
    // Room for the drift: the picture is taller than its frame by twice the travel.
    '--pi-scale': String((1 + s) * Math.max(1, zoom)),
    '--pi-travel': `${(s / 2) * 100}%`
  } as CSSProperties;

  return (
    <div ref={frame} className="pi" style={style}>
      <img ref={img} src={image || DEMO_IMAGE} alt={alt} loading="lazy" decoding="async" />
    </div>
  );
}
