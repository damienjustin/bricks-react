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
			'description' => 'Two to eight colors, from the base to the highlight. Use your page background as the first color so the edges blend in.',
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
						'hex' => '#120f17',
					],
					'label' => '#120f17',
				],
				[
					'id' => 'rbb1',
					'color' => [
						'hex' => '#2a0f0a',
					],
					'label' => '#2a0f0a',
				],
				[
					'id' => 'rbb2',
					'color' => [
						'hex' => '#9a3412',
					],
					'label' => '#9a3412',
				],
				[
					'id' => 'rbb3',
					'color' => [
						'hex' => '#f97316',
					],
					'label' => '#f97316',
				],
				[
					'id' => 'rbb4',
					'color' => [
						'hex' => '#fed7aa',
					],
					'label' => '#fed7aa',
				],
			],
		],
		'type' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Type',
			'description' => 'Linear runs the colors across the container. Radial puts the last color in the middle.',
			'type' => 'select',
			'options' => [
				'linear' => 'Linear',
				'radial' => 'Radial',
			],
			'inline' => true,
			'default' => 'linear',
		],
		'angle' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Angle',
			'description' => 'Direction of a linear gradient in degrees, like CSS: 0 runs bottom to top, 90 left to right.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 55,
		],
		'bands' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Bands',
			'description' => 'How many times the colors repeat back and forth, from 1 to 8. Higher values make stripes or rings.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'softness' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Softness',
			'description' => 'Blend between colors, from 0 (crisp, poster-like edges) to 1 (smooth).',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'flow' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Flow',
			'description' => 'How much the gradient bends into waves, from 0 (straight) to 3. Above 1 it starts to marble.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.8,
		],
		'scale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Scale',
			'description' => 'Size of the waves, from 0.25 to 3.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'Speed of the drifting waves. 0 holds them still.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'silk' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Silk',
			'description' => 'Satin shading on the folds, from 0 to 1. Combine with bands for glossy ribbons.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.35,
		],
		'grainAmount' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Grain amount',
			'description' => 'Strength of the film grain, from 0 to 0.5.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.08,
		],
		'grainSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Grain size',
			'description' => 'Size of the grain in pixels, from 0.5 to 4.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.2,
		],
		'grainAnimated' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Grain animated',
			'description' => 'Shifts the grain every frame like film. When off, the grain stays fixed.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'contrast' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Contrast',
			'description' => 'Contrast of the colors, from 0.2 to 2.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'saturation' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Saturation',
			'description' => 'Saturation of the colors, from 0 (grayscale) to 2.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'variation' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Variation',
			'description' => 'Picks a different pattern of waves.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'interactive' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Interactive',
			'description' => 'Lets the cursor drag the colors around like paint. The trail settles back after a moment.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'stir' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Stir',
			'description' => 'How far the cursor drags the colors, from 0 to 2.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'clickSwirl' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click swirl',
			'description' => 'Clicking twists the colors into a swirl that slowly unwinds.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Blooms the colors out from the middle on mount.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'lightMode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Light mode',
			'description' => 'Builds a light version of the palette: the first color becomes white and the others run in reverse, deepest last.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'dpr' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Dpr',
			'description' => 'Maximum device pixel ratio, capped at 2.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
	],
	'props' => [
		'colors' => [
			'kind' => 'colors',
		],
		'type' => [
			'kind' => 'select',
		],
		'angle' => [
			'kind' => 'number',
		],
		'bands' => [
			'kind' => 'number',
		],
		'softness' => [
			'kind' => 'number',
		],
		'flow' => [
			'kind' => 'number',
		],
		'scale' => [
			'kind' => 'number',
		],
		'speed' => [
			'kind' => 'number',
		],
		'silk' => [
			'kind' => 'number',
		],
		'grainAmount' => [
			'kind' => 'number',
		],
		'grainSize' => [
			'kind' => 'number',
		],
		'grainAnimated' => [
			'kind' => 'bool',
		],
		'contrast' => [
			'kind' => 'number',
		],
		'saturation' => [
			'kind' => 'number',
		],
		'variation' => [
			'kind' => 'number',
		],
		'interactive' => [
			'kind' => 'bool',
		],
		'stir' => [
			'kind' => 'number',
		],
		'clickSwirl' => [
			'kind' => 'bool',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'lightMode' => [
			'kind' => 'bool',
		],
		'dpr' => [
			'kind' => 'number',
		],
	],
];
