/**
 * React Bits · Components: more content and style settings, merged over
 * manifest/overrides.mjs (see manifest/extra/README.md).
 *
 * Content: everything the visitor reads (menu texts, aria labels, WordPress
 * menus, CTA buttons, missing item fields). Parts: one "Style: …" group per
 * visible piece, aimed at the component's own class names (`selector`): every
 * component of this category has stable BEM-like classes, and several pieces
 * are built in helpers or repeated, where a source `match` cannot reach.
 *
 * `group` on a spec says where the control belongs (Content for texts and
 * menus, Settings for aria labels); tools/generate.mjs guesses it from the
 * prop name until it reads this key.
 */

const IMG = n => `https://picsum.photos/seed/rbb${n}/800/800`;
const CONTENT = 'rbbContent';
const SETTINGS = 'rbbSettings';

const items = (fields, extra = {}) => ({ kind: 'items', fields, ...extra });
/** Part aimed at a CSS selector inside the element (comma list allowed). */
const sel = (key, label, selector, type = 'text') => ({ key, label, selector, type });
const text = (def, label, description, group = CONTENT) => ({ kind: 'text', default: def, group, ...(label ? { label } : {}), ...(description ? { description } : {}) });
/** Accessible name read by screen readers only. */
const aria = (def, label, description) => text(def, label, description, SETTINGS);
const link = (label, description) => ({ kind: 'link', label, group: CONTENT, ...(description ? { description } : {}) });
const bool = label => ({ kind: 'bool', label, group: CONTENT });
const icon = (label, description) => ({ kind: 'icon', label, group: CONTENT, ...(description ? { description } : {}) });
const wpMenu = (description = 'Its items replace the items below.') => ({ kind: 'menu', label: 'WordPress menu', group: CONTENT, description });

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

export default {
  /* ───────────── menus ───────────── */

  CardNav: {
    props: {
      menu: wpMenu('One card per top-level item, its sub-items as the card links. Replaces the cards below.'),
      openLabel: text('Menu', 'Menu button text'),
      closeLabel: text('Close', 'Close button text'),
      logoAlt: text('Logo', 'Logo alt text'),
      ariaLabel: aria('Main', 'Navigation aria label')
    },
    parts: [
      sel('panel', 'Panel', '.card-nav__panel', 'surface'),
      sel('bar', 'Top bar', '.card-nav__bar', 'surface'),
      sel('menuButton', 'Menu button', '.card-nav__menu', 'box'),
      sel('menuText', 'Menu button text', '.card-nav__menu-label'),
      sel('burger', 'Burger lines', '.card-nav__line', 'surface'),
      sel('logo', 'Logo', '.card-nav__logo', 'box'),
      sel('cta', 'CTA button', '.card-nav__cta', 'box'),
      sel('card', 'Cards', '.card-nav__card', 'surface'),
      sel('cardLabel', 'Card titles', '.card-nav__label'),
      sel('description', 'Card descriptions', '.card-nav__description'),
      sel('link', 'Card links', '.card-nav__link', 'box'),
      sel('arrow', 'Link arrows', '.card-nav__arrow', 'button')
    ]
  },

  StaggeredMenu: {
    props: {
      menu: wpMenu(),
      items: items(
        { label: F.text('Label'), ariaLabel: F.text('Aria label'), link: F.link(), newTab: F.bool('Open in new tab') },
        { title: 'label', default: ['Home', 'About', 'Services', 'Contact'].map(label => ({ label, link: { type: 'external', url: '#' } })) }
      ),
      logoAlt: text('Logo', 'Logo alt text'),
      logoLink: link('Logo link', 'Empty: the logo is not a link.'),
      ctaLabel: text('', 'Button text', 'Button under the items. Empty: no button.'),
      ctaLink: link('Button link'),
      ctaNewTab: bool('Open the button link in a new tab'),
      openLabel: text('Menu', 'Menu button text'),
      closeLabel: text('Close', 'Close button text'),
      openAriaLabel: aria('Open menu', 'Menu button aria label (closed)'),
      closeAriaLabel: aria('Close menu', 'Menu button aria label (open)'),
      socialsTitle: text('Socials', 'Social links title'),
      emptyLabel: text('No items', 'Text without items')
    },
    parts: [
      sel('header', 'Header', '.staggered-menu-header', 'surface'),
      sel('logo', 'Logo', '.sm-logo-img', 'box'),
      sel('toggle', 'Menu button', '.sm-toggle', 'box'),
      sel('toggleText', 'Menu button text', '.sm-toggle-textWrap'),
      sel('toggleIcon', 'Menu button icon', '.sm-icon', 'button'),
      sel('layers', 'Opening layers', '.sm-prelayer', 'surface'),
      sel('panel', 'Panel', '.staggered-menu-panel', 'surface'),
      sel('item', 'Items', '.sm-panel-item', 'box'),
      sel('itemLabel', 'Item labels', '.sm-panel-itemLabel'),
      sel('number', 'Item numbers', '.sm-panel-list[data-numbering] .sm-panel-item::after'),
      sel('cta', 'Button', '.sm-cta', 'box'),
      sel('socialsTitle', 'Social links title', '.sm-socials-title'),
      sel('socialLink', 'Social links', '.sm-socials-link', 'box')
    ]
  },

  BubbleMenu: {
    props: {
      menu: wpMenu(),
      items: items(
        {
          label: F.text('Label'), href: F.link(), newTab: F.bool('Open in new tab'), ariaLabel: F.text('Aria label'), rotation: F.number('Rotation'),
          hoverBg: { ...F.color('Hover background'), path: 'hoverStyles.bgColor' }, hoverText: { ...F.color('Hover text'), path: 'hoverStyles.textColor' }
        },
        { title: 'label' }
      ),
      logoLink: link('Logo link', 'Empty: the logo is not a link.'),
      logoAlt: text('Logo', 'Logo alt text'),
      menuAriaLabel: aria('Toggle menu', 'Menu button aria label'),
      ariaLabel: aria('Main navigation', 'Navigation aria label')
    },
    parts: [
      sel('logo', 'Logo bubble', '.logo-bubble', 'box'),
      sel('logoImage', 'Logo image', '.bubble-logo', 'box'),
      sel('toggle', 'Menu button', '.toggle-bubble', 'button'),
      sel('lines', 'Menu button lines', '.menu-line', 'surface'),
      sel('overlay', 'Open menu backdrop', '.bubble-menu-items', 'surface'),
      sel('pill', 'Links', '.pill-link', 'box'),
      sel('pillLabel', 'Link labels', '.pill-label')
    ]
  },

  PillNav: {
    props: {
      menu: wpMenu(),
      ctaLabel: text('', 'Button text', 'Button after the links. Empty: no button.'),
      ctaLink: link('Button link'),
      ctaNewTab: bool('Open the button link in a new tab'),
      logoAlt: text('Logo', 'Logo alt text'),
      openMenuLabel: aria('Open menu', 'Menu button aria label (closed)', 'Small screens: the links fold into a menu button.'),
      closeMenuLabel: aria('Close menu', 'Menu button aria label (open)'),
      ariaLabel: aria('Main', 'Navigation aria label')
    },
    parts: [
      sel('logo', 'Logo', '.pill-nav__logo', 'button'),
      sel('bar', 'Bar', '.pill-nav__bar', 'surface'),
      sel('item', 'Links', '.pill-nav__item', 'box'),
      sel('activeItem', 'Current link', '.pill-nav__item[aria-current]', 'box'),
      sel('highlight', 'Hover highlight', '.pill-nav__fill, .pill-nav__glide', 'surface'),
      sel('dot', 'Current link dot', '.pill-nav__dot', 'button'),
      sel('cta', 'Button', '.pill-nav__cta', 'box'),
      sel('toggle', 'Menu button', '.pill-nav__toggle', 'button'),
      sel('panel', 'Small-screen menu', '.pill-nav__panel', 'surface'),
      sel('row', 'Small-screen links', '.pill-nav__row', 'box')
    ]
  },

  GooeyNav: {
    props: { menu: wpMenu() },
    parts: [
      sel('bar', 'Bar', '.gooey-nav', 'surface'),
      sel('link', 'Links', '.gooey-nav__link', 'box'),
      sel('activeLink', 'Current link text', '.gooey-nav__list--active .gooey-nav__link'),
      sel('icon', 'Icons', '.gooey-nav__icon')
    ]
  },

  FlowingMenu: {
    props: {
      menu: wpMenu(),
      menuImages: { kind: 'images', label: 'Images (for a WordPress menu)', description: 'One per link, in order, shown in the marquee when the links come from a WordPress menu.' },
      ariaLabel: aria('Menu', 'Navigation aria label')
    },
    parts: [
      sel('item', 'Rows', '.flowing-menu__item', 'surface'),
      sel('link', 'Links', '.flowing-menu__link', 'box'),
      sel('label', 'Labels', '.flowing-menu__label-text'),
      sel('index', 'Numbers', '.flowing-menu__index'),
      sel('meta', 'Meta texts', '.flowing-menu__meta'),
      sel('arrow', 'Arrows', '.flowing-menu__arrow'),
      sel('divider', 'Dividers', '.flowing-menu__divider', 'surface'),
      sel('band', 'Marquee band', '.flowing-menu__band', 'surface'),
      sel('marquee', 'Marquee text', '.flowing-menu__part-text'),
      sel('image', 'Marquee images', '.flowing-menu__image', 'box')
    ]
  },

  LineSidebar: {
    props: {
      menu: wpMenu(),
      // Same stored rows as the former text list (field `text`), plus a link.
      items: items({ text: F.text('Label'), link: F.link(), newTab: F.bool('Open in new tab') }, { title: 'text', label: 'Items' })
    },
    parts: [
      sel('label', 'Items', '.line-sidebar__label', 'box'),
      sel('activeLabel', 'Current item', '.line-sidebar__item[aria-current] .line-sidebar__label', 'box'),
      sel('index', 'Numbers', '.line-sidebar__index'),
      sel('marker', 'Markers', '.line-sidebar__marker', 'surface')
    ]
  },

  InfiniteMenu: {
    props: {
      ariaLabel: aria('Infinite menu', 'Aria label'),
      actionLabel: aria('Open', 'Button aria label', 'Read before the item title, e.g. "Open Studio".')
    },
    parts: [
      sel('info', 'Info block', '.infinite-menu__info', 'surface'),
      sel('title', 'Title', '.infinite-menu__title'),
      sel('description', 'Description', '.infinite-menu__description'),
      sel('action', 'Button', '.infinite-menu__action', 'button')
    ]
  },

  Dock: {
    props: {
      items: items(
        {
          icon: F.icon(), label: F.text('Label'), href: F.link(), newTab: F.bool('Open in new tab'), active: F.bool('Active'), badge: F.text('Badge'), separator: F.bool('Separator before'),
          menu: { type: 'linklist', label: 'Menu (one per line: Label | URL)', description: 'Opens on press and hold, or right click.' }
        },
        {
          title: 'label',
          default: [
            ['Home', 'ti-home', { active: true }],
            ['Archive', 'ti-archive', { badge: '3' }],
            ['Profile', 'ti-user', {}],
            ['Settings', 'ti-settings', { separator: true }]
          ].map(([label, i, extra]) => ({ label, icon: { library: 'themify', icon: i }, ...extra }))
        }
      )
    },
    parts: [
      sel('bar', 'Bar', '.dock::before', 'surface'),
      sel('tile', 'Icon tiles', '.dock-tile', 'surface'),
      sel('icon', 'Icons', '.dock-face'),
      sel('label', 'Labels', '.dock-label', 'box'),
      sel('badge', 'Badges', '.dock-badge', 'box'),
      sel('dot', 'Active dots', '.dock-dot', 'button'),
      sel('separator', 'Separators', '.dock-separator', 'surface')
    ]
  },

  OptionWheel: {
    props: { ariaLabel: aria('Option wheel', 'Aria label') },
    parts: [
      sel('option', 'Options', '.option-wheel__item'),
      sel('selected', 'Selected option', '.option-wheel__item--selected')
    ]
  },

  /* ───────────── galleries and carousels ───────────── */

  AccordionGallery: {
    props: {
      items: items({ image: F.image(), label: F.text('Label'), link: F.link(), newTab: F.bool('Open in new tab'), alt: F.text('Alt text') }, { title: 'label' }),
      ariaLabel: aria('Image accordion gallery', 'Aria label')
    },
    parts: [
      sel('panel', 'Panels', '.ag-panel', 'surface'),
      sel('activePanel', 'Open panel', '.ag-panel--active', 'surface'),
      sel('overlay', 'Panel shade', '.ag-panel__overlay', 'surface'),
      sel('caption', 'Caption', '.ag-panel__label', 'box'),
      sel('bar', 'Caption bar', '.ag-panel__bar', 'surface'),
      sel('label', 'Caption text', '.ag-panel__text')
    ]
  },

  BounceCards: {
    props: {
      links: { kind: 'strings', label: 'Card links', description: 'One URL per card, in the order of the images. A card with a link opens it when clicked.' }
    },
    parts: [sel('card', 'Cards', '.bounce-cards__card', 'box')]
  },

  CardSwap: {
    props: {
      items: items({ title: F.text('Title'), image: F.image(), icon: F.icon(), alt: F.text('Alt text'), link: { ...F.link(), label: 'Link (opened from the front card)' } }, { title: 'title' }),
      ariaLabel: aria('Card stack', 'Aria label')
    },
    parts: [
      sel('card', 'Cards', '.card-swap-item', 'surface'),
      sel('head', 'Card headers', '.card-swap-head', 'surface'),
      sel('icon', 'Icons', '.card-swap-icon'),
      sel('title', 'Titles', '.card-swap-title'),
      sel('media', 'Images', '.card-swap-media', 'box')
    ]
  },

  Carousel: {
    props: {
      ariaLabel: aria('Carousel', 'Aria label'),
      prevLabel: aria('Previous slide', 'Previous button aria label'),
      nextLabel: aria('Next slide', 'Next button aria label'),
      slideLabel: aria('Go to slide', 'Indicator aria label', 'Read before the slide number.')
    },
    parts: [
      sel('card', 'Slides', '.carousel-card', 'surface'),
      sel('icon', 'Icons', '.carousel-icon'),
      sel('title', 'Titles', '.carousel-title'),
      sel('description', 'Descriptions', '.carousel-description'),
      sel('arrow', 'Arrows', '.carousel-arrow', 'button'),
      sel('dot', 'Dots', '.carousel-dot-mark', 'button'),
      sel('bar', 'Progress bars', '.carousel-bar-track', 'surface'),
      sel('counter', 'Counter', '.carousel-counter')
    ]
  },

  ChromaGrid: {
    props: {
      items: items(
        { image: F.image(), title: F.text('Title'), subtitle: F.text('Subtitle'), url: F.link(), sameTab: F.bool('Open the link in the same tab'), accent: F.color('Accent'), borderColor: F.color('Border color'), alt: F.text('Alt text') },
        { title: 'title' }
      )
    },
    parts: [
      sel('card', 'Cards', '.chroma-card', 'surface'),
      sel('media', 'Images', '.chroma-media', 'box'),
      sel('info', 'Info block', '.chroma-info', 'surface'),
      sel('title', 'Titles', '.chroma-title'),
      sel('subtitle', 'Subtitles', '.chroma-subtitle')
    ]
  },

  CircularCarousel: {
    props: {
      items: items({ src: F.image(), title: F.text('Title'), subtitle: F.text('Subtitle'), alt: F.text('Alt text'), link: { ...F.link(), label: 'Link (opened from the centred card)' } }, { title: 'title' }),
      ariaLabel: aria('Image carousel', 'Aria label')
    },
    parts: [
      sel('card', 'Cards', '.circular-carousel__frame', 'surface'),
      sel('caption', 'Caption', '.circular-carousel__caption', 'box'),
      sel('title', 'Title', '.circular-carousel__title'),
      sel('subtitle', 'Subtitle', '.circular-carousel__subtitle'),
      sel('count', 'Counter', '.circular-carousel__count')
    ]
  },

  CircularGallery: {
    props: {
      ariaLabel: aria('Image gallery', 'Aria label'),
      closeLabel: aria('Close', 'Close button aria label')
    },
    parts: [
      sel('caption', 'Opened image description', '.circular-gallery-caption-text'),
      sel('close', 'Close button', '.circular-gallery-close', 'button')
    ]
  },

  DepthCarousel: {
    props: {
      ariaLabel: aria('Depth carousel', 'Aria label'),
      prevLabel: aria('Previous slide', 'Previous button aria label'),
      nextLabel: aria('Next slide', 'Next button aria label'),
      slideLabel: aria('Go to slide', 'Dot aria label', 'Read before the slide number.')
    },
    parts: [
      sel('card', 'Cards', '.depth-carousel__card', 'surface'),
      sel('arrow', 'Arrows', '.depth-carousel__arrow', 'button'),
      sel('dots', 'Dots bar', '.depth-carousel__dots', 'surface'),
      sel('dot', 'Dots', '.depth-carousel__dot', 'button')
    ]
  },

  DomeGallery: {
    parts: [
      sel('tile', 'Images', '.item__image', 'box'),
      sel('scrim', 'Backdrop of the opened image', '.viewer .scrim', 'surface')
    ]
  },

  DriftWall: {
    props: {
      items: items({ image: F.image(), title: F.text('Title (alt text)'), href: F.link(), sameTab: F.bool('Open the link in the same tab') }, { title: 'title' }),
      ariaLabel: aria('Drifting wall of tiles', 'Aria label')
    },
    parts: [sel('tile', 'Tiles', '.drift-wall__inner', 'box')]
  },

  FlexCarousel: {
    props: {
      items: items({ src: F.image(), title: F.text('Title'), subtitle: F.text('Subtitle'), alt: F.text('Alt text'), link: { ...F.link(), label: 'Link (opened from the centred card)' } }, { title: 'title' }),
      ariaLabel: aria('Image carousel', 'Aria label')
    },
    parts: [
      sel('caption', 'Caption', '.flex-carousel__caption', 'box'),
      sel('title', 'Title', '.flex-carousel__title'),
      sel('subtitle', 'Subtitle', '.flex-carousel__subtitle'),
      sel('count', 'Counter', '.flex-carousel__count')
    ]
  },

  InfiniteSpiral: {
    props: {
      items: items(
        { src: F.image(), label: F.text('Label'), alt: F.text('Alt text'), href: F.link(), target: F.select('Link target', ['', '_blank']) },
        { title: 'label', default: [1, 2, 3, 4, 5, 6, 7, 8].map(n => ({ label: `Image ${n}`, src: { url: IMG(n + 60), external: true } })) }
      ),
      ariaLabel: aria('Infinite spiral gallery', 'Aria label')
    },
    parts: [sel('card', 'Cards', '.infinite-spiral__item', 'box')]
  },

  Masonry: {
    props: {
      items: items(
        { img: F.image(), title: F.text('Title'), description: F.text('Description'), alt: F.text('Alt text'), url: F.link(), sameTab: F.bool('Open the link in the same tab'), height: F.number('Height'), span: F.number('Column span') },
        {
          title: 'title',
          autoId: 'id',
          default: [400, 250, 600, 350, 500, 300, 450, 280, 520].map((height, i) => ({ title: `Image ${i + 1}`, img: { url: IMG(i + 70), external: true }, height }))
        }
      ),
      openLabel: text('Open', 'Lightbox link text'),
      closeLabel: aria('Close', 'Lightbox close aria label'),
      prevLabel: aria('Previous', 'Lightbox previous aria label'),
      nextLabel: aria('Next', 'Lightbox next aria label')
    },
    parts: [
      sel('card', 'Cards', '.masonry__card', 'surface'),
      sel('caption', 'Captions', '.masonry__caption', 'surface'),
      sel('title', 'Titles', '.masonry__title'),
      sel('text', 'Descriptions', '.masonry__text')
    ]
  },

  MorphSlider: {
    props: {
      ariaLabel: aria('Image morph slider', 'Aria label'),
      prevLabel: aria('Previous slide', 'Previous button aria label'),
      nextLabel: aria('Next slide', 'Next button aria label'),
      slideLabel: aria('Go to slide', 'Dot aria label', 'Read before the slide number.')
    },
    parts: [
      sel('caption', 'Caption', '.morph-slider-caption', 'box'),
      sel('captionText', 'Caption text', '.morph-slider-caption-text'),
      sel('controls', 'Buttons bar', '.morph-slider-controls', 'surface'),
      sel('button', 'Buttons', '.morph-slider-btn', 'button'),
      sel('dot', 'Dots', '.morph-slider-dot', 'button')
    ]
  },

  /* ───────────── lists, cards, stacks ───────────── */

  AnimatedList: {
    props: {
      items: items(
        { title: F.text('Title'), description: F.text('Description'), meta: F.text('Meta'), image: F.image(), icon: F.icon(), link: { ...F.link(), label: 'Link (opened when chosen)' }, newTab: F.bool('Open in new tab') },
        { title: 'title' }
      )
    },
    parts: [
      sel('list', 'List frame', '.animated-list', 'surface'),
      sel('item', 'Items', '.animated-list__item', 'box'),
      sel('selected', 'Selected item', '.animated-list__item[data-selected]', 'box'),
      sel('lead', 'Icons and images', '.animated-list__lead', 'button'),
      sel('title', 'Titles', '.animated-list__title'),
      sel('description', 'Descriptions', '.animated-list__description'),
      sel('meta', 'Meta texts', '.animated-list__meta')
    ]
  },

  BorderGlow: {
    parts: [
      sel('card', 'Card', '.border-glow-card', 'box'),
      sel('inner', 'Content area', '.border-glow-inner', 'surface')
    ]
  },

  Counter: {
    parts: [
      sel('digits', 'Digits', '.counter__digit, .counter__symbol'),
      sel('affix', 'Prefix and suffix', '.counter__affix')
    ]
  },

  DecayCard: {
    parts: [
      sel('card', 'Card', '.decay-card', 'box'),
      sel('content', 'Content area', '.decay-card__content', 'surface')
    ]
  },

  ElasticSlider: {
    props: {
      valuePrefix: text('', 'Text before the value', 'E.g. "$".'),
      valueSuffix: text('', 'Text after the value', 'E.g. "%".'),
      ariaLabel: aria('Slider', 'Aria label')
    },
    parts: [
      sel('track', 'Track', '.elastic-slider__track', 'surface'),
      sel('range', 'Filled range', '.elastic-slider__range', 'surface'),
      sel('thumb', 'Thumb', '.elastic-slider__thumb', 'button'),
      sel('value', 'Value', '.elastic-slider__value, .elastic-slider__bubble-text'),
      sel('bubble', 'Value bubble', '.elastic-slider__bubble', 'box'),
      sel('icon', 'Icons', '.elastic-slider__icon')
    ]
  },

  Folder: {
    parts: [
      sel('label', 'Tab label', '.folder-tab-text'),
      sel('doc', 'Documents', '.folder-doc', 'surface'),
      sel('docTitle', 'Document titles', '.folder-doc-title'),
      sel('docText', 'Document texts', '.folder-doc-text'),
      sel('photo', 'Photos', '.folder-photo', 'box')
    ]
  },

  GlassIcons: {
    props: {
      items: items(
        {
          icon: F.icon(), label: F.text('Label'),
          color: { ...F.color('Color'), description: 'Any CSS color, or one of the glass gradients: blue, purple, red, indigo, orange, green, teal, pink, graphite, silver.' },
          href: F.link(), target: F.select('Link target', ['', '_blank'])
        },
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
    },
    parts: [
      sel('glyph', 'Icons', '.glass-icon-glyph'),
      sel('label', 'Labels', '.glass-icon-label', 'box')
    ]
  },

  GlassSurface: {
    parts: [
      sel('surface', 'Surface', '.glass-surface', 'box'),
      sel('content', 'Content area', '.glass-surface__content', 'surface')
    ]
  },

  HoloCard: {
    parts: [sel('face', 'Card faces', '.holo-card__face', 'surface')]
  },

  MagicBento: {
    props: {
      items: items(
        {
          label: F.text('Label'), title: F.text('Title'), description: F.text('Description'), icon: F.icon(), image: F.image(), alt: F.text('Image alt text'),
          visual: F.select('Visual', ['', 'analytics', 'dashboard', 'collaboration', 'automation', 'integration', 'security']),
          content: { type: 'editor', label: 'Custom content (replaces label, visual and texts)' },
          href: F.link(), target: F.select('Link target', ['', '_blank']), colSpan: F.number('Column span'), rowSpan: F.number('Row span')
        },
        { title: 'title' }
      )
    },
    parts: [
      sel('card', 'Cards', '.magic-bento__card', 'surface'),
      sel('header', 'Card headers', '.magic-bento__header', 'surface'),
      sel('icon', 'Icons', '.magic-bento__icon'),
      sel('label', 'Labels', '.magic-bento__label', 'box'),
      sel('visual', 'Visuals', '.magic-bento__visual', 'surface'),
      sel('title', 'Titles', '.magic-bento__title'),
      sel('description', 'Descriptions', '.magic-bento__description'),
      sel('image', 'Images', '.magic-bento__image', 'box')
    ]
  },

  PixelCard: {
    parts: [sel('card', 'Card', '.pixel-card', 'box')]
  },

  ProfileCard: {
    action: 'onContactClick',
    props: {
      contactIcon: icon('Contact button icon', 'Empty: an envelope.'),
      handlePrefix: text('@', 'Handle prefix')
    },
    parts: [
      sel('card', 'Card', '.profile-card__body', 'surface'),
      sel('photo', 'Photo', '.profile-card__photo', 'box'),
      sel('name', 'Name', '.profile-card__name'),
      sel('title', 'Title', '.profile-card__title'),
      sel('footer', 'Footer', '.profile-card__footer', 'surface'),
      sel('avatar', 'Small avatar', '.profile-card__avatar', 'button'),
      sel('handle', 'Handle', '.profile-card__handle'),
      sel('status', 'Status', '.profile-card__status'),
      sel('contact', 'Contact button', '.profile-card__contact', 'box')
    ]
  },

  ReflectiveCard: {
    props: {
      badgeIcon: icon('Badge icon', 'Empty: a check mark.'),
      tileIcon: icon('Corner icon', 'Empty: a fingerprint.')
    },
    parts: [
      sel('badge', 'Badge', '.reflective-card__badge', 'box'),
      sel('status', 'Status', '.reflective-card__status', 'box'),
      sel('name', 'Name', '.reflective-card__name'),
      sel('role', 'Role', '.reflective-card__role'),
      sel('idLabel', 'ID label', '.reflective-card__label'),
      sel('idValue', 'ID value', '.reflective-card__value'),
      sel('tile', 'Corner icon', '.reflective-card__tile', 'button')
    ]
  },

  ScrollStack: {
    parts: [sel('card', 'Cards', '.scroll-stack-card', 'surface')]
  },

  SpecularButton: {
    parts: [
      sel('button', 'Button', '.specular-button', 'box'),
      sel('label', 'Label', '.specular-button__label')
    ]
  },

  SpotlightCard: {
    parts: [sel('card', 'Card', '.spotlight-card', 'box')]
  },

  Stack: {
    props: { ariaLabel: aria('Card stack', 'Aria label') },
    parts: [sel('card', 'Cards', '.stack-card', 'surface')]
  },

  Stepper: {
    props: {
      steps: items({ title: F.text('Title'), description: F.text('Description'), icon: F.icon('Icon (replaces the number)'), content: { type: 'editor', label: 'Content' } }, { title: 'title' }),
      stepLabel: aria('Step', 'Step aria label', 'Read before the step number.')
    },
    parts: [
      sel('frame', 'Frame', '.stepper', 'surface'),
      sel('badge', 'Step badges', '.stepper__badge', 'button'),
      sel('activeBadge', 'Current step badge', ".stepper__badge[data-status='active']", 'button'),
      sel('title', 'Step titles', '.stepper__title'),
      sel('description', 'Step descriptions', '.stepper__description'),
      sel('body', 'Content area', '.stepper__body', 'surface'),
      sel('back', 'Back button', '.stepper__button--back', 'box'),
      sel('next', 'Next button', '.stepper__button--next', 'box')
    ]
  },

  TiltedCard: {
    action: 'onClick',
    parts: [
      sel('image', 'Image', '.tilted-card__img', 'box'),
      sel('overlay', 'Overlay', '.tilted-card__overlay', 'surface'),
      sel('caption', 'Tooltip', '.tilted-card__caption', 'box')
    ]
  }
};
