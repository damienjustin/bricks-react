/**
 * Add To Cart Button (Bloomin · WooCommerce): adds the product without
 * leaving the page, then shows a check. Variable products and products that
 * cannot be bought from here link to their page instead.
 */
import { useState } from 'react';
import { Icon, Qty, Spinner, wooVars, type WooStyle } from './shared';
import { addToCart, DEMO_IMAGES, t } from './store';
import type { ProductData } from './types';
import './AddToCartButton.css';

interface Props extends WooStyle {
  product?: ProductData | null;
  quantity?: number;
  showQuantity?: boolean;
  label?: string;
  addedLabel?: string;
  optionsLabel?: string;
  icon?: boolean;
  fullWidth?: boolean;
  demo?: boolean;
}

export default function AddToCartButton(p: Props) {
  const product = p.product;
  const [qty, setQty] = useState(Math.max(1, p.quantity ?? 1));
  const [state, setState] = useState<'idle' | 'busy' | 'done' | 'error'>('idle');
  const [error, setError] = useState('');
  if (!product) return null;

  const style = wooVars(p);
  const direct = product.simple && product.purchasable && product.inStock;
  if (!direct) {
    return (
      <span className="w atc" style={style} data-full={p.fullWidth || undefined}>
        <a className="w-btn" href={product.link} data-rbb-part="button">
          <span className="w-cap">{product.inStock ? t('options', p.optionsLabel) : t('outOfStock')}</span>
        </a>
      </span>
    );
  }

  const add = async (e: React.MouseEvent<HTMLButtonElement>) => {
    if (state === 'busy') return;
    const source = e.currentTarget;
    setState('busy');
    setError('');
    try {
      await addToCart(product.id, qty, undefined, { name: product.name, image: product.image || DEMO_IMAGES[2], source });
      setState('done');
      window.setTimeout(() => setState('idle'), 2200);
    } catch (err) {
      setError((err as Error).message);
      setState('error');
    }
  };

  return (
    <span className="w atc" style={style} data-full={p.fullWidth || undefined}>
      {p.showQuantity && <Qty value={qty} onChange={setQty} />}
      <button type="button" className="w-btn atc-btn" data-state={state} onClick={add} aria-live="polite" data-rbb-part="button">
        <span className="atc-face atc-idle">
          {(p.icon ?? true) && <Icon name="bag" />}
          <span className="w-cap">{t('add', p.label)}</span>
        </span>
        <span className="atc-face atc-busy" aria-hidden={state !== 'busy'}>
          <Spinner />
        </span>
        <span className="atc-face atc-done" aria-hidden={state !== 'done'}>
          <Icon name="check" />
          <span className="w-cap">{t('added', p.addedLabel)}</span>
        </span>
      </button>
      {error && (
        <span className="atc-error" role="alert">
          {error}
        </span>
      )}
    </span>
  );
}
