/** Rows of the Mercury Menu and Dial elements, as links. */
import type { ReactNode } from 'react';
import { navigate } from '../../lib/props';

export interface LinkRow {
  label: string;
  icon?: ReactNode;
  href?: string;
  newTab?: boolean;
}

/** WordPress menu items, as class-props.php builds them. */
export interface WpMenuItem {
  label: string;
  link?: string;
  newTab?: boolean;
}

/** The WordPress menu's top-level items when one is set, else the repeater rows, each following its link when chosen. */
export function linkRows(items: LinkRow[] = [], menu?: WpMenuItem[]) {
  const rows: LinkRow[] = menu?.length ? menu.map(m => ({ label: m.label, href: m.link, newTab: m.newTab })) : items;
  return rows
    .filter(row => row && row.label)
    .map(({ href, newTab, ...row }, i) => ({
      ...row,
      id: `${i}-${row.label}`,
      // A short delay lets the close animation start before the page changes.
      onSelect: href ? () => navigate({ url: href, newTab, delay: 180 }) : undefined
    }));
}
