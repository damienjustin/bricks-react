/**
 * Bloomin's own elements (src/bloomin): written for this plugin, so their
 * controls are declared here directly instead of being extracted.
 *
 * Each prop: { name, group, spec } where spec is what tools/generate.mjs
 * builds the Bricks control and the prop mapping from (kind, default, label,
 * min/max/step, options/labels, fields…) and group one of rbbContent,
 * rbbAppearance, rbbAnimation, rbbInteraction, rbbSettings.
 */
const C = 'rbbContent';
const A = 'rbbAppearance';
const M = 'rbbAnimation';
const I = 'rbbInteraction';

const prop = (name, group, spec, description) => ({ name, group, spec: { ...spec, ...(description ? { description } : {}) } });
const num = (def, min, max, step, label) => ({ kind: 'number', default: def, min, max, step, ...(label ? { label } : {}) });
const link = url => ({ type: 'external', url });

/* ───────────── menus ───────────── */

const LINK_FIELDS = { label: { type: 'text', label: 'Label' }, link: { type: 'link', label: 'Link' }, newTab: { type: 'checkbox', label: 'Open in new tab' } };
const DEMO_LINKS = ['Work', 'About', 'Services', 'Journal', 'Contact'];

/**
 * Settings every Bloomin menu shares. Options:
 *   fields   extra repeater fields (sub-links, image, icon)
 *   panel    has an opening menu (labels and panel colors)
 *   bar      has a top bar (logo, height, position, hide on scroll)
 *   cta      has a call-to-action button
 *   narrow   default breakpoint, or false when the menu has none
 *   colors   defaults of background, color, accent, accentText, panelBackground, panelColor
 *   position default position
 */
function navProps({ fields = {}, panel = true, bar = true, cta = true, narrow = 900, colors = {}, position = 'fixed', links = DEMO_LINKS.slice(0, 4), demoRows = null } = {}) {
  const c = { background: '#ffffff', color: '#111111', accent: '#111111', accentText: '#ffffff', panelBackground: '#111111', panelColor: '#ffffff', ...colors };
  const out = [];
  if (bar) {
    out.push(
      prop('logo', C, { kind: 'image', label: 'Logo' }, 'Replaces the logo text when set.'),
      prop('logoHeight', C, num(28, 12, 300, 1, 'Logo height (px)'), 'Image height. The width follows. Style: Logo image sets it per breakpoint.'),
      prop('logoText', C, { kind: 'text', default: 'Studio', label: 'Logo text' }),
      prop('logoLink', C, { kind: 'link', label: 'Logo link' }, 'Empty: the home page.')
    );
  }
  out.push(
    prop('menu', C, { kind: 'menu', label: 'WordPress menu' }, 'Its items replace the links below.'),
    prop('links', C, { kind: 'items', label: 'Links', title: 'label', fields: { ...LINK_FIELDS, ...fields }, default: demoRows || links.map(label => ({ label, link: link('#') })) })
  );
  if (cta) out.push(prop('ctaLabel', C, { kind: 'text', default: 'Get in touch', label: 'Button text' }, 'Empty: no button.'), prop('ctaLink', C, { kind: 'link', label: 'Button link' }));
  if (panel) out.push(prop('menuLabel', C, { kind: 'text', default: 'Menu', label: 'Menu label' }), prop('closeLabel', C, { kind: 'text', default: 'Close', label: 'Close label' }));
  if (bar) out.push(prop('background', A, { kind: 'color', default: c.background, label: 'Bar background' }));
  out.push(prop('color', A, { kind: 'color', default: c.color, label: 'Text color' }));
  if (cta || c.accentOnly) out.push(prop('accent', A, { kind: 'color', default: c.accent, label: c.accentLabel || 'Button color' }), prop('accentText', A, { kind: 'color', default: c.accentText, label: c.accentTextLabel || 'Button text color' }));
  if (panel) out.push(prop('panelBackground', A, { kind: 'color', default: c.panelBackground, label: 'Menu background' }), prop('panelColor', A, { kind: 'color', default: c.panelColor, label: 'Menu text color' }));
  if (bar) {
    out.push(
      prop('height', A, num(72, 40, 200, 1, 'Height (px)')),
      prop('fontSize', A, num(15, 10, 40, 1, 'Text size (px)')),
      prop('maxWidth', A, num(1280, 0, 3000, 1, 'Content max width (px)'), '0: full width.'),
      prop('paddingX', A, num(24, 0, 200, 1, 'Side padding (px)')),
      prop('position', I, { kind: 'select', default: position, options: ['fixed', 'overlay', 'static'], labels: { fixed: 'Fixed, keeps its space', overlay: 'Fixed, over the page', static: 'In the page flow' }, label: 'Position' }, 'Over the page: the bar floats over the first section (hero). In the builder it always stays in the page flow.'),
      prop('hideOnScroll', I, { kind: 'bool', default: position !== 'overlay', label: 'Hide while scrolling down' })
    );
  }
  if (narrow) out.push(prop('breakpoint', I, num(narrow, 0, 2000, 1, 'Small screens below (px)')));
  if (panel) out.push(prop('stagger', M, num(0.06, 0, 0.5, 0.01, 'Links stagger (s)')));
  return out;
}

const menu = (name, label, keywords, props) => ({ name, label, category: 'Bloomin', library: 'bloomin', keywords: ['menu', 'navigation', 'navbar', 'header', ...keywords], props });

const MENUS = [
  menu('PillNavbar', 'Pill Navbar', ['pill', 'floating'], [
    ...navProps({ colors: { background: 'transparent' } }),
    prop('pillBackground', A, { kind: 'color', default: '#ffffff', label: 'Pill background' }),
    prop('highlight', A, { kind: 'color', default: '#111111', label: 'Highlight' }),
    prop('highlightText', A, { kind: 'color', default: '#ffffff', label: 'Highlighted link text' })
  ]),
  menu('SplitNav', 'Split Navbar', ['split', 'centered logo'], navProps()),
  menu('DropdownNav', 'Dropdown Navbar', ['dropdown', 'submenu', 'mega'], [
    ...navProps({
      panel: false,
      fields: { sub: { type: 'linklist', as: 'href', label: 'Sub-links (one per line: Label | URL)' } },
      demoRows: [
        { label: 'Services', link: link('#'), sub: 'Websites | #\nOnline shops | #\nE-learning | #\nMaintenance | #' },
        { label: 'Work', link: link('#') },
        { label: 'About', link: link('#'), sub: 'Story | #\nProcess | #' },
        { label: 'Journal', link: link('#') }
      ]
    }),
    prop('menuLabel', C, { kind: 'text', default: 'Menu', label: 'Menu label' }),
    prop('closeLabel', C, { kind: 'text', default: 'Close', label: 'Close label' }),
    prop('dropdownBackground', A, { kind: 'color', default: '#ffffff', label: 'Dropdown background' }),
    prop('dropdownColor', A, { kind: 'color', default: '#111111', label: 'Dropdown text color' }),
    prop('stagger', M, num(0.06, 0, 0.5, 0.01, 'Links stagger (s)'))
  ]),
  menu('DrawerMenu', 'Drawer Menu', ['drawer', 'side', 'panel', 'offcanvas'], [
    ...navProps({ narrow: false, links: DEMO_LINKS }),
    prop('footerText', C, { kind: 'textarea', default: 'hello@studio.com\nLausanne, Switzerland', label: 'Note under the links' }),
    prop('side', I, { kind: 'select', default: 'right', options: ['right', 'left'], labels: { right: 'From the right', left: 'From the left' }, label: 'Side' }),
    prop('panelWidth', A, num(480, 240, 1200, 1, 'Panel width (px)')),
    prop('numbers', A, { kind: 'bool', default: true, label: 'Numbers' }),
    prop('barCta', A, { kind: 'bool', default: true, label: 'Button in the bar too' })
  ]),
  menu('CircleMenu', 'Circle Menu', ['circle', 'reveal', 'fullscreen', 'overlay'], [
    ...navProps({ narrow: false, position: 'overlay', links: DEMO_LINKS, colors: { background: 'transparent' } }),
    prop('buttonSize', A, num(56, 32, 120, 1, 'Button size (px)'))
  ]),
  menu('CurtainMenu', 'Curtain Menu', ['curtain', 'layers', 'fullscreen', 'overlay'], [
    ...navProps({ narrow: false, links: DEMO_LINKS }),
    prop('layers', A, { kind: 'colors', default: ['#FFB38A', '#FF7A6B'], label: 'Curtain colors' }, 'Layers that drop before the menu, in order.'),
    prop('uppercase', A, { kind: 'bool', default: false, label: 'Uppercase links' })
  ]),
  menu('ImageMenu', 'Image Menu', ['image', 'hover', 'fullscreen', 'overlay'], [
    ...navProps({ narrow: false, links: DEMO_LINKS, fields: { image: { type: 'image', label: 'Image' } }, colors: { panelBackground: '#0d0d0d' } }),
    prop('images', C, { kind: 'images', label: 'Images (for a WordPress menu)' }, 'One per link, in order, when the links come from a WordPress menu.')
  ]),
  menu('TabBarNav', 'Tab Bar', ['tab bar', 'bottom', 'mobile', 'app'], [
    ...navProps({
      bar: false,
      panel: false,
      cta: false,
      fields: { icon: { type: 'icon', label: 'Icon' } },
      links: ['Home', 'Work', 'About', 'Contact'],
      colors: { color: '#9a9a9a', accent: 'rgba(255,255,255,.12)', accentOnly: true, accentLabel: 'Active bubble', accentTextLabel: 'Active text' }
    }).filter(x => x.name !== 'accentText'),
    prop('background', A, { kind: 'color', default: '#111111', label: 'Background' }),
    prop('activeColor', A, { kind: 'color', default: '#ffffff', label: 'Current page color' }),
    prop('height', A, num(64, 44, 120, 1, 'Height (px)')),
    prop('barStyle', A, { kind: 'select', default: 'floating', options: ['floating', 'full'], labels: { floating: 'Floating', full: 'Full width' }, label: 'Style' }),
    prop('labels', A, { kind: 'bool', default: true, label: 'Labels' }),
    prop('showOn', I, { kind: 'select', default: 'mobile', options: ['mobile', 'always'], labels: { mobile: 'Small screens only', always: 'Always' }, label: 'Show on' })
  ])
];

export const components = [
  {
    name: 'StickerClick',
    label: 'Sticker Click',
    keywords: ['sticker', 'click', 'stamp'],
    category: 'Bloomin',
    library: 'bloomin',
    props: [
      prop('images', C, { kind: 'images', label: 'Stickers' }, 'Transparent PNG, WebP or SVG images. Leave empty to use the built-in stickers.'),
      prop('order', C, { kind: 'select', default: 'random', options: ['random', 'sequence'], labels: { random: 'Random', sequence: 'In order' }, label: 'Order' }),
      prop('initialStickers', C, num(3, 0, 20, 1, 'Stickers already placed'), 'Stickers shown before any click, so visitors see what happens.'),
      prop('size', A, num(120, 24, 600, 1, 'Size (px)')),
      prop('sizeVariation', A, num(20, 0, 80, 1, 'Size variation (%)'), 'Each sticker is up to this much smaller or larger.'),
      prop('maxRotation', A, num(25, 0, 180, 1, 'Max rotation (deg)')),
      prop('outline', A, { kind: 'bool', default: true, label: 'Sticker outline' }, 'White die-cut edge around each image.'),
      prop('outlineWidth', A, num(4, 0, 20, 1, 'Outline width (px)')),
      prop('outlineColor', A, { kind: 'color', default: '#ffffff', label: 'Outline color' }),
      prop('shadow', A, { kind: 'bool', default: true, label: 'Shadow' }),
      prop('minHeight', A, num(360, 0, 2000, 1, 'Min height (px)')),
      prop('slapDuration', M, num(0.45, 0, 3, 0.05, 'Slap duration (s)'), 'Time for a sticker to land.'),
      prop('lifetime', M, num(0, 0, 120, 0.5, 'Lifetime (s)'), 'Stickers peel off after this time. 0 keeps them.'),
      prop('maxStickers', I, num(15, 1, 200, 1, 'Max stickers'), 'Beyond this number, the oldest sticker peels off.'),
      prop('area', I, { kind: 'select', default: 'element', options: ['element', 'page'], labels: { element: 'This element', page: 'Whole page' }, label: 'Click area' }),
      prop('ignoreLinks', I, { kind: 'bool', default: true, label: 'Not on links and buttons' }, 'Clicks on links, buttons and form fields do not drop a sticker.')
    ]
  },
  {
    name: 'NavigationBar',
    label: 'Navigation Bar',
    keywords: ['navigation', 'menu', 'navbar', 'header'],
    category: 'Bloomin',
    library: 'bloomin',
    props: [
      prop('logo', C, { kind: 'image', label: 'Logo' }, 'Replaces the logo text when set.'),
      prop('logoHeight', C, num(28, 12, 300, 1, 'Logo height (px)'), 'Image height. The width follows. Style: Logo image sets it per breakpoint.'),
      prop('logoText', C, { kind: 'text', default: 'Studio', label: 'Logo text' }),
      prop('logoLink', C, { kind: 'link', label: 'Logo link' }, 'Empty: the home page.'),
      prop('menu', C, { kind: 'menu', label: 'WordPress menu' }, 'Its top-level items replace the links below.'),
      prop(
        'links',
        C,
        {
          kind: 'items',
          label: 'Links',
          title: 'label',
          fields: { label: { type: 'text', label: 'Label' }, link: { type: 'link', label: 'Link' }, newTab: { type: 'checkbox', label: 'Open in new tab' } },
          default: ['Work', 'About', 'Services', 'Journal'].map(label => ({ label, link: link('#') }))
        }
      ),
      prop('ctaLabel', C, { kind: 'text', default: 'Get in touch', label: 'Button text' }, 'Empty: no button.'),
      prop('ctaLink', C, { kind: 'link', label: 'Button link' }),
      prop('menuLabel', C, { kind: 'text', default: 'Menu', label: 'Mobile menu label' }),
      prop('closeLabel', C, { kind: 'text', default: 'Close', label: 'Mobile close label' }),
      prop('barStyle', A, { kind: 'select', default: 'bar', options: ['bar', 'floating'], labels: { bar: 'Full-width bar', floating: 'Floating, rounded' }, label: 'Style' }),
      prop('mobileMenu', A, { kind: 'select', default: 'fullscreen', options: ['fullscreen', 'dropdown'], labels: { fullscreen: 'Full screen', dropdown: 'Dropdown card' }, label: 'Mobile menu' }),
      prop('floatGap', A, num(12, 0, 80, 1, 'Floating gap (px)'), 'Space around the floating bar.'),
      prop('barRadius', A, num(16, 0, 100, 1, 'Corner radius (px)'), 'Floating bar and dropdown card.'),
      prop('align', A, { kind: 'select', default: 'center', options: ['left', 'center', 'right'], labels: { left: 'After the logo', center: 'Centered', right: 'Right' }, label: 'Links position' }),
      prop('background', A, { kind: 'color', default: '#ffffff', label: 'Background' }),
      prop('color', A, { kind: 'color', default: '#111111', label: 'Text color' }),
      prop('accent', A, { kind: 'color', default: '#111111', label: 'Button color' }),
      prop('accentText', A, { kind: 'color', default: '#ffffff', label: 'Button text color' }),
      prop('panelBackground', A, { kind: 'color', default: '#111111', label: 'Mobile menu background' }),
      prop('panelColor', A, { kind: 'color', default: '#ffffff', label: 'Mobile menu text color' }),
      prop('blur', A, { kind: 'bool', default: false, label: 'Frosted glass' }, 'Blurs the page behind the bar. Pair it with a semi-transparent background.'),
      prop('border', A, { kind: 'bool', default: true, label: 'Bottom border' }),
      prop('height', A, num(72, 40, 200, 1, 'Height (px)')),
      prop('fontSize', A, num(15, 10, 40, 1, 'Links size (px)')),
      prop('panelFontSize', A, num(56, 20, 160, 1, 'Mobile links size (px)'), 'Largest size; it shrinks on narrow screens.'),
      prop('ctaRadius', A, num(999, 0, 999, 1, 'Button radius (px)')),
      prop('maxWidth', A, num(1280, 0, 3000, 1, 'Content max width (px)'), '0: full width.'),
      prop('paddingX', A, num(24, 0, 200, 1, 'Side padding (px)')),
      prop('position', I, { kind: 'select', default: 'fixed', options: ['fixed', 'static'], labels: { fixed: 'Fixed to the top', static: 'In the page flow' }, label: 'Position' }, 'Fixed keeps its space in the page. In the builder, the bar always stays in the page flow.'),
      prop('hideOnScroll', I, { kind: 'bool', default: true, label: 'Hide while scrolling down' }, 'Comes back as soon as the visitor scrolls up.'),
      prop('breakpoint', I, num(900, 0, 2000, 1, 'Mobile menu below (px)'), 'Window width under which the links move into the full-screen menu.'),
      prop('stagger', M, num(0.06, 0, 0.5, 0.01, 'Mobile links stagger (s)'))
    ]
  }
  ,
  {
    name: 'FaqAccordion',
    label: 'FAQ Accordion',
    category: 'Bloomin',
    library: 'bloomin',
    keywords: ['faq', 'accordion', 'questions', 'toggle'],
    props: [
      prop('items', C, {
        kind: 'items',
        label: 'Questions',
        title: 'question',
        fields: { question: { type: 'text', label: 'Question' }, answer: { type: 'editor', label: 'Answer' } },
        default: [
          { question: 'How long does a project take?', answer: '<p>Most sites go live in four to eight weeks, depending on the number of pages and the content ready at the start.</p>' },
          { question: 'Can I edit the site myself afterwards?', answer: '<p>Yes. Every page is built to be edited from the WordPress dashboard, and you get a short walkthrough at delivery.</p>' },
          { question: 'Do you take care of hosting?', answer: '<p>Hosting, updates and backups can be included in a maintenance plan, or set up on your own server.</p>' },
          { question: 'What do I need to get started?', answer: '<p>A first call to talk about your activity and your goals. Texts and pictures can come later.</p>' }
        ]
      }),
      prop('multiple', I, { kind: 'bool', default: false, label: 'Several open at once' }),
      prop('firstOpen', I, { kind: 'bool', default: true, label: 'First question open' }),
      prop('schema', I, { kind: 'bool', default: true, label: 'FAQ structured data' }, 'Publishes the questions as schema.org FAQPage data for search engines. Use it on one FAQ per page.'),
      prop('icon', A, { kind: 'select', default: 'plus', options: ['plus', 'chevron'], labels: { plus: 'Plus', chevron: 'Chevron' }, label: 'Icon' }),
      prop('questionSize', A, num(20, 10, 60, 1, 'Question size (px)')),
      prop('color', A, { kind: 'color', label: 'Question color' }),
      prop('answerColor', A, { kind: 'color', label: 'Answer color' }),
      prop('iconColor', A, { kind: 'color', label: 'Icon color' }),
      prop('dividerColor', A, { kind: 'color', label: 'Divider color' }),
      prop('spacing', A, num(22, 0, 80, 1, 'Spacing (px)')),
      prop('duration', M, num(0.5, 0, 2, 0.05, 'Duration (s)'))
    ]
  },
  {
    name: 'BeforeAfter',
    label: 'Before After',
    category: 'Bloomin',
    library: 'bloomin',
    keywords: ['before', 'after', 'compare', 'comparison', 'slider', 'image'],
    props: [
      prop('before', C, { kind: 'image', label: 'Before image' }),
      prop('after', C, { kind: 'image', label: 'After image' }, 'Leave both empty to see the demo picture.'),
      prop('beforeAlt', C, { kind: 'text', label: 'Before alt text' }),
      prop('afterAlt', C, { kind: 'text', label: 'After alt text' }),
      prop('beforeLabel', C, { kind: 'text', default: 'Before', label: 'Before label' }),
      prop('afterLabel', C, { kind: 'text', default: 'After', label: 'After label' }),
      prop('start', I, num(50, 0, 100, 1, 'Start position (%)')),
      prop('orientation', I, { kind: 'select', default: 'horizontal', options: ['horizontal', 'vertical'], labels: { horizontal: 'Left / right', vertical: 'Top / bottom' }, label: 'Direction' }),
      prop('followPointer', I, { kind: 'bool', default: false, label: 'Follow the pointer' }, 'The handle follows the mouse without dragging.'),
      prop('ratio', A, { kind: 'select', default: '16/9', options: ['16/9', '3/2', '4/3', '1/1', '4/5', 'auto'], labels: { auto: 'Image ratio' }, label: 'Aspect ratio' }),
      prop('radius', A, num(12, 0, 100, 1, 'Radius (px)')),
      prop('handleColor', A, { kind: 'color', default: '#ffffff', label: 'Handle color' }),
      prop('lineWidth', A, num(2, 1, 10, 1, 'Line width (px)'))
    ]
  },
  {
    name: 'Testimonials',
    label: 'Testimonials',
    category: 'Bloomin',
    library: 'bloomin',
    keywords: ['testimonials', 'reviews', 'quotes', 'slider', 'carousel'],
    props: [
      prop('items', C, {
        kind: 'items',
        label: 'Testimonials',
        title: 'name',
        fields: { quote: { type: 'textarea', label: 'Quote' }, name: { type: 'text', label: 'Name' }, role: { type: 'text', label: 'Role or company' }, photo: { type: 'image', label: 'Photo' } },
        default: [
          { quote: 'For the first time, I send my website link without explaining anything first. It says what I do better than I did.', name: 'Camille Roy', role: 'Ceramist' },
          { quote: 'Clear from the first call to the launch. I knew where we were at every step, and I can update everything myself.', name: 'Lucas Martin', role: 'Physiotherapist' },
          { quote: 'Our bookings now come from the site instead of phone calls. And it finally looks like us.', name: 'Inès Favre', role: 'Yoga studio owner' }
        ]
      }),
      prop('autoplay', M, { kind: 'bool', default: true, label: 'Autoplay' }),
      prop('interval', M, num(6, 1, 30, 0.5, 'Interval (s)')),
      prop('transition', M, { kind: 'select', default: 'fade', options: ['fade', 'slide'], labels: { fade: 'Fade', slide: 'Slide' }, label: 'Transition' }),
      prop('arrows', I, { kind: 'bool', default: true, label: 'Arrows' }),
      prop('dots', I, { kind: 'bool', default: true, label: 'Dots' }),
      prop('align', A, { kind: 'select', default: 'center', options: ['center', 'left'], labels: { center: 'Centered', left: 'Left' }, label: 'Alignment' }),
      prop('quoteMark', A, { kind: 'bool', default: true, label: 'Quote mark' }),
      prop('quoteSize', A, num(28, 12, 80, 1, 'Quote size (px)')),
      prop('color', A, { kind: 'color', label: 'Text color' }),
      prop('mutedColor', A, { kind: 'color', label: 'Role color' }),
      prop('accent', A, { kind: 'color', label: 'Accent color' }, 'Quote mark and progress of the dots.')
    ]
  },
  {
    name: 'ScrollProgress',
    label: 'Scroll Progress',
    category: 'Bloomin',
    library: 'bloomin',
    keywords: ['scroll', 'progress', 'reading', 'bar'],
    props: [
      prop('color', A, { kind: 'color', default: '#111111', label: 'Color' }),
      prop('track', A, { kind: 'color', label: 'Track color' }, 'Empty: transparent.'),
      prop('thickness', A, num(4, 1, 20, 1, 'Thickness (px)')),
      prop('rounded', A, { kind: 'bool', default: false, label: 'Rounded end' }),
      prop('position', A, { kind: 'select', default: 'top', options: ['top', 'bottom'], labels: { top: 'Top of the window', bottom: 'Bottom of the window' }, label: 'Position' })
    ]
  },
  {
    name: 'BackToTop',
    label: 'Back To Top',
    category: 'Bloomin',
    library: 'bloomin',
    keywords: ['back', 'top', 'scroll', 'button', 'up'],
    props: [
      prop('label', C, { kind: 'text', default: 'Back to top', label: 'Label (screen readers)' }),
      prop('showAfter', I, num(400, 0, 5000, 10, 'Show after (px scrolled)')),
      prop('side', A, { kind: 'select', default: 'right', options: ['right', 'left'], labels: { right: 'Bottom right', left: 'Bottom left' }, label: 'Corner' }),
      prop('offset', A, num(24, 0, 200, 1, 'Distance from the edges (px)')),
      prop('size', A, num(52, 32, 120, 1, 'Size (px)')),
      prop('background', A, { kind: 'color', default: '#111111', label: 'Background' }),
      prop('color', A, { kind: 'color', default: '#ffffff', label: 'Arrow color' }),
      prop('ring', A, { kind: 'bool', default: true, label: 'Progress ring' }),
      prop('ringColor', A, { kind: 'color', label: 'Ring color' }, 'Empty: the arrow color.')
    ]
  },
  {
    name: 'ParallaxImage',
    label: 'Parallax Image',
    category: 'Bloomin',
    library: 'bloomin',
    keywords: ['parallax', 'image', 'scroll', 'depth'],
    props: [
      prop('image', C, { kind: 'image', label: 'Image' }),
      prop('alt', C, { kind: 'text', label: 'Alt text' }),
      prop('strength', M, num(20, 0, 60, 1, 'Strength (%)'), 'How far the picture drifts inside its frame.'),
      prop('zoom', M, num(1, 1, 2, 0.05, 'Zoom')),
      prop('ratio', A, { kind: 'select', default: '16/9', options: ['16/9', '21/9', '3/2', '4/3', '1/1', '4/5', '3/4'], label: 'Aspect ratio' }),
      prop('radius', A, num(12, 0, 200, 1, 'Radius (px)'))
    ]
  },
  {
    name: 'ImageReveal',
    label: 'Image Reveal',
    category: 'Bloomin',
    library: 'bloomin',
    keywords: ['image', 'reveal', 'wipe', 'scroll', 'curtain'],
    props: [
      prop('image', C, { kind: 'image', label: 'Image' }),
      prop('alt', C, { kind: 'text', label: 'Alt text' }),
      prop('direction', M, { kind: 'select', default: 'up', options: ['up', 'down', 'left', 'right'], labels: { up: 'From the bottom', down: 'From the top', left: 'From the right', right: 'From the left' }, label: 'Direction' }),
      prop('duration', M, num(1.2, 0.2, 4, 0.1, 'Duration (s)')),
      prop('delay', M, num(0, 0, 3, 0.1, 'Delay (s)')),
      prop('zoom', M, { kind: 'bool', default: true, label: 'Zoom out' }),
      prop('once', M, { kind: 'bool', default: true, label: 'Only once' }, 'Unchecked: hides again when scrolled out of view.'),
      prop('curtain', A, { kind: 'bool', default: true, label: 'Color curtain' }, 'A band of color sweeps in first, then the picture follows it.'),
      prop('curtainColor', A, { kind: 'color', default: '#111111', label: 'Curtain color' }),
      prop('ratio', A, { kind: 'select', default: '4/3', options: ['16/9', '3/2', '4/3', '1/1', '4/5', '3/4'], label: 'Aspect ratio' }),
      prop('radius', A, num(12, 0, 200, 1, 'Radius (px)'))
    ]
  },
  {
    name: 'HighlightText',
    label: 'Highlight Text',
    category: 'Bloomin',
    library: 'bloomin',
    keywords: ['highlight', 'marker', 'text', 'underline', 'heading'],
    props: [
      prop('text', C, { kind: 'textarea', default: 'Websites that look like ==you==, built to ==bring the right clients==.', label: 'Text' }, 'Put the words to highlight between == ==.'),
      prop('variant', A, { kind: 'select', default: 'marker', options: ['marker', 'underline', 'block'], labels: { marker: 'Marker', underline: 'Underline', block: 'Full block' }, label: 'Style' }),
      prop('color', A, { kind: 'color', default: '#FFE066', label: 'Highlight color' }),
      prop('highlightedText', A, { kind: 'color', label: 'Highlighted words color' }),
      prop('thickness', A, num(42, 5, 100, 1, 'Thickness (%)'), 'Height of the stroke, in % of the line (marker and underline).'),
      prop('duration', M, num(0.8, 0.1, 3, 0.05, 'Duration (s)')),
      prop('stagger', M, num(0.3, 0, 2, 0.05, 'Stagger (s)')),
      prop('delay', M, num(0.1, 0, 3, 0.05, 'Delay (s)')),
      prop('once', M, { kind: 'bool', default: true, label: 'Only once' })
    ]
  },
  {
    name: 'Tabs',
    label: 'Tabs',
    category: 'Bloomin',
    library: 'bloomin',
    keywords: ['tabs', 'tab', 'switch', 'panels'],
    props: [
      prop('tabs', C, { kind: 'strings', default: ['Design', 'Development', 'Support'], label: 'Tab names' }, 'One per panel, in the order of the elements inside.'),
      prop('indicator', A, { kind: 'select', default: 'pill', options: ['pill', 'underline'], labels: { pill: 'Pill', underline: 'Underline' }, label: 'Indicator' }),
      prop('align', A, { kind: 'select', default: 'start', options: ['start', 'center', 'stretch'], labels: { start: 'Left', center: 'Centered', stretch: 'Full width' }, label: 'Tabs position' }),
      prop('accent', A, { kind: 'color', default: '#111111', label: 'Indicator color' }),
      prop('activeColor', A, { kind: 'color', label: 'Active tab text' }),
      prop('color', A, { kind: 'color', label: 'Tab text' }),
      prop('trackColor', A, { kind: 'color', label: 'Track color' }),
      prop('gap', A, num(32, 0, 200, 1, 'Space above panels (px)'))
    ]
  }
  ,
  ...MENUS
];

const content = text => [{ name: 'block', label: 'Content', children: [{ name: 'heading', settings: { text, tag: 'h2' } }] }];

export const overrides = {
  StickerClick: { layout: 'block', slots: { mode: 'wrap' }, children: content('Click anywhere') },
  // Dashboard preview on a light page: their default colors are dark.
  ScrollProgress: { layout: 'cursor', theme: 'light' },
  BackToTop: { layout: 'cursor', theme: 'light' },
  HighlightText: { layout: 'text' },
  Tabs: {
    slots: { mode: 'list', prop: 'children' },
    children: ['Design', 'Development', 'Support'].map(t => ({
      name: 'block',
      label: t,
      children: [{ name: 'heading', settings: { text: t, tag: 'h3' } }, { name: 'text-basic', settings: { text: `What the ${t.toLowerCase()} part of a project looks like. Replace this block with any Bricks elements.` } }]
    }))
  },
  ...Object.fromEntries(MENUS.filter(m => m.name !== 'TabBarNav').map(m => [m.name, { layout: 'block', eager: true, theme: 'light', module: `nav/${m.name.replace(/bar$/, '')}` }])),
  TabBarNav: { layout: 'block', eager: true, module: 'nav/TabBarNav', theme: 'light' },
  // Loaded at once: it sits at the top of every page.
  NavigationBar: { layout: 'block', eager: true }
};
