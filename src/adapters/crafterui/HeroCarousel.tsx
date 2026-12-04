/**
 * CrafterUI Hero Carousel with its top-bar "Back" and "Menu" controls usable
 * from Bricks: the component only shows them when given callbacks, so each
 * one is switched on here and follows its link (Back without a link goes back
 * in the browser history).
 */
import { HeroCarousel as Base, type HeroCarouselProps } from '@cui/ui/hero-carousel';
import { navigate } from '../../lib/props';

interface Props extends Omit<HeroCarouselProps, 'onBack' | 'onMenu' | 'onIndexChange'> {
  showBack?: boolean;
  backLink?: string;
  backNewTab?: boolean;
  showMenu?: boolean;
  menuLink?: string;
  menuNewTab?: boolean;
}

export default function HeroCarousel({ showBack = false, backLink, backNewTab, showMenu = false, menuLink, menuNewTab, ...props }: Props) {
  const onBack = showBack ? () => (backLink ? navigate({ url: backLink, newTab: backNewTab }) : window.history.back()) : undefined;
  const onMenu = showMenu ? () => menuLink && navigate({ url: menuLink, newTab: menuNewTab }) : undefined;
  return <Base {...props} onBack={onBack} onMenu={onMenu} />;
}
