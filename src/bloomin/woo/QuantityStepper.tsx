/**
 * Quantity Stepper (Bloomin · WooCommerce): turns WooCommerce's quantity
 * fields (product pages, cart page) into − / + steppers. Placed once, in a
 * template; the cart can update by itself when a quantity changes.
 */
import { useEffect, useState } from 'react';
import { Qty, wooVars, type WooStyle } from './shared';
import { inBuilder } from './store';
import { inPreview } from './shared';
import './QuantityStepper.css';

interface Props extends WooStyle {
  autoUpdate?: boolean;
  shape?: 'pill' | 'square';
  height?: number;
  demo?: boolean;
}

const SVG = {
  minus: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14"/></svg>',
  plus: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>'
};

function enhance(input: HTMLInputElement, vars: Record<string, string>, autoUpdate: boolean) {
  if (input.dataset.rbbQty || input.type === 'hidden') return;
  const box = input.closest('.quantity') as HTMLElement | null;
  if (!box) return;
  input.dataset.rbbQty = '1';
  box.classList.add('rbb-qs');
  Object.entries(vars).forEach(([k, v]) => box.style.setProperty(k, v));
  const make = (dir: -1 | 1) => {
    const b = document.createElement('button');
    b.type = 'button';
    b.className = `rbb-qs-btn rbb-qs-${dir < 0 ? 'minus' : 'plus'}`;
    b.setAttribute('aria-label', dir < 0 ? 'Decrease quantity' : 'Increase quantity');
    b.innerHTML = dir < 0 ? SVG.minus : SVG.plus;
    b.addEventListener('click', () => {
      const step = parseFloat(input.step) || 1;
      const min = input.min === '' ? 0 : parseFloat(input.min);
      const max = input.max === '' ? Infinity : parseFloat(input.max);
      const cur = parseFloat(input.value) || 0;
      const next = Math.min(max, Math.max(min, cur + dir * step));
      if (next === cur) return;
      input.value = String(next);
      input.dispatchEvent(new Event('input', { bubbles: true }));
      input.dispatchEvent(new Event('change', { bubbles: true }));
      const $ = (window as unknown as { jQuery?: (el: unknown) => { trigger: (e: string) => void } }).jQuery;
      $?.(input).trigger('change');
      if (autoUpdate) scheduleUpdate(input);
    });
    return b;
  };
  input.before(make(-1));
  input.after(make(1));
  if (autoUpdate) input.addEventListener('change', () => scheduleUpdate(input));
}

let timer = 0;
/** Cart page: presses "Update cart" a moment after the last change. */
function scheduleUpdate(input: HTMLInputElement) {
  const form = input.closest('form.woocommerce-cart-form');
  if (!form) return;
  clearTimeout(timer);
  timer = window.setTimeout(() => {
    const btn = form.querySelector<HTMLButtonElement>('button[name="update_cart"]');
    if (btn) {
      btn.disabled = false;
      btn.click();
    }
  }, 700);
}

export default function QuantityStepper(p: Props) {
  const [demo, setDemo] = useState(2);
  const style = wooVars(p, { '--qs-h': p.height ? `${p.height}px` : undefined, '--qs-radius': p.shape === 'square' ? 'var(--w-radius)' : '999px' }) as Record<string, string>;

  useEffect(() => {
    const vars: Record<string, string> = {};
    Object.entries(style).forEach(([k, v]) => (vars[k] = String(v)));
    const scan = () => document.querySelectorAll<HTMLInputElement>('.quantity input.qty, .quantity input[type="number"]').forEach(i => enhance(i, vars, p.autoUpdate ?? true));
    scan();
    // The cart page and variation forms are re-rendered by WooCommerce.
    let queued = false;
    const mo = new MutationObserver(() => {
      if (queued) return;
      queued = true;
      requestAnimationFrame(() => {
        queued = false;
        scan();
      });
    });
    mo.observe(document.body, { childList: true, subtree: true });
    return () => mo.disconnect();
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [JSON.stringify(style), p.autoUpdate]);

  if (!(inBuilder() || inPreview())) return null;
  return (
    <div className="w qs-demo" style={style} data-shape={p.shape || 'pill'}>
      <Qty value={demo} onChange={setDemo} />
    </div>
  );
}
