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
      prop('logoHeight', A, num(28, 12, 160, 1, 'Logo height (px)')),
      prop('maxWidth', A, num(1280, 0, 3000, 1, 'Content max width (px)'), '0: full width.'),
      prop('paddingX', A, num(24, 0, 200, 1, 'Side padding (px)')),
      prop('position', I, { kind: 'select', default: 'fixed', options: ['fixed', 'static'], labels: { fixed: 'Fixed to the top', static: 'In the page flow' }, label: 'Position' }, 'Fixed keeps its space in the page. In the builder, the bar always stays in the page flow.'),
      prop('hideOnScroll', I, { kind: 'bool', default: true, label: 'Hide while scrolling down' }, 'Comes back as soon as the visitor scrolls up.'),
      prop('breakpoint', I, num(900, 0, 2000, 1, 'Mobile menu below (px)'), 'Window width under which the links move into the full-screen menu.'),
      prop('stagger', M, num(0.06, 0, 0.5, 0.01, 'Mobile links stagger (s)'))
    ]
  }
];

const content = text => [{ name: 'block', label: 'Content', children: [{ name: 'heading', settings: { text, tag: 'h2' } }] }];

export const overrides = {
  StickerClick: { layout: 'block', slots: { mode: 'wrap' }, children: content('Click anywhere') },
  // Loaded at once: it sits at the top of every page.
  NavigationBar: { layout: 'block', eager: true }
};
