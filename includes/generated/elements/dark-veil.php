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
			'description' => 'Color of the veil. Highlights are derived from it.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#6b12ff',
			],
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'Animation speed.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'scale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Scale',
			'description' => 'Zoom of the veil. Higher values zoom in.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'rotation' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Rotation',
			'description' => 'Turns the veil around the center, in degrees.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'flow' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Flow',
			'description' => 'How much the veil drifts and changes shape over time.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'warp' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Warp',
			'description' => 'Adds a gentle ripple to the veil.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'variation' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Variation',
			'description' => 'Picks a different veil shape. Any number works.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'brightness' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Brightness',
			'description' => 'Overall brightness.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'sheen' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Sheen',
			'description' => 'Strength of the silky highlights along the folds. They follow the cursor like a light.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'glow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow',
			'description' => 'Soft glow around the brightest parts.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.4,
		],
		'grain' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Grain',
			'description' => 'Strength of the film grain.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.03,
		],
		'quality' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Quality',
			'description' => 'Render resolution, from 0.25 to 1. The veil is soft, so lower values look almost the same and run faster.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'mouseInteraction' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse interaction',
			'description' => 'The veil swirls, morphs and lights up around the cursor.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'mouseStrength' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse strength',
			'description' => 'How strongly the cursor bends the veil.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Fades the veil in as it unfolds.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'fade' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Fade',
			'description' => 'Fades the edges into the page, from 0 to 1.',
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
		'lightMode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Light mode',
			'description' => 'Draws the veil as soft tinted ink for light backgrounds.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'paused' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Paused',
			'description' => 'Freezes the animation.',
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
		'color' => [
			'kind' => 'color',
		],
		'speed' => [
			'kind' => 'number',
		],
		'scale' => [
			'kind' => 'number',
		],
		'rotation' => [
			'kind' => 'number',
		],
		'flow' => [
			'kind' => 'number',
		],
		'warp' => [
			'kind' => 'number',
		],
		'variation' => [
			'kind' => 'number',
		],
		'brightness' => [
			'kind' => 'number',
		],
		'sheen' => [
			'kind' => 'number',
		],
		'glow' => [
			'kind' => 'number',
		],
		'grain' => [
			'kind' => 'number',
		],
		'quality' => [
			'kind' => 'number',
		],
		'mouseInteraction' => [
			'kind' => 'bool',
		],
		'mouseStrength' => [
			'kind' => 'number',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'fade' => [
			'kind' => 'number',
		],
		'opacity' => [
			'kind' => 'number',
		],
		'lightMode' => [
			'kind' => 'bool',
		],
		'paused' => [
			'kind' => 'bool',
		],
		'dpr' => [
			'kind' => 'number',
		],
	],
];
