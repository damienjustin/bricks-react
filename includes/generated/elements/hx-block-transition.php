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
		'hx_behavior' => 'Behavior',
		'hx_grid' => 'Grid',
		'hx_surface' => 'Surface',
		'hx_motion' => 'Motion',
	],
	'controls' => [
		'enableContentShift' => [
			'tab' => 'content',
			'group' => 'hx_behavior',
			'label' => 'Enable content shift',
			'description' => 'Adds content scale/blur during the transition.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'rows' => [
			'tab' => 'content',
			'group' => 'hx_grid',
			'label' => 'Rows',
			'description' => 'Number of block rows.',
			'type' => 'number',
			'step' => 1,
			'min' => 2,
			'max' => 12,
			'inline' => true,
			'default' => 5,
		],
		'color' => [
			'tab' => 'content',
			'group' => 'hx_surface',
			'label' => 'Color',
			'description' => 'Transition block color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#000000',
			],
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Duration',
			'description' => 'Duration multiplier for the cover and reveal block animations.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.25,
			'max' => 3,
			'inline' => true,
			'default' => 1,
		],
	],
	'props' => [
		'enableContentShift' => [
			'kind' => 'bool',
		],
		'rows' => [
			'kind' => 'number',
		],
		'color' => [
			'kind' => 'color',
		],
		'duration' => [
			'kind' => 'number',
		],
	],
];
