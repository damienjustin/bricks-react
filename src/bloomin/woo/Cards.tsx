/** Product cards of the Wishlist and Recently Viewed elements. */
import { useEffect, useState } from 'react';
import { Icon, Price, Spinner } from './shared';
import { addToCart, fetchProducts, t, type Product } from './store';

export function useProducts(ids: number[]): Product[] | null {
  const [list, setList] = useState<Product[] | null>(null);
  const key = ids.join(',');
  useEffect(() => {
    let live = true;
    fetchProducts(ids)
      .then(l => live && setList(l))
      .catch(() => live && setList([]));
    return () => {
      live = false;
    };
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [key]);
  return list;
}

interface CardProps {
  product: Product;
  onRemove?: () => void;
  removeLabel?: string;
  addLabel?: string;
  showButton?: boolean;
}

export function ProductCard({ product, onRemove, removeLabel, addLabel, showButton = true }: CardProps) {
  const [busy, setBusy] = useState(false);
  const [done, setDone] = useState(false);
  const simple = product.type === 'simple' && product.purchasable && product.inStock;
  return (
    <article className="w-card" data-rbb-part="card">
      {onRemove && (
        <button type="button" className="w-icon-btn w-card-remove" aria-label={`${removeLabel || t('wishlistRemove')}: ${product.name}`} onClick={onRemove}>
          <Icon name="close" />
        </button>
      )}
      <a className="w-card-img" href={product.link} tabIndex={-1} aria-hidden="true">
        {product.image && <img src={product.image} alt="" loading="lazy" />}
      </a>
      <a className="w-card-name" href={product.link} data-rbb-part="name">
        {product.name}
      </a>
      <Price html={product.price} />
      {showButton &&
        (simple ? (
          <button
            type="button"
            className="w-btn"
            data-rbb-part="button"
            disabled={busy}
            onClick={async e => {
              const source = e.currentTarget;
              setBusy(true);
              try {
                await addToCart(product.id, 1, undefined, { name: product.name, image: product.image, source });
                setDone(true);
                window.setTimeout(() => setDone(false), 2000);
              } finally {
                setBusy(false);
              }
            }}
          >
            {busy ? <Spinner /> : <Icon name={done ? 'check' : 'bag'} />}
            <span className="w-cap">{done ? t('added') : t('add', addLabel)}</span>
          </button>
        ) : (
          <a className="w-btn w-btn--ghost" href={product.link} data-rbb-part="button">
            <span className="w-cap">{product.inStock ? t('options') : t('outOfStock')}</span>
          </a>
        ))}
    </article>
  );
}
