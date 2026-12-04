/**
 * Account Dashboard (Bloomin · WooCommerce): the whole My account page.
 * Signed out: login and registration. Signed in: a menu of the account pages
 * (sidebar, tabs or cards), the visitor's name and picture, an overview with
 * shortcuts and recent orders, and WooCommerce's own pages (orders,
 * addresses, details, downloads, payment methods) restyled.
 */
import { useEffect, useRef } from 'react';
import { applyVars, enhanceLogin } from './LoginRegister';
import { serverRoot } from './server';
import { wooVars, type WooStyle } from './shared';
import './LoginRegister.css';
import './AccountDashboard.css';

interface Props extends WooStyle {
  navBackground?: string;
  fieldBackground?: string;
  cardBackground?: string;
  demo?: boolean;
}

export default function AccountDashboard(p: Props) {
  const ref = useRef<HTMLSpanElement>(null);
  useEffect(() => {
    const root = serverRoot(ref.current);
    if (!root) return;
    const acc = root.querySelector<HTMLElement>('.rbb-acc');
    if (acc) Object.entries(wooVars(p, { '--acc-nav': p.navBackground, '--acc-field': p.fieldBackground, '--acc-card': p.cardBackground }) as Record<string, string>).forEach(([k, v]) => acc.style.setProperty(k, String(v)));
    applyVars(root.querySelector('.rbb-lr'), p);
    enhanceLogin(root);
    // Tabs menu on a phone: the current page scrolled into view.
    root.querySelector<HTMLElement>('.rbb-acc-nav [aria-current="page"]')?.scrollIntoView({ block: 'nearest', inline: 'center' });
    window.scrollTo({ top: window.scrollY });
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [p.accent, p.accentText, p.background, p.color, p.border, p.radius, p.navBackground, p.fieldBackground, p.cardBackground]);
  return <span ref={ref} hidden />;
}
