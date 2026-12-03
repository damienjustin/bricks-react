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
		'items' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Items',
			'description' => 'Images for the posters. Each one is cropped to fill its poster, and they repeat to fill the view.',
			'type' => 'repeater',
			'fields' => [
				'image' => [
					'label' => 'Image',
					'type' => 'image',
				],
				'link' => [
					'label' => 'Link',
					'type' => 'link',
				],
				'alt' => [
					'label' => 'Alt text',
					'type' => 'text',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb51/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb1',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb52/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb2',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb53/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb3',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb54/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb4',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb55/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb5',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb56/800/800',
						'external' => true,
					],
				],
			],
		],
		'planeWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Plane width',
			'description' => 'Width of each poster in pixels at the default camera.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 320,
		],
		'planeHeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Plane height',
			'description' => 'Height of each poster in pixels at the default camera.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 320,
		],
		'distortion' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Distortion',
			'description' => 'How far one corner of a poster turns ahead of the other, which gives the twist.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 3,
		],
		'scrollEase' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Scroll ease',
			'description' => 'How quickly the posters catch up with the wheel and drag. Lower values glide longer.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.01,
		],
		'cameraFov' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Camera fov',
			'description' => 'Field of view of the camera in degrees. Wider angles zoom out.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 45,
		],
		'cameraZ' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Camera z',
			'description' => 'Distance of the camera from the posters. Higher values show them smaller and flatter, lower values bring them close with stronger perspective.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 20,
		],
		'gap' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Gap',
			'description' => 'Space between posters in pixels. Defaults to the original spacing, which follows the camera.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'rotation' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Rotation',
			'description' => 'How far each poster turns while it crosses the view, in degrees.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 180,
		],
		'axis' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Axis',
			'description' => 'Axis the posters turn around.',
			'type' => 'select',
			'options' => [
				'vertical' => 'Vertical',
				'horizontal' => 'Horizontal',
				'diagonal' => 'Diagonal',
			],
			'inline' => true,
			'default' => 'vertical',
		],
		'columns' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Columns',
			'description' => 'Number of poster columns.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 1,
		],
		'columnGap' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Column gap',
			'description' => 'Space between columns in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 40,
		],
		'alternate' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Alternate',
			'description' => 'Moves every other column in the opposite direction.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Corner radius of the posters in pixels.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'Drift in pixels per second while nobody scrolls. Negative values drift down.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'lean' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Lean',
			'description' => 'How far the posters lean back with fast scrolling.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'fade' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Fade',
			'description' => 'Fades the posters out toward the top and bottom edges, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'shading' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Shading',
			'description' => 'Darkens the posters as they turn away, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'wheel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Wheel',
			'description' => 'Scrolls the posters with the mouse wheel while hovered.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'drag' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Drag',
			'description' => 'Scrolls the posters by dragging them.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'pageScroll' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Page scroll',
			'description' => 'Moves the posters along with the page scroll, as a multiplier. 0 turns it off.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
	],
	'props' => [
		'items' => [
			'kind' => 'items',
			'fields' => [
				'image' => [
					'type' => 'image',
				],
				'link' => [
					'type' => 'link',
				],
				'alt' => [
					'type' => 'text',
				],
			],
			'demo' => [
				[
					'id' => 'rbb0',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb51/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb1',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb52/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb2',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb53/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb3',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb54/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb4',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb55/800/800',
						'external' => true,
					],
				],
				[
					'id' => 'rbb5',
					'image' => [
						'url' => 'https://picsum.photos/seed/rbb56/800/800',
						'external' => true,
					],
				],
			],
		],
		'planeWidth' => [
			'kind' => 'number',
		],
		'planeHeight' => [
			'kind' => 'number',
		],
		'distortion' => [
			'kind' => 'number',
		],
		'scrollEase' => [
			'kind' => 'number',
		],
		'cameraFov' => [
			'kind' => 'number',
		],
		'cameraZ' => [
			'kind' => 'number',
		],
		'gap' => [
			'kind' => 'number',
		],
		'rotation' => [
			'kind' => 'number',
		],
		'axis' => [
			'kind' => 'select',
		],
		'columns' => [
			'kind' => 'number',
		],
		'columnGap' => [
			'kind' => 'number',
		],
		'alternate' => [
			'kind' => 'bool',
		],
		'radius' => [
			'kind' => 'number',
		],
		'speed' => [
			'kind' => 'number',
		],
		'lean' => [
			'kind' => 'number',
		],
		'fade' => [
			'kind' => 'number',
		],
		'shading' => [
			'kind' => 'number',
		],
		'wheel' => [
			'kind' => 'bool',
		],
		'drag' => [
			'kind' => 'bool',
		],
		'pageScroll' => [
			'kind' => 'number',
		],
	],
];
