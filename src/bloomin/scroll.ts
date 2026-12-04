/** Page scroll progress (0 to 1), calling back once per frame while the page scrolls. */
export function onScrollProgress(cb: (progress: number, y: number) => void) {
  let frame = 0;
  // Dashboard preview, a page with nothing to scroll: show the element half-way.
  const demo = document.documentElement.classList.contains('rbb-preview');
  const read = () => {
    frame = 0;
    const max = document.documentElement.scrollHeight - window.innerHeight;
    if (demo && max <= 0) return cb(0.6, Number.MAX_SAFE_INTEGER);
    cb(max > 0 ? Math.min(1, Math.max(0, window.scrollY / max)) : 0, window.scrollY);
  };
  const schedule = () => {
    if (!frame) frame = requestAnimationFrame(read);
  };
  read();
  window.addEventListener('scroll', schedule, { passive: true });
  window.addEventListener('resize', schedule);
  return () => {
    cancelAnimationFrame(frame);
    window.removeEventListener('scroll', schedule);
    window.removeEventListener('resize', schedule);
  };
}
