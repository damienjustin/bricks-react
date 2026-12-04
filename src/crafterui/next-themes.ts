/**
 * Stand-in for `next-themes` (used by CrafterUI's Theme Toggle): the theme is
 * a `dark` class on <html>, remembered in localStorage. CrafterUI elements
 * follow it, and a site's own CSS can target `html.dark`.
 */
import { useCallback, useEffect, useState } from 'react';

const KEY = 'rbb-theme';
const EVENT = 'rbb-theme';

const current = () => (document.documentElement.classList.contains('dark') ? 'dark' : 'light');

export function applyTheme(theme: string) {
  const root = document.documentElement;
  root.classList.toggle('dark', theme === 'dark');
  root.style.colorScheme = theme === 'dark' ? 'dark' : 'light';
}

export function useTheme() {
  const [theme, set] = useState(current);

  useEffect(() => {
    const sync = () => set(current());
    window.addEventListener(EVENT, sync);
    return () => window.removeEventListener(EVENT, sync);
  }, []);

  const setTheme = useCallback((next: string) => {
    applyTheme(next);
    try {
      localStorage.setItem(KEY, next);
    } catch {
      /* private mode */
    }
    set(next);
    window.dispatchEvent(new Event(EVENT));
  }, []);

  return { theme, resolvedTheme: theme, setTheme, themes: ['light', 'dark'], systemTheme: undefined };
}

export function ThemeProvider({ children }: { children?: unknown }) {
  return children;
}
