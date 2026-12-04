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
			'description' => 'Heat colors from the cool edge to the hottest crown, 1 to 8 colors.',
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
						'hex' => '#4a3a9c',
					],
					'label' => '#4a3a9c',
				],
				[
					'id' => 'rbb1',
					'color' => [
						'hex' => '#8eb2ea',
					],
					'label' => '#8eb2ea',
				],
				[
					'id' => 'rbb2',
					'color' => [
						'hex' => '#6e8c3c',
					],
					'label' => '#6e8c3c',
				],
				[
					'id' => 'rbb3',
					'color' => [
						'hex' => '#d6f2ef',
					],
					'label' => '#d6f2ef',
				],
				[
					'id' => 'rbb4',
					'color' => [
						'hex' => '#f2d48c',
					],
					'label' => '#f2d48c',
				],
			],
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background color',
			'description' => 'Fills the canvas with a solid color. Leave it transparent to show the page behind the arcs.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'raw' => 'transparent',
			],
		],
		'source' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Source',
			'description' => 'Where the waves start. The arcs open away from it.',
			'type' => 'select',
			'options' => [
				'bottom' => 'Bottom',
				'top' => 'Top',
				'left' => 'Left',
				'right' => 'Right',
				'center' => 'Center',
			],
			'inline' => true,
			'default' => 'bottom',
		],
		'tilt' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Tilt',
			'description' => 'Rotates the arcs in degrees.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'spacing' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Spacing',
			'description' => 'Gap between the arcs.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'spread' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Spread',
			'description' => 'How far the arcs fan out to the sides. High values close them into full rings.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'stretch' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Stretch',
			'description' => 'How wide the arcs are compared to their height.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'sharpness' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Sharpness',
			'description' => 'How thin and crisp each arc is.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'heat' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Heat',
			'description' => 'Overall heat. Higher values push more of each arc toward the hottest color.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'fill' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Fill',
			'description' => 'How much the gaps between the outer arcs stay lit.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.3,
		],
		'haze' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Haze',
			'description' => 'A faint glow behind the arcs.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.25,
		],
		'shimmer' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Shimmer',
			'description' => 'Rising heat haze that makes the arcs wobble.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'How fast the arcs travel outward. Negative values pull them inward.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'grain' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Grain',
			'description' => 'Amount of animated film grain. 0 turns it off.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.25,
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
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'The arcs grow out of the source when the effect first appears.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'mouseInteraction' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse interaction',
			'description' => 'Arcs near the cursor heat up and bend gently in its wake.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'mouseStrength' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse strength',
			'description' => 'How strongly the arcs react to the cursor and to clicks.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'clickWave' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click wave',
			'description' => 'A click sends a wave of heat out from the source and briefly speeds up the arcs.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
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
		'colors' => [
			'kind' => 'colors',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
		'source' => [
			'kind' => 'select',
		],
		'tilt' => [
			'kind' => 'number',
		],
		'spacing' => [
			'kind' => 'number',
		],
		'spread' => [
			'kind' => 'number',
		],
		'stretch' => [
			'kind' => 'number',
		],
		'sharpness' => [
			'kind' => 'number',
		],
		'heat' => [
			'kind' => 'number',
		],
		'fill' => [
			'kind' => 'number',
		],
		'haze' => [
			'kind' => 'number',
		],
		'shimmer' => [
			'kind' => 'number',
		],
		'speed' => [
			'kind' => 'number',
		],
		'grain' => [
			'kind' => 'number',
		],
		'fade' => [
			'kind' => 'number',
		],
		'opacity' => [
			'kind' => 'number',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'mouseInteraction' => [
			'kind' => 'bool',
		],
		'mouseStrength' => [
			'kind' => 'number',
		],
		'clickWave' => [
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
