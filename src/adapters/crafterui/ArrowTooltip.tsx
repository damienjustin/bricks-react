/**
 * CrafterUI Arrow Tooltip as one element: a trigger text (a link when given
 * one) and its tooltip.
 *
 * The panel is portalled into a `.rbb-cui` container inside the element, so
 * the scoped CrafterUI styles, the element's colour scheme and palette
 * colours, and the Style settings of its parts all apply. It is positioned
 * `fixed` by Radix, so the element's own box does not clip it.
 * Panel markup and classes from vendor/crafterui/.../arrow-tooltip.tsx.
 */
import { useState, type ComponentProps, type ReactNode } from 'react';
import * as TooltipPrimitive from '@radix-ui/react-tooltip';
import { Tooltip, TooltipTrigger } from '@cui/ui/arrow-tooltip';
import { cn } from '@/lib/utils';

interface Props {
  text?: string;
  content?: ReactNode;
  side?: 'top' | 'right' | 'bottom' | 'left';
  sideOffset?: number;
  delayDuration?: number;
  /** The trigger links here when set. */
  link?: string;
  newTab?: boolean;
  /** Draw the outlined arrow under the panel. */
  arrow?: boolean;
}

const ArrowSvg = (props: ComponentProps<'svg'>) => (
  <svg
    width="20"
    height="10"
    viewBox="0 0 20 10"
    fill="none"
    className="-mt-px ml-px"
    xmlns="http://www.w3.org/2000/svg"
    {...props}
  >
    <path
      d="M10.3356 7.39793L15.1924 3.02682C15.9269 2.36577 16.8801 2 17.8683 2H20V0H0V2H1.4651C2.4532 2 3.4064 2.36577 4.1409 3.02682L8.9977 7.39793C9.378 7.7402 9.9553 7.74021 10.3356 7.39793Z"
      fill="var(--color-background)"
    />
    <path
      d="M11.1363 8.14124C10.3757 8.82575 9.22111 8.82578 8.46041 8.14122L3.60361 3.77011C3.05281 3.27432 2.33791 2.99999 1.59681 2.99999L4.24171 3L9.12941 7.39793C9.50971 7.7402 10.087 7.7402 10.4674 7.39793L15.3544 3L18 2.99999C17.2589 2.99999 16.544 3.27432 15.9931 3.77011L11.1363 8.14124Z"
      fill="var(--color-background)"
    />
    <path
      d="M9.6667 6.65461L14.5235 2.28352C15.4416 1.45721 16.6331 1 17.8683 1H20V2H17.8683C16.8801 2 15.9269 2.36577 15.1924 3.02682L10.3356 7.39793C9.9553 7.74021 9.378 7.7402 8.9977 7.39793L4.1409 3.02682C3.4064 2.36577 2.4532 2 1.4651 2H0V1H1.4651C2.7002 1 3.8917 1.45722 4.8099 2.28352L9.6667 6.65461Z"
      fill="var(--color-border)"
    />
  </svg>
)

export default function ArrowTooltip({ text = 'Hover me', content = 'Tooltip', side = 'top', sideOffset = 6, delayDuration = 0, link, newTab, arrow = true }: Props) {
  const [container, setContainer] = useState<HTMLElement | null>(null);
  return (
    <Tooltip delayDuration={delayDuration}>
      <TooltipTrigger
        asChild={Boolean(link)}
        className="text-muted-foreground hover:text-foreground cursor-default text-lg font-medium transition-colors"
      >
        {link ? (
          <a href={link} target={newTab ? '_blank' : undefined} rel={newTab ? 'noopener' : undefined} style={{ cursor: 'pointer' }}>
            {text}
          </a>
        ) : (
          text
        )}
      </TooltipTrigger>
      {/* Portal target: inside the element, so its part styles reach the panel. */}
      <span ref={setContainer} className="contents" />
      {container && (
        <TooltipPrimitive.Portal container={container}>
          <TooltipPrimitive.Content
            side={side}
            sideOffset={sideOffset}
            className={cn(
              'bg-background text-foreground outline-border animate-in fade-in-0 zoom-in-95 motion-reduce:animate-none data-[state=closed]:animate-out data-[state=closed]:fade-out-0 data-[state=closed]:zoom-out-95 data-[side=bottom]:slide-in-from-top-2 data-[side=left]:slide-in-from-right-2 data-[side=right]:slide-in-from-left-2 data-[side=top]:slide-in-from-bottom-2 group z-50 w-fit origin-(--radix-tooltip-content-transform-origin) rounded-md px-3 py-1.5 text-xs text-balance outline-1'
            )}
          >
            {content}
            {arrow ? (
              <TooltipPrimitive.Arrow asChild>
                <span data-tooltip-arrow="">
                  <ArrowSvg />
                </span>
              </TooltipPrimitive.Arrow>
            ) : null}
          </TooltipPrimitive.Content>
        </TooltipPrimitive.Portal>
      )}
    </Tooltip>
  );
}
