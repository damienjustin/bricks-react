/**
 * Controlled-state props: Bricks never sends an unchecked checkbox, so they
 * arrive as false and freeze the component (clicks do nothing). Hidden; the
 * starting state has its own setting where the component offers one.
 */
export default {
  Folder: { props: { open: false } },
  PixelSwap: { props: { active: false } },
  TiltedCard: { props: { flipped: false } }
};
