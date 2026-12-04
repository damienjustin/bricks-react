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
		'rbbInteraction' => 'Interaction',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'src' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Logo image',
			'description' => 'Any image URL. SVGs and transparent PNGs are read by their alpha, opaque images by keying out their backdrop color. When set, it replaces the text.',
			'type' => 'image',
		],
		'text' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text',
			'description' => 'Word to draw when no src is given.',
			'type' => 'text',
			'default' => 'Miami',
		],
		'fontFamily' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font family',
			'description' => 'Font for the text. It is loaded before the first frame when it is available on the page.',
			'type' => 'text',
			'default' => 'Inter, system-ui, sans-serif',
		],
		'fontWeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font weight',
			'description' => 'Weight of the text.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 500,
		],
		'scale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Scale',
			'description' => 'Size of the logo as a fraction of the container. The glow reaches a little past it.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.7,
		],
		'baseColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Base color',
			'description' => 'Flat color the logo rests in wherever the heat is not showing.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#a855f7',
			],
		],
		'colors' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Colors',
			'description' => 'Heat map colors, from the glowing rim to the dark core of every stroke.',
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
						'hex' => '#ffc9f4',
					],
					'label' => '#ffc9f4',
				],
				[
					'id' => 'rbb1',
					'color' => [
						'hex' => '#ea6fe0',
					],
					'label' => '#ea6fe0',
				],
				[
					'id' => 'rbb2',
					'color' => [
						'hex' => '#d351b6',
					],
					'label' => '#d351b6',
				],
				[
					'id' => 'rbb3',
					'color' => [
						'hex' => '#a6f3fa',
					],
					'label' => '#a6f3fa',
				],
				[
					'id' => 'rbb4',
					'color' => [
						'hex' => '#6fd6f7',
					],
					'label' => '#6fd6f7',
				],
				[
					'id' => 'rbb5',
					'color' => [
						'hex' => '#5aaef0',
					],
					'label' => '#5aaef0',
				],
				[
					'id' => 'rbb6',
					'color' => [
						'hex' => '#2b4bb8',
					],
					'label' => '#2b4bb8',
				],
				[
					'id' => 'rbb7',
					'color' => [
						'hex' => '#121646',
					],
					'label' => '#121646',
				],
			],
		],
		'heat' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Heat',
			'description' => 'How strongly the heat opens up under the cursor, thinning the strokes as if they were melting.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Size of the hot area around the cursor.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.5,
		],
		'softness' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Softness',
			'description' => 'How soft the edges are. Higher values let nearby strokes run together.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.25,
		],
		'swell' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Swell',
			'description' => 'How much the strokes swell and merge where the heat is.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.1,
		],
		'idle' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Idle',
			'description' => 'What happens when the cursor is away. Drift sends a slow hot spot wandering over the logo, lit keeps the whole heat map showing, none rests in the base color.',
			'type' => 'select',
			'options' => [
				'drift' => 'Drift',
				'lit' => 'Lit',
				'none' => 'None',
			],
			'inline' => true,
			'default' => 'drift',
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'Speed of the drifting hot spot.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2,
		],
		'igniteOnClick' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Ignite on click',
			'description' => 'A click sends a wave of heat across the logo, followed by a wave that cools it back down.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'interactive' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Interactive',
			'description' => 'Lets the cursor reveal the heat map.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Melts the logo in when it first appears. A new logo or word always melts in.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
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
		'src' => [
			'kind' => 'image',
		],
		'text' => [
			'kind' => 'text',
		],
		'fontFamily' => [
			'kind' => 'text',
		],
		'fontWeight' => [
			'kind' => 'number',
		],
		'scale' => [
			'kind' => 'number',
		],
		'baseColor' => [
			'kind' => 'color',
		],
		'colors' => [
			'kind' => 'colors',
		],
		'heat' => [
			'kind' => 'number',
		],
		'radius' => [
			'kind' => 'number',
		],
		'softness' => [
			'kind' => 'number',
		],
		'swell' => [
			'kind' => 'number',
		],
		'idle' => [
			'kind' => 'select',
		],
		'speed' => [
			'kind' => 'number',
		],
		'igniteOnClick' => [
			'kind' => 'bool',
		],
		'interactive' => [
			'kind' => 'bool',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'opacity' => [
			'kind' => 'number',
		],
		'dpr' => [
			'kind' => 'number',
		],
	],
];
