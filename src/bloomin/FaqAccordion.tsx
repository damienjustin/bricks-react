/**
 * FAQ Accordion (Bloomin): questions that open smoothly onto their answer.
 * Optionally publishes the questions as FAQ structured data (schema.org).
 */
import { useEffect, useId, useRef, useState, type CSSProperties, type ReactNode } from 'react';
import './FaqAccordion.css';

interface Item {
  question?: string;
  answer?: ReactNode;
}

interface Props {
  items?: Item[];
  multiple?: boolean;
  firstOpen?: boolean;
  icon?: 'plus' | 'chevron';
  questionSize?: number;
  color?: string;
  answerColor?: string;
  dividerColor?: string;
  iconColor?: string;
  spacing?: number;
  duration?: number;
  schema?: boolean;
}

export default function FaqAccordion(p: Props) {
  const { items = [], multiple = false, firstOpen = true, icon = 'plus', schema = true } = p;
  const list = items.filter(i => i.question);
  const [open, setOpen] = useState<Set<number>>(() => new Set(firstOpen && list.length ? [0] : []));
  const id = useId();
  const root = useRef<HTMLDivElement>(null);

  const toggle = (i: number) =>
    setOpen(prev => {
      const next = new Set(multiple ? prev : []);
      if (prev.has(i)) next.delete(i);
      else next.add(i);
      return next;
    });

  // FAQ structured data, from the rendered text of each answer.
  useEffect(() => {
    const el = root.current;
    if (!schema || !el || window.rbbConfig?.builder) return;
    const entries = [...el.querySelectorAll<HTMLElement>('.bf-item')].map(item => ({
      '@type': 'Question',
      name: item.querySelector('.bf-q-text')?.textContent?.trim() || '',
      acceptedAnswer: { '@type': 'Answer', text: item.querySelector('.bf-a-inner')?.textContent?.trim() || '' }
    }));
    const script = document.createElement('script');
    script.type = 'application/ld+json';
    script.textContent = JSON.stringify({ '@context': 'https://schema.org', '@type': 'FAQPage', mainEntity: entries });
    el.appendChild(script);
    return () => script.remove();
  }, [schema, items]);

  const style = {
    '--bf-q-size': `${p.questionSize ?? 20}px`,
    '--bf-color': p.color || 'currentColor',
    '--bf-answer': p.answerColor || 'color-mix(in srgb, currentColor 70%, transparent)',
    '--bf-divider': p.dividerColor || 'color-mix(in srgb, currentColor 15%, transparent)',
    '--bf-icon': p.iconColor || 'currentColor',
    '--bf-space': `${p.spacing ?? 22}px`,
    '--bf-dur': `${Math.max(0, p.duration ?? 0.5)}s`
  } as CSSProperties;

  return (
    <div ref={root} className="bf" style={style} data-icon={icon}>
      {list.map((it, i) => {
        const isOpen = open.has(i);
        return (
          <div className="bf-item" key={i} data-open={isOpen || undefined}>
            <h3 className="bf-q">
              <button type="button" id={`${id}q${i}`} aria-expanded={isOpen} aria-controls={`${id}a${i}`} onClick={() => toggle(i)}>
                <span className="bf-q-text">{it.question}</span>
                <span className="bf-icon" aria-hidden="true">
                  <i />
                  <i />
                </span>
              </button>
            </h3>
            <div className="bf-a" id={`${id}a${i}`} role="region" aria-labelledby={`${id}q${i}`}>
              <div className="bf-a-clip">
                <div className="bf-a-inner">{it.answer}</div>
              </div>
            </div>
          </div>
        );
      })}
    </div>
  );
}
