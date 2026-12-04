/** HTML rendered in PHP next to the React mount (checkout, account, login). */
export function serverRoot(mountChild: Element | null): HTMLElement | null {
  const root = mountChild?.closest('[data-rbb]');
  return (root?.querySelector(':scope > .rbb-server') as HTMLElement | null) || null;
}

type JQ = (el: unknown) => { on: (e: string, fn: (...a: unknown[]) => void) => void; off: (e: string, fn: (...a: unknown[]) => void) => void; trigger: (e: string) => void };
export const jq = (): JQ | undefined => (window as unknown as { jQuery?: JQ }).jQuery;
