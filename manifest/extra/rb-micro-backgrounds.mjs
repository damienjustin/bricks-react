/**
 * React Bits · Micro interactions and Backgrounds: every text, label, icon and
 * repeated item editable, and a Style group per visible piece.
 *
 * Micro components use BEM class names (bell-toggle__badge…), stable across
 * states, so their parts are CSS selectors inside the element. Backgrounds
 * draw on canvas or WebGL: no parts, except the few that render DOM.
 */

const items = (fields, extra = {}) => ({ kind: 'items', fields, ...extra });
const icon = (label = 'Icon', description) => ({ kind: 'icon', label, ...(description ? { description } : {}) });
const text = (label, def, description) => ({ kind: 'text', label, ...(def !== undefined ? { default: def } : {}), ...(description ? { description } : {}) });
/** A part styled through a CSS selector inside the element. */
const sel = (key, label, selector, type = 'text') => ({ key, label, type, selector });
/*
 * Controlled states (pressed, checked, liked…) are hidden: Bricks always sends
 * them (false when unchecked), which froze the component. The "… at first"
 * settings set the starting state instead.
 */

/* Repeater field shorthands */
const F = {
  text: (label, def) => ({ type: 'text', label, ...(def !== undefined ? { default: def } : {}) }),
  area: label => ({ type: 'textarea', label }),
  image: (label = 'Image') => ({ type: 'image', label }),
  link: (label = 'Link') => ({ type: 'link', label }),
  color: label => ({ type: 'color', label }),
  bool: label => ({ type: 'checkbox', label }),
  icon: (label = 'Icon') => ({ type: 'icon', label })
};
/** A group of text settings sent as one object prop (labels.queued…). */
const texts = (label, defaults, names = {}) => ({
  kind: 'struct',
  label,
  fields: Object.fromEntries(Object.entries(defaults).map(([k, def]) => [k, { type: 'text', label: names[k] || k, default: def }]))
});

export default {
  /* ───────────────────────── Micro interactions ───────────────────────── */
  BellToggle: {
    props: {
      pressed: false,
      defaultPressed: { kind: 'bool', label: 'On at first' },
      offLabel: text('Label', 'Notify me', 'Shown at rest. Its width sets how far the pill is clipped.'),
      onLabel: text('Label when on', "You'll be notified"),
      label: text('Accessible name', undefined, 'Read by screen readers instead of the label. Empty: the label.'),
      icon: icon('Icon', 'Replaces the bell. Adjust Ring pivot for a glyph that hangs elsewhere.'),
      count: { kind: 'number', label: 'Badge count', min: 0, step: 1, default: 0, description: 'Number shown in the badge once on (9+ above nine). 0 hides the badge.' }
    },
    parts: [
      sel('button', 'Button', '.bell-toggle__button', 'box'),
      sel('bell', 'Bell icon', '.bell-toggle__bell'),
      sel('offLabel', 'Label', '.bell-toggle__face--off'),
      sel('onLabel', 'Label when on', '.bell-toggle__face--on'),
      sel('badge', 'Badge', '.bell-toggle__badge', 'box')
    ]
  },

  BranchedMenu: {
    adapter: true,
    props: {
      items: items(
        {
          label: F.text('Label'),
          link: F.link(),
          newTab: F.bool('Open in new tab'),
          icon: F.icon(),
          sub: F.bool('Sub-item (nested under the section above)')
        },
        {
          title: 'label',
          label: 'Menu items',
          description:
            'Rows not marked as sub-item are sections; sub-items nest under the section above. A section without sub-items is a link itself. Icons show on sub-items.',
          default: [
            { label: 'Getting started' },
            { label: 'Installation', sub: true },
            { label: 'Quick start', sub: true },
            { label: 'Configuration', sub: true },
            { label: 'Theming', sub: true },
            { label: 'Components' },
            { label: 'Buttons', sub: true },
            { label: 'Typography', sub: true },
            { label: 'Overlays', sub: true },
            { label: 'Toasts', sub: true }
          ]
        }
      ),
      menu: {
        kind: 'menu',
        label: 'WordPress menu',
        description: 'Replaces the items above: top-level items become sections, their children the sub-items.'
      },
      defaultOpen: { kind: 'smart', label: 'Open sections', default: 0, description: 'Index of the section open at first (0 is the first), or -1 for none.' },
      defaultActive: text('Active item', undefined, 'Label of the item highlighted at first. Empty: the item linking to the current page, else the first sub-item of the open section.')
    },
    parts: [
      sel('head', 'Section', '.branched-menu__head'),
      sel('item', 'Sub-item', '.branched-menu__item', 'box'),
      sel('itemLabel', 'Sub-item label', '.branched-menu__label'),
      sel('icon', 'Sub-item icon', '.branched-menu__icon'),
      sel('marker', 'Active marker', '.branched-menu__marker', 'surface')
    ]
  },

  CallChip: {
    props: {
      icon: { kind: 'select', label: 'Preset icon', options: ['terminal', 'file', 'search', 'edit'] },
      customIcon: icon('Custom icon', 'Replaces the preset icon.'),
      name: text('Tool name', 'bash'),
      argument: text('Argument', 'npm test')
    },
    parts: [
      sel('chip', 'Chip', '.call-chip', 'box'),
      sel('icon', 'Icon', '.call-chip__slot'),
      sel('name', 'Tool name', '.call-chip__name'),
      sel('argument', 'Argument', '.call-chip__arg'),
      sel('timer', 'Timer', '.call-chip__timer'),
      sel('progress', 'Progress fill', '.call-chip__fill', 'surface')
    ]
  },

  CodeSlots: {
    props: {
      ariaLabel: text('Accessible name', 'One-time code'),
      successLabel: text('Success announcement', 'Code accepted', 'Read by screen readers once the code is accepted.'),
      progressLabel: text('Progress announcement', '{count} of {length} digits entered', 'Read by screen readers while typing. {count} and {length} are replaced.')
    },
    parts: [
      sel('slot', 'Slots', '.code-slots__slot', 'box'),
      sel('digit', 'Digits', '.code-slots__digit'),
      sel('fill', 'Filled slot', '.code-slots__fill', 'surface'),
      sel('caret', 'Caret', '.code-slots__caret-line', 'surface'),
      sel('check', 'Success check', '.code-slots__check')
    ]
  },

  CometDial: {
    props: {
      label: text('Accessible name', 'Level', 'Read by screen readers.'),
      unit: text('Unit', 'percent', 'Shown after the value.')
    },
    parts: [
      sel('value', 'Value', '.comet-dial__figure'),
      sel('unit', 'Unit', '.comet-dial__unit'),
      sel('readout', 'Readout', '.comet-dial__readout', 'surface')
    ]
  },

  DodgeField: {
    action: 'onCatch',
    props: {
      children: {
        kind: 'children',
        label: 'Fixed text',
        default: 'Catch me',
        description: 'The text that dodges. Empty: a pill that says the taunts below, one per dodge (made for dark backgrounds: see Ink color).'
      },
      taunts: {
        kind: 'strings',
        label: 'Taunts',
        default: ['Catch me', 'Nope', 'Too slow', 'Almost', 'Okay, okay'],
        description: 'Used when Fixed text is empty. The pill says the next one at each dodge; the last one once it gives up or is caught.'
      },
      notice: text('Touch notice', '', 'Shown under the field on touch screens, where nothing can dodge.')
    },
    parts: [
      sel('pill', 'Pill', '.dodge-field__pill', 'box'),
      sel('label', 'Taunt', '.dodge-field__label'),
      sel('notice', 'Touch notice', '.dodge-field__notice')
    ]
  },

  FlipCard: {
    props: {
      flipped: false,
      defaultFlipped: { kind: 'bool', label: 'Show the back at first' },
      ariaLabel: text('Accessible name', 'Flip card')
    },
    parts: [
      sel('front', 'Front face', '.flip-card__face--front', 'surface'),
      sel('back', 'Back face', '.flip-card__face--back', 'surface'),
      sel('shadow', 'Shadow', '.flip-card__shadow', 'surface')
    ]
  },

  FlyingButton: {
    parts: [
      sel('button', 'Button', '.flying-button__face', 'box'),
      sel('label', 'Label', '.flying-button__label'),
      sel('ramp', 'Ramp', '.flying-button__ramp-body', 'surface')
    ]
  },

  FolderFloat: {
    props: {
      items: items(
        { label: F.text('Label'), link: { type: 'link', label: 'Link', path: 'href' }, newTab: F.bool('Open in new tab') },
        {
          title: 'label',
          label: 'Items',
          description: 'Notes that float out of the folder. With a link, a click opens it.',
          default: ['Try a warmer palette', 'Tighten the spacing', 'Logo feels small', 'Love the new hero'].map(label => ({ label }))
        }
      ),
      label: text('Folder label', 'Design feedback'),
      sublabel: text('Folder sub-label', '', 'Empty: the number of notes ("4 notes").')
    },
    parts: [
      sel('item', 'Items', '.folder-float__item', 'box'),
      sel('label', 'Folder label', '.folder-float__label'),
      sel('sublabel', 'Folder sub-label', '.folder-float__sub'),
      sel('front', 'Folder front', '.folder-float__front', 'surface'),
      sel('back', 'Folder back', '.folder-float__back', 'surface'),
      sel('paper', 'Paper', '.folder-float__paper', 'surface')
    ]
  },

  FuseButton: {
    props: {
      label: text('Label', 'Archive'),
      undoLabel: text('Undo label', 'Undo'),
      doneLabel: text('Done label', 'Archived'),
      icon: icon('Icon'),
      undoIcon: icon('Undo icon'),
      doneIcon: icon('Done icon')
    },
    parts: [
      sel('button', 'Button', '.fuse-button__idle', 'box'),
      sel('undo', 'Undo button', '.fuse-button__undo', 'box'),
      sel('done', 'Done state', '.fuse-button__settled', 'box'),
      sel('icon', 'Icons', '.fuse-button__icon'),
      sel('fuse', 'Fuse', '.fuse-button__fuse', 'surface')
    ]
  },

  GlideSelect: {
    props: {
      options: items(
        { label: F.text('Label'), value: F.text('Value (optional, defaults to the label)'), tag: F.text('Tag') },
        { title: 'label', label: 'Options', default: [{ label: 'One' }, { label: 'Two' }, { label: 'Three' }] }
      ),
      defaultValue: text('Selected at first', undefined, 'Value (or label) of the option selected at first. Empty: the placeholder.'),
      placeholder: text('Placeholder', 'Select…'),
      ariaLabel: text('Accessible name', 'Select')
    },
    parts: [
      sel('trigger', 'Trigger', '.glide-select__trigger', 'box'),
      sel('value', 'Selected label', '.glide-select__label'),
      sel('chevron', 'Chevron', '.glide-select__chevron'),
      sel('menu', 'Menu', '.glide-select__menu', 'surface'),
      sel('option', 'Options', '.glide-select__option', 'box'),
      sel('tag', 'Tags', '.glide-select__tag', 'box'),
      sel('highlight', 'Highlight', '.glide-select__pill', 'surface'),
      sel('check', 'Check', '.glide-select__check')
    ]
  },

  HoldButton: {
    props: {
      doneLabel: text('Done label', 'Deleted'),
      hint: text('Screen reader hint', 'Press and hold for {seconds} seconds to confirm', '{seconds} is replaced by the hold time.')
    },
    parts: [
      sel('button', 'Button', '.hold-button', 'box'),
      sel('label', 'Label', '.hold-button__label'),
      sel('icon', 'Icons', '.hold-button__icon'),
      sel('fill', 'Fill', '.hold-button__fill', 'surface')
    ]
  },

  JellyRadio: {
    props: {
      items: items(
        { label: F.text('Label'), value: F.text('Value (optional, defaults to the label)'), icon: F.icon(), disabled: F.bool('Disabled') },
        { title: 'label', label: 'Options', default: ['Off', 'Low', 'Medium', 'High', 'Max'].map(label => ({ label })) }
      ),
      defaultValue: text('Selected at first', undefined, 'Value (or label) of the option selected at first. Empty: the first one.'),
      ariaLabel: text('Accessible name', 'Options')
    },
    parts: [
      sel('chip', 'Options', '.jelly-radio__skin', 'box'),
      sel('label', 'Option labels', '.jelly-radio__label'),
      sel('icon', 'Option icons', '.jelly-radio__icon')
    ]
  },

  LatticeLoader: {
    props: {
      label: text('Working label', 'Thinking'),
      doneLabel: text('Done label', 'Done in', 'Followed by the time when the timer shows.'),
      errorLabel: text('Error label', 'Failed after', 'Followed by the time when the timer shows.')
    },
    parts: [
      sel('cells', 'Cells', '.lattice-loader__cell', 'surface'),
      sel('label', 'Label', '.lattice-loader__label'),
      sel('timer', 'Timer', '.lattice-loader__timer')
    ]
  },

  PaperCrumple: {
    props: { alt: text('Alt text', 'Crumplable image') }
  },

  PeekRating: {
    props: {
      labels: {
        kind: 'strings',
        label: 'Labels',
        description: 'One per star, shown in the tip on hover (e.g. Poor, Fair, Good, Great, Superb). Empty: the number.'
      },
      ariaLabel: text('Accessible name', 'Rating')
    },
    parts: [
      sel('star', 'Stars', '.peek-rating__glyph'),
      sel('tip', 'Tip', '.peek-rating__tip', 'box')
    ]
  },

  PromptBar: {
    props: {
      placeholder: text('Placeholder', 'Ask anything'),
      sources: items(
        { name: F.text('Name'), description: F.text('Description'), icon: F.icon(), attach: F.bool('Attach files') },
        {
          title: 'name',
          autoId: 'key',
          label: 'Sources (+ and @ menu)',
          default: [
            { name: 'Photos & files', description: 'Upload from this device', attach: true },
            { name: 'Web search', description: 'Live results' },
            { name: 'Sales data', description: 'Revenue and churn' },
            { name: 'Documents', description: 'Specs, notes, briefs' },
            { name: 'Mail', description: 'Read and draft mail' },
            { name: 'Calendar', description: 'Events and availability' }
          ]
        }
      ),
      commands: items(
        { name: F.text('Name'), description: F.text('Description') },
        {
          title: 'name',
          autoId: 'key',
          label: 'Commands (/ menu)',
          default: [
            { name: '/summarize', description: 'Digest the thread so far' },
            { name: '/compare', description: 'Two options side by side' },
            { name: '/draft', description: 'Write a first version' },
            { name: '/explain', description: 'A plain-language walkthrough' },
            { name: '/tasks', description: 'Turn this into a to-do list' }
          ]
        }
      ),
      models: items(
        { name: F.text('Name'), tag: F.text('Tag') },
        {
          title: 'name',
          autoId: 'key',
          label: 'Models',
          default: [
            { name: 'Nova 3', tag: 'Flagship' },
            { name: 'Nova Mini', tag: 'Fast' },
            { name: 'Nova 2', tag: 'Legacy' }
          ]
        }
      ),
      defaultModel: text('Model selected at first', undefined, 'Name of a model. Empty: the first one.'),
      efforts: { kind: 'strings', label: 'Effort levels', default: ['Low', 'Medium', 'High', 'Extra', 'Max'] },
      defaultEffort: text('Effort selected at first', undefined, 'One of the levels. Empty: the middle one.'),
      labels: texts(
        'Interface texts',
        {
          effort: 'Effort',
          effortHelp: 'Higher effort thinks longer before answering',
          faster: 'Faster',
          smarter: 'Smarter',
          noMatches: 'No matches for “{query}”',
          listening: 'Listening…',
          sources: 'Sources',
          commands: 'Commands',
          models: 'Models',
          prompt: 'Prompt',
          addSources: 'Add files and sources',
          chooseModel: 'Choose model',
          chooseEffort: 'Choose effort',
          dictate: 'Dictate',
          stopDictation: 'Stop dictation',
          send: 'Send',
          stop: 'Stop',
          remove: 'Remove'
        },
        {
          effort: 'Effort title',
          effortHelp: 'Effort help',
          faster: 'Effort low end',
          smarter: 'Effort high end',
          noMatches: 'No matches ({query} is replaced)',
          listening: 'Placeholder while listening',
          sources: 'Sources menu name',
          commands: 'Commands menu name',
          models: 'Models menu name',
          prompt: 'Prompt field name',
          addSources: '+ button name',
          chooseModel: 'Model button name',
          chooseEffort: 'Effort button name',
          dictate: 'Dictate button name',
          stopDictation: 'Stop dictation button name',
          send: 'Send button name',
          stop: 'Stop button name',
          remove: 'Remove attachment name'
        }
      )
    },
    parts: [
      sel('field', 'Field', '.prompt-bar__field', 'surface'),
      sel('input', 'Input', '.prompt-bar__input'),
      sel('tool', 'Icon buttons', '.prompt-bar__tool', 'button'),
      sel('pick', 'Model and effort buttons', '.prompt-bar__pick', 'box'),
      sel('send', 'Send button', '.prompt-bar__send', 'button'),
      sel('menu', 'Menu', '.prompt-bar__menu', 'surface'),
      sel('row', 'Menu rows', '.prompt-bar__row', 'box'),
      sel('rowName', 'Menu row names', '.prompt-bar__row-name'),
      sel('rowDescription', 'Menu row descriptions', '.prompt-bar__row-desc'),
      sel('rowTag', 'Model tags', '.prompt-bar__row-tag'),
      sel('effortTitle', 'Effort title', '.prompt-bar__effort-title, .prompt-bar__effort-level'),
      sel('effortEnds', 'Effort ends', '.prompt-bar__effort-ends'),
      sel('effortTrack', 'Effort track', '.prompt-bar__effort-track', 'surface'),
      sel('effortThumb', 'Effort thumb', '.prompt-bar__effort-thumb', 'surface'),
      sel('chip', 'Attachment chips', '.prompt-bar__chip', 'box')
    ]
  },

  PulseHeart: {
    props: {
      liked: false,
      defaultLiked: { kind: 'bool', label: 'Liked at first' },
      icon: { kind: 'select', label: 'Preset icon', options: ['heart', 'star', 'thumb'] },
      customIcon: icon('Custom icon', 'Replaces the preset icon (no draw animation).'),
      label: text('Accessible name', 'Like')
    },
    parts: [
      sel('pill', 'Pill', '.pulse-heart__pill', 'box'),
      sel('icon', 'Icon', '.pulse-heart__heart'),
      sel('count', 'Count', '.pulse-heart__count')
    ]
  },

  RefineFrame: {
    props: {
      labels: texts(
        'Status labels',
        { queued: 'Queued', generating: 'Generating', refining: 'Refining', complete: 'Ready', error: 'Failed' },
        { queued: 'Queued', generating: 'Generating', refining: 'Refining', complete: 'Complete', error: 'Error' }
      ),
      // The retry button needs an onRetry callback, which Bricks cannot set.
      retryLabel: false
    },
    parts: [
      sel('frame', 'Frame', '.refine-frame', 'surface'),
      sel('chip', 'Status chip', '.refine-frame__chip', 'box'),
      sel('label', 'Status label', '.refine-frame__label')
    ]
  },

  RubberSegment: {
    props: { 'aria-label': text('Accessible name', 'Segmented control') },
    parts: [
      sel('track', 'Track', '.rubber-segment', 'surface'),
      sel('item', 'Items', '.rubber-segment__item'),
      sel('thumb', 'Thumb', '.rubber-segment__thumb', 'surface')
    ]
  },

  ScrubField: {
    props: {
      label: text('Label', 'Radius'),
      suffix: text('Suffix', 'px', 'Unit shown after the value.')
    },
    parts: [
      sel('chip', 'Field', '.scrub-field', 'box'),
      sel('label', 'Label', '.scrub-field__handle'),
      sel('input', 'Value', '.scrub-field__input'),
      sel('suffix', 'Suffix', '.scrub-field__suffix'),
      sel('fill', 'Fill', '.scrub-field__fill', 'surface')
    ]
  },

  Shredder: {
    parts: [
      sel('row', 'Rows', '.rbb-shred-row', 'box'),
      sel('title', 'Titles', '.rbb-shred-row strong'),
      sel('text', 'Texts', '.rbb-shred-row span'),
      sel('image', 'Images', '.rbb-shred-row img', 'box'),
      sel('slit', 'Slit', '.shredder__slit', 'surface')
    ]
  },

  SlideCommit: {
    props: {
      label: text('Label', 'Slide to pay'),
      doneLabel: text('Done label', 'Paid'),
      errorLabel: text('Error label', 'Payment failed'),
      pendingLabel: text('Pending announcement', 'Working', 'Read by screen readers while the confirmation runs.')
    },
    parts: [
      sel('track', 'Track', '.slide-commit__track', 'surface'),
      sel('label', 'Label', '.slide-commit__text'),
      sel('handle', 'Handle', '.slide-commit__capsule', 'box'),
      sel('icon', 'Handle icon', '.slide-commit__arrow'),
      sel('done', 'Done label', '.slide-commit__done')
    ]
  },

  SlingButton: {
    props: {
      icon: icon('Icon', 'Shown when the label is empty. Empty: an arrow.'),
      ariaLabel: text('Accessible name', 'Send'),
      hint: text('Screen reader hint', 'Press Enter to send, or drag away and release.')
    },
    parts: [
      sel('pad', 'Button', '.sling-button__pad', 'button'),
      sel('face', 'Face', '.sling-button__face', 'surface'),
      sel('label', 'Label or icon', '.sling-button__icon')
    ]
  },

  SloshGauge: {
    props: {
      unit: text('Unit', undefined, 'Shown after the value.'),
      ariaLabel: text('Accessible name', 'Level')
    },
    parts: [
      sel('glass', 'Glass', '.slosh-gauge', 'surface'),
      sel('liquid', 'Liquid', '.slosh-gauge__liquid', 'surface'),
      sel('value', 'Value', '.slosh-gauge__value'),
      sel('ticks', 'Ticks', '.slosh-gauge__ticks')
    ]
  },

  SpringCheck: {
    props: {
      checked: false,
      defaultChecked: { kind: 'bool', label: 'Checked at first' },
      label: text('Label', 'Ship the build'),
      ariaLabel: text('Accessible name', undefined, 'Read by screen readers. Empty: the label.')
    },
    parts: [
      sel('box', 'Box', '.spring-check__box', 'button'),
      sel('tick', 'Tick', '.spring-check__tick'),
      sel('label', 'Label', '.spring-check__label'),
      sel('strike', 'Strike line', '.spring-check__rule', 'surface')
    ]
  },

  SquishSwitch: {
    props: {
      checked: false,
      defaultChecked: { kind: 'bool', label: 'On at first' },
      label: text('Label', ''),
      ariaLabel: text('Accessible name', undefined, 'Read by screen readers. Empty: the label.')
    },
    parts: [
      sel('track', 'Track', '.squish-switch__track', 'box'),
      sel('thumb', 'Thumb', '.squish-switch__thumb', 'surface'),
      sel('label', 'Label', '.squish-switch__label')
    ]
  },

  StatusMark: {
    props: {
      label: text('Label', undefined, 'Text next to the mark, struck through once done. Empty: the mark alone.'),
      statusLabels: texts(
        'Status words',
        { pending: 'Pending', running: 'In progress', done: 'Completed', failed: 'Failed', cancelled: 'Cancelled' },
        { pending: 'Pending', running: 'Running', done: 'Done', failed: 'Failed', cancelled: 'Cancelled' }
      )
    },
    parts: [
      sel('mark', 'Mark', '.status-mark__glyph', 'button'),
      sel('label', 'Label', '.status-mark__label'),
      sel('strike', 'Strike line', '.status-mark__strike', 'surface')
    ]
  },

  SwipeRow: {
    props: {
      open: false,
      actions: items(
        {
          actionId: { type: 'text', label: 'Action ID', path: 'id' },
          label: F.text('Label'),
          icon: F.icon(),
          color: F.color('Color'),
          dismiss: F.bool('Dismiss row')
        },
        {
          title: 'label',
          label: 'Actions',
          description: 'Revealed by swiping. The first one is the full-swipe action.',
          default: [{ actionId: 'delete', label: 'Delete' }]
        }
      ),
      label: text('Accessible name', 'List item')
    },
    parts: [
      sel('row', 'Row', '.swipe-row__surface', 'surface'),
      sel('action', 'Actions', '.swipe-row__action', 'box'),
      sel('actionLabel', 'Action labels', '.swipe-row__glyph'),
      sel('actionIcon', 'Action icons', '.swipe-row__icon')
    ]
  },

  SwipeToast: {
    action: 'onAction',
    props: {
      title: text('Title', 'File archived'),
      description: text('Description', '', 'Dimmer second line, e.g. "Moved to Archive". Empty hides it.'),
      actionLabel: text('Action label', '', 'A button, e.g. "Undo". Empty hides it. Its link is set under Link.'),
      closeLabel: text('Close button name', 'Close')
    },
    parts: [
      sel('card', 'Card', '.swipe-toast__card', 'surface'),
      sel('icon', 'Icon', '.swipe-toast__icon'),
      sel('title', 'Title', '.swipe-toast__title'),
      sel('description', 'Description', '.swipe-toast__desc'),
      sel('action', 'Action button', '.swipe-toast__action', 'box'),
      sel('close', 'Close button', '.swipe-toast__close', 'button'),
      sel('fuse', 'Fuse', '.swipe-toast__fuse', 'surface')
    ]
  },

  TearTicket: {
    props: {
      torn: false,
      defaultTorn: { kind: 'bool', label: 'Torn at first' },
      ariaLabel: text('Accessible name', 'Tear off the stub'),
      usedLabel: text('Torn announcement', 'Used', 'Read by screen readers once the stub is torn off.')
    },
    parts: [
      sel('ticket', 'Ticket', '.tear-ticket__paper:not(.tear-ticket__paper--stub)', 'surface'),
      sel('content', 'Ticket content', '.tear-ticket__content'),
      sel('stubPaper', 'Stub', '.tear-ticket__paper--stub', 'surface'),
      sel('stub', 'Stub content', '.tear-ticket__stub'),
      sel('image', 'Image', '.tear-ticket__image', 'surface')
    ]
  },

  ThoughtLine: {
    props: {
      label: text('Label', 'Thinking…'),
      doneLabel: text('Done label', '', 'Empty: "Thought for" followed by the time, or "Done thinking" without timer.')
    },
    parts: [
      sel('label', 'Label', '.thought-line__label'),
      sel('glyph', 'Glyph', '.thought-line__glyph'),
      sel('timer', 'Timer', '.thought-line__timer'),
      sel('step', 'Steps', '.thought-line__step-text'),
      sel('trace', 'Steps line', '.thought-line__trace', 'surface')
    ]
  },

  VoicePill: {
    props: {
      icon: icon('Icon', 'Replaces the microphone.'),
      cancelLabel: text('Cancel hint', 'Cancel', 'Shown while recording, when sliding cancels.'),
      ariaLabel: text('Accessible name', 'Dictate')
    },
    parts: [
      sel('pill', 'Pill', '.voice-pill__capsule', 'surface'),
      sel('icon', 'Icon', '.voice-pill__mic'),
      sel('time', 'Time', '.voice-pill__time'),
      sel('cancel', 'Cancel hint', '.voice-pill__cancel')
    ]
  },

  WakeSlider: {
    props: { ariaLabel: text('Accessible name', 'Value') },
    parts: [
      sel('bar', 'Bars', '.wake-slider__bar', 'surface'),
      sel('value', 'Value', '.wake-slider__value'),
      sel('handle', 'Handle', '.wake-slider__handle', 'surface')
    ]
  },

  WarmTooltip: {
    props: {
      content: { kind: 'textarea', label: 'Tooltip text', default: 'Tooltip content' },
      shortcut: text('Keyboard shortcut', undefined, 'Shown as a key after the text, e.g. ⌘K.')
    },
    parts: [
      sel('tooltip', 'Tooltip', '.warm-tooltip__box', 'surface'),
      sel('text', 'Text', '.warm-tooltip__text'),
      sel('shortcut', 'Shortcut', '.warm-tooltip__kbd', 'box')
    ]
  },

  /* ───────────────────────── Backgrounds ───────────────────────── */
  GridMotion: {
    props: {
      items: items(
        { image: F.image(), text: F.text('…or text (alt text of the image)') },
        { label: 'Tiles', description: 'Images or words scrolling in rows. Empty: plain tiles.' }
      )
    },
    parts: [
      sel('tile', 'Tiles', '.grid-motion__tile', 'surface'),
      sel('text', 'Tile text', '.grid-motion__text')
    ]
  },
  GridScan: {
    props: {
      statusLabels: texts(
        'Webcam status texts',
        { loading: 'Loading face tracking', searching: 'Looking for a face', tracking: 'Tracking', blocked: 'Camera unavailable' },
        { loading: 'Loading', searching: 'Searching', tracking: 'Tracking', blocked: 'Blocked' }
      )
    },
    parts: [sel('status', 'Webcam status', '.grid-scan-status', 'box')]
  }
};
