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
		'rbbContent' => 'Content',
		'rbbAppearance' => 'Appearance',
		'rbbAnimation' => 'Animation',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'label' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Working label',
			'description' => 'The verb while working.',
			'type' => 'text',
			'default' => 'Thinking',
		],
		'doneLabel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Done label',
			'description' => 'Followed by the time when the timer shows.',
			'type' => 'text',
			'default' => 'Done in',
		],
		'errorLabel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Error label',
			'description' => 'Followed by the time when the timer shows.',
			'type' => 'text',
			'default' => 'Failed after',
		],
		'status' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Status',
			'description' => 'Drives everything: the wave runs, or freezes and dissolves into a check or a cross while the stopwatch stops.',
			'type' => 'select',
			'options' => [
				'working' => 'Working',
				'done' => 'Done',
				'error' => 'Error',
			],
			'inline' => true,
			'default' => 'working',
		],
		'pattern' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Pattern',
			'description' => 'The wave geometry. At 3 x 3: arrow, dots, orbit, ripple, snake, spiral. At 4 x 4: sweep, spin, rain, pulse, orbit, snake. A custom object gives one delay per cell in step units (null for a hole), an optional loop and scale, and lit: the share of the cycle a cell stays bright, 0.25, 0.35, 0.45 or 0.6',
			'type' => 'select',
			'options' => [
				'arrow' => 'Arrow',
				'dots' => 'Dots',
				'orbit' => 'Orbit',
				'ripple' => 'Ripple',
				'snake' => 'Snake',
				'spiral' => 'Spiral',
				'sweep' => 'Sweep',
				'spin' => 'Spin',
				'rain' => 'Rain',
				'pulse' => 'Pulse',
			],
			'inline' => true,
			'default' => 'orbit',
		],
		'grid' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Grid',
			'description' => 'Cells per side. Each size has its own set of patterns and its own check and cross.',
			'type' => 'select',
			'options' => [
				'3' => '3',
				'4' => '4',
			],
			'inline' => true,
			'default' => '3',
		],
		'shape' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shape',
			'description' => 'Rounded tiles or dots.',
			'type' => 'select',
			'options' => [
				'square' => 'Square',
				'round' => 'Round',
			],
			'inline' => true,
			'default' => 'round',
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'Ink for the cells, the verb and the stopwatch. Inherits the page colour by default.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5f5f5',
			],
		],
		'doneColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Done color',
			'description' => 'Colour of the check.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#22c55e',
			],
		],
		'errorColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Error color',
			'description' => 'Colour of the cross.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ef4444',
			],
		],
		'cellSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Cell size',
			'description' => 'Cell side in pixels; the lattice is three cells and two gaps.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 6,
		],
		'gap' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Gap',
			'description' => 'Seam between cells in pixels.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2,
		],
		'fontSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font size',
			'description' => 'Verb size in pixels; the stopwatch and row gap scale with it.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 14,
		],
		'step' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Step',
			'description' => 'Milliseconds between neighbouring cells lighting; the whole loop scales with it.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 90,
		],
		'idleOpacity' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Idle opacity',
			'description' => 'How visible the dark silhouette is.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.15,
		],
		'glow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow',
			'description' => 'A halo on the lit cells and the mark.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'glowColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow color',
			'description' => 'The halo colour. Empty follows the ink, and the mark colour for the mark.',
			'type' => 'color',
			'inline' => true,
		],
		'showTimer' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Show timer',
			'description' => 'Shows the live stopwatch.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'elapsed' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Elapsed',
			'description' => 'Controlled elapsed seconds. When set, the internal clock never runs.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
	],
	'props' => [
		'label' => [
			'kind' => 'text',
		],
		'doneLabel' => [
			'kind' => 'text',
		],
		'errorLabel' => [
			'kind' => 'text',
		],
		'status' => [
			'kind' => 'select',
		],
		'pattern' => [
			'kind' => 'select',
		],
		'grid' => [
			'kind' => 'select',
			'numeric' => true,
		],
		'shape' => [
			'kind' => 'select',
		],
		'color' => [
			'kind' => 'color',
		],
		'doneColor' => [
			'kind' => 'color',
		],
		'errorColor' => [
			'kind' => 'color',
		],
		'cellSize' => [
			'kind' => 'number',
		],
		'gap' => [
			'kind' => 'number',
		],
		'fontSize' => [
			'kind' => 'number',
		],
		'step' => [
			'kind' => 'number',
		],
		'idleOpacity' => [
			'kind' => 'number',
		],
		'glow' => [
			'kind' => 'bool',
		],
		'glowColor' => [
			'kind' => 'color',
		],
		'showTimer' => [
			'kind' => 'bool',
		],
		'elapsed' => [
			'kind' => 'number',
		],
	],
	'parts' => [
		[
			'key' => 'cells',
			'label' => 'Cells',
			'type' => 'surface',
			'selector' => '.lattice-loader__cell',
		],
		[
			'key' => 'label',
			'label' => 'Label',
			'type' => 'text',
			'selector' => '.lattice-loader__label',
		],
		[
			'key' => 'timer',
			'label' => 'Timer',
			'type' => 'text',
			'selector' => '.lattice-loader__timer',
		],
	],
];
