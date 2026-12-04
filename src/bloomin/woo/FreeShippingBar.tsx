/**
 * Free Shipping Bar (Bloomin · WooCommerce): how much is left to spend for
 * free delivery, with a bar that fills as the cart grows. The amount comes
 * from WooCommerce's "Free shipping" method, or is set on the element.
 */
import { Icon, wooVars, type WooStyle } from './shared';
import { money, t, useCart, type Currency } from './store';
import './FreeShippingBar.css';

interface ProgressProps {
  amount: number;
  threshold: number;
  currency: Currency;
  left?: string;
  done?: string;
  icon?: boolean;
}

export function FreeShippingProgress({ amount, threshold, currency, left, done, icon = true }: ProgressProps) {
  const ratio = threshold > 0 ? Math.min(1, Math.max(0, amount / threshold)) : 1;
  const reached = ratio >= 1;
  const rest = money(Math.max(0, threshold - amount), currency);
  const text = reached ? t('freeDone', done) : t('freeLeft', left, { amount: '\u0000' });
  const [before, after] = text.split('\u0000');
  return (
    <div className="fsb-progress" data-done={reached || undefined}>
      <p className="fsb-text" aria-live="polite" data-rbb-part="text">
        {icon && <Icon name={reached ? 'check' : 'truck'} />}
        <span>
          {before}
          {after !== undefined && <strong>{rest}</strong>}
          {after}
        </span>
      </p>
      <div className="fsb-track" role="progressbar" aria-valuemin={0} aria-valuemax={100} aria-valuenow={Math.round(ratio * 100)} data-rbb-part="bar">
        <span style={{ transform: `scaleX(${ratio})` }} />
      </div>
    </div>
  );
}

interface Props extends WooStyle {
  threshold?: number;
  freeLeft?: string;
  freeDone?: string;
  icon?: boolean;
  hideEmpty?: boolean;
  barColor?: string;
  trackColor?: string;
  height?: number;
  demo?: boolean;
}

export default function FreeShippingBar(p: Props) {
  const cart = useCart();
  if (!cart || !p.threshold) return null;
  if (p.hideEmpty && !cart.items.length && !p.demo) return null;
  return (
    <div className="w fsb" style={wooVars(p, { '--fsb-bar': p.barColor, '--fsb-track': p.trackColor, '--fsb-h': p.height ? `${p.height}px` : undefined })}>
      <FreeShippingProgress amount={cart.subtotal - cart.discount} threshold={p.threshold} currency={cart.currency} left={p.freeLeft} done={p.freeDone} icon={p.icon ?? true} />
    </div>
  );
}
