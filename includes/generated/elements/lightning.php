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
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'Color of the lightning. The hottest parts glow white.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#4d6bff',
			],
		],
		'bolts' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Bolts',
			'description' => 'How many bolts to draw, from 1 to 4.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'spread' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Spread',
			'description' => 'Space between bolts when there is more than one.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'branches' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Branches',
			'description' => 'How many side branches split off and flash along the bolts, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'xOffset' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'X offset',
			'description' => 'Moves the bolts sideways.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'angle' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Angle',
			'description' => 'Tilts the bolts, in degrees. 90 runs them across.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'size' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Size',
			'description' => 'Scale of the jagged path. Higher is more crooked.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'thickness' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Thickness',
			'description' => 'Thickness of the bright core.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'glow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow',
			'description' => 'How far the glow spreads around the bolts.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'intensity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Intensity',
			'description' => 'Overall brightness.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'How fast the bolts crawl. The motion loops seamlessly every 10 seconds at 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'flicker' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Flicker',
			'description' => 'Strength of the flicker and sudden flashes, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'mouseInteraction' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse interaction',
			'description' => 'Bolts bend toward the cursor, crackle and grow extra branches near it.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'mouseStrength' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse strength',
			'description' => 'How strongly the bolts bend toward the cursor.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'clickStrike' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click strike',
			'description' => 'Clicking calls down a bolt that strikes the spot and briefly flashes the others.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Lets the bolts descend from the top on first load.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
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
		'lightMode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Light mode',
			'description' => 'Draws the lightning as crisp ink strokes for light backgrounds.',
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
		'color' => [
			'kind' => 'color',
		],
		'bolts' => [
			'kind' => 'number',
		],
		'spread' => [
			'kind' => 'number',
		],
		'branches' => [
			'kind' => 'number',
		],
		'xOffset' => [
			'kind' => 'number',
		],
		'angle' => [
			'kind' => 'number',
		],
		'size' => [
			'kind' => 'number',
		],
		'thickness' => [
			'kind' => 'number',
		],
		'glow' => [
			'kind' => 'number',
		],
		'intensity' => [
			'kind' => 'number',
		],
		'speed' => [
			'kind' => 'number',
		],
		'flicker' => [
			'kind' => 'number',
		],
		'mouseInteraction' => [
			'kind' => 'bool',
		],
		'mouseStrength' => [
			'kind' => 'number',
		],
		'clickStrike' => [
			'kind' => 'bool',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'fade' => [
			'kind' => 'number',
		],
		'opacity' => [
			'kind' => 'number',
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
