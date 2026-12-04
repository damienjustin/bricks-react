/**
 * React Bits · Text and Animations: deeper customization.
 *
 * Merged over manifest/overrides.mjs by tools/generate.mjs (see README.md here):
 * props key by key (a key here replaces the whole key there), parts appended.
 *
 * Parts: `match` tags one JSX opening tag of the component's source at build
 * time; `selector` reaches DOM made at runtime (split letters, words) or
 * repeated elements a stable class names. Canvas and WebGL components have no
 * DOM parts: their colors and texts are props.
 */

const tags = (def = 'div', list = ['div', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'p', 'span']) => ({
  kind: 'select',
  label: 'HTML tag',
  options: list,
  default: def
});
const HEADINGS = ['h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'p', 'div', 'span'];
const ALIGN = { kind: 'select', label: 'Alignment', options: ['left', 'center', 'right'] };
const part = (key, label, match, type = 'text') => ({ key, label, match, type });
const sel = (key, label, selector, type = 'text') => ({ key, label, selector, type });
const IMG = n => `https://picsum.photos/seed/rbb${n}/800/800`;

const M = {
  /* ───────────────────────── Text animations ───────────────────────── */

  BlurText: {
    props: {
      tag: { ...tags('p', ['p', 'div', 'span', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6']), description: 'Element the text renders as, for SEO and document outline.' },
      align: { ...ALIGN, description: 'Alignment of the words. They sit in a flexible row, which the text alignment of Typography does not move.' },
      color: { kind: 'color', label: 'Text color' },
      fromColor: { kind: 'color', label: 'Start color', description: 'Color each word or letter starts from before it settles to the text color.' }
    },
    parts: [part('word', 'Words', 'style={wordStyle(w)}'), sel('piece', 'Animated pieces', '[data-blur-piece]')]
  },

  CircularText: {
    props: {
      children: { kind: 'html', label: 'Center content', description: 'Text or HTML shown in the middle of the circle. Leave empty for none.' },
      ringColor: { kind: 'color', label: 'Ring color' }
    },
    parts: [
      sel('letter', 'Letters', '.circular-text__letter > span'),
      sel('center', 'Center content', '.circular-text__center', 'box'),
      sel('ring', 'Ring', '.circular-text__line', 'surface')
    ]
  },

  CountUp: {
    parts: [sel('prefix', 'Prefix', '.count-up__prefix'), sel('suffix', 'Suffix', '.count-up__suffix')]
  },

  CurvedLoop: {
    // SVG text: Typography sets the font; its color is the Color setting (SVG fill).
    parts: [sel('text', 'Text', '.curved-loop-svg text')]
  },

  DecryptedText: {
    props: {
      scrambleColor: { kind: 'color', label: 'Scrambled letters color' }
    },
    parts: [
      part('letter', 'Letters', 'className={revealed ? className : encryptedClassName}'),
      part('glyph', 'Scrambled letters', 'style={glyphStyle(index)}')
    ]
  },

  DepthText: {
    parts: [sel('face', 'Front face', '.depth-text__face'), sel('layer', 'Depth layers', '.depth-text__layer')]
  },

  EchoText: {
    parts: [
      sel('front', 'Front text', '.echo-text__echo--front'),
      sel('echo', 'Echoes', '.echo-text__echo:not(.echo-text__echo--front)')
    ]
  },

  FallingText: {
    props: {
      // A CSS class name: technical, the highlight is styled from its part below.
      highlightClass: false
    },
    parts: [
      sel('piece', 'Words / tiles', '.falling-text__piece', 'box'),
      sel('highlight', 'Highlighted words', '.falling-text__piece[data-highlight]', 'box')
    ]
  },

  FoldText: {
    parts: [sel('piece', 'Letters / words', '.fold-text-piece')]
  },

  GlitchText: {
    parts: [
      sel('text', 'Text', '.glitch__text'),
      sel('char', 'Letters', '.glitch__char'),
      sel('slice', 'Glitch copies', '.glitch__slice')
    ]
  },

  GradientText: {
    parts: [sel('content', 'Text', '.gradient-text__content'), sel('frame', 'Frame', '.gradient-text__inner', 'surface')]
  },

  MaskedHeading: {
    props: {
      tag: { ...tags('h2', HEADINGS), description: 'Element the heading renders as, so it can carry the right semantics.' },
      src: { kind: 'media', label: 'Image or video', description: 'Media seen through the letters.' }
    }
  },

  RotatingText: {
    parts: [
      sel('box', 'Highlight block', '.text-rotate-highlight', 'box'),
      sel('letter', 'Letters', '.text-rotate-element'),
      sel('word', 'Words', '.text-rotate-word')
    ]
  },

  ScrambledText: {
    parts: [sel('char', 'Letters', '.scrambled-text p div')]
  },

  ScrollFloat: {
    props: {
      tag: { ...tags('h2', HEADINGS), description: 'Element the text renders as, for SEO and document outline.' }
    },
    parts: [sel('text', 'Text', '.scroll-float-text'), sel('char', 'Letters', '.scroll-float-char'), sel('word', 'Words', '.scroll-float-word')]
  },

  ScrollReveal: {
    props: {
      tag: { ...tags('h2', HEADINGS), description: 'Element the text renders as, for SEO and document outline.' }
    },
    parts: [sel('text', 'Text', '.scroll-reveal-text'), sel('piece', 'Words / letters', '.scroll-reveal-piece')]
  },

  ScrollVelocity: {
    props: {
      texts: { kind: 'strings', label: 'Rows', default: ['React Bits', 'Scroll Down'] },
      separator: { kind: 'text', label: 'Separator', description: 'Text placed between the copies of each row, such as ✦ or •.' },
      velocityMapping: false,
      numCopies: { kind: 'number', label: 'Copies per row', min: 1, max: 20, step: 1 }
    },
    parts: [
      sel('row', 'Rows', '.scroller', 'surface'),
      part('separator', 'Separator', 'style={gap > 0 ? { margin: `0 ${gap / 2}px` } : undefined}')
    ]
  },

  ShinyText: {
    parts: [sel('glow', 'Glow', '.shiny-text__glow')]
  },

  Shuffle: {
    parts: [sel('char', 'Letters', '.shuffle-char')]
  },

  SplitFlapText: {
    parts: [sel('tile', 'Tiles', '.split-flap-text__tile', 'surface'), sel('char', 'Characters', '.split-flap-text__char')]
  },

  SplitText: {
    parts: [sel('char', 'Letters', '.split-char'), sel('word', 'Words', '.split-word'), sel('line', 'Lines', '.split-line')]
  },

  StrokeText: {
    // SVG text: Typography sets the font; colors are the Stroke and Fill settings.
    parts: [sel('text', 'Text', '.stroke-text__svg text')]
  },

  TechText: {
    props: {
      labelBaseline: { kind: 'text', label: 'Baseline label', group: 'content', default: 'baseline', description: 'Labels of the metric lines, shown with Labels on.' },
      labelXHeight: { kind: 'text', label: 'x-height label', group: 'content', default: 'x-height' },
      labelCapHeight: { kind: 'text', label: 'Cap height label', group: 'content', default: 'cap height' },
      labelAscender: { kind: 'text', label: 'Ascender label', group: 'content', default: 'ascender' },
      labelDescender: { kind: 'text', label: 'Descender label', group: 'content', default: 'descender' }
    }
  },

  TextCursor: {
    parts: [sel('item', 'Trail texts', '.text-cursor__item')]
  },

  TextLoop: {
    parts: [sel('text', 'Text', '.text-loop-text')]
  },

  TextPressure: {
    props: {
      tag: { ...tags('h1', HEADINGS), description: 'Element the title renders as, for SEO and document outline.' }
    },
    parts: [
      part('title', 'Title', 'className={`text-pressure-title'),
      sel('char', 'Letters', '.text-pressure-title > span')
    ]
  },

  TextType: {
    parts: [
      sel('prefix', 'Prefix', '.text-type__prefix'),
      sel('char', 'Typed text', '.text-type__char'),
      sel('selected', 'Selected letters', '.text-type__char--selected', 'box'),
      sel('cursor', 'Cursor', '.text-type__cursor', 'box')
    ]
  },

  TrueFocus: {
    props: {
      sentence: { kind: 'text', label: 'Sentence', default: 'True Focus' },
      separator: { kind: 'text', label: 'Word separator', description: 'Splits the sentence into the pieces that take focus in turn. A space by default.' },
      align: { ...ALIGN, description: 'Alignment of the words. Centered by default.' },
      gap: { kind: 'text', label: 'Space between words', placeholder: '1em', description: 'Any CSS length; a number is in pixels.' }
    },
    parts: [
      sel('word', 'Words', '.focus-word'),
      sel('active', 'Focused word', '.focus-word.active'),
      sel('corner', 'Brackets', '.focus-frame .corner', 'surface'),
      sel('box', 'Box / underline', '.focus-box, .focus-underline', 'surface'),
      sel('highlight', 'Highlight', '.focus-highlight', 'surface')
    ]
  },

  VariableProximity: {
    parts: [sel('letter', 'Letters', '.variable-proximity [data-word] > span')]
  },

  /* ───────────────────────── Animations ───────────────────────── */

  CursorGrid: { parts: [sel('content', 'Content area', '.cursor-grid__content', 'box')] },
  GlowCursor: { parts: [sel('content', 'Content area', '.glow-cursor__content', 'box')] },
  ShapeBlur: { parts: [sel('content', 'Content area', '.shape-blur__content', 'box')] },
  SwarmCursor: { parts: [sel('content', 'Content area', '.swarm-cursor-content', 'box')] },

  StarBorder: {
    props: {
      href: { kind: 'link', label: 'Link', description: 'Used when HTML tag is "a": the whole button becomes this link.' },
      as: { kind: 'select', label: 'HTML tag', options: ['div', 'button', 'a', 'span', 'section'], default: 'div' }
    }
  },

  ImageTrail: {
    parts: [sel('image', 'Images', '.content__img', 'surface')]
  },

  LogoLoop: {
    props: {
      // Same fields as manifest/overrides.mjs, now prefilled with the demo wordmarks so they can be edited.
      logos: {
        kind: 'items',
        label: 'Logos',
        title: 'title',
        description: 'Each logo is an image, an icon or a text wordmark. Title shows as a label or caption (see Labels) and names the link.',
        fields: {
          src: { type: 'image', label: 'Logo image' },
          node: { type: 'icon', label: '…or icon' },
          text: { type: 'text', label: '…or text' },
          title: { type: 'text', label: 'Title' },
          alt: { type: 'text', label: 'Alt text' },
          href: { type: 'link', label: 'Link' },
          hoverColor: { type: 'color', label: 'Hover color' }
        },
        default: ['React', 'Next.js', 'TypeScript', 'Tailwind', 'Bricks', 'WordPress'].map(text => ({ text, title: text }))
      }
    },
    parts: [
      sel('item', 'Logos', '.logoloop__item', 'box'),
      sel('image', 'Logo images', '.logoloop__node img', 'surface'),
      sel('wordmark', 'Text logos', '.rbb-wordmark'),
      sel('label', 'Labels', '.logoloop__label'),
      sel('tip', 'Captions', '.logoloop__tip', 'box')
    ]
  },

  OrbitImages: {
    props: {
      images: { kind: 'images', label: 'Images', demo: [1, 2, 3, 4, 5, 6].map(n => IMG(n + 20)) },
      altPrefix: { kind: 'text', label: 'Alt text prefix', default: 'Orbiting image', description: 'Alt text of the images, followed by their number.' },
      centerContent: { kind: 'html', label: 'Center content', description: 'Text or HTML shown in the middle of the orbit.' }
    },
    parts: [
      sel('image', 'Images', '.orbit-image', 'surface'),
      sel('center', 'Center content', '.orbit-center-content', 'box')
    ]
  },

  PixelSwap: {
    parts: [
      sel('first', 'First content', '.pixel-swap__layer:nth-child(1)', 'surface'),
      sel('second', 'Second content', '.pixel-swap__layer:nth-child(2)', 'surface')
    ]
  },

  PixelTransition: {
    parts: [
      sel('first', 'First content', '.pixelated-image-card__default', 'surface'),
      sel('second', 'Second content', '.pixelated-image-card__active', 'surface')
    ]
  },

  ScrollExpand: {
    props: {
      titleTag: { ...tags('div', ['div', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'p', 'span']), label: 'Title tag', description: 'Element the title renders as, for SEO and document outline.' },
      alt: { kind: 'text', label: 'Alt text' }
    },
    parts: [
      sel('title', 'Title', '.scroll-expand__title'),
      sel('hint', 'Scroll hint', '.scroll-expand__hint', 'box'),
      sel('overlay', 'Content overlay', '.scroll-expand__overlay', 'surface'),
      sel('scrim', 'Scrim', '.scroll-expand__scrim', 'surface')
    ]
  },

  TargetCursor: {
    props: {
      label: { kind: 'text', label: 'Default label', description: 'Shown next to the cursor on targets that have no data-cursor-label attribute. Needs Show label.' }
    }
  }
};

/* Clearer labels for props whose names read poorly once split into words. */
const DPR = { kind: 'number', label: 'Pixel ratio', min: 0.5, max: 3, step: 0.25, description: 'Resolution of the canvas. Leave empty to follow the screen (capped for speed).' };
const SRC = (label, def) => ({ kind: 'image', label, ...(def ? { default: def } : {}) });
const UNSPLASH = {
  DitherVeil: 'https://images.unsplash.com/photo-1737071371043-761e02b1ef95?q=80&w=1400&auto=format&fit=crop',
  HalftoneReveal: 'https://images.unsplash.com/photo-1693250707557-a846a014b321?q=80&w=1400&auto=format&fit=crop',
  RippleDistortion:
    'https://images.unsplash.com/photo-1782977389500-dd7adad33ebe?q=80&w=3416&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D'
};
const FPS = { kind: 'number', label: 'Frames per second' };
const Z = { kind: 'number', label: 'Stacking order (z-index)' };
const LABELS = {
  ASCIIText: { asciiFontSize: { kind: 'number', label: 'Character cell size' } },
  CountUp: { startWhen: { kind: 'bool', label: 'Allowed to start', default: true } },
  DecryptedText: { useOriginalCharsOnly: { kind: 'bool', label: 'Scramble with the text’s own letters' } },
  FallingText: { mouseConstraintStiffness: { kind: 'number', label: 'Drag stiffness' } },
  FuzzyText: { fps: FPS },
  RotatingText: {
    animatePresenceMode: { kind: 'select', label: 'Swap mode', options: ['wait', 'sync'], labels: { wait: 'One after the other', sync: 'At the same time' }, default: 'wait' },
    animatePresenceInitial: { kind: 'bool', label: 'Animate the first text' }
  },
  Shuffle: { maxDelay: { kind: 'number', label: 'Random delay (max)' } },
  TextType: {
    variableSpeed: {
      kind: 'struct',
      fields: { min: { type: 'number', label: 'Random typing delay min (ms)' }, max: { type: 'number', label: 'Random typing delay max (ms)' } }
    }
  },
  Cubes: { dpr: DPR },
  CursorGrid: { dpr: DPR },
  DitherVeil: { src: SRC('Image', UNSPLASH.DitherVeil) },
  ElasticMesh: { src: SRC('Shape image (SVG or PNG)'), dpr: DPR },
  ElectricLogo: { src: SRC('Logo (SVG or PNG)') },
  GhostCursor: { zIndex: Z },
  GradualBlur: { zIndex: Z },
  HalftoneReveal: { src: SRC('Image', UNSPLASH.HalftoneReveal) },
  LaserFlow: { dpr: DPR },
  LogoLoop: { tiltX: { kind: 'number', label: 'Tilt back / forward' }, tiltY: { kind: 'number', label: 'Turn sideways' } },
  Magnet: {
    spring: {
      kind: 'struct',
      fields: {
        stiffness: { type: 'number', label: 'Spring stiffness', default: 170 },
        damping: { type: 'number', label: 'Spring damping', default: 16 },
        mass: { type: 'number', label: 'Spring mass', default: 1 }
      }
    }
  },
  MetaBalls: { dpr: DPR },
  MetallicPaint: { imageSrc: SRC('Logo image'), dpr: DPR },
  NeonLogo: { src: SRC('Logo image'), dpr: DPR },
  Noise: { fps: FPS, zIndex: Z },
  PixelTrail: { imageSrc: SRC('Image'), dpr: DPR },
  PixelTransition: { fps: { ...FPS, description: 'Steps per second of the pixel animation. 0 keeps it smooth.' } },
  Ribbons: { dpr: DPR },
  RippleDistortion: { src: SRC('Image', UNSPLASH.RippleDistortion) },
  ShapeBlur: { src: SRC('Shape image (SVG or PNG)') },
  SplashCursor: { zIndex: Z },
  StickerPeel: {
    imageSrc: { kind: 'image', label: 'Sticker image', fallback: 'https://picsum.photos/seed/rbb43/800/800' },
    peelBackHoverPct: { kind: 'number', label: 'Peel on hover (%)', min: 0, max: 100, step: 1 },
    peelBackActivePct: { kind: 'number', label: 'Peel while pressed (%)', min: 0, max: 100, step: 1 },
    dpr: DPR
  },
  SwarmCursor: { dpr: DPR },
  ScrollExpand: { src: { kind: 'media', label: 'Media' } }
};

for (const [name, props] of Object.entries(LABELS)) {
  M[name] = { ...(M[name] || {}), props: { ...(M[name]?.props || {}), ...props } };
}

export default M;
