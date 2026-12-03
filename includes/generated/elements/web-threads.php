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
			'description' => 'Gradient across the threads, from the first thread to the last. Up to six colors.',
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
						'hex' => '#5227ff',
					],
					'label' => '#5227FF',
				],
				[
					'id' => 'rbb1',
					'color' => [
						'hex' => '#ff9ffc',
					],
					'label' => '#FF9FFC',
				],
			],
		],
		'coreColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Core color',
			'description' => 'Hot color where threads overlap and converge.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background color',
			'description' => 'Fills the canvas behind the threads. Transparent lets the page show through.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'raw' => 'transparent',
			],
		],
		'lightMode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Light mode',
			'description' => 'Draws crisp ink strokes for light backgrounds instead of glowing light.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'threadCount' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Thread count',
			'description' => 'Number of threads, up to 24.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 6,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'How fast the threads weave.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.2,
		],
		'frequency' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Frequency',
			'description' => 'How many waves fit across the width.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 5,
		],
		'spread' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Spread',
			'description' => 'How far the threads fan away from the pinch.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.18,
		],
		'taper' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Taper',
			'description' => 'How much wider each next thread swings, nesting them inside each other.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'position' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Position',
			'description' => 'Height of the weave, from bottom 0 to top 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'pinch' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Pinch',
			'description' => 'Where the threads converge across the width, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'nodes' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Nodes',
			'description' => 'Number of pinch points. More than one braids the threads through each of them.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'angle' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Angle',
			'description' => 'Rotation of the whole weave in degrees.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'glow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow',
			'description' => 'Strength of the light around each thread.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.02,
		],
		'falloff' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Falloff',
			'description' => 'How quickly the glow fades. Higher is tighter.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'thickness' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Thickness',
			'description' => 'Width of the threads.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.1,
		],
		'brightness' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Brightness',
			'description' => 'Overall brightness.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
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
		'depth' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Depth',
			'description' => 'Twists the threads in 3D, so strands behind the bundle turn thinner and dimmer.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'pulses' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Pulses',
			'description' => 'Strength of light pulses that travel along the threads toward the pinch.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'mirror' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Mirror',
			'description' => 'Weaves each side of the pinch as a mirror.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'shimmer' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Shimmer',
			'description' => 'Adds a gentle, uneven sway to each thread.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'fade' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Fade',
			'description' => 'Fades the threads out toward both ends so they melt into the page.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'grain' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Grain',
			'description' => 'Film grain in the light. 0 turns it off.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.05,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Draws the threads in one after another the first time they come into view, each led by a soft light.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'mouseInteraction' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse interaction',
			'description' => 'The strand nearest the cursor lights up while the others recede.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'mouseStrength' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse strength',
			'description' => 'How strongly the focused strand stands out from the rest.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'pulseOnClick' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Pulse on click',
			'description' => 'Clicking sends light along every thread, gathering in the pinch and fading out the far side.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'paused' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Paused',
			'description' => 'Freezes the weaving.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'dpr' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Dpr',
			'description' => 'Maximum device pixel ratio of the canvas.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2,
		],
	],
	'props' => [
		'colors' => [
			'kind' => 'colors',
		],
		'coreColor' => [
			'kind' => 'color',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
		'lightMode' => [
			'kind' => 'bool',
		],
		'threadCount' => [
			'kind' => 'number',
		],
		'speed' => [
			'kind' => 'number',
		],
		'frequency' => [
			'kind' => 'number',
		],
		'spread' => [
			'kind' => 'number',
		],
		'taper' => [
			'kind' => 'number',
		],
		'position' => [
			'kind' => 'number',
		],
		'pinch' => [
			'kind' => 'number',
		],
		'nodes' => [
			'kind' => 'number',
		],
		'angle' => [
			'kind' => 'number',
		],
		'glow' => [
			'kind' => 'number',
		],
		'falloff' => [
			'kind' => 'number',
		],
		'thickness' => [
			'kind' => 'number',
		],
		'brightness' => [
			'kind' => 'number',
		],
		'opacity' => [
			'kind' => 'number',
		],
		'depth' => [
			'kind' => 'number',
		],
		'pulses' => [
			'kind' => 'number',
		],
		'mirror' => [
			'kind' => 'bool',
		],
		'shimmer' => [
			'kind' => 'bool',
		],
		'fade' => [
			'kind' => 'number',
		],
		'grain' => [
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
		'pulseOnClick' => [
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
