/**
 * Hyperiux effects (backgrounds, buttons, carousels, cursor, loaders, scroll,
 * text, transitions, WebGL): every text, label, image and list of the demos
 * editable, with the demo content as defaults, and style parts for their
 * visible pieces. Merged over manifest/hyperiux-overrides.mjs.
 *
 * New on/off settings are "Hide …" checkboxes: an element saved before they
 * existed has no value for them, and unchecked means "as before".
 */

/* Repeater fields */
const F = {
  text: label => ({ type: 'text', label }),
  area: label => ({ type: 'textarea', label }),
  lines: label => ({ type: 'lines', label }),
  image: (label = 'Image') => ({ type: 'image', label }),
  link: (label = 'Link') => ({ type: 'link', label }),
  color: label => ({ type: 'color', label })
};
const items = (fields, extra = {}) => ({ kind: 'items', fields, ...extra });
const part = (key, label, match, type = 'text') => ({ key, label, match, type });
const sel = (key, label, selector, type = 'text') => ({ key, label, selector, type });

const text = (label, def, extra = {}) => ({ kind: 'text', label, ...(def !== undefined ? { default: def } : {}), ...extra });
const area = (label, def, extra = {}) => ({ kind: 'textarea', label, ...(def !== undefined ? { default: def } : {}), ...extra });
const color = (label, def, extra = {}) => ({ kind: 'color', label, ...(def !== undefined ? { default: def } : {}), ...extra });
const hide = (label, description) => ({ kind: 'bool', label, ...(description ? { description } : {}) });
const icon = (label = 'Icon', description) => ({ kind: 'icon', label, ...(description ? { description } : {}) });

/** Bricks image value of a demo URL. */
const img = url => ({ url, external: true });
const hex = value => ({ hex: value });
const PICSUM = seed => `https://picsum.photos/seed/${seed}/1600/1200`;
const CDN = 'https://pub-8abee449136941f5b0a1cd2c014534e9.r2.dev/vault-listing-images/assets-images';

const EMPTY_KEEPS = 'Leave empty to keep the default.';

export default {
  /* ───────────────────────── Backgrounds ───────────────────────── */
  HxDotTransition: {
    props: {
      word: text('Word', 'HYPERIUX', { description: 'Letters drawn one after another while no images are set.' }),
      images: { kind: 'images', label: 'Images', description: 'White shapes on a transparent background, drawn one after another. They replace the word.' }
    }
  },
  HxDottedGrid: {
    props: {
      desktopHint: text('Desktop hint', 'Click anywhere to change the pattern.'),
      mobileHint: text('Mobile hint', 'Works best on desktop'),
      mobileHintDetail: text('Mobile hint, second line', 'Here, tap & drag to explore'),
      hideMobileHint: hide('Hide the mobile hint'),
      showDesktopHint: { label: 'Show the desktop hint' }
    },
    parts: [
      part('desktopHint', 'Desktop hint', 'max-lg:hidden fixed bottom-15 left-1/2', 'box'),
      part('mobileHint', 'Mobile hint', 'hidden max-lg:flex fixed bottom-20 left-1/2', 'box')
    ]
  },
  HxMossGrid: {
    props: { backgroundColor: color('Background', '#0d0d0d') }
  },
  HxSpiderParticles: {
    props: {
      backgroundColor: color('Background color', '#000000'),
      hideOverlay: hide('Hide the overlay texts', 'Title, status, numbers and hints drawn over the particles.'),
      title: text('Title', 'Spider Web'),
      subtitle: text('Subtitle', 'Interactive particle field'),
      trackingLabel: text('Status while the pointer moves', 'Tracking'),
      idleLabel: text('Status at rest', 'Idle'),
      particlesLabel: text('Particles label', 'Particles'),
      radiusLabel: text('Radius label', 'Radius'),
      reachLabel: text('Reach label', 'Reach'),
      hint: text('Hint', 'Move your cursor to explore'),
      positionLabel: text('Position label', 'Position'),
      mobileTitle: text('Mobile notice title', 'Open on desktop'),
      mobileText: text('Mobile notice text', 'This effect is designed to be experienced with a cursor')
    },
    parts: [
      part('title', 'Title', 'text-4xl font-light text-white/90'),
      part('subtitle', 'Subtitle', 'text-md text-white/30 tracking-wide'),
      part('status', 'Status', 'text-sm tracking-widest uppercase transition-colors'),
      part('stats', 'Numbers', 'flex gap-6 max-lg:hidden', 'surface'),
      sel('statLabel', 'Number labels', '[data-rbb-part=stats] span:first-child'),
      sel('statValue', 'Number values', '[data-rbb-part=stats] span:last-child'),
      part('hint', 'Hint', 'text-sm text-white tracking-widest uppercase'),
      part('position', 'Position', 'font-mono text-md text-white/50'),
      part('mobileTitle', 'Mobile notice title', 'text-white text-3xl font-light'),
      part('mobileText', 'Mobile notice text', 'text-base text-white/50 tracking-wide')
    ]
  },

  /* ───────────────────────── Buttons ───────────────────────── */
  HxArrowFillButton: {
    props: {
      btnText: { label: 'Button text' },
      href: { kind: 'link', label: 'Link' },
      icon: icon('Icon', 'Replaces the arrow.'),
      animationDuration: { kind: 'number', label: 'Animation duration (s)', min: 0.1, max: 2, step: 0.05, default: 0.45 }
    },
    parts: [
      part('button', 'Button', 'group relative inline-flex h-[4.2vw]', 'box'),
      sel('label', 'Label', '.pb-px'),
      part('circle', 'Arrow circle', 'pointer-events-none absolute right-[var(--icon-right)]', 'button')
    ]
  },
  HxLinkButton: {
    props: {
      text: { label: 'Text' },
      mobileText: { label: 'Text on mobile' },
      href: { kind: 'link', label: 'Link' },
      icon: icon('Icon', 'Replaces the arrow.'),
      srText: text('Screen reader text', undefined, { placeholder: 'About #', description: 'Read by screen readers after the text. Empty: "About" and the link.' })
    },
    parts: [
      part('link', 'Link', 'group block w-fit cursor-pointer scale-150', 'box'),
      part('text', 'Text', 'className={underlineClassNames}')
    ]
  },
  HxScrambleLinkButton: {
    props: {
      text: { label: 'Text' },
      href: { kind: 'link', label: 'Link' },
      glyphs: text('Scramble characters', 'abcdefghijklmnopqrstuvwxyz0123456789'),
      icon: icon('Icon', 'Shown when Show arrow is on; replaces the arrow.')
    },
    parts: [
      part('link', 'Link', 'group inline-flex w-fit items-center gap-2 cursor-pointer text-[1.1vw]', 'box'),
      part('text', 'Text', 'className={innerClassName}')
    ]
  },
  HxMetallicButton: {
    action: 'onClick',
    props: {
      label: { label: 'Label' },
      viewMode: { kind: 'select', label: 'Show', options: ['text', 'icon'], labels: { text: 'Label', icon: 'Icon' }, default: 'text' },
      labelColor: color('Label color', '#666666'),
      icon: icon('Icon', 'Shown in icon mode instead of the sparkles.')
    },
    parts: [part('label', 'Label', 'text-sm font-normal whitespace-nowrap text-[#666666]')]
  },
  HxShinyButton: {
    action: 'onClick',
    props: { label: { label: 'Label' } },
    parts: [
      part('button', 'Button', 'className={`${scope} ${className}`}', 'box'),
      sel('label', 'Label', 'button > span')
    ]
  },

  /* ───────────────────────── Carousels ───────────────────────── */
  HxArcFlowCarousel: {
    props: {
      items: items(
        { src: F.image(), alt: F.text('Alt text'), label: F.text('Label'), title: F.text('Title'), description: F.area('Description') },
        {
          title: 'title',
          label: 'Cards',
          default: [
            ['h10', 'Editorial portrait', 'Editorial Portrait', 'Soft-focus studio portrait with a quiet, print-like color grade.'],
            ['h11', 'Studio still life', 'Studio Still Life', 'A minimal composition built around light falloff and glassy texture.'],
            ['h12', 'Type poster', 'Type Poster', 'Poster exploration balancing negative space, blur, and sharp letterforms.'],
            ['h13', 'Product campaign', 'Product Campaign', 'Commercial visual with polished highlights and a restrained luxury tone.'],
            ['h14', 'Landscape study', 'Landscape Study', 'Atmospheric frame capturing motion, depth, and a misty horizon line.'],
            ['h15', 'Motion frame', 'Motion Frame', 'A cinematic still chosen for its sweeping blur and directional energy.'],
            ['h22', 'Brand artwork', 'Brand Artwork', 'Graphic composition designed to feel tactile, glossy, and dimensional.'],
            ['h23', 'Cover art', 'Cover Art', 'A cover-style visual with sculptural forms and a cool editorial palette.']
          ].map(([seed, alt, title, description]) => ({ src: img(PICSUM(seed)), alt, title, description }))
        }
      )
    },
    parts: [
      part('card', 'Card', 'relative h-full w-full overflow-hidden rounded-[10px] bg-black/5', 'surface'),
      part('caption', 'Caption panel', 'pointer-events-none absolute inset-x-0 bottom-0 p-4 text-white', 'surface'),
      part('title', 'Title', 'text-[1.4vw] font-medium uppercase'),
      part('description', 'Description', 'mt-2 max-w-[22ch] text-[1.1vw]'),
      part('label', 'Label', 'absolute bottom-3 left-1/2 -translate-x-1/2 text-[0.7rem]')
    ]
  },
  HxEllipseCarousel: {
    props: {
      centerLabel: text('Center label', 'Ellipse Carousel'),
      items: items(
        { src: F.image(), alt: F.text('Alt text'), title: F.text('Title'), subtitle: F.text('Subtitle'), bgColor: F.color('Card color'), textColor: F.color('Text color') },
        {
          title: 'title',
          label: 'Cards',
          description: 'A card shows its image, or else its title and subtitle on its color.',
          default: [
            { bgColor: hex('#f5f5f2'), textColor: hex('#111111'), title: '↑' },
            { src: img('https://images.unsplash.com/photo-1500534623283-312aade485b7?w=600&h=900&fit=crop'), alt: 'Coastal landscape painting' },
            { src: img('https://images.unsplash.com/photo-1531123897727-8f129e1688ce?w=600&h=900&fit=crop'), alt: 'Studio portrait' },
            { bgColor: hex('#ffffff'), textColor: hex('#111111'), title: 'M' },
            { bgColor: hex('#0a0a0a'), textColor: hex('#ffffff'), title: '⌒', subtitle: 'Nike' },
            { bgColor: hex('#f2c94c'), textColor: hex('#111111'), title: 'Parks' },
            { src: img('https://images.unsplash.com/photo-1519681393784-d120267933ba?w=600&h=900&fit=crop'), alt: 'Mountain range' },
            { bgColor: hex('#111111'), textColor: hex('#ffffff'), title: 'Ext' },
            { src: img('https://images.unsplash.com/photo-1470252649378-9c29740c9fa8?w=600&h=900&fit=crop'), alt: 'Night sky' },
            { bgColor: hex('#dd4b39'), textColor: hex('#ffffff'), title: 'ÖH' },
            { src: img('https://images.unsplash.com/photo-1506863530036-1efeddceb993?w=600&h=900&fit=crop'), alt: 'Profile portrait' },
            { bgColor: hex('#2b3a67'), textColor: hex('#ffffff'), title: 'SSSIII' }
          ]
        }
      )
    },
    parts: [
      part('centerLabel', 'Center label', 'text-[3.4vw] font-medium tracking-tight text-black/90'),
      part('card', 'Card', 'absolute left-0 top-0 overflow-hidden shadow-xl will-change-transform', 'surface'),
      part('cardTitle', 'Card title', 'text-2xl font-black leading-none'),
      part('cardSubtitle', 'Card subtitle', 'text-[0.6rem] uppercase tracking-[0.2em] opacity-70')
    ]
  },
  HxOrbitFlipSlider: {
    props: {
      items: items(
        { image: F.image(), alt: F.text('Alt text') },
        {
          title: 'alt',
          autoId: 'id',
          label: 'Images',
          default: Array.from({ length: 16 }, (_, i) => ({ image: img(`https://picsum.photos/seed/orbit-flip-slider-${i}/400/500`), alt: `Selected work ${i + 1}` }))
        }
      ),
      initialMode: { kind: 'select', label: 'First layout', options: ['flat', 'tilt', 'ring', 'gallery'], default: 'flat' },
      hideModes: hide('Hide the layout buttons'),
      flatLabel: text('Flat button', 'Flat'),
      tiltLabel: text('Tilt button', 'Tilt'),
      ringLabel: text('Ring button', 'Ring'),
      galleryLabel: text('Gallery button', 'Gallery')
    },
    parts: [
      part('card', 'Card', 'orbit-flip-slider-card-inner relative', 'surface'),
      part('modes', 'Layout buttons', 'onClick={() => handleModeChange(m.key)}', 'box')
    ]
  },
  HxParallaxStripSlider: {
    props: {
      slides: items(
        { src: F.image(), title: F.text('Title'), chapter: F.text('Chapter') },
        {
          title: 'title',
          default: [
            ['strip1', 'Fire', 'Collection 01'],
            ['strip2', 'Allure', 'Collection 02'],
            ['strip3', 'Ember', 'Collection 03']
          ].map(([seed, title, chapter]) => ({ src: img(PICSUM(seed)), title, chapter }))
        }
      ),
      clueText: area('Clue text', 'Click either side and watch the next strip cut through.'),
      chapterPrefix: text('Chapter word', 'Collection', { description: 'Shown with the slide number when a slide has no chapter.' }),
      iconColor: color('Arrow color', '#000000'),
      autoplayDelay: { kind: 'number', label: 'Autoplay delay (ms)', min: 1000, max: 20000, step: 100, default: 5000 },
      prevLabel: text('Previous button label (screen readers)', 'Previous slide'),
      nextLabel: text('Next button label (screen readers)', 'Next slide')
    },
    parts: [
      part('chapter', 'Chapter', 'ref={chapterRef}'),
      part('title', 'Title', 'ref={titleRef}'),
      part('counter', 'Counter', 'ref={counterRef}'),
      part('clue', 'Clue', 'pointer-events-none absolute bottom-8 left-1/2 z-50', 'box'),
      part('progress', 'Progress bar', 'ref={progressRef}', 'surface'),
      part('navButton', 'Arrow buttons (mobile)', 'onClick={dir === "prev" ? onPrev : onNext}', 'button'),
      part('cursor', 'Cursor', 'flex size-15 items-center justify-center rounded-full', 'button')
    ]
  },
  HxPortalCarousel: {
    props: {
      images: items(
        { src: F.image(), title: F.text('Title'), alt: F.text('Alt text') },
        {
          title: 'title',
          default: [
            ['crimson-drift', 'Crimson Drift', 'Woman tossing her hair in red and amber light, motion-blurred'],
            ['night-rider', 'Night Rider', 'Cyclist in an orange jacket panning past city lights at night'],
            ['light-trails', 'Light Trails', 'Dark SUV streaking past with headlight trails'],
            ['ember-motion', 'Ember Motion', 'Dancers blurred mid-movement in an orange-lit room'],
            ['platform-wind', 'Platform Wind', 'Woman on a subway platform, hair swept by a passing train']
          ].map(([file, title, alt]) => ({ src: img(`${CDN}/portal-carousel/${file}.jpg`), title, alt }))
        }
      ),
      label: text('Cursor label', 'Next')
    },
    parts: [
      part('tag', 'Cursor label', 'ref={tagRef}', 'box'),
      part('thumb', 'Next image preview', 'ref={thumbRef}', 'box'),
      part('caption', 'Counter and title', 'pointer-events-none absolute left-[10%] top-1/2', 'box'),
      part('counter', 'Counter', 'flex items-baseline gap-1 text-sm font-medium tabular-nums'),
      sel('title', 'Title', '[data-rbb-part=caption] > span:nth-child(2)')
    ]
  },
  HxZoomSlider: {
    props: {
      title: text('Heading', 'Zoom Slider'),
      subheading: text('Subheading', 'Scroll to explore '),
      backgroundColor: color('Background color', '#000000'),
      items: items(
        { number: F.text('Number'), src: F.image(), title: F.text('Title'), desc: F.text('Description') },
        {
          title: 'title',
          label: 'Slides',
          default: [
            ['01', 'h09', 'AURA', 'Soft light and atmospheric tones'],
            ['02', 'h07', 'DRIFT', 'Floating through silence'],
            ['03', 'h03', 'FORM', 'Shapes carved by light'],
            ['04', 'h08', 'FLOW', 'Smooth transitions in motion'],
            ['05', 'h05', 'DEPTH', 'Layers and visual weight'],
            ['06', 'h06', 'ENERGY', 'Movement captured in time'],
            ['07', 'h02', 'GLITCH', 'Breaking visual boundaries'],
            ['08', 'h08', 'FRAME-X', 'Cinematic still frame'],
            ['09', 'h01', 'LIGHTPLAY', 'Contrast and highlights'],
            ['10', 'h05', 'MINIMAL', 'Less but stronger']
          ].map(([number, seed, title, desc]) => ({ number, src: img(PICSUM(seed)), title, desc }))
        }
      )
    },
    parts: [
      part('heading', 'Heading', 'className="text-4xl text-white max-md:text-2xl"'),
      part('subheading', 'Subheading', 'mt-3 text-sm tracking-[0.08em]'),
      part('number', 'Slide number', 'text-[10px] font-bold uppercase leading-none tracking-[0.18em]'),
      part('slideTitle', 'Slide title', 'text-[13px] font-extrabold uppercase'),
      part('desc', 'Slide description', 'text-[10px] select-none font-normal')
    ]
  },
  HxDimensionalSwitchSlider: {
    props: {
      items: items(
        { image: F.image(), text: F.text('Text') },
        {
          title: 'text',
          label: 'Slides',
          default: [
            ['h-06', 'Dimensional Switch'],
            ['h-18', 'Hyperiux Vault'],
            ['h-20', 'Motion Systems'],
            ['h-11', 'Interaction Design'],
            ['h-15', 'Source-First']
          ].map(([seed, t]) => ({ image: img(`https://picsum.photos/seed/assetsimages-${seed}/1600/1200`), text: t }))
        }
      ),
      accentColor: color('Accent color', '#ff5f00', { description: 'Active dot and arrow buttons on hover.' }),
      prevLabel: text('Previous button label (screen readers)', 'Previous'),
      nextLabel: text('Next button label (screen readers)', 'Next'),
      goToLabel: text('Dot label (screen readers)', 'Go to', { description: 'Followed by the slide text.' })
    },
    parts: [
      sel('text', 'Text', '.prev-text, .next-text'),
      part('card', 'Card', 'dimensional-card relative', 'surface'),
      sel('arrows', 'Arrow buttons', 'button:not([aria-current])', 'button'),
      sel('dots', 'Dots', 'button[aria-current]', 'surface'),
      sel('activeDot', 'Active dot', 'button[aria-current=true]', 'surface')
    ]
  },

  /* ───────────────────────── Cursor ───────────────────────── */
  HxLiquidGlassCursor: {
    props: { backgroundColor: color('Background color', '#0c0d12') },
    parts: [
      part('lens', 'Lens', 'pointer-events-none absolute left-0 top-0 z-20 overflow-hidden rounded-full', 'surface'),
      part('lensShadow', 'Lens shadow', 'rounded-full bg-black/45 blur-xl', 'surface')
    ]
  },
  HxPhantomImageTrail: {
    props: {
      images: items(
        { src: F.image(), alt: F.text('Alt text') },
        { title: 'alt', default: ['h11', 'h12', 'h13', 'h14', 'h15', 'h01', 'h02'].map((seed, i) => ({ src: img(PICSUM(seed)), alt: `Gradient ${i + 1}` })) }
      )
    },
    parts: [part('image', 'Images', 'pointer-events-none absolute left-0 top-0 h-[18vw] w-[17vw]', 'box')]
  },
  HxPixelatedImageEffect: {
    props: {
      alt: text('Alt text', 'pixelates-image'),
      heading: area('Heading', 'Move cursor left in the image block for a clear image, right for more pixelation.'),
      mobileHeading: area('Heading on mobile', 'Click left in image block for clear image, right for more pixelated'),
      hideHeading: hide('Hide the heading')
    },
    parts: [
      part('heading', 'Heading', 'text-5xl text-center max-lg:hidden'),
      part('mobileHeading', 'Heading on mobile', 'hidden max-lg:block  w-[60%]'),
      part('frame', 'Image frame', 'relative h-[55vh] w-full', 'box')
    ]
  },

  /* ───────────────────────── Loaders ───────────────────────── */
  HxNumericTunnel: {
    props: {
      textColor: color('Digits color', '#ffffff'),
      backgroundColor: color('Tunnel background', '#000000'),
      heading: text('Revealed heading', 'HYPERIUX VAULT', { description: 'Shown on the page the tunnel opens onto.' }),
      headingColor: color('Revealed heading color', '#000000'),
      pageColor: color('Revealed page color', '#ffffff'),
      replayLabel: text('Replay button', '↻ Replay'),
      hideReplay: hide('Hide the replay button')
    },
    parts: [
      part('heading', 'Revealed heading', 'text-black text-[4vw] font-bold'),
      part('replay', 'Replay button', 'onClick={handleReplay}', 'box')
    ]
  },
  HxStackLoader: {
    props: {
      images: {
        kind: 'images',
        label: 'Images',
        demo: ['v01', 'v02', 'v03', 'v04', 'v05', 'v06', 'v07'].map(PICSUM)
      },
      leftText: text('Left text', 'HUMAN THINKERS'),
      rightText: text('Right text', 'DIGITAL MAKERS'),
      caption: text('Caption', 'Hyperiux Vault'),
      textColor: color('Text color', '#000000')
    },
    parts: [
      part('leftText', 'Left text', 'ref={text1Ref}'),
      part('rightText', 'Right text', 'ref={text2Ref}'),
      part('caption', 'Caption', 'ref={descriptionTextRef}'),
      part('image', 'Images', 'absolute top-0 left-0 size-full overflow-hidden rounded-sm opacity-0', 'surface')
    ]
  },

  /* ───────────────────────── Scroll ───────────────────────── */
  HxCircularSplitRoll: {
    props: {
      items: items(
        { title: F.text('Title'), image: F.image(), alt: F.text('Alt text') },
        {
          title: 'title',
          default: [
            ['Vuelta', 'v01'], ['JH42', 'v02'], ['Hay', 'v03'], ['Teresa', 'h08'], ['Tahiti', 'h14'],
            ['Akari 1A', 'v06'], ['Nessino', 'v07'], ['Panthella', 'v08'], ['Bellhop', 'h01'], ['Flowerpot', 'h06']
          ].map(([title, seed]) => ({ title, image: img(PICSUM(seed)), alt: title === 'Hay' ? 'Hay product' : `${title} lamp` }))
        }
      ),
      backgroundColor: color('Background color', '#000000'),
      textColor: color('Text color', '#ffffff'),
      titleSize: text('Title size', undefined, { placeholder: 'clamp(28px, 3vw, 56px)', description: `Any CSS size. ${EMPTY_KEEPS}` }),
      sectionHeight: { kind: 'number', label: 'Scroll length per item (vh)', min: 20, max: 300, step: 5, default: 100 }
    },
    parts: [
      part('title', 'Titles', 'circular-scroll-showcase__left-item pointer-events-none'),
      part('card', 'Image cards', 'relative h-full w-full overflow-hidden rounded-[18px] bg-[#f5f2eb]', 'surface'),
      part('gridCard', 'Image cards (tablet and mobile)', 'relative aspect-square w-full overflow-hidden rounded-[18px]', 'surface'),
      part('gridTitle', 'Titles (tablet and mobile)', 'mt-3 text-center text-[clamp(18px,4vw,30px)]')
    ]
  },
  HxHorizontalFeatureReveal: {
    props: {
      items: items(
        { number: F.text('Number'), title: F.text('Title'), paragraphs: F.lines('Paragraphs (one per line)'), image: F.image(), alt: F.text('Alt text') },
        {
          title: 'title',
          label: 'Cards',
          default: [
            ['01', 'Burj Khalifa', 'v05', [
              'Burj Khalifa represents the highest standard of luxury living in Dubai, combining iconic architecture, unmatched skyline views, and an address that carries global prestige.',
              'From ultra-premium residences to a location at the heart of Downtown Dubai, the property offers immediate access to luxury retail, fine dining, and a lifestyle defined by exclusivity, convenience, and long-term value.'
            ]],
            ['02', 'Palm Jumeirah', 'v06', [
              'Palm Jumeirah is one of Dubai’s most sought-after waterfront destinations, known for its private beachfront residences, resort-style environment, and exceptional coastal views.',
              'Whether for end-use or investment, the location offers a rare combination of luxury, privacy, and international appeal, making it one of the strongest lifestyle-led property assets in the region.'
            ]],
            ['03', 'Dubai Marina', 'v07', [
              'Dubai Marina offers a dynamic urban waterfront experience, blending high-rise luxury apartments with vibrant retail, dining, and leisure experiences in one connected district.',
              'Its strong rental demand, premium lifestyle positioning, and consistent desirability make Dubai Marina a compelling option for both investors and residents seeking modern city living.'
            ]],
            ['04', 'Dubai Creek Harbour', 'v08', [
              'Dubai Creek Harbour is emerging as one of the city’s most future-ready residential destinations, offering refined waterfront living with a strong focus on design, accessibility, and long-term growth.',
              'With its master-planned ecosystem, premium residences, and strong development vision, the district is positioned as a next-generation address for buyers seeking both lifestyle and appreciation potential.'
            ]]
          ].map(([number, title, seed, paragraphs]) => ({ number, title, paragraphs: paragraphs.join('\n'), image: img(PICSUM(seed)) }))
        }
      )
    },
    parts: [
      part('number', 'Number', 'text-[6em] font-medium font-display'),
      part('title', 'Title', 'text-[4em] opacity-0 industry-title'),
      part('paragraph', 'Paragraphs', 'opacity-0 industry-content max-lg:opacity-100'),
      part('image', 'Image frame', 'w-[40vw] h-screen overflow-hidden', 'surface')
    ]
  },
  HxInfinitePerspectiveSlider: {
    props: {
      images: items(
        { number: F.text('Number'), src: F.image(), title: F.text('Title'), desc: F.text('Description') },
        {
          title: 'title',
          label: 'Cards',
          default: [
            ['01', 'h01', 'INSPIRE (JAN)', 'Exploring nature and calm beginnings'],
            ['02', 'h02', 'INSPIRE (FEB)', 'Moments of stillness and beauty'],
            ['03', 'h03', 'INSPIRE (MAR)', 'Textures, light and motion'],
            ['04', 'h05', 'INSPIRE (APR)', 'Flowing forms and soft tones'],
            ['05', 'h06', 'INSPIRE (MAY)', 'Warmth, depth and perspective'],
            ['06', 'h07', 'INSPIRE (JUNE)', 'Energy, waves and movement'],
            ['07', 'h08', 'DISTORT', 'Abstract visuals and distortion'],
            ['08', 'h09', 'FRAME 01', 'Captured cinematic frame'],
            ['09', 'h10', 'FRAME 02', 'Light and contrast study'],
            ['10', 'h11', 'FRAME 03', 'Minimal composition']
          ].map(([number, seed, title, desc]) => ({ number, src: img(PICSUM(seed)), title, desc }))
        }
      ),
      backgroundColor: color('Background color', '#ffffff')
    },
    parts: [
      part('number', 'Number', 'mb-2 text-2xl leading-none tracking-tight text-black'),
      part('image', 'Image frame', 'relative h-[50vh] w-full overflow-hidden bg-white', 'surface'),
      part('title', 'Title', 'text-xl uppercase leading-none tracking-[0.04em]'),
      part('desc', 'Description', 'text-sm leading-none text-black/70')
    ]
  },
  HxRotationSlider: {
    props: {
      items: items(
        { src: F.image(), text: F.text('Caption'), alt: F.text('Alt text') },
        {
          title: 'text',
          label: 'Slides',
          default: [
            ['v01', 'Initialize Motion Layer'], ['v02', 'Inject Depth Matrix'], ['v03', 'Sync Scroll Engine'],
            ['v04', 'Calibrate Perspective'], ['v05', 'Activate 3D Pipeline'], ['v06', 'Bind Interaction Core'],
            ['v07', 'Compute Visual Flow'], ['v08', 'Render Adaptive Frames'], ['v09', 'Stabilize Motion Curve'],
            ['v10', 'Optimize Transition Graph'], ['h01', 'Deploy Experience Layer'], ['h02', 'Finalize Hyperiux State']
          ].map(([seed, t]) => ({ src: img(PICSUM(seed)), text: t }))
        }
      ),
      backgroundColor: color('Background color', '#ffffff')
    },
    parts: [
      part('card', 'Cards', 'absolute h-[45vh] w-[38vw] origin-right', 'surface'),
      part('caption', 'Captions', 'absolute left-1/2 top-1/2 z-10 -translate-x-1/2 -translate-y-1/2 text-center text-[1.4vw]')
    ]
  },
  HxSplitCanvas: {
    props: {
      items: items(
        { number: F.text('Number'), title: F.text('Title'), description: F.area('Description'), image: F.image('Pixel image') },
        {
          title: 'title',
          label: 'Sections',
          description: 'The pixel image of each section is drawn in the middle; PNG with a transparent background works best.',
          default: [
            ['01', 'Design that feels alive', 'Every component in Hyperiux Vault is built to react, transition, and guide attention naturally-making interfaces feel intentional instead of static.', 'banana'],
            ['02', 'Motion with meaning', 'Animations should explain, not distract. Interactions are designed to create clarity, rhythm, and confidence across every screen.', 'cherry'],
            ['03', 'Built for shipping', 'Reusable structures, clean APIs, and production-ready patterns help ideas move from prototype to launch without rebuilding everything.', 'mango'],
            ['04', 'Expressive by default', 'Create visual identity through layout, typography, transitions, and composition-without sacrificing usability or performance.', 'pineapple'],
            ['05', 'Human over interface', 'Technology disappears when experiences feel effortless. The goal is simple: make products people enjoy returning to.', 'watermelon']
          ].map(([number, title, description, file]) => ({ number, title, description, image: img(`${CDN}/pixelated-image/${file}.png`) }))
        }
      ),
      textColor: color('Text color', '#000000')
    },
    parts: [
      part('section', 'Sections', 'h-screen flex py-24 max-md:py-10 border-t', 'surface'),
      part('number', 'Number', 'text-[1.5vw] tracking-wider text-black/40'),
      part('title', 'Title', 'text-[3.5vw] max-lg:text-[7vw]'),
      part('description', 'Description', 'text-[1.2vw] leading-[1.2] max-lg:text-[2.5vw] max-md:text-[3vw]'),
      part('descriptionMobile', 'Description (mobile)', 'hidden max-md:block mt-4')
    ]
  },
  HxStackSpread: {
    props: {
      headingStart: text('Heading', 'Design'),
      headingAccent: text('Heading, faded words', 'That'),
      headingEnd: text('Heading, end', 'Responds.'),
      subheading: area('Subheading', 'Digital products, interfaces, and experiences built around people.'),
      images: items(
        { src: F.image(), alt: F.text('Alt text') },
        {
          title: 'alt',
          description: 'Up to eight images; each one takes the place of a demo card.',
          default: [
            ['stackspread8', 'Colour stripes'], ['stackspread7', 'Wildflower meadow'], ['stackspread6', 'Figure in a leather jacket'],
            ['stackspread5', 'Footballer mid-kick'], ['stackspread4', 'Terrier in profile'], ['stackspread3', 'Breakdancer holding a pose'],
            ['stackspread2', 'Renaissance fresco detail'], ['stackspread1', 'Vintage fighter plane']
          ].map(([seed, alt]) => ({ src: img(PICSUM(seed)), alt }))
        }
      )
    },
    parts: [
      part('heading', 'Heading', 'w-full whitespace-pre-line font-display text-[4.5vw]'),
      part('accent', 'Heading, faded words', 'className="opacity-60"'),
      part('subheading', 'Subheading', 'mt-[1.2vw] w-full max-w-[42ch]'),
      part('card', 'Cards', 'relative h-full w-full overflow-hidden max-md:rounded-[4vw]', 'surface')
    ]
  },
  HxStickyContentWrapper: {
    props: {
      items: items(
        {
          heading: F.text('Heading'),
          paragraphs: F.lines('Paragraphs (one per line)'),
          list: F.lines('List (one item per line)'),
          linkText: { type: 'text', label: 'Link text', path: 'link.text' },
          linkHref: { type: 'link', label: 'Link', path: 'link.href' },
          image: F.image(),
          alt: F.text('Alt text')
        },
        {
          title: 'heading',
          label: 'Steps',
          default: [
            ['Designed for Modern Living', 'Thoughtfully crafted residences that seamlessly blend architecture, comfort, and lifestyle-creating spaces where design enhances everyday living.', ['• Open layouts with natural light', '• Premium materials and finishes', '• Smart and sustainable design'], 'Explore Residences', 'v01'],
            ['Locations That Matter', 'Strategically located developments offering seamless connectivity to business hubs, education centers, and lifestyle destinations.', ['• Close to key urban corridors', '• Excellent transport connectivity', '• Surrounded by lifestyle hubs'], 'View Locations', 'v02'],
            ['Built for Long-Term Value', 'Engineered for durability and appreciation, ensuring your investment continues to grow alongside evolving urban landscapes.', ['• High-quality construction standards', '• Future-ready infrastructure', '• Strong long-term appreciation potential'], 'Explore Investment', 'v03'],
            ['Crafted for Elevated Experiences', 'From curated amenities to refined interiors, every detail is designed to deliver a seamless and elevated lifestyle experience.', ['• World-class lifestyle amenities', '• Thoughtfully designed interiors', '• Community-driven living spaces'], 'View Amenities', 'v04']
          ].map(([heading, paragraph, list, linkText, seed]) => ({ heading, paragraphs: paragraph, list: list.join('\n'), linkText, linkHref: { type: 'external', url: '#' }, image: img(PICSUM(seed)) }))
        }
      ),
      scrollLabel: text('Scroll indicator text', 'scroll'),
      hideScrollIndicator: hide('Hide the scroll indicator')
    },
    parts: [
      sel('heading', 'Heading', '.flex-col > h3'),
      sel('paragraph', 'Paragraphs', '.flex-col > p'),
      sel('listItem', 'List items', '.flex-col li'),
      sel('link', 'Link', '.flex-col > a', 'box'),
      sel('image', 'Images', 'img.object-cover', 'surface'),
      sel('scrollLabel', 'Scroll indicator', '.fixed.bottom-10 > p')
    ]
  },
  HxTextConvergence: {
    props: {
      bgColor: color('Background color', '#111111'),
      textColor: color('Text color', '#ffffff'),
      hideIntro: hide('Hide the intro', 'The texts shown over the section before the words come in.'),
      eyebrow: text('Intro eyebrow', '- kinetic typography -'),
      heading: text('Intro heading', 'Words'),
      headingAccent: text('Intro heading, second line', 'in motion.'),
      description: area('Intro text', 'Each character assembles as you scroll. Drag the page downward to begin.'),
      scrollLabel: text('Scroll indicator text', 'scroll'),
      tag: text('Corner text', 'gsap · splittext')
    },
    parts: [
      part('text', 'Moving text', 'ref={textRef}'),
      part('eyebrow', 'Intro eyebrow', 'm-0 font-mono text-xs uppercase tracking-[0.3vw]'),
      part('heading', 'Intro heading', 'm-0 max-w-[14ch] text-center font-serif'),
      part('accent', 'Intro heading, second line', 'className="text-white/45 italic"'),
      part('description', 'Intro text', 'm-0 max-w-100 text-center font-mono'),
      part('scrollLabel', 'Scroll indicator', 'font-mono text-xs uppercase tracking-[0.25vw]'),
      part('tag', 'Corner text', 'absolute bottom-[2.2rem] left-[2.4rem]')
    ]
  },

  /* ───────────────────────── Text ───────────────────────── */
  HxChromaticText: {
    props: { text: area('Text', 'Scroll to See Chromatic Effect') },
    parts: [sel('text', 'Text (all three layers)', 'section p')]
  },
  HxDepthFlipText: {
    props: { backgroundColor: color('Background color', '#f6f5f2') },
    parts: [sel('phrase', 'Phrases', 'h2, h1, p.m-0.w-full', 'text')]
  },
  HxDropText: {
    props: { backgroundColor: color('Background color', '#101113') },
    parts: [part('text', 'Text', 'm-0 block w-full select-none whitespace-pre-wrap')]
  },
  HxFlickeringText: {
    props: {
      backgroundColor: color('Background color', '#0a0a0a'),
      lines: { kind: 'strings', label: 'Lines', default: ['FLICKERING', 'TEXT'] }
    },
    parts: [part('line', 'Lines', 'm-0 w-full whitespace-nowrap text-center uppercase')]
  },
  HxFocusText: {
    props: {
      backgroundColor: color('Background color', '#000000'),
      replayLabel: text('Replay button', 'Replay animation')
    },
    parts: [
      part('text', 'Text', 'm-0 w-full  font-black uppercase'),
      part('replay', 'Replay button', 'onClick={handleReplay}', 'box')
    ]
  },
  HxGlowingText: {
    props: {
      eyebrow: text('Eyebrow', 'VAULT TRANSMISSION'),
      backgroundColor: color('Background color', '#0b0d0e')
    },
    parts: [
      part('eyebrow', 'Eyebrow', 'glowing-text-eyebrow mb-8'),
      part('divider', 'Divider', 'mb-9 h-px w-24', 'surface'),
      part('copy', 'Text', 'glowing-text-copy font-mono')
    ]
  },
  HxNumberCounter: {
    props: {
      heading: area('Heading', 'Numbers That Speak for Themselves'),
      headingColor: color('Heading color', '#111111'),
      firstValue: text('First number', '936', { description: 'Digits roll; other characters stay still.' }),
      firstSuffix: text('First number suffix', undefined, { placeholder: '+' }),
      secondValue: text('Second number', '594'),
      thirdValue: text('Third number', '246'),
      thirdSuffix: text('Third number suffix', undefined, { placeholder: '%' }),
      replayLabel: text('Replay buttons', 'Replay'),
      hideReplay: hide('Hide the replay buttons'),
      backgroundColor: color('Background color', '#ffffff')
    },
    parts: [
      part('heading', 'Heading', 'text-[3vw] max-lg:text-[4vw] max-md:text-[7vw] text-[#111111]'),
      sel('card', 'Cards', '.rounded-md.shadow-sm', 'surface'),
      sel('value', 'Numbers', '.hx-counter-value'),
      sel('replay', 'Replay buttons', '.rounded-md.shadow-sm button', 'box')
    ]
  },
  HxPixelTextFill: {
    parts: [part('text', 'Text font', 'className="m-0 text-transparent"')]
  },
  HxRollingText: {
    props: {
      backgroundColor: color('Background color', '#0a0a0a'),
      fontFamily: text('Font family', 'Helvetica Neue, Arial Narrow, system-ui, sans-serif')
    },
    parts: [part('text', 'Text', 'aria-label={text}')]
  },
  HxTypingText: {
    parts: [sel('line', 'Lines', '.typing-text-line')]
  },
  HxVariableTextProximity: {
    props: {
      text: area('Text', 'Every letter keeps its own distance from the cursor. Drift across the paragraph and the nearest glyphs gain weight first, then the surrounding words settle back into place.'),
      backgroundColor: color('Background color', '#080808')
    },
    parts: [sel('text', 'Text', '.hv-variable-heading')]
  }
};
