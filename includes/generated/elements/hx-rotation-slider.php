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
		'rbbContent' => 'Content',
		'rbbAppearance' => 'Appearance',
	],
	'controls' => [
		'rotationAmount' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Rotation amount',
			'description' => 'How far each card rotates as it scrolls past.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 2,
			'inline' => true,
			'default' => 1,
		],
		'verticalDrift' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Vertical drift',
			'description' => 'How far each card drifts vertically as it scrolls past.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 2,
			'inline' => true,
			'default' => 1,
		],
		'scrollSmoothing' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Scroll smoothing',
			'description' => 'Scroll lag on the track; higher is smoother.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 3,
			'inline' => true,
			'default' => 1,
		],
		'perspective' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Perspective',
			'description' => 'Perspective depth in pixels; lower looks deeper.',
			'type' => 'number',
			'step' => 50,
			'min' => 400,
			'max' => 3000,
			'inline' => true,
			'default' => 1200,
		],
		'showCaptions' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Show captions',
			'description' => 'Shows the text caption overlay on each card.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Text color',
			'description' => 'Color of the card caption text.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'items' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Slides',
			'type' => 'repeater',
			'titleProperty' => 'text',
			'fields' => [
				'src' => [
					'label' => 'Image',
					'type' => 'image',
				],
				'text' => [
					'label' => 'Caption',
					'type' => 'text',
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
						'url' => 'https://picsum.photos/seed/v01/1600/1200',
						'external' => true,
					],
					'text' => 'Initialize Motion Layer',
				],
				[
					'id' => 'rbb1',
					'src' => [
						'url' => 'https://picsum.photos/seed/v02/1600/1200',
						'external' => true,
					],
					'text' => 'Inject Depth Matrix',
				],
				[
					'id' => 'rbb2',
					'src' => [
						'url' => 'https://picsum.photos/seed/v03/1600/1200',
						'external' => true,
					],
					'text' => 'Sync Scroll Engine',
				],
				[
					'id' => 'rbb3',
					'src' => [
						'url' => 'https://picsum.photos/seed/v04/1600/1200',
						'external' => true,
					],
					'text' => 'Calibrate Perspective',
				],
				[
					'id' => 'rbb4',
					'src' => [
						'url' => 'https://picsum.photos/seed/v05/1600/1200',
						'external' => true,
					],
					'text' => 'Activate 3D Pipeline',
				],
				[
					'id' => 'rbb5',
					'src' => [
						'url' => 'https://picsum.photos/seed/v06/1600/1200',
						'external' => true,
					],
					'text' => 'Bind Interaction Core',
				],
				[
					'id' => 'rbb6',
					'src' => [
						'url' => 'https://picsum.photos/seed/v07/1600/1200',
						'external' => true,
					],
					'text' => 'Compute Visual Flow',
				],
				[
					'id' => 'rbb7',
					'src' => [
						'url' => 'https://picsum.photos/seed/v08/1600/1200',
						'external' => true,
					],
					'text' => 'Render Adaptive Frames',
				],
				[
					'id' => 'rbb8',
					'src' => [
						'url' => 'https://picsum.photos/seed/v09/1600/1200',
						'external' => true,
					],
					'text' => 'Stabilize Motion Curve',
				],
				[
					'id' => 'rbb9',
					'src' => [
						'url' => 'https://picsum.photos/seed/v10/1600/1200',
						'external' => true,
					],
					'text' => 'Optimize Transition Graph',
				],
				[
					'id' => 'rbb10',
					'src' => [
						'url' => 'https://picsum.photos/seed/h01/1600/1200',
						'external' => true,
					],
					'text' => 'Deploy Experience Layer',
				],
				[
					'id' => 'rbb11',
					'src' => [
						'url' => 'https://picsum.photos/seed/h02/1600/1200',
						'external' => true,
					],
					'text' => 'Finalize Hyperiux State',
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
		'rotationAmount' => [
			'kind' => 'number',
		],
		'verticalDrift' => [
			'kind' => 'number',
		],
		'scrollSmoothing' => [
			'kind' => 'number',
		],
		'perspective' => [
			'kind' => 'number',
		],
		'showCaptions' => [
			'kind' => 'bool',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'items' => [
			'kind' => 'items',
			'fields' => [
				'src' => [
					'type' => 'image',
				],
				'text' => [
					'type' => 'text',
				],
				'alt' => [
					'type' => 'text',
				],
			],
			'demo' => [
				[
					'id' => 'rbb0',
					'src' => [
						'url' => 'https://picsum.photos/seed/v01/1600/1200',
						'external' => true,
					],
					'text' => 'Initialize Motion Layer',
				],
				[
					'id' => 'rbb1',
					'src' => [
						'url' => 'https://picsum.photos/seed/v02/1600/1200',
						'external' => true,
					],
					'text' => 'Inject Depth Matrix',
				],
				[
					'id' => 'rbb2',
					'src' => [
						'url' => 'https://picsum.photos/seed/v03/1600/1200',
						'external' => true,
					],
					'text' => 'Sync Scroll Engine',
				],
				[
					'id' => 'rbb3',
					'src' => [
						'url' => 'https://picsum.photos/seed/v04/1600/1200',
						'external' => true,
					],
					'text' => 'Calibrate Perspective',
				],
				[
					'id' => 'rbb4',
					'src' => [
						'url' => 'https://picsum.photos/seed/v05/1600/1200',
						'external' => true,
					],
					'text' => 'Activate 3D Pipeline',
				],
				[
					'id' => 'rbb5',
					'src' => [
						'url' => 'https://picsum.photos/seed/v06/1600/1200',
						'external' => true,
					],
					'text' => 'Bind Interaction Core',
				],
				[
					'id' => 'rbb6',
					'src' => [
						'url' => 'https://picsum.photos/seed/v07/1600/1200',
						'external' => true,
					],
					'text' => 'Compute Visual Flow',
				],
				[
					'id' => 'rbb7',
					'src' => [
						'url' => 'https://picsum.photos/seed/v08/1600/1200',
						'external' => true,
					],
					'text' => 'Render Adaptive Frames',
				],
				[
					'id' => 'rbb8',
					'src' => [
						'url' => 'https://picsum.photos/seed/v09/1600/1200',
						'external' => true,
					],
					'text' => 'Stabilize Motion Curve',
				],
				[
					'id' => 'rbb9',
					'src' => [
						'url' => 'https://picsum.photos/seed/v10/1600/1200',
						'external' => true,
					],
					'text' => 'Optimize Transition Graph',
				],
				[
					'id' => 'rbb10',
					'src' => [
						'url' => 'https://picsum.photos/seed/h01/1600/1200',
						'external' => true,
					],
					'text' => 'Deploy Experience Layer',
				],
				[
					'id' => 'rbb11',
					'src' => [
						'url' => 'https://picsum.photos/seed/h02/1600/1200',
						'external' => true,
					],
					'text' => 'Finalize Hyperiux State',
				],
			],
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
	],
	'parts' => [
		[
			'key' => 'card',
			'label' => 'Cards',
			'type' => 'surface',
		],
		[
			'key' => 'caption',
			'label' => 'Captions',
			'type' => 'text',
		],
	],
];
