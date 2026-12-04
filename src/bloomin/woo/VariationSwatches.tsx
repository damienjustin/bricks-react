/**
 * Variation Swatches (Bloomin · WooCommerce): the drop-downs of variable
 * products become color dots and buttons. WooCommerce's own select stays in
 * the form (hidden) and keeps driving price, stock and picture changes.
 */
import { useEffect } from 'react';
import { inPreview, wooVars, type WooStyle } from './shared';
import { inBuilder } from './store';
import './VariationSwatches.css';

interface Props extends WooStyle {
  type?: 'auto' | 'buttons' | 'colors';
  colors?: string[];
  shape?: 'round' | 'square';
  size?: number;
  showSelected?: boolean;
  demo?: boolean;
}

/** Common color names (English, French, German, Italian) the shop may use as option names. */
const NAMED: Record<string, string> = {
  black: '#111111', noir: '#111111', noire: '#111111', schwarz: '#111111', nero: '#111111',
  white: '#ffffff', blanc: '#ffffff', blanche: '#ffffff', weiss: '#ffffff', weiß: '#ffffff', bianco: '#ffffff',
  grey: '#9a9a9a', gray: '#9a9a9a', gris: '#9a9a9a', grau: '#9a9a9a', grigio: '#9a9a9a',
  red: '#d93025', rouge: '#d93025', rot: '#d93025', rosso: '#d93025',
  blue: '#2f6fde', bleu: '#2f6fde', blau: '#2f6fde', blu: '#2f6fde', navy: '#1f2a52', marine: '#1f2a52',
  green: '#3f8f5b', vert: '#3f8f5b', verte: '#3f8f5b', grün: '#3f8f5b', verde: '#3f8f5b', sage: '#9caf88', olive: '#7a7a3a',
  yellow: '#f2c94c', jaune: '#f2c94c', gelb: '#f2c94c', giallo: '#f2c94c',
  orange: '#f2994a', arancione: '#f2994a',
  pink: '#f4a7b9', rose: '#f4a7b9', rosa: '#f4a7b9',
  purple: '#8e5bd6', violet: '#8e5bd6', lila: '#8e5bd6', viola: '#8e5bd6',
  brown: '#8a5a3c', marron: '#8a5a3c', braun: '#8a5a3c', marrone: '#8a5a3c',
  beige: '#e3d5b8', cream: '#f3ead8', crème: '#f3ead8', creme: '#f3ead8', sand: '#d9c7a7', sable: '#d9c7a7',
  gold: '#c9a54a', or: '#c9a54a', silver: '#c0c0c0', argent: '#c0c0c0'
};

function colorMap(lines: string[] = []) {
  const map: Record<string, string> = {};
  for (const line of lines) {
    const [name, value] = String(line).split('|').map(s => s.trim());
    if (name && value) map[name.toLowerCase()] = value;
  }
  return map;
}

const colorOf = (label: string, map: Record<string, string>) => {
  const key = label.trim().toLowerCase();
  return map[key] || NAMED[key] || (/^#([0-9a-f]{3}){1,2}$/i.test(key) ? key : '');
};

function build(select: HTMLSelectElement, p: Props, map: Record<string, string>, vars: Record<string, string>) {
  if (select.dataset.rbbSw) return;
  select.dataset.rbbSw = '1';
  const options = () => Array.from(select.options).filter(o => o.value !== '');
  const labels = options().map(o => o.text);
  const asColors = p.type === 'colors' || ((p.type ?? 'auto') === 'auto' && labels.length > 0 && labels.every(l => colorOf(l, map)));

  const wrap = document.createElement('div');
  wrap.className = 'rbb-sw';
  wrap.dataset.kind = asColors ? 'colors' : 'buttons';
  wrap.dataset.shape = p.shape || 'round';
  wrap.setAttribute('role', 'radiogroup');
  const label = select.closest('tr')?.querySelector('th label, .label label');
  if (label?.textContent) wrap.setAttribute('aria-label', label.textContent.trim());
  Object.entries(vars).forEach(([k, v]) => wrap.style.setProperty(k, v));

  let current: HTMLSpanElement | null = null;
  if ((p.showSelected ?? true) && label) {
    current = document.createElement('span');
    current.className = 'rbb-sw-current';
    label.after(current);
  }

  const render = () => {
    wrap.textContent = '';
    for (const o of options()) {
      const b = document.createElement('button');
      b.type = 'button';
      b.className = 'rbb-sw-item';
      b.setAttribute('role', 'radio');
      b.setAttribute('aria-checked', String(o.value === select.value));
      b.setAttribute('aria-label', o.text);
      b.title = o.text;
      if (o.disabled) b.dataset.off = '1';
      if (asColors) {
        b.style.setProperty('--sw-color', colorOf(o.text, map) || '#ddd');
        b.innerHTML = '<span class="rbb-sw-dot"></span>';
      } else {
        b.textContent = o.text;
      }
      b.addEventListener('click', () => {
        select.value = select.value === o.value ? '' : o.value;
        select.dispatchEvent(new Event('change', { bubbles: true }));
        const $ = (window as unknown as { jQuery?: (el: unknown) => { trigger: (e: string) => void } }).jQuery;
        $?.(select).trigger('change');
        render();
      });
      wrap.appendChild(b);
    }
    if (current) current.textContent = select.selectedIndex > 0 ? select.options[select.selectedIndex].text : '';
  };

  select.classList.add('rbb-sw-select');
  select.setAttribute('tabindex', '-1');
  select.setAttribute('aria-hidden', 'true');
  select.after(wrap);
  render();

  // WooCommerce rebuilds the options (available combinations) and resets the form.
  new MutationObserver(render).observe(select, { childList: true, subtree: true, attributes: true });
  select.addEventListener('change', render);
  const $ = (window as unknown as { jQuery?: (el: unknown) => { on: (e: string, fn: () => void) => void } }).jQuery;
  $?.(select).on('change', render);
  const form = select.closest('form');
  if (form && $) $(form).on('reset_data woocommerce_update_variation_values', () => requestAnimationFrame(render));
}

const DEMO = [
  { label: 'Color', kind: 'colors', items: [['Black', '#111'], ['White', '#fff'], ['Sage', '#9caf88'], ['Clay', '#c0624a']] },
  { label: 'Size', kind: 'buttons', items: [['S'], ['M'], ['L'], ['XL']] }
];

export default function VariationSwatches(p: Props) {
  const style = wooVars(p, { '--sw-size': p.size ? `${p.size}px` : undefined }) as Record<string, string>;
  const key = JSON.stringify([style, p.type, p.colors, p.shape, p.showSelected]);

  useEffect(() => {
    const vars: Record<string, string> = {};
    Object.entries(style).forEach(([k, v]) => (vars[k] = String(v)));
    const map = colorMap(p.colors);
    const scan = () => document.querySelectorAll<HTMLSelectElement>('form.variations_form .variations select').forEach(s => build(s, p, map, vars));
    scan();
    const mo = new MutationObserver(() => requestAnimationFrame(scan));
    mo.observe(document.body, { childList: true, subtree: true });
    return () => mo.disconnect();
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [key]);

  if (!(inBuilder() || inPreview()) || document.querySelector('form.variations_form')) return null;
  return (
    <div className="w sw-demo" style={style}>
      {DEMO.map((row, r) => (
        <div key={r} className="sw-demo-row">
          <span className="sw-demo-label">
            {row.label}: <span className="rbb-sw-current">{row.items[0][0]}</span>
          </span>
          <div className="rbb-sw" data-kind={row.kind} data-shape={p.shape || 'round'}>
            {row.items.map(([name, color], i) => (
              <button key={name} type="button" className="rbb-sw-item" aria-checked={i === 0} role="radio" style={color ? ({ '--sw-color': color } as React.CSSProperties) : undefined} data-off={r === 1 && i === 3 ? '1' : undefined}>
                {color ? <span className="rbb-sw-dot" /> : name}
              </button>
            ))}
          </div>
        </div>
      ))}
    </div>
  );
}
