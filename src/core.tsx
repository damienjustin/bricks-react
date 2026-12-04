/**
 * React side of the runtime. Loaded once, on demand, by runtime.ts.
 * Mounts one React root per Bricks element and keeps it in sync with its props.
 */
import { Component, createElement, type ErrorInfo, type ReactNode } from 'react';
import { createRoot, type Root } from 'react-dom/client';
import { registry } from './generated/registry';
import { Slot } from './lib/Slot';
import { installGpuSaver } from './lib/gpu-saver';
import { clean, mapPath, navigate, resolveColor, toNode } from './lib/props';
import type { ActionLink, Meta } from './types';

interface Mounted {
  root: Root;
  host: HTMLElement;
  /** `.rbb-children` container rendered by Bricks, captured on first mount. */
  children: HTMLElement | null;
  childNodes: Element[];
}

const mounted = new Map<HTMLElement, Mounted>();

installGpuSaver();

class Boundary extends Component<{ slug: string; children: ReactNode }, { failed: boolean }> {
  state = { failed: false };
  static getDerivedStateFromError() {
    return { failed: true };
  }
  componentDidCatch(error: Error, info: ErrorInfo) {
    console.error(`[React Bits] "${this.props.slug}" crashed:`, error, info.componentStack);
  }
  render() {
    if (!this.state.failed) return this.props.children;
    return window.rbbConfig?.builder
      ? createElement('div', { className: 'rbb-error' }, `React Bits: “${this.props.slug}” could not render. See the browser console.`)
      : null;
  }
}

function readProps(el: HTMLElement): Record<string, unknown> {
  const raw = el.getAttribute('data-rbb-props');
  if (!raw) return {};
  try {
    return JSON.parse(raw) as Record<string, unknown>;
  } catch (e) {
    console.error('[React Bits] Invalid props JSON on', el, e);
    return {};
  }
}

function prepare(el: HTMLElement, state: Mounted, meta: Meta, input: Record<string, unknown>) {
  const props = { ...meta.fixed, ...input };
  const action = props.$action as ActionLink | undefined;
  delete props.$action;

  for (const path of meta.colors || []) mapPath(props, path, v => resolveColor(v, el));
  for (const path of meta.nodes || []) mapPath(props, path, toNode);

  if (meta.action && action?.url) {
    props[meta.action] = () => navigate(action);
  }

  const slots = meta.slots;
  if (slots && state.children) {
    if (slots.mode === 'wrap') {
      props.children = createElement(Slot, { node: state.children });
    } else if (slots.mode === 'list') {
      props[slots.prop || 'children'] = state.childNodes.map((node, i) => createElement(Slot, { key: i, node }));
    } else if (slots.mode === 'named') {
      (slots.props || []).forEach((name, i) => {
        const node = state.childNodes[i];
        if (node) props[name] = createElement(Slot, { node });
      });
    }
  }
  return clean(props);
}

export async function mount(el: HTMLElement): Promise<void> {
  const slug = el.getAttribute('data-rbb') || '';
  const entry = registry[slug];
  if (!entry) {
    el.setAttribute('data-rbb-state', 'error');
    console.warn(`[React Bits] Unknown component "${slug}".`);
    return;
  }

  let mod;
  try {
    mod = await entry.load();
  } catch (e) {
    el.setAttribute('data-rbb-state', 'error');
    console.error(`[React Bits] Could not load "${slug}".`, e);
    return;
  }
  if (!el.isConnected) return;

  let state = mounted.get(el);
  if (!state) {
    const host = (el.querySelector(':scope > .rbb-mount') as HTMLElement | null) || el;
    const children = el.querySelector(':scope > .rbb-children') as HTMLElement | null;
    const childNodes = children && entry.meta.slots && entry.meta.slots.mode !== 'wrap' ? Array.from(children.children) : [];
    if (children) (children as HTMLElement & { __rbbHome?: Element }).__rbbHome = el;
    childNodes.forEach(n => ((n as Element & { __rbbHome?: Element }).__rbbHome = children!));
    state = { root: createRoot(host, { identifierPrefix: `rbb-${mounted.size}-` }), host, children, childNodes };
    mounted.set(el, state);
  }

  const props = prepare(el, state, entry.meta, readProps(el));
  state.root.render(createElement(Boundary, { slug }, createElement(mod.default, props)));
  el.setAttribute('data-rbb-state', 'mounted');
}

export function unmount(el: HTMLElement): void {
  const state = mounted.get(el);
  if (!state) return;
  mounted.delete(el);
  try {
    state.root.unmount();
  } catch (e) {
    console.error('[React Bits] Unmount failed', e);
  }
  el.removeAttribute('data-rbb-state');
}

/** Re-renders with fresh props (e.g. the builder changed data-rbb-props). */
export function refresh(el: HTMLElement): void {
  if (mounted.has(el)) void mount(el);
}

/** Unmounts roots whose element left the document. */
export function sweep(): void {
  for (const el of mounted.keys()) if (!el.isConnected) unmount(el);
}
