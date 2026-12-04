/**
 * Quick View (Bloomin · WooCommerce): a button for product cards that opens
 * the product in a window (pictures, price, description, options) and adds
 * it to the cart without leaving the page.
 */
import { useEffect, useMemo, useRef, useState } from 'react';
import { Icon, Price, Qty, Spinner, wooVars, type WooStyle } from './shared';
import { addToCart, fetchProduct, t, type Product } from './store';
import type { ProductData } from './types';
import './VariationSwatches.css';
import './QuickView.css';

interface Props extends WooStyle {
  product?: ProductData | null;
  label?: string;
  style?: 'button' | 'icon';
  addLabel?: string;
  detailsLabel?: string;
  overlayColor?: string;
  demo?: boolean;
}

const norm = (s: string) => String(s || '').trim().toLowerCase();

function Dialog({ id, p, onClose }: { id: number; p: Props; onClose: () => void }) {
  const [product, setProduct] = useState<Product | null>(null);
  const [error, setError] = useState('');
  const [img, setImg] = useState(0);
  const [qty, setQty] = useState(1);
  const [chosen, setChosen] = useState<Record<string, string>>({});
  const [state, setState] = useState<'idle' | 'busy' | 'done'>('idle');
  const close = useRef<HTMLButtonElement>(null);

  useEffect(() => {
    fetchProduct(id).then(setProduct, e => setError((e as Error).message));
    const html = document.documentElement;
    const before = html.style.overflow;
    html.style.overflow = 'hidden';
    const onKey = (e: KeyboardEvent) => e.key === 'Escape' && onClose();
    document.addEventListener('keydown', onKey);
    close.current?.focus({ preventScroll: true });
    return () => {
      html.style.overflow = before;
      document.removeEventListener('keydown', onKey);
    };
  }, [id, onClose]);

  // Variation matching the chosen options (Store API: attribute name + term slug or name).
  const variation = useMemo(() => {
    if (!product || !product.attributes.length) return null;
    if (product.attributes.some(a => !chosen[a.name])) return null;
    return (
      product.variations.find(v =>
        v.attributes.every(va => {
          const attr = product.attributes.find(a => norm(a.name) === norm(va.name) || norm(a.taxonomy) === norm(va.name));
          if (!attr || !va.value) return true;
          const pick = chosen[attr.name];
          const term = attr.terms.find(x => x.slug === pick);
          return norm(va.value) === norm(pick) || norm(va.value) === norm(term?.name || '');
        })
      ) || null
    );
  }, [product, chosen]);

  const add = async (e: React.MouseEvent<HTMLButtonElement>) => {
    if (!product) return;
    const source = e.currentTarget;
    setState('busy');
    setError('');
    try {
      if (product.attributes.length) {
        if (!variation && product.variations.length) throw new Error(t('options'));
        const attrs = product.attributes.map(a => ({ attribute: a.name, value: a.terms.find(x => x.slug === chosen[a.name])?.name || chosen[a.name] }));
        await addToCart(variation ? variation.id : product.id, qty, attrs, { name: product.name, image: product.image, source });
      } else {
        await addToCart(product.id, qty, undefined, { name: product.name, image: product.image, source });
      }
      setState('done');
      window.setTimeout(() => setState('idle'), 2000);
    } catch (err) {
      setError((err as Error).message);
      setState('idle');
    }
  };

  const canAdd = product && product.purchasable && product.inStock && (!product.attributes.length || product.attributes.every(a => chosen[a.name]));
  return (
    <div className="w qv-layer" style={wooVars(p, { '--qv-overlay': p.overlayColor })}>
      <div className="qv-scrim" onClick={onClose} aria-hidden="true" />
      <div className="qv-dialog" role="dialog" aria-modal="true" aria-label={product?.name || t('quickView')} data-rbb-part="dialog">
        <button ref={close} type="button" className="w-icon-btn qv-close" aria-label={t('close')} onClick={onClose}>
          <Icon name="close" />
        </button>
        {!product ? (
          <div className="qv-loading">{error ? <p>{error}</p> : <Spinner />}</div>
        ) : (
          <>
            <div className="qv-media">
              <div className="qv-main">{product.images[img] && <img key={img} src={product.images[img]} alt="" />}</div>
              {product.images.length > 1 && (
                <div className="qv-thumbs">
                  {product.images.slice(0, 6).map((src, i) => (
                    <button key={i} type="button" aria-current={i === img} onClick={() => setImg(i)} aria-label={`${i + 1} / ${product.images.length}`}>
                      <img src={src} alt="" />
                    </button>
                  ))}
                </div>
              )}
            </div>
            <div className="qv-info">
              <h2 className="qv-name" data-rbb-part="name">
                {product.name}
              </h2>
              <Price html={product.price} className="w-price qv-price" />
              {product.short && <div className="qv-desc" dangerouslySetInnerHTML={{ __html: product.short }} />}
              {product.attributes.map(a => (
                <fieldset key={a.name} className="qv-attr">
                  <legend>
                    {a.name}
                    {chosen[a.name] && <span>{a.terms.find(x => x.slug === chosen[a.name])?.name}</span>}
                  </legend>
                  <div className="rbb-sw" data-kind="buttons">
                    {a.terms.map(term => (
                      <button key={term.slug} type="button" className="rbb-sw-item" role="radio" aria-checked={chosen[a.name] === term.slug} onClick={() => setChosen(c => ({ ...c, [a.name]: c[a.name] === term.slug ? '' : term.slug }))}>
                        {term.name}
                      </button>
                    ))}
                  </div>
                </fieldset>
              ))}
              <div className="qv-buy">
                <Qty value={qty} min={product.min} max={product.max} onChange={setQty} />
                <button type="button" className="w-btn" disabled={!canAdd || state === 'busy'} onClick={add} data-rbb-part="button">
                  {state === 'busy' ? <Spinner /> : <Icon name={state === 'done' ? 'check' : 'bag'} />}
                  <span className="w-cap">{!product.inStock ? t('outOfStock') : state === 'done' ? t('added') : t('add', p.addLabel)}</span>
                </button>
              </div>
              {error && (
                <p className="qv-error" role="alert">
                  {error}
                </p>
              )}
              <a className="qv-more" href={product.link}>
                {t('viewProduct', p.detailsLabel)}
                <Icon name="arrow" />
              </a>
            </div>
          </>
        )}
      </div>
    </div>
  );
}

export default function QuickView(p: Props) {
  const [open, setOpen] = useState(false);
  const btn = useRef<HTMLButtonElement>(null);
  if (!p.product) return null;
  const label = t('quickView', p.label);
  const icon = p.style === 'icon';
  return (
    <>
      <button
        ref={btn}
        type="button"
        className={`w qv-btn ${icon ? 'w-icon-btn' : 'w-btn w-btn--ghost'}`}
        style={wooVars(p)}
        aria-label={icon ? label : undefined}
        aria-haspopup="dialog"
        onClick={() => setOpen(true)}
        data-rbb-part="button"
      >
        <Icon name="eye" />
        {!icon && <span className="w-cap">{label}</span>}
      </button>
      {open && (
        <Dialog
          id={p.product.id || 103}
          p={p}
          onClose={() => {
            setOpen(false);
            btn.current?.focus({ preventScroll: true });
          }}
        />
      )}
    </>
  );
}
