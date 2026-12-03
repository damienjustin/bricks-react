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
		'shardColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shard color',
			'description' => 'Main color of the shards.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#896abd',
			],
		],
		'accentColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Accent color',
			'description' => 'Color of the light the shards catch, their rim light and the markers.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#a855f7',
			],
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background color',
			'description' => 'Fills the canvas behind the shards. Transparent lets the page show through.',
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
			'description' => 'Draws the shards as soft tinted glass for light backgrounds.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'placement' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Placement',
			'description' => 'Where the ribbons flow: across the whole view, down one side, or in a ring around the center.',
			'type' => 'select',
			'options' => [
				'full' => 'Full',
				'left' => 'Left',
				'right' => 'Right',
				'center' => 'Center',
			],
			'inline' => true,
			'default' => 'full',
		],
		'material' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Material',
			'description' => 'Surface of the shards: thick glass that catches light along its edges, or polished chrome.',
			'type' => 'select',
			'options' => [
				'glass' => 'Glass',
				'chrome' => 'Chrome',
			],
			'inline' => true,
			'default' => 'glass',
		],
		'markers' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Markers',
			'description' => 'Survey markers floating at each depth. A few blink, and the one nearest the cursor gets a target frame.',
			'type' => 'select',
			'options' => [
				'plus' => 'Plus',
				'dots' => 'Dots',
				'none' => 'None',
			],
			'inline' => true,
			'default' => 'plus',
		],
		'count' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Count',
			'description' => 'Number of shards across all the ribbons.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 1300,
		],
		'shardSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shard size',
			'description' => 'Size of the shards.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'spread' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Spread',
			'description' => 'Width of the ribbons.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'twist' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Twist',
			'description' => 'How much the ribbons twist along their length.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'billow' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Billow',
			'description' => 'How much the ribbons ripple like silk.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'How fast the shards flow.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'scale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Scale',
			'description' => 'Zoom of the whole scene.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'depthOfField' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Depth of field',
			'description' => 'How soft the farther ribbons get. 0 keeps everything sharp.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.75,
		],
		'glow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow',
			'description' => 'Soft bloom around the brightest glints.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.35,
		],
		'grain' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Grain',
			'description' => 'Film grain on the shards. 0 turns it off.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.06,
		],
		'vignette' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Vignette',
			'description' => 'Fades everything out toward the edges of the frame. 0 runs edge to edge.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.3,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'The ribbons draw in from the left, front to back, on mount.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'mouseInteraction' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse interaction',
			'description' => 'The cursor parts the shards it passes through and leans the camera toward it.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'mouseStrength' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse strength',
			'description' => 'How strongly the cursor parts the shards.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'parallax' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Parallax',
			'description' => 'How far the camera leans toward the cursor.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'pulseOnClick' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Pulse on click',
			'description' => 'Clicking sends a ring of light out through every depth, flipping the shards it passes.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'holdToGather' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Hold to gather',
			'description' => 'Pressing and holding gathers nearby shards into a swirl that scatters back on release.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'paused' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Paused',
			'description' => 'Freezes the flow.',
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
		'shardColor' => [
			'kind' => 'color',
		],
		'accentColor' => [
			'kind' => 'color',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
		'lightMode' => [
			'kind' => 'bool',
		],
		'placement' => [
			'kind' => 'select',
		],
		'material' => [
			'kind' => 'select',
		],
		'markers' => [
			'kind' => 'select',
		],
		'count' => [
			'kind' => 'number',
		],
		'shardSize' => [
			'kind' => 'number',
		],
		'spread' => [
			'kind' => 'number',
		],
		'twist' => [
			'kind' => 'number',
		],
		'billow' => [
			'kind' => 'number',
		],
		'speed' => [
			'kind' => 'number',
		],
		'scale' => [
			'kind' => 'number',
		],
		'depthOfField' => [
			'kind' => 'number',
		],
		'glow' => [
			'kind' => 'number',
		],
		'grain' => [
			'kind' => 'number',
		],
		'vignette' => [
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
		'parallax' => [
			'kind' => 'number',
		],
		'pulseOnClick' => [
			'kind' => 'bool',
		],
		'holdToGather' => [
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
