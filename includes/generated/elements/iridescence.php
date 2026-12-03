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
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'Tint multiplied over the colors. Any CSS color, or an RGB array from 0 to 1.',
			'type' => 'color',
			'inline' => true,
		],
		'hueShift' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Hue shift',
			'description' => 'Rotates the hues, in degrees.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'saturation' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Saturation',
			'description' => 'Color intensity. 0 gives a monochrome chrome look.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'brightness' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Brightness',
			'description' => 'Overall brightness.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.5,
		],
		'contrast' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Contrast',
			'description' => 'Contrast between the folds.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'Animation speed. 0 holds the pattern still.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'scale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Scale',
			'description' => 'Size of the pattern. Higher values give broader folds.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'detail' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Detail',
			'description' => 'How many layers of folds are stacked. Lower is softer, higher is more intricate.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 8,
		],
		'warp' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Warp',
			'description' => 'How strongly the folds bend into each other.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'rotation' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Rotation',
			'description' => 'Rotation of the pattern in degrees.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'mouseReact' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse react',
			'description' => 'Turns the pointer interactions on or off: parallax, stir and sheen.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'amplitude' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Amplitude',
			'description' => 'How far the pattern drifts toward the pointer.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.1,
		],
		'stir' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Stir',
			'description' => 'Drags the folds along with the pointer like a liquid. 0 turns it off.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'sheen' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Sheen',
			'description' => 'Brightens the surface softly around the pointer.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.3,
		],
		'clickSwirl' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click swirl',
			'description' => 'Stirs a swirl into the surface wherever you click, which slowly unwinds.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'grain' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Grain',
			'description' => 'Film grain over the surface, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'fade' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Fade',
			'description' => 'Fades the edges into the page, from 0 to 1. The canvas is transparent where it fades.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'opacity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Opacity',
			'description' => 'Opacity of the whole effect.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'resolution' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Resolution',
			'description' => 'Render scale. Lower values trade sharpness for speed on large screens.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'paused' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Paused',
			'description' => 'Freezes the animation.',
			'type' => 'checkbox',
			'inline' => true,
		],
	],
	'props' => [
		'color' => [
			'kind' => 'color',
		],
		'hueShift' => [
			'kind' => 'number',
		],
		'saturation' => [
			'kind' => 'number',
		],
		'brightness' => [
			'kind' => 'number',
		],
		'contrast' => [
			'kind' => 'number',
		],
		'speed' => [
			'kind' => 'number',
		],
		'scale' => [
			'kind' => 'number',
		],
		'detail' => [
			'kind' => 'number',
		],
		'warp' => [
			'kind' => 'number',
		],
		'rotation' => [
			'kind' => 'number',
		],
		'mouseReact' => [
			'kind' => 'bool',
		],
		'amplitude' => [
			'kind' => 'number',
		],
		'stir' => [
			'kind' => 'number',
		],
		'sheen' => [
			'kind' => 'number',
		],
		'clickSwirl' => [
			'kind' => 'bool',
		],
		'grain' => [
			'kind' => 'number',
		],
		'fade' => [
			'kind' => 'number',
		],
		'opacity' => [
			'kind' => 'number',
		],
		'resolution' => [
			'kind' => 'number',
		],
		'paused' => [
			'kind' => 'bool',
		],
	],
];
