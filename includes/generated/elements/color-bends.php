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
		'rotation' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Rotation',
			'description' => 'Base rotation angle in degrees.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 90,
		],
		'autoRotate' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Auto rotate',
			'description' => 'Automatic rotation speed in degrees/sec.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'Animation time scale of the shader.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.2,
		],
		'colors' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Colors',
			'description' => 'Palette of up to 8 hex colors used to blend the bends.',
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
		],
		'transparent' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Transparent',
			'description' => 'Whether the background is transparent (uses alpha).',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'scale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Scale',
			'description' => 'Zoom factor of the pattern.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'frequency' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Frequency',
			'description' => 'Wave frequency used in the pattern.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'warpStrength' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Warp strength',
			'description' => 'Amount of warping/distortion applied to waves.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'mouseInfluence' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse influence',
			'description' => 'How strongly the waves react to pointer movement.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'parallax' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Parallax',
			'description' => 'Parallax factor shifting content with pointer.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'noise' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Noise',
			'description' => 'Adds subtle grain. 0 disables noise.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.15,
		],
		'iterations' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Iterations',
			'description' => 'Number of extra warp passes (1-5). Higher values create more complex patterns.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 1,
		],
		'intensity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Intensity',
			'description' => 'Brightness multiplier for the final color output.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.5,
		],
		'bandWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Band width',
			'description' => 'Controls the width/falloff of each color band.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 6,
		],
	],
	'props' => [
		'rotation' => [
			'kind' => 'number',
		],
		'autoRotate' => [
			'kind' => 'number',
		],
		'speed' => [
			'kind' => 'number',
		],
		'colors' => [
			'kind' => 'colors',
		],
		'transparent' => [
			'kind' => 'bool',
		],
		'scale' => [
			'kind' => 'number',
		],
		'frequency' => [
			'kind' => 'number',
		],
		'warpStrength' => [
			'kind' => 'number',
		],
		'mouseInfluence' => [
			'kind' => 'number',
		],
		'parallax' => [
			'kind' => 'number',
		],
		'noise' => [
			'kind' => 'number',
		],
		'iterations' => [
			'kind' => 'number',
		],
		'intensity' => [
			'kind' => 'number',
		],
		'bandWidth' => [
			'kind' => 'number',
		],
	],
];
