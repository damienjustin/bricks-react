import BranchedMenu, { type BranchedMenuChild, type BranchedMenuItem } from '@rb/Micro/BranchedMenu/BranchedMenu';
import {
  CursorPointer01Icon,
  Download04Icon,
  Layers01Icon,
  Notification03Icon,
  PaintBoardIcon,
  Rocket01Icon,
  Settings02Icon,
  TextFontIcon
} from '@hugeicons/core-free-icons';
import type { ComponentProps, ReactNode } from 'react';

/** One row of the Bricks repeater: a section, or a sub-item of the section above it. */
interface Row {
  label?: string;
  link?: string;
  newTab?: boolean;
  icon?: ReactNode;
  sub?: boolean;
}

/** A WordPress menu, as includes/class-props.php reads it. */
interface MenuEntry {
  label: string;
  link?: string;
  newTab?: boolean;
  children?: MenuEntry[];
}

type Props = Omit<ComponentProps<typeof BranchedMenu>, 'items'> & { items?: Row[]; menu?: MenuEntry[] };

// Icons of the demo sub-items, kept while their label is unchanged and no icon is chosen.
const ICONS: Record<string, BranchedMenuChild['icon']> = {
  Installation: Download04Icon,
  'Quick start': Rocket01Icon,
  Configuration: Settings02Icon,
  Theming: PaintBoardIcon,
  Buttons: CursorPointer01Icon,
  Typography: TextFontIcon,
  Overlays: Layers01Icon,
  Toasts: Notification03Icon
};

/** Flat repeater rows → sections with children. */
function fromRows(rows: Row[]): BranchedMenuItem[] {
  const out: BranchedMenuItem[] = [];
  for (const row of rows) {
    const label = row.label || '';
    if (!label) continue;
    const link = row.link ? { href: row.link, newTab: row.newTab } : {};
    if (row.sub && out.length) {
      const parent = out[out.length - 1];
      const kids = (parent.children ||= []);
      kids.push({ value: `${out.length - 1}:${label}`, label, icon: row.icon ?? ICONS[label], ...link });
    } else {
      out.push({ label, value: `${out.length}:${label}`, ...link });
    }
  }
  return out;
}

/** WordPress menu → sections with children. */
function fromMenu(menu: MenuEntry[]): BranchedMenuItem[] {
  return menu.map((m, i) => ({
    label: m.label,
    value: `${i}:${m.label}`,
    ...(m.children?.length
      ? { children: m.children.map(c => ({ value: `${i}:${c.label}`, label: c.label, href: c.link, newTab: c.newTab })) }
      : { href: m.link, newTab: m.newTab })
  }));
}

const same = (href?: string) => {
  if (!href || typeof window === 'undefined') return false;
  try {
    const u = new URL(href, window.location.href);
    return u.origin === window.location.origin && u.pathname === window.location.pathname && (!u.hash || u.hash === window.location.hash);
  } catch {
    return false;
  }
};

/**
 * Sections and sub-items come from a WordPress menu or from a flat Bricks
 * repeater (a row marked "sub-item" nests under the section above). The item
 * linking to the current page is highlighted and its section opened.
 */
export default function BranchedMenuAdapter({ items: rows, menu, defaultOpen, defaultActive, ...rest }: Props) {
  const items = menu?.length ? fromMenu(menu) : rows?.length ? fromRows(rows) : undefined;
  let open = defaultOpen;
  let active = defaultActive;
  if (items) {
    // The active sub-item may be given by its label: find its value.
    if (active) {
      for (const it of items) {
        const kid = it.children?.find(k => k.label === active || k.value === active);
        if (kid) active = kid.value;
        else if (!it.children && (it.label === active || it.value === active)) active = it.value;
      }
    }
    items.forEach((it, i) => {
      const kid = it.children?.find(k => same(k.href));
      if (kid && !defaultActive) {
        active = kid.value;
        const list = open === undefined ? [] : Array.isArray(open) ? open : [open];
        open = [...new Set([...list, i])];
      } else if (!it.children && same(it.href) && !defaultActive) {
        active = it.value;
      }
    });
  }
  return <BranchedMenu {...rest} {...(items ? { items } : {})} defaultOpen={open} defaultActive={active} />;
}
