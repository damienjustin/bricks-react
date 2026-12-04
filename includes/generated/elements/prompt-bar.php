<?php
/**
 * GENERATED FILE — do not edit by hand.
 * Source: manifest/components.json + manifest/overrides.mjs (run `npm run generate`).
 *
 * @package BricksReactBits
 */

defined( 'ABSPATH' ) || exit;

return [
	'groups' => [
		'rbbContent' => 'Content',
		'rbbAppearance' => 'Appearance',
		'rbbAnimation' => 'Animation',
		'rbbInteraction' => 'Interaction',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'placeholder' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Placeholder',
			'description' => 'Shown while the field is empty.',
			'type' => 'text',
			'default' => 'Ask anything',
		],
		'sources' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Sources (+ and @ menu)',
			'description' => 'Rows of the @ menu and the plus button: key, name, description, icon (a Hugeicons icon or any node), and attach: true for the row that adds files.',
			'type' => 'repeater',
			'titleProperty' => 'name',
			'fields' => [
				'name' => [
					'label' => 'Name',
					'type' => 'text',
				],
				'description' => [
					'label' => 'Description',
					'type' => 'text',
				],
				'icon' => [
					'label' => 'Icon',
					'type' => 'icon',
				],
				'attach' => [
					'label' => 'Attach files',
					'type' => 'checkbox',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'name' => 'Photos & files',
					'description' => 'Upload from this device',
					'attach' => true,
				],
				[
					'id' => 'rbb1',
					'name' => 'Web search',
					'description' => 'Live results',
				],
				[
					'id' => 'rbb2',
					'name' => 'Sales data',
					'description' => 'Revenue and churn',
				],
				[
					'id' => 'rbb3',
					'name' => 'Documents',
					'description' => 'Specs, notes, briefs',
				],
				[
					'id' => 'rbb4',
					'name' => 'Mail',
					'description' => 'Read and draft mail',
				],
				[
					'id' => 'rbb5',
					'name' => 'Calendar',
					'description' => 'Events and availability',
				],
			],
		],
		'commands' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Commands (/ menu)',
			'description' => 'Rows of the / menu: key, name (with the slash), description.',
			'type' => 'repeater',
			'titleProperty' => 'name',
			'fields' => [
				'name' => [
					'label' => 'Name',
					'type' => 'text',
				],
				'description' => [
					'label' => 'Description',
					'type' => 'text',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'name' => '/summarize',
					'description' => 'Digest the thread so far',
				],
				[
					'id' => 'rbb1',
					'name' => '/compare',
					'description' => 'Two options side by side',
				],
				[
					'id' => 'rbb2',
					'name' => '/draft',
					'description' => 'Write a first version',
				],
				[
					'id' => 'rbb3',
					'name' => '/explain',
					'description' => 'A plain-language walkthrough',
				],
				[
					'id' => 'rbb4',
					'name' => '/tasks',
					'description' => 'Turn this into a to-do list',
				],
			],
		],
		'models' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Models',
			'description' => 'Rows of the model picker: key, name, tag. An empty list hides the picker.',
			'type' => 'repeater',
			'titleProperty' => 'name',
			'fields' => [
				'name' => [
					'label' => 'Name',
					'type' => 'text',
				],
				'tag' => [
					'label' => 'Tag',
					'type' => 'text',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'name' => 'Nova 3',
					'tag' => 'Flagship',
				],
				[
					'id' => 'rbb1',
					'name' => 'Nova Mini',
					'tag' => 'Fast',
				],
				[
					'id' => 'rbb2',
					'name' => 'Nova 2',
					'tag' => 'Legacy',
				],
			],
		],
		'efforts' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Effort levels',
			'description' => 'Steps of the effort slider, low to high. The last step turns the field to the spark colour with drifting sparks. An empty list hides the control.',
			'type' => 'repeater',
			'titleProperty' => 'text',
			'fields' => [
				'text' => [
					'label' => 'Text',
					'type' => 'text',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'text' => 'Low',
				],
				[
					'id' => 'rbb1',
					'text' => 'Medium',
				],
				[
					'id' => 'rbb2',
					'text' => 'High',
				],
				[
					'id' => 'rbb3',
					'text' => 'Extra',
				],
				[
					'id' => 'rbb4',
					'text' => 'Max',
				],
			],
		],
		'defaultEffort' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Effort selected at first',
			'description' => 'One of the levels. Empty: the middle one.',
			'type' => 'text',
		],
		'defaultModel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Model selected at first',
			'description' => 'Name of a model. Empty: the first one.',
			'type' => 'text',
		],
		'busy' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Busy',
			'description' => 'A response is in flight. The send tile stays ink and its arrow morphs into a stop square.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'background' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background',
			'description' => 'The field surface, and the glyph on an armed tile.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#27272a',
			],
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'The ink: text, icons, and the armed tile.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5f5f5',
			],
		],
		'menuBackground' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Menu background',
			'description' => 'The surface of the menus and the effort popover.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#323236',
			],
		],
		'sparkColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Spark color',
			'description' => 'The wash, the sparks and the slider at the top effort.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#b39dff',
			],
		],
		'sparkBoost' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Spark boost',
			'description' => 'How strongly typing drives the sparks at the top effort: they rise faster, grow and glow brighter with typing speed, and flash on each keystroke. No sparks are added. 0 keeps them calm.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'width' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Width',
			'description' => 'Field width in px, capped at the parent.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 400,
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Field corner radius in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 16,
		],
		'maxRows' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Max rows',
			'description' => 'Rows the field grows to before it scrolls.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 5,
		],
		'morphDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Morph duration',
			'description' => 'Arrow to square and back, in ms.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 240,
		],
		'squash' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Squash',
			'description' => 'Mid-morph pinch. The glyph narrows by this and grows taller to keep its area.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.12,
		],
		'tilt' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Tilt',
			'description' => 'Mid-morph lean in degrees, mirrored on the way back.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 8,
		],
		'pressScale' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Press scale',
			'description' => 'Scale of the send tile while a pointer is down.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.96,
		],
		'labels__effort' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Effort title',
			'type' => 'text',
			'default' => 'Effort',
			'inline' => true,
		],
		'labels__effortHelp' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Effort help',
			'type' => 'text',
			'default' => 'Higher effort thinks longer before answering',
			'inline' => true,
		],
		'labels__faster' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Effort low end',
			'type' => 'text',
			'default' => 'Faster',
			'inline' => true,
		],
		'labels__smarter' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Effort high end',
			'type' => 'text',
			'default' => 'Smarter',
			'inline' => true,
		],
		'labels__noMatches' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'No matches ({query} is replaced)',
			'type' => 'text',
			'default' => 'No matches for “{query}”',
			'inline' => true,
		],
		'labels__listening' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Placeholder while listening',
			'type' => 'text',
			'default' => 'Listening…',
			'inline' => true,
		],
		'labels__sources' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Sources menu name',
			'type' => 'text',
			'default' => 'Sources',
			'inline' => true,
		],
		'labels__commands' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Commands menu name',
			'type' => 'text',
			'default' => 'Commands',
			'inline' => true,
		],
		'labels__models' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Models menu name',
			'type' => 'text',
			'default' => 'Models',
			'inline' => true,
		],
		'labels__prompt' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Prompt field name',
			'type' => 'text',
			'default' => 'Prompt',
			'inline' => true,
		],
		'labels__addSources' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => '+ button name',
			'type' => 'text',
			'default' => 'Add files and sources',
			'inline' => true,
		],
		'labels__chooseModel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Model button name',
			'type' => 'text',
			'default' => 'Choose model',
			'inline' => true,
		],
		'labels__chooseEffort' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Effort button name',
			'type' => 'text',
			'default' => 'Choose effort',
			'inline' => true,
		],
		'labels__dictate' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Dictate button name',
			'type' => 'text',
			'default' => 'Dictate',
			'inline' => true,
		],
		'labels__stopDictation' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Stop dictation button name',
			'type' => 'text',
			'default' => 'Stop dictation',
			'inline' => true,
		],
		'labels__send' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Send button name',
			'type' => 'text',
			'default' => 'Send',
			'inline' => true,
		],
		'labels__stop' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Stop button name',
			'type' => 'text',
			'default' => 'Stop',
			'inline' => true,
		],
		'labels__remove' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Remove attachment name',
			'type' => 'text',
			'default' => 'Remove',
			'inline' => true,
		],
	],
	'props' => [
		'placeholder' => [
			'kind' => 'text',
		],
		'sources' => [
			'kind' => 'items',
			'fields' => [
				'name' => [
					'type' => 'text',
				],
				'description' => [
					'type' => 'text',
				],
				'icon' => [
					'type' => 'icon',
				],
				'attach' => [
					'type' => 'checkbox',
				],
			],
			'autoId' => 'key',
			'demo' => [
				[
					'id' => 'rbb0',
					'name' => 'Photos & files',
					'description' => 'Upload from this device',
					'attach' => true,
				],
				[
					'id' => 'rbb1',
					'name' => 'Web search',
					'description' => 'Live results',
				],
				[
					'id' => 'rbb2',
					'name' => 'Sales data',
					'description' => 'Revenue and churn',
				],
				[
					'id' => 'rbb3',
					'name' => 'Documents',
					'description' => 'Specs, notes, briefs',
				],
				[
					'id' => 'rbb4',
					'name' => 'Mail',
					'description' => 'Read and draft mail',
				],
				[
					'id' => 'rbb5',
					'name' => 'Calendar',
					'description' => 'Events and availability',
				],
			],
		],
		'commands' => [
			'kind' => 'items',
			'fields' => [
				'name' => [
					'type' => 'text',
				],
				'description' => [
					'type' => 'text',
				],
			],
			'autoId' => 'key',
			'demo' => [
				[
					'id' => 'rbb0',
					'name' => '/summarize',
					'description' => 'Digest the thread so far',
				],
				[
					'id' => 'rbb1',
					'name' => '/compare',
					'description' => 'Two options side by side',
				],
				[
					'id' => 'rbb2',
					'name' => '/draft',
					'description' => 'Write a first version',
				],
				[
					'id' => 'rbb3',
					'name' => '/explain',
					'description' => 'A plain-language walkthrough',
				],
				[
					'id' => 'rbb4',
					'name' => '/tasks',
					'description' => 'Turn this into a to-do list',
				],
			],
		],
		'models' => [
			'kind' => 'items',
			'fields' => [
				'name' => [
					'type' => 'text',
				],
				'tag' => [
					'type' => 'text',
				],
			],
			'autoId' => 'key',
			'demo' => [
				[
					'id' => 'rbb0',
					'name' => 'Nova 3',
					'tag' => 'Flagship',
				],
				[
					'id' => 'rbb1',
					'name' => 'Nova Mini',
					'tag' => 'Fast',
				],
				[
					'id' => 'rbb2',
					'name' => 'Nova 2',
					'tag' => 'Legacy',
				],
			],
		],
		'efforts' => [
			'kind' => 'strings',
		],
		'defaultEffort' => [
			'kind' => 'text',
		],
		'defaultModel' => [
			'kind' => 'text',
		],
		'busy' => [
			'kind' => 'bool',
		],
		'background' => [
			'kind' => 'color',
		],
		'color' => [
			'kind' => 'color',
		],
		'menuBackground' => [
			'kind' => 'color',
		],
		'sparkColor' => [
			'kind' => 'color',
		],
		'sparkBoost' => [
			'kind' => 'number',
		],
		'width' => [
			'kind' => 'number',
		],
		'radius' => [
			'kind' => 'number',
		],
		'maxRows' => [
			'kind' => 'number',
		],
		'morphDuration' => [
			'kind' => 'number',
		],
		'squash' => [
			'kind' => 'number',
		],
		'tilt' => [
			'kind' => 'number',
		],
		'pressScale' => [
			'kind' => 'number',
		],
		'labels' => [
			'kind' => 'struct',
			'fields' => [
				'effort' => 'text',
				'effortHelp' => 'text',
				'faster' => 'text',
				'smarter' => 'text',
				'noMatches' => 'text',
				'listening' => 'text',
				'sources' => 'text',
				'commands' => 'text',
				'models' => 'text',
				'prompt' => 'text',
				'addSources' => 'text',
				'chooseModel' => 'text',
				'chooseEffort' => 'text',
				'dictate' => 'text',
				'stopDictation' => 'text',
				'send' => 'text',
				'stop' => 'text',
				'remove' => 'text',
			],
		],
	],
	'parts' => [
		[
			'key' => 'field',
			'label' => 'Field',
			'type' => 'surface',
			'selector' => '.prompt-bar__field',
		],
		[
			'key' => 'input',
			'label' => 'Input',
			'type' => 'text',
			'selector' => '.prompt-bar__input',
		],
		[
			'key' => 'tool',
			'label' => 'Icon buttons',
			'type' => 'button',
			'selector' => '.prompt-bar__tool',
		],
		[
			'key' => 'pick',
			'label' => 'Model and effort buttons',
			'type' => 'box',
			'selector' => '.prompt-bar__pick',
		],
		[
			'key' => 'send',
			'label' => 'Send button',
			'type' => 'button',
			'selector' => '.prompt-bar__send',
		],
		[
			'key' => 'menu',
			'label' => 'Menu',
			'type' => 'surface',
			'selector' => '.prompt-bar__menu',
		],
		[
			'key' => 'row',
			'label' => 'Menu rows',
			'type' => 'box',
			'selector' => '.prompt-bar__row',
		],
		[
			'key' => 'rowName',
			'label' => 'Menu row names',
			'type' => 'text',
			'selector' => '.prompt-bar__row-name',
		],
		[
			'key' => 'rowDescription',
			'label' => 'Menu row descriptions',
			'type' => 'text',
			'selector' => '.prompt-bar__row-desc',
		],
		[
			'key' => 'rowTag',
			'label' => 'Model tags',
			'type' => 'text',
			'selector' => '.prompt-bar__row-tag',
		],
		[
			'key' => 'effortTitle',
			'label' => 'Effort title',
			'type' => 'text',
			'selector' => '.prompt-bar__effort-title, .prompt-bar__effort-level',
		],
		[
			'key' => 'effortEnds',
			'label' => 'Effort ends',
			'type' => 'text',
			'selector' => '.prompt-bar__effort-ends',
		],
		[
			'key' => 'effortTrack',
			'label' => 'Effort track',
			'type' => 'surface',
			'selector' => '.prompt-bar__effort-track',
		],
		[
			'key' => 'effortThumb',
			'label' => 'Effort thumb',
			'type' => 'surface',
			'selector' => '.prompt-bar__effort-thumb',
		],
		[
			'key' => 'chip',
			'label' => 'Attachment chips',
			'type' => 'box',
			'selector' => '.prompt-bar__chip',
		],
	],
];
