/**
 * Checkout (Bloomin · WooCommerce): WooCommerce's own checkout form (so every
 * payment gateway, field and extension keeps working), laid out in two
 * columns with the order summary at the side, and split into steps:
 * details, shipping, payment. Each step checks its required fields before
 * moving on. Nothing is moved that WooCommerce re-renders itself, apart from
 * the summary table, which it replaces wherever it sits.
 */
import { useEffect, useRef } from 'react';
import { serverRoot, jq } from './server';
import { t } from './store';
import { wooVars, type WooStyle } from './shared';
import './Checkout.css';

interface Props extends WooStyle {
  mode?: 'steps' | 'onepage';
  stepDetails?: string;
  stepShipping?: string;
  stepPayment?: string;
  nextLabel?: string;
  backLabel?: string;
  summaryTitle?: string;
  stickySummary?: boolean;
  fieldBackground?: string;
  summaryBackground?: string;
  fieldHeight?: number;
  demo?: boolean;
}

const el = <K extends keyof HTMLElementTagNameMap>(tag: K, cls: string, attrs: Record<string, string> = {}) => {
  const n = document.createElement(tag);
  n.className = cls;
  Object.entries(attrs).forEach(([k, v]) => n.setAttribute(k, v));
  return n;
};

const ARROW = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-5-5 5 5-5 5"/></svg>';
const BACK = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5m5 5-5-5 5-5"/></svg>';
const visible = (n: Element) => (n as HTMLElement).offsetParent !== null || (n as HTMLElement).getClientRects().length > 0;

function enhance(root: HTMLElement, p: Props) {
  const form = root.querySelector<HTMLFormElement>('form.checkout');
  if (!form || form.dataset.rbbCo) return () => {};
  form.dataset.rbbCo = '1';
  form.classList.add('rbb-co-form');
  const cleanups: (() => void)[] = [];

  // Summary at the side: heading and review table (WooCommerce replaces the table in place).
  const aside = el('aside', 'rbb-co-summary', { 'data-rbb-part': 'summary' });
  const toggle = el('button', 'rbb-co-toggle', { type: 'button', 'aria-expanded': 'false' });
  const body = el('div', 'rbb-co-summary-body');
  const heading = form.querySelector('#order_review_heading');
  const title = el('h3', 'rbb-co-summary-title');
  title.textContent = t('summary', p.summaryTitle);
  if (heading) heading.classList.add('rbb-co-hidden');
  const table = form.querySelector('.woocommerce-checkout-review-order-table');
  aside.append(toggle, body);
  body.append(title);
  if (table) body.append(table);
  form.append(aside);
  const total = () => aside.querySelector('.order-total .amount, .order-total td')?.textContent?.trim() || '';
  const paintToggle = () => {
    const open = toggle.getAttribute('aria-expanded') === 'true';
    toggle.innerHTML = `<span>${open ? t('hideSummary') : t('showSummary')}</span><strong>${total()}</strong>`;
  };
  toggle.addEventListener('click', () => {
    toggle.setAttribute('aria-expanded', String(toggle.getAttribute('aria-expanded') !== 'true'));
    paintToggle();
  });
  paintToggle();
  const $ = jq();
  if ($) {
    const onUpdated = () => paintToggle();
    $(document.body).on('updated_checkout', onUpdated);
    cleanups.push(() => $(document.body).off('updated_checkout', onUpdated));
  }

  if ((p.mode ?? 'steps') !== 'steps') {
    form.dataset.mode = 'onepage';
    return () => cleanups.forEach(c => c());
  }

  // Steps.
  const details = form.querySelector<HTMLElement>('#customer_details .col-1') || form.querySelector<HTMLElement>('#customer_details');
  const extra = form.querySelector<HTMLElement>('#customer_details .col-2');
  const review = form.querySelector<HTMLElement>('#order_review');
  if (!details || !review) return () => cleanups.forEach(c => c());
  const hasShipping = Boolean(extra?.querySelector('#ship-to-different-address, .woocommerce-shipping-fields__field-wrapper, .shipping_address'));
  const groups: HTMLElement[][] = hasShipping && extra ? [[details], [extra], [review]] : [[details, ...(extra ? [extra] : [])], [review]];
  const labels = hasShipping ? [t('stepDetails', p.stepDetails), t('stepShipping', p.stepShipping), t('stepPayment', p.stepPayment)] : [t('stepDetails', p.stepDetails), t('stepPayment', p.stepPayment)];
  form.dataset.mode = 'steps';

  const nav = el('ol', 'rbb-co-steps', { 'data-rbb-part': 'steps' });
  const buttons: HTMLButtonElement[] = labels.map((label, i) => {
    const li = el('li', 'rbb-co-step');
    const b = el('button', '', { type: 'button' });
    b.innerHTML = `<span class="rbb-co-num">${i + 1}</span><span>${label}</span>`;
    b.addEventListener('click', () => go(i));
    li.append(b);
    nav.append(li);
    return b;
  });
  form.prepend(nav);
  const alert = el('p', 'rbb-co-alert', { role: 'alert', hidden: '' });
  nav.after(alert);

  // Next / back under each step.
  const bars = groups.map((group, i) => {
    const bar = el('div', 'rbb-co-nav');
    if (i > 0) {
      const back = el('button', 'rbb-co-back', { type: 'button' });
      back.innerHTML = `${BACK}<span>${t('back', p.backLabel)}</span>`;
      back.addEventListener('click', () => go(i - 1));
      bar.append(back);
    }
    if (i < groups.length - 1) {
      const next = el('button', 'rbb-co-next', { type: 'button', 'data-rbb-part': 'button' });
      next.innerHTML = `<span>${t('next', p.nextLabel)}: ${labels[i + 1]}</span>${ARROW}`;
      next.addEventListener('click', () => {
        if (check(i)) go(i + 1);
      });
      bar.append(next);
    }
    group[group.length - 1].after(bar);
    return bar;
  });

  let step = 0;
  function show(i: number) {
    step = i;
    groups.forEach((g, n) => {
      g.forEach(x => x.classList.toggle('rbb-co-off', n !== i));
      bars[n].classList.toggle('rbb-co-off', n !== i);
    });
    buttons.forEach((b, n) => {
      b.parentElement!.dataset.state = n < i ? 'done' : n === i ? 'current' : 'todo';
      if (n === i) b.setAttribute('aria-current', 'step');
      else b.removeAttribute('aria-current');
    });
    form!.dataset.step = String(i + 1);
  }

  function go(i: number) {
    if (i > step) {
      for (let n = step; n < i; n++) if (!check(n)) return;
    }
    alert.hidden = true;
    show(i);
    if (i === groups.length - 1) jq()?.(document.body).trigger('update_checkout');
    const top = form!.getBoundingClientRect().top + window.scrollY - 100;
    if (window.scrollY > top) window.scrollTo({ top, behavior: 'smooth' });
    window.setTimeout(() => groups[i][0].querySelector<HTMLElement>('input:not([type="hidden"]), select, textarea')?.focus({ preventScroll: true }), 350);
  }

  /** Required fields of a step: empty ones (and invalid emails) are marked like WooCommerce does. */
  function check(i: number) {
    const rows = groups[i].flatMap(g => Array.from(g.querySelectorAll<HTMLElement>('.form-row.validate-required, .form-row.validate-email')));
    const bad: HTMLElement[] = [];
    for (const row of rows) {
      if (!visible(row)) continue;
      const field = row.querySelector<HTMLInputElement | HTMLSelectElement | HTMLTextAreaElement>('input:not([type="hidden"]), select, textarea');
      if (!field || field.disabled) continue;
      $?.(field).trigger('validate');
      const empty = field instanceof HTMLInputElement && field.type === 'checkbox' ? !field.checked : !String(field.value || '').trim();
      const wrongEmail = row.classList.contains('validate-email') && field.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(field.value);
      const required = row.classList.contains('validate-required');
      if ((required && empty) || wrongEmail) {
        bad.push(row);
        row.classList.add('woocommerce-invalid', 'woocommerce-invalid-required-field');
        row.classList.remove('woocommerce-validated');
      }
    }
    if (!bad.length) {
      alert.hidden = true;
      return true;
    }
    if (step !== i) show(i);
    alert.textContent = t('required');
    alert.hidden = false;
    bad[0].querySelector<HTMLElement>('input, select, textarea')?.focus();
    bad[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
    return false;
  }

  // An error after "Place order": back to the step of the first field concerned.
  if ($) {
    const onError = () => {
      window.setTimeout(() => {
        const ids = Array.from(form.querySelectorAll('.woocommerce-NoticeGroup li[data-id], .woocommerce-error li[data-id]')).map(li => li.getAttribute('data-id'));
        const first = ids.map(id => (id ? form.querySelector(`#${CSS.escape(id)}`) : null)).find(Boolean) || form.querySelector('.woocommerce-invalid');
        const target = first ? groups.findIndex(g => g.some(c => c.contains(first))) : -1;
        if (target >= 0 && target !== step) show(target);
      }, 50);
    };
    $(document.body).on('checkout_error', onError);
    cleanups.push(() => $(document.body).off('checkout_error', onError));
  }

  show(0);
  return () => cleanups.forEach(c => c());
}

export default function Checkout(p: Props) {
  const ref = useRef<HTMLSpanElement>(null);
  const key = JSON.stringify([p.mode, p.stepDetails, p.stepShipping, p.stepPayment, p.nextLabel, p.backLabel, p.summaryTitle]);

  useEffect(() => {
    const server = serverRoot(ref.current);
    const root = server?.querySelector<HTMLElement>('.rbb-co');
    if (!root) return;
    Object.entries(
      wooVars(p, {
        '--co-field': p.fieldBackground,
        '--co-summary': p.summaryBackground,
        '--co-h': p.fieldHeight ? `${p.fieldHeight}px` : undefined
      }) as Record<string, string>
    ).forEach(([k, v]) => root.style.setProperty(k, String(v)));
    return enhance(root, p);
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [key, p.accent, p.accentText, p.background, p.color, p.border, p.radius, p.fieldBackground, p.summaryBackground, p.fieldHeight, p.stickySummary]);

  return <span ref={ref} hidden />;
}
