/**
 * Tab Bar (Bloomin): the app-style bar at the bottom of the screen, icons
 * and short labels, a bubble behind the current page. Shown on small screens
 * only, or always.
 */
import { type CSSProperties, type ReactNode } from 'react';
import { inBuilder, isCurrent, linkAttrs, navItems, useNarrow, type NavProps } from './shared';
import './TabBarNav.css';

interface Props extends NavProps {
  showOn?: 'mobile' | 'always';
  barStyle?: 'floating' | 'full';
  activeColor?: string;
  labels?: boolean;
}

const ICONS = [
  'M3 11.5 12 4l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1z',
  'M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z',
  'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zm-8 8c0-4 4-6 8-6s8 2 8 6',
  'M4 6h16v12H4zM4 7l8 6 8-6',
  'M12 3l2.6 5.6 6.1.7-4.5 4.2 1.2 6L12 16.6 6.6 19.5l1.2-6L3.3 9.3l6.1-.7z'
];

const Fallback = ({ i }: { i: number }) => (
  <svg viewBox="0 0 24 24" aria-hidden="true">
    <path d={ICONS[i % ICONS.length]} />
  </svg>
);

export default function TabBarNav(p: Props) {
  const items = navItems(p).slice(0, 6);
  const narrow = useNarrow(p.breakpoint ?? 900);
  // The builder and the dashboard preview show it at any width, so it can be styled.
  const preview = inBuilder() || document.documentElement.classList.contains('rbb-preview');
  const shown = preview || (p.showOn ?? 'mobile') === 'always' || narrow;
  if (!shown) return null;
  const style = {
    '--tbn-bg': p.background || '#111111',
    '--tbn-fg': p.color || '#9a9a9a',
    '--tbn-active': p.activeColor || '#ffffff',
    '--tbn-bubble': p.accent || 'rgba(255,255,255,.12)',
    '--tbn-h': `${p.height ?? 64}px`
  } as CSSProperties;

  return (
    <div className="tbn" style={style} data-style={p.barStyle ?? 'floating'} data-builder={inBuilder() || undefined}>
      <div className="tbn-spacer" aria-hidden="true" />
      <nav className="tbn-bar" aria-label="Main">
        <ul>
          {items.map((it, i) => (
            <li key={i}>
              <a {...linkAttrs(it)} data-current={isCurrent(it.link) || undefined}>
                <span className="tbn-icon">{(it.icon as ReactNode) || <Fallback i={i} />}</span>
                {(p.labels ?? true) && <span className="tbn-label">{it.label}</span>}
                {p.labels === false && <span className="bm-sr">{it.label}</span>}
              </a>
            </li>
          ))}
        </ul>
      </nav>
    </div>
  );
}
