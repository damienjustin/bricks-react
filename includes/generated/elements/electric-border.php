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
						'text' => 'Electric border',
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
			'description' => 'Color of the current. The strands burn whiter at their core.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#7df9ff',
			],
		],
		'glowColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow color',
			'description' => 'Color of the glow around the strands. Defaults to color.',
			'type' => 'color',
			'inline' => true,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'How fast the current crackles and moves.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'chaos' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Chaos',
			'description' => 'How jagged the strands are, from 0 to 2.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'spread' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Spread',
			'description' => 'How far the strands wander from the edge, from 0 to 2.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'thickness' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Thickness',
			'description' => 'Thickness of the strands, in px.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.5,
		],
		'strands' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Strands',
			'description' => 'Number of strands running along the edge, from 1 to 6.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 3,
		],
		'glow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow',
			'description' => 'Strength of the glow around the border.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'intensity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Intensity',
			'description' => 'Overall brightness of the current.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.8,
		],
		'arcs' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Arcs',
			'description' => 'How often sparks leap off the border. 0 turns them off.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 1,
		],
		'flicker' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Flicker',
			'description' => 'How much the current flickers, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'borderRadius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Border radius',
			'description' => 'Corner radius of the border, in px. Match it to your content.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 24,
		],
		'offset' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Offset',
			'description' => 'Moves the border outward from the edge of the content, in px. Negative values move it inward.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'active' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Active',
			'description' => 'Powers the border on or off. Turning it on sends the current racing around the edge again.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'The current races around the edge from the top when the border mounts.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'interactive' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Interactive',
			'description' => 'The current surges near the cursor and clicks send a jolt around the edge.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'cursorRadius' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Cursor radius',
			'description' => 'Size of the area around the cursor where the current surges, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 90,
		],
		'theme' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Theme',
			'description' => 'Glowing light for dark pages, or crisp ink with a white core for light ones.',
			'type' => 'select',
			'options' => [
				'dark' => 'Dark',
				'light' => 'Light',
			],
			'inline' => true,
			'default' => 'dark',
		],
	],
	'props' => [
		'color' => [
			'kind' => 'color',
		],
		'glowColor' => [
			'kind' => 'color',
		],
		'speed' => [
			'kind' => 'number',
		],
		'chaos' => [
			'kind' => 'number',
		],
		'spread' => [
			'kind' => 'number',
		],
		'thickness' => [
			'kind' => 'number',
		],
		'strands' => [
			'kind' => 'number',
		],
		'glow' => [
			'kind' => 'number',
		],
		'intensity' => [
			'kind' => 'number',
		],
		'arcs' => [
			'kind' => 'number',
		],
		'flicker' => [
			'kind' => 'number',
		],
		'borderRadius' => [
			'kind' => 'number',
		],
		'offset' => [
			'kind' => 'number',
		],
		'active' => [
			'kind' => 'bool',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'interactive' => [
			'kind' => 'bool',
		],
		'cursorRadius' => [
			'kind' => 'number',
		],
		'theme' => [
			'kind' => 'select',
		],
	],
];
