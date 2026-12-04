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
			'description' => 'Line colors. They flow along the lines as the tunnel moves.',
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
						'hex' => '#f2f5ff',
					],
					'label' => '#f2f5ff',
				],
				[
					'id' => 'rbb1',
					'color' => [
						'hex' => '#7fb2ff',
					],
					'label' => '#7fb2ff',
				],
				[
					'id' => 'rbb2',
					'color' => [
						'hex' => '#2f6bff',
					],
					'label' => '#2f6bff',
				],
			],
		],
		'colorSpread' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Color spread',
			'description' => 'How quickly the colors change along the depth of the tunnel.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'colorSpeed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Color speed',
			'description' => 'How fast the colors cycle on their own.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.15,
		],
		'lines' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Lines',
			'description' => 'Number of lines in each layer.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 5,
		],
		'layers' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Layers',
			'description' => 'Number of line layers at different depths, from 1 to 4. Deeper layers are thinner and dimmer.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 3,
		],
		'twist' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Twist',
			'description' => 'How tightly the lines wind around the center.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'direction' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Direction',
			'description' => 'Which way the lines curl and turn.',
			'type' => 'select',
			'options' => [
				'clockwise' => 'Clockwise',
				'counterclockwise' => 'Counterclockwise',
			],
			'inline' => true,
			'default' => 'clockwise',
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'How fast you travel through the tunnel. Negative values travel backwards.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'spin' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Spin',
			'description' => 'Rotation speed of the spiral. Inner layers turn faster than outer ones.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.2,
		],
		'thickness' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Thickness',
			'description' => 'Line thickness. Lines stay thicker near the edges and thinner toward the center.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'warp' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Warp',
			'description' => 'How much the lines ripple as they wind inward.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'streaks' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Streaks',
			'description' => 'Strength of the bright streaks that race along the lines.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'depth' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Depth',
			'description' => 'How far into the tunnel the lines stay visible before fading out.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'blur' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Blur',
			'description' => 'Softens the lines closest to the viewer, like a shallow depth of field.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.35,
		],
		'glow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow',
			'description' => 'Strength of the bloom around the brightest lines.',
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
		'grain' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Grain',
			'description' => 'Amount of film grain.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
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
		'variation' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Variation',
			'description' => 'Picks a different arrangement of lines, colors and streaks.',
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
			'description' => 'Lines emerge from the center and rush outward when the effect first appears.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'mouseInteraction' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse interaction',
			'description' => 'Lines near the cursor brighten and gently bend in its wake, then settle back.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'mouseStrength' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse strength',
			'description' => 'How strongly the lines react to the cursor.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'clickBurst' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click burst',
			'description' => 'A click sends a wave of light out of the tunnel and briefly speeds everything up.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'lightMode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Light mode',
			'description' => 'Draws the lines as ink for light backgrounds.',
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
		'colors' => [
			'kind' => 'colors',
		],
		'colorSpread' => [
			'kind' => 'number',
		],
		'colorSpeed' => [
			'kind' => 'number',
		],
		'lines' => [
			'kind' => 'number',
		],
		'layers' => [
			'kind' => 'number',
		],
		'twist' => [
			'kind' => 'number',
		],
		'direction' => [
			'kind' => 'select',
		],
		'speed' => [
			'kind' => 'number',
		],
		'spin' => [
			'kind' => 'number',
		],
		'thickness' => [
			'kind' => 'number',
		],
		'warp' => [
			'kind' => 'number',
		],
		'streaks' => [
			'kind' => 'number',
		],
		'depth' => [
			'kind' => 'number',
		],
		'blur' => [
			'kind' => 'number',
		],
		'glow' => [
			'kind' => 'number',
		],
		'brightness' => [
			'kind' => 'number',
		],
		'grain' => [
			'kind' => 'number',
		],
		'fade' => [
			'kind' => 'number',
		],
		'variation' => [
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
		'clickBurst' => [
			'kind' => 'bool',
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
