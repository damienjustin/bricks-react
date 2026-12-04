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
			'description' => 'Two to eight colors for the light, from the edge of the shadow to the brightest or farthest point. Dark areas stay transparent.',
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
						'hex' => '#1e3fd8',
					],
					'label' => '#1e3fd8',
				],
				[
					'id' => 'rbb1',
					'color' => [
						'hex' => '#f6f8ff',
					],
					'label' => '#f6f8ff',
				],
				[
					'id' => 'rbb2',
					'color' => [
						'hex' => '#a5d8ff',
					],
					'label' => '#a5d8ff',
				],
				[
					'id' => 'rbb3',
					'color' => [
						'hex' => '#38bdf8',
					],
					'label' => '#38bdf8',
				],
			],
		],
		'shape' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shape',
			'description' => 'Horizon glows over a dark curve, pinch is a band of light squeezed in the middle, rise glows up from the bottom and eclipse rings a dark disc.',
			'type' => 'select',
			'options' => [
				'horizon' => 'Horizon',
				'pinch' => 'Pinch',
				'rise' => 'Rise',
				'eclipse' => 'Eclipse',
			],
			'inline' => true,
			'default' => 'horizon',
		],
		'characters' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Characters',
			'description' => 'Characters from dimmest to brightest. Brighter parts of the gradient use characters further along.',
			'type' => 'text',
			'default' => ' =+xX0S8#@',
		],
		'cellSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Cell size',
			'description' => 'Height of each character cell in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 18,
		],
		'density' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Density',
			'description' => 'Share of cells that show a character, from 0 to 1. Brighter areas fill in first.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.8,
		],
		'glyphOpacity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glyph opacity',
			'description' => 'How strongly the characters stand out from the gradient.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.85,
		],
		'gradientOpacity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Gradient opacity',
			'description' => 'Opacity of the gradient behind the characters. At 0 only the characters are left.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.9,
		],
		'glow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow',
			'description' => 'Soft glow around the characters, from 0 to 1.5.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.2,
		],
		'depthOfField' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Depth of field',
			'description' => 'Share of characters drawn out of focus, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'flicker' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Flicker',
			'description' => 'How often characters swap with their neighbors in brightness, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.2,
		],
		'softness' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Softness',
			'description' => 'How soft the edges of the shape are, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'scale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Scale',
			'description' => 'Size of the shape, from 0.4 to 2.5.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'flow' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Flow',
			'description' => 'How much the light wavers as it drifts, from 0 to 2.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'Speed of the drift. 0 holds the shape still.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'grain' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Grain',
			'description' => 'Strength of the film grain, from 0 to 0.4.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.08,
		],
		'variation' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Variation',
			'description' => 'Picks a different drift and a different pattern of characters.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'mouseInteraction' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse interaction',
			'description' => 'Scrambles the characters under the cursor as it moves. They settle back a moment later.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'scrambleRadius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Scramble radius',
			'description' => 'Size of the scrambled area around the cursor, relative to the container height.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.1,
		],
		'clickEffect' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click effect',
			'description' => 'Wave sends a ring of scrambled characters out from the click, burst scrambles a patch under it.',
			'type' => 'select',
			'options' => [
				'wave' => 'Wave',
				'burst' => 'Burst',
				'none' => 'None',
			],
			'inline' => true,
			'default' => 'wave',
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Fades the light in from its source while the characters decode.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'lightMode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Light mode',
			'description' => 'Draws the gradient as a wash on light backgrounds, with characters a shade darker.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'fontFamily' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font family',
			'description' => 'Font used for the characters. Monospaced fonts keep the grid even.',
			'type' => 'textarea',
			'default' => '"Geist Mono", ui-monospace, SFMono-Regular, Menlo, Consolas, monospace',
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
		'shape' => [
			'kind' => 'select',
		],
		'characters' => [
			'kind' => 'text',
		],
		'cellSize' => [
			'kind' => 'number',
		],
		'density' => [
			'kind' => 'number',
		],
		'glyphOpacity' => [
			'kind' => 'number',
		],
		'gradientOpacity' => [
			'kind' => 'number',
		],
		'glow' => [
			'kind' => 'number',
		],
		'depthOfField' => [
			'kind' => 'number',
		],
		'flicker' => [
			'kind' => 'number',
		],
		'softness' => [
			'kind' => 'number',
		],
		'scale' => [
			'kind' => 'number',
		],
		'flow' => [
			'kind' => 'number',
		],
		'speed' => [
			'kind' => 'number',
		],
		'grain' => [
			'kind' => 'number',
		],
		'variation' => [
			'kind' => 'number',
		],
		'mouseInteraction' => [
			'kind' => 'bool',
		],
		'scrambleRadius' => [
			'kind' => 'number',
		],
		'clickEffect' => [
			'kind' => 'select',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'lightMode' => [
			'kind' => 'bool',
		],
		'fontFamily' => [
			'kind' => 'text',
		],
		'dpr' => [
			'kind' => 'number',
		],
	],
];
