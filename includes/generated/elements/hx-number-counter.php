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
		'duration' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Duration',
			'description' => 'Digit roll duration in seconds for all three counters.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.2,
			'max' => 4,
			'inline' => true,
			'default' => 1.5,
		],
		'stagger' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Stagger',
			'description' => 'Delay between digit columns in seconds for all three counters.',
			'type' => 'number',
			'step' => 0.01,
			'min' => 0,
			'max' => 0.5,
			'inline' => true,
			'default' => 0.1,
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Text color',
			'description' => 'Counter text color for all three counters.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#021a54',
			],
		],
	],
	'props' => [
		'duration' => [
			'kind' => 'number',
		],
		'stagger' => [
			'kind' => 'number',
		],
		'textColor' => [
			'kind' => 'color',
		],
	],
];
