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
		'hx_grid' => 'Grid',
		'hx_surface' => 'Surface',
	],
	'controls' => [
		'duration' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Duration',
			'description' => 'Duration multiplier for the chess grid sweep.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.25,
			'max' => 3,
			'inline' => true,
			'default' => 1,
		],
		'gridSize' => [
			'tab' => 'content',
			'group' => 'hx_grid',
			'label' => 'Grid size',
			'description' => 'Grid density used to derive transition columns and responsive rows.',
			'type' => 'number',
			'step' => 1,
			'min' => 4,
			'max' => 16,
			'inline' => true,
			'default' => 8,
		],
		'color' => [
			'tab' => 'content',
			'group' => 'hx_surface',
			'label' => 'Color',
			'description' => 'Chess grid block color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ff5f00',
			],
		],
	],
	'props' => [
		'duration' => [
			'kind' => 'number',
		],
		'gridSize' => [
			'kind' => 'number',
		],
		'color' => [
			'kind' => 'color',
		],
	],
];
