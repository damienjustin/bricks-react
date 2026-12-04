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
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'colors' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Colors',
			'description' => 'One ribbon is drawn for each color, in order from back to front.',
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
						'hex' => '#3847ff',
					],
					'label' => '#3847ff',
				],
				[
					'id' => 'rbb1',
					'color' => [
						'hex' => '#7c84ff',
					],
					'label' => '#7c84ff',
				],
				[
					'id' => 'rbb2',
					'color' => [
						'hex' => '#c7cbff',
					],
					'label' => '#c7cbff',
				],
			],
		],
		'shape' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shape',
			'description' => 'Width along each ribbon. Lens swells in the middle, comet is widest at the cursor, even stays level.',
			'type' => 'select',
			'options' => [
				'lens' => 'Lens',
				'comet' => 'Comet',
				'even' => 'Even',
			],
			'inline' => true,
			'default' => 'lens',
		],
		'thickness' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Thickness',
			'description' => 'Width of each ribbon at its widest, in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 30,
		],
		'length' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Length',
			'description' => 'How far the ribbons trail behind the cursor. Higher values leave longer, lazier trails.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.4,
		],
		'spread' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Spread',
			'description' => 'Space between the ribbons, in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 18,
		],
		'stiffness' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Stiffness',
			'description' => 'How tightly the ribbons chase the cursor, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'bounce' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Bounce',
			'description' => 'How far the ribbons overshoot and swing back when the cursor stops or turns, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'wave' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Wave',
			'description' => 'A wave that rolls along each ribbon, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'softness' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Softness',
			'description' => 'Blurs the ribbon edges into soft light trails, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'opacity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Opacity',
			'description' => 'Opacity of the ribbons.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'fade' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Fade',
			'description' => 'Fades each ribbon out toward its tail.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background color',
			'description' => 'Color behind the ribbons. By default the canvas is transparent.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'raw' => 'transparent',
			],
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
		'colors' => [
			'kind' => 'colors',
		],
		'shape' => [
			'kind' => 'select',
		],
		'thickness' => [
			'kind' => 'number',
		],
		'length' => [
			'kind' => 'number',
		],
		'spread' => [
			'kind' => 'number',
		],
		'stiffness' => [
			'kind' => 'number',
		],
		'bounce' => [
			'kind' => 'number',
		],
		'wave' => [
			'kind' => 'number',
		],
		'softness' => [
			'kind' => 'number',
		],
		'opacity' => [
			'kind' => 'number',
		],
		'fade' => [
			'kind' => 'bool',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
		'dpr' => [
			'kind' => 'number',
		],
	],
];
