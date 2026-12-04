/**
 * Wishlist Button (Bloomin · WooCommerce): a heart that saves the product in
 * the visitor's wishlist (kept in their browser). The Wishlist element lists
 * the saved products.
 */
import { Icon, wooVars, type WooStyle } from './shared';
import { t, useList, WISHLIST, writeList, readList } from './store';
import type { ProductData } from './types';
import './WishlistButton.css';

interface Props extends WooStyle {
  product?: ProductData | null;
  label?: string;
  savedLabel?: string;
  showLabel?: boolean;
  size?: number;
  activeColor?: string;
  demo?: boolean;
}

export default function WishlistButton(p: Props) {
  const ids = useList(WISHLIST);
  const product = p.product;
  if (!product) return null;
  const id = product.id || 1;
  const saved = ids.includes(id);
  const label = saved ? t('wishlistRemove', p.savedLabel) : t('wishlistAdd', p.label);
  return (
    <button
      type="button"
      className="w wb"
      style={wooVars(p, { '--wb-size': p.size ? `${p.size}px` : undefined, '--wb-active': p.activeColor })}
      aria-pressed={saved}
      aria-label={p.showLabel ? undefined : label}
      data-rbb-part="button"
      onClick={() => {
        const list = readList(WISHLIST);
        writeList(WISHLIST, saved ? list.filter(x => x !== id) : [id, ...list.filter(x => x !== id)].slice(0, 100));
      }}
    >
      <span className="wb-heart" key={String(saved)} data-saved={saved || undefined}>
        <Icon name="heart" />
      </span>
      {p.showLabel && <span className="wb-label">{label}</span>}
    </button>
  );
}
