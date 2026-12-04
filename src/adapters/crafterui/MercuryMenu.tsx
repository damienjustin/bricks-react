/**
 * CrafterUI Mercury Menu whose rows are links: each row follows its link once
 * chosen (the menu closes either way), and a WordPress menu, when picked,
 * replaces the rows (its top-level items).
 */
import { MercuryMenu as Base, type MercuryMenuProps } from '@cui/ui/mercury-menu';
import { linkRows, type LinkRow, type WpMenuItem } from './mercury-links';

interface Props extends Omit<MercuryMenuProps, 'items' | 'open' | 'onOpenChange'> {
  items?: LinkRow[];
  menu?: WpMenuItem[];
}

export default function MercuryMenu({ items, menu, ...props }: Props) {
  return <Base {...props} items={linkRows(items, menu)} />;
}
