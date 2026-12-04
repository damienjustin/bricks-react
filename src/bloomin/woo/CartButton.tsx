/**
 * Cart Button (Bloomin · WooCommerce): cart icon with the number of items,
 * which bumps when a product is added. Opens the Side Cart when the page has
 * one, the cart page otherwise. Added products can fly into it.
 */
import { useEffect, useRef, useState } from 'react';
import { Icon, wooVars, type WooStyle } from './shared';
import { bus, hasSideCart, money, openCart, t, useCart, woo, type Added } from './store';
import './CartButton.css';

interface Props extends WooStyle {
  icon?: 'bag' | 'cart' | 'basket';
  label?: string;
  showCount?: boolean;
  hideZero?: boolean;
  showTotal?: boolean;
  action?: 'auto' | 'page';
  fly?: boolean;
  size?: number;
  badgeColor?: string;
  badgeText?: string;
  demo?: boolean;
}

/** A copy of the product picture travels from the clicked button to the cart icon. */
function flyTo(target: Element, from: Element, image: string) {
  if (!image || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  const a = from.getBoundingClientRect();
  const b = target.getBoundingClientRect();
  if (!a.width || !b.width) return;
  const img = document.createElement('img');
  img.src = image;
  img.alt = '';
  img.className = 'cb-fly';
  const size = 72;
  Object.assign(img.style, { left: `${a.left + a.width / 2 - size / 2}px`, top: `${a.top + a.height / 2 - size / 2}px`, width: `${size}px`, height: `${size}px` });
  document.body.appendChild(img);
  const dx = b.left + b.width / 2 - (a.left + a.width / 2);
  const dy = b.top + b.height / 2 - (a.top + a.height / 2);
  img
    .animate(
      [
        { transform: 'translate(0,0) scale(1)', opacity: 1 },
        { transform: `translate(${dx * 0.5}px, ${dy * 0.5 - 80}px) scale(.7)`, opacity: 1, offset: 0.55 },
        { transform: `translate(${dx}px, ${dy}px) scale(.15)`, opacity: 0.2 }
      ],
      { duration: 800, easing: 'cubic-bezier(.5,0,.3,1)' }
    )
    .finished.finally(() => img.remove());
}

export default function CartButton(p: Props) {
  const cart = useCart();
  const ref = useRef<HTMLAnchorElement>(null);
  const [bump, setBump] = useState(0);
  const count = cart?.count ?? 0;
  const last = useRef(count);

  useEffect(() => {
    if (count > last.current) setBump(b => b + 1);
    last.current = count;
  }, [count]);

  useEffect(() => {
    if (!(p.fly ?? true)) return;
    const onAdded = (e: Event) => {
      const d = (e as CustomEvent<Added>).detail;
      const el = ref.current;
      if (el && d.source && el.offsetParent !== null) flyTo(el, d.source, d.image);
    };
    bus.addEventListener('added', onAdded);
    return () => bus.removeEventListener('added', onAdded);
  }, [p.fly]);

  const label = p.label || t('viewCart');
  const showBadge = (p.showCount ?? true) && (count > 0 || !(p.hideZero ?? false));
  return (
    <a
      ref={ref}
      className="w cb"
      href={woo()?.cart || '#'}
      style={wooVars(p, { '--cb-size': p.size ? `${p.size}px` : undefined, '--cb-badge': p.badgeColor, '--cb-badge-fg': p.badgeText })}
      onClick={e => {
        if ((p.action ?? 'auto') === 'auto' && hasSideCart()) {
          e.preventDefault();
          openCart();
        }
      }}
      aria-label={`${label} (${count})`}
    >
      <span className="cb-icon" data-rbb-part="icon">
        <Icon name={p.icon || 'bag'} />
        {showBadge && (
          <span key={bump} className="cb-badge" data-bump={bump > 0 || undefined} data-rbb-part="badge" aria-hidden="true">
            {count}
          </span>
        )}
      </span>
      {p.label && <span className="cb-label">{p.label}</span>}
      {p.showTotal && cart && <span className="cb-total w-price">{money(cart.subtotal - cart.discount, cart.currency)}</span>}
    </a>
  );
}
