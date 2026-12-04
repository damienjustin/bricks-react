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
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'items' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Items',
			'description' => 'The title of the centred panel links to its Link.',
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
				'caption' => [
					'label' => 'Caption',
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
						'url' => 'https://picsum.photos/seed/rbb110/800/800',
						'external' => true,
					],
					'title' => 'Morning light',
					'caption' => 'Drag or click to explore',
				],
				[
					'id' => 'rbb1',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb111/800/800',
						'external' => true,
					],
					'title' => 'Salt flats',
					'caption' => 'Drag or click to explore',
				],
				[
					'id' => 'rbb2',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb112/800/800',
						'external' => true,
					],
					'title' => 'Night drive',
					'caption' => 'Drag or click to explore',
				],
				[
					'id' => 'rbb3',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb113/800/800',
						'external' => true,
					],
					'title' => 'Glasshouse',
					'caption' => 'Drag or click to explore',
				],
				[
					'id' => 'rbb4',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb114/800/800',
						'external' => true,
					],
					'title' => 'Low tide',
					'caption' => 'Drag or click to explore',
				],
				[
					'id' => 'rbb5',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb115/800/800',
						'external' => true,
					],
					'title' => 'Old town',
					'caption' => 'Drag or click to explore',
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
		'panelHeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Panel height',
			'description' => 'Panel height, as a fraction of the stage.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.58,
		],
		'gap' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Gap',
			'description' => 'Space between panels, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 14,
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Panel corner radius, in px.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 8,
		],
		'tint' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Tint',
			'description' => 'The lens ring and aura colour.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#009dff',
			],
		],
		'focusable' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Focusable',
			'description' => 'Click a panel to centre and enlarge it.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'closeLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Close label',
			'description' => 'Label on the focused panel\'s dismiss control.',
			'type' => 'text',
			'default' => 'Close',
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
				'caption' => [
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
						'url' => 'https://picsum.photos/seed/rbb110/800/800',
						'external' => true,
					],
					'title' => 'Morning light',
					'caption' => 'Drag or click to explore',
				],
				[
					'id' => 'rbb1',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb111/800/800',
						'external' => true,
					],
					'title' => 'Salt flats',
					'caption' => 'Drag or click to explore',
				],
				[
					'id' => 'rbb2',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb112/800/800',
						'external' => true,
					],
					'title' => 'Night drive',
					'caption' => 'Drag or click to explore',
				],
				[
					'id' => 'rbb3',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb113/800/800',
						'external' => true,
					],
					'title' => 'Glasshouse',
					'caption' => 'Drag or click to explore',
				],
				[
					'id' => 'rbb4',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb114/800/800',
						'external' => true,
					],
					'title' => 'Low tide',
					'caption' => 'Drag or click to explore',
				],
				[
					'id' => 'rbb5',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb115/800/800',
						'external' => true,
					],
					'title' => 'Old town',
					'caption' => 'Drag or click to explore',
				],
			],
		],
		'brand' => [
			'kind' => 'text',
		],
		'panelHeight' => [
			'kind' => 'number',
		],
		'gap' => [
			'kind' => 'number',
		],
		'radius' => [
			'kind' => 'number',
		],
		'tint' => [
			'kind' => 'color',
		],
		'focusable' => [
			'kind' => 'bool',
		],
		'closeLabel' => [
			'kind' => 'text',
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
		'border',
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
			'key' => 'caption',
			'label' => 'Caption',
			'type' => 'text',
		],
		[
			'key' => 'counter',
			'label' => 'Counter',
			'type' => 'text',
		],
		[
			'key' => 'closeButton',
			'label' => 'Close button',
			'type' => 'button',
		],
		[
			'key' => 'counterTotal',
			'label' => 'Counter total',
			'type' => 'text',
			'selector' => '[data-rbb-part=counter] > span',
		],
	],
];
