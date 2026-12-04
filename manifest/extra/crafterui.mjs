/**
 * CrafterUI elements: every text, label, link and state editable, and one
 * Style group per visible piece. Merged over manifest/overrides.mjs (see
 * manifest/extra/README.md): `props` key by key, `parts` appended.
 *
 * Parts: `match` is a piece of ONE JSX opening tag found once in the
 * component's source (vendor/crafterui/registry/crafterui/ui/<module>.tsx) or
 * its adapter (src/adapters/crafterui/<Name>.tsx); `selector` is CSS inside the
 * element, for pieces without a tag of their own in those files.
 */

const IMG = n => `https://picsum.photos/seed/rbb${n}/800/800`;
const items = (fields, extra = {}) => ({ kind: 'items', fields, ...extra });
const part = (key, label, match, type = 'text') => ({ key, label, match, type });
const css = (key, label, selector, type = 'text') => ({ key, label, selector, type });

/* Repeater field shorthands */
const F = {
  text: label => ({ type: 'text', label }),
  image: (label = 'Image') => ({ type: 'image', label }),
  link: (label = 'Link') => ({ type: 'link', label }),
  color: label => ({ type: 'color', label }),
  bool: label => ({ type: 'checkbox', label }),
  icon: (label = 'Icon') => ({ type: 'icon', label }),
  lines: label => ({ type: 'lines', label })
};

const text = (def, label, description) => ({ kind: 'text', ...(def !== undefined ? { default: def } : {}), ...(label ? { label } : {}), ...(description ? { description } : {}) });
const bool = (label, def, description) => ({ kind: 'bool', label, ...(def ? { default: true } : {}), ...(description ? { description } : {}) });
const color = (label, def) => ({ kind: 'color', label, default: def });
const icon = (label, description) => ({ kind: 'icon', label, ...(description ? { description } : {}) });
const link = (label, description) => ({ kind: 'link', label, ...(description ? { description } : {}) });

/* Link fields added to the item repeaters. */
const LINK = { href: F.link(), newTab: F.bool('Open link in new tab') };
const ARIA = 'Read by screen readers.';

export default {
  ArrowTooltip: {
    props: {
      link: link('Trigger link', 'The trigger text becomes a link.'),
      newTab: bool('Open link in new tab'),
      arrow: bool('Arrow', true, 'The outlined arrow under the tooltip. It follows the Background and Borders colors: turn it off when you restyle the tooltip.')
    },
    parts: [
      part('tooltip', 'Tooltip', 'side={side}', 'box')
    ]
  },

  CorridorCarousel: {
    props: {
      walls: { kind: 'select', multiple: true, label: 'Walls', options: ['left', 'right', 'ceiling', 'floor'], default: ['left', 'right', 'ceiling', 'floor'], description: 'Which planes of the corridor carry pictures.' },
      label: text(undefined, 'Accessible name', `${ARIA} Default: “Picture corridor”.`)
    },
    parts: [
      part('frame', 'Frame', 'bg-muted absolute inset-0 m-auto overflow-hidden', 'surface'),
      part('image', 'Image', 'size-full object-cover', 'surface'),
      part('fog', 'Depth fog', 'background: stage.fog', 'surface')
    ]
  },

  CountdownTimer: {
    props: {
      separator: text(':', 'Separator', 'Between minutes and seconds.'),
      playIcon: icon('Play icon'),
      pauseIcon: icon('Pause icon'),
      resetIcon: icon('Reset icon'),
      startLabel: text('Start timer', 'Play button label', ARIA),
      pauseLabel: text('Pause timer', 'Pause button label', ARIA),
      resetLabel: text('Reset timer', 'Reset button label', ARIA)
    },
    parts: [
      part('separator', 'Separator', 'className="px-[0.04em]"'),
      part('controls', 'Controls bar', 'flex w-fit items-center gap-2', 'surface')
    ]
  },

  DitherHelixCarousel: {
    props: {
      items: items(
        { image: F.image(), title: F.text('Title'), ...LINK },
        { title: 'title', default: ['Field', 'Signal', 'Drift', 'Bloom', 'Tide', 'Ember', 'Halo', 'North'].map((title, i) => ({ image: { url: IMG(i + 100), external: true }, title })), description: 'The title of the card in front links to its Link.' }
      ),
      counter: bool('Counter', true, 'Position and total, bottom right.'),
      counterSeparator: text(undefined, 'Counter separator', 'Default: “/”.'),
      label: text(undefined, 'Accessible name', `${ARIA} Default: the brand, else “Gallery”.`)
    },
    parts: [
      css('counterTotal', 'Counter total', '[data-rbb-part=counter] > span')
    ]
  },

  DynamicIsland: {
    adapter: true,
    props: {
      showControls: bool('State buttons', false, 'A row of buttons under the island that switch it between its states.'),
      controlStates: { kind: 'select', multiple: true, label: 'Buttons', options: ['idle', 'ring', 'silent', 'timer'], default: ['idle', 'ring', 'silent', 'timer'] },
      idleLabel: text('Idle', 'Idle button label'),
      ringLabel: text('Ring', 'Ring label'),
      silentLabel: text('Silent', 'Silent label'),
      timerLabel: text('Timer', 'Timer label'),
      ringColor: color('Ring color', '#30D158'),
      silentColor: color('Silent color', '#FD4F30'),
      timerColor: color('Timer color', '#E9A23C'),
      pauseLabel: text('Pause timer', 'Pause button label', ARIA),
      resumeLabel: text('Resume timer', 'Resume button label', ARIA),
      cancelLabel: text('Cancel timer', 'Cancel button label', ARIA)
    },
    parts: [
      part('thumb', 'Switch thumb', 'absolute top-1/2 left-[5px] h-[18px]', 'surface'),
      part('pauseButton', 'Pause button', 'aria-label={paused ?', 'button'),
      part('cancelButton', 'Cancel button', 'bg-[#5A5A5E]', 'button'),
      part('controls', 'State buttons bar', 'flex flex-wrap items-center justify-center gap-7', 'surface'),
      part('controlButton', 'State button', "'cursor-pointer text-sm font-medium transition-colors'")
    ]
  },

  GlassLensCarousel: {
    props: {
      items: items(
        { image: F.image(), title: F.text('Title'), caption: F.text('Caption'), ...LINK },
        { title: 'title', default: ['Morning light', 'Salt flats', 'Night drive', 'Glasshouse', 'Low tide', 'Old town'].map((title, i) => ({ image: { url: IMG(i + 110), external: true }, title, caption: 'Drag or click to explore' })), description: 'The title of the centred panel links to its Link.' }
      ),
      counter: bool('Counter', true, 'Position and total, bottom right.'),
      counterSeparator: text(undefined, 'Counter separator', 'Default: “/”.'),
      label: text(undefined, 'Accessible name', `${ARIA} Default: the brand, else “Gallery”.`)
    },
    parts: [
      css('counterTotal', 'Counter total', '[data-rbb-part=counter] > span')
    ]
  },

  HandwrittenResponse: {
    props: {
      children: { kind: 'textarea', label: 'Text', default: 'Thanks for reaching out. I read every message myself and will get back to you soon.', description: 'Marks: ==highlighted==, ((circled)), ~~struck through~~.' }
    },
    parts: [
      part('highlight', 'Highlighter', 'absolute right-[-0.24em] bottom-[0.12em]', 'surface'),
      part('circle', 'Circle mark', 'absolute top-[0.04em] left-[-0.26em]'),
      part('strike', 'Strike mark', 'absolute bottom-[0.30em] left-0')
    ]
  },

  HeroCarousel: {
    adapter: true,
    props: {
      items: items(
        { title: F.text('Title'), image: F.image(), credit: F.text('Credit'), meta: F.lines('Details (one per line)'), accent: F.color('Accent'), ...LINK },
        {
          title: 'title',
          default: ['Alpine', 'Coastline', 'Desert', 'Harbor', 'Meadow', 'Summit'].map((title, i) => ({
            title,
            image: { url: IMG(i + 120), external: true },
            credit: 'Photo series',
            meta: `0${i + 1}\nCollection 2026`
          })),
          description: 'The headline of the focused slide links to its Link.'
        }
      ),
      showBack: bool('Back button', false, 'Top bar, left of the brand. Without a link it goes back in the browser history.'),
      backLabel: text('Back', 'Back label'),
      backLink: link('Back link'),
      backNewTab: bool('Back: open in new tab'),
      showMenu: bool('Menu button', false, 'Top bar, right of the brand.'),
      menuLabel: text('Menu', 'Menu label'),
      menuLink: link('Menu link'),
      menuNewTab: bool('Menu: open in new tab'),
      label: text('Featured looks', 'Accessible name', ARIA)
    },
    parts: [
      part('backButton', 'Back button', 'onClick={onBack}', 'box'),
      part('menuButton', 'Menu button', 'onClick={onMenu}', 'box'),
      part('wash', 'Shade gradient', 'bg-gradient-to-b from-black/40', 'surface'),
      part('grain', 'Grain', 'opacity-[0.22] mix-blend-overlay', 'surface'),
      part('card', 'Card', 'relative shrink-0 overflow-hidden rounded-none bg-white/5', 'surface'),
      part('cardShade', 'Card shade', '"absolute inset-0 bg-black"', 'surface'),
      part('railTrack', 'Progress track', 'relative mt-2 h-px w-full bg-white/25', 'surface'),
      part('railIndicator', 'Progress indicator', 'absolute inset-y-0 bg-white', 'surface')
    ]
  },

  LetterReveal: {
    props: {
      soundOnLabel: text('Turn tick sound on', 'Sound on label', ARIA),
      soundOffLabel: text('Turn tick sound off', 'Sound off label', ARIA)
    },
    parts: [
      part('hintLine', 'Scroll hint line', 'bg-foreground/20 mb-3 h-10 w-px', 'surface')
    ]
  },

  MercuryDial: {
    adapter: true,
    props: {
      menu: { kind: 'menu', label: 'WordPress menu', description: 'Its top-level items replace the drops below (each shows the first letter of its label).' },
      items: items(
        { label: F.text('Label'), icon: F.icon(), href: F.link(), newTab: F.bool('Open link in new tab') },
        {
          title: 'label',
          default: [['Text', 'ti-text'], ['Image', 'ti-image'], ['Video', 'ti-video-camera'], ['Link', 'ti-link'], ['Code', 'ti-console']].map(([label, i]) => ({ label, icon: { library: 'themify', icon: i } })),
          description: 'The label is read by screen readers; a drop with a link follows it when chosen.'
        }
      )
    },
    parts: [
      part('trigger', 'Button icon', 'aria-haspopup="menu"'),
      part('drop', 'Drop icon', 'aria-label={items[i].label}')
    ]
  },

  MercuryMenu: {
    adapter: true,
    props: {
      menu: { kind: 'menu', label: 'WordPress menu', description: 'Its top-level items replace the rows below.' },
      items: items(
        { label: F.text('Label'), icon: F.icon(), href: F.link(), newTab: F.bool('Open link in new tab') },
        {
          title: 'label',
          default: [['Heading', 'ti-text'], ['Image', 'ti-image'], ['Gallery', 'ti-gallery'], ['Quote', 'ti-quote-left'], ['Divider', 'ti-line-dashed']].map(([label, i]) => ({ label, icon: { library: 'themify', icon: i } })),
          description: 'A row with a link follows it when chosen.'
        }
      )
    },
    parts: [
      part('trigger', 'Button icon', 'aria-haspopup="menu"'),
      part('itemIcon', 'Item icon', 'className="flex shrink-0"'),
      part('itemLabel', 'Item label', 'className="truncate"')
    ]
  },

  MoltenRingCarousel: {
    props: {
      items: items(
        { image: F.image(), title: F.text('Title'), meta: F.text('Meta'), ...LINK },
        { title: 'title', default: ['Orbit', 'Vessel', 'Spectrum', 'Garden', 'Mirage', 'Current', 'Vapor', 'Canopy'].map((title, i) => ({ image: { url: IMG(i + 130), external: true }, title, meta: `No. ${i + 1}` })), description: 'The title of the card in front links to its Link.' }
      ),
      counter: bool('Position number', true, 'The number above the title.'),
      label: text(undefined, 'Accessible name', `${ARIA} Default: the brand, else “Gallery”.`)
    }
  },

  SpineAccordion: {
    props: {
      items: items(
        { title: F.text('Title'), image: F.image(), meta: F.text('Meta'), ...LINK },
        { title: 'title', default: ['Atlas', 'Bloom', 'Cinder', 'Delta', 'Echo', 'Fable', 'Grove', 'Harbor', 'Iris'].map((title, i) => ({ title, image: { url: IMG(i + 140), external: true }, meta: `0${i + 1}` })), description: 'A click on an open panel follows its Link.' }
      )
    },
    parts: [
      part('panel', 'Panel', 'border-border relative min-h-[var(--spine)]', 'surface'),
      part('art', 'Picture frame', 'bg-muted absolute inset-x-3 top-[var(--spine)]', 'surface'),
      part('spineText', 'Spine text', 'absolute inset-x-4 top-4 flex items-start')
    ]
  },

  SuperHoverList: {
    props: {
      items: items(
        { title: F.text('Title'), subtitle: F.text('Subtitle'), meta: F.text('Meta'), image: F.image(), ...LINK },
        {
          title: 'title',
          default: [
            ['Northern Lights', 'Aurora Field', '3:42'],
            ['Glass Cities', 'Paper Planes', '4:05'],
            ['Low Tide', 'Coastline', '2:58'],
            ['Slow Motion', 'Neon Garden', '3:21'],
            ['Afterglow', 'Night Drive', '4:47']
          ].map(([title, subtitle, meta], i) => ({ title, subtitle, meta, image: { url: IMG(i + 150), external: true } })),
          description: 'A row with a link is a link.'
        }
      ),
      numbers: bool('Row numbers', true),
      numberDigits: { kind: 'number', label: 'Number digits', min: 1, max: 6, step: 1, default: 3, description: 'Zero-padded: 3 gives 001.' },
      emptyMeta: text('—', 'Empty meta', 'Shown in rows without meta.')
    },
    parts: [
      part('row', 'Row', 'col-span-5 grid grid-cols-subgrid', 'surface'),
      part('artwork', 'Artwork', 'sh-art pointer-events-none', 'surface')
    ]
  },

  ThemeToggle: {
    props: {
      children: icon('Icon', 'Replaces the contrast glyph.'),
      darkIcon: icon('Icon in dark theme', 'Shown instead while the dark theme is on.'),
      label: text('Toggle theme', 'Accessible name', ARIA)
    }
  },

  UsernameReel: {
    parts: [
      part('name', 'Names', 'leading-[1.2] whitespace-nowrap transition-[color,opacity]'),
      part('fadeTop', 'Top fade', '"pointer-events-none absolute inset-x-0 top-0"', 'surface'),
      part('fadeBottom', 'Bottom fade', '"pointer-events-none absolute inset-x-0 bottom-0"', 'surface')
    ]
  },

  WorksWheel: {
    props: {
      items: items(
        { title: F.text('Title'), image: F.image(), href: F.link(), newTab: F.bool('Open link in new tab') },
        { title: 'title', default: ['Lumen', 'Parallel', 'Fieldnotes', 'Monolith', 'Kinfolk', 'Overcast', 'Tidal', 'Arcadia'].map((title, i) => ({ title, image: { url: IMG(i + 160), external: true } })) }
      )
    },
    parts: [
      part('card', 'Card', 'bg-muted shadow-foreground/12 relative block', 'surface'),
      part('image', 'Image', 'size-full object-cover', 'surface'),
      part('listItem', 'List item', 'focus-visible:outline-foreground cursor-pointer transition-colors')
    ]
  }
};
