/**
 * Highlight Text (Bloomin): a sentence whose key words get a marker stroke,
 * drawn one after the other when it scrolls into view. Words between == ==
 * are highlighted: "We build ==websites that last==."
 */
import { useEffect, useRef, useState, type CSSProperties } from 'react';
import { whenInView } from './inview';
import './HighlightText.css';

interface Props {
  text?: string;
  variant?: 'marker' | 'underline' | 'block';
  color?: string;
  highlightedText?: string;
  thickness?: number;
  duration?: number;
  stagger?: number;
  delay?: number;
  once?: boolean;
}

export default function HighlightText(p: Props) {
  const { text = '', variant: style = 'marker', duration = 0.8, stagger = 0.3, delay = 0.1, once = true } = p;
  const root = useRef<HTMLSpanElement>(null);
  const [shown, setShown] = useState(false);
  useEffect(() => (root.current ? whenInView(root.current, setShown, { threshold: 0.6, once }) : undefined), [once]);

  let mark = 0;
  const parts = text.split(/==(.+?)==/s).map((chunk, i) => {
    if (i % 2 === 0) return chunk;
    const n = mark++;
    return (
      <mark className="hl-mark" key={i} style={{ '--hl-i': n } as CSSProperties}>
        {chunk}
      </mark>
    );
  });

  const vars = {
    '--hl-color': p.color || '#FFE066',
    '--hl-fg': p.highlightedText || 'inherit',
    '--hl-size': `${p.thickness ?? (style === 'underline' ? 12 : 42)}%`,
    '--hl-dur': `${Math.max(0, duration)}s`,
    '--hl-stagger': `${Math.max(0, stagger)}s`,
    '--hl-delay': `${Math.max(0, delay)}s`
  } as CSSProperties;

  return (
    <span ref={root} className="hl" style={vars} data-style={style} data-shown={shown || undefined}>
      {parts}
    </span>
  );
}
