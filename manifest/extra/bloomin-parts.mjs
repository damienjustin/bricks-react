/**
 * Style parts of the Bloomin elements: their own class names, so no source
 * tagging (selectors are read inside the element, see Element::part_selector).
 */
const p = (key, label, selector, type = 'text') => ({ key, label, selector, type });

/* Shared by the menus (src/bloomin/nav/shared.tsx). */
const bar = p('bar', 'Bar', '.bm-bar', 'surface');
const logo = p('logo', 'Logo', '.bm-logo', 'box');
const logoImage = p('logoImage', 'Logo image', '.bm-logo img', 'box');
const cta = p('cta', 'Button', '.bm-cta', 'box');
const burger = p('burger', 'Menu button', '.bm-burger', 'box');

export default {
  NavigationBar: {
    parts: [
      p('bar', 'Bar', '.bn-bar', 'surface'),
      p('logo', 'Logo', '.bn-logo', 'box'),
      p('logoImage', 'Logo image', '.bn-logo img', 'box'),
      p('links', 'Links', '.bn-links a', 'box'),
      p('cta', 'Button', '.bn-cta', 'box'),
      p('toggle', 'Menu button', '.bn-toggle', 'box'),
      p('panel', 'Mobile menu', '.bn-panel', 'surface'),
      p('panelLinks', 'Mobile menu links', '.bn-panel a:not(.bn-cta)', 'box')
    ]
  },
  PillNavbar: {
    parts: [bar, logo, logoImage, p('pill', 'Link pill', '.pn-pill', 'surface'), p('links', 'Links', '.pn-pill a', 'box'), p('highlight', 'Hover highlight', '.pn-hl', 'surface'), cta, burger, p('panel', 'Mobile menu', '.pn-card', 'surface'), p('panelLinks', 'Mobile menu links', '.pn-card li a', 'box')]
  },
  SplitNav: {
    parts: [bar, logo, logoImage, p('links', 'Links', '.sn-side a', 'box'), cta, burger, p('panel', 'Mobile menu', '.sn-panel', 'surface'), p('panelLinks', 'Mobile menu links', '.sn-panel li a', 'box')]
  },
  DropdownNav: {
    parts: [bar, logo, logoImage, p('links', 'Links', '.dn-list > li > a, .dn-list > li > button', 'box'), p('dropdown', 'Dropdown card', '.dn-drop', 'surface'), p('dropdownLinks', 'Dropdown links', '.dn-drop a', 'box'), cta, burger, p('panel', 'Mobile menu', '.dn-panel', 'surface'), p('panelRows', 'Mobile menu links', '.dn-row', 'box')]
  },
  DrawerMenu: {
    parts: [bar, logo, logoImage, burger, p('panel', 'Drawer', '.dm-panel', 'surface'), p('head', 'Drawer header', '.dm-head', 'surface'), p('close', 'Close button', '.dm-close', 'button'), p('links', 'Links', '.dm-nav a', 'box'), p('foot', 'Drawer footer', '.dm-foot', 'box'), p('cta', 'Button', '.dm-cta, .dm-bar-cta', 'box'), p('scrim', 'Overlay', '.bm-scrim', 'surface')]
  },
  CircleMenu: {
    parts: [bar, logo, logoImage, p('button', 'Round button', '.cm-button', 'button'), p('panel', 'Circle', '.cm-panel', 'surface'), p('links', 'Links', '.cm-panel li a', 'box'), p('foot', 'Footer', '.cm-foot', 'box'), cta]
  },
  CurtainMenu: {
    parts: [bar, logo, logoImage, burger, p('layers', 'Curtains', '.ct-layer', 'surface'), p('panel', 'Menu panel', '.ct-panel', 'surface'), p('links', 'Links', '.ct-panel li a', 'box'), p('foot', 'Footer', '.ct-foot', 'box'), cta]
  },
  ImageMenu: {
    parts: [bar, logo, logoImage, burger, p('panel', 'Menu panel', '.im-panel', 'surface'), p('links', 'Links', '.im-links a', 'box'), p('media', 'Image frame', '.im-media', 'surface'), p('foot', 'Footer', '.im-foot', 'box'), cta]
  },
  TabBarNav: {
    parts: [p('bar', 'Bar', '.tbn-bar', 'surface'), p('tabs', 'Tabs', '.tbn-bar a', 'box'), p('icon', 'Icons', '.tbn-icon', 'box'), p('label', 'Labels', '.tbn-label')]
  },
  FaqAccordion: {
    parts: [p('item', 'Item', '.bf-item', 'surface'), p('question', 'Question', '.bf-q', 'box'), p('icon', 'Icon', '.bf-icon', 'button'), p('answer', 'Answer', '.bf-a-inner', 'box')]
  },
  Testimonials: {
    parts: [p('slide', 'Slide', '.bt-slide', 'surface'), p('mark', 'Quote mark', '.bt-mark'), p('quote', 'Quote', '.bt-quote'), p('author', 'Author', '.bt-author', 'box'), p('arrows', 'Arrows', '.bt-arrow', 'button'), p('dots', 'Dots', '.bt-dot', 'button')]
  },
  Tabs: {
    parts: [p('list', 'Tab list', '.tb-list', 'surface'), p('tab', 'Tabs', '.tb-tab', 'box'), p('active', 'Active tab', '.tb-tab[aria-selected="true"]', 'box'), p('indicator', 'Indicator', '.tb-indicator', 'surface'), p('panel', 'Panels', '.tb-panel', 'surface')]
  },
  BeforeAfter: {
    parts: [p('labels', 'Labels', '.ba-label', 'box'), p('handle', 'Divider', '.ba-handle', 'surface'), p('knob', 'Handle', '.ba-knob', 'button')]
  },
  BackToTop: { parts: [p('button', 'Button', '.bb', 'button'), p('arrow', 'Arrow', '.bb-arrow', 'box')] },
  ScrollProgress: { parts: [p('track', 'Track', '.bp', 'surface'), p('bar', 'Bar', '.bp-bar', 'surface')] },
  HighlightText: { parts: [p('text', 'Text', '.hl'), p('mark', 'Highlight', '.hl-mark', 'surface')] },
  ImageReveal: { parts: [p('frame', 'Frame', '.ir', 'surface'), p('curtain', 'Curtain', '.ir-curtain', 'surface')] },
  ParallaxImage: { parts: [p('frame', 'Frame', '.pi', 'surface')] },
  StickerClick: { parts: [p('sticker', 'Stickers', '.bs-sticker-layer img', 'box')] }
};
