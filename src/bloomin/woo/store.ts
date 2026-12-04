/**
 * Shared WooCommerce state of the Bloomin WooCommerce elements: the cart,
 * read and changed through WooCommerce's Store API, kept in sync with
 * WooCommerce's own scripts (classic add-to-cart buttons, cart page,
 * mini-cart fragments). Without WooCommerce (dashboard previews) a demo cart
 * lives in memory.
 */
import { useEffect, useSyncExternalStore } from 'react';
import type { WooConfig } from '../../types';

export const woo = (): WooConfig | undefined => window.rbbConfig?.woo;
export const inBuilder = () => Boolean(window.rbbConfig?.builder);

/* ───────────── labels ───────────── */

const EN: Record<string, string> = {
  cartTitle: 'Your cart',
  cartEmpty: 'Your cart is empty.',
  continue: 'Continue shopping',
  checkout: 'Checkout',
  viewCart: 'View cart',
  subtotal: 'Subtotal',
  discount: 'Discount',
  remove: 'Remove',
  couponPlace: 'Coupon code',
  apply: 'Apply',
  shippingNote: 'Shipping and taxes calculated at checkout.',
  freeLeft: 'Add {amount} more for free shipping',
  freeDone: 'Free shipping unlocked',
  add: 'Add to cart',
  added: 'Added',
  options: 'Choose options',
  outOfStock: 'Out of stock',
  quickView: 'Quick view',
  viewProduct: 'View details',
  wishlistAdd: 'Add to wishlist',
  wishlistRemove: 'Remove from wishlist',
  wishlistEmpty: 'Your wishlist is empty.',
  recent: 'Recently viewed',
  saleEnds: 'Offer ends in',
  days: 'days',
  hours: 'hours',
  minutes: 'min',
  seconds: 'sec',
  stockLeft: 'Only {count} left in stock',
  inStock: 'In stock',
  reviews: '{count} reviews',
  review: '{count} review',
  outOf: 'out of 5',
  addedToCart: '{name} has been added to your cart.',
  close: 'Close',
  quantity: 'Quantity',
  decrease: 'Decrease quantity',
  increase: 'Increase quantity',
  login: 'Log in',
  logout: 'Log out',
  account: 'My account',
  hello: 'Hello {name}',
  next: 'Continue',
  back: 'Back',
  stepDetails: 'Details',
  stepShipping: 'Shipping',
  stepPayment: 'Payment',
  summary: 'Order summary',
  showSummary: 'Show order summary',
  hideSummary: 'Hide order summary',
  required: 'Please fill in the required fields.',
  showPassword: 'Show password',
  hidePassword: 'Hide password',
  error: 'Something went wrong. Please try again.',
  wishlist: 'Wishlist',
  orderTitle: 'Order #{number}',
  placed: 'Order placed',
  paid: 'Payment received',
  preparing: 'Preparing',
  completed: 'Completed'
};

/**
 * Label: the element's own text when set, else WooCommerce's translated one
 * (sent by PHP in the site's language), else English. {name} style
 * placeholders are filled from vars.
 */
export function t(key: string, own?: string, vars: Record<string, string | number> = {}): string {
  let s = (own && own.trim()) || woo()?.i18n?.[key] || EN[key] || key;
  for (const [k, v] of Object.entries(vars)) s = s.split(`{${k}}`).join(String(v));
  return s;
}

/* ───────────── money ───────────── */

export interface Currency {
  code: string;
  symbol: string;
  minor: number;
  decimal: string;
  thousand: string;
  prefix: string;
  suffix: string;
}

const DEMO_CURRENCY: Currency = { code: 'CHF', symbol: 'CHF', minor: 2, decimal: '.', thousand: "'", prefix: 'CHF ', suffix: '' };

/** Amount in major units (12.5) written the way the shop writes prices. */
export function money(value: number, c: Currency): string {
  const fixed = Math.abs(value).toFixed(c.minor);
  const [int, dec] = fixed.split('.');
  const grouped = int.replace(/\B(?=(\d{3})+(?!\d))/g, c.thousand);
  return `${value < 0 ? '-' : ''}${c.prefix}${grouped}${dec ? c.decimal + dec : ''}${c.suffix}`;
}

const decode = (html: string) => {
  const el = document.createElement('textarea');
  el.innerHTML = html;
  return el.value;
};
export const plain = (html: string) => decode(String(html || '').replace(/<[^>]*>/g, ''));

/* ───────────── Store API ───────────── */

let nonce = '';

/** URL of a Store API route, with plain permalinks (?rest_route=) as well. */
export function apiUrl(route: string, params: Record<string, string | number> = {}): string {
  const base = woo()!.api;
  const query = new URLSearchParams(Object.entries(params).map(([k, v]) => [k, String(v)])).toString();
  if (!query) return base + route;
  return base + route + (base.includes('?') ? '&' : '?') + query;
}

export async function request<T = unknown>(route: string, body?: unknown, params?: Record<string, string | number>): Promise<T> {
  const c = woo();
  if (!c) throw new Error('WooCommerce is not active');
  const res = await fetch(apiUrl(route, params), {
    method: body === undefined ? 'GET' : 'POST',
    credentials: 'same-origin',
    headers: { 'Content-Type': 'application/json', Nonce: nonce || c.nonce },
    ...(body === undefined ? {} : { body: JSON.stringify(body) })
  });
  const fresh = res.headers.get('Nonce');
  if (fresh) nonce = fresh;
  const json = await res.json().catch(() => ({}));
  if (!res.ok) throw new Error(plain((json as { message?: string }).message || '') || t('error'));
  return json as T;
}

/* ───────────── cart ───────────── */

export interface CartItem {
  key: string;
  id: number;
  name: string;
  quantity: number;
  image: string;
  link: string;
  /** Unit price, major units. */
  price: number;
  /** Line total before coupons, major units. */
  line: number;
  meta: string;
  min: number;
  max: number;
  step: number;
  editable: boolean;
}

export interface Cart {
  items: CartItem[];
  count: number;
  subtotal: number;
  discount: number;
  total: number;
  coupons: string[];
  currency: Currency;
}

/* eslint-disable @typescript-eslint/no-explicit-any */
function parseCurrency(p: any): Currency {
  return {
    code: p.currency_code,
    symbol: p.currency_symbol,
    minor: Number(p.currency_minor_unit) || 0,
    decimal: p.currency_decimal_separator || '.',
    thousand: p.currency_thousand_separator || '',
    prefix: p.currency_prefix || '',
    suffix: p.currency_suffix || ''
  };
}

function parseCart(json: any): Cart {
  const currency = parseCurrency(json.totals);
  const unit = (v: string | number) => Number(v || 0) / 10 ** currency.minor;
  const incl = Boolean(woo()?.taxIncl);
  return {
    items: (json.items || []).map((i: any) => ({
      key: i.key,
      id: i.id,
      name: decode(i.name),
      quantity: i.quantity,
      image: i.images?.[0]?.thumbnail || i.images?.[0]?.src || woo()?.placeholder || '',
      link: i.permalink,
      price: unit(i.prices?.price),
      line: unit(i.totals?.line_subtotal) + (incl ? unit(i.totals?.line_subtotal_tax) : 0),
      meta: (i.variation || []).map((v: any) => `${decode(v.attribute)}: ${decode(v.value)}`).join(' · '),
      min: i.quantity_limits?.minimum ?? 1,
      max: i.quantity_limits?.maximum ?? 9999,
      step: i.quantity_limits?.multiple_of ?? 1,
      editable: i.quantity_limits?.editable !== false
    })),
    count: json.items_count || 0,
    subtotal: unit(json.totals.total_items) + (incl ? unit(json.totals.total_items_tax) : 0),
    discount: unit(json.totals.total_discount) + (incl ? unit(json.totals.total_discount_tax) : 0),
    total: unit(json.totals.total_price),
    coupons: (json.coupons || []).map((c: any) => c.code),
    currency
  };
}
/* eslint-enable @typescript-eslint/no-explicit-any */

const shape = (bg: string, fg: string, d: string) =>
  `data:image/svg+xml;charset=utf-8,${encodeURIComponent(`<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><rect width="100" height="100" fill="${bg}"/><path d="${d}" fill="${fg}"/></svg>`)}`;

/** Demo product pictures (no WooCommerce): flat shapes on soft colors. */
export const DEMO_IMAGES = [
  shape('#E9E2D6', '#B9875F', 'M30 34h34v30a12 12 0 0 1-12 12H42a12 12 0 0 1-12-12Zm34 6h6a8 8 0 0 1 0 16h-6v-5h6a3 3 0 0 0 0-6h-6Z'),
  shape('#DCE6DF', '#5E7F6A', 'M38 40h24v36H38ZM48 24c4 4 4 8 2 12-3-2-5-7-2-12Z'),
  shape('#E4E0EE', '#6B5BA6', 'M28 26h44v48H28Zm6 6v36h32V32Z'),
  shape('#F1E1DA', '#C0624A', 'M26 36l12-8h24l12 8-7 8-5-3v35H38V41l-5 3Z')
];

const demoCart = (): Cart => {
  const items: CartItem[] = [
    { key: 'a', id: 1, name: 'Stoneware mug', quantity: 2, image: DEMO_IMAGES[0], link: '#', price: 24, line: 48, meta: '', min: 1, max: 99, step: 1, editable: true },
    { key: 'b', id: 2, name: 'Cedar candle', quantity: 1, image: DEMO_IMAGES[1], link: '#', price: 32, line: 32, meta: 'Size: Large', min: 1, max: 99, step: 1, editable: true }
  ];
  return recount({ items, count: 0, subtotal: 0, discount: 0, total: 0, coupons: [], currency: DEMO_CURRENCY });
};

function recount(c: Cart): Cart {
  const items = c.items.map(i => ({ ...i, line: i.price * i.quantity }));
  const subtotal = items.reduce((s, i) => s + i.line, 0);
  const discount = c.coupons.length ? Math.round(subtotal * 0.1 * 100) / 100 : 0;
  return { ...c, items, count: items.reduce((s, i) => s + i.quantity, 0), subtotal, discount, total: subtotal - discount };
}

let cart: Cart | null = null;
let loading: Promise<Cart> | null = null;
const listeners = new Set<() => void>();
const emit = () => listeners.forEach(l => l());

function set(next: Cart) {
  cart = next;
  emit();
}

export function loadCart(force = false): Promise<Cart> {
  if (!woo()) {
    if (!cart) set(demoCart());
    return Promise.resolve(cart!);
  }
  if (loading && !force) return loading;
  loading = request('cart')
    .then(json => {
      const next = parseCart(json);
      set(next);
      return next;
    })
    .finally(() => {
      loading = null;
    });
  return loading;
}

/** Tells WooCommerce's own scripts (classic mini-cart, cart fragments) that the cart changed. */
function notifyWoo() {
  const $ = (window as unknown as { jQuery?: (el: unknown) => { trigger: (e: string) => void } }).jQuery;
  if ($) {
    muted = true;
    $(document.body).trigger('wc_fragment_refresh');
    muted = false;
  }
}

async function mutate(route: string, body: unknown, demo: (c: Cart) => Cart): Promise<Cart> {
  if (!woo()) {
    set(recount(demo(cart || demoCart())));
    return cart!;
  }
  const next = parseCart(await request(route, body));
  set(next);
  notifyWoo();
  return next;
}

export interface Added {
  id: number;
  name: string;
  image: string;
  /** Element the shopper clicked, for the fly-to-cart animation. */
  source?: Element | null;
}

export const bus = new EventTarget();

export async function addToCart(id: number, quantity = 1, variation?: { attribute: string; value: string }[], info?: Partial<Added>) {
  const next = await mutate('cart/add-item', { id, quantity, ...(variation ? { variation } : {}) }, c => {
    const found = c.items.find(i => i.id === id);
    if (found) return { ...c, items: c.items.map(i => (i === found ? { ...i, quantity: i.quantity + quantity } : i)) };
    return { ...c, items: [...c.items, { key: String(Date.now()), id, name: info?.name || 'Product', quantity, image: info?.image || DEMO_IMAGES[2], link: '#', price: 18, line: 18, meta: '', min: 1, max: 99, step: 1, editable: true }] };
  });
  const item = next.items.find(i => i.id === id);
  bus.dispatchEvent(new CustomEvent<Added>('added', { detail: { id, name: info?.name || item?.name || '', image: info?.image || item?.image || '', source: info?.source } }));
  return next;
}

export const updateItem = (key: string, quantity: number) =>
  mutate('cart/update-item', { key, quantity }, c => ({ ...c, items: c.items.map(i => (i.key === key ? { ...i, quantity } : i)) }));

export const removeItem = (key: string) => mutate('cart/remove-item', { key }, c => ({ ...c, items: c.items.filter(i => i.key !== key) }));

export const applyCoupon = (code: string) => mutate('cart/apply-coupon', { code }, c => ({ ...c, coupons: [...new Set([...c.coupons, code])] }));

export const removeCoupon = (code: string) => mutate('cart/remove-coupon', { code }, c => ({ ...c, coupons: c.coupons.filter(x => x !== code) }));

/* WooCommerce's own scripts changed the cart (classic AJAX buttons, cart page): read it again. */
let muted = false;
let hooked = false;
export function hookWoo() {
  if (hooked || !woo()) return;
  hooked = true;
  type JQ = (el: unknown) => { on: (events: string, fn: (...args: unknown[]) => void) => void };
  const $ = (window as unknown as { jQuery?: JQ }).jQuery;
  if (!$) return;
  let timer = 0;
  const reload = () => {
    if (muted) return;
    clearTimeout(timer);
    timer = window.setTimeout(() => void loadCart(true), 60);
  };
  $(document.body).on('removed_from_cart updated_cart_totals wc_cart_emptied', reload);
  $(document.body).on('added_to_cart', (...args: unknown[]) => {
    reload();
    const button = args[3] as { 0?: Element; data?: (k: string) => unknown } | undefined;
    const el = button && button[0];
    const id = Number(button?.data?.('product_id')) || 0;
    const card = el?.closest('.product, li, article');
    const img = card?.querySelector('img');
    const title = card?.querySelector('.woocommerce-loop-product__title, h2, h3');
    bus.dispatchEvent(new CustomEvent<Added>('added', { detail: { id, name: title?.textContent?.trim() || '', image: img?.currentSrc || img?.src || '', source: el } }));
  });
}

/** Current cart for a component, loaded on first use. */
export function useCart(): Cart | null {
  const value = useSyncExternalStore(
    fn => {
      listeners.add(fn);
      return () => listeners.delete(fn);
    },
    () => cart,
    () => cart
  );
  useEffect(() => {
    hookWoo();
    if (!cart) void loadCart().catch(e => console.warn('[React Bits] Cart', e));
  }, []);
  return value;
}

/* ───────────── side cart ───────────── */

let sideCarts = 0;
export const registerSideCart = () => {
  sideCarts++;
  return () => {
    sideCarts--;
  };
};
export const hasSideCart = () => sideCarts > 0;
export const openCart = () => bus.dispatchEvent(new Event('open'));

/* ───────────── products ───────────── */

export interface Product {
  id: number;
  name: string;
  link: string;
  image: string;
  images: string[];
  price: string;
  type: string;
  purchasable: boolean;
  inStock: boolean;
  short: string;
  description: string;
  attributes: { name: string; taxonomy: string; terms: { name: string; slug: string }[] }[];
  variations: { id: number; attributes: { name: string; value: string }[] }[];
  min: number;
  max: number;
}

/* eslint-disable @typescript-eslint/no-explicit-any */
function parseProduct(p: any): Product {
  return {
    id: p.id,
    name: decode(p.name),
    link: p.permalink,
    image: p.images?.[0]?.thumbnail || p.images?.[0]?.src || woo()?.placeholder || '',
    images: p.images?.length ? p.images.map((i: any) => i.src) : woo()?.placeholder ? [woo()!.placeholder!] : [],
    price: p.price_html || '',
    type: p.type,
    purchasable: p.is_purchasable !== false,
    inStock: p.is_in_stock !== false,
    short: p.short_description || '',
    description: p.description || '',
    attributes: (p.attributes || [])
      .filter((a: any) => a.has_variations)
      .map((a: any) => ({ name: decode(a.name), taxonomy: a.taxonomy || '', terms: (a.terms || []).map((t: any) => ({ name: decode(t.name), slug: t.slug })) })),
    variations: (p.variations || []).map((v: any) => ({ id: v.id, attributes: v.attributes || [] })),
    min: p.add_to_cart?.minimum ?? 1,
    max: p.add_to_cart?.maximum ?? 9999
  };
}
/* eslint-enable @typescript-eslint/no-explicit-any */

const DEMO_NAMES = ['Stoneware mug', 'Cedar candle', 'Lausanne poster', 'Organic cotton tee'];
const DEMO_PRICES = ['CHF 24.00', 'CHF 32.00', 'CHF 45.00', 'CHF 39.00'];

export function demoProduct(i: number): Product {
  const n = ((i % 4) + 4) % 4;
  return {
    id: 100 + n,
    name: DEMO_NAMES[n],
    link: '#',
    image: DEMO_IMAGES[n],
    images: [DEMO_IMAGES[n], DEMO_IMAGES[(n + 1) % 4], DEMO_IMAGES[(n + 2) % 4]],
    price: `<span class="woocommerce-Price-amount amount">${DEMO_PRICES[n]}</span>`,
    type: n === 3 ? 'variable' : 'simple',
    purchasable: true,
    inStock: true,
    short: '<p>Made in small batches, built to last for years.</p>',
    description: '',
    attributes:
      n === 3
        ? [
            { name: 'Color', taxonomy: '', terms: ['Black', 'White', 'Sage'].map(x => ({ name: x, slug: x.toLowerCase() })) },
            { name: 'Size', taxonomy: '', terms: ['S', 'M', 'L'].map(x => ({ name: x, slug: x.toLowerCase() })) }
          ]
        : [],
    variations: [],
    min: 1,
    max: 99
  };
}

const productCache = new Map<number, Promise<Product>>();

export function fetchProduct(id: number): Promise<Product> {
  if (!woo()) return Promise.resolve(demoProduct(id));
  if (!productCache.has(id)) productCache.set(id, request(`products/${id}`).then(parseProduct));
  return productCache.get(id)!;
}

/** Several products at once, in the order of the ids. */
export async function fetchProducts(ids: number[]): Promise<Product[]> {
  if (!ids.length) return [];
  if (!woo()) return ids.map((_, i) => demoProduct(i));
  const list = (await request<unknown[]>('products', undefined, { include: ids.join(','), per_page: Math.min(100, ids.length) })).map(parseProduct);
  return ids.map(id => list.find(p => p.id === id)).filter(Boolean) as Product[];
}

/* ───────────── saved lists (wishlist, recently viewed) ───────────── */

const lists = new Map<string, Set<() => void>>();

export function readList(name: string): number[] {
  try {
    const v = JSON.parse(localStorage.getItem(name) || '[]');
    return Array.isArray(v) ? v.filter(n => Number.isInteger(n)) : [];
  } catch {
    return [];
  }
}

export function writeList(name: string, ids: number[]) {
  try {
    localStorage.setItem(name, JSON.stringify(ids));
  } catch {
    /* private mode */
  }
  lists.get(name)?.forEach(l => l());
}

const snapshots = new Map<string, { raw: string; ids: number[] }>();

/** A saved list for a component, updated when another element (or tab) changes it. */
export function useList(name: string): number[] {
  return useSyncExternalStore(
    fn => {
      if (!lists.has(name)) lists.set(name, new Set());
      lists.get(name)!.add(fn);
      const onStorage = (e: StorageEvent) => e.key === name && fn();
      window.addEventListener('storage', onStorage);
      return () => {
        lists.get(name)!.delete(fn);
        window.removeEventListener('storage', onStorage);
      };
    },
    () => {
      let raw = '[]';
      try {
        raw = localStorage.getItem(name) || '[]';
      } catch {
        /* private mode */
      }
      const prev = snapshots.get(name);
      if (prev && prev.raw === raw) return prev.ids;
      const ids = readList(name);
      snapshots.set(name, { raw, ids });
      return ids;
    },
    () => []
  );
}

export const WISHLIST = 'rbb-wishlist';
export const VIEWED = 'rbb-viewed';
