/**
 * Sticker Click (Bloomin): every click in the area slaps a sticker where the
 * pointer is, slightly turned, with a die-cut outline. The oldest ones peel
 * off past the limit, or after their lifetime.
 *
 * Stickers are plain DOM nodes animated with the Web Animations API: no
 * re-render per click, no animation library.
 */
import { useEffect, useRef, type CSSProperties, type ReactNode } from 'react';
import { BUILT_IN } from './stickers';
import './StickerClick.css';

interface Props {
  images?: string[];
  order?: 'random' | 'sequence';
  initialStickers?: number;
  size?: number;
  sizeVariation?: number;
  maxRotation?: number;
  outline?: boolean;
  outlineWidth?: number;
  outlineColor?: string;
  shadow?: boolean;
  minHeight?: number;
  slapDuration?: number;
  lifetime?: number;
  maxStickers?: number;
  area?: 'element' | 'page';
  ignoreLinks?: boolean;
  children?: ReactNode;
}

const INTERACTIVE = 'a,button,input,select,textarea,label,summary,[role="button"],[contenteditable="true"]';
/** Where the stickers shown before any click sit (fractions of the element). */
const SPOTS: [number, number][] = [
  [0.22, 0.3],
  [0.78, 0.28],
  [0.64, 0.76],
  [0.3, 0.72],
  [0.5, 0.2],
  [0.12, 0.52],
  [0.88, 0.62],
  [0.46, 0.5]
];

export default function StickerClick(props: Props) {
  const { children, minHeight = 360, area = 'element', initialStickers = 3 } = props;
  const root = useRef<HTMLDivElement>(null);
  const layer = useRef<HTMLDivElement>(null);
  const opts = useRef(props);
  opts.current = props;
  const imagesKey = (props.images || []).join('|');

  useEffect(() => {
    const el = root.current;
    const own = layer.current;
    if (!el || !own) return;
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const placed: HTMLElement[] = [];
    const timers = new Set<number>();
    let next = 0;
    let draw = 0;

    const list = () => (opts.current.images?.length ? opts.current.images : BUILT_IN);
    // Warm the cache: the first click shows its sticker at once.
    for (const src of list()) new Image().src = src;

    const pick = () => {
      const l = list();
      return l[opts.current.order === 'sequence' ? next++ % l.length : Math.floor(Math.random() * l.length)];
    };

    const filter = () => {
      const o = opts.current;
      const parts: string[] = [];
      const w = o.outline === false ? 0 : o.outlineWidth ?? 4;
      if (w > 0) {
        const c = o.outlineColor || '#ffffff';
        // Stacked hard shadows grow the image's own shape: a die-cut edge.
        for (const [x, y] of [[w, 0], [-w, 0], [0, w], [0, -w]]) parts.push(`drop-shadow(${x}px ${y}px 0 ${c})`);
      }
      if (o.shadow !== false) parts.push('drop-shadow(0 6px 10px rgba(0,0,0,.22))');
      return parts.join(' ') || 'none';
    };

    const peel = (s: HTMLElement) => {
      const i = placed.indexOf(s);
      if (i >= 0) placed.splice(i, 1);
      const turn = Number(s.dataset.r) || 0;
      if (reduce) return s.remove();
      s.animate(
        [
          { transform: `translate(-50%,-50%) rotate(${turn}deg) scale(1)`, opacity: 1 },
          { transform: `translate(-50%,-75%) rotate(${turn + 14}deg) scale(1.12)`, opacity: 0 }
        ],
        { duration: 320, easing: 'cubic-bezier(.5,0,.75,0)', fill: 'forwards' }
      ).onfinish = () => s.remove();
    };

    const stick = (target: HTMLElement, x: string, y: string, slap: boolean, seed?: number) => {
      const o = opts.current;
      const rand = seed === undefined ? Math.random : () => ((Math.sin(seed * 12.9898 + draw++ * 78.233) * 43758.5453) % 1 + 1) % 1;
      const variation = Math.max(0, o.sizeVariation ?? 20) / 100;
      const width = Math.max(8, (o.size ?? 120) * (1 + variation * (rand() * 2 - 1)));
      const turn = (rand() * 2 - 1) * (o.maxRotation ?? 25);

      const s = document.createElement('span');
      s.className = 'bs-sticker';
      s.dataset.r = String(turn);
      s.style.left = x;
      s.style.top = y;
      s.style.width = `${width.toFixed(0)}px`;
      s.style.transform = `translate(-50%,-50%) rotate(${turn}deg)`;
      const img = document.createElement('img');
      img.src = pick();
      img.alt = '';
      img.draggable = false;
      img.decoding = 'async';
      img.style.filter = filter();
      s.appendChild(img);
      target.appendChild(s);
      placed.push(s);

      const duration = Math.max(0, o.slapDuration ?? 0.45) * 1000;
      if (slap && !reduce && duration > 0) {
        const tilt = turn + (turn < 0 ? -16 : 16);
        s.animate(
          [
            { transform: `translate(-50%,-50%) rotate(${tilt}deg) scale(1.7)`, opacity: 0 },
            { transform: `translate(-50%,-50%) rotate(${turn}deg) scale(.9)`, opacity: 1, offset: 0.55 },
            { transform: `translate(-50%,-50%) rotate(${turn}deg) scale(1.04)`, offset: 0.8 },
            { transform: `translate(-50%,-50%) rotate(${turn}deg) scale(1)` }
          ],
          { duration, easing: 'cubic-bezier(.3,.7,.4,1)' }
        );
      }

      while (placed.length > Math.max(1, o.maxStickers ?? 15)) peel(placed[0]);
      const life = o.lifetime ?? 0;
      if (life > 0) {
        const t = window.setTimeout(() => {
          timers.delete(t);
          peel(s);
        }, life * 1000);
        timers.add(t);
      }
    };

    // Stickers already there, at fixed spots, so the effect shows before any click.
    for (let i = 0; i < Math.min(initialStickers, SPOTS.length * 2); i++) {
      const [fx, fy] = SPOTS[i % SPOTS.length];
      const shift = i >= SPOTS.length ? 0.06 : 0;
      stick(own, `${((fx + shift) * 100).toFixed(1)}%`, `${((fy + shift) * 100).toFixed(1)}%`, false, i + 1);
    }

    let pageLayer: HTMLDivElement | null = null;
    const ignore = (e: MouseEvent) => e.button !== 0 || (opts.current.ignoreLinks !== false && (e.target as Element | null)?.closest?.(INTERACTIVE));

    const onElementClick = (e: MouseEvent) => {
      if (ignore(e)) return;
      const r = el.getBoundingClientRect();
      stick(own, `${e.clientX - r.left}px`, `${e.clientY - r.top}px`, true);
    };
    const onPageClick = (e: MouseEvent) => {
      if (ignore(e)) return;
      if (!pageLayer) {
        pageLayer = document.createElement('div');
        pageLayer.className = 'bs-sticker-page';
        document.body.appendChild(pageLayer);
      }
      stick(pageLayer, `${e.pageX}px`, `${e.pageY}px`, true);
    };

    if (area === 'page') document.addEventListener('click', onPageClick);
    else el.addEventListener('click', onElementClick);

    return () => {
      document.removeEventListener('click', onPageClick);
      el.removeEventListener('click', onElementClick);
      timers.forEach(t => clearTimeout(t));
      own.replaceChildren();
      pageLayer?.remove();
    };
  }, [area, initialStickers, imagesKey]);

  return (
    <div ref={root} className="bs-sticker-click" style={{ '--bs-min-h': `${minHeight}px` } as CSSProperties}>
      {children}
      <div ref={layer} className="bs-sticker-layer" aria-hidden="true" />
    </div>
  );
}
