/**
 * Sticky Add To Cart (Bloomin · WooCommerce): once the product's own
 * add-to-cart button has scrolled out of view, a bar with the picture, name,
 * price and a button stays at the bottom (or top) of the screen. Simple
 * products and chosen variations go straight to the cart; otherwise the
 * button brings the visitor back to the options.
 */
import { useEffect, useState } from 'react';
import { Icon, Price, Spinner, inPreview, wooVars, type WooStyle } from './shared';
import { addToCart, DEMO_IMAGES, inBuilder, t } from './store';
import type { ProductData } from './types';
import './StickyAddToCart.css';

interface Props extends WooStyle {
  product?: ProductData | null;
  position?: 'bottom' | 'top';
  label?: string;
  optionsLabel?: string;
  showImage?: boolean;
  showPrice?: boolean;
  hideOnDesktop?: boolean;
  demo?: boolean;
}

export default function StickyAddToCart(p: Props) {
  const product = p.product;
  const inline = inBuilder() || inPreview();
  const [shown, setShown] = useState(false);
  const [busy, setBusy] = useState(false);

  useEffect(() => {
    if (inline) return;
    const target = document.querySelector('form.cart .single_add_to_cart_button, form.cart');
    if (!target) {
      setShown(true);
      return;
    }
    const io = new IntersectionObserver(([e]) => setShown(!e.isIntersecting && e.boundingClientRect.top < 0));
    io.observe(target);
    return () => io.disconnect();
  }, [inline]);

  if (!product) return null;

  const form = () => document.querySelector<HTMLFormElement>('form.cart');
  const act = async (e: React.MouseEvent<HTMLButtonElement>) => {
    const f = form();
    const qty = Math.max(1, parseInt(f?.querySelector<HTMLInputElement>('input.qty')?.value || '1', 10) || 1);
    const variation = parseInt(f?.querySelector<HTMLInputElement>('input[name="variation_id"]')?.value || '0', 10);
    const source = e.currentTarget;
    if (product.simple && product.purchasable && product.inStock) {
      setBusy(true);
      await addToCart(product.id, qty, undefined, { name: product.name, image: product.image || DEMO_IMAGES[0], source }).catch(() => f?.requestSubmit());
      setBusy(false);
      return;
    }
    if (variation > 0 && f) {
      const attrs = Array.from(f.querySelectorAll<HTMLSelectElement>('.variations select')).map(s => ({ attribute: s.getAttribute('data-attribute_name') || s.name, value: s.value }));
      setBusy(true);
      await addToCart(variation, qty, attrs, { name: product.name, image: product.image, source }).catch(() => f.querySelector<HTMLButtonElement>('.single_add_to_cart_button')?.click());
      setBusy(false);
      return;
    }
    // Options still to choose: back to them.
    const target = f || document.querySelector('.product');
    target?.scrollIntoView({ behavior: 'smooth', block: 'center' });
    window.setTimeout(() => f?.querySelector<HTMLElement>('.variations select, .rbb-sw-item, input.qty')?.focus({ preventScroll: true }), 600);
  };

  const ready = product.simple || Boolean(form()?.querySelector<HTMLInputElement>('input[name="variation_id"]')?.value && form()!.querySelector<HTMLInputElement>('input[name="variation_id"]')!.value !== '0');
  return (
    <div className="w sat" style={wooVars(p)} data-pos={p.position || 'bottom'} data-shown={shown || inline || undefined} data-inline={inline || undefined} data-desktop={p.hideOnDesktop ? 'hide' : undefined} aria-hidden={!(shown || inline)} inert={!(shown || inline)}>
      <div className="sat-bar" data-rbb-part="bar">
        {(p.showImage ?? true) && <img className="sat-img" src={product.image || DEMO_IMAGES[0]} alt="" />}
        <div className="sat-info">
          <span className="sat-name" data-rbb-part="name">
            {product.name}
          </span>
          {(p.showPrice ?? true) && <Price html={product.price} />}
        </div>
        <button type="button" className="w-btn sat-btn" onClick={act} disabled={busy || !product.inStock} data-rbb-part="button">
          {busy ? <Spinner /> : <Icon name="bag" />}
          <span className="w-cap">{product.inStock ? (ready ? t('add', p.label) : t('options', p.optionsLabel)) : t('outOfStock')}</span>
        </button>
      </div>
    </div>
  );
}
