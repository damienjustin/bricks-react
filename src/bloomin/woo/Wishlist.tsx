/**
 * Wishlist (Bloomin · WooCommerce): the products saved with the Wishlist
 * Button, as cards with their price and an add-to-cart button.
 */
import { ProductCard, useProducts } from './Cards';
import { Spinner, wooVars, type WooStyle } from './shared';
import { readList, t, useList, WISHLIST, writeList } from './store';

interface Props extends WooStyle {
  title?: string;
  showTitle?: boolean;
  emptyText?: string;
  shopLabel?: string;
  columns?: number;
  gap?: number;
  ratio?: number;
  addLabel?: string;
  demo?: boolean;
}

export default function Wishlist(p: Props) {
  const saved = useList(WISHLIST);
  const ids = saved.length ? saved : p.demo ? [101, 102, 103] : [];
  const products = useProducts(ids);
  const style = wooVars(p, { '--w-cols': p.columns ?? 4, '--w-gap': p.gap !== undefined ? `${p.gap}px` : undefined, '--w-ratio': p.ratio ?? undefined });
  return (
    <section className="w wl" style={style}>
      {(p.showTitle ?? true) && (
        <h2 className="w-title" data-rbb-part="title">
          {t('wishlist', p.title)}
        </h2>
      )}
      {!ids.length ? (
        <p className="w-empty">
          {t('wishlistEmpty', p.emptyText)}{' '}
          {window.rbbConfig?.woo?.shop && <a href={window.rbbConfig.woo.shop}>{t('continue', p.shopLabel)}</a>}
        </p>
      ) : !products ? (
        <Spinner />
      ) : (
        <div className="w-grid">
          {products.map(prod => (
            <ProductCard key={prod.id} product={prod} addLabel={p.addLabel} onRemove={() => writeList(WISHLIST, readList(WISHLIST).filter(x => x !== prod.id))} />
          ))}
        </div>
      )}
    </section>
  );
}
