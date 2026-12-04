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
		'shape' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shape',
			'description' => 'Shape of the cells. Cross and dot draw markers where the grid lines would meet.',
			'type' => 'select',
			'options' => [
				'square' => 'Square',
				'tile' => 'Tile',
				'hexagon' => 'Hexagon',
				'triangle' => 'Triangle',
				'diamond' => 'Diamond',
				'circle' => 'Circle',
				'cross' => 'Cross',
				'dot' => 'Dot',
			],
			'inline' => true,
			'default' => 'square',
		],
		'cellSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Cell size',
			'description' => 'Size of each cell, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 40,
		],
		'lineWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Line width',
			'description' => 'Thickness of the grid lines, in px.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'direction' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Direction',
			'description' => 'Which way the grid drifts. None holds it still.',
			'type' => 'select',
			'options' => [
				'diagonal' => 'Diagonal',
				'up' => 'Up',
				'down' => 'Down',
				'left' => 'Left',
				'right' => 'Right',
				'none' => 'None',
			],
			'inline' => true,
			'default' => 'diagonal',
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'How fast the grid drifts.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'lineColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Line color',
			'description' => 'Color of the grid lines.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#2a2734',
			],
		],
		'hoverColor' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Hover color',
			'description' => 'Color the cell borders light up in under the cursor.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'hoverFillColor' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Hover fill color',
			'description' => 'Color that fills the inside of lit cells. Follows hoverColor when not set.',
			'type' => 'color',
			'inline' => true,
		],
		'fillOpacity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Fill opacity',
			'description' => 'How solid the inside of lit cells gets, from 0 for outlines only to 1 for solid cells.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.15,
		],
		'rainbow' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Rainbow',
			'description' => 'Lights cells in shifting rainbow colors instead of the hover color.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'tiltX' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Tilt x',
			'description' => 'Tilts the grid back in perspective, in degrees. Positive values push the top away.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'tiltY' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Tilt y',
			'description' => 'Turns the grid sideways in perspective, in degrees. Positive values push the right side away.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Size of the light around the cursor, in cells. 0 lights only the cell under it.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.5,
		],
		'trail' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Trail',
			'description' => 'How long lit cells take to fade after the cursor moves on, in seconds.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'glow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow',
			'description' => 'Soft glow around lit cells, from 0 to 1.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.35,
		],
		'twinkle' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Twinkle',
			'description' => 'Lets random cells light up on their own now and then, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'fade' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Fade',
			'description' => 'Fades the grid out toward the edges, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'clickCascade' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click cascade',
			'description' => 'Clicking sends a ring of lit cells rolling out across the grid.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Draws the grid in from the middle when it first appears.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'opacity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Opacity',
			'description' => 'Opacity of the whole grid.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background color',
			'description' => 'Color behind the grid. By default the canvas is transparent.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'raw' => 'transparent',
			],
		],
		'paused' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Paused',
			'description' => 'Freezes the drift and the lights.',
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
		'shape' => [
			'kind' => 'select',
		],
		'cellSize' => [
			'kind' => 'number',
		],
		'lineWidth' => [
			'kind' => 'number',
		],
		'direction' => [
			'kind' => 'select',
		],
		'speed' => [
			'kind' => 'number',
		],
		'lineColor' => [
			'kind' => 'color',
		],
		'hoverColor' => [
			'kind' => 'color',
		],
		'hoverFillColor' => [
			'kind' => 'color',
		],
		'fillOpacity' => [
			'kind' => 'number',
		],
		'rainbow' => [
			'kind' => 'bool',
		],
		'tiltX' => [
			'kind' => 'number',
		],
		'tiltY' => [
			'kind' => 'number',
		],
		'radius' => [
			'kind' => 'number',
		],
		'trail' => [
			'kind' => 'number',
		],
		'glow' => [
			'kind' => 'number',
		],
		'twinkle' => [
			'kind' => 'number',
		],
		'fade' => [
			'kind' => 'number',
		],
		'clickCascade' => [
			'kind' => 'bool',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'opacity' => [
			'kind' => 'number',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
		'paused' => [
			'kind' => 'bool',
		],
		'dpr' => [
			'kind' => 'number',
		],
	],
];
