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
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'items' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Items',
			'description' => 'The title of the card in front links to its Link.',
			'type' => 'repeater',
			'titleProperty' => 'title',
			'fields' => [
				'image' => [
					'label' => 'Image',
					'type' => 'image',
				],
				'title' => [
					'label' => 'Title',
					'type' => 'text',
				],
				'href' => [
					'label' => 'Link',
					'type' => 'link',
				],
				'newTab' => [
					'label' => 'Open link in new tab',
					'type' => 'checkbox',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb100/800/800',
						'external' => true,
					],
					'title' => 'Field',
				],
				[
					'id' => 'rbb1',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb101/800/800',
						'external' => true,
					],
					'title' => 'Signal',
				],
				[
					'id' => 'rbb2',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb102/800/800',
						'external' => true,
					],
					'title' => 'Drift',
				],
				[
					'id' => 'rbb3',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb103/800/800',
						'external' => true,
					],
					'title' => 'Bloom',
				],
				[
					'id' => 'rbb4',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb104/800/800',
						'external' => true,
					],
					'title' => 'Tide',
				],
				[
					'id' => 'rbb5',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb105/800/800',
						'external' => true,
					],
					'title' => 'Ember',
				],
				[
					'id' => 'rbb6',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb106/800/800',
						'external' => true,
					],
					'title' => 'Halo',
				],
				[
					'id' => 'rbb7',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb107/800/800',
						'external' => true,
					],
					'title' => 'North',
				],
			],
		],
		'brand' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Brand',
			'description' => 'Wordmark in the top-left. Omit to drop it.',
			'type' => 'text',
			'default' => 'crafterui',
		],
		'accent' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Accent',
			'description' => 'The lit tone the grain resolves to. Defaults to the theme\'s foreground.',
			'type' => 'text',
		],
		'cell' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Cell',
			'description' => 'Grain lattice pitch, measured in device pixels. Larger prints coarser.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 7.5,
		],
		'focusBand' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Focus band',
			'description' => 'How much of the frame\'s height stays sharp before the dissolve starts, 0-1.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.28,
		],
		'twist' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Twist',
			'description' => 'Turn of the helix between one card and the next, in radians.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.8,
		],
		'rise' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Rise',
			'description' => 'Rise of the helix between one card and the next, in card heights.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.79,
		],
		'cardRatio' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Card ratio',
			'description' => 'Card width / height. Art is cover-fitted into it, so match your own.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.56,
		],
		'entry' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Entry',
			'description' => 'Play the arrival - cards materialize out of the grain.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'counter' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Counter',
			'description' => 'Position and total, bottom right.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'counterSeparator' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Counter separator',
			'description' => 'Default: “/”.',
			'type' => 'text',
		],
		'label' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Accessible name',
			'description' => 'Read by screen readers. Default: the brand, else “Gallery”.',
			'type' => 'text',
		],
	],
	'props' => [
		'items' => [
			'kind' => 'items',
			'fields' => [
				'image' => [
					'type' => 'image',
				],
				'title' => [
					'type' => 'text',
				],
				'href' => [
					'type' => 'link',
				],
				'newTab' => [
					'type' => 'checkbox',
				],
			],
			'demo' => [
				[
					'id' => 'rbb0',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb100/800/800',
						'external' => true,
					],
					'title' => 'Field',
				],
				[
					'id' => 'rbb1',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb101/800/800',
						'external' => true,
					],
					'title' => 'Signal',
				],
				[
					'id' => 'rbb2',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb102/800/800',
						'external' => true,
					],
					'title' => 'Drift',
				],
				[
					'id' => 'rbb3',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb103/800/800',
						'external' => true,
					],
					'title' => 'Bloom',
				],
				[
					'id' => 'rbb4',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb104/800/800',
						'external' => true,
					],
					'title' => 'Tide',
				],
				[
					'id' => 'rbb5',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb105/800/800',
						'external' => true,
					],
					'title' => 'Ember',
				],
				[
					'id' => 'rbb6',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb106/800/800',
						'external' => true,
					],
					'title' => 'Halo',
				],
				[
					'id' => 'rbb7',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb107/800/800',
						'external' => true,
					],
					'title' => 'North',
				],
			],
		],
		'brand' => [
			'kind' => 'text',
		],
		'accent' => [
			'kind' => 'text',
		],
		'cell' => [
			'kind' => 'number',
		],
		'focusBand' => [
			'kind' => 'number',
		],
		'twist' => [
			'kind' => 'number',
		],
		'rise' => [
			'kind' => 'number',
		],
		'cardRatio' => [
			'kind' => 'number',
		],
		'entry' => [
			'kind' => 'bool',
		],
		'counter' => [
			'kind' => 'bool',
		],
		'counterSeparator' => [
			'kind' => 'text',
		],
		'label' => [
			'kind' => 'text',
		],
	],
	'palette' => [
		'background',
		'foreground',
		'muted-foreground',
		'muted',
	],
	'parts' => [
		[
			'key' => 'brand',
			'label' => 'Brand',
			'type' => 'text',
		],
		[
			'key' => 'title',
			'label' => 'Title',
			'type' => 'text',
		],
		[
			'key' => 'counter',
			'label' => 'Counter',
			'type' => 'text',
		],
		[
			'key' => 'counterTotal',
			'label' => 'Counter total',
			'type' => 'text',
			'selector' => '[data-rbb-part=counter] > span',
		],
	],
];
