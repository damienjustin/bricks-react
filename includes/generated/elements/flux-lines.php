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
			'description' => 'Up to 8 colors blended along the lines. A single color makes every line the same.',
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
						'hex' => '#ffffff',
					],
					'label' => '#ffffff',
				],
				[
					'id' => 'rbb1',
					'color' => [
						'hex' => '#ffffff',
					],
					'label' => '#ffffff',
				],
				[
					'id' => 'rbb2',
					'color' => [
						'hex' => '#ffffff',
					],
					'label' => '#ffffff',
				],
			],
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'How fast the fluid churns and flows.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'scale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Scale',
			'description' => 'Zoom of the pattern. Higher values show bigger, fewer shapes.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.6,
		],
		'turbulence' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Turbulence',
			'description' => 'How much the flow swirls and distorts.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'fluidity' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Fluidity',
			'description' => 'How smoothly the two layers of the fluid merge. Higher values give softer, rounder lines.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.1,
		],
		'rimWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Rim width',
			'description' => 'Thickness of the glow around each line.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.2,
		],
		'sharpness' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Sharpness',
			'description' => 'Falloff of the glow. Higher values are tighter.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2.5,
		],
		'shimmer' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Shimmer',
			'description' => 'How much the lines break up into separate strokes. 0 shows every line.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.5,
		],
		'glow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow',
			'description' => 'Brightness of the lines.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2,
		],
		'lineWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Line width',
			'description' => 'Width of the crisp core inside each line, in pixels. 0 keeps only the glow.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'flowDirection' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Flow direction',
			'description' => 'Main direction the fluid drifts.',
			'type' => 'select',
			'options' => [
				'up' => 'Up',
				'down' => 'Down',
				'left' => 'Left',
				'right' => 'Right',
			],
			'inline' => true,
			'default' => 'down',
		],
		'mouseInteraction' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse interaction',
			'description' => 'Turns the cursor into a magnet that reveals and curls the lines around it.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'mouseStrength' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse strength',
			'description' => 'Strength of the cursor magnet.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'mouseRadius' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse radius',
			'description' => 'Reach of the cursor magnet, as a fraction of the height.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.35,
		],
		'mouseDampening' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse dampening',
			'description' => 'Time in seconds the magnet takes to catch up with the cursor. 0 follows instantly.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.15,
		],
		'clickSwirl' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click swirl',
			'description' => 'Clicking stirs the fluid into a swirl.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Fades the lines in on mount.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'lightMode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Light mode',
			'description' => 'Draws the lines as ink for light backgrounds.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'transparent' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Transparent',
			'description' => 'Lets the page show through. When off, the lines sit on the background color.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background color',
			'description' => 'Background color when transparent is off. Defaults to white in light mode.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#120f17',
			],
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
		'paused' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Paused',
			'description' => 'Freezes the flow.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'mixBlendMode' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Mix blend mode',
			'description' => 'CSS mix-blend-mode applied to the container.',
			'type' => 'select',
			'options' => [
				'normal' => 'Normal',
				'multiply' => 'Multiply',
				'screen' => 'Screen',
				'overlay' => 'Overlay',
				'darken' => 'Darken',
				'lighten' => 'Lighten',
				'color-dodge' => 'Color dodge',
				'color-burn' => 'Color burn',
				'hard-light' => 'Hard light',
				'soft-light' => 'Soft light',
				'difference' => 'Difference',
				'exclusion' => 'Exclusion',
				'hue' => 'Hue',
				'saturation' => 'Saturation',
				'color' => 'Color',
				'luminosity' => 'Luminosity',
			],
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
		'speed' => [
			'kind' => 'number',
		],
		'scale' => [
			'kind' => 'number',
		],
		'turbulence' => [
			'kind' => 'number',
		],
		'fluidity' => [
			'kind' => 'number',
		],
		'rimWidth' => [
			'kind' => 'number',
		],
		'sharpness' => [
			'kind' => 'number',
		],
		'shimmer' => [
			'kind' => 'number',
		],
		'glow' => [
			'kind' => 'number',
		],
		'lineWidth' => [
			'kind' => 'number',
		],
		'flowDirection' => [
			'kind' => 'select',
		],
		'mouseInteraction' => [
			'kind' => 'bool',
		],
		'mouseStrength' => [
			'kind' => 'number',
		],
		'mouseRadius' => [
			'kind' => 'number',
		],
		'mouseDampening' => [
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
		'transparent' => [
			'kind' => 'bool',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
		'opacity' => [
			'kind' => 'number',
		],
		'paused' => [
			'kind' => 'bool',
		],
		'mixBlendMode' => [
			'kind' => 'select',
		],
		'dpr' => [
			'kind' => 'number',
		],
	],
];
