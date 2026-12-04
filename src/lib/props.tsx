import { createElement, type ReactNode } from 'react';
import { Html } from './Slot';
import type { ActionLink } from '../types';

type Json = Record<string, unknown>;

/** Applies `fn` to every value reached by a dotted path; `*` walks arrays. */
export function mapPath(obj: unknown, path: string, fn: (v: unknown) => unknown): void {
  const keys = path.split('.');
  const walk = (node: unknown, i: number) => {
    if (node == null || typeof node !== 'object') return;
    const key = keys[i];
    const last = i === keys.length - 1;
    if (key === '*') {
      if (!Array.isArray(node)) return;
      node.forEach((v, idx) => {
        if (last) node[idx] = fn(v);
        else walk(v, i + 1);
      });
      return;
    }
    const rec = node as Json;
    if (!(key in rec)) return;
    if (last) rec[key] = fn(rec[key]);
    else walk(rec[key], i + 1);
  };
  walk(obj, 0);
}

/* ───────────── colors ───────────── */

const cache = new Map<string, string>();
let ctx: CanvasRenderingContext2D | null | undefined;
const HEX = /^#(?:[0-9a-f]{3}|[0-9a-f]{6})$/i;

/**
 * WebGL components parse colors themselves and only understand hex/rgb.
 * Bricks colors can be global palette variables, hsl(), oklch()…: resolve them in the
 * element's context, then normalise to #rrggbb (opaque) or rgba().
 */
export function resolveColor(value: unknown, scope: Element): unknown {
  if (typeof value !== 'string') return value;
  const v = value.trim();
  if (!v || HEX.test(v)) return v;
  // currentColor is the element's text colour: a canvas would read it as black.
  if (/^(currentcolor|inherit)$/i.test(v)) return resolveColor(getComputedStyle(scope).color || '#000', scope);
  const key = v.startsWith('var(') ? '' : v;
  if (key && cache.has(key)) return cache.get(key);

  let css = v;
  if (v.includes('var(')) {
    const probe = document.createElement('span');
    probe.style.display = 'none';
    probe.style.color = v;
    scope.appendChild(probe);
    css = getComputedStyle(probe).color || v;
    probe.remove();
  }
  if (ctx === undefined) {
    const canvas = document.createElement('canvas');
    canvas.width = canvas.height = 1;
    ctx = canvas.getContext('2d', { willReadFrequently: true });
  }
  if (!ctx) return css;
  ctx.clearRect(0, 0, 1, 1);
  ctx.fillStyle = '#000';
  ctx.fillStyle = css;
  ctx.fillRect(0, 0, 1, 1);
  const [r, g, b, a] = ctx.getImageData(0, 0, 1, 1).data;
  const out =
    a === 255
      ? `#${[r, g, b].map(n => n.toString(16).padStart(2, '0')).join('')}`
      : `rgba(${r}, ${g}, ${b}, ${Math.round((a / 255) * 1000) / 1000})`;
  if (key) cache.set(key, out);
  return out;
}

/* ───────────── nodes ───────────── */

export function toNode(value: unknown): unknown {
  if (typeof value !== 'string' || value === '') return value === '' ? undefined : value;
  // Plain text stays a string: components often measure or split it.
  if (!/[<&]/.test(value)) return value;
  return createElement(Html, { html: value }) as ReactNode;
}

/* ───────────── links ───────────── */

export function navigate(link: ActionLink) {
  const go = () => {
    if (link.newTab) window.open(link.url, '_blank', 'noopener');
    else window.location.assign(link.url);
  };
  if (link.delay && link.delay > 0) window.setTimeout(go, link.delay);
  else go();
}

/** Drops empty values so the component falls back to its own defaults. */
export function clean(props: Json): Json {
  for (const k of Object.keys(props)) {
    const v = props[k];
    if (v === undefined || v === null || v === '' || (Array.isArray(v) && v.length === 0)) delete props[k];
  }
  return props;
}
