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
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'items' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Items',
			'description' => 'A row with a link is a link.',
			'type' => 'repeater',
			'titleProperty' => 'title',
			'fields' => [
				'title' => [
					'label' => 'Title',
					'type' => 'text',
				],
				'subtitle' => [
					'label' => 'Subtitle',
					'type' => 'text',
				],
				'meta' => [
					'label' => 'Meta',
					'type' => 'text',
				],
				'image' => [
					'label' => 'Image',
					'type' => 'image',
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
					'title' => 'Northern Lights',
					'subtitle' => 'Aurora Field',
					'meta' => '3:42',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb150/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb1',
					'title' => 'Glass Cities',
					'subtitle' => 'Paper Planes',
					'meta' => '4:05',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb151/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb2',
					'title' => 'Low Tide',
					'subtitle' => 'Coastline',
					'meta' => '2:58',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb152/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb3',
					'title' => 'Slow Motion',
					'subtitle' => 'Neon Garden',
					'meta' => '3:21',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb153/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb4',
					'title' => 'Afterglow',
					'subtitle' => 'Night Drive',
					'meta' => '4:47',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb154/800/800',
						'external' => true,
					],
				],
			],
		],
		'mode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Mode',
			'description' => '`super` keeps the active row in sync while scrolling under a still cursor; `native` uses the browser\'s `:hover` (only updates when the pointer moves).',
			'type' => 'select',
			'options' => [
				'super' => 'Super',
				'native' => 'Native',
			],
			'inline' => true,
			'default' => 'super',
		],
		'autoplay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Autoplay',
			'description' => 'Auto-scroll the list and walk the active row down it (great for previews and showcasing the effect without a pointer). Pauses while hovered.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'Auto-scroll speed in pixels per frame when `autoplay` is on.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.3,
		],
		'artworkSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Artwork size',
			'description' => 'Edge length of the revealed artwork in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 112,
		],
		'numbers' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Row numbers',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'numberDigits' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Number digits',
			'description' => 'Zero-padded: 3 gives 001.',
			'type' => 'number',
			'step' => 1,
			'min' => 1,
			'max' => 6,
			'inline' => true,
			'default' => 3,
		],
		'emptyMeta' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Empty meta',
			'description' => 'Shown in rows without meta.',
			'type' => 'text',
			'default' => '—',
		],
	],
	'props' => [
		'items' => [
			'kind' => 'items',
			'fields' => [
				'title' => [
					'type' => 'text',
				],
				'subtitle' => [
					'type' => 'text',
				],
				'meta' => [
					'type' => 'text',
				],
				'image' => [
					'type' => 'image',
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
					'title' => 'Northern Lights',
					'subtitle' => 'Aurora Field',
					'meta' => '3:42',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb150/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb1',
					'title' => 'Glass Cities',
					'subtitle' => 'Paper Planes',
					'meta' => '4:05',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb151/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb2',
					'title' => 'Low Tide',
					'subtitle' => 'Coastline',
					'meta' => '2:58',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb152/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb3',
					'title' => 'Slow Motion',
					'subtitle' => 'Neon Garden',
					'meta' => '3:21',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb153/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb4',
					'title' => 'Afterglow',
					'subtitle' => 'Night Drive',
					'meta' => '4:47',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb154/800/800',
						'external' => true,
					],
				],
			],
		],
		'mode' => [
			'kind' => 'select',
		],
		'autoplay' => [
			'kind' => 'bool',
		],
		'speed' => [
			'kind' => 'number',
		],
		'artworkSize' => [
			'kind' => 'number',
		],
		'numbers' => [
			'kind' => 'bool',
		],
		'numberDigits' => [
			'kind' => 'number',
		],
		'emptyMeta' => [
			'kind' => 'text',
		],
	],
	'palette' => [
		'background',
		'foreground',
	],
	'parts' => [
		[
			'key' => 'list',
			'label' => 'List',
			'type' => 'text',
		],
		[
			'key' => 'number',
			'label' => 'Number',
			'type' => 'text',
		],
		[
			'key' => 'title',
			'label' => 'Title',
			'type' => 'text',
		],
		[
			'key' => 'subtitle',
			'label' => 'Subtitle',
			'type' => 'text',
		],
		[
			'key' => 'meta',
			'label' => 'Meta',
			'type' => 'text',
		],
		[
			'key' => 'row',
			'label' => 'Row',
			'type' => 'surface',
		],
		[
			'key' => 'artwork',
			'label' => 'Artwork',
			'type' => 'surface',
		],
	],
];
