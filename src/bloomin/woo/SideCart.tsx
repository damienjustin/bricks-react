/**
 * Side Cart (Bloomin · WooCommerce): the cart in a panel that slides in from
 * the side. Quantities, removal, coupon and free-shipping progress update
 * live through WooCommerce's Store API. Opens from the Cart Button, from any
 * link to #cart, and (optionally) as soon as a product is added.
 */
import { useEffect, useRef, useState } from 'react';
import { FreeShippingProgress } from './FreeShippingBar';
import { Icon, Qty, Spinner, inPreview, wooVars, type WooStyle } from './shared';
import { applyCoupon, bus, inBuilder, money, registerSideCart, removeCoupon, removeItem, t, updateItem, useCart, woo } from './store';
import './SideCart.css';

interface Props extends WooStyle {
  title?: string;
  emptyText?: string;
  continueLabel?: string;
  continueLink?: { url?: string } | string;
  checkoutLabel?: string;
  viewCartLabel?: string;
  showViewCart?: boolean;
  side?: 'right' | 'left';
  width?: number;
  openOnAdd?: boolean;
  freeShipping?: boolean;
  threshold?: number;
  freeLeft?: string;
  freeDone?: string;
  coupon?: boolean;
  note?: boolean;
  noteText?: string;
  overlayColor?: string;
  demo?: boolean;
}

const url = (l: Props['continueLink']) => (typeof l === 'string' ? l : l?.url) || '';

export default function SideCart(p: Props) {
  const cart = useCart();
  const inline = inBuilder() || inPreview();
  const [open, setOpen] = useState(false);
  const [busy, setBusy] = useState<string | null>(null);
  const [error, setError] = useState('');
  const [code, setCode] = useState('');
  const [couponOpen, setCouponOpen] = useState(false);
  const close = useRef<HTMLButtonElement>(null);
  const back = useRef<Element | null>(null);
  const shown = open || inline;

  useEffect(() => registerSideCart(), []);

  useEffect(() => {
    const onOpen = () => {
      back.current = document.activeElement;
      setOpen(true);
    };
    const onAdded = () => {
      if (p.openOnAdd ?? true) onOpen();
    };
    // Links to #cart (menus, buttons) open the panel.
    const onClick = (e: MouseEvent) => {
      const a = (e.target as Element | null)?.closest?.('a[href="#cart"], a[href="#rbb-cart"], .rbb-open-cart');
      if (!a) return;
      e.preventDefault();
      onOpen();
    };
    bus.addEventListener('open', onOpen);
    bus.addEventListener('added', onAdded);
    document.addEventListener('click', onClick);
    return () => {
      bus.removeEventListener('open', onOpen);
      bus.removeEventListener('added', onAdded);
      document.removeEventListener('click', onClick);
    };
  }, [p.openOnAdd]);

  useEffect(() => {
    if (!open || inline) return;
    const html = document.documentElement;
    const before = html.style.overflow;
    html.style.overflow = 'hidden';
    const onKey = (e: KeyboardEvent) => e.key === 'Escape' && setOpen(false);
    document.addEventListener('keydown', onKey);
    const timer = window.setTimeout(() => close.current?.focus({ preventScroll: true }), 80);
    return () => {
      html.style.overflow = before;
      document.removeEventListener('keydown', onKey);
      clearTimeout(timer);
      (back.current as HTMLElement | null)?.focus?.({ preventScroll: true });
    };
  }, [open, inline]);

  const run = async (key: string, job: () => Promise<unknown>) => {
    setBusy(key);
    setError('');
    try {
      await job();
    } catch (e) {
      setError((e as Error).message || t('error'));
    } finally {
      setBusy(null);
    }
  };

  const c = woo();
  const items = cart?.items || [];
  const cur = cart?.currency;
  const threshold = p.threshold || c?.freeShipping || 0;

  return (
    <div
      className="w sc"
      style={wooVars(p, { '--sc-w': `${p.width ?? 420}px`, '--sc-overlay': p.overlayColor })}
      data-side={p.side || 'right'}
      data-open={shown || undefined}
      data-inline={inline || undefined}
    >
      {!inline && <div className="sc-scrim" aria-hidden="true" onClick={() => setOpen(false)} />}
      <aside className="sc-panel" role={inline ? undefined : 'dialog'} aria-modal={inline ? undefined : true} aria-label={t('cartTitle', p.title)} aria-hidden={!shown} inert={!shown} data-rbb-part="panel">
        <header className="sc-head">
          <h2 className="sc-title" data-rbb-part="title">
            {t('cartTitle', p.title)}
            {cart && cart.count > 0 && <span className="sc-count">{cart.count}</span>}
          </h2>
          <button ref={close} type="button" className="w-icon-btn" aria-label={t('close')} onClick={() => setOpen(false)}>
            <Icon name="close" />
          </button>
        </header>

        {(p.freeShipping ?? true) && threshold > 0 && cart && items.length > 0 && (
          <div className="sc-free">
            <FreeShippingProgress amount={cart.subtotal - cart.discount} threshold={threshold} currency={cart.currency} left={p.freeLeft} done={p.freeDone} />
          </div>
        )}

        {!cart ? (
          <div className="sc-loading">
            <Spinner />
          </div>
        ) : items.length === 0 ? (
          <div className="sc-empty">
            <Icon name="bag" className="w-icon sc-empty-icon" />
            <p>{t('cartEmpty', p.emptyText)}</p>
            <a className="w-btn" href={url(p.continueLink) || c?.shop || '#'} data-rbb-part="button" onClick={() => setOpen(false)}>
              <span className="w-cap">{t('continue', p.continueLabel)}</span>
            </a>
          </div>
        ) : (
          <ul className="sc-items">
            {items.map(it => (
              <li key={it.key} className="sc-item" data-busy={busy === it.key || undefined} data-rbb-part="item">
                <a className="sc-img" href={it.link} tabIndex={-1}>
                  {it.image && <img src={it.image} alt="" loading="lazy" />}
                </a>
                <div className="sc-info">
                  <a className="sc-name" href={it.link} data-rbb-part="name">
                    {it.name}
                  </a>
                  {it.meta && <span className="sc-meta">{it.meta}</span>}
                  <div className="sc-row">
                    <Qty value={it.quantity} min={Math.max(1, it.min)} max={it.max} step={it.step} disabled={!it.editable || busy !== null} onChange={n => run(it.key, () => updateItem(it.key, n))} />
                    <span className="sc-line w-price" data-rbb-part="price">
                      {cur && money(it.line, cur)}
                    </span>
                  </div>
                </div>
                <button type="button" className="w-icon-btn sc-remove" aria-label={`${t('remove')}: ${it.name}`} disabled={busy !== null} onClick={() => run(it.key, () => removeItem(it.key))}>
                  {busy === it.key ? <Spinner /> : <Icon name="trash" />}
                </button>
              </li>
            ))}
          </ul>
        )}

        {cart && items.length > 0 && (
          <footer className="sc-foot">
            {error && (
              <p className="sc-error" role="alert">
                {error}
              </p>
            )}
            {(p.coupon ?? true) && (
              <div className="sc-coupon">
                {cart.coupons.map(code => (
                  <button key={code} type="button" className="sc-chip" onClick={() => run('coupon', () => removeCoupon(code))} aria-label={`${t('remove')}: ${code}`}>
                    <Icon name="tag" />
                    {code}
                    <Icon name="close" />
                  </button>
                ))}
                {couponOpen ? (
                  <form
                    className="sc-coupon-form"
                    onSubmit={e => {
                      e.preventDefault();
                      if (code.trim()) void run('coupon', () => applyCoupon(code.trim()).then(() => setCode('')));
                    }}
                  >
                    <input type="text" value={code} onChange={e => setCode(e.target.value)} placeholder={t('couponPlace')} aria-label={t('couponPlace')} autoFocus />
                    <button type="submit" className="w-btn w-btn--ghost" disabled={busy === 'coupon'}>
                      {busy === 'coupon' ? <Spinner /> : <span className="w-cap">{t('apply')}</span>}
                    </button>
                  </form>
                ) : (
                  <button type="button" className="sc-link" onClick={() => setCouponOpen(true)}>
                    <Icon name="tag" />
                    {t('couponPlace')}
                  </button>
                )}
              </div>
            )}
            {cart.discount > 0 && (
              <div className="sc-total sc-total--discount">
                <span>{t('discount')}</span>
                <span>-{money(cart.discount, cart.currency)}</span>
              </div>
            )}
            <div className="sc-total" data-rbb-part="total">
              <span>{t('subtotal')}</span>
              <strong>{money(cart.subtotal - cart.discount, cart.currency)}</strong>
            </div>
            {(p.note ?? true) && <p className="sc-note">{t('shippingNote', p.noteText)}</p>}
            <a className="w-btn w-btn--block" href={c?.checkout || '#'} data-rbb-part="button">
              <span className="w-cap">{t('checkout', p.checkoutLabel)}</span>
              <Icon name="arrow" />
            </a>
            {(p.showViewCart ?? true) && (
              <a className="sc-link sc-view" href={c?.cart || '#'}>
                {t('viewCart', p.viewCartLabel)}
              </a>
            )}
          </footer>
        )}
      </aside>
    </div>
  );
}
