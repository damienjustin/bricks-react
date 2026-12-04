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
		'rbbAnimation' => 'Animation',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'items' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Items',
			'description' => 'Slides, in strip order.',
			'type' => 'repeater',
			'titleProperty' => 'title',
			'fields' => [
				'title' => [
					'label' => 'Title',
					'type' => 'text',
				],
				'image' => [
					'label' => 'Image',
					'type' => 'image',
				],
				'credit' => [
					'label' => 'Credit',
					'type' => 'text',
				],
				'meta' => [
					'label' => 'Details (one per line)',
					'type' => 'textarea',
				],
				'accent' => [
					'label' => 'Accent',
					'type' => 'color',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'title' => 'Alpine',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb120/800/800',
						'external' => true,
					],
					'credit' => 'Photo series',
					'meta' => '01
Collection 2026',
				],
				[
					'id' => 'rbb1',
					'title' => 'Coastline',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb121/800/800',
						'external' => true,
					],
					'credit' => 'Photo series',
					'meta' => '02
Collection 2026',
				],
				[
					'id' => 'rbb2',
					'title' => 'Desert',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb122/800/800',
						'external' => true,
					],
					'credit' => 'Photo series',
					'meta' => '03
Collection 2026',
				],
				[
					'id' => 'rbb3',
					'title' => 'Harbor',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb123/800/800',
						'external' => true,
					],
					'credit' => 'Photo series',
					'meta' => '04
Collection 2026',
				],
				[
					'id' => 'rbb4',
					'title' => 'Meadow',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb124/800/800',
						'external' => true,
					],
					'credit' => 'Photo series',
					'meta' => '05
Collection 2026',
				],
				[
					'id' => 'rbb5',
					'title' => 'Summit',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb125/800/800',
						'external' => true,
					],
					'credit' => 'Photo series',
					'meta' => '06
Collection 2026',
				],
			],
		],
		'defaultIndex' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Default index',
			'description' => 'Focused slide on mount when uncontrolled.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 4,
		],
		'brand' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Brand',
			'description' => 'Wordmark in the middle of the top bar.',
			'type' => 'text',
		],
		'autoplay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Autoplay',
			'description' => 'Advance on a timer. Pauses on hover, drag and focus.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'autoplayDelay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Autoplay delay',
			'description' => 'Milliseconds between autoplay steps.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 4000,
		],
	],
	'props' => [
		'items' => [
			'kind' => 'items',
			'fields' => [
				'title' => [
					'type' => 'text',
				],
				'image' => [
					'type' => 'image',
				],
				'credit' => [
					'type' => 'text',
				],
				'meta' => [
					'type' => 'lines',
				],
				'accent' => [
					'type' => 'color',
				],
			],
			'demo' => [
				[
					'id' => 'rbb0',
					'title' => 'Alpine',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb120/800/800',
						'external' => true,
					],
					'credit' => 'Photo series',
					'meta' => '01
Collection 2026',
				],
				[
					'id' => 'rbb1',
					'title' => 'Coastline',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb121/800/800',
						'external' => true,
					],
					'credit' => 'Photo series',
					'meta' => '02
Collection 2026',
				],
				[
					'id' => 'rbb2',
					'title' => 'Desert',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb122/800/800',
						'external' => true,
					],
					'credit' => 'Photo series',
					'meta' => '03
Collection 2026',
				],
				[
					'id' => 'rbb3',
					'title' => 'Harbor',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb123/800/800',
						'external' => true,
					],
					'credit' => 'Photo series',
					'meta' => '04
Collection 2026',
				],
				[
					'id' => 'rbb4',
					'title' => 'Meadow',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb124/800/800',
						'external' => true,
					],
					'credit' => 'Photo series',
					'meta' => '05
Collection 2026',
				],
				[
					'id' => 'rbb5',
					'title' => 'Summit',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb125/800/800',
						'external' => true,
					],
					'credit' => 'Photo series',
					'meta' => '06
Collection 2026',
				],
			],
		],
		'defaultIndex' => [
			'kind' => 'number',
		],
		'brand' => [
			'kind' => 'text',
		],
		'autoplay' => [
			'kind' => 'bool',
		],
		'autoplayDelay' => [
			'kind' => 'number',
		],
	],
	'palette' => [],
	'parts' => [
		[
			'key' => 'backdrop',
			'label' => 'Backdrop',
			'type' => 'surface',
		],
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
			'key' => 'credit',
			'label' => 'Credit',
			'type' => 'text',
		],
		[
			'key' => 'details',
			'label' => 'Details',
			'type' => 'text',
		],
		[
			'key' => 'counter',
			'label' => 'Counter',
			'type' => 'text',
		],
	],
];
