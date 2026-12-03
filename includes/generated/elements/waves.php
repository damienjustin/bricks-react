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
		'lineColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Line color',
			'description' => 'Color of the lines.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'accentColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Accent color',
			'description' => 'Color the lines take on where the cursor or a click pushes them.',
			'type' => 'color',
			'inline' => true,
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background color',
			'description' => 'Background behind the lines.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'raw' => 'transparent',
			],
		],
		'lineStyle' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Line style',
			'description' => 'Draws solid lines, or dashes that stream along them.',
			'type' => 'select',
			'options' => [
				'solid' => 'Solid',
				'dashed' => 'Dashed',
			],
			'inline' => true,
			'default' => 'solid',
		],
		'spacing' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Spacing',
			'description' => 'Space between the lines, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 10,
		],
		'lineWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Line width',
			'description' => 'Width of the lines, in px.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'rotation' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Rotation',
			'description' => 'Turns the lines, in degrees. 90 lays them flat.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'amplitude' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Amplitude',
			'description' => 'How far the lines sway, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 32,
		],
		'scale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Scale',
			'description' => 'Size of the wave pattern. Higher values make broader, calmer waves.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'twist' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Twist',
			'description' => 'How much the waves twist the lines, gathering them into bright folds.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'How fast the waves flow. 0 holds them still.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'variation' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Variation',
			'description' => 'Picks a different wave pattern.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'mouseInteraction' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse interaction',
			'description' => 'Moving the cursor drags the lines along with it.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'mouseRadius' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse radius',
			'description' => 'Radius around the cursor that drags the lines, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 175,
		],
		'mouseStrength' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse strength',
			'description' => 'How hard a moving cursor drags the lines.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'bounce' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Bounce',
			'description' => 'How much the lines overshoot and wobble as they settle, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'returnDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Return duration',
			'description' => 'Roughly how long the lines take to settle back, in seconds.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.4,
		],
		'clickRipple' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click ripple',
			'description' => 'Clicking parts the lines in a soft ripple.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Opens the lines from the center and swells the waves in on mount.',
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
			'description' => 'Draws the lines as ink for light backgrounds.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'paused' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Paused',
			'description' => 'Freezes the waves.',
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
		'lineColor' => [
			'kind' => 'color',
		],
		'accentColor' => [
			'kind' => 'color',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
		'lineStyle' => [
			'kind' => 'select',
		],
		'spacing' => [
			'kind' => 'number',
		],
		'lineWidth' => [
			'kind' => 'number',
		],
		'rotation' => [
			'kind' => 'number',
		],
		'amplitude' => [
			'kind' => 'number',
		],
		'scale' => [
			'kind' => 'number',
		],
		'twist' => [
			'kind' => 'number',
		],
		'speed' => [
			'kind' => 'number',
		],
		'variation' => [
			'kind' => 'number',
		],
		'mouseInteraction' => [
			'kind' => 'bool',
		],
		'mouseRadius' => [
			'kind' => 'number',
		],
		'mouseStrength' => [
			'kind' => 'number',
		],
		'bounce' => [
			'kind' => 'number',
		],
		'returnDuration' => [
			'kind' => 'number',
		],
		'clickRipple' => [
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
