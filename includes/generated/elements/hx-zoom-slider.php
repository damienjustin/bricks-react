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
		'hx_hover' => 'Hover',
		'hx_style' => 'Style',
		'hx_motion' => 'Motion',
		'rbbContent' => 'Content',
		'rbbAppearance' => 'Appearance',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'scaleOnHover' => [
			'tab' => 'content',
			'group' => 'hx_hover',
			'label' => 'Scale on hover',
			'description' => 'Enables the image scale-up effect on hover.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'textOnHover' => [
			'tab' => 'content',
			'group' => 'hx_hover',
			'label' => 'Text on hover',
			'description' => 'Enables the hover text reveal above each slide.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'size' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Size',
			'description' => 'Multiplier applied to zoom slider card width and height.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.5,
			'max' => 1.6,
			'inline' => true,
			'default' => 1,
		],
		'easeScrollPercentage' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Zoom Travel',
			'description' => 'Controls how much scroll distance the card uses to grow and shrink. Higher values make the zoom change more gradually.',
			'type' => 'number',
			'step' => 1,
			'min' => 20,
			'max' => 180,
			'inline' => true,
			'default' => 100,
		],
		'title' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Heading',
			'type' => 'text',
			'default' => 'Zoom Slider',
		],
		'subheading' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Subheading',
			'type' => 'text',
			'default' => 'Scroll to explore ',
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background color',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#000000',
			],
		],
		'items' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Slides',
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
						'url' => 'https://picsum.photos/seed/h09/1600/1200',
						'external' => true,
					],
					'title' => 'AURA',
					'desc' => 'Soft light and atmospheric tones',
				],
				[
					'id' => 'rbb1',
					'number' => '02',
					'src' => [
						'url' => 'https://picsum.photos/seed/h07/1600/1200',
						'external' => true,
					],
					'title' => 'DRIFT',
					'desc' => 'Floating through silence',
				],
				[
					'id' => 'rbb2',
					'number' => '03',
					'src' => [
						'url' => 'https://picsum.photos/seed/h03/1600/1200',
						'external' => true,
					],
					'title' => 'FORM',
					'desc' => 'Shapes carved by light',
				],
				[
					'id' => 'rbb3',
					'number' => '04',
					'src' => [
						'url' => 'https://picsum.photos/seed/h08/1600/1200',
						'external' => true,
					],
					'title' => 'FLOW',
					'desc' => 'Smooth transitions in motion',
				],
				[
					'id' => 'rbb4',
					'number' => '05',
					'src' => [
						'url' => 'https://picsum.photos/seed/h05/1600/1200',
						'external' => true,
					],
					'title' => 'DEPTH',
					'desc' => 'Layers and visual weight',
				],
				[
					'id' => 'rbb5',
					'number' => '06',
					'src' => [
						'url' => 'https://picsum.photos/seed/h06/1600/1200',
						'external' => true,
					],
					'title' => 'ENERGY',
					'desc' => 'Movement captured in time',
				],
				[
					'id' => 'rbb6',
					'number' => '07',
					'src' => [
						'url' => 'https://picsum.photos/seed/h02/1600/1200',
						'external' => true,
					],
					'title' => 'GLITCH',
					'desc' => 'Breaking visual boundaries',
				],
				[
					'id' => 'rbb7',
					'number' => '08',
					'src' => [
						'url' => 'https://picsum.photos/seed/h08/1600/1200',
						'external' => true,
					],
					'title' => 'FRAME-X',
					'desc' => 'Cinematic still frame',
				],
				[
					'id' => 'rbb8',
					'number' => '09',
					'src' => [
						'url' => 'https://picsum.photos/seed/h01/1600/1200',
						'external' => true,
					],
					'title' => 'LIGHTPLAY',
					'desc' => 'Contrast and highlights',
				],
				[
					'id' => 'rbb9',
					'number' => '10',
					'src' => [
						'url' => 'https://picsum.photos/seed/h05/1600/1200',
						'external' => true,
					],
					'title' => 'MINIMAL',
					'desc' => 'Less but stronger',
				],
			],
		],
	],
	'props' => [
		'scaleOnHover' => [
			'kind' => 'bool',
		],
		'textOnHover' => [
			'kind' => 'bool',
		],
		'size' => [
			'kind' => 'number',
		],
		'easeScrollPercentage' => [
			'kind' => 'number',
		],
		'title' => [
			'kind' => 'text',
		],
		'subheading' => [
			'kind' => 'text',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
		'items' => [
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
						'url' => 'https://picsum.photos/seed/h09/1600/1200',
						'external' => true,
					],
					'title' => 'AURA',
					'desc' => 'Soft light and atmospheric tones',
				],
				[
					'id' => 'rbb1',
					'number' => '02',
					'src' => [
						'url' => 'https://picsum.photos/seed/h07/1600/1200',
						'external' => true,
					],
					'title' => 'DRIFT',
					'desc' => 'Floating through silence',
				],
				[
					'id' => 'rbb2',
					'number' => '03',
					'src' => [
						'url' => 'https://picsum.photos/seed/h03/1600/1200',
						'external' => true,
					],
					'title' => 'FORM',
					'desc' => 'Shapes carved by light',
				],
				[
					'id' => 'rbb3',
					'number' => '04',
					'src' => [
						'url' => 'https://picsum.photos/seed/h08/1600/1200',
						'external' => true,
					],
					'title' => 'FLOW',
					'desc' => 'Smooth transitions in motion',
				],
				[
					'id' => 'rbb4',
					'number' => '05',
					'src' => [
						'url' => 'https://picsum.photos/seed/h05/1600/1200',
						'external' => true,
					],
					'title' => 'DEPTH',
					'desc' => 'Layers and visual weight',
				],
				[
					'id' => 'rbb5',
					'number' => '06',
					'src' => [
						'url' => 'https://picsum.photos/seed/h06/1600/1200',
						'external' => true,
					],
					'title' => 'ENERGY',
					'desc' => 'Movement captured in time',
				],
				[
					'id' => 'rbb6',
					'number' => '07',
					'src' => [
						'url' => 'https://picsum.photos/seed/h02/1600/1200',
						'external' => true,
					],
					'title' => 'GLITCH',
					'desc' => 'Breaking visual boundaries',
				],
				[
					'id' => 'rbb7',
					'number' => '08',
					'src' => [
						'url' => 'https://picsum.photos/seed/h08/1600/1200',
						'external' => true,
					],
					'title' => 'FRAME-X',
					'desc' => 'Cinematic still frame',
				],
				[
					'id' => 'rbb8',
					'number' => '09',
					'src' => [
						'url' => 'https://picsum.photos/seed/h01/1600/1200',
						'external' => true,
					],
					'title' => 'LIGHTPLAY',
					'desc' => 'Contrast and highlights',
				],
				[
					'id' => 'rbb9',
					'number' => '10',
					'src' => [
						'url' => 'https://picsum.photos/seed/h05/1600/1200',
						'external' => true,
					],
					'title' => 'MINIMAL',
					'desc' => 'Less but stronger',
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
			'key' => 'subheading',
			'label' => 'Subheading',
			'type' => 'text',
		],
		[
			'key' => 'number',
			'label' => 'Slide number',
			'type' => 'text',
		],
		[
			'key' => 'slideTitle',
			'label' => 'Slide title',
			'type' => 'text',
		],
		[
			'key' => 'desc',
			'label' => 'Slide description',
			'type' => 'text',
		],
	],
];
