/**
 * Hyperiux effects: what manifest/hyperiux.json (read from their registry)
 * needs to sit well in a Bricks page. Same keys as manifest/overrides.mjs,
 * plus:
 *   height  default of the Height setting (see Markup::height)
 *   setup   modules of src/hyperiux imported before the effect
 *   fixed   props always passed (classes compiled for that effect)
 */

/* Repeater fields */
const F = {
  text: label => ({ type: 'text', label }),
  area: label => ({ type: 'textarea', label }),
  image: (label = 'Image') => ({ type: 'image', label }),
  color: label => ({ type: 'color', label }),
  bool: label => ({ type: 'checkbox', label })
};
const items = (fields, extra = {}) => ({ kind: 'items', fields, ...extra });
const content = text => [{ name: 'block', label: 'Content', children: [{ name: 'text-basic', settings: { text } }] }];

/* Hidden: Tailwind classes, callbacks, objects of the demo page. */
const HIDE = { className: false, imageClassName: false, cardClassName: false, style: false, onClick: false, onClose: false, onComplete: false, onImageShow: false };

/** Effects drawn over the whole window (position: fixed), kept inside their element. */
const contained = { layout: 'fill', height: '100%' };

export default {
  /* Backgrounds: Bricks children sit over them (background layout). */
  HxArcLight: { props: { ...HIDE, children: false } },
  HxAsciiBand: { props: { ...HIDE, children: false } },
  HxAuroraRibbon: { props: { ...HIDE, children: false } },
  HxMossGrid: { props: { ...HIDE, children: false } },
  HxOpalFlow: { props: { ...HIDE, children: false } },
  HxDotTransition: { props: { ...HIDE, images: { kind: 'images', label: 'Images' } } },
  HxDottedGrid: { props: HIDE },

  /* Buttons */
  HxArrowFillButton: { props: { href: { kind: 'link' } } },
  HxLinkButton: { props: { href: { kind: 'link' } } },
  HxScrambleLinkButton: { props: { href: { kind: 'link' } } },
  HxMetallicButton: { props: HIDE },
  HxShinyButton: { props: HIDE },

  /* Carousels: their item lists (empty: the built-in demo images). */
  HxArcFlowCarousel: {
    props: {
      ...HIDE,
      items: items({ src: F.image(), alt: F.text('Alt text'), label: F.text('Label'), title: F.text('Title'), description: F.area('Description') }, { title: 'title' })
    }
  },
  HxEllipseCarousel: {
    props: {
      ...HIDE,
      items: items({ src: F.image(), alt: F.text('Alt text'), title: F.text('Title'), subtitle: F.text('Subtitle'), bgColor: F.color('Card color'), textColor: F.color('Text color') }, { title: 'title' })
    }
  },
  HxOrbitFlipSlider: { props: { items: items({ image: F.image(), alt: F.text('Alt text') }, { title: 'alt', autoId: 'id' }) } },
  HxParallaxStripSlider: { props: { ...HIDE, slides: items({ src: F.image(), title: F.text('Title'), chapter: F.text('Chapter') }, { title: 'title' }) } },
  HxPortalCarousel: {
    slots: { mode: 'wrap' },
    children: [],
    props: { ...HIDE, children: false, images: items({ src: F.image(), title: F.text('Title'), alt: F.text('Alt text') }, { title: 'title' }) }
  },
  HxDimensionalSwitchSlider: { props: HIDE },

  /* Components */
  HxAnimatedButton: { props: HIDE },
  HxAnimatedCheckboxGroup: {
    props: { options: items({ label: F.text('Label'), description: F.text('Description'), accent: F.color('Accent'), disabled: F.bool('Disabled') }, { title: 'label', autoId: 'value' }) }
  },
  HxAnimatedRadioGroup: {
    props: { options: items({ label: F.text('Label'), description: F.text('Description'), accent: F.color('Accent'), disabled: F.bool('Disabled') }, { title: 'label', autoId: 'value' }) }
  },
  HxAnimatedDatePicker: { props: HIDE },
  HxAnimatedDialog: { props: HIDE },
  HxAnimatedDrawer: { props: HIDE },
  HxAnimatedDropdownMenu: { props: HIDE },
  HxAnimatedInputOtp: { props: HIDE },
  HxAnimatedMenubar: { props: HIDE },
  HxAnimatedSidebar: { props: HIDE },
  HxAnimatedSkeleton: { props: HIDE },
  HxAnimatedSwitch: { props: HIDE },
  HxGooeyCounter: contained,
  HxGsapFlipCard: {
    props: {
      ...HIDE,
      items: items({ image: F.image(), alt: F.text('Alt text'), title: F.text('Title'), caption: F.text('Caption'), meta: F.text('Meta'), description: F.area('Description') }, { title: 'title', autoId: 'id' })
    }
  },
  HxTimeline: { props: { imageUrl: { kind: 'image', label: 'Image' } } },

  /* Cursor */
  HxDottedTrail: { slots: { mode: 'wrap' }, children: [], props: { ...HIDE, children: false } },
  HxLiquidGlassCursor: {
    layout: 'fill',
    slots: { mode: 'wrap' },
    children: content('Move the pointer over this area'),
    fixed: { className: 'rbb-hx-fill' },
    props: { ...HIDE, children: false }
  },
  HxPhantomImageTrail: {
    props: {
      ...HIDE,
      images: items({ src: F.image(), alt: F.text('Alt text') }, { title: 'alt' }),
      popEase: { kind: 'text' },
      idlePopEase: { kind: 'text' },
      fadeEase: { kind: 'text' }
    }
  },
  HxPixelatedImageEffect: { props: { ...HIDE, src: { kind: 'image', label: 'Image' } } },

  /* Loaders */
  HxNumericTunnel: { setup: ['troika-font'] },
  HxStackLoader: { props: HIDE },

  /* Navigation: their menus are part of the demo (navConfig objects). */
  HxElevateNavbar: { props: { navConfig: false } },
  HxImmersiveFullScreenNav: { props: { navConfig: false, navContent: false } },

  /* Scroll */
  HxImagePixelReveal: {
    layout: 'fill',
    slots: { mode: 'wrap' },
    children: [],
    fixed: { className: 'rbb-hx-fill' },
    props: { ...HIDE, children: false, imageSrc: { kind: 'image', label: 'Image' } }
  },

  /* Text */
  HxChromaticText: { props: HIDE },
  HxDepthFlipText: { props: HIDE },
  HxDropText: { props: HIDE },
  HxFlickeringText: { props: HIDE },
  HxFocusText: { props: HIDE },
  HxGlowingText: { props: HIDE },
  HxPixelTextFill: { props: { ...HIDE, id: false } },
  HxRectangularTextReveal: { layout: 'text', props: { ...HIDE, children: { kind: 'textarea', label: 'Text', default: 'Rectangular text reveal in motion.' } } },
  HxTypingText: { props: HIDE },
  HxVariableTextProximity: { props: HIDE },

  /* Transitions: one per site, in the footer or header template. */
  HxBlockTransition: { props: { children: false } },
  HxChessGridTransition: { props: { children: false } },

  /* WebGL */
  HxFractalGlass: {
    ...contained,
    props: { imageSrc: { kind: 'image', label: 'Image' }, videoSrc: { kind: 'text', label: 'Video URL' } }
  },
  HxInteractiveBlurReveal: {
    ...contained,
    props: { ...HIDE, iChannel0: { kind: 'image', label: 'Image' }, iChannel1: false }
  }
};
