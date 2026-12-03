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
			'description' => 'Color of the grid. Light mode derives its ink from it.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'variant' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Variant',
			'description' => 'Draws the grid as lines, dots at each crossing, or small crosses.',
			'type' => 'select',
			'options' => [
				'lines' => 'Lines',
				'dots' => 'Dots',
				'cross' => 'Cross',
			],
			'inline' => true,
			'default' => 'lines',
		],
		'cellSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Cell size',
			'description' => 'Size of each grid cell, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 48,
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
		'glow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow',
			'description' => 'Soft glow around the lines.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'rippleStrength' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Ripple strength',
			'description' => 'How far ripples bend the grid and how brightly their crests light it.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'rippleSpeed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Ripple speed',
			'description' => 'How fast ripples travel outward.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'rippleSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Ripple size',
			'description' => 'Wavelength of the ripples.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'autoRipple' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Auto ripple',
			'description' => 'Where idle ripples start: from the center, at random spots, or not at all.',
			'type' => 'select',
			'options' => [
				'center' => 'Center',
				'random' => 'Random',
				'none' => 'None',
			],
			'inline' => true,
			'default' => 'center',
		],
		'rippleInterval' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Ripple interval',
			'description' => 'Seconds between idle ripples.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2.6,
		],
		'tilt' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Tilt',
			'description' => 'Lays the grid back in perspective, like a floor, in degrees.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'rotation' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Rotation',
			'description' => 'Turns the grid, in degrees.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'mouseInteraction' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse interaction',
			'description' => 'The cursor leaves a wake of small ripples and lights up the lines nearby.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'clickRipple' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click ripple',
			'description' => 'Clicking sends a strong ripple.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Reveals the grid with a ripple from the center.',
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
			'default' => 0.5,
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
			'description' => 'Draws the grid as ink for light backgrounds.',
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
		'variant' => [
			'kind' => 'select',
		],
		'cellSize' => [
			'kind' => 'number',
		],
		'lineWidth' => [
			'kind' => 'number',
		],
		'glow' => [
			'kind' => 'number',
		],
		'rippleStrength' => [
			'kind' => 'number',
		],
		'rippleSpeed' => [
			'kind' => 'number',
		],
		'rippleSize' => [
			'kind' => 'number',
		],
		'autoRipple' => [
			'kind' => 'select',
		],
		'rippleInterval' => [
			'kind' => 'number',
		],
		'tilt' => [
			'kind' => 'number',
		],
		'rotation' => [
			'kind' => 'number',
		],
		'mouseInteraction' => [
			'kind' => 'bool',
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
