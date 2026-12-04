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
			'label' => 'Sources',
			'description' => 'Rows of the @ menu and the plus button: key, name, description, icon (a Hugeicons icon or any node), and attach: true for the row that adds files.',
			'type' => 'repeater',
			'titleProperty' => 'name',
			'fields' => [
				'key' => [
					'label' => 'Key',
					'type' => 'text',
				],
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
					'label' => 'Attach',
					'type' => 'checkbox',
				],
			],
		],
		'commands' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Commands',
			'description' => 'Rows of the / menu: key, name (with the slash), description.',
			'type' => 'repeater',
			'titleProperty' => 'name',
			'fields' => [
				'key' => [
					'label' => 'Key',
					'type' => 'text',
				],
				'name' => [
					'label' => 'Name',
					'type' => 'text',
				],
				'description' => [
					'label' => 'Description',
					'type' => 'text',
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
				'key' => [
					'label' => 'Key',
					'type' => 'text',
				],
				'name' => [
					'label' => 'Name',
					'type' => 'text',
				],
				'tag' => [
					'label' => 'Tag',
					'type' => 'text',
				],
			],
		],
		'efforts' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Efforts',
			'description' => 'Steps of the effort slider, low to high. The last step turns the field to the spark colour with drifting sparks. An empty list hides the control.',
			'type' => 'repeater',
			'titleProperty' => 'text',
			'fields' => [
				'text' => [
					'label' => 'Text',
					'type' => 'text',
				],
			],
		],
		'defaultEffort' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Default effort',
			'description' => 'The step selected at first. Empty picks the middle.',
			'type' => 'text',
		],
		'defaultModel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Default model',
			'description' => 'Key of the model selected at first. Empty picks the first.',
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
	],
	'props' => [
		'placeholder' => [
			'kind' => 'text',
		],
		'sources' => [
			'kind' => 'items',
			'fields' => [
				'key' => [
					'type' => 'text',
				],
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
		],
		'commands' => [
			'kind' => 'items',
			'fields' => [
				'key' => [
					'type' => 'text',
				],
				'name' => [
					'type' => 'text',
				],
				'description' => [
					'type' => 'text',
				],
			],
		],
		'models' => [
			'kind' => 'items',
			'fields' => [
				'key' => [
					'type' => 'text',
				],
				'name' => [
					'type' => 'text',
				],
				'tag' => [
					'type' => 'text',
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
	],
];
