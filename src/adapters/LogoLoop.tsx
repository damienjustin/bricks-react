import LogoLoop from '@rb/Animations/LogoLoop/LogoLoop';
import type { ComponentProps, ReactNode } from 'react';

interface Logo {
  src?: string;
  node?: ReactNode;
  text?: string;
  title?: string;
  alt?: string;
  href?: string;
  hoverColor?: string;
}

const wordmark = (text: string) => <span className="rbb-wordmark">{text}</span>;

const DEMO = ['React', 'Next.js', 'TypeScript', 'Tailwind', 'Bricks', 'WordPress'].map(text => ({
  node: wordmark(text),
  title: text
}));

/** Logos come from a repeater: an image, an icon, or a text wordmark. */
export default function LogoLoopAdapter({ logos, ...rest }: Omit<ComponentProps<typeof LogoLoop>, 'logos'> & { logos?: Logo[] }) {
  const list = (logos || [])
    .map(({ text, ...logo }) => {
      if (logo.src) return { ...logo, src: logo.src };
      if (logo.node) return { ...logo, node: logo.node };
      if (text) return { ...logo, node: wordmark(text), title: logo.title || text };
      return null;
    })
    .filter(Boolean) as ComponentProps<typeof LogoLoop>['logos'];
  return <LogoLoop {...rest} logos={list.length ? list : DEMO} />;
}
