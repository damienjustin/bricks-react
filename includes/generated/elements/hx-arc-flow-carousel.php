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
		'hx_layout' => 'Layout',
		'hx_colors' => 'Colors',
		'rbbContent' => 'Content',
		'rbbAppearance' => 'Appearance',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'smoothing' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Smoothing',
			'description' => 'How fast the fan catches up to the pointer. Higher feels snappier.',
			'type' => 'number',
			'step' => 0.1,
			'min' => 1,
			'max' => 12,
			'inline' => true,
			'default' => 5.5,
		],
		'momentum' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Momentum',
			'description' => 'Flick distance multiplier after release.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 3,
			'inline' => true,
			'default' => 1,
		],
		'dragSensitivity' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Drag sensitivity',
			'description' => 'How far the fan travels per pixel dragged or scrolled.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.2,
			'max' => 3,
			'inline' => true,
			'default' => 1.2,
		],
		'autoRotateSpeed' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Auto rotate speed',
			'description' => 'Constant idle drift in rad/s. Positive drifts new cards in from the left.',
			'type' => 'number',
			'step' => 0.01,
			'min' => -1,
			'max' => 1,
			'inline' => true,
			'default' => 0,
		],
		'pauseOnHover' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Pause on hover',
			'description' => 'Pauses the idle drift while a pointer hovers the carousel.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'snap' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Snap',
			'description' => 'Snaps to the nearest card once a flick or wheel input settles.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'radiusRatio' => [
			'tab' => 'content',
			'group' => 'hx_layout',
			'label' => 'Radius ratio',
			'description' => 'Circle radius as a multiple of the container width. Bigger is a flatter arc.',
			'type' => 'number',
			'step' => 0.01,
			'min' => 0.4,
			'max' => 1.6,
			'inline' => true,
			'default' => 0.85,
		],
		'cardRatio' => [
			'tab' => 'content',
			'group' => 'hx_layout',
			'label' => 'Card ratio',
			'description' => 'Card width as a fraction of the container width, clamped by min/max card width.',
			'type' => 'number',
			'step' => 0.01,
			'min' => 0.1,
			'max' => 0.4,
			'inline' => true,
			'default' => 0.21,
		],
		'maxCardWidth' => [
			'tab' => 'content',
			'group' => 'hx_layout',
			'label' => 'Max card width',
			'description' => 'Upper bound on card width, in pixels.',
			'type' => 'number',
			'step' => 1,
			'min' => 200,
			'max' => 560,
			'inline' => true,
			'default' => 320,
		],
		'cardAspect' => [
			'tab' => 'content',
			'group' => 'hx_layout',
			'label' => 'Card aspect',
			'description' => 'Card width divided by height.',
			'type' => 'number',
			'step' => 0.01,
			'min' => 0.3,
			'max' => 1.2,
			'inline' => true,
			'default' => 0.62,
		],
		'overlap' => [
			'tab' => 'content',
			'group' => 'hx_layout',
			'label' => 'Overlap',
			'description' => '0 = cards touch edge to edge, 0.3 = overlap by 30%, negative = a gap between them.',
			'type' => 'number',
			'step' => 0.01,
			'min' => -0.5,
			'max' => 0.85,
			'inline' => true,
			'default' => -0.04,
		],
		'arcOffset' => [
			'tab' => 'content',
			'group' => 'hx_layout',
			'label' => 'Arc offset',
			'description' => 'Vertical position of the leading card\'s centre, as a fraction of height.',
			'type' => 'number',
			'step' => 0.01,
			'min' => 0,
			'max' => 1,
			'inline' => true,
			'default' => 0.5,
		],
		'surfaceColor' => [
			'tab' => 'content',
			'group' => 'hx_colors',
			'label' => 'Surface color',
			'description' => 'Shared hex color for the carousel background and wheel surface.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#000000',
			],
		],
		'items' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Items',
			'type' => 'repeater',
			'titleProperty' => 'title',
			'fields' => [
				'src' => [
					'label' => 'Image',
					'type' => 'image',
				],
				'alt' => [
					'label' => 'Alt text',
					'type' => 'text',
				],
				'label' => [
					'label' => 'Label',
					'type' => 'text',
				],
				'title' => [
					'label' => 'Title',
					'type' => 'text',
				],
				'description' => [
					'label' => 'Description',
					'type' => 'textarea',
				],
			],
		],
		'minCardWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Min card width',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'wheelControl' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Wheel control',
			'description' => 'How wheel / trackpad input is consumed.',
			'type' => 'select',
			'options' => [
				'horizontal' => 'Horizontal',
				'both' => 'Both',
				'off' => 'Off',
			],
			'inline' => true,
		],
	],
	'props' => [
		'smoothing' => [
			'kind' => 'number',
		],
		'momentum' => [
			'kind' => 'number',
		],
		'dragSensitivity' => [
			'kind' => 'number',
		],
		'autoRotateSpeed' => [
			'kind' => 'number',
		],
		'pauseOnHover' => [
			'kind' => 'bool',
		],
		'snap' => [
			'kind' => 'bool',
		],
		'radiusRatio' => [
			'kind' => 'number',
		],
		'cardRatio' => [
			'kind' => 'number',
		],
		'maxCardWidth' => [
			'kind' => 'number',
		],
		'cardAspect' => [
			'kind' => 'number',
		],
		'overlap' => [
			'kind' => 'number',
		],
		'arcOffset' => [
			'kind' => 'number',
		],
		'surfaceColor' => [
			'kind' => 'color',
		],
		'items' => [
			'kind' => 'items',
			'fields' => [
				'src' => [
					'type' => 'image',
				],
				'alt' => [
					'type' => 'text',
				],
				'label' => [
					'type' => 'text',
				],
				'title' => [
					'type' => 'text',
				],
				'description' => [
					'type' => 'textarea',
				],
			],
		],
		'minCardWidth' => [
			'kind' => 'number',
		],
		'wheelControl' => [
			'kind' => 'select',
		],
	],
];
