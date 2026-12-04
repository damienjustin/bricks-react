/**
 * Before / After (Bloomin): two pictures on top of each other and a handle to
 * slide between them, by drag, by hovering, or with the keyboard.
 */
import { useRef, useState, type CSSProperties, type KeyboardEvent, type PointerEvent } from 'react';
import { DEMO_IMAGE } from './demo';
import './BeforeAfter.css';

interface Props {
  before?: string;
  after?: string;
  beforeAlt?: string;
  afterAlt?: string;
  beforeLabel?: string;
  afterLabel?: string;
  start?: number;
  orientation?: 'horizontal' | 'vertical';
  followPointer?: boolean;
  ratio?: string;
  radius?: number;
  handleColor?: string;
  lineWidth?: number;
}

const clamp = (v: number) => Math.min(100, Math.max(0, v));

export default function BeforeAfter(p: Props) {
  const { orientation = 'horizontal', followPointer = false, beforeLabel = 'Before', afterLabel = 'After', ratio = '16/9' } = p;
  const vertical = orientation === 'vertical';
  const [pos, setPos] = useState(() => clamp(p.start ?? 50));
  const frame = useRef<HTMLDivElement>(null);
  const dragging = useRef(false);
  // No image chosen: the demo picture, its "before" washed out.
  const demo = !p.before && !p.after;
  const after = p.after || p.before || DEMO_IMAGE;
  const before = p.before || DEMO_IMAGE;

  const moveTo = (e: PointerEvent) => {
    const r = frame.current!.getBoundingClientRect();
    setPos(clamp(vertical ? ((e.clientY - r.top) / r.height) * 100 : ((e.clientX - r.left) / r.width) * 100));
  };
  const onKey = (e: KeyboardEvent) => {
    const step = e.shiftKey ? 10 : 2;
    const keys: Record<string, (v: number) => number> = {
      ArrowLeft: v => v - step,
      ArrowDown: v => v - step,
      ArrowRight: v => v + step,
      ArrowUp: v => v + step,
      Home: () => 0,
      End: () => 100
    };
    if (!keys[e.key]) return;
    e.preventDefault();
    setPos(v => clamp(keys[e.key](v)));
  };

  const style = {
    '--ba-pos': `${pos}%`,
    '--ba-ratio': ratio === 'auto' ? 'auto' : ratio,
    '--ba-radius': `${p.radius ?? 12}px`,
    '--ba-handle': p.handleColor || '#ffffff',
    '--ba-line': `${p.lineWidth ?? 2}px`
  } as CSSProperties;

  return (
    <div
      ref={frame}
      className="ba"
      style={style}
      data-vertical={vertical || undefined}
      data-demo={demo || undefined}
      data-auto={ratio === 'auto' || undefined}
      onPointerDown={e => {
        if (followPointer) return;
        dragging.current = true;
        (e.currentTarget as HTMLElement).setPointerCapture(e.pointerId);
        moveTo(e);
      }}
      onPointerMove={e => (followPointer || dragging.current) && moveTo(e)}
      onPointerUp={() => (dragging.current = false)}
      onPointerCancel={() => (dragging.current = false)}
    >
      <img className="ba-img ba-after" src={after} alt={p.afterAlt || afterLabel} draggable={false} />
      <div className="ba-before">
        <img className="ba-img" src={before} alt={p.beforeAlt || beforeLabel} draggable={false} />
      </div>
      {beforeLabel && <span className="ba-label ba-label-before">{beforeLabel}</span>}
      {afterLabel && <span className="ba-label ba-label-after">{afterLabel}</span>}
      <div
        className="ba-handle"
        role="slider"
        tabIndex={0}
        aria-label={`${beforeLabel} / ${afterLabel}`}
        aria-orientation={orientation}
        aria-valuemin={0}
        aria-valuemax={100}
        aria-valuenow={Math.round(pos)}
        onKeyDown={onKey}
      >
        <span className="ba-knob" aria-hidden="true">
          <svg viewBox="0 0 24 24">
            <path d="M9 6l-6 6 6 6M15 6l6 6-6 6" />
          </svg>
        </span>
      </div>
    </div>
  );
}
