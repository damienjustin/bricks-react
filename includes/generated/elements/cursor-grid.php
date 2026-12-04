<?php
/**
 * GENERATED FILE — do not edit by hand.
 * Source: manifest/components.json + manifest/overrides.mjs (run `npm run generate`).
 *
 * @package BricksReactBits
 */

defined( 'ABSPATH' ) || exit;

return [
	'children' => [
		[
			'name' => 'block',
			'label' => 'Content',
			'children' => [
				[
					'name' => 'text-basic',
					'settings' => [
						'text' => 'Move your cursor',
					],
				],
			],
		],
	],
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
			'description' => 'Color of lit cells and pulses. Defaults to near black in light mode.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'gridColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Grid color',
			'description' => 'Color of the grid lines. Defaults to near black in light mode.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'cellSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Cell size',
			'description' => 'Size of each grid cell, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 60,
		],
		'highlight' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Highlight',
			'description' => 'Light every cell within the radius around the cursor, or only the cell under it.',
			'type' => 'select',
			'options' => [
				'area' => 'Area',
				'cell' => 'Cell',
			],
			'inline' => true,
			'default' => 'area',
		],
		'gridStyle' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Grid style',
			'description' => 'How the grid is drawn: solid lines, dashed lines, dots or plus marks where the lines meet.',
			'type' => 'select',
			'options' => [
				'lines' => 'Lines',
				'dashed' => 'Dashed',
				'dots' => 'Dots',
				'crosses' => 'Crosses',
			],
			'inline' => true,
			'default' => 'lines',
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Reach of the cursor, in px, for both the lit area and the spotlight.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 140,
		],
		'falloff' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Falloff',
			'description' => 'How quickly cells dim toward the edge of the radius.',
			'type' => 'select',
			'options' => [
				'linear' => 'Linear',
				'smooth' => 'Smooth',
				'sharp' => 'Sharp',
			],
			'inline' => true,
			'default' => 'smooth',
		],
		'holdTime' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Hold time',
			'description' => 'How long a cell stays lit before fading, in ms.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 400,
		],
		'fadeDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Fade duration',
			'description' => 'How long a lit cell takes to fade out, in ms.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 800,
		],
		'lineWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Line width',
			'description' => 'Width of the grid lines, in px.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'maxOpacity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Max opacity',
			'description' => 'Brightness of a fully lit cell outline.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'fillOpacity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Fill opacity',
			'description' => 'Soft fill inside lit cells.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.06,
		],
		'gridOpacity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Grid opacity',
			'description' => 'Opacity of the grid lines at rest. 0 shows only lit cells.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.08,
		],
		'spotlight' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Spotlight',
			'description' => 'How much the grid lines brighten around the cursor, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'cellGap' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Cell gap',
			'description' => 'Inset of lit cells, in px. Above 0, lit cells become separate tiles.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'cellRadius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Cell radius',
			'description' => 'Corner radius of lit tiles, in px.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'clickPulse' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click pulse',
			'description' => 'Clicking sends a ring of lit cells out from the click.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'pulseSpeed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Pulse speed',
			'description' => 'Speed of the click ring, in px per second.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 600,
		],
		'ambient' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Ambient',
			'description' => 'Lets random cells glow softly on their own, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'edgeFade' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Edge fade',
			'description' => 'Fades the grid out toward the edges, from 0 to 0.5.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.2,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Draws the grid out from the center with a pulse on mount.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'lightMode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Light mode',
			'description' => 'Uses near black lines and cells by default, for light pages.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'dpr' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Pixel ratio',
			'description' => 'Resolution of the canvas. Leave empty to follow the screen (capped for speed).',
			'type' => 'number',
			'step' => 0.25,
			'min' => 0.5,
			'max' => 3,
			'inline' => true,
		],
	],
	'props' => [
		'color' => [
			'kind' => 'color',
		],
		'gridColor' => [
			'kind' => 'color',
		],
		'cellSize' => [
			'kind' => 'number',
		],
		'highlight' => [
			'kind' => 'select',
		],
		'gridStyle' => [
			'kind' => 'select',
		],
		'radius' => [
			'kind' => 'number',
		],
		'falloff' => [
			'kind' => 'select',
		],
		'holdTime' => [
			'kind' => 'number',
		],
		'fadeDuration' => [
			'kind' => 'number',
		],
		'lineWidth' => [
			'kind' => 'number',
		],
		'maxOpacity' => [
			'kind' => 'number',
		],
		'fillOpacity' => [
			'kind' => 'number',
		],
		'gridOpacity' => [
			'kind' => 'number',
		],
		'spotlight' => [
			'kind' => 'number',
		],
		'cellGap' => [
			'kind' => 'number',
		],
		'cellRadius' => [
			'kind' => 'number',
		],
		'clickPulse' => [
			'kind' => 'bool',
		],
		'pulseSpeed' => [
			'kind' => 'number',
		],
		'ambient' => [
			'kind' => 'number',
		],
		'edgeFade' => [
			'kind' => 'number',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'lightMode' => [
			'kind' => 'bool',
		],
		'dpr' => [
			'kind' => 'number',
		],
	],
	'parts' => [
		[
			'key' => 'content',
			'label' => 'Content area',
			'type' => 'box',
			'selector' => '.cursor-grid__content',
		],
	],
];
