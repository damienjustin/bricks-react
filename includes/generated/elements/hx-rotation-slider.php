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
		'hx_motion' => 'Motion',
		'hx_style' => 'Style',
	],
	'controls' => [
		'rotationAmount' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Rotation amount',
			'description' => 'How far each card rotates as it scrolls past.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 2,
			'inline' => true,
			'default' => 1,
		],
		'verticalDrift' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Vertical drift',
			'description' => 'How far each card drifts vertically as it scrolls past.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 2,
			'inline' => true,
			'default' => 1,
		],
		'scrollSmoothing' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Scroll smoothing',
			'description' => 'Scroll lag on the track; higher is smoother.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 3,
			'inline' => true,
			'default' => 1,
		],
		'perspective' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Perspective',
			'description' => 'Perspective depth in pixels; lower looks deeper.',
			'type' => 'number',
			'step' => 50,
			'min' => 400,
			'max' => 3000,
			'inline' => true,
			'default' => 1200,
		],
		'showCaptions' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Show captions',
			'description' => 'Shows the text caption overlay on each card.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Text color',
			'description' => 'Color of the card caption text.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
	],
	'props' => [
		'rotationAmount' => [
			'kind' => 'number',
		],
		'verticalDrift' => [
			'kind' => 'number',
		],
		'scrollSmoothing' => [
			'kind' => 'number',
		],
		'perspective' => [
			'kind' => 'number',
		],
		'showCaptions' => [
			'kind' => 'bool',
		],
		'textColor' => [
			'kind' => 'color',
		],
	],
];
