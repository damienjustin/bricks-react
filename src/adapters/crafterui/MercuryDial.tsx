/**
 * CrafterUI Mercury Dial whose drops are links: each drop follows its link
 * once chosen (the dial closes either way), and a WordPress menu, when picked,
 * replaces the drops (its top-level items, which then need an icon each: the
 * dial shows icons only, so a menu item shows the first letter of its label).
 */
import { MercuryDial as Base, type MercuryDialProps } from '@cui/ui/mercury-dial';
import { linkRows, type LinkRow, type WpMenuItem } from './mercury-links';

interface Props extends Omit<MercuryDialProps, 'items' | 'open' | 'onOpenChange'> {
  items?: LinkRow[];
  menu?: WpMenuItem[];
}

export default function MercuryDial({ items, menu, ...props }: Props) {
  const rows = linkRows(items, menu).map(row => ({
    ...row,
    icon: row.icon ?? <span className="text-xs font-medium">{row.label.charAt(0)}</span>
  }));
  return <Base {...props} items={rows} />;
}
