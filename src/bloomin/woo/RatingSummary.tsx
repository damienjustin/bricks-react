/**
 * Rating Summary (Bloomin · WooCommerce): the product's average rating, its
 * stars and one bar per star level, filled when they come into view.
 */
import { useEffect, useRef, useState } from 'react';
import { wooVars, type WooStyle } from './shared';
import { t } from './store';
import type { ProductData } from './types';
import { whenInView } from '../inview';
import './RatingSummary.css';

interface Props extends WooStyle {
  product?: ProductData | null;
  showBars?: boolean;
  linkReviews?: boolean;
  starColor?: string;
  barColor?: string;
  hideEmpty?: boolean;
  demo?: boolean;
}

export const Stars = ({ value }: { value: number }) => (
  <span className="rs-stars" style={{ '--rs-fill': `${Math.max(0, Math.min(5, value)) * 20}%` } as React.CSSProperties} aria-hidden="true">
    <span>★★★★★</span>
    <span className="rs-stars-on">★★★★★</span>
  </span>
);

export default function RatingSummary(p: Props) {
  const ref = useRef<HTMLDivElement>(null);
  const [seen, setSeen] = useState(false);
  useEffect(() => (ref.current ? whenInView(ref.current, () => setSeen(true)) : undefined), []);
  const pr = p.product;
  if (!pr || (!pr.reviews && (p.hideEmpty ?? true) && !p.demo)) return null;
  const total = pr.stars.reduce((s, n) => s + n, 0) || 1;
  const count = t(pr.reviews === 1 ? 'review' : 'reviews', undefined, { count: pr.reviews });
  return (
    <div ref={ref} className="w rs" style={wooVars(p, { '--rs-star': p.starColor, '--rs-bar': p.barColor })} data-seen={seen || undefined}>
      <div className="rs-head">
        <strong className="rs-avg" data-rbb-part="average">
          {pr.rating.toFixed(1)}
        </strong>
        <div>
          <Stars value={pr.rating} />
          <span className="w-sr">
            {pr.rating.toFixed(1)} {t('outOf')}
          </span>
          {p.linkReviews ?? true ? (
            <a className="rs-count" href="#reviews">
              {count}
            </a>
          ) : (
            <span className="rs-count">{count}</span>
          )}
        </div>
      </div>
      {(p.showBars ?? true) && (
        <ul className="rs-bars">
          {pr.stars.map((n, i) => (
            <li key={i} style={{ '--rs-w': n / total, '--i': i } as React.CSSProperties}>
              <span className="rs-level">{5 - i} ★</span>
              <span className="rs-track" data-rbb-part="bar">
                <span />
              </span>
              <span className="rs-n">{n}</span>
            </li>
          ))}
        </ul>
      )}
    </div>
  );
}
