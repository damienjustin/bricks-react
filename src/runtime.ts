/**
 * Front-end loader (~2 KB). No React here: it only finds React Bits elements,
 * waits until they approach the viewport, then loads the React core and the
 * one component chunk each element needs.
 */
import type { RbbConfig } from './types';

const config: RbbConfig = window.rbbConfig || {};
if (config.builder) document.documentElement.classList.add('rbb-builder');
const SELECTOR = '[data-rbb]';

type Core = typeof import('./core');
let core: Promise<Core> | null = null;
const loadCore = () => (core ||= import('./core'));

const reduced =
  config.reducedMotion === 'static' && !config.builder && window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;

function run(el: HTMLElement) {
  loadCore()
    .then(c => c.mount(el))
    .catch(e => console.error('[React Bits] Failed to start', e));
}

const io =
  'IntersectionObserver' in window && !config.builder
    ? new IntersectionObserver(
        entries => {
          for (const entry of entries) {
            if (!entry.isIntersecting) continue;
            io!.unobserve(entry.target);
            run(entry.target as HTMLElement);
          }
        },
        { rootMargin: config.lazyMargin || '300px 0px' }
      )
    : null;

function queue(el: HTMLElement) {
  if (el.hasAttribute('data-rbb-state')) return;
  if (reduced && el.getAttribute('data-rbb-motion') !== 'keep') {
    el.setAttribute('data-rbb-state', 'static');
    el.classList.add('rbb--static');
    return;
  }
  el.setAttribute('data-rbb-state', 'pending');
  if (!io || el.getAttribute('data-rbb-load') === 'eager') run(el);
  else io.observe(el);
}

function scan(root: ParentNode = document) {
  if (root instanceof HTMLElement && root.matches(SELECTOR)) queue(root);
  root.querySelectorAll<HTMLElement>(SELECTOR).forEach(queue);
}

/* Elements added later (builder canvas, AJAX query loops, popups) and removed ones. */
let pending: MutationRecord[] = [];
let scheduled = false;

function flush() {
  scheduled = false;
  const records = pending;
  pending = [];
  let removed = false;
  for (const r of records) {
    if (r.type === 'attributes') {
      const el = r.target as HTMLElement;
      if (el.getAttribute('data-rbb-state') === 'mounted') void loadCore().then(c => c.refresh(el));
      continue;
    }
    r.addedNodes.forEach(n => {
      if (n.nodeType === 1 && ((n as Element).matches(SELECTOR) || (n as Element).firstElementChild)) scan(n as Element);
    });
    if (r.removedNodes.length) removed = true;
  }
  if (removed && core) void core.then(c => c.sweep());
}

new MutationObserver(records => {
  pending.push(...records);
  if (!scheduled) {
    scheduled = true;
    requestAnimationFrame(flush);
  }
}).observe(document.documentElement, { childList: true, subtree: true, attributes: true, attributeFilter: ['data-rbb-props'] });

window.ReactBitsBricks = {
  mount: scan,
  unmount: el => void loadCore().then(c => c.unmount(el)),
  refresh: el => void loadCore().then(c => c.refresh(el))
};
// Bricks calls the functions listed in an element's $scripts after rendering it in the builder.
window.rbbMount = () => scan();

if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', () => scan());
else scan();
