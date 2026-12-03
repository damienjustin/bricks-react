import { forwardRef, useLayoutEffect, useRef, type HTMLAttributes } from 'react';

interface SlotProps extends HTMLAttributes<HTMLDivElement> {
  /** A DOM node rendered by Bricks (server-side HTML, or builder-managed nodes). */
  node: Element;
}

/**
 * Re-parents DOM nodes rendered by Bricks inside a React tree, without
 * re-creating them: SEO content, Bricks interactions and builder selection keep working.
 * The host is `display: contents`, so the moved nodes lay out as if they were direct children.
 * Extra props (refs, handlers injected by cloneElement) land on the host.
 */
export const Slot = forwardRef<HTMLDivElement, SlotProps>(function Slot({ node, className, ...rest }, forwarded) {
  const host = useRef<HTMLDivElement | null>(null);

  useLayoutEffect(() => {
    const el = host.current;
    if (!el || node.parentNode === el) return;
    el.appendChild(node);
    return () => {
      // Hand the node back to its original container when React lets go of it.
      const home = (node as HTMLElement & { __rbbHome?: Element }).__rbbHome;
      if (node.parentNode === el && home) home.appendChild(node);
    };
  }, [node]);

  return (
    <div
      {...rest}
      ref={el => {
        host.current = el;
        if (typeof forwarded === 'function') forwarded(el);
        else if (forwarded) forwarded.current = el;
      }}
      className={className ? `rbb-slot ${className}` : 'rbb-slot'}
    />
  );
});

/** Static HTML coming from Bricks controls (icons, rich text). */
export function Html({ html }: { html: string }) {
  return <span className="rbb-html" dangerouslySetInnerHTML={{ __html: html }} />;
}
