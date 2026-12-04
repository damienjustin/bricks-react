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
		'hx_layout' => 'Layout',
		'hx_behavior' => 'Behavior',
		'hx_controls' => 'Controls',
		'hx_motion' => 'Motion',
		'hx_style' => 'Style',
		'rbbAppearance' => 'Appearance',
	],
	'controls' => [
		'cardWidth' => [
			'tab' => 'content',
			'group' => 'hx_layout',
			'label' => 'Card width',
			'description' => 'Width of each card in pixels.',
			'type' => 'number',
			'step' => 4,
			'min' => 160,
			'max' => 420,
			'inline' => true,
			'default' => 280,
		],
		'cardHeight' => [
			'tab' => 'content',
			'group' => 'hx_layout',
			'label' => 'Card height',
			'description' => 'Height of each card in pixels.',
			'type' => 'number',
			'step' => 4,
			'min' => 200,
			'max' => 520,
			'inline' => true,
			'default' => 360,
		],
		'overlap' => [
			'tab' => 'content',
			'group' => 'hx_layout',
			'label' => 'Overlap',
			'description' => 'Horizontal overlap between resting cards in pixels.',
			'type' => 'number',
			'step' => 2,
			'min' => 0,
			'max' => 200,
			'inline' => true,
			'default' => 96,
		],
		'pushDistance' => [
			'tab' => 'content',
			'group' => 'hx_behavior',
			'label' => 'Push distance',
			'description' => 'Distance neighboring cards are pushed aside on hover.',
			'type' => 'number',
			'step' => 5,
			'min' => 100,
			'max' => 400,
			'inline' => true,
			'default' => 235,
		],
		'hoverLift' => [
			'tab' => 'content',
			'group' => 'hx_behavior',
			'label' => 'Hover lift',
			'description' => 'Vertical lift applied to the hovered card in pixels.',
			'type' => 'number',
			'step' => 2,
			'min' => 0,
			'max' => 100,
			'inline' => true,
			'default' => 30,
		],
		'spread' => [
			'tab' => 'content',
			'group' => 'hx_controls',
			'label' => 'Spread',
			'description' => 'Distance cards spread while hovered.',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 72,
			'inline' => true,
			'default' => 24,
		],
		'rotation' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Rotation',
			'description' => 'Rotation amount applied to stacked items.',
			'type' => 'number',
			'step' => 1,
			'min' => -180,
			'max' => 180,
			'inline' => true,
			'default' => 7,
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Duration',
			'description' => 'Hover animation duration.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 5,
			'inline' => true,
			'default' => 0.35,
		],
		'borderColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Border color',
			'description' => 'Border color shown around the active card. Transparent by default.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'raw' => 'transparent',
			],
		],
		'accentColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Accent color',
			'type' => 'color',
			'inline' => true,
		],
	],
	'props' => [
		'cardWidth' => [
			'kind' => 'number',
		],
		'cardHeight' => [
			'kind' => 'number',
		],
		'overlap' => [
			'kind' => 'number',
		],
		'pushDistance' => [
			'kind' => 'number',
		],
		'hoverLift' => [
			'kind' => 'number',
		],
		'spread' => [
			'kind' => 'number',
		],
		'rotation' => [
			'kind' => 'number',
		],
		'duration' => [
			'kind' => 'number',
		],
		'borderColor' => [
			'kind' => 'color',
		],
		'accentColor' => [
			'kind' => 'color',
		],
	],
];
