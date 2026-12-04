/**
 * Pieces shared by the Bloomin WooCommerce elements: icons, quantity
 * stepper, price, and the CSS variables every element paints with.
 */
import type { CSSProperties, ReactNode } from 'react';
import { t } from './store';
import './shared.css';

export interface WooStyle {
  accent?: string;
  accentText?: string;
  background?: string;
  color?: string;
  muted?: string;
  border?: string;
  radius?: number;
}

/** --w-* variables: colors left empty follow the page (currentColor). */
export function wooVars(p: WooStyle, extra: Record<string, string | number | undefined> = {}): CSSProperties {
  const vars: Record<string, string | number> = {};
  if (p.accent) vars['--w-accent'] = p.accent;
  if (p.accentText) vars['--w-accent-fg'] = p.accentText;
  if (p.background) vars['--w-bg'] = p.background;
  if (p.color) vars['--w-fg'] = p.color;
  if (p.muted) vars['--w-muted'] = p.muted;
  if (p.border) vars['--w-border'] = p.border;
  if (p.radius !== undefined) vars['--w-radius'] = `${p.radius}px`;
  for (const [k, v] of Object.entries(extra)) if (v !== undefined && v !== '') vars[k] = v;
  return vars as CSSProperties;
}

const PATHS: Record<string, ReactNode> = {
  bag: <path d="M5 8h14l-1 12H6L5 8Zm4 0V7a3 3 0 0 1 6 0v1" />,
  cart: (
    <>
      <path d="M3 4h2l2.4 11h10.2L20 7H6.2" />
      <circle cx="9" cy="19.5" r="1.3" />
      <circle cx="17" cy="19.5" r="1.3" />
    </>
  ),
  basket: <path d="M3 10h18l-2 10H5L3 10Zm4 0 4-6m6 6-4-6M9 14v3m6-3v3" />,
  heart: <path d="M12 20s-7-4.4-9-9a5 5 0 0 1 9-3 5 5 0 0 1 9 3c-2 4.6-9 9-9 9Z" />,
  close: <path d="M6 6l12 12M18 6 6 18" />,
  plus: <path d="M12 5v14M5 12h14" />,
  minus: <path d="M5 12h14" />,
  trash: <path d="M5 7h14M10 7V5h4v2m-7 0 1 12h8l1-12" />,
  eye: (
    <>
      <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z" />
      <circle cx="12" cy="12" r="3" />
    </>
  ),
  user: (
    <>
      <circle cx="12" cy="8" r="4" />
      <path d="M4 21a8 8 0 0 1 16 0" />
    </>
  ),
  check: <path d="M5 12.5 10 17 19 7" />,
  truck: <path d="M3 6h11v10H3zM14 10h4l3 3v3h-7M7 19a2 2 0 1 0 0-.1M17 19a2 2 0 1 0 0-.1" />,
  arrow: <path d="M5 12h14m-5-5 5 5-5 5" />,
  chevron: <path d="m6 9 6 6 6-6" />,
  tag: <path d="M3 12V4h8l10 10-8 8L3 12Zm5-4.5a1 1 0 1 0 0 .1" />
};

export const Icon = ({ name, className = 'w-icon' }: { name: string; className?: string }) => (
  <svg className={className} viewBox="0 0 24 24" aria-hidden="true" focusable="false">
    {PATHS[name] || PATHS.bag}
  </svg>
);

/** Price HTML as WooCommerce writes it (sale prices with <del>/<ins>). */
export const Price = ({ html, className = 'w-price' }: { html: string; className?: string }) => (
  <span className={className} data-rbb-part="price" dangerouslySetInnerHTML={{ __html: html }} />
);

export const Spinner = () => <span className="w-spin" aria-hidden="true" />;

interface QtyProps {
  value: number;
  min?: number;
  max?: number;
  step?: number;
  disabled?: boolean;
  onChange: (n: number) => void;
}

/** − value + */
export function Qty({ value, min = 1, max = 9999, step = 1, disabled, onChange }: QtyProps) {
  const set = (n: number) => onChange(Math.min(max, Math.max(min, n)));
  return (
    <span className="w-qty" data-rbb-part="quantity">
      <button type="button" onClick={() => set(value - step)} disabled={disabled || value - step < min} aria-label={t('decrease')}>
        <Icon name="minus" />
      </button>
      <input
        type="number"
        inputMode="numeric"
        value={value}
        min={min}
        max={max}
        step={step}
        disabled={disabled}
        aria-label={t('quantity')}
        onChange={e => {
          const n = parseInt(e.target.value, 10);
          if (Number.isFinite(n)) set(n);
        }}
      />
      <button type="button" onClick={() => set(value + step)} disabled={disabled || value + step > max} aria-label={t('increase')}>
        <Icon name="plus" />
      </button>
    </span>
  );
}

/** Whether the page is the dashboard's preview (demo content when nothing is on the page). */
export const inPreview = () => document.documentElement.classList.contains('rbb-preview');
