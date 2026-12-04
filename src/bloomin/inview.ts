/** Calls back once the element is far enough into the viewport (or at once in the builder). */
export function whenInView(el: Element, cb: (visible: boolean) => void, { threshold = 0.25, once = true } = {}) {
  if (window.rbbConfig?.builder || !('IntersectionObserver' in window)) {
    cb(true);
    return () => {};
  }
  const io = new IntersectionObserver(
    ([entry]) => {
      if (entry.isIntersecting) {
        cb(true);
        if (once) io.disconnect();
      } else if (!once) cb(false);
    },
    { threshold }
  );
  io.observe(el);
  return () => io.disconnect();
}
