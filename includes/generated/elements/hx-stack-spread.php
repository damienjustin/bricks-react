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
		'hx_motion' => 'Motion',
		'hx_style' => 'Style',
		'hx_text' => 'Text',
		'rbbContent' => 'Content',
		'rbbAnimation' => 'Animation',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'scrollLength' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Scroll length',
			'description' => 'Total scroll distance the spread plays out over, in vh. Sets the section height.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 350,
		],
		'clusterRotation' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Cluster rotation',
			'description' => 'Fan the clustered stack with each card\'s own angle, or start every card flat.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'stackScale' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Stack scale',
			'description' => 'Scale of the cards while clustered, before they spread out to full size.',
			'type' => 'number',
			'step' => 0.02,
			'min' => 0.5,
			'max' => 1,
			'inline' => true,
			'default' => 0.82,
		],
		'cardRadius' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Card radius',
			'description' => 'Corner radius on each card, in px (desktop only - tablet/mobile keep their responsive radius).',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 40,
			'inline' => true,
			'default' => 8,
		],
		'bgColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Bg color',
			'description' => 'Background color of the section behind the cards.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ececeb',
			],
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'hx_text',
			'label' => 'Text color',
			'description' => 'Color of the centre headline and subtitle.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#141414',
			],
		],
		'textFadeStart' => [
			'tab' => 'content',
			'group' => 'hx_text',
			'label' => 'Text fade start',
			'description' => 'Scroll progress (0-1) where the centre text starts fading in.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 0.6,
			'inline' => true,
			'default' => 0.3,
		],
		'headingStart' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Heading',
			'type' => 'text',
			'default' => 'Design',
		],
		'headingAccent' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Heading, faded words',
			'type' => 'text',
			'default' => 'That',
		],
		'headingEnd' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Heading, end',
			'type' => 'text',
			'default' => 'Responds.',
		],
		'subheading' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Subheading',
			'type' => 'textarea',
			'default' => 'Digital products, interfaces, and experiences built around people.',
		],
		'images' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Images',
			'description' => 'Up to eight images; each one takes the place of a demo card.',
			'type' => 'repeater',
			'titleProperty' => 'alt',
			'fields' => [
				'src' => [
					'label' => 'Image',
					'type' => 'image',
				],
				'alt' => [
					'label' => 'Alt text',
					'type' => 'text',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'src' => [
						'url' => 'https://picsum.photos/seed/stackspread8/1600/1200',
						'external' => true,
					],
					'alt' => 'Colour stripes',
				],
				[
					'id' => 'rbb1',
					'src' => [
						'url' => 'https://picsum.photos/seed/stackspread7/1600/1200',
						'external' => true,
					],
					'alt' => 'Wildflower meadow',
				],
				[
					'id' => 'rbb2',
					'src' => [
						'url' => 'https://picsum.photos/seed/stackspread6/1600/1200',
						'external' => true,
					],
					'alt' => 'Figure in a leather jacket',
				],
				[
					'id' => 'rbb3',
					'src' => [
						'url' => 'https://picsum.photos/seed/stackspread5/1600/1200',
						'external' => true,
					],
					'alt' => 'Footballer mid-kick',
				],
				[
					'id' => 'rbb4',
					'src' => [
						'url' => 'https://picsum.photos/seed/stackspread4/1600/1200',
						'external' => true,
					],
					'alt' => 'Terrier in profile',
				],
				[
					'id' => 'rbb5',
					'src' => [
						'url' => 'https://picsum.photos/seed/stackspread3/1600/1200',
						'external' => true,
					],
					'alt' => 'Breakdancer holding a pose',
				],
				[
					'id' => 'rbb6',
					'src' => [
						'url' => 'https://picsum.photos/seed/stackspread2/1600/1200',
						'external' => true,
					],
					'alt' => 'Renaissance fresco detail',
				],
				[
					'id' => 'rbb7',
					'src' => [
						'url' => 'https://picsum.photos/seed/stackspread1/1600/1200',
						'external' => true,
					],
					'alt' => 'Vintage fighter plane',
				],
			],
		],
	],
	'props' => [
		'scrollLength' => [
			'kind' => 'number',
		],
		'clusterRotation' => [
			'kind' => 'bool',
		],
		'stackScale' => [
			'kind' => 'number',
		],
		'cardRadius' => [
			'kind' => 'number',
		],
		'bgColor' => [
			'kind' => 'color',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'textFadeStart' => [
			'kind' => 'number',
		],
		'headingStart' => [
			'kind' => 'text',
		],
		'headingAccent' => [
			'kind' => 'text',
		],
		'headingEnd' => [
			'kind' => 'text',
		],
		'subheading' => [
			'kind' => 'textarea',
		],
		'images' => [
			'kind' => 'items',
			'fields' => [
				'src' => [
					'type' => 'image',
				],
				'alt' => [
					'type' => 'text',
				],
			],
			'demo' => [
				[
					'id' => 'rbb0',
					'src' => [
						'url' => 'https://picsum.photos/seed/stackspread8/1600/1200',
						'external' => true,
					],
					'alt' => 'Colour stripes',
				],
				[
					'id' => 'rbb1',
					'src' => [
						'url' => 'https://picsum.photos/seed/stackspread7/1600/1200',
						'external' => true,
					],
					'alt' => 'Wildflower meadow',
				],
				[
					'id' => 'rbb2',
					'src' => [
						'url' => 'https://picsum.photos/seed/stackspread6/1600/1200',
						'external' => true,
					],
					'alt' => 'Figure in a leather jacket',
				],
				[
					'id' => 'rbb3',
					'src' => [
						'url' => 'https://picsum.photos/seed/stackspread5/1600/1200',
						'external' => true,
					],
					'alt' => 'Footballer mid-kick',
				],
				[
					'id' => 'rbb4',
					'src' => [
						'url' => 'https://picsum.photos/seed/stackspread4/1600/1200',
						'external' => true,
					],
					'alt' => 'Terrier in profile',
				],
				[
					'id' => 'rbb5',
					'src' => [
						'url' => 'https://picsum.photos/seed/stackspread3/1600/1200',
						'external' => true,
					],
					'alt' => 'Breakdancer holding a pose',
				],
				[
					'id' => 'rbb6',
					'src' => [
						'url' => 'https://picsum.photos/seed/stackspread2/1600/1200',
						'external' => true,
					],
					'alt' => 'Renaissance fresco detail',
				],
				[
					'id' => 'rbb7',
					'src' => [
						'url' => 'https://picsum.photos/seed/stackspread1/1600/1200',
						'external' => true,
					],
					'alt' => 'Vintage fighter plane',
				],
			],
		],
	],
	'parts' => [
		[
			'key' => 'heading',
			'label' => 'Heading',
			'type' => 'text',
		],
		[
			'key' => 'accent',
			'label' => 'Heading, faded words',
			'type' => 'text',
		],
		[
			'key' => 'subheading',
			'label' => 'Subheading',
			'type' => 'text',
		],
		[
			'key' => 'card',
			'label' => 'Cards',
			'type' => 'surface',
		],
	],
];
