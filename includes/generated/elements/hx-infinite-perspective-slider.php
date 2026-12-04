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
		'hx_layout' => 'Layout',
		'hx_motion' => 'Motion',
		'rbbContent' => 'Content',
		'rbbAppearance' => 'Appearance',
	],
	'controls' => [
		'cardWidth' => [
			'tab' => 'content',
			'group' => 'hx_layout',
			'label' => 'Card width',
			'description' => 'Desktop card width.',
			'type' => 'number',
			'step' => 1,
			'min' => 160,
			'max' => 560,
			'inline' => true,
			'default' => 320,
		],
		'cardGap' => [
			'tab' => 'content',
			'group' => 'hx_layout',
			'label' => 'Card gap',
			'description' => 'Spacing between cards.',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 160,
			'inline' => true,
			'default' => 24,
		],
		'perspective' => [
			'tab' => 'content',
			'group' => 'hx_layout',
			'label' => 'Perspective',
			'description' => '3D perspective depth.',
			'type' => 'number',
			'step' => 50,
			'min' => 600,
			'max' => 5000,
			'inline' => true,
			'default' => 2200,
		],
		'scrollSpeed' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Scroll speed',
			'description' => 'Scroll and drag movement multiplier.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.1,
			'max' => 3,
			'inline' => true,
			'default' => 1,
		],
		'scrollLerp' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Scroll lerp',
			'description' => 'How quickly the slider catches its target.',
			'type' => 'number',
			'step' => 0.01,
			'min' => 0.02,
			'max' => 0.4,
			'inline' => true,
			'default' => 0.1,
		],
		'maxRotation' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Max rotation',
			'description' => 'Maximum card tilt angle.',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 89,
			'inline' => true,
			'default' => 80,
		],
		'images' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Cards',
			'type' => 'repeater',
			'titleProperty' => 'title',
			'fields' => [
				'number' => [
					'label' => 'Number',
					'type' => 'text',
				],
				'src' => [
					'label' => 'Image',
					'type' => 'image',
				],
				'title' => [
					'label' => 'Title',
					'type' => 'text',
				],
				'desc' => [
					'label' => 'Description',
					'type' => 'text',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'number' => '01',
					'src' => [
						'url' => 'https://picsum.photos/seed/h01/1600/1200',
						'external' => true,
					],
					'title' => 'INSPIRE (JAN)',
					'desc' => 'Exploring nature and calm beginnings',
				],
				[
					'id' => 'rbb1',
					'number' => '02',
					'src' => [
						'url' => 'https://picsum.photos/seed/h02/1600/1200',
						'external' => true,
					],
					'title' => 'INSPIRE (FEB)',
					'desc' => 'Moments of stillness and beauty',
				],
				[
					'id' => 'rbb2',
					'number' => '03',
					'src' => [
						'url' => 'https://picsum.photos/seed/h03/1600/1200',
						'external' => true,
					],
					'title' => 'INSPIRE (MAR)',
					'desc' => 'Textures, light and motion',
				],
				[
					'id' => 'rbb3',
					'number' => '04',
					'src' => [
						'url' => 'https://picsum.photos/seed/h05/1600/1200',
						'external' => true,
					],
					'title' => 'INSPIRE (APR)',
					'desc' => 'Flowing forms and soft tones',
				],
				[
					'id' => 'rbb4',
					'number' => '05',
					'src' => [
						'url' => 'https://picsum.photos/seed/h06/1600/1200',
						'external' => true,
					],
					'title' => 'INSPIRE (MAY)',
					'desc' => 'Warmth, depth and perspective',
				],
				[
					'id' => 'rbb5',
					'number' => '06',
					'src' => [
						'url' => 'https://picsum.photos/seed/h07/1600/1200',
						'external' => true,
					],
					'title' => 'INSPIRE (JUNE)',
					'desc' => 'Energy, waves and movement',
				],
				[
					'id' => 'rbb6',
					'number' => '07',
					'src' => [
						'url' => 'https://picsum.photos/seed/h08/1600/1200',
						'external' => true,
					],
					'title' => 'DISTORT',
					'desc' => 'Abstract visuals and distortion',
				],
				[
					'id' => 'rbb7',
					'number' => '08',
					'src' => [
						'url' => 'https://picsum.photos/seed/h09/1600/1200',
						'external' => true,
					],
					'title' => 'FRAME 01',
					'desc' => 'Captured cinematic frame',
				],
				[
					'id' => 'rbb8',
					'number' => '09',
					'src' => [
						'url' => 'https://picsum.photos/seed/h10/1600/1200',
						'external' => true,
					],
					'title' => 'FRAME 02',
					'desc' => 'Light and contrast study',
				],
				[
					'id' => 'rbb9',
					'number' => '10',
					'src' => [
						'url' => 'https://picsum.photos/seed/h11/1600/1200',
						'external' => true,
					],
					'title' => 'FRAME 03',
					'desc' => 'Minimal composition',
				],
			],
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background color',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
	],
	'props' => [
		'cardWidth' => [
			'kind' => 'number',
		],
		'cardGap' => [
			'kind' => 'number',
		],
		'perspective' => [
			'kind' => 'number',
		],
		'scrollSpeed' => [
			'kind' => 'number',
		],
		'scrollLerp' => [
			'kind' => 'number',
		],
		'maxRotation' => [
			'kind' => 'number',
		],
		'images' => [
			'kind' => 'items',
			'fields' => [
				'number' => [
					'type' => 'text',
				],
				'src' => [
					'type' => 'image',
				],
				'title' => [
					'type' => 'text',
				],
				'desc' => [
					'type' => 'text',
				],
			],
			'demo' => [
				[
					'id' => 'rbb0',
					'number' => '01',
					'src' => [
						'url' => 'https://picsum.photos/seed/h01/1600/1200',
						'external' => true,
					],
					'title' => 'INSPIRE (JAN)',
					'desc' => 'Exploring nature and calm beginnings',
				],
				[
					'id' => 'rbb1',
					'number' => '02',
					'src' => [
						'url' => 'https://picsum.photos/seed/h02/1600/1200',
						'external' => true,
					],
					'title' => 'INSPIRE (FEB)',
					'desc' => 'Moments of stillness and beauty',
				],
				[
					'id' => 'rbb2',
					'number' => '03',
					'src' => [
						'url' => 'https://picsum.photos/seed/h03/1600/1200',
						'external' => true,
					],
					'title' => 'INSPIRE (MAR)',
					'desc' => 'Textures, light and motion',
				],
				[
					'id' => 'rbb3',
					'number' => '04',
					'src' => [
						'url' => 'https://picsum.photos/seed/h05/1600/1200',
						'external' => true,
					],
					'title' => 'INSPIRE (APR)',
					'desc' => 'Flowing forms and soft tones',
				],
				[
					'id' => 'rbb4',
					'number' => '05',
					'src' => [
						'url' => 'https://picsum.photos/seed/h06/1600/1200',
						'external' => true,
					],
					'title' => 'INSPIRE (MAY)',
					'desc' => 'Warmth, depth and perspective',
				],
				[
					'id' => 'rbb5',
					'number' => '06',
					'src' => [
						'url' => 'https://picsum.photos/seed/h07/1600/1200',
						'external' => true,
					],
					'title' => 'INSPIRE (JUNE)',
					'desc' => 'Energy, waves and movement',
				],
				[
					'id' => 'rbb6',
					'number' => '07',
					'src' => [
						'url' => 'https://picsum.photos/seed/h08/1600/1200',
						'external' => true,
					],
					'title' => 'DISTORT',
					'desc' => 'Abstract visuals and distortion',
				],
				[
					'id' => 'rbb7',
					'number' => '08',
					'src' => [
						'url' => 'https://picsum.photos/seed/h09/1600/1200',
						'external' => true,
					],
					'title' => 'FRAME 01',
					'desc' => 'Captured cinematic frame',
				],
				[
					'id' => 'rbb8',
					'number' => '09',
					'src' => [
						'url' => 'https://picsum.photos/seed/h10/1600/1200',
						'external' => true,
					],
					'title' => 'FRAME 02',
					'desc' => 'Light and contrast study',
				],
				[
					'id' => 'rbb9',
					'number' => '10',
					'src' => [
						'url' => 'https://picsum.photos/seed/h11/1600/1200',
						'external' => true,
					],
					'title' => 'FRAME 03',
					'desc' => 'Minimal composition',
				],
			],
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
	],
	'parts' => [
		[
			'key' => 'number',
			'label' => 'Number',
			'type' => 'text',
		],
		[
			'key' => 'image',
			'label' => 'Image frame',
			'type' => 'surface',
		],
		[
			'key' => 'title',
			'label' => 'Title',
			'type' => 'text',
		],
		[
			'key' => 'desc',
			'label' => 'Description',
			'type' => 'text',
		],
	],
];
