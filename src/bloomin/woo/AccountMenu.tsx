/**
 * Account Menu (Bloomin · WooCommerce): for the header. Signed out, a link
 * to log in; signed in, the visitor's picture (or initial) opening a small
 * menu of their account pages.
 */
import { useEffect, useId, useLayoutEffect, useRef, useState } from 'react';
import { Icon, wooVars, type WooStyle } from './shared';
import { t } from './store';
import './AccountMenu.css';

interface Account {
  loggedIn: boolean;
  name?: string;
  avatar?: string;
  login: string;
  register?: boolean;
  items?: { key: string; label: string; link: string }[];
}

interface Props extends WooStyle {
  account?: Account;
  loginLabel?: string;
  showName?: boolean;
  showAvatar?: boolean;
  greeting?: string;
  align?: 'right' | 'left';
  openOn?: 'click' | 'hover';
  demo?: boolean;
}

export default function AccountMenu(p: Props) {
  const acc = p.account;
  const [open, setOpen] = useState(false);
  const [broken, setBroken] = useState(false);
  const id = useId();
  const box = useRef<HTMLDivElement>(null);
  const btn = useRef<HTMLButtonElement>(null);
  const timer = useRef(0);
  const [align, setAlign] = useState(p.align || 'right');

  // The chosen side, unless the menu would leave the screen there.
  useLayoutEffect(() => {
    const want = p.align || 'right';
    const panel = box.current?.querySelector<HTMLElement>('.am-panel');
    if (!open || !box.current || !panel) return setAlign(want);
    const r = box.current.getBoundingClientRect();
    const w = panel.offsetWidth;
    if (want === 'right' && r.right - w < 8 && r.left + w <= window.innerWidth - 8) setAlign('left');
    else if (want === 'left' && r.left + w > window.innerWidth - 8 && r.right - w >= 8) setAlign('right');
    else setAlign(want);
  }, [open, p.align]);

  useEffect(() => {
    if (!open) return;
    const onDoc = (e: MouseEvent) => !box.current?.contains(e.target as Node) && setOpen(false);
    const onKey = (e: KeyboardEvent) => {
      if (e.key === 'Escape') {
        setOpen(false);
        btn.current?.focus();
      }
    };
    document.addEventListener('mousedown', onDoc);
    document.addEventListener('keydown', onKey);
    return () => {
      document.removeEventListener('mousedown', onDoc);
      document.removeEventListener('keydown', onKey);
    };
  }, [open]);

  if (!acc) return null;
  const style = wooVars(p);
  if (!acc.loggedIn) {
    return (
      <a className="w am am-login" href={acc.login} style={style} data-rbb-part="button">
        <Icon name="user" />
        <span>{t('login', p.loginLabel)}</span>
      </a>
    );
  }

  const initial = (acc.name || '?').trim().charAt(0).toUpperCase();
  const hover = p.openOn === 'hover';
  return (
    <div
      ref={box}
      className="w am"
      style={style}
      data-open={open || undefined}
      data-align={align}
      onPointerEnter={e => {
        if (!hover || e.pointerType !== 'mouse') return;
        clearTimeout(timer.current);
        setOpen(true);
      }}
      onPointerLeave={e => {
        if (!hover || e.pointerType !== 'mouse') return;
        timer.current = window.setTimeout(() => setOpen(false), 200);
      }}
    >
      <button ref={btn} type="button" className="am-btn" aria-expanded={open} aria-controls={id} onClick={() => setOpen(o => !o)} data-rbb-part="button">
        {(p.showAvatar ?? true) && (
          <span className="am-avatar" aria-hidden="true">
            {initial}
            {acc.avatar && !broken && <img src={acc.avatar} alt="" onError={() => setBroken(true)} />}
          </span>
        )}
        {(p.showName ?? true) && <span className="am-name">{acc.name}</span>}
        {!(p.showAvatar ?? true) && !(p.showName ?? true) && <Icon name="user" />}
        <Icon name="chevron" className="w-icon am-chev" />
        <span className="w-sr">{t('account')}</span>
      </button>
      <div className="am-panel" id={id} data-rbb-part="panel" hidden={!open}>
        <p className="am-hello">{t('hello', p.greeting, { name: acc.name || '' })}</p>
        <ul>
          {(acc.items || []).map((it, i) => (
            <li key={it.key} className={it.key === 'customer-logout' ? 'am-logout' : undefined} style={{ '--i': i } as React.CSSProperties}>
              <a href={it.link}>{it.label}</a>
            </li>
          ))}
        </ul>
      </div>
    </div>
  );
}
