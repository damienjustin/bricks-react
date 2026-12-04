/**
 * Hand-written knowledge the automatic prop mapping cannot guess.
 *
 * Per component:
 *   layout   text | block | inline | fill | background | cursor | overlay
 *   slots    how Bricks child elements reach React:
 *              { mode: 'wrap' }                     all children become `children`
 *              { mode: 'list', prop: 'cards' }      each child becomes one array entry
 *              { mode: 'named', props: [...] }      child N goes to prop N
 *   children default Bricks children inserted with the element (nestable only)
 *   adapter  true when src/adapters/<Name>.tsx wraps the component
 *   action   callback prop fired when the visitor "uses" the element; adds a Link control
 *   props    per prop: false to hide it, or a control spec ({ kind, ... }) replacing the guess
 */

const IMG = n => `https://picsum.photos/seed/rbb${n}/800/800`;

const block = (text = 'Drop any Bricks element here') => [
  {
    name: 'block',
    label: 'Content',
    children: [{ name: 'text-basic', settings: { text } }]
  }
];
const imageChild = (n, label = 'Image') => ({
  name: 'image',
  label,
  settings: { image: { url: IMG(n), external: true }, _width: '100%' }
});

const childrenText = (def, label = 'Text') => ({ kind: 'children', label, default: def });
const icon = (label = 'Icon') => ({ kind: 'icon', label });
const html = (label, def) => ({ kind: 'html', label, default: def });
const tags = (def = 'div', list = ['div', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'p', 'span']) => ({
  kind: 'select',
  options: list,
  default: def
});
const items = (fields, extra = {}) => ({ kind: 'items', fields, ...extra });
const part = (key, label, match, type = 'text') => ({ key, label, match, type });
const BLEND = [
  'normal', 'multiply', 'screen', 'overlay', 'darken', 'lighten', 'color-dodge', 'color-burn',
  'hard-light', 'soft-light', 'difference', 'exclusion', 'hue', 'saturation', 'color', 'luminosity'
];

/* Repeater field shorthands */
const F = {
  text: label => ({ type: 'text', label }),
  area: label => ({ type: 'textarea', label }),
  image: (label = 'Image') => ({ type: 'image', label }),
  link: (label = 'Link') => ({ type: 'link', label }),
  color: label => ({ type: 'color', label }),
  number: label => ({ type: 'number', label }),
  bool: label => ({ type: 'checkbox', label }),
  icon: (label = 'Icon') => ({ type: 'icon', label }),
  select: (label, options) => ({ type: 'select', label, options })
};

import hyperiux from './hyperiux-overrides.mjs';

export default {
  /* ───────────────────────── Text animations ───────────────────────── */
  DecryptedText: { props: { text: { kind: 'text', default: 'Hover me to decrypt!' } } },
  BlurText: { props: { animationFrom: false, animationTo: false, easing: false } },
  CircularText: { props: { children: false, text: { kind: 'text', default: 'REACT*BITS*COMPONENTS*' } } },
  CountUp: { props: { to: { kind: 'number', default: 100 } } },
  Shuffle: { props: { text: { kind: 'text', default: 'React Bits' }, textAlign: { kind: 'select', options: ['left', 'center', 'right', 'justify'] } } },
  EchoText: { props: { tint: { kind: 'color' } } },
  FallingText: {
    layout: 'fill',
    props: {
      text: { kind: 'text', default: 'Hover here and watch every word drop. Then grab them and throw them around.' },
      highlightWords: { kind: 'strings', label: 'Highlighted words', default: ['drop', 'throw'] }
    }
  },
  FuzzyText: { props: { children: childrenText('404') } },
  GlitchText: { props: { children: childrenText('React Bits') } },
  ShinyText: { props: { text: { kind: 'text', default: 'Just some shiny text!' } } },
  GradientText: { props: { children: childrenText('Add a splash of color!') } },
  RotatingText: {
    props: {
      initial: false,
      animate: false,
      exit: false,
      transition: false,
      texts: { kind: 'strings', label: 'Words', default: ['React', 'Bits', 'Is', 'Cool!'] }
    }
  },
  ScrambledText: {
    props: {
      children: childrenText(
        'Once you hover over me, you will see the effects in action! You can customize the radius, speed, and scramble characters.'
      )
    }
  },
  ScrollFloat: { props: { children: childrenText('React Bits') } },
  ScrollReveal: {
    props: {
      children: childrenText(
        'When does a man die? When he is hit by a bullet? No! When he suffers a disease? No! When he ate a soup made out of a poisonous mushroom? No! A man dies when he is forgotten!'
      )
    }
  },
  ScrollVelocity: {
    props: {
      texts: { kind: 'strings', label: 'Rows', default: ['React Bits', 'Scroll Down'] },
      separator: { kind: 'text' },
      velocityMapping: false
    }
  },
  SplitText: { props: { from: false, to: false, textAlign: { kind: 'select', options: ['left', 'center', 'right', 'justify'] } } },
  TextCursor: { layout: 'fill' },
  TextPressure: {
    layout: 'fill',
    props: { fontUrl: { kind: 'text', description: 'Stylesheet of another variable font, with width and weight axes. Leave empty to use Roboto Flex, shipped with the plugin (nothing is loaded from Google).' } }
  },
  TextType: {
    props: {
      text: { kind: 'strings', label: 'Sentences', default: ['Text typing effect', 'for your websites', 'Happy coding!'] },
      as: tags('div'),
      cursorCharacter: { kind: 'text' }
    }
  },
  VariableProximity: { props: { label: { kind: 'textarea', default: 'Move your cursor across this text' } } },
  ASCIIText: { layout: 'fill' },
  ParticleText: { layout: 'fill' },
  MetallicPaint: { layout: 'fill' },
  CurvedLoop: { layout: 'block' },
  // Measures its text with its own Font size: Text style would break the loop.
  TextLoop: { layout: 'block', textStyle: false },
  WarpText: { layout: 'block' },

  /* ───────────────────────── Animations ───────────────────────── */
  AnimatedContent: { layout: 'block', slots: { mode: 'wrap' }, children: block('I animate into view'), props: { container: false, scrub: { kind: 'smart' } } },
  FadeContent: { layout: 'block', slots: { mode: 'wrap' }, children: block('I fade into view'), props: { container: false, blur: { kind: 'smart' }, scrub: { kind: 'smart' } } },
  ClickSpark: { layout: 'block', slots: { mode: 'wrap' }, children: block('Click anywhere in here'), props: { sparkColor: { kind: 'color' } } },
  ElectricBorder: { layout: 'inline', slots: { mode: 'wrap' }, children: block('Electric border') },
  GlareHover: { layout: 'inline', slots: { mode: 'wrap' }, children: block('Hover me') },
  Magnet: { layout: 'inline', slots: { mode: 'wrap' }, children: block('Star React Bits on GitHub!') },
  StarBorder: { layout: 'inline', slots: { mode: 'wrap' }, children: block('Star Border'), props: { as: tags('div', ['div', 'button', 'a', 'span', 'section']) } },
  CursorGrid: { layout: 'fill', slots: { mode: 'wrap' }, children: block('Move your cursor') },
  GlowCursor: { layout: 'fill', slots: { mode: 'wrap' }, children: block('Move your cursor') },
  SwarmCursor: { layout: 'fill', slots: { mode: 'wrap' }, children: block('Move your cursor') },
  ShapeBlur: { layout: 'fill', slots: { mode: 'wrap' }, children: [] },
  ScrollExpand: { layout: 'fill', slots: { mode: 'wrap' }, children: block('Content revealed after the media expands'), props: { src: { kind: 'media' } } },
  PixelSwap: {
    layout: 'block',
    slots: { mode: 'named', props: ['firstContent', 'secondContent'] },
    children: [imageChild(11, 'First content'), imageChild(12, 'Second content')]
  },
  PixelTransition: {
    layout: 'block',
    slots: { mode: 'named', props: ['firstContent', 'secondContent'] },
    children: [imageChild(13, 'First content'), imageChild(14, 'Second content')]
  },
  ImageTrail: { layout: 'fill', props: { items: { kind: 'images', label: 'Images', demo: [1, 2, 3, 4, 5, 6, 7, 8].map(n => IMG(n + 10)) } } },
  LaserFlow: { layout: 'fill', props: { surfaceRef: false } },
  LogoLoop: {
    layout: 'block',
    adapter: true,
    props: {
      renderItem: false,
      logos: items(
        { src: F.image('Logo image'), node: F.icon('…or icon'), text: F.text('…or text'), title: F.text('Title'), alt: F.text('Alt text'), href: F.link(), hoverColor: F.color('Hover color') },
        { title: 'title' }
      )
    }
  },
  OrbitImages: { layout: 'block', props: { images: { kind: 'images', label: 'Images', demo: [1, 2, 3, 4, 5, 6].map(n => IMG(n + 20)) }, centerContent: html('Center content') } },
  PixelTrail: { layout: 'fill', props: { gooeyFilter: false, easingFunction: false } },
  StickerPeel: { layout: 'fill', props: { initialPosition: false, imageSrc: { kind: 'image', fallback: IMG(43) } } },
  GradualBlur: { layout: 'overlay', props: { container: false } },
  Noise: { layout: 'overlay' },
  Crosshair: { layout: 'cursor', props: { containerRef: false } },
  TargetCursor: { layout: 'cursor', props: { container: false } },
  BlobCursor: { layout: 'cursor' },
  GhostCursor: { layout: 'cursor', props: { mixBlendMode: { kind: 'select', options: BLEND } } },
  SplashCursor: { layout: 'cursor' },
  ElectricLogo: { layout: 'fill', props: { onRender: false } },

  /* ───────────────────────── Components ───────────────────────── */
  AccordionGallery: { props: { items: items({ image: F.image(), label: F.text('Label'), link: F.link(), alt: F.text('Alt text') }, { title: 'label' }) } },
  AnimatedList: {
    props: {
      renderItem: false,
      items: items({ title: F.text('Title'), description: F.text('Description'), meta: F.text('Meta'), image: F.image(), icon: F.icon() }, { title: 'title' })
    }
  },
  BorderGlow: { layout: 'inline', slots: { mode: 'wrap' }, children: block('Border Glow') },
  BounceCards: { props: { images: { kind: 'images', label: 'Images', demo: [1, 2, 3, 4, 5].map(n => IMG(n + 30)) }, transformStyles: { kind: 'strings', label: 'Card transforms' } } },
  // Text shown only once opened or hovered: keep Text style although the check sees none.
  BubbleMenu: {
    textStyle: true,
    layout: 'fill',
    props: {
      logo: { kind: 'image', label: 'Logo', fallback: 'assets/img/logo-dark.svg' },
      items: items(
        { label: F.text('Label'), href: F.link(), ariaLabel: F.text('Aria label'), rotation: F.number('Rotation'), hoverBg: { ...F.color('Hover background'), path: 'hoverStyles.bgColor' }, hoverText: { ...F.color('Hover text'), path: 'hoverStyles.textColor' } },
        { title: 'label' }
      )
    }
  },
  CardNav: {
    layout: 'block',
    props: {
      logo: { kind: 'image', label: 'Logo' },
      linkComponent: false,
      open: false,
      items: items(
        { label: F.text('Label'), description: F.text('Description'), bgColor: F.color('Background'), textColor: F.color('Text color'), links: { type: 'linklist', label: 'Links (one per line: Label | URL)' } },
        { title: 'label' }
      ),
      cta: { kind: 'struct', fields: { label: { type: 'text', label: 'CTA label' }, href: { type: 'link', label: 'CTA link' } } }
    }
  },
  CardSwap: {
    props: {
      children: false,
      ref: false,
      items: items({ title: F.text('Title'), image: F.image(), icon: F.icon(), alt: F.text('Alt text') }, { title: 'title' })
    }
  },
  Carousel: { props: { items: items({ title: F.text('Title'), description: F.text('Description'), image: F.image(), icon: F.icon(), alt: F.text('Alt text') }, { title: 'title' }) } },
  ChromaGrid: {
    props: {
      items: items(
        { image: F.image(), title: F.text('Title'), subtitle: F.text('Subtitle'), url: F.link(), accent: F.color('Accent'), borderColor: F.color('Border color'), alt: F.text('Alt text') },
        { title: 'title' }
      )
    }
  },
  CircularCarousel: { layout: 'fill', props: { items: items({ src: F.image(), title: F.text('Title'), subtitle: F.text('Subtitle'), alt: F.text('Alt text') }, { title: 'title' }) } },
  // Lays out its labels from its own Font and Text color settings.
  CircularGallery: { textStyle: false, layout: 'fill', props: { fontUrl: { kind: 'text', description: 'Font for the titles: a stylesheet URL or a font file (.woff2, .woff, .ttf, .otf). Its family replaces the one in Font. Leave empty to use Figtree, shipped with the plugin.' }, items: items({ image: F.image(), text: F.text('Text'), description: F.text('Description'), alt: F.text('Alt text') }, { title: 'text' }) } },
  Counter: { props: { format: false, prefix: { kind: 'text' }, suffix: { kind: 'text' }, digitStyle: false } },
  CurvedInput: { textStyle: false, props: { icon: icon() } },
  DecayCard: { layout: 'inline', slots: { mode: 'wrap' }, children: [] },
  DepthCarousel: { props: { items: items({ image: F.image(), alt: F.text('Alt text') }) } },
  Dock: { layout: 'fill',
    adapter: true,
    props: {
      items: items(
        { icon: F.icon(), label: F.text('Label'), href: F.link(), active: F.bool('Active'), badge: F.text('Badge'), separator: F.bool('Separator before') },
        {
          title: 'label',
          default: [
            ['Home', 'ti-home', { active: true }],
            ['Archive', 'ti-archive', { badge: '3' }],
            ['Profile', 'ti-user', {}],
            ['Settings', 'ti-settings', { separator: true }]
          ].map(([label, i, extra]) => ({ label, icon: { library: 'themify', icon: i }, ...extra }))
        }
      ),
      'items[].menu': false,
      spring: { kind: 'struct', fields: { mass: F.number('Spring mass'), stiffness: F.number('Spring stiffness'), damping: F.number('Spring damping') } }
    }
  },
  DomeGallery: { layout: 'fill', props: { images: { kind: 'images', label: 'Images' } } },
  DriftWall: { layout: 'fill', props: { items: items({ image: F.image(), title: F.text('Title'), href: F.link() }, { title: 'title' }) } },
  ElasticSlider: { props: { leftIcon: icon('Left icon'), rightIcon: icon('Right icon'), ticks: { kind: 'smart' } } },
  FlexCarousel: { props: { items: items({ src: F.image(), title: F.text('Title'), subtitle: F.text('Subtitle'), alt: F.text('Alt text') }, { title: 'title' }) } },
  FlowingMenu: {
    layout: 'fill',
    props: {
      items: items(
        { text: F.text('Text'), link: F.link(), image: F.image(), marquee: F.text('Marquee text'), meta: F.text('Meta') },
        { title: 'text', default: ['Mojave', 'Sonoma', 'Monterey', 'Sequoia'].map((text, i) => ({ text, image: { url: IMG(i + 50), external: true } })) }
      )
    }
  },
  FluidGlass: {
    layout: 'fill',
    props: {
      children: false,
      src: { kind: 'image', label: 'Image' },
      shapes: { kind: 'select', multiple: true, options: ['lens', 'cube', 'bar', 'pill', 'drop', 'ring', 'star', 'heart'] }
    }
  },
  FlyingPosters: {
    layout: 'fill',
    props: {
      items: items(
        { image: F.image(), link: F.link(), alt: F.text('Alt text') },
        { default: [1, 2, 3, 4, 5, 6].map(n => ({ image: { url: IMG(n + 50), external: true } })) }
      )
    }
  },
  Folder: { props: { children: false, items: items({ title: F.text('Title'), description: F.text('Description'), image: F.image(), alt: F.text('Alt text') }, { title: 'title' }) } },
  GlassIcons: { layout: 'fill',
    props: {
      items: items(
        { icon: F.icon(), label: F.text('Label'), color: { ...F.color('Color'), description: 'Any CSS color, or one of the glass gradients: blue, purple, red, indigo, orange, green, teal, pink, graphite, silver.' }, href: F.link() },
        {
          title: 'label',
          default: [
            ['Files', 'ti-files', 'blue'],
            ['Books', 'ti-book', 'purple'],
            ['Health', 'ti-heart', 'red'],
            ['Weather', 'ti-cloud', 'indigo'],
            ['Notes', 'ti-pencil', 'orange'],
            ['Stats', 'ti-bar-chart', 'green']
          ].map(([label, i, color]) => ({ label, icon: { library: 'themify', icon: i }, color: { raw: color } }))
        }
      )
    }
  },
  GlassSurface: { layout: 'inline', slots: { mode: 'wrap' }, children: block('Glass Surface'), props: { backdrop: false, mixBlendMode: { kind: 'select', options: BLEND } } },
  GooeyNav: { props: { items: items({ label: F.text('Label'), href: F.link(), icon: F.icon() }, { title: 'label' }) } },
  InfiniteMenu: {
    layout: 'fill',
    props: {
      renderInfo: false,
      items: items(
        { image: F.image(), title: F.text('Title'), description: F.text('Description'), link: F.link() },
        {
          title: 'title',
          default: ['Studio', 'Journal', 'Atelier', 'Archive'].map((title, i) => ({
            image: { url: IMG(i + 60), external: true },
            title,
            description: 'Drag the sphere to explore.'
          }))
        }
      )
    }
  },
  InfiniteSpiral: {
    layout: 'fill',
    props: {
      items: items(
        { src: F.image(), label: F.text('Label'), alt: F.text('Alt text'), href: F.link() },
        { title: 'label', default: [1, 2, 3, 4, 5, 6, 7, 8].map(n => ({ label: `Image ${n}`, src: { url: IMG(n + 60), external: true } })) }
      )
    }
  },
  Lanyard: { layout: 'fill' },
  LineSidebar: { props: { items: { kind: 'strings', label: 'Items' }, defaultActive: { kind: 'number' } } },
  MagicBento: {
    props: {
      'items[].visual': false,
      'items[].content': false,
      items: items(
        {
          label: F.text('Label'), title: F.text('Title'), description: F.text('Description'), icon: F.icon(), image: F.image(),
          visual: F.select('Visual', ['', 'analytics', 'dashboard', 'collaboration', 'automation', 'integration', 'security']),
          href: F.link(), colSpan: F.number('Column span'), rowSpan: F.number('Row span')
        },
        { title: 'title' }
      )
    }
  },
  Masonry: { layout: 'fill',
    props: {
      columns: { kind: 'smart' },
      items: items(
        { img: F.image(), title: F.text('Title'), description: F.text('Description'), alt: F.text('Alt text'), url: F.link(), height: F.number('Height'), span: F.number('Column span') },
        {
          title: 'title',
          autoId: 'id',
          default: [400, 250, 600, 350, 500, 300, 450, 280, 520].map((height, i) => ({ title: `Image ${i + 1}`, img: { url: IMG(i + 70), external: true }, height }))
        }
      )
    }
  },
  ModelViewer: {
    layout: 'block',
    props: {
      ref: false,
      url: { kind: 'text', label: 'Model URL (.glb / .gltf / .obj)', fallback: 'assets/models/sunglasses.glb' },
      environment: { kind: 'select', label: 'Environment (lighting)', description: 'Lighting presets are downloaded from the pmndrs CDN when the model is shown; choose None to stay fully self-hosted.' }
    }
  },
  MorphSlider: { layout: 'fill', props: { items: items({ image: F.image(), caption: F.text('Caption') }, { title: 'caption' }) } },
  OptionWheel: { layout: 'fill', props: { items: { kind: 'strings', label: 'Options' } } },
  PillNav: {
    layout: 'block',
    props: {
      logo: { kind: 'image', label: 'Logo' },
      linkComponent: false,
      items: items({ label: F.text('Label'), href: F.link(), icon: F.icon(), ariaLabel: F.text('Aria label') }, { title: 'label' })
    }
  },
  PixelCard: { layout: 'inline', slots: { mode: 'wrap' }, children: [], props: { colors: { kind: 'colors' } } },
  ReflectiveCard: { layout: 'inline', slots: { mode: 'wrap' }, children: [] },
  ScrollStack: {
    adapter: true,
    layout: 'block',
    slots: { mode: 'list', prop: 'children' },
    children: [1, 2, 3].map(n => ({ name: 'block', label: `Card ${n}`, children: [{ name: 'heading', settings: { text: `Card ${n}` } }] }))
  },
  SpecularButton: { layout: 'inline', action: 'onClick', props: { children: childrenText('Get started', 'Label'), onClick: false } },
  SpotlightCard: { layout: 'inline', slots: { mode: 'wrap' }, children: block('Spotlight Card'), props: { '...rest': false } },
  Stack: {
    layout: 'fill',
    slots: { mode: 'list', prop: 'cards' },
    children: [1, 2, 3, 4].map(n => imageChild(20 + n, `Card ${n}`))
  },
  StaggeredMenu: {
    layout: 'fill',
    props: {
      logoUrl: { kind: 'image', label: 'Logo', fallback: 'assets/img/logo-light.svg' },
      items: items(
        { label: F.text('Label'), ariaLabel: F.text('Aria label'), link: F.link() },
        { title: 'label', default: ['Home', 'About', 'Services', 'Contact'].map(label => ({ label, link: { type: 'external', url: '#' } })) }
      ),
      socialItems: items(
        { label: F.text('Label'), link: F.link() },
        { title: 'label', default: ['Instagram', 'LinkedIn', 'Dribbble'].map(label => ({ label, link: { type: 'external', url: '#' } })) }
      )
    }
  },
  Stepper: {
    adapter: true,
    props: {
      children: false,
      'Step title': false,
      'Step description': false,
      'Step icon': false,
      backButtonProps: false,
      nextButtonProps: false,
      completedContent: html('Completed content'),
      steps: items({ title: F.text('Title'), description: F.text('Description'), content: { type: 'editor', label: 'Content' } }, { title: 'title' })
    }
  },
  TiltedCard: {
    textStyle: true,
    props: {
      children: false,
      TiltedCardLayer: false,
      imageSrc: { kind: 'image', label: 'Image' },
      overlayContent: html('Overlay content'),
      backContent: html('Back content')
    }
  },

  /* ───────────────────────── Backgrounds ───────────────────────── */
  Dither: { props: { waveColor: { kind: 'color' }, backgroundColor: { kind: 'color' } } },
  FaultyTerminal: { props: { dither: { kind: 'smart' } } },
  FloatingLines: {
    props: {
      enabledWaves: { kind: 'select', multiple: true, options: ['top', 'middle', 'bottom'] },
      lineCount: { kind: 'smart' },
      lineDistance: { kind: 'smart' },
      mixBlendMode: { kind: 'select', options: BLEND }
    }
  },
  GridMotion: {
    adapter: true,
    props: { items: items({ image: F.image(), text: F.text('…or text') }) }
  },
  GridDistortion: { props: { imageSrc: { kind: 'image', fallback: IMG(41) } } },
  Iridescence: { props: { color: { kind: 'color' } } },
  Prism: { props: { offset: { kind: 'struct', fields: { x: F.number('Offset X'), y: F.number('Offset Y') } } } },
  PrismaticBurst: { props: { offset: { kind: 'struct', fields: { x: F.number('Offset X'), y: F.number('Offset Y') } } } },
  Threads: { props: { color: { kind: 'color' }, accentColor: { kind: 'color' } } },

  /* ───────────────────────── Micro interactions ───────────────────────── */
  BellToggle: { props: { icon: icon() } },
  BranchedMenu: {
    props: {
      defaultOpen: { kind: 'smart' },
      items: items(
        { label: F.text('Label'), value: F.text('Value'), children: { type: 'linklist', label: 'Sub items (one per line: Label | value)', as: 'value' } },
        { title: 'label' }
      )
    }
  },
  CallChip: { props: { icon: { kind: 'select', options: ['terminal', 'file', 'search', 'edit'] } } },
  DodgeField: { props: { children: childrenText('Catch me'), taunts: { kind: 'strings', label: 'Taunts' } } },
  FlipCard: {
    layout: 'inline',
    slots: { mode: 'named', props: ['front', 'back'] },
    children: [
      { name: 'block', label: 'Front', children: [{ name: 'heading', settings: { text: 'Front', tag: 'h3' } }] },
      { name: 'block', label: 'Back', children: [{ name: 'text-basic', settings: { text: 'Back side' } }] }
    ]
  },
  FlyingButton: { layout: 'block', action: 'onClick', props: { children: childrenText('Send', 'Label') } },
  FolderFloat: { props: { items: { kind: 'strings', label: 'Items' } } },
  FuseButton: { layout: 'inline', action: 'onCommit', props: { icon: icon() } },
  GlideSelect: { props: { options: items({ value: F.text('Value'), label: F.text('Label'), tag: F.text('Tag') }, { title: 'label' }) } },
  HoldButton: {
    layout: 'inline',
    action: 'onHold',
    props: { children: childrenText('Hold to confirm', 'Label'), doneLabel: { kind: 'text' }, icon: icon(), doneIcon: icon('Done icon') }
  },
  JellyRadio: { props: { items: items({ value: F.text('Value'), label: F.text('Label'), icon: F.icon(), disabled: F.bool('Disabled') }, { title: 'label' }) } },
  PeekRating: { textStyle: true, props: { icon: icon(), labels: { kind: 'strings', label: 'Labels' } } },
  PromptBar: {
    props: {
      sources: items({ key: F.text('Key'), name: F.text('Name'), description: F.text('Description'), icon: F.icon(), attach: F.bool('Attach') }, { title: 'name' }),
      commands: items({ key: F.text('Key'), name: F.text('Name'), description: F.text('Description') }, { title: 'name' }),
      models: items({ key: F.text('Key'), name: F.text('Name'), tag: F.text('Tag') }, { title: 'name' }),
      efforts: { kind: 'strings', label: 'Efforts' }
    }
  },
  PaperCrumple: { layout: 'block', props: { src: { kind: 'image', fallback: IMG(42) } } },
  PulseHeart: { props: { icon: { kind: 'select', options: ['heart', 'star', 'thumb'] } } },
  RefineFrame: { layout: 'block', slots: { mode: 'wrap' }, children: block('Refine me'), props: { labels: false } },
  RubberSegment: {
    props: {
      items: items(
        { value: F.text('Value'), label: F.text('Label'), icon: F.icon() },
        { title: 'label', default: ['Day', 'Week', 'Month', 'Year'].map(l => ({ value: l.toLowerCase(), label: l })) }
      ),
      defaultValue: { kind: 'text', default: 'week' }
    }
  },
  Shredder: {
    layout: 'block',
    adapter: true,
    props: {
      renderItem: false,
      items: items({ title: F.text('Title'), text: F.text('Text'), image: F.image() }, { title: 'title' }),
      surfaceColor: { kind: 'color', label: 'Row color', default: '#1f1f23' },
      textColor: { kind: 'color', label: 'Text color', default: '#fafafa' }
    }
  },
  SlideCommit: { layout: 'inline', action: 'onDone', props: { label: { kind: 'text' }, doneLabel: { kind: 'text' }, errorLabel: { kind: 'text' }, icon: icon() } },
  SlingButton: { layout: 'inline', action: 'onSend', props: { children: childrenText('Send', 'Label') } },
  SpringCheck: { layout: 'inline', props: { label: { kind: 'text' } } },
  StatusMark: { layout: 'inline', props: { label: { kind: 'text' } } },
  SwipeRow: {
    props: {
      children: html('Row content', 'Swipe me left'),
      actions: items({ actionId: { type: 'text', label: 'Action ID', path: 'id' }, label: F.text('Label'), icon: F.icon(), color: F.color('Color'), dismiss: F.bool('Dismiss row') }, { title: 'label' })
    }
  },
  SwipeToast: { props: { title: { kind: 'text' }, description: { kind: 'text' }, actionLabel: { kind: 'text' }, icon: icon() } },
  TearTicket: { layout: 'block', action: 'onTear', props: { children: html('Ticket', 'Admit one'), stub: html('Stub', 'No. 001') } },
  MaskedHeading: { props: { mediaType: { kind: 'select', default: 'image' }, src: { kind: 'image', label: 'Image or video', fallback: IMG(80) } } },
  ProfileCard: { props: { avatarUrl: { kind: 'image', label: 'Avatar', fallback: IMG(81) } } },
  ThoughtLine: { props: { glyph: { kind: 'select', options: ['sparkle', 'dot', 'none'] }, steps: { kind: 'strings', label: 'Steps' }, renderLabel: false } },
  WarmTooltip: {
    layout: 'inline',
    slots: { mode: 'wrap', single: true },
    children: [{ name: 'button', settings: { text: 'Hover me' } }],
    props: { content: { kind: 'text', default: 'Tooltip content' }, shortcut: { kind: 'text' }, children: false, WarmTooltipGroup: false }
  },
  /* ───────────────────────── CrafterUI ───────────────────────── */
  // `parts`: pieces of the component styled from the Bricks Style tab. `match`
  // is a unique piece of the element's class string in the CrafterUI source:
  // the build tags that element with data-rbb-part (vite.config.ts) and fails
  // if the string is gone or ambiguous after a CrafterUI update.
  // Types: text (typography), button (+ background, border, size),
  // surface (background, border, padding).
  // Item lists use the same demo photos as React Bits; controlled props
  // (index, open, state) are left to the component's own default* props.
  ArrowTooltip: {
    layout: 'inline',
    adapter: true,
    props: {
      text: { kind: 'text', label: 'Trigger text', default: 'Hover me' },
      content: { kind: 'textarea', label: 'Tooltip', default: 'A tooltip with an outlined arrow' },
      side: { kind: 'select', options: ['top', 'right', 'bottom', 'left'], default: 'top' },
      sideOffset: { kind: 'number', label: 'Distance', default: 6 },
      delayDuration: { kind: 'number', label: 'Delay (ms)', default: 0 }
    },
    parts: [
      part('trigger', 'Trigger text', 'cursor-default text-lg font-medium')
    ]
  },
  CorridorCarousel: {
    layout: 'fill',
    props: {
      walls: false,
      items: items(
        { image: F.image(), title: F.text('Title'), meta: F.text('Meta') },
        { title: 'title', default: ['Prismatic', 'Ember', 'Portal', 'Ribbon', 'Celestial', 'Uplight', 'Marble', 'Launch'].map((title, i) => ({ image: { url: IMG(i + 90), external: true }, title, meta: String(34 + i * 7).padStart(4, '0') })) }
      )
    },
    parts: [
      part('captionBar', 'Caption bar', 'bg-background/85 absolute inset-x-0 bottom-0', 'surface'),
      part('title', 'Title', 'truncate font-medium tracking-tight'),
      part('meta', 'Meta', 'text-muted-foreground shrink-0 tabular-nums')
    ]
  },
  CountdownTimer: { layout: 'fill', parts: [
      part('label', 'Label', 'relative max-w-[12ch] text-[0.7rem]'),
      part('digits', 'Digits', 'flex items-baseline leading-none font-bold'),
      part('playButton', 'Play button', 'justify-center rounded-full text-white transition-transform', 'button'),
      part('resetButton', 'Reset button', 'rounded-full bg-black/[0.06] shadow-sm', 'button')
    ] },
  DitherHelixCarousel: {
    layout: 'fill',
    props: {
      items: items(
        { image: F.image(), title: F.text('Title') },
        { title: 'title', default: ['Field', 'Signal', 'Drift', 'Bloom', 'Tide', 'Ember', 'Halo', 'North'].map((title, i) => ({ image: { url: IMG(i + 100), external: true }, title })) }
      )
    },
    parts: [
      part('brand', 'Brand', 'absolute top-[6%] left-[5%] text-sm'),
      part('title', 'Title', 'absolute bottom-[7%] left-[5%] text-2xl'),
      part('counter', 'Counter', 'text-muted-foreground pointer-events-none absolute right-[5%]')
    ]
  },
  DynamicIsland: { layout: 'inline', props: { state: false }, parts: [
      part('island', 'Island', 'w-fit overflow-hidden bg-black', 'surface'),
      part('silentLabel', 'Silent label', 'whitespace-nowrap text-[#FD4F30]'),
      part('ringLabel', 'Ring label', 'whitespace-nowrap text-white"'),
      part('timerLabel', 'Timer label', '"text-sm font-semibold"'),
      part('timer', 'Timer', '"text-2xl font-semibold tabular-nums"')
    ] },
  GlassLensCarousel: {
    layout: 'fill',
    props: {
      items: items(
        { image: F.image(), title: F.text('Title'), caption: F.text('Caption') },
        { title: 'title', default: ['Morning light', 'Salt flats', 'Night drive', 'Glasshouse', 'Low tide', 'Old town'].map((title, i) => ({ image: { url: IMG(i + 110), external: true }, title, caption: 'Drag or click to explore' })) }
      )
    },
    parts: [
      part('brand', 'Brand', 'absolute top-[6%] left-[5%] text-sm'),
      part('title', 'Title', 'text-2xl leading-none font-medium tracking-tight'),
      part('caption', 'Caption', 'text-muted-foreground mt-1.5 text-sm'),
      part('counter', 'Counter', 'text-muted-foreground pointer-events-none absolute right-[5%]'),
      part('closeButton', 'Close button', 'border-border bg-background/70 text-foreground', 'button')
    ]
  },
  HandwrittenResponse: {
    layout: 'block',
    props: { children: { kind: 'textarea', label: 'Text', default: 'Thanks for reaching out. I read every message myself and will get back to you soon.' } },
    parts: [
      part('text', 'Text', 'font-[Caveat] text-[1.75rem]')
    ]
  },
  HeroCarousel: {
    layout: 'fill',
    props: {
      index: false,
      brand: { kind: 'text', label: 'Brand' },
      items: items(
        { title: F.text('Title'), image: F.image(), credit: F.text('Credit'), meta: { type: 'lines', label: 'Details (one per line)' }, accent: F.color('Accent') },
        {
          title: 'title',
          default: ['Alpine', 'Coastline', 'Desert', 'Harbor', 'Meadow', 'Summit'].map((title, i) => ({
            title,
            image: { url: IMG(i + 120), external: true },
            credit: 'Photo series',
            meta: `0${i + 1}\nCollection 2026`
          }))
        }
      )
    },
    parts: [
      part('backdrop', 'Backdrop', 'overflow-hidden bg-black text-white select-none', 'surface'),
      part('brand', 'Brand', 'font-semibold tracking-[0.06em]'),
      part('title', 'Title', 'font-semibold leading-[0.88] tracking-[-0.03em]'),
      part('credit', 'Credit', 'font-mono uppercase tracking-[0.14em] opacity-80'),
      part('details', 'Details', 'font-mono whitespace-nowrap uppercase'),
      part('counter', 'Counter', 'flex justify-between font-mono tabular-nums')
    ]
  },
  LetterReveal: { layout: 'block', props: { sound: { kind: 'bool', label: 'Sound', description: 'A soft click as each letter lands (needs a first click or key press on the page).' } }, parts: [
      part('text', 'Text', 'text-center text-[9cqw] leading-[0.98]'),
      part('hint', 'Scroll hint', 'text-muted-foreground text-xs leading-tight tracking-[0.22em] uppercase'),
      part('soundButton', 'Sound button', 'text-muted-foreground hover:text-foreground hover:bg-foreground/10', 'button')
    ] },
  MercuryDial: {
    layout: 'inline',
    props: {
      open: false,
      icon: icon('Button icon'),
      items: items(
        { label: F.text('Label'), icon: F.icon() },
        { title: 'label', default: [['Text', 'ti-text'], ['Image', 'ti-image'], ['Video', 'ti-video-camera'], ['Link', 'ti-link'], ['Code', 'ti-console']].map(([label, i]) => ({ label, icon: { library: 'themify', icon: i } })) }
      )
    }
  },
  MercuryMenu: {
    layout: 'inline',
    props: {
      open: false,
      icon: icon('Button icon'),
      items: items(
        { label: F.text('Label'), icon: F.icon() },
        { title: 'label', default: [['Heading', 'ti-text'], ['Image', 'ti-image'], ['Gallery', 'ti-gallery'], ['Quote', 'ti-quote-left'], ['Divider', 'ti-line-dashed']].map(([label, i]) => ({ label, icon: { library: 'themify', icon: i } })) }
      )
    },
    parts: [
      part('item', 'Menu item', 'text-foreground/85 hover:text-foreground hover:bg-foreground/5 focus-visible:outline-foreground flex w-full')
    ]
  },
  MoltenRingCarousel: {
    layout: 'fill',
    props: {
      items: items(
        { image: F.image(), title: F.text('Title'), meta: F.text('Meta') },
        { title: 'title', default: ['Orbit', 'Vessel', 'Spectrum', 'Garden', 'Mirage', 'Current', 'Vapor', 'Canopy'].map((title, i) => ({ image: { url: IMG(i + 130), external: true }, title, meta: `No. ${i + 1}` })) }
      )
    },
    parts: [
      part('brand', 'Brand', 'absolute top-[6%] left-[5%] text-sm'),
      part('index', 'Index', 'text-muted-foreground text-xs tabular-nums'),
      part('title', 'Title', 'mt-1 text-xl leading-none font-medium'),
      part('meta', 'Meta', 'text-muted-foreground pointer-events-none absolute top-1/2 right-[5%]')
    ]
  },
  SpineAccordion: {
    layout: 'fill',
    props: {
      index: false,
      items: items(
        { title: F.text('Title'), image: F.image(), meta: F.text('Meta') },
        { title: 'title', default: ['Atlas', 'Bloom', 'Cinder', 'Delta', 'Echo', 'Fable', 'Grove', 'Harbor', 'Iris'].map((title, i) => ({ title, image: { url: IMG(i + 140), external: true }, meta: `0${i + 1}` })) }
      )
    },
    parts: [
      part('title', 'Title', 'truncate text-base font-medium tracking-tight'),
      part('meta', 'Meta', 'shrink-0 text-xs tabular-nums transition-opacity')
    ]
  },
  SuperHoverList: {
    layout: 'block',
    props: {
      items: items(
        { title: F.text('Title'), subtitle: F.text('Subtitle'), meta: F.text('Meta'), image: F.image() },
        {
          title: 'title',
          default: [
            ['Northern Lights', 'Aurora Field', '3:42'],
            ['Glass Cities', 'Paper Planes', '4:05'],
            ['Low Tide', 'Coastline', '2:58'],
            ['Slow Motion', 'Neon Garden', '3:21'],
            ['Afterglow', 'Night Drive', '4:47']
          ].map(([title, subtitle, meta], i) => ({ title, subtitle, meta, image: { url: IMG(i + 150), external: true } }))
        }
      )
    },
    parts: [
      part('list', 'List', 'mx-auto grid w-full max-w-5xl'),
      part('number', 'Number', '"tabular-nums opacity-60"'),
      part('title', 'Title', '"min-w-0 truncate"'),
      part('subtitle', 'Subtitle', 'min-w-0 truncate opacity-70'),
      part('meta', 'Meta', 'text-right tabular-nums opacity-60')
    ]
  },
  ThemeToggle: {
    layout: 'inline',
    props: {
      children: false,
      gifUrl: { kind: 'text', label: 'Mask GIF URL', description: 'For the GIF variant. Leave empty to use a circle.' }
    },
    parts: [
      part('button', 'Button', 'border-border bg-foreground text-background', 'button')
    ]
  },
  UsernameReel: { layout: 'block', parts: [
      part('text', 'Text', 'flex items-center text-4xl font-medium'),
      part('prefix', 'Prefix', 'text-muted-foreground shrink-0 whitespace-nowrap')
    ] },
  WorksWheel: {
    layout: 'fill',
    props: {
      items: items(
        { title: F.text('Title'), image: F.image(), href: F.link() },
        { title: 'title', default: ['Lumen', 'Parallel', 'Fieldnotes', 'Monolith', 'Kinfolk', 'Overcast', 'Tidal', 'Arcadia'].map((title, i) => ({ title, image: { url: IMG(i + 160), external: true } })) }
      )
    },
    parts: [
      part('label', 'Center label', 'absolute inset-0 grid place-items-center tracking-tight'),
      part('title', 'Active title', 'absolute top-1/2 left-[8%] -translate-y-1/2'),
      part('list', 'Title list', 'text-muted-foreground absolute top-[7.5%] right-[2.5%]'),
      part('badge', 'Link badge', 'bg-background/80 text-foreground pointer-events-none absolute right-3 bottom-3', 'surface')
    ]
  },
  ...hyperiux
};
