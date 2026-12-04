/**
 * Recently Viewed (Bloomin · WooCommerce): the products the visitor looked
 * at last (kept in their browser). On a product page it records that
 * product and lists the others.
 */
import { useEffect } from 'react';
import { ProductCard, useProducts } from './Cards';
import { wooVars, type WooStyle } from './shared';
import { readList, t, useList, VIEWED, writeList } from './store';

interface Props extends WooStyle {
  current?: number;
  title?: string;
  showTitle?: boolean;
  max?: number;
  columns?: number;
  gap?: number;
  ratio?: number;
  showButton?: boolean;
  demo?: boolean;
}

export default function RecentlyViewed(p: Props) {
  const viewed = useList(VIEWED);
  useEffect(() => {
    if (!p.current) return;
    writeList(VIEWED, [p.current, ...readList(VIEWED).filter(x => x !== p.current)].slice(0, 24));
  }, [p.current]);

  const others = viewed.filter(x => x !== p.current).slice(0, Math.max(1, p.max ?? 4));
  const ids = others.length ? others : p.demo ? [100, 101, 102, 103].slice(0, p.max ?? 4) : [];
  const products = useProducts(ids);
  if (!ids.length || !products?.length) return null;
  return (
    <section className="w rv" style={wooVars(p, { '--w-cols': p.columns ?? 4, '--w-gap': p.gap !== undefined ? `${p.gap}px` : undefined, '--w-ratio': p.ratio ?? undefined })}>
      {(p.showTitle ?? true) && (
        <h2 className="w-title" data-rbb-part="title">
          {t('recent', p.title)}
        </h2>
      )}
      <div className="w-grid">
        {products.map(prod => (
          <ProductCard key={prod.id} product={prod} showButton={p.showButton ?? false} />
        ))}
      </div>
    </section>
  );
}
