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
		'rbbAppearance' => 'Appearance',
		'rbbAnimation' => 'Animation',
		'rbbInteraction' => 'Interaction',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'colors' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Colors',
			'description' => 'Palette the ink cycles through when rainbow is off.',
			'type' => 'repeater',
			'titleProperty' => 'label',
			'fields' => [
				'color' => [
					'label' => 'Color',
					'type' => 'color',
				],
				'label' => [
					'label' => 'Name (optional)',
					'type' => 'text',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'color' => [
						'hex' => '#4f8cff',
					],
					'label' => '#4f8cff',
				],
				[
					'id' => 'rbb1',
					'color' => [
						'hex' => '#2dd4bf',
					],
					'label' => '#2dd4bf',
				],
				[
					'id' => 'rbb2',
					'color' => [
						'hex' => '#ffd166',
					],
					'label' => '#ffd166',
				],
			],
		],
		'rainbow' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Rainbow',
			'description' => 'Cycles through the full spectrum instead of the palette.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'colorSpeed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Color speed',
			'description' => 'How fast the colors shift while you move. 0 keeps one color per stroke.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'intensity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Intensity',
			'description' => 'How much ink each movement leaves behind.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'size' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Size',
			'description' => 'Width of the stroke and the splash.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'force' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Force',
			'description' => 'How hard the cursor pushes the fluid.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'swirl' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Swirl',
			'description' => 'Amount of curling eddies in the flow.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 3,
		],
		'trail' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Trail',
			'description' => 'How long the ink lingers before it fades. 2 lasts twice as long.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'momentum' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Momentum',
			'description' => 'How long the fluid keeps moving after the cursor stops.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'shading' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Shading',
			'description' => 'Depth shading on the ripples, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'glow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow',
			'description' => 'Soft bloom around the brightest ink, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'quality' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Quality',
			'description' => 'Simulation detail. Lower settings are lighter on older devices.',
			'type' => 'select',
			'options' => [
				'low' => 'Low',
				'medium' => 'Medium',
				'high' => 'High',
			],
			'inline' => true,
			'default' => 'high',
		],
		'clickSplash' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click splash',
			'description' => 'Bursts a splash where you click or tap.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Plays a short stroke across the screen on mount.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'contained' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Contained',
			'description' => 'Fills the parent element instead of the whole viewport and only reacts inside it.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'theme' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Theme',
			'description' => 'Glowing ink for dark backgrounds or absorbing ink for light ones.',
			'type' => 'select',
			'options' => [
				'dark' => 'Dark',
				'light' => 'Light',
			],
			'inline' => true,
			'default' => 'dark',
		],
		'zIndex' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Stacking order (z-index)',
			'description' => 'Stacking order of the effect over your content.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 50,
		],
	],
	'props' => [
		'colors' => [
			'kind' => 'colors',
		],
		'rainbow' => [
			'kind' => 'bool',
		],
		'colorSpeed' => [
			'kind' => 'number',
		],
		'intensity' => [
			'kind' => 'number',
		],
		'size' => [
			'kind' => 'number',
		],
		'force' => [
			'kind' => 'number',
		],
		'swirl' => [
			'kind' => 'number',
		],
		'trail' => [
			'kind' => 'number',
		],
		'momentum' => [
			'kind' => 'number',
		],
		'shading' => [
			'kind' => 'number',
		],
		'glow' => [
			'kind' => 'number',
		],
		'quality' => [
			'kind' => 'select',
		],
		'clickSplash' => [
			'kind' => 'bool',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'contained' => [
			'kind' => 'bool',
		],
		'theme' => [
			'kind' => 'select',
		],
		'zIndex' => [
			'kind' => 'number',
		],
	],
];
