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
	],
	'controls' => [
		'eyeColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Eye color',
			'description' => 'Primary eye color in HEX format.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ff6f37',
			],
		],
		'intensity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Intensity',
			'description' => 'Brightness / HDR intensity of the eye color.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.5,
		],
		'pupilSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Pupil size',
			'description' => 'Size and darkness of the pupil slit.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'irisWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Iris width',
			'description' => 'Width of the main iris ring.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.25,
		],
		'glowIntensity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow intensity',
			'description' => 'Strength of the outer eye glow.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.35,
		],
		'scale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Scale',
			'description' => 'Zoom level of the eye. Values > 1 zoom in, < 1 zoom out.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.8,
		],
		'noiseScale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Noise scale',
			'description' => 'Scale of the fire/noise texture sampling.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'pupilFollow' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Pupil follow',
			'description' => 'Intensity of pupil cursor tracking. 0 disables it.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'flameSpeed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Flame speed',
			'description' => 'Independent flame flicker animation speed.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background color',
			'description' => 'Background color in HEX format.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#120f17',
			],
		],
	],
	'props' => [
		'eyeColor' => [
			'kind' => 'color',
		],
		'intensity' => [
			'kind' => 'number',
		],
		'pupilSize' => [
			'kind' => 'number',
		],
		'irisWidth' => [
			'kind' => 'number',
		],
		'glowIntensity' => [
			'kind' => 'number',
		],
		'scale' => [
			'kind' => 'number',
		],
		'noiseScale' => [
			'kind' => 'number',
		],
		'pupilFollow' => [
			'kind' => 'number',
		],
		'flameSpeed' => [
			'kind' => 'number',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
	],
];
