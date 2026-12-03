/**
 * GPU saver: WebGL animations scrolled out of view stop drawing.
 *
 * Most components run their own render loop forever, even far below the
 * fold. Here the draw calls of a canvas whose element is out of view are
 * skipped, which keeps the GPU (and the battery) idle without touching the
 * components. Only continuous loops are affected: an isolated redraw (after a
 * resize, say) always goes through, so on-demand renders never go stale.
 * Canvases fixed to the viewport (cursor effects) are never skipped.
 */
type Owner = HTMLElement & { __rbbOff?: boolean; __rbbSeen?: number; __rbbPassUntil?: number; __rbbWatched?: boolean };
type Ctx = (WebGLRenderingContext | WebGL2RenderingContext) & { __rbbOwner?: Owner | null };

const MARGIN = '200px 0px';
/** Draw calls closer than this belong to a running loop. */
const LOOP_GAP = 100;
/** After an isolated redraw, the rest of that frame's draw calls go through too. */
const FRAME = 8;

let io: IntersectionObserver | null = null;

function watch(owner: Owner) {
  if (owner.__rbbWatched) return;
  owner.__rbbWatched = true;
  io ||= new IntersectionObserver(
    entries => {
      for (const e of entries) (e.target as Owner).__rbbOff = !e.isIntersecting;
    },
    { rootMargin: MARGIN }
  );
  io.observe(owner);
}

function ownerOf(ctx: Ctx): Owner | null {
  if (ctx.__rbbOwner !== undefined) return ctx.__rbbOwner;
  const canvas = ctx.canvas;
  if (typeof HTMLCanvasElement === 'undefined' || !(canvas instanceof HTMLCanvasElement)) return (ctx.__rbbOwner = null);
  if (!canvas.isConnected) return null; // decided once the canvas is in the page
  let owner: Owner | null = null;
  for (let n: HTMLElement | null = canvas; n; n = n.parentElement) {
    if (n.hasAttribute('data-rbb')) {
      owner = n as Owner;
      break;
    }
    if (getComputedStyle(n).position === 'fixed') break;
  }
  // Roots without a box of their own (cursors, overlays) can't be observed.
  if (owner && getComputedStyle(owner).display === 'contents') owner = null;
  if (owner) watch(owner);
  return (ctx.__rbbOwner = owner);
}

function skip(ctx: Ctx): boolean {
  const owner = ownerOf(ctx);
  if (!owner || !owner.__rbbOff) return false;
  const now = performance.now();
  const last = owner.__rbbSeen ?? -Infinity;
  owner.__rbbSeen = now;
  if (now < (owner.__rbbPassUntil ?? 0)) return false;
  if (now - last < LOOP_GAP) return true;
  owner.__rbbPassUntil = now + FRAME;
  return false;
}

const METHODS = ['drawArrays', 'drawElements', 'drawArraysInstanced', 'drawElementsInstanced', 'drawRangeElements'] as const;

function patch(proto: object) {
  const p = proto as Record<string, unknown>;
  for (const name of METHODS) {
    const original = p[name];
    if (typeof original !== 'function') continue;
    p[name] = function (this: Ctx, ...args: unknown[]) {
      if (skip(this)) return;
      return (original as (...a: unknown[]) => unknown).apply(this, args);
    };
  }
}

let installed = false;
export function installGpuSaver(): void {
  if (installed || typeof window === 'undefined' || !('IntersectionObserver' in window)) return;
  installed = true;
  if (typeof WebGLRenderingContext !== 'undefined') patch(WebGLRenderingContext.prototype);
  if (typeof WebGL2RenderingContext !== 'undefined') patch(WebGL2RenderingContext.prototype);
}
