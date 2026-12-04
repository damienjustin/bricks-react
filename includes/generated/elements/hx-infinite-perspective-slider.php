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
		'hx_motion' => 'Motion',
	],
	'controls' => [
		'cardWidth' => [
			'tab' => 'content',
			'group' => 'hx_layout',
			'label' => 'Card width',
			'description' => 'Desktop card width.',
			'type' => 'number',
			'step' => 1,
			'min' => 160,
			'max' => 560,
			'inline' => true,
			'default' => 320,
		],
		'cardGap' => [
			'tab' => 'content',
			'group' => 'hx_layout',
			'label' => 'Card gap',
			'description' => 'Spacing between cards.',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 160,
			'inline' => true,
			'default' => 24,
		],
		'perspective' => [
			'tab' => 'content',
			'group' => 'hx_layout',
			'label' => 'Perspective',
			'description' => '3D perspective depth.',
			'type' => 'number',
			'step' => 50,
			'min' => 600,
			'max' => 5000,
			'inline' => true,
			'default' => 2200,
		],
		'scrollSpeed' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Scroll speed',
			'description' => 'Scroll and drag movement multiplier.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.1,
			'max' => 3,
			'inline' => true,
			'default' => 1,
		],
		'scrollLerp' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Scroll lerp',
			'description' => 'How quickly the slider catches its target.',
			'type' => 'number',
			'step' => 0.01,
			'min' => 0.02,
			'max' => 0.4,
			'inline' => true,
			'default' => 0.1,
		],
		'maxRotation' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Max rotation',
			'description' => 'Maximum card tilt angle.',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 89,
			'inline' => true,
			'default' => 80,
		],
	],
	'props' => [
		'cardWidth' => [
			'kind' => 'number',
		],
		'cardGap' => [
			'kind' => 'number',
		],
		'perspective' => [
			'kind' => 'number',
		],
		'scrollSpeed' => [
			'kind' => 'number',
		],
		'scrollLerp' => [
			'kind' => 'number',
		],
		'maxRotation' => [
			'kind' => 'number',
		],
	],
];
