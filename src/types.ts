import type { ComponentType } from 'react';

export type Layout = 'text' | 'block' | 'inline' | 'fill' | 'background' | 'cursor' | 'overlay';

export interface SlotSpec {
  mode: 'wrap' | 'list' | 'named';
  /** list mode: the prop receiving the array */
  prop?: string;
  /** named mode: child N goes to props[N] */
  props?: string[];
  /** wrap mode: the component expects exactly one element child */
  single?: boolean;
}

export interface Meta {
  layout: Layout;
  /** Prop paths holding colors (`colors.*`, `items.*.bgColor`): CSS variables get resolved. */
  colors?: string[];
  /** Prop paths holding HTML strings that become React nodes (icons, rich text). */
  nodes?: string[];
  slots?: SlotSpec;
  /** Props always passed (see `fixed` in manifest/hyperiux-overrides.mjs). */
  fixed?: Record<string, unknown>;
  /** Callback prop that triggers the element's link. */
  action?: string;
  eager?: boolean;
}

export interface Entry {
  // eslint-disable-next-line @typescript-eslint/no-explicit-any
  load: () => Promise<{ default: ComponentType<any> }>;
  meta: Meta;
}

export type Registry = Record<string, Entry>;

export interface ActionLink {
  url: string;
  newTab?: boolean;
  delay?: number;
}

export interface RbbConfig {
  builder?: boolean;
  lazyMargin?: string;
  reducedMotion?: 'ignore' | 'static';
  debug?: boolean;
  /** WooCommerce active: Store API access and shop pages (includes/class-woo.php). */
  woo?: WooConfig;
}

export interface WooConfig {
  api: string;
  nonce: string;
  cart: string;
  checkout: string;
  shop: string;
  account: string;
  taxIncl: boolean;
  placeholder?: string;
  freeShipping: number;
  i18n: Record<string, string>;
}

declare global {
  interface Window {
    rbbConfig?: RbbConfig;
    rbbMount?: (root?: ParentNode) => void;
    ReactBitsBricks?: {
      mount: (root?: ParentNode) => void;
      unmount: (el: HTMLElement) => void;
      refresh: (el: HTMLElement) => void;
    };
  }
}
