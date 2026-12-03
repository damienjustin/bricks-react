import GridMotion from '@rb/Backgrounds/GridMotion/GridMotion';
import type { ComponentProps } from 'react';

interface Tile {
  image?: string;
  text?: string;
}

/** Repeater rows become either an image tile or a text tile. */
export default function GridMotionAdapter({ items, ...rest }: Omit<ComponentProps<typeof GridMotion>, 'items'> & { items?: Tile[] }) {
  const mapped = items?.map(t => (t.image ? { src: t.image, alt: t.text || '' } : t.text || ''));
  return <GridMotion {...rest} items={mapped} />;
}
