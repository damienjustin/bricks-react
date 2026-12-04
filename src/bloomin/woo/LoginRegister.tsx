/**
 * Login Register (Bloomin · WooCommerce): login and account creation in one
 * card, with tabs and a show-password button. The forms are WooCommerce's
 * own (rendered in PHP, posted to its handler), so errors, redirects and
 * extensions (captcha, privacy text) work as usual.
 */
import { useEffect, useRef } from 'react';
import { serverRoot } from './server';
import { wooVars, type WooStyle } from './shared';
import './LoginRegister.css';

interface Props extends WooStyle {
  fieldBackground?: string;
  cardBackground?: string;
  demo?: boolean;
}

/** Tabs and password buttons of every login card inside root. */
export function enhanceLogin(root: HTMLElement) {
  root.querySelectorAll<HTMLElement>('.rbb-lr').forEach(card => {
    if (card.dataset.rbbLr) return;
    card.dataset.rbbLr = '1';
    const tabs = Array.from(card.querySelectorAll<HTMLButtonElement>('.rbb-lr-tabs [data-tab]'));
    const ind = card.querySelector<HTMLElement>('.rbb-lr-ind');
    const select = (name: string, focus = false) => {
      card.dataset.tab = name;
      tabs.forEach(b => {
        const on = b.dataset.tab === name;
        b.setAttribute('aria-selected', String(on));
        b.tabIndex = on ? 0 : -1;
        if (on && ind) {
          ind.style.width = `${b.offsetWidth}px`;
          ind.style.transform = `translateX(${b.offsetLeft}px)`;
        }
      });
      card.querySelectorAll<HTMLElement>('.rbb-lr-panel').forEach(panel => {
        panel.hidden = panel.dataset.panel !== name;
      });
      if (focus) card.querySelector<HTMLElement>(`.rbb-lr-panel[data-panel="${name}"] input:not([type="hidden"])`)?.focus();
    };
    tabs.forEach((b, i) => {
      b.addEventListener('click', () => select(b.dataset.tab!, true));
      b.addEventListener('keydown', e => {
        if (e.key !== 'ArrowRight' && e.key !== 'ArrowLeft') return;
        const next = tabs[(i + (e.key === 'ArrowRight' ? 1 : -1) + tabs.length) % tabs.length];
        next.focus();
        select(next.dataset.tab!);
      });
    });
    if (tabs.length) {
      select(card.dataset.tab || 'login');
      if (ind) requestAnimationFrame(() => card.classList.add('rbb-lr--ready'));
      new ResizeObserver(() => select(card.dataset.tab || 'login')).observe(card);
    }
    card.querySelectorAll<HTMLButtonElement>('.rbb-pw-toggle').forEach(btn => {
      const input = btn.parentElement?.querySelector('input');
      if (!input) return;
      btn.hidden = false;
      btn.addEventListener('click', () => {
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        btn.setAttribute('aria-label', (show ? btn.dataset.hide : btn.dataset.show) || '');
        btn.dataset.on = show ? '1' : '';
      });
    });
  });
}

export function applyVars(target: HTMLElement | null, p: Props) {
  if (!target) return;
  Object.entries(wooVars(p, { '--lr-field': p.fieldBackground, '--lr-card': p.cardBackground }) as Record<string, string>).forEach(([k, v]) => target.style.setProperty(k, String(v)));
}

export default function LoginRegister(p: Props) {
  const ref = useRef<HTMLSpanElement>(null);
  useEffect(() => {
    const root = serverRoot(ref.current);
    if (!root) return;
    applyVars(root.querySelector('.rbb-lr'), p);
    enhanceLogin(root);
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [p.accent, p.accentText, p.background, p.color, p.border, p.radius, p.fieldBackground, p.cardBackground]);
  return <span ref={ref} hidden />;
}
