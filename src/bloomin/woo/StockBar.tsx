/**
 * Stock Bar (Bloomin · WooCommerce): "Only 3 left in stock" with a bar that
 * empties as stock runs low. Shown when the product manages its stock and
 * falls under the threshold.
 */
import { useEffect, useRef, useState } from 'react';
import { wooVars, type WooStyle } from './shared';
import { t } from './store';
import type { ProductData } from './types';
import { whenInView } from '../inview';
import './StockBar.css';

interface Props extends WooStyle {
  product?: ProductData | null;
  threshold?: number;
  max?: number;
  text?: string;
  barColor?: string;
  pulse?: boolean;
  demo?: boolean;
}

export default function StockBar(p: Props) {
  const ref = useRef<HTMLDivElement>(null);
  const [seen, setSeen] = useState(false);
  useEffect(() => (ref.current ? whenInView(ref.current, () => setSeen(true)) : undefined), []);
  const stock = p.product?.stock;
  if (stock === null || stock === undefined || stock <= 0) return null;
  if (stock > (p.threshold ?? 10) && !p.demo) return null;
  const ratio = Math.min(1, stock / Math.max(1, p.max ?? 20));
  return (
    <div ref={ref} className="w stb" style={wooVars(p, { '--stb-bar': p.barColor, '--stb-w': ratio })} data-seen={seen || undefined}>
      <p className="stb-text" data-rbb-part="text">
        {(p.pulse ?? true) && <span className="stb-dot" aria-hidden="true" />}
        {t('stockLeft', p.text, { count: stock })}
      </p>
      <span className="stb-track" data-rbb-part="bar">
        <span />
      </span>
    </div>
  );
}
