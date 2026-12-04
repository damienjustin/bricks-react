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
			'description' => 'Color of the plasma. Highlights are derived from it.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#a6a3b8',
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
			'default' => 1,
		],
		'direction' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Direction',
			'description' => 'Which way the plasma flows. Ping pong eases back and forth.',
			'type' => 'select',
			'options' => [
				'forward' => 'Forward',
				'reverse' => 'Reverse',
				'pingpong' => 'Pingpong',
			],
			'inline' => true,
			'default' => 'forward',
		],
		'scale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Scale',
			'description' => 'Zoom of the plasma. Higher values zoom in.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'twist' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Twist',
			'description' => 'How tightly the plasma spirals.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'wave' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Wave',
			'description' => 'How much the plasma ripples as it flows.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'softness' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Softness',
			'description' => 'How soft the folds of light are, from 0 for crisp to 1 for misty.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'shine' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Shine',
			'description' => 'Strength of the bright highlights along the folds.',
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
			'default' => 1,
		],
		'grain' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Grain',
			'description' => 'Strength of the film grain.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.04,
		],
		'quality' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Quality',
			'description' => 'Render resolution, from 0.25 to 1. Lower values run faster on slow devices.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.75,
		],
		'mouseInteractive' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse interactive',
			'description' => 'Turns the plasma in 3D to follow the cursor and brightens it nearby.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Fades the plasma in as it twists into place.',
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
			'description' => 'Draws the plasma as tinted satin for light backgrounds.',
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
		'direction' => [
			'kind' => 'select',
		],
		'scale' => [
			'kind' => 'number',
		],
		'twist' => [
			'kind' => 'number',
		],
		'wave' => [
			'kind' => 'number',
		],
		'softness' => [
			'kind' => 'number',
		],
		'shine' => [
			'kind' => 'number',
		],
		'brightness' => [
			'kind' => 'number',
		],
		'grain' => [
			'kind' => 'number',
		],
		'quality' => [
			'kind' => 'number',
		],
		'mouseInteractive' => [
			'kind' => 'bool',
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
