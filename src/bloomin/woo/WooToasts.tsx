/**
 * Woo Toasts (Bloomin · WooCommerce): WooCommerce's notices ("added to your
 * cart", coupon applied, errors) become small cards that slide in at a
 * corner of the screen and leave by themselves. Errors stay until closed.
 * Placed once, in a template.
 */
import { useCallback, useEffect, useRef, useState } from 'react';
import { Icon, inPreview, wooVars, type WooStyle } from './shared';
import { bus, hasSideCart, hookWoo, inBuilder, openCart, t, woo, type Added } from './store';
import './WooToasts.css';

interface Props extends WooStyle {
  position?: 'top-right' | 'top-center' | 'bottom-right' | 'bottom-center' | 'bottom-left';
  duration?: number;
  pageNotices?: boolean;
  addedNotice?: boolean;
  addedText?: string;
  successColor?: string;
  errorColor?: string;
  demo?: boolean;
}

interface Toast {
  id: number;
  kind: 'success' | 'info' | 'error';
  html?: string;
  text?: string;
  image?: string;
  action?: boolean;
}

let seq = 0;

/** Notices WooCommerce printed in the page (outside the checkout form, which shows its own). */
function collect(): Toast[] {
  const out: Toast[] = [];
  document.querySelectorAll<HTMLElement>('.woocommerce-notices-wrapper > .woocommerce-message, .woocommerce-notices-wrapper > .woocommerce-info, .woocommerce-notices-wrapper > .woocommerce-error, .woocommerce-notices-wrapper > [role="alert"]').forEach(n => {
    if (n.closest('form.checkout') || n.dataset.rbbToast) return;
    n.dataset.rbbToast = '1';
    const kind = n.classList.contains('woocommerce-error') ? 'error' : n.classList.contains('woocommerce-info') ? 'info' : 'success';
    const items = n.tagName === 'UL' ? Array.from(n.querySelectorAll('li')) : [n];
    for (const item of items) {
      const clone = item.cloneNode(true) as HTMLElement;
      clone.querySelectorAll('script').forEach(s => s.remove());
      out.push({ id: ++seq, kind, html: clone.innerHTML.trim() });
    }
    n.classList.add('rbb-toasted');
  });
  return out;
}

export default function WooToasts(p: Props) {
  const inline = inBuilder() || inPreview();
  const [toasts, setToasts] = useState<Toast[]>(() =>
    inline
      ? [
          { id: ++seq, kind: 'success', text: t('addedToCart', p.addedText, { name: 'Stoneware mug' }), action: true },
          { id: ++seq, kind: 'error', text: 'Please enter a valid postcode.' }
        ]
      : []
  );
  const timers = useRef(new Map<number, number>());
  const dismiss = useCallback((id: number) => setToasts(list => list.filter(x => x.id !== id)), []);

  const push = useCallback(
    (list: Toast[]) => {
      if (!list.length) return;
      setToasts(cur => [...cur, ...list].slice(-4));
      for (const toast of list) {
        if (toast.kind === 'error' || inline) continue;
        timers.current.set(toast.id, window.setTimeout(() => dismiss(toast.id), Math.max(1.5, p.duration ?? 5) * 1000));
      }
    },
    [p.duration, dismiss, inline]
  );

  useEffect(() => {
    if (inline) return;
    if (p.pageNotices ?? true) {
      push(collect());
      // Notices added later (cart page updates).
      const mo = new MutationObserver(() => push(collect()));
      mo.observe(document.body, { childList: true, subtree: true });
      const map = timers.current;
      return () => {
        mo.disconnect();
        map.forEach(clearTimeout);
      };
    }
  }, [inline, p.pageNotices, push]);

  useEffect(() => {
    if (inline || !(p.addedNotice ?? true)) return;
    hookWoo();
    const onAdded = (e: Event) => {
      const d = (e as CustomEvent<Added>).detail;
      // A side cart that opened on the add already says it.
      window.setTimeout(() => {
        if (document.querySelector('.sc[data-open]:not([data-inline])')) return;
        push([{ id: ++seq, kind: 'success', text: t('addedToCart', p.addedText, { name: d.name || '' }).replace(/^\s+/, ''), image: d.image, action: true }]);
      }, 80);
    };
    bus.addEventListener('added', onAdded);
    return () => bus.removeEventListener('added', onAdded);
  }, [inline, p.addedNotice, p.addedText, push]);

  return (
    <div
      className="w wt"
      style={wooVars(p, { '--wt-success': p.successColor, '--wt-error': p.errorColor })}
      data-pos={p.position || 'bottom-right'}
      data-inline={inline || undefined}
      role="region"
      aria-label="Notifications"
    >
      {toasts.map(toast => (
        <div key={toast.id} className="wt-toast" data-kind={toast.kind} role={toast.kind === 'error' ? 'alert' : 'status'} data-rbb-part="toast">
          {toast.image ? <img className="wt-img" src={toast.image} alt="" /> : <span className="wt-icon">{toast.kind === 'error' ? '!' : toast.kind === 'info' ? 'i' : <Icon name="check" />}</span>}
          <div className="wt-body">
            {toast.html ? <div className="wt-text" dangerouslySetInnerHTML={{ __html: toast.html }} /> : <div className="wt-text">{toast.text}</div>}
            {toast.action && (
              <a
                className="wt-action"
                href={woo()?.cart || '#'}
                onClick={e => {
                  if (hasSideCart()) {
                    e.preventDefault();
                    openCart();
                    dismiss(toast.id);
                  }
                }}
              >
                {t('viewCart')}
              </a>
            )}
          </div>
          <button type="button" className="w-icon-btn wt-close" aria-label={t('close')} onClick={() => dismiss(toast.id)}>
            <Icon name="close" />
          </button>
          {toast.kind !== 'error' && !inline && <span className="wt-timer" style={{ animationDuration: `${Math.max(1.5, p.duration ?? 5)}s` }} />}
        </div>
      ))}
    </div>
  );
}
