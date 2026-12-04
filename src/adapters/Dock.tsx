import Dock from '@rb/Components/Dock/Dock';
import type { ComponentProps } from 'react';
import { navigate } from '../lib/props';

type Row = { label: string; href?: string };
type Item = Omit<NonNullable<ComponentProps<typeof Dock>['items']>[number], 'menu'> & {
  href?: string;
  newTab?: boolean;
  menu?: Row[];
};

/**
 * Dock items only take onClick: turn the Bricks link into a navigation, and
 * the "Label | URL" lines of an item into its menu (press and hold, or right click).
 */
export default function DockAdapter({ items, ...rest }: Omit<ComponentProps<typeof Dock>, 'items'> & { items?: Item[] }) {
  const mapped = items?.map(({ href, newTab, menu, ...item }) => ({
    ...item,
    ...(href ? { onClick: () => navigate({ url: href, newTab }) } : {}),
    ...(menu?.length ? { menu: menu.map(row => ({ label: row.label, ...(row.href ? { onClick: () => navigate({ url: row.href! }) } : {}) })) } : {})
  }));
  return <Dock {...rest} items={mapped} />;
}
