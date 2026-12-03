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
		'color1' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color1',
			'description' => 'First color the lines blend through.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'color2' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color2',
			'description' => 'Second color the lines blend through.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'color3' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color3',
			'description' => 'Third color the lines blend through.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'colorCycleSpeed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Color cycle speed',
			'description' => 'How fast the colors drift across the lines. 0 keeps them in place.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'How fast the waves flow. 0 freezes them.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.3,
		],
		'lineCount' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Line count',
			'description' => 'Number of lines across the height of the container.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 72,
		],
		'lineWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Line width',
			'description' => 'Thickness of the lines, in px.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.3,
		],
		'glow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow',
			'description' => 'Strength of the soft glow around each line.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'brightness' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Brightness',
			'description' => 'Overall brightness of the lines.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'highlight' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Highlight',
			'description' => 'Strength of the band of light that drifts through the lines, from 0 to 1. At 0 every line is lit evenly.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'highlightWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Highlight width',
			'description' => 'Width of the band of light. Higher values light more lines at once.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'warpIntensity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Warp intensity',
			'description' => 'How strongly the lines bend into waves.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'warpScale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Warp scale',
			'description' => 'Size of the waves. Higher values give broad, sweeping curves.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'rotation' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Rotation',
			'description' => 'Angle of the lines, in degrees.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => -33,
		],
		'edgeFade' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Edge fade',
			'description' => 'Fades the lines out toward the edges of the container, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'enableMouseInteraction' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Enable mouse interaction',
			'description' => 'The lines spread apart and light up around the cursor.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'mouseInfluence' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse influence',
			'description' => 'How strongly the lines react to the cursor.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2,
		],
		'clickRipple' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click ripple',
			'description' => 'Clicking sends a smooth wave rolling out through the lines.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'The lines draw in across the container on mount.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'lightMode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Light mode',
			'description' => 'Draws the lines as ink for light backgrounds. Colors turn into deeper inks of the same hue.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'opacity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Opacity',
			'description' => 'Overall opacity, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'maxDevicePixelRatio' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Max device pixel ratio',
			'description' => 'Highest pixel ratio the canvas renders at.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2,
		],
	],
	'props' => [
		'color1' => [
			'kind' => 'color',
		],
		'color2' => [
			'kind' => 'color',
		],
		'color3' => [
			'kind' => 'color',
		],
		'colorCycleSpeed' => [
			'kind' => 'number',
		],
		'speed' => [
			'kind' => 'number',
		],
		'lineCount' => [
			'kind' => 'number',
		],
		'lineWidth' => [
			'kind' => 'number',
		],
		'glow' => [
			'kind' => 'number',
		],
		'brightness' => [
			'kind' => 'number',
		],
		'highlight' => [
			'kind' => 'number',
		],
		'highlightWidth' => [
			'kind' => 'number',
		],
		'warpIntensity' => [
			'kind' => 'number',
		],
		'warpScale' => [
			'kind' => 'number',
		],
		'rotation' => [
			'kind' => 'number',
		],
		'edgeFade' => [
			'kind' => 'number',
		],
		'enableMouseInteraction' => [
			'kind' => 'bool',
		],
		'mouseInfluence' => [
			'kind' => 'number',
		],
		'clickRipple' => [
			'kind' => 'bool',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'lightMode' => [
			'kind' => 'bool',
		],
		'opacity' => [
			'kind' => 'number',
		],
		'maxDevicePixelRatio' => [
			'kind' => 'number',
		],
	],
];
