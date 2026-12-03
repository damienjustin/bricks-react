import Dock from '@rb/Components/Dock/Dock';
import type { ComponentProps } from 'react';
import { navigate } from '../lib/props';

type Item = NonNullable<ComponentProps<typeof Dock>['items']>[number] & { href?: string };

/** Dock items only take onClick: turn the Bricks link into a navigation. */
export default function DockAdapter({ items, ...rest }: ComponentProps<typeof Dock> & { items?: Item[] }) {
  const mapped = items?.map(({ href, ...item }) => (href ? { ...item, onClick: () => navigate({ url: href }) } : item));
  return <Dock {...rest} items={mapped} />;
}
