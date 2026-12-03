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
		'animationType' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Animation type',
			'description' => 'Rotate spins the prism in place, 3D rotate tumbles it, hover turns it only toward the cursor.',
			'type' => 'select',
			'options' => [
				'rotate' => 'Rotate',
				'3drotate' => '3drotate',
				'rotate3d' => 'Rotate3d',
				'hover' => 'Hover',
				'static' => 'Static',
			],
			'inline' => true,
			'default' => 'rotate',
		],
		'timeScale' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Time scale',
			'description' => 'Speed of the rotation. 0 holds it still.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'colors' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Colors',
			'description' => 'Custom colors for the light, cycled through the color bands. Leave empty for the original spectrum.',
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
		'glow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow',
			'description' => 'Brightness of the light.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'scale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Scale',
			'description' => 'Size of the prism on screen. Larger values zoom in.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 3.6,
		],
		'height' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Height',
			'description' => 'Height of the prism from its base to its tip.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 3.5,
		],
		'baseWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Base width',
			'description' => 'Width of the prism at its base.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 5.5,
		],
		'hueShift' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Hue shift',
			'description' => 'Rotates every color around the color wheel, in degrees.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'colorFrequency' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Color frequency',
			'description' => 'How quickly the colors change through the light. Higher values show more bands.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'saturation' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Saturation',
			'description' => 'Color intensity, from 0 (grayscale) to 2.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.5,
		],
		'noise' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Noise',
			'description' => 'Film grain over the light, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'offset__x' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Offset X',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'offset__y' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Offset Y',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'interactive' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Interactive',
			'description' => 'Tilts the prism toward the cursor in every animation mode.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'hoverStrength' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Hover strength',
			'description' => 'How far the prism turns toward the cursor.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2,
		],
		'inertia' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Inertia',
			'description' => 'How quickly the prism follows the cursor, from 0.01 (slow and smooth) to 1 (instant).',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.05,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Fades the light in on mount.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'resolution' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Resolution',
			'description' => 'Fraction of the screen resolution the light is rendered at, from 0.25 to 1. The glow is soft, so 0.5 looks the same as full resolution and runs about four times faster.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'lightMode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Light mode',
			'description' => 'Draws the light as colored ink for light backgrounds.',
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
		'animationType' => [
			'kind' => 'select',
		],
		'timeScale' => [
			'kind' => 'number',
		],
		'colors' => [
			'kind' => 'colors',
		],
		'glow' => [
			'kind' => 'number',
		],
		'scale' => [
			'kind' => 'number',
		],
		'height' => [
			'kind' => 'number',
		],
		'baseWidth' => [
			'kind' => 'number',
		],
		'hueShift' => [
			'kind' => 'number',
		],
		'colorFrequency' => [
			'kind' => 'number',
		],
		'saturation' => [
			'kind' => 'number',
		],
		'noise' => [
			'kind' => 'number',
		],
		'offset' => [
			'kind' => 'struct',
			'fields' => [
				'x' => 'number',
				'y' => 'number',
			],
		],
		'interactive' => [
			'kind' => 'bool',
		],
		'hoverStrength' => [
			'kind' => 'number',
		],
		'inertia' => [
			'kind' => 'number',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'resolution' => [
			'kind' => 'number',
		],
		'lightMode' => [
			'kind' => 'bool',
		],
		'dpr' => [
			'kind' => 'number',
		],
	],
];
