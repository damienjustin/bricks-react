/**
 * Hyperiux components: their content (labels, options, questions, cards,
 * rows, milestones, images) and the parts the Style tab can reach.
 * Merged over manifest/hyperiux-overrides.mjs (see manifest/extra/README.md).
 *
 * Sources: vendor/hyperiux/effects/components/<name>/index.tsx, changed where
 * the content was hard-coded (see their "Modified by Bloomin" lines). Parts on
 * repeated or duplicated (mobile/desktop) elements use the data-hx-part
 * attributes added there.
 */

/* Repeater fields */
const F = {
  text: label => ({ type: 'text', label }),
  area: label => ({ type: 'textarea', label }),
  editor: label => ({ type: 'editor', label }),
  image: (label = 'Image') => ({ type: 'image', label }),
  link: (label = 'Link') => ({ type: 'link', label }),
  color: label => ({ type: 'color', label }),
  bool: label => ({ type: 'checkbox', label }),
  select: (label, options) => ({ type: 'select', label, options })
};
const items = (fields, extra = {}) => ({ kind: 'items', fields, ...extra });
const text = (label, def, description) => ({ kind: 'text', label, ...(def !== undefined ? { default: def } : {}), ...(description ? { description } : {}) });
const area = (label, def, description) => ({ kind: 'textarea', label, ...(def !== undefined ? { default: def } : {}), ...(description ? { description } : {}) });
const bool = (label, def, description) => ({ kind: 'bool', label, default: def, ...(description ? { description } : {}) });
const color = (label, description) => ({ kind: 'color', label, ...(description ? { description } : {}) });
const num = (label, def, min, max, step, description) => ({ kind: 'number', label, default: def, min, max, step, ...(description ? { description } : {}) });
const icon = (label, description) => ({ kind: 'icon', label, ...(description ? { description } : {}) });
const link = (label, description) => ({ kind: 'link', label, ...(description ? { description } : {}) });
const image = (label, description) => ({ kind: 'image', label, ...(description ? { description } : {}) });
const hex = v => ({ hex: v.toLowerCase() });
const img = url => ({ url, external: true });

/* Parts: `match` is a piece of one opening tag in the sources, `selector` CSS inside the element. */
const part = (key, label, match, type = 'text') => ({ key, label, match, type });
const sel = (key, label, selector, type = 'text') => ({ key, label, selector, type });

/** Theme palette colours (CSS variables of the themed components): empty keeps the theme's. */
const PALETTE_NOTE = 'Overrides the theme. Empty: the theme colour.';
const palette = names =>
  Object.fromEntries(
    names.map(([prop, label]) => [prop, color(label, PALETTE_NOTE)])
  );
const P = {
  background: ['backgroundColor', 'Background color'],
  foreground: ['foregroundColor', 'Text color'],
  primary: ['primaryColor', 'Primary color'],
  primaryFg: ['primaryForegroundColor', 'Text on primary color'],
  secondary: ['secondaryColor', 'Secondary color'],
  secondaryFg: ['secondaryForegroundColor', 'Text on secondary color'],
  muted: ['mutedColor', 'Muted color'],
  mutedFg: ['mutedForegroundColor', 'Muted text color'],
  accent: ['accentColor', 'Accent color'],
  accentFg: ['accentForegroundColor', 'Text on accent color'],
  popover: ['popoverColor', 'Popup color'],
  popoverFg: ['popoverForegroundColor', 'Popup text color'],
  border: ['borderColor', 'Border color'],
  input: ['inputColor', 'Input color'],
  ring: ['ringColor', 'Focus ring color'],
  destructive: ['destructiveColor', 'Error color'],
  destructiveFg: ['destructiveForegroundColor', 'Text on error color'],
  success: ['successColor', 'Success color'],
  successFg: ['successForegroundColor', 'Text on success color'],
  warning: ['warningColor', 'Warning color'],
  warningFg: ['warningForegroundColor', 'Text on warning color'],
  info: ['infoColor', 'Info color'],
  infoFg: ['infoForegroundColor', 'Text on info color']
};

/* ───────────── demo content (the components' own, as repeater rows) ───────────── */

const FAQ = [
  {
    question: 'What makes this FAQ package more reusable?',
    answer: 'You are no longer locked into a plain data object. You can pass rich JSX, custom markup, inline links, badges, icons, or even other components inside the title and content.',
    open: true
  },
  {
    question: 'Can I put custom content inside the answer?',
    answer: '<p>Yes. This content area accepts full React nodes, not just text.</p><ul><li>Paragraphs</li><li>Lists</li><li>Buttons</li><li>Inline links</li></ul>'
  },
  {
    question: 'Can it open on hover?',
    answer: 'Yes. Turn on openOnHover and each answer opens while a mouse rests on its question, then closes when the pointer leaves. Touch screens still open answers with a tap.'
  }
];

const CHECKBOXES = [
  ['Mushrooms', 'Roasted chestnut mushrooms.', '#f59e0b'],
  ['Olives', 'Kalamata, pitted.', '#22c55e', true],
  ['Peppers', 'Sweet red and yellow.', '#ef4444'],
  ['Onions', 'Slow-cooked until sweet.', '#8b5cf6'],
  ['Basil', 'Added fresh after baking.', '#14b8a6'],
  ['Chilli', 'Fresh, thinly sliced.', '#3b82f6']
].map(([label, description, accent, checked]) => ({ label, description, accent: hex(accent), ...(checked ? { checked: true } : {}) }));

const RADIOS = [
  ['Standard', '3–5 working days. Free.', '#3b82f6'],
  ['Express', 'Next working day. £4.99.', '#f59e0b', true],
  ['Same day', 'Order before noon. £9.99.', '#ef4444'],
  ['Collect', 'Pick up in store tomorrow.', '#22c55e']
].map(([label, description, accent, checked]) => ({ label, description, accent: hex(accent), ...(checked ? { checked: true } : {}) }));

const FLIP_CARDS = [
  ['The Backhand', 'Tennis / Studio Studies / 01', 'A backhand cuts across a field of red. The player holds the frame in tension, turning a split-second swing into a study of balance, timing, and control.', 'Tennis player mid-backhand against a red studio backdrop', 'The racquet blurs through the frame while the ball hangs still.'],
  ['Nothing but Net', 'Basketball / Court Details / 02', 'An orange rim stands sharp against deep blue. The ball meets the net at the tipping point between anticipation and release, with the whole game distilled into one detail.', 'Basketball dropping through an orange rim on a deep blue background', 'Caught at the rim, one beat before the net gives way.'],
  ['Above Ground', 'Running / Motion Studies / 03', 'Seen from below, a runner stretches across an open sky. With the ground out of sight, each stride becomes a brief moment of flight, all reach, rhythm, and forward drive.', 'Runner suspended mid-stride against a clear blue sky', 'Shot from below, mid-stride, with nothing but sky behind.'],
  ['A Different Gear', 'Cycling / Style in Sport / 04', 'A black suit and a road bike share an acid-green stage. Precise tailoring meets the clean geometry of carbon, bringing the poise of a fashion portrait to the world of cycling.', 'Cyclist in a black suit holding a road bike against a lime backdrop', 'Tailoring and carbon on acid green, staged like a portrait.'],
  ['After Hours', 'Eyewear / Athlete Portraits / 05', 'White shield lenses emerge from the shadows. A narrow band of light traces the athlete’s profile, drawing attention to the sculpted eyewear and the quiet focus behind it.', 'Profile of an athlete wearing white shield sunglasses in low light', 'A hard side light picks out the visor and leaves the rest dark.']
].map(([title, meta, description, alt, caption], i) => ({
  image: img(`https://picsum.photos/seed/gsapflipcard${i + 1}/1600/1200`),
  title,
  meta,
  description,
  alt,
  caption
}));

const STACK_CARDS = [
  ['A must-have for anyone looking to save time and boost productivity.', 'Efficiency', '#E4FF1A', '#1A1A1A'],
  ['This tech has completely streamlined my daily tasks.', 'Workflow', '#DD1155', '#ffffff'],
  ['Innovative and powerful, yet so easy to use!', 'Simplicity', '#FF5714', '#1A1A1A'],
  ['It made everything smoother. Highly recommend!', 'Reliability', '#E980FC', '#1A1A1A'],
  ['Fast, reliable, and user-friendly. Exactly what I needed.', 'Speed', '#67D6A3', '#1A1A1A'],
  ['I can’t imagine my workflow without it now. Simply amazing!', 'Impact', '#3454D1', '#ffffff'],
  ['Performance is a game changer. So much smoother now.', 'Performance', '#B98CFF', '#1A1A1A']
].map(([quote, tag, bg, textColor]) => ({ quote, tag, bg: hex(bg), textColor: hex(textColor) }));

const PROJECTS = [
  ['AURORA UI', 'NEXT.JS', 'Motion Design, GSAP, Page Transitions, UI Systems'],
  ['NEON FLOW', 'REACT', 'Interactive UI, Scroll Animations, Effects Library'],
  ['GLASSMORPH', 'NEXT.JS', 'Glass UI, Components, Motion Architecture'],
  ['VOID SYSTEM', 'CUSTOM WEBGL', 'Shaders, Creative Development, Visual Effects'],
  ['HYPER SCROLL', 'FRAMER MOTION', 'Scroll Storytelling, Motion Systems, Interactions'],
  ['KINETIC LAB', 'THREE.JS', '3D Interfaces, Motion UI, WebGL Experiences'],
  ['PIXEL GRID', 'TAILWIND CSS', 'Design Systems, UI Engineering, Responsive Layouts'],
  ['MOTION CORE', 'HEADLESS CMS', 'Reusable Components, Motion Engine, Performance'],
  ['INTERFACE X', 'NEXT.JS', 'Immersive UI, Creative Coding, Transitions, Effects'],
  ['HYPERIUX', 'UI LIBRARY', 'Animations, Interactive Components, Futuristic Experiences']
].map(([client, platform, services], i) => ({ client, platform, services, img: img(`https://picsum.photos/seed/v${String(i + 1).padStart(2, '0')}/1600/1200`) }));

const MILESTONES = [
  ['2020 March', 'Signal research turns scattered notes into a clear product thesis', 'top'],
  ['2020 November', 'Prototype sprint validates the experience with real operators', 'bottom'],
  ['2021 July', 'Founding release ships with the first live customer journeys', 'top'],
  ['2022 October', 'Community feedback reshapes the roadmap into sharper releases', 'bottom'],
  ['2023 April', 'Automation layer connects insight, publishing, and sales motion', 'top'],
  ['2025 September', 'Companion mobile workflows make the timeline travel-ready', 'bottom'],
  ['2026 May', 'New markets open with localized launches and faster onboarding', 'top']
].map(([title, text, position]) => ({ title, text, position }));

/* ───────────── elements ───────────── */

export default {
  HxAnimatedFaq: {
    props: {
      items: items(
        { question: F.text('Question'), answer: F.editor('Answer'), open: F.bool('Open when the page loads') },
        { label: 'Questions', title: 'question', default: FAQ }
      ),
      iconSize: num('Icon size', 16, 8, 64, 1),
      iconStrokeWidth: num('Icon stroke width', 2, 0.5, 4, 0.25)
    },
    parts: [
      part('list', 'List', 'mx-auto max-w-4xl space-y-4 bg-black', 'surface'),
      part('item', 'Item', 'cursor-pointer ${wrapperClassName}', 'box'),
      part('fill', 'Open fill', 'pointer-events-none absolute inset-0 -z-10 rounded-[inherit]', 'surface'),
      part('question', 'Question', 'flex w-full items-center justify-between gap-6'),
      part('icon', 'Icon', 'shrink-0 ${iconClassName}', 'box'),
      part('answer', 'Answer', 'className={className}>')
    ]
  },

  HxAnimatedButton: {
    action: 'onClick',
    props: {
      label: text('Label', 'Hover me'),
      loadingText: text('Loading text', 'Loading', 'Shown while loading, with Show loading state on.'),
      successText: text('Success text', 'Success', 'Shown once done, with Show loading state on.'),
      customIcon: icon('Custom icon', 'Replaces the icon chosen above (not with None).'),
      showTip: bool('Show tip', false, 'The line of help under the button (hidden on tablets and phones). Off: like the other demo tips.'),
      tip: text('Tip', undefined, 'Empty: the demo tip for the chosen hover effect.'),
      ...palette([P.primary, P.primaryFg, P.foreground, P.background, P.muted, P.mutedFg, P.border, P.ring, P.destructive, P.destructiveFg, P.success, P.successFg, P.warning, P.warningFg, P.info, P.infoFg])
    },
    parts: [
      part('stage', 'Stage', 'flex min-h-64 items-center justify-center px-8 py-8', 'surface'),
      part('button', 'Button', 'data-slot="animated-button"', 'box'),
      part('label', 'Label', 'relative z-10 inline-flex w-fit items-center gap-1.5'),
      part('icon', 'Icon', 'data-hx-part="icon"'),
      part('dot', 'Hover fill', 'aspect-square w-[220%] rounded-full', 'surface'),
      part('tip', 'Tip', 'className="hx-tip')
    ]
  },

  HxAnimatedCheckboxGroup: {
    props: {
      options: items(
        {
          label: F.text('Label'),
          description: F.text('Description'),
          accent: F.color('Accent'),
          checked: F.bool('Ticked when the page loads'),
          disabled: F.bool('Disabled')
        },
        { label: 'Options', title: 'label', autoId: 'value', default: CHECKBOXES }
      ),
      selectAllLabel: text('Select all label', 'Select all'),
      deselectAllLabel: text('Deselect all label', 'Deselect all'),
      selectedLabel: text('Counter label', 'selected', 'After the count: “2 selected”.'),
      ofLabel: text('Counter “of”', 'of', 'Between the count and At most: “2 of 3”.'),
      minOneMessage: text('Message: at least one', 'Choose at least one.'),
      minMessage: text('Message: at least', 'Choose at least {min}.', '{min} stands for At least.'),
      maxMessage: text('Message: at most', 'You can choose up to {max}.', '{max} stands for At most.'),
      groupLabel: text('Group name (screen readers)', 'Options'),
      accentColor: color('Accent color', PALETTE_NOTE),
      onAccentColor: color('Text on accent color', PALETTE_NOTE),
      textColor: color('Text color', PALETTE_NOTE),
      mutedTextColor: color('Muted text color', PALETTE_NOTE),
      borderColor: color('Border color', PALETTE_NOTE),
      mutedColor: color('Muted color', PALETTE_NOTE),
      errorColor: color('Error color', PALETTE_NOTE)
    },
    parts: [
      part('toolbar', 'Toolbar', 'flex flex-wrap items-center justify-between gap-3 text-sm'),
      part('selectAll', 'Select all', 'onClick={tickAll}', 'box'),
      part('deselectAll', 'Deselect all', 'onClick={clearAll}', 'box'),
      part('counter', 'Counter', 'text-(--checkbox-muted-text) tabular-nums'),
      part('list', 'List', 'role="group"', 'surface'),
      part('option', 'Option', 'as="label"', 'box'),
      part('cardFill', 'Ticked fill', '"pointer-events-none absolute inset-0",', 'surface'),
      part('box', 'Checkbox', 'ref={visual}', 'surface'),
      part('mark', 'Tick', 'strokeWidth={3}'),
      part('label', 'Label', '"col-start-1 row-start-1 transition-[color,font-weight]'),
      part('strike', 'Strike line', '"pointer-events-none absolute inset-x-0 top-1/2 h-0.5', 'surface'),
      part('description', 'Description', 'className={cx("text-sm", onAccent'),
      part('message', 'Message', 'role="alert"')
    ]
  },

  HxAnimatedRadioGroup: {
    props: {
      options: items(
        {
          label: F.text('Label'),
          description: F.text('Description'),
          accent: F.color('Accent'),
          checked: F.bool('Selected when the page loads'),
          disabled: F.bool('Disabled')
        },
        { label: 'Options', title: 'label', autoId: 'value', default: RADIOS }
      ),
      groupLabel: text('Group name (screen readers)', 'Options'),
      accentColor: color('Accent color', PALETTE_NOTE),
      onAccentColor: color('Text on accent color', PALETTE_NOTE),
      textColor: color('Text color', PALETTE_NOTE),
      mutedTextColor: color('Muted text color', PALETTE_NOTE),
      borderColor: color('Border color', PALETTE_NOTE),
      mutedColor: color('Muted color', PALETTE_NOTE)
    },
    parts: [
      part('list', 'List', 'data-slot="radio-group"', 'surface'),
      part('option', 'Option', 'data-slot="radio-item"', 'box'),
      sel('highlight', 'Selected highlight', '[data-hx-part=highlight]', 'surface'),
      part('control', 'Radio', 'ref={visual}', 'surface'),
      sel('dot', 'Dot', '[data-hx-part=dot]', 'surface'),
      part('label', 'Label', '"w-fit leading-none transition-colors duration-300",'),
      part('description', 'Description', '"text-sm transition-colors duration-300",')
    ]
  },

  HxAnimatedDatePicker: {
    props: {
      placeholder: text('Placeholder', 'Pick a date', 'Shown before a date is picked (single date).'),
      rangePlaceholder: text('Range placeholder', 'Pick a date range', 'Shown before a range is picked.'),
      language: {
        kind: 'select',
        label: 'Language',
        options: ['en', 'fr', 'de', 'es', 'it', 'nl', 'pt'],
        labels: { en: 'English', fr: 'Français', de: 'Deutsch', es: 'Español', it: 'Italiano', nl: 'Nederlands', pt: 'Português' },
        default: 'en',
        description: 'Month and day names, in the calendar and the picked date.'
      },
      ...palette([P.primary, P.primaryFg, P.foreground, P.background, P.popover, P.popoverFg, P.accent, P.accentFg, P.secondary, P.secondaryFg, P.muted, P.mutedFg, P.border, P.input, P.ring, P.destructive])
    },
    // The calendar opens in a popup outside the element: its colours come from the palette above.
    parts: [
      part('stage', 'Stage', 'mt-6 flex min-h-48 items-center justify-center', 'surface'),
      part('trigger', 'Trigger', 'data-empty={!anchorDate}', 'box'),
      part('icon', 'Icon', 'ref={icon} size="1.25em"'),
      part('label', 'Date text', 'ref={labelBox}')
    ]
  },

  HxAnimatedInputOtp: {
    action: 'onSuccess',
    props: {
      code: text('Right code', undefined, 'The code that verifies. Its length sets the number of boxes, and its characters must fit Allowed characters. Empty: the demo code (427193 with numbers only).'),
      groupSize: num('Boxes per group', 3, 0, 12, 1, 'A dash between groups. 0: one group.'),
      showMessage: bool('Show message', false, 'The line under the boxes: prompt, then success, error or blocked character.'),
      promptText: text('Prompt', 'Enter the code we emailed you.'),
      successText: text('Success message', 'Verified. Your delivery is confirmed.'),
      errorText: text('Error message', "That code isn't right. Check the email and try again."),
      showPasteButton: bool('Show “paste the code” button', true),
      pasteLabel: text('Paste button label', 'Paste the right code'),
      showClearButton: bool('Show clear button', true),
      clearLabel: text('Clear button label', 'Clear'),
      showTip: bool('Show tip', false),
      tip: text('Tip', undefined, '{code} stands for the right code. Empty: the demo tip.'),
      ariaLabel: text('Field name (screen readers)', 'Verification code'),
      rejectText: text('Blocked character', '"{char}" isn\'t allowed here.', '{char} stands for the character.'),
      pastedRejectText: text('Blocked character (pasted)', 'The pasted code has "{char}", which isn\'t allowed here.'),
      spaceText: text('Blocked space', 'Spaces aren\'t allowed.'),
      pastedSpaceText: text('Blocked space (pasted)', 'The pasted code has a space in it. Spaces aren\'t allowed.'),
      numbersRule: text('Rule: numbers', 'Use numbers only (0–9).'),
      lettersRule: text('Rule: letters', 'Use letters only (A–Z).'),
      symbolsRule: text('Rule: special characters', 'Use special characters only, like ! @ # $.'),
      mixedRule: text('Rule: mixed', 'Use letters, numbers or special characters.'),
      ...palette([P.primary, P.primaryFg, P.foreground, P.background, P.secondary, P.secondaryFg, P.muted, P.mutedFg, P.border, P.input, P.ring, P.destructive, P.success])
    },
    parts: [
      part('stage', 'Stage', 'flex min-h-72 max-sm:min-h-56 flex-col', 'surface'),
      part('slot', 'Box', 'data-slot="input-otp-slot"', 'box'),
      part('char', 'Character', '"col-start-1 row-start-1 block"'),
      part('ring', 'Active ring', 'layoutId={options.ringId}', 'surface'),
      part('caret', 'Caret', 'h-[45%] w-px animate-[hx-caret-blink', 'surface'),
      part('separator', 'Separator', 'data-slot="input-otp-separator"'),
      part('tick', 'Success tick', 'aria-label="Code accepted"'),
      part('message', 'Message', 'aria-live="assertive"'),
      part('pasteButton', 'Paste button', 'onClick={() => change(CODE)}', 'box'),
      part('clearButton', 'Clear button', 'onClick={() => change("")}', 'box'),
      part('tip', 'Tip', 'className="hx-tip')
    ]
  },

  HxAnimatedSkeleton: {
    props: {
      image: image('Cover image', 'Empty: the demo gradient.'),
      imageAlt: text('Cover alt text', ''),
      avatar: image('Avatar', 'Empty: the initials.'),
      initials: text('Initials', 'LK'),
      name: text('Name', 'Little Kiln Roasters'),
      meta: text('Meta', 'Posted 2 hours ago'),
      body: area('Text', undefined, 'Empty: the demo text.'),
      lines: num('Placeholder lines', 3, 1, 12, 1, 'Grey lines standing in for the text while loading.'),
      showStatus: bool('Show status', true),
      loadingText: text('Loading text', 'Loading…'),
      loadedText: text('Loaded text', 'Loaded'),
      showReplay: bool('Show replay button', true),
      replayLabel: text('Replay label', 'Replay'),
      showTip: bool('Show tip', false),
      tip: text('Tip', 'Tip: the placeholders leave before the content arrives, so the card never shows both.'),
      ...palette([P.primary, P.primaryFg, P.foreground, P.background, P.secondary, P.secondaryFg, P.muted, P.mutedFg, P.border, P.input, P.ring, P.warning, P.destructive])
    },
    parts: [
      part('card', 'Card', 'flex min-h-96 flex-col gap-4 rounded-lg border px-6 py-6', 'surface'),
      part('status', 'Status', 'relative inline-grid overflow-hidden text-sm text-(--hx-muted-foreground)'),
      part('replay', 'Replay button', 'onClick={replay}', 'box'),
      part('bars', 'Placeholders', 'data-slot="skeleton"', 'surface'),
      part('cover', 'Cover', 'h-36 w-full overflow-hidden bg-linear-to-br', 'surface'),
      part('avatar', 'Avatar', 'flex size-10 shrink-0 items-center justify-center overflow-hidden rounded-full', 'box'),
      part('name', 'Name', 'className="text-sm font-medium">{name}'),
      part('meta', 'Meta', 'className="text-xs text-(--hx-muted-foreground)">{meta}'),
      part('body', 'Text', 'text-sm leading-relaxed'),
      part('tip', 'Tip', 'className="hx-tip')
    ]
  },

  HxAnimatedSwitch: {
    props: {
      label: text('Label', 'Wi-Fi'),
      onLabel: text('Label when on', undefined, 'Empty: the label above in both states.'),
      showLabel: bool('Show label', true),
      ariaLabel: text('Name (screen readers)', undefined, 'Used when the label is hidden. Empty: the label.'),
      defaultOn: bool('On when the page loads', true),
      onMark: text('On mark', 'I', 'With Show marks on.'),
      offMark: text('Off mark', 'O', 'With Show marks on.'),
      showTip: bool('Show tip', false, 'The line of help under the switch (hidden on tablets and phones). Off: like the other demo tips.'),
      tip: text('Tip', undefined, 'Empty: the demo tip for the switch type.'),
      ...palette([P.primary, P.primaryFg, P.foreground, P.background, P.secondary, P.mutedFg, P.border, P.ring, P.success, P.info, P.warning, P.destructive])
    },
    parts: [
      part('stage', 'Stage', 'flex min-h-64 max-md:min-h-72 items-center justify-center px-4 py-8', 'surface'),
      sel('label', 'Label', '[data-hx-part=label]'),
      part('track', 'Track', '"relative inline-flex shrink-0 cursor-pointer items-center outline-none select-none",', 'box'),
      part('off', 'Track (off)', 'TRACK_ROUNDED[rounded], OFF[variant]', 'surface'),
      part('on', 'Track (on)', 'style={{ opacity: fillOpacity }}', 'surface'),
      part('thumb', 'Handle', '"pointer-events-none z-10 block",', 'surface'),
      part('onMark', 'On mark', 'style={{ left: spec.gap, width: travel, opacity: fillOpacity }}'),
      part('offMark', 'Off mark', 'style={{ right: spec.gap, width: travel, opacity: offOpacity }}'),
      part('tip', 'Tip', 'className="hx-tip')
    ]
  },

  HxBorderBeam: {
    slots: { mode: 'wrap' },
    children: [],
    props: {
      children: false,
      content: {
        kind: 'select',
        label: 'Card content',
        options: ['card', 'children'],
        labels: { card: 'Texts and button below', children: 'Bricks elements inside this one' },
        default: 'card'
      },
      eyebrow: text('Eyebrow', 'More offers'),
      eyebrowColor: color('Eyebrow color', 'Empty: green.'),
      title: area('Title', 'There is something else for you'),
      description: area('Description', undefined, 'Under the title. Empty: none.'),
      showButton: bool('Show button', true),
      buttonLabel: text('Button label', 'Shop'),
      buttonValue: text('Button text', 'All products'),
      buttonLink: link('Button link', 'Empty: a plain button.'),
      buttonNewTab: bool('Open the link in a new tab', false),
      buttonIcon: icon('Button icon', 'Empty: a cart.'),
      image: image('Image', 'In the bottom right corner. Empty: none.'),
      imageAlt: text('Image alt text', 'earbud'),
      radius: num('Corner radius', 10, 0, 80, 1, 'Of the card, in px. The beam follows it.')
    },
    parts: [
      part('card', 'Card', 'relative flex h-full min-h-0 overflow-hidden rounded-[10px]', 'surface'),
      part('eyebrow', 'Eyebrow', 'font-bold uppercase tracking-[0.12em] text-[#66D933]'),
      part('title', 'Title', 'mt-4 text-[4.5vw] max-w-[60%]'),
      part('description', 'Description', 'mt-4 max-w-[50%] text-base'),
      part('image', 'Image', 'absolute bottom-0 right-[-20%] h-[30vw]', 'box'),
      part('button', 'Button', 'absolute bottom-8 left-9 z-10 flex min-w-[158px]', 'box'),
      part('buttonLabel', 'Button label', 'block text-[0.75vw] uppercase'),
      part('buttonValue', 'Button text', 'block text-[1.5vw] leading-tight'),
      part('buttonIcon', 'Button icon', 'ml-5 flex h-10 w-10 items-center justify-center rounded-[10px]', 'box')
    ]
  },

  HxGooeyCounter: {
    props: {
      title: text('Title', 'Gooey Counter'),
      description: text('Description', 'Gooey Counter is a morphing counter which counts from 0 to {max}', '{max} stands for the last number.'),
      showHeader: bool('Show title and description', true),
      buttonLabel: text('Button label', 'Reset'),
      showButton: bool('Show button', true),
      gridColor: { kind: 'color', label: 'Grid color', default: 'rgba(255,255,255,0.55)' }
    },
    parts: [
      part('header', 'Header', 'w-full h-fit gap-[0.5vw]  text-black relative z-4'),
      part('title', 'Title', 'text-[4vw] max-md:text-[9vw] max-lg:text-[7vw]'),
      part('description', 'Description', 'text-sm max-lg:text-lg max-md:text-sm'),
      part('button', 'Button', 'absolute bottom-8 cursor-pointer left-1/2', 'box')
    ]
  },

  HxGsapFlipCard: {
    props: {
      items: items(
        {
          image: F.image(),
          alt: F.text('Alt text'),
          title: F.text('Title'),
          meta: F.text('Meta'),
          description: F.area('Description'),
          caption: F.text('Caption')
        },
        { label: 'Cards', title: 'title', autoId: 'id', default: FLIP_CARDS }
      ),
      title: text('Fallback title', 'GSAP Flip Card', 'Shown for a card with no title.'),
      meta: text('Fallback meta', 'Hyperiux Vault / GSAP Flip / React', 'Shown for a card with no meta.'),
      description: area('Fallback description', 'A pile of cards that fans into a hero and a rail. Tap any frame and the two trade places, same nodes, measured and tweened, never re-mounted.', 'Shown for a card with no description.'),
      openLabel: text('Open label (screen readers)', 'Open gallery - {count} images', '{count} stands for the number of cards.'),
      imageLabel: text('Card label (screen readers)', 'Image {n}', 'For cards with no alt text or caption. {n} stands for the card number.')
    },
    parts: [
      sel('root', 'Background', '.hxs-gsap-flip-card', 'surface'),
      sel('counter', 'Counter', '[data-hx-part=counter]'),
      sel('card', 'Card', '[data-hx-part=card]', 'box'),
      sel('image', 'Image', '[data-hx-part=card] img', 'surface'),
      sel('title', 'Title', '[data-hx-part=title]'),
      sel('meta', 'Meta', '[data-hx-part=meta]'),
      sel('description', 'Description', '[data-hx-part=description]'),
      sel('caption', 'Caption', '[data-hx-part=caption]')
    ]
  },

  HxHoverStack: {
    props: {
      accentColor: false,
      cards: items(
        {
          quote: F.area('Quote'),
          bg: F.color('Card color'),
          textColor: F.color('Text color'),
          link: F.link(),
          newTab: F.bool('Open in a new tab'),
          ctaLabel: F.text('Call to action (this card)'),
          number: F.text('Number (this card)'),
          tag: F.text('Tag (not shown)')
        },
        { label: 'Cards', title: 'quote', default: STACK_CARDS }
      ),
      title: text('Title', 'Hover Stack Cards'),
      subtitle: text('Subtitle', 'Hover any card , so they can pop out.', 'Hidden on tablets and phones.'),
      showHeader: bool('Show title and subtitle', true),
      showSubtitle: bool('Show subtitle', true),
      showCta: bool('Show call to action', true),
      ctaLabel: text('Call to action', 'Explore'),
      ctaIcon: icon('Call to action icon', 'Empty: ↗.'),
      showNumbers: bool('Show numbers', true, 'Each card’s number (01, 02…) unless the card sets its own.'),
      quoteMarks: bool('Quote marks', true)
    },
    parts: [
      part('section', 'Section', 'w-full h-fit bg-[#fff9ec]', 'surface'),
      part('header', 'Header', 'flex flex-col w-full justify-center items-center gap-[1vw]'),
      part('title', 'Title', 'text-[5.5vw] max-md:text-[9vw] max-lg:text-[7vw]'),
      part('subtitle', 'Subtitle', 'text-[1.2vw] max-lg:hidden'),
      sel('card', 'Card', '[data-hx-part=card]', 'box'),
      sel('quote', 'Quote', '[data-hx-part=quote]'),
      sel('divider', 'Divider', '[data-hx-part=divider]', 'surface'),
      sel('ctaIcon', 'Call to action icon', '[data-hx-part=cta-icon]', 'button'),
      sel('cta', 'Call to action', '[data-hx-part=cta]'),
      sel('number', 'Number', '[data-hx-part=number]')
    ]
  },

  HxInteractiveListPreview: {
    props: {
      items: items(
        {
          client: F.text('Name'),
          platform: F.text('Second column'),
          extra: F.text('Third column'),
          services: F.text('Last column'),
          img: F.image(),
          alt: F.text('Alt text'),
          link: F.link(),
          newTab: F.bool('Open in a new tab')
        },
        { label: 'Rows', title: 'client', default: PROJECTS }
      ),
      title: text('Title', 'Elevating interaction through motion'),
      subtitle: text('Subtitle', 'Hover on the list to see the effect'),
      showHeader: bool('Show title and subtitle', true),
      showSubtitle: bool('Show subtitle', true),
      textColor: { kind: 'color', label: 'Row text color', default: '#ffffff' },
      activeTextColor: { kind: 'color', label: 'Hovered row text color', default: '#000000' },
      imageBlend: {
        kind: 'select',
        label: 'Image blend mode',
        options: ['difference', 'normal', 'multiply', 'screen', 'overlay', 'exclusion', 'luminosity'],
        default: 'difference',
        description: 'How the preview image mixes with the rows under it.'
      }
    },
    parts: [
      part('section', 'Section', 'flex items-center flex-col gap-20', 'surface'),
      part('title', 'Title', 'font-mono text-[3vw] max-lg:text-center'),
      part('subtitle', 'Subtitle', 'data-hx-part="subtitle"'),
      part('list', 'List', 'relative min-h-[50vh] w-full overflow-hidden bg-neutral-900', 'surface'),
      part('mobileList', 'List (tablets and phones)', 'hidden w-full bg-neutral-900 font-mono', 'surface'),
      part('highlight', 'Hover highlight', 'ref={highlightRef}', 'surface'),
      sel('row', 'Row', '[data-hx-part=row]', 'surface'),
      sel('client', 'Name', '[data-hx-part=client]'),
      sel('platform', 'Second column', '[data-hx-part=platform]'),
      sel('extra', 'Third column', '[data-hx-part=extra]'),
      sel('services', 'Last column', '[data-hx-part=services]'),
      part('image', 'Preview image', 'ref={(element) => setImageRef(index, element)}', 'box')
    ]
  },

  HxTimeline: {
    props: {
      items: items(
        {
          title: F.text('Date or heading'),
          text: F.area('Text'),
          position: F.select('Row', ['top', 'bottom'])
        },
        { label: 'Milestones', title: 'title', default: MILESTONES }
      ),
      imageUrl: { kind: 'image', label: 'Image', default: 'https://picsum.photos/1600/900' },
      imageAlt: text('Image alt text', 'Modern office workspace'),
      showImage: bool('Show image', true),
      smoothScroll: bool('Smooth scrolling', true, 'Smooths the scrolling of the whole page (Lenis) while the timeline is on it.')
    },
    parts: [
      part('section', 'Section', 'id="journey"', 'surface'),
      part('image', 'Image', 'relative h-full w-[30vw] overflow-hidden rounded-[1vw]', 'box'),
      part('title', 'Title', 'w-[65%]  text-[3vw]'),
      part('period', 'Period', 'text-[1.65vw] leading-none'),
      sel('line', 'Line', '.journey-line', 'surface'),
      sel('lineEnds', 'Line ends', '[data-hx-part=line-end]', 'surface'),
      sel('dot', 'Dots', '[data-hx-part=dot]', 'surface'),
      sel('stem', 'Stems', '[data-hx-part=stem]', 'surface'),
      sel('heading', 'Milestone heading', '[data-hx-part=heading]'),
      sel('text', 'Milestone text', '[data-hx-part=text]')
    ]
  }
};
