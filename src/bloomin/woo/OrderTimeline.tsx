/**
 * Order Timeline (Bloomin · WooCommerce): where the order stands, as a line
 * of steps (placed, paid, preparing, completed) with their dates. Shown on
 * the order-received page and on an order in My account, or for the
 * visitor's latest order.
 */
import { useEffect, useRef, useState } from 'react';
import { Icon, wooVars, type WooStyle } from './shared';
import { whenInView } from '../inview';
import { t } from './store';
import './OrderTimeline.css';

interface Order {
  number: string;
  status: string;
  statusName: string;
  total: string;
  created: number | null;
  paid: number | null;
  completed: number | null;
  link: string;
}

interface Props extends WooStyle {
  order?: Order | null;
  latest?: boolean;
  title?: string;
  placedLabel?: string;
  paidLabel?: string;
  preparingLabel?: string;
  completedLabel?: string;
  layout?: 'horizontal' | 'vertical';
  showHeader?: boolean;
  doneColor?: string;
  demo?: boolean;
}

const fmt = (ts: number | null) => (ts ? new Date(ts).toLocaleDateString(document.documentElement.lang || undefined, { day: 'numeric', month: 'short' }) : '');

export default function OrderTimeline(p: Props) {
  const ref = useRef<HTMLDivElement>(null);
  const [seen, setSeen] = useState(false);
  useEffect(() => (ref.current ? whenInView(ref.current, () => setSeen(true)) : undefined), []);
  const o = p.order;
  if (!o) return null;

  const stopped = ['cancelled', 'failed', 'refunded'].includes(o.status);
  const steps = [
    { label: t('placed', p.placedLabel), date: o.created, done: true },
    { label: t('paid', p.paidLabel), date: o.paid, done: Boolean(o.paid) || ['processing', 'completed'].includes(o.status) },
    { label: t('preparing', p.preparingLabel), date: null as number | null, done: ['processing', 'completed'].includes(o.status) },
    { label: t('completed', p.completedLabel), date: o.completed, done: o.status === 'completed' }
  ];
  const reached = stopped ? 0 : steps.filter(s => s.done).length - 1;

  return (
    <div ref={ref} className="w ot" style={wooVars(p, { '--ot-done': p.doneColor, '--ot-progress': steps.length > 1 ? reached / (steps.length - 1) : 1 })} data-layout={p.layout || 'horizontal'} data-seen={seen || undefined} data-stopped={stopped || undefined}>
      {(p.showHeader ?? true) && (
        <div className="ot-head">
          <h3 className="ot-title" data-rbb-part="title">
            {t('orderTitle', p.title, { number: o.number })}
          </h3>
          <span className="ot-status" data-status={o.status}>
            {o.statusName}
          </span>
          <span className="ot-total" dangerouslySetInnerHTML={{ __html: o.total }} />
        </div>
      )}
      <ol className="ot-steps">
        <span className="ot-line" aria-hidden="true">
          <span />
        </span>
        {steps.map((s, i) => (
          <li key={i} className="ot-step" data-state={i < reached ? 'done' : i === reached ? 'current' : 'todo'} style={{ '--i': i } as React.CSSProperties} aria-current={i === reached ? 'step' : undefined}>
            <span className="ot-dot" data-rbb-part="dot">
              {i <= reached && <Icon name="check" />}
            </span>
            <span className="ot-label">{s.label}</span>
            {s.date && i <= reached && <span className="ot-date">{fmt(s.date)}</span>}
          </li>
        ))}
      </ol>
      {o.link && (
        <a className="ot-link" href={o.link}>
          {o.number ? `#${o.number}` : ''} <Icon name="arrow" />
        </a>
      )}
    </div>
  );
}
