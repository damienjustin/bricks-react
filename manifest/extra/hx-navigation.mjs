/**
 * Hyperiux navigation, menus, dialogs and drawers: their content (menu items,
 * sub-menus, buttons, texts, images) and the parts styled from the Style tab.
 * Merged over manifest/hyperiux-overrides.mjs (see manifest/extra/README.md).
 *
 * Prop names of the new content settings start with label/title/text/logo/cta…
 * so tools/generate.mjs files them under Content.
 */

const img = url => ({ url, external: true });
const link = url => ({ type: 'external', url });

/* Repeater field shorthands */
const F = {
  text: label => ({ type: 'text', label }),
  area: label => ({ type: 'textarea', label }),
  editor: label => ({ type: 'editor', label }),
  image: (label = 'Image') => ({ type: 'image', label }),
  link: (label = 'Link') => ({ type: 'link', label }),
  number: label => ({ type: 'number', label, step: 1 }),
  bool: label => ({ type: 'checkbox', label }),
  icon: (label = 'Icon') => ({ type: 'icon', label }),
  select: (label, options) => ({ type: 'select', label, options }),
  lines: label => ({ type: 'lines', label })
};
const items = (label, fields, extra = {}) => ({ kind: 'items', label, fields, ...extra });
const text = (label, def, description) => ({ kind: 'text', label, ...(def !== undefined ? { default: def } : {}), ...(description ? { description } : {}) });
const area = (label, def, description) => ({ kind: 'textarea', label, ...(def !== undefined ? { default: def } : {}), ...(description ? { description } : {}) });
const bool = (label, def, description) => ({ kind: 'bool', label, default: def, ...(description ? { description } : {}) });
const linkProp = (label, description) => ({ kind: 'link', label, ...(description ? { description } : {}) });
const image = (label, description) => ({ kind: 'image', label, ...(description ? { description } : {}) });
const menu = description => ({ kind: 'menu', label: 'WordPress menu', description });
/**
 * Pieces of the design the visitor does not see. A cleared text field brings
 * back its default text (empty settings are left out), hence this list.
 */
const hidden = (options, labels) => ({
  kind: 'select',
  multiple: true,
  label: 'Hide',
  options,
  labels,
  description: 'Pieces left out of the design.'
});
const part = (key, label, match, type = 'text') => ({ key, label, match, type });
const sel = (key, label, selector, type = 'text') => ({ key, label, selector, type });

const TEAM = [
  { title: "Amara Okafor", designation: "Head of Strategy", featuredImage: img("https://picsum.photos/seed/portrait1/1600/1200"), linkedin: link("https://www.linkedin.com"),
    content: "<p>Amara leads brand strategy, turning ambiguous briefs into positioning that clients can actually build a company around. She spends the first two weeks of every engagement asking questions most agencies skip, and it shows in how quickly the work converges.</p><p>Before joining, she ran strategy teams at two design studios in London and Lagos, working across finance, hospitality, and consumer tech. She's most interested in the gap between what a brand says about itself and what its product actually does.</p><p>Outside of client work, Amara mentors early-career strategists and writes occasionally about positioning frameworks that don't collapse the moment a competitor copies them.</p>" },
  { title: "Daniel Reyes", designation: "Design Director", featuredImage: img("https://picsum.photos/seed/portrait2/1600/1200"), linkedin: link("https://www.linkedin.com"),
    content: "<p>Daniel designs interfaces that hold up under real usage, not just in a showcase reel. Motion, type, and grid systems are his daily tools, and he'd rather ship a slightly less flashy interaction that never jitters than a spectacular one that breaks on the third viewport size he tests.</p><p>He came up through in-house product teams before moving into studio work, which shows in how much he cares about states most designers skip - empty, loading, error, and the ugly middle of a long list. Every project he leads gets a pass for those before it ships.</p><p>He's currently obsessed with reducing the gap between design files and shipped code, and spends a fair amount of time building small internal tools to close it.</p>" },
  { title: "Priya Menon", designation: "Lead Motion Engineer", featuredImage: img("https://picsum.photos/seed/portrait3/1600/1200"), linkedin: link("https://www.linkedin.com"),
    content: "<p>Priya builds the animation and interaction layer for every project, from scroll choreography to micro-interactions that make a page feel alive. Her rule of thumb: if you notice the animation before you notice what it's telling you, it's wrong.</p><p>She works closely with design from the earliest wireframes rather than being handed a finished comp to animate, which is why so much of the studio's motion work reads as intentional instead of decorative. Performance budgets are non-negotiable on her projects - nothing ships if it drops frames on a mid-range phone.</p><p>When she's not tuning easing curves, she's usually deep in a rabbit hole about how physical materials move, which somehow always ends up back in a spring config.</p>" },
  { title: "Marcus Lindqvist", designation: "Producer", featuredImage: img("https://picsum.photos/seed/portrait4/1600/1200"), linkedin: link("https://www.linkedin.com"),
    content: "<p>Marcus runs client relationships end to end, keeping ambitious timelines honest and every project shipping on schedule. He's the person who tells a client their launch date is unrealistic in week one, which tends to save everyone a much worse conversation in week eleven.</p><p>His background is split between agency production and a few years running operations at a small product company, so he understands both sides of the table - what a studio needs to do great work, and what a client actually needs to justify the spend internally.</p><p>He keeps every project's scope, budget, and timeline visible to the whole team at all times, on the theory that surprises are the only real project risk worth worrying about.</p>" },
  { title: "Sofia Almeida", designation: "Content Lead", featuredImage: img("https://picsum.photos/seed/portrait5/1600/1200"), linkedin: link("https://www.linkedin.com"),
    content: "<p>Sofia writes the copy and content strategy behind every brand voice we ship, working closely with strategy and design from day one rather than being brought in at the end to fill placeholder text. That's usually the difference between a headline that fits the layout and one that fits the brand.</p><p>She's written for everything from three-person startups to companies going through a full rebrand, and has a particular interest in how a brand's voice needs to flex across a homepage, a support email, and an error message without losing its identity in any of them.</p><p>She also runs the studio's internal writing guidelines, which exist mostly so five different people don't invent five different ways to describe the same product feature.</p>" }
];

export default {
  /* ───────────── Information drawer: team grid, each card opens a detail drawer ───────────── */
  HxInformationDrawer: {
    props: {
      title: text('Heading', 'Built by Different Minds'),
      description: area('Introduction', 'A multidisciplinary team of designers, developers, strategists, and creative thinkers working together to turn ambitious ideas into thoughtful digital experiences. We bring different perspectives, skills, and creative energy to every project.'),
      teams: items(
        'Team members',
        {
          title: F.text('Name'),
          designation: { ...F.text('Role'), path: 'teams.designation' },
          featuredImage: F.image('Photo'),
          profilePicture: { ...F.image('Second photo (in the drawer)'), path: 'teams.profilePicture' },
          content: F.editor('Biography'),
          linkedin: { ...F.link('Social link'), path: 'teams.linkedin' }
        },
        { title: 'title', autoId: 'id', description: 'Each card opens a drawer with its biography.', default: TEAM }
      ),
      socialIcon: { kind: 'icon', label: 'Social link icon', description: 'Empty: LinkedIn.' },
      textEmpty: text('Text when there are no members', 'No team members yet.'),
      labelClose: text('Close button label (screen readers)', 'Close'),
      contentHidden: hidden(['heading', 'intro'], { heading: 'Heading', intro: 'Introduction' })
    },
    parts: [
      part('heading', 'Heading', 'data-title-anim'),
      part('intro', 'Introduction', 'data-para-anim'),
      part('card', 'Cards', 'role="button"', 'surface'),
      part('cardImage', 'Card photos', 'object-cover group-hover:grayscale', 'surface'),
      part('cardCaption', 'Card caption bar', 'bg-black/40 backdrop-blur-lg group-hover:translate-y-0', 'surface'),
      part('cardName', 'Card names', 'text-[1.8vw] font-display'),
      part('cardRole', 'Card roles', 'text-[1.2vw] max-lg:text-[2vw]'),
      part('cardPlus', 'Card plus badge', 'bg-black/40 absolute opacity-0', 'button'),
      part('overlay', 'Overlay', 'ref={overlayRef}', 'surface'),
      part('drawer', 'Drawer', 'ref={drawerRef}', 'surface'),
      part('close', 'Close button', 'aria-label={labelClose}', 'button'),
      part('counter', 'Counter', 'text-[1.5vw] max-md:text-[5.5vw] max-lg:text-[2.5vw]'),
      part('divider', 'Divider', 'lineDraw', 'surface'),
      part('photo', 'Drawer photo', 'w-[25vw] rounded-xl', 'surface'),
      part('name', 'Drawer name', 'text-[4vw]  font-display'),
      part('role', 'Drawer role', 'text-[1.2vw] font-medium max-md:text-[5.5vw]'),
      sel('bio', 'Biography', '[data-bio]'),
      part('social', 'Social link', 'opacity-55 hover:opacity-100', 'box'),
      part('photo2', 'Second photo', 'w-[62vw] overflow-hidden rounded-xl', 'surface')
    ]
  },

  /* ───────────── Directional menu: mega menu whose panels slide in the pointer's direction ───────────── */
  HxDirectionalMenu: {
    props: {
      logo: image('Logo', 'Replaces the Hyperiux logo.'),
      logoText: text('Logo text', '', 'Shown instead of the Hyperiux logo when no logo image is set. Also the alt text of the logo image.'),
      logoLink: { ...linkProp('Logo link'), description: 'Empty: the home page.' },
      menu: menu('Its items replace the menu items below: items with sub-items open a panel of links.'),
      items: items(
        'Menu items',
        {
          label: F.text('Label'),
          link: F.link('Link (items without a panel)'),
          newTab: F.bool('Open in new tab'),
          panel: { ...F.select('Panel', ['none', 'list', 'cards', 'columns']) },
          eyebrow: F.text('Panel small heading'),
          title: F.text('Panel title'),
          entries: F.lines('Panel links, one per line: Label | URL | Description. Columns: a line without | starts a column (its heading).'),
          image1: F.image('Image 1 (list panel)'),
          image1Alt: F.text('Image 1 alt text'),
          image2: F.image('Image 2 (list panel)'),
          image2Alt: F.text('Image 2 alt text')
        },
        {
          title: 'label',
          description: 'Panel: list (links with descriptions and up to two images), cards (a grid of cards) or columns (link columns with headings). None: the item is a plain link.',
          default: [
            {
              label: 'Products',
              panel: 'list',
              eyebrow: 'Product Navigation',
              title: 'Explore the product suite',
              entries: 'Overview | # | Learn more about overview.\nPricing | # | Learn more about pricing.\nIntegrations | # | Learn more about integrations.\nDocumentation | # | Learn more about documentation.',
              image1: img('https://picsum.photos/seed/h09/1600/1200'),
              image1Alt: 'Dashboard preview',
              image2: img('https://picsum.photos/seed/h07/1600/1200'),
              image2Alt: 'Product showcase'
            },
            {
              label: 'Solutions',
              panel: 'cards',
              eyebrow: 'Solutions',
              title: 'Built for different teams',
              entries: 'Startups | # | Launch faster with flexible infrastructure, simple onboarding, and scalable workflows.\nEnterprise | # | Bring governance, performance, and operational control to complex digital systems.\nAgencies | # | Build repeatable client delivery with modular systems, collaboration, and speed.'
            },
            {
              label: 'Developers',
              panel: 'columns',
              entries: 'Documentation\nAPI Reference | #\nGuides | #\nExamples | #\nResources\nChangelog | #\nCommunity | #\nSupport | #\nCompany\nAbout | #\nCareers | #\nContact | #'
            },
            { label: 'About', link: link('#'), panel: 'none' }
          ]
        }
      ),
      ctaLabel: text('Button text', '', 'Button at the right of the bar (and at the end of the small-screen menu). Empty: no button.'),
      ctaLink: linkProp('Button link'),
      ctaNewTab: bool('Button opens in a new tab', false),
      labelOpen: text('Open menu label (screen readers)', 'Open menu'),
      labelClose: text('Close menu label (screen readers)', 'Close menu')
    },
    parts: [
      part('background', 'Background', 'relative h-screen overflow-hidden bg-black text-white', 'surface'),
      part('bar', 'Bar', 'className="relative z-50 border-b border-white/10"', 'surface'),
      sel('logo', 'Logo', '[data-logo], [data-logo-mobile]', 'box'),
      sel('logoImage', 'Logo image', '[data-logo-image]', 'box'),
      sel('logoText', 'Logo text', '[data-logo-text]'),
      part('navItem', 'Menu items', 'data-active={isActive || undefined}', 'box'),
      sel('navItemActive', 'Menu item (open)', '[data-rbb-part=navItem][data-active]'),
      part('chevron', 'Menu item arrows', 'h-4 w-4 transition-transform duration-300 motion-reduce:rotate-0', 'text'),
      part('panel', 'Dropdown panel', 'ref={panelRef}', 'surface'),
      part('eyebrow', 'Panel small heading', 'data-panel-eyebrow'),
      part('panelTitle', 'Panel title', 'data-panel-title'),
      part('listLink', 'List links', 'flex flex-col gap-1 rounded-lg border', 'box'),
      part('listLabel', 'List link labels', 'text-lg font-medium text-neutral-700'),
      part('listText', 'List link descriptions', 'text-sm text-neutral-600 max-lg:text-lg'),
      part('image', 'Panel images', 'overflow-hidden rounded-lg `', 'surface'),
      part('card', 'Cards', 'flex flex-col gap-3 rounded-lg border border-neutral-200 p-6', 'box'),
      part('cardTitle', 'Card titles', 'text-lg font-semibold text-neutral-800 max-lg:text-3xl'),
      part('cardText', 'Card texts', 'text-sm leading-6 text-neutral-600'),
      part('columnHeading', 'Column headings', 'text-sm font-semibold uppercase tracking-[0.08em]'),
      part('columnLink', 'Column links', 'block text-sm font-medium text-neutral-600', 'box'),
      part('cta', 'Button', 'data-cta className', 'box'),
      part('toggle', 'Menu button (small screens)', 'ref={toggleButtonRef}', 'button'),
      part('mobilePanel', 'Menu panel (small screens)', 'absolute left-6 right-6 top-18', 'surface'),
      part('mobileLink', 'Links (small screens)', 'rounded-lg border border-neutral-200 bg-transparent px-4 py-4', 'box'),
      part('mobileSection', 'Sections (small screens)', 'flex w-full items-center justify-between gap-4 px-4 py-4 text-left', 'box'),
      part('mobileSectionLabel', 'Section labels (small screens)', 'max-md:text-sm max-lg:text-lg font-semibold uppercase tracking-[0.14em] text-neutral-500"'),
      part('mobileCta', 'Button (small screens)', 'data-cta-mobile', 'box')
    ]
  },

  /* ───────────── Elevate navbar: floating bar, image dropdowns ───────────── */
  HxElevateNavbar: {
    props: {
      menu: menu('Its items replace the menu items below; their sub-items become the dropdowns (without images).'),
      items: items(
        'Menu items',
        { name: F.text('Label'), link: F.link(), newTab: F.bool('Open in new tab') },
        {
          title: 'name',
          description: 'Items get a dropdown when dropdown items name them as their menu item.',
          default: [
            { name: 'Effects', link: link('#') },
            { name: 'Tech', link: link('/tech') },
            { name: 'Extras', link: link('#') },
            { name: 'Docs', link: link('#') }
          ]
        }
      ),
      dropdownItems: items(
        'Dropdown items',
        { parent: F.text('Menu item (its label)'), title: F.text('Label'), img: F.image(), link: F.link(), newTab: F.bool('Open in new tab') },
        {
          title: 'title',
          description: 'Each one goes in the dropdown of the menu item whose label is in "Menu item".',
          default: [
            ['Effects', 'All Effects', 'h09'], ['Effects', 'Components', 'h10'], ['Effects', 'WebGL', 'h11'],
            ['Tech', 'React Effects', 'h01'], ['Tech', 'GSAP Effects', 'h02'], ['Tech', 'Three.js Effects', 'h03'],
            ['Docs', 'Introduction', 'h05'], ['Docs', 'Installation', 'h06'], ['Docs', 'CLI', 'h07']
          ].map(([parent, title, seed]) => ({ parent, title, img: img(`https://picsum.photos/seed/${seed}/1600/1200`), link: link('#') }))
        }
      ),
      ctaLabel: text('Button text', 'BUILT W/ HYPERIUX'),
      ctaLink: linkProp('Button link'),
      ctaNewTab: bool('Button opens in a new tab', false),
      logoText: text('Brand (small screens)', 'Hyperiux', 'Shown in the small-screen bar.'),
      logo: image('Logo (small screens)', 'Replaces the brand text in the small-screen bar.'),
      title: text('Page heading', 'Elevate Navbar', 'Demo heading behind the bar.'),
      description: area('Page text', 'Hover over the navbar to see the effect. Resize the window to see the responsive design in action.'),
      labelOpen: text('Open menu label (screen readers)', 'Open menu'),
      labelClose: text('Close menu label (screen readers)', 'Close menu'),
      contentHidden: hidden(['heading', 'cta'], { heading: 'Page heading and text', cta: 'Button' })
    },
    parts: [
      part('background', 'Background', 'className="relative h-screen w-full font-mono text-[0.75vw]"', 'surface'),
      part('heading', 'Page heading', 'text-[8vw] font-black uppercase'),
      part('text', 'Page text', 'mt-4 text-[1.2vw]'),
      part('dim', 'Dim overlay (dropdown open)', 'pointer-events-none fixed inset-0 z-998 bg-black/40', 'surface'),
      part('bar', 'Bar', 'rounded-[0.55vw] bg-[#363737] text-[0.98vw]"', 'surface'),
      part('navItem', 'Menu items', 'relative flex items-center gap-[0.32vw] py-[0.65vw]', 'box'),
      part('chevron', 'Menu item arrows', 'h-[1.3vw] w-[1.3vw] shrink-0'),
      part('cta', 'Button', 'ref={ctaRef}', 'box'),
      part('dropdown', 'Dropdown', 'ref={dropdownRef}', 'surface'),
      part('dropdownItem', 'Dropdown items', 'flex items-center justify-between rounded-[0.55vw] bg-[#363737] p-[0.52vw]', 'box'),
      part('dropdownImage', 'Dropdown images', 'size-[6.5vw] overflow-hidden', 'box'),
      part('dropdownArrow', 'Dropdown arrows', 'mr-[2.6vw] h-[1.3vw]'),
      part('mobileBar', 'Bar (small screens)', 'rounded-[2vw] border border-white/10 bg-[#2f2f2f]/90', 'surface'),
      part('brand', 'Brand (small screens)', 'px-[2vw] text-[3vw] uppercase tracking-wide'),
      sel('logo', 'Logo (small screens)', '[data-logo-image]', 'box'),
      part('toggle', 'Menu button (small screens)', 'ref={toggleButtonRef}', 'button'),
      part('mobilePanel', 'Menu panel (small screens)', 'ref={panelRef}', 'surface'),
      part('mobileLink', 'Links (small screens)', 'flex items-center justify-between rounded-[1.2vw] px-[3vw] py-[2.5vw]', 'box'),
      part('mobileSection', 'Dropdown buttons (small screens)', 'flex w-full items-center justify-between rounded-[1.2vw]', 'box'),
      part('mobileSub', 'Dropdown items (small screens)', 'flex items-center gap-[3vw] rounded-[1vw] bg-white/5', 'box'),
      part('mobileSubImage', 'Dropdown images (small screens)', 'relative h-[10vw] w-[10vw]', 'box'),
      part('mobileCta', 'Button (small screens)', 'block w-full max-md:py-[3vw] rounded-[1.5vw] bg-white', 'box')
    ]
  },

  /* ───────────── Immersive full screen nav: burger that reveals a full-screen menu ───────────── */
  HxImmersiveFullScreenNav: {
    props: {
      logo: image('Logo', 'Replaces the Hyperiux logo.'),
      logoText: text('Logo text', '', 'Shown instead of the Hyperiux logo when no logo image is set. Also the alt text of the logo image.'),
      logoLink: { ...linkProp('Logo link'), description: 'Empty: the home page.' },
      menu: menu('Its top-level items replace the links below.'),
      links: items(
        'Links',
        { label: F.text('Label'), link: F.link(), newTab: F.bool('Open in new tab') },
        { title: 'label', default: ['Home', 'Work', 'About', 'Contact'].map(label => ({ label, link: link('#') })) }
      ),
      images: { kind: 'images', label: 'Images', demo: ['https://picsum.photos/seed/h05/1600/1200', 'https://picsum.photos/seed/h07/1600/1200'], description: 'Up to four, next to the links.' },
      socials: items(
        'Social links',
        {
          type: F.select('Network', ['instagram', 'facebook', 'twitter', 'linkedin']),
          icon: F.icon('Custom icon (replaces the network icon)'),
          link: F.link(),
          label: F.text('Label (screen readers)'),
          newTab: F.bool('Open in new tab')
        },
        { title: 'type', default: ['instagram', 'facebook', 'twitter', 'linkedin'].map(type => ({ type, link: link('#') })) }
      ),
      agencyName: text('Agency name', '', 'Bottom left of the open menu. Empty: none.'),
      tagline: text('Tagline', '', 'Under the agency name. Empty: none.'),
      location: text('Location', '', 'Under the tagline. Empty: none.'),
      labelToggle: text('Menu button label (screen readers)', 'Toggle menu')
    },
    parts: [
      part('header', 'Header', 'fixed top-6 max-md:top-6 left-0 right-0 z-70', 'surface'),
      part('logo', 'Logo', 'data-logo className', 'box'),
      sel('logoImage', 'Logo image', '[data-logo-image]', 'box'),
      sel('logoText', 'Logo text', '[data-logo-text]'),
      part('toggle', 'Menu button', 'ref={toggleButtonRef}', 'button'),
      sel('toggleLines', 'Menu button lines', '[data-rbb-part=toggle] > span', 'surface'),
      part('overlay', 'Menu background', 'w-full h-screen flex flex-col justify-between px-28', 'surface'),
      part('link', 'Links', 'inline-flex items-center no-underline transition-colors', 'box'),
      part('underline', 'Link underline', 'ref={ruleRef}', 'surface'),
      part('image', 'Images', 'ref={setImageRef(index)}', 'box'),
      part('social', 'Social links', 'ref={setSocialRef(index)}', 'box'),
      part('info', 'Agency block', 'data-nav-info', 'surface'),
      part('agency', 'Agency name', 'data-nav-agency'),
      part('tagline', 'Tagline', 'data-nav-tagline'),
      part('location', 'Location', 'data-nav-location')
    ]
  },

  /* ───────────── Animated dialog: a button that opens a dialog ───────────── */
  HxAnimatedDialog: {
    props: {
      labelTrigger: text('Button text', 'Pause subscription'),
      title: text('Dialog title', 'Pause your subscription?'),
      description: area('Dialog text', "We'll skip your next two boxes. You can resume any time before Thursday noon and your next delivery goes out as usual."),
      image: image('Dialog image', 'Shown above the title.'),
      imageAlt: text('Image alt text'),
      buttons: items(
        'Dialog buttons',
        { label: F.text('Label'), link: F.link('Link'), newTab: F.bool('Open in new tab') },
        { title: 'label', description: 'Each button closes the dialog, then opens its link if it has one.', default: [{ label: 'Keep it' }, { label: 'Pause' }] }
      ),
      labelClose: text('Close button label (screen readers)', 'Close'),
      textTip: text('Note under the button', 'Tip: turn off "Click outside closes", then click the backdrop.', 'Hidden on small screens.'),
      contentHidden: hidden(['title', 'text', 'close', 'tip'], { title: 'Dialog title', text: 'Dialog text', close: 'Close button (cross)', tip: 'Note under the button' })
    },
    parts: [
      part('trigger', 'Button', 'className="h-auto px-5 py-2.5 text-lg" render', 'box'),
      part('overlay', 'Backdrop', 'data-slot="dialog-overlay"', 'surface'),
      part('dialog', 'Dialog', 'data-slot="dialog-content"', 'surface'),
      part('image', 'Dialog image', 'data-dialog-image', 'surface'),
      part('title', 'Dialog title', 'data-slot="dialog-title"'),
      part('text', 'Dialog text', 'data-slot="dialog-description"'),
      part('footer', 'Dialog footer', 'data-slot="dialog-footer"', 'surface'),
      part('buttons', 'Dialog buttons', 'data-dialog-button', 'box'),
      part('close', 'Close button', 'absolute top-5 right-5', 'button'),
      part('tip', 'Note', 'text-center text-sm text-(--hx-muted-foreground) max-lg:hidden')
    ]
  },

  /* ───────────── Animated drawer: a button that opens a drawer of choices ───────────── */
  HxAnimatedDrawer: {
    props: {
      labelTrigger: text('Button text', 'Choose a roast'),
      title: text('Drawer title', 'Next box'),
      description: text('Drawer text', "Pick the roast for Friday's delivery."),
      roasts: items(
        'Drawer options',
        { name: F.text('Title'), notes: F.text('Details'), link: F.link('Link'), newTab: F.bool('Open in new tab') },
        {
          title: 'name',
          description: 'Each option closes the drawer, then opens its link if it has one.',
          default: [
            { name: 'Ethiopia Guji', notes: 'Jasmine, peach, black tea' },
            { name: 'Colombia Huila', notes: 'Red apple, caramel, cocoa' },
            { name: 'Kenya Nyeri', notes: 'Blackcurrant, grapefruit' },
            { name: 'House blend', notes: 'Chocolate, hazelnut' }
          ]
        }
      ),
      labelClose: text('Close link text', 'Close'),
      textTip: text('Note under the button', 'Tip: drag the drawer back towards its edge to close it.'),
      contentHidden: hidden(['title', 'text', 'close', 'tip'], { title: 'Drawer title', text: 'Drawer text', close: 'Close link (visitors swipe or click outside)', tip: 'Note under the button' })
    },
    parts: [
      part('trigger', 'Button', 'className="h-auto px-5 py-2.5 text-lg"', 'box'),
      part('overlay', 'Backdrop', 'data-slot="drawer-overlay"', 'surface'),
      part('drawer', 'Drawer', 'data-slot="drawer-popup"', 'surface'),
      part('handle', 'Swipe handle', 'data-slot="drawer-swipe-handle"', 'surface'),
      part('header', 'Drawer header', 'data-slot="drawer-header"', 'surface'),
      sel('title', 'Drawer title', '[data-slot="drawer-title"]'),
      sel('text', 'Drawer text', '[data-slot="drawer-description"]'),
      part('option', 'Options', 'group/roll h-auto justify-between', 'box'),
      part('optionTitle', 'Option titles', 'className="font-medium">'),
      part('optionDetails', 'Option details', 'group-hover/roll:text-(--hx-primary-foreground)/80'),
      part('footer', 'Drawer footer', 'data-slot="drawer-footer"', 'surface'),
      part('close', 'Close link', 'group/line transition-[color,background-color]', 'box'),
      part('tip', 'Note', 'className="text-center text-sm text-(--hx-muted-foreground)">')
    ]
  },

  /* ───────────── Animated dropdown menu: a select-like menu of options ───────────── */
  HxAnimatedDropdownMenu: {
    props: {
      labelTrigger: text('Label above the value', 'Your coffee arrives'),
      options: items(
        'Options',
        { label: F.text('Label'), description: F.text('Description'), link: F.link('Link'), newTab: F.bool('Open in new tab') },
        {
          title: 'label',
          autoId: 'value',
          description: 'Choosing an option with a link opens it (language or page switcher).',
          default: [
            { label: 'Every week', description: 'For daily brewers who get through a bag fast.' },
            { label: 'Every two weeks', description: 'Our most popular pace, and the default.' },
            { label: 'Every month', description: 'A fresh bag now and then, no rush.' },
            { label: 'Paused', description: 'Take a break for up to three months.' }
          ]
        }
      ),
      valueSelected: { kind: 'number', label: 'Option selected at start', min: 1, max: 50, step: 1, default: 2, description: 'Its position in the list (1 = first).' },
      titleMenu: text('Menu heading', '', 'Small heading above the options. Empty: none.'),
      labelGroup: text('Menu label (screen readers)', 'Delivery frequency'),
      contentHidden: hidden(['label'], { label: 'Label above the value' })
    },
    parts: [
      part('trigger', 'Button', 'relative z-45 h-auto w-[60%]', 'box'),
      part('label', 'Label above the value', 'text-sm font-normal text-(--hx-muted-foreground)'),
      sel('value', 'Selected value', '.dd-value'),
      sel('icon', 'Button icon', '[data-slot="dropdown-menu-trigger-icon"]'),
      part('panel', 'Menu panel', 'data-slot="dropdown-menu-content"', 'surface'),
      sel('heading', 'Menu heading', '[data-slot="dropdown-menu-label"]'),
      part('option', 'Options', 'className="py-2"', 'box'),
      sel('optionTitle', 'Option labels', '.dd-option-title'),
      sel('optionText', 'Option descriptions', '[data-slot="dropdown-menu-item-description"]'),
      part('highlight', 'Highlight (slide)', 'layoutId={`${context.id}-highlight`}', 'surface'),
      part('highlightFill', 'Highlight (fill from top)', 'animate={{ scaleY: highlighted ? 1 : 0 }}', 'surface'),
      sel('indicator', 'Selection indicator', '[data-slot="dropdown-menu-radio-item-indicator"]')
    ]
  },

  /* ───────────── Animated menubar: a row of menus (File, Edit…) ───────────── */
  HxAnimatedMenubar: {
    props: {
      menu: menu('Its items replace the rows below: each top-level item is a menu of the bar, its sub-items the entries (links), their own sub-items a submenu.'),
      items: items(
        'Menubar',
        {
          type: F.select('Row', ['item', 'menu', 'label', 'separator', 'checkbox', 'radio', 'submenu', 'subitem']),
          label: F.text('Text'),
          description: F.text('Description'),
          shortcut: F.text('Shortcut'),
          iconName: F.select('Icon', ['', 'cherry', 'citrus', 'copy', 'file', 'file-plus', 'file-text', 'flame', 'folder-open', 'heart', 'leaf', 'moon', 'mountain', 'pencil', 'printer', 'redo', 'share', 'sparkles', 'table', 'trash', 'undo']),
          icon: F.icon('Custom icon (replaces the icon above)'),
          link: F.link(),
          newTab: F.bool('Open in new tab'),
          checked: F.bool('Ticked / chosen at start (checkbox, radio)'),
          destructive: F.bool('Shown as dangerous (red)'),
          column: F.select('Column', ['', '1', '2', '3'])
        },
        {
          title: 'label',
          description: 'Rows in order. Menu: starts a menu of the bar (its text is the button). The rows after it fill its panel: item (with a link), label (small heading), separator, checkbox, radio (consecutive radios: one choice), submenu then its subitems. Rows given a column sit side by side.',
          default: [
            { type: 'menu', label: 'File' },
            { type: 'label', label: 'Start' },
            { type: 'item', label: 'New brew', shortcut: '⌘N', iconName: 'file-plus', description: 'A blank recipe, ready to dial in.' },
            { type: 'item', label: 'Duplicate', shortcut: '⌘D', iconName: 'copy', description: 'Copy this recipe and tweak it.' },
            { type: 'item', label: 'Open recent', shortcut: '⌘O', iconName: 'folder-open', description: "Browse everything you've saved." },
            { type: 'submenu', label: 'Export' },
            { type: 'subitem', label: 'As a recipe card', iconName: 'file-text' },
            { type: 'subitem', label: 'As a spreadsheet', iconName: 'table' },
            { type: 'subitem', label: 'As plain text', iconName: 'file' },
            { type: 'separator' },
            { type: 'item', label: 'Share', shortcut: '⇧⌘S', iconName: 'share', description: 'Send a link your friends can brew from.' },
            { type: 'item', label: 'Print', shortcut: '⌘P', iconName: 'printer', description: 'One page, kitchen friendly.' },
            { type: 'menu', label: 'Edit' },
            { type: 'item', label: 'Undo', shortcut: '⌘Z', iconName: 'undo', description: 'Step back one change.' },
            { type: 'item', label: 'Redo', shortcut: '⇧⌘Z', iconName: 'redo', description: 'Put that change back.' },
            { type: 'item', label: 'Rename brew', iconName: 'pencil', description: 'Give this brew a better name.' },
            { type: 'item', label: 'Delete brew', iconName: 'trash', destructive: true, description: "This can't be undone." },
            { type: 'menu', label: 'View' },
            { type: 'checkbox', label: 'Brew ratio', checked: true },
            { type: 'checkbox', label: 'Timer', checked: true },
            { type: 'checkbox', label: 'Tasting notes' },
            { type: 'menu', label: 'Roast' },
            { type: 'label', label: 'Roast level' },
            { type: 'radio', label: 'Light' },
            { type: 'radio', label: 'Medium', checked: true },
            { type: 'radio', label: 'Dark' },
            { type: 'separator' },
            { type: 'label', label: 'Method' },
            { type: 'radio', label: 'Pour-over', checked: true },
            { type: 'radio', label: 'Espresso' },
            { type: 'radio', label: 'French press' },
            { type: 'menu', label: 'Beans' },
            { type: 'label', label: 'Single origin', column: '1' },
            { type: 'item', label: 'Ethiopia Guji', iconName: 'citrus', description: 'Jasmine, peach, black tea.', column: '1' },
            { type: 'item', label: 'Colombia Huila', iconName: 'cherry', description: 'Red apple, caramel, cocoa.', column: '1' },
            { type: 'item', label: 'Kenya Nyeri', iconName: 'mountain', description: 'Blackcurrant and bright acidity.', column: '1' },
            { type: 'label', label: 'Blends & more', column: '2' },
            { type: 'item', label: 'House espresso', iconName: 'flame', description: 'Dark chocolate, built for milk.', column: '2' },
            { type: 'item', label: 'Swiss water decaf', iconName: 'moon', description: 'All the flavour, none of the buzz.', column: '2' },
            { type: 'item', label: "Roaster's pick", iconName: 'sparkles', description: 'A new lot, only this month.', column: '2' },
            { type: 'separator' },
            { type: 'item', label: 'Favourites', iconName: 'heart', description: "Everything you've starred." },
            { type: 'item', label: 'Browse all beans', iconName: 'leaf', description: 'Organic and direct-trade lots.' }
          ]
        }
      ),
      labelMenu: text('Menu button text (small screens)', 'Menu'),
      textTip: text('Note under the menubar', 'Tip: open a menu, then slide the pointer along the bar or press the arrow keys.', 'Hidden on small screens.'),
      contentHidden: hidden(['tip'], { tip: 'Note under the menubar' })
    },
    parts: [
      sel('bar', 'Bar', '[data-slot="menubar"]', 'surface'),
      sel('trigger', 'Menu buttons', '[data-slot="menubar-trigger"]', 'box'),
      sel('triggerOpen', 'Menu button (open)', '[data-slot="menubar-trigger"][data-popup-open]'),
      sel('chevron', 'Menu button arrows', '[data-slot="menubar-trigger-icon"]'),
      part('triggerHighlight', 'Menu button highlight', 'layoutId={`${id}-trigger-highlight`}', 'surface'),
      sel('panel', 'Menu panel', '[data-slot="menubar-surface"], [data-slot="menubar-content"]:not(:has([data-slot="menubar-surface"]))', 'surface'),
      sel('label', 'Small headings', '[data-slot="menubar-label"]'),
      sel('item', 'Items', '[data-slot="menubar-item"], [data-slot="menubar-checkbox-item"], [data-slot="menubar-radio-item"], [data-slot="menubar-sub-trigger"]', 'box'),
      sel('itemTitle', 'Item texts', '[data-item-title]'),
      sel('description', 'Item descriptions', '[data-slot="menubar-item-description"]'),
      sel('icon', 'Item icons', '[data-slot="menubar-item-icon"]'),
      sel('shortcut', 'Shortcuts', '[data-slot="menubar-shortcut"]'),
      sel('indicator', 'Ticks', '[data-slot="dropdown-menu-checkbox-item-indicator"], [data-slot="dropdown-menu-radio-item-indicator"]'),
      sel('separator', 'Separators', '[data-slot="menubar-separator"], [data-slot="menubar-mobile-panel"] [role=separator]', 'surface'),
      part('highlight', 'Item highlight (slide)', 'layoutId={`${context.id}-highlight`}', 'surface'),
      part('highlightFill', 'Item highlight (fill from top)', 'animate={{ scaleY: highlighted ? 1 : 0 }}', 'surface'),
      sel('submenu', 'Submenu panel', '[data-slot="menubar-sub-content"]', 'surface'),
      part('tip', 'Note', 'className="text-center text-sm text-(--hx-muted-foreground) max-lg:hidden"'),
      sel('mobileButton', 'Menu button (small screens)', '[data-slot="menubar-mobile"] > button', 'button'),
      sel('mobilePanel', 'Menu panel (small screens)', '[data-slot="menubar-mobile-panel"]', 'surface'),
      sel('mobileSection', 'Menu buttons (small screens)', '[data-slot="menubar-mobile-section"] > button', 'box')
    ]
  },

  /* ───────────── Animated sidebar: team switcher, navigation, breadcrumb ───────────── */
  HxAnimatedSidebar: {
    props: {
      teams: items(
        'Teams',
        {
          name: F.text('Name'),
          plan: F.text('Second line'),
          iconName: F.select('Icon', ['coffee', 'droplets', 'utensils', 'house', 'inbox', 'calendar', 'folder', 'settings', 'search']),
          icon: F.icon('Custom icon (replaces the icon above)'),
          link: F.link('Link (opened when chosen)'),
          newTab: F.bool('Open in new tab')
        },
        {
          title: 'name',
          description: 'Team switcher at the top of the sidebar (the first team shows at start).',
          default: [
            { name: 'Bean & Co.', plan: 'Roastery', iconName: 'coffee' },
            { name: 'Leaf House', plan: 'Tea room', iconName: 'droplets' },
            { name: 'Crumb', plan: 'Bakery', iconName: 'utensils' }
          ]
        }
      ),
      labelTeams: text('Team list heading', 'Teams'),
      items: items(
        'Navigation',
        {
          title: F.text('Label'),
          group: F.text('Group (a new name starts a new group)'),
          iconName: F.select('Icon', ['house', 'inbox', 'calendar', 'folder', 'settings', 'coffee', 'droplets', 'utensils', 'search']),
          icon: F.icon('Custom icon (replaces the icon above)'),
          link: F.link(),
          newTab: F.bool('Open in new tab'),
          badge: F.number('Badge number'),
          text: F.area('Page text (shown when chosen; empty: the start page)'),
          subItems: F.lines('Sub-items, one per line: Label | URL | Page text'),
          open: F.bool('Sub-items unfolded at start'),
          footer: F.bool('At the bottom of the sidebar')
        },
        {
          title: 'title',
          description: 'The item whose link is the page being viewed starts highlighted (else the first one). Choosing an item clears its badge.',
          default: [
            { group: 'Platform', title: 'Home', iconName: 'house' },
            { group: 'Platform', title: 'Inbox', iconName: 'inbox', badge: 4, text: 'Messages from customers.' },
            { group: 'Platform', title: 'Calendar', iconName: 'calendar', text: "This week's roasts." },
            { group: 'Projects', title: 'Projects', iconName: 'folder', open: true, subItems: 'Saturday roast | | Tasting event for the new Ethiopian beans.\nOat milk supplier | | Finding a supplier that can deliver twice a week.\nNew cups | | Recyclable takeaway cups with the new logo.' },
            { title: 'Settings', iconName: 'settings', footer: true, text: 'Shop details and preferences.' }
          ]
        }
      ),
      labelRoot: text('Breadcrumb first link', 'Components'),
      linkRoot: linkProp('Breadcrumb first link URL'),
      labelSearch: text('Search button label (screen readers)', 'Search'),
      placeholderSearch: text('Search placeholder', 'Search…'),
      title: text('Start page heading', 'Sidebar'),
      description: area('Start page text', '', 'Empty: tips on collapsing the sidebar.'),
      labelButton: text('Start page button', 'Receive a message', 'Adds one to the badge of the first item that has one.'),
      contentHidden: hidden(['button', 'search'], { button: 'Start page button', search: 'Search' })
    },
    parts: [
      sel('sidebar', 'Sidebar', '[data-sidebar="sidebar"]', 'surface'),
      part('backdrop', 'Backdrop (small screens)', 'className="fixed inset-0 z-70 bg-black/50"', 'surface'),
      sel('teamButton', 'Team button', '[data-sidebar="header"] [data-slot="sidebar-menu-item"] > button', 'box'),
      part('teamLogo', 'Team logo', 'relative flex aspect-square size-8 shrink-0', 'surface'),
      part('teamName', 'Team name', 'className="truncate font-medium"'),
      part('teamPlan', 'Team second line', 'className="truncate text-xs text-(--hx-muted-foreground)"'),
      sel('teamsPanel', 'Team list', '[data-slot="popover-content"]', 'surface'),
      sel('teamsHeading', 'Team list heading', '[data-teams-heading]'),
      sel('teamOption', 'Team list items', '[data-team-option]', 'box'),
      sel('item', 'Items', '[data-sidebar="content"] [data-slot="sidebar-menu-button"], [data-sidebar="footer"] [data-slot="sidebar-menu-button"]', 'box'),
      sel('subItem', 'Sub-items', '[data-slot="sidebar-menu-sub-button"]', 'box'),
      sel('itemActive', 'Item (current)', '[data-slot="sidebar-menu-button"][data-active], [data-slot="sidebar-menu-sub-button"][data-active]'),
      part('activeBackground', 'Current item background', 'layoutId={`${id}-highlight`}', 'surface'),
      part('hoverHighlight', 'Hover highlight', 'key="glide"', 'surface'),
      sel('badge', 'Badges', '[data-slot="sidebar-menu-badge"]', 'box'),
      sel('tooltip', 'Tooltips (collapsed sidebar)', '[data-slot="tooltip-content"]', 'box'),
      part('header', 'Top bar', 'sticky top-0 z-10 flex h-12', 'surface'),
      sel('trigger', 'Collapse button', '[data-slot="sidebar-trigger"]', 'button'),
      part('breadcrumbLink', 'Breadcrumb link', 'className="text-(--hx-muted-foreground) hover:text-(--hx-foreground)"'),
      part('breadcrumbCurrent', 'Breadcrumb current page', 'className="font-medium whitespace-nowrap"'),
      part('search', 'Search box', 'flex h-8 shrink-0 items-center overflow-hidden rounded-md border bg-(--hx-background)', 'box'),
      part('searchInput', 'Search field', 'placeholder={placeholder}'),
      sel('content', 'Page area', '[data-slot="sidebar-inset"]', 'surface'),
      part('pageTitle', 'Page heading', 'className="text-2xl font-semibold"'),
      part('pageText', 'Page text', 'className="text-sm text-(--hx-muted-foreground)"'),
      sel('button', 'Start page button', '[data-start-button]', 'button')
    ]
  }
};
