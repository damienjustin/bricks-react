/**
 * Sale Countdown (Bloomin · WooCommerce): time left before the product's
 * sale price ends (its "Sale price dates" in WooCommerce), or before a date
 * set on the element. Hidden once the time is up.
 */
import { useEffect, useState } from 'react';
import { wooVars, type WooStyle } from './shared';
import { t } from './store';
import type { ProductData } from './types';
import './SaleCountdown.css';

interface Props extends WooStyle {
  product?: ProductData | null;
  date?: string;
  label?: string;
  variant?: 'boxes' | 'inline';
  showDays?: boolean;
  showSeconds?: boolean;
  boxColor?: string;
  demo?: boolean;
}

const pad = (n: number) => String(n).padStart(2, '0');

export default function SaleCountdown(p: Props) {
  const own = p.date ? Date.parse(p.date.replace(' ', 'T')) : NaN;
  const demoEnd = useState(() => Date.now() + (2 * 86400 + 5 * 3600 + 23 * 60) * 1000)[0];
  const end = Number.isFinite(own) ? own : p.product?.saleEnd || (p.demo ? demoEnd : 0);
  const [now, setNow] = useState(() => Date.now());

  useEffect(() => {
    if (!end) return;
    const id = window.setInterval(() => setNow(Date.now()), 1000);
    return () => clearInterval(id);
  }, [end]);

  const left = Math.max(0, end - now);
  if (!end || left <= 0) return null;
  const s = Math.floor(left / 1000);
  const days = Math.floor(s / 86400);
  const parts: [number, string][] = [];
  if ((p.showDays ?? true) && days > 0) parts.push([days, t('days')]);
  parts.push([(p.showDays ?? true) ? Math.floor((s % 86400) / 3600) : Math.floor(s / 3600), t('hours')], [Math.floor((s % 3600) / 60), t('minutes')]);
  if (p.showSeconds ?? true) parts.push([s % 60, t('seconds')]);

  return (
    <div className="w scd" style={wooVars(p, { '--scd-box': p.boxColor })} data-variant={p.variant || 'boxes'} role="timer" aria-live="off">
      <span className="scd-label" data-rbb-part="label">
        {t('saleEnds', p.label)}
      </span>
      <span className="scd-parts">
        {parts.map(([n, unit], i) => (
          <span className="scd-part" key={i} data-rbb-part="box">
            <span className="scd-num" key={n}>
              {i === 0 && n > 99 ? n : pad(n)}
            </span>
            <span className="scd-unit">{unit}</span>
          </span>
        ))}
      </span>
    </div>
  );
}
