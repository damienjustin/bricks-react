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
				'meta' => [
					'label' => 'Meta',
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
						'url' => 'https://picsum.photos/seed/rbb130/800/800',
						'external' => true,
					],
					'title' => 'Orbit',
					'meta' => 'No. 1',
				],
				[
					'id' => 'rbb1',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb131/800/800',
						'external' => true,
					],
					'title' => 'Vessel',
					'meta' => 'No. 2',
				],
				[
					'id' => 'rbb2',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb132/800/800',
						'external' => true,
					],
					'title' => 'Spectrum',
					'meta' => 'No. 3',
				],
				[
					'id' => 'rbb3',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb133/800/800',
						'external' => true,
					],
					'title' => 'Garden',
					'meta' => 'No. 4',
				],
				[
					'id' => 'rbb4',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb134/800/800',
						'external' => true,
					],
					'title' => 'Mirage',
					'meta' => 'No. 5',
				],
				[
					'id' => 'rbb5',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb135/800/800',
						'external' => true,
					],
					'title' => 'Current',
					'meta' => 'No. 6',
				],
				[
					'id' => 'rbb6',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb136/800/800',
						'external' => true,
					],
					'title' => 'Vapor',
					'meta' => 'No. 7',
				],
				[
					'id' => 'rbb7',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb137/800/800',
						'external' => true,
					],
					'title' => 'Canopy',
					'meta' => 'No. 8',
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
		'arc' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Arc',
			'description' => 'Ring radius, in stage widths. Larger flattens the arc.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 1.05,
		],
		'cardSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Card size',
			'description' => 'Card long edge, as a fraction of the stage width.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.18,
		],
		'cardRatio' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Card ratio',
			'description' => 'Card long edge / short edge. Art is cover-fitted into it.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.56,
		],
		'fuse' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Fuse',
			'description' => 'Fusion radius between neighbours, in card long-edges.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.09,
		],
		'threads' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Threads',
			'description' => 'String threads between cards as they pull apart.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'glass' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Glass',
			'description' => 'Optical band that bends the image at the upper and lower borders.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'counter' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Position number',
			'description' => 'The number above the title.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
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
				'meta' => [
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
						'url' => 'https://picsum.photos/seed/rbb130/800/800',
						'external' => true,
					],
					'title' => 'Orbit',
					'meta' => 'No. 1',
				],
				[
					'id' => 'rbb1',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb131/800/800',
						'external' => true,
					],
					'title' => 'Vessel',
					'meta' => 'No. 2',
				],
				[
					'id' => 'rbb2',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb132/800/800',
						'external' => true,
					],
					'title' => 'Spectrum',
					'meta' => 'No. 3',
				],
				[
					'id' => 'rbb3',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb133/800/800',
						'external' => true,
					],
					'title' => 'Garden',
					'meta' => 'No. 4',
				],
				[
					'id' => 'rbb4',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb134/800/800',
						'external' => true,
					],
					'title' => 'Mirage',
					'meta' => 'No. 5',
				],
				[
					'id' => 'rbb5',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb135/800/800',
						'external' => true,
					],
					'title' => 'Current',
					'meta' => 'No. 6',
				],
				[
					'id' => 'rbb6',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb136/800/800',
						'external' => true,
					],
					'title' => 'Vapor',
					'meta' => 'No. 7',
				],
				[
					'id' => 'rbb7',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb137/800/800',
						'external' => true,
					],
					'title' => 'Canopy',
					'meta' => 'No. 8',
				],
			],
		],
		'brand' => [
			'kind' => 'text',
		],
		'arc' => [
			'kind' => 'number',
		],
		'cardSize' => [
			'kind' => 'number',
		],
		'cardRatio' => [
			'kind' => 'number',
		],
		'fuse' => [
			'kind' => 'number',
		],
		'threads' => [
			'kind' => 'bool',
		],
		'glass' => [
			'kind' => 'bool',
		],
		'counter' => [
			'kind' => 'bool',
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
			'key' => 'index',
			'label' => 'Index',
			'type' => 'text',
		],
		[
			'key' => 'title',
			'label' => 'Title',
			'type' => 'text',
		],
		[
			'key' => 'meta',
			'label' => 'Meta',
			'type' => 'text',
		],
	],
];
