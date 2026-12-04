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
		'hx_style' => 'Style',
		'hx_shader' => 'Shader',
	],
	'controls' => [
		'bgColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Bg color',
			'description' => 'Page background color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5f5f0',
			],
		],
		'gridSize' => [
			'tab' => 'content',
			'group' => 'hx_shader',
			'label' => 'Grid size',
			'description' => 'Pixel-dissolve shader\'s grid cell size, in px.',
			'type' => 'number',
			'step' => 1,
			'min' => 2,
			'max' => 64,
			'inline' => true,
			'default' => 16,
		],
		'numSlices' => [
			'tab' => 'content',
			'group' => 'hx_shader',
			'label' => 'Num slices',
			'description' => 'Number of horizontal slices the pixel-wipe transition is split into.',
			'type' => 'number',
			'step' => 1,
			'min' => 2,
			'max' => 128,
			'inline' => true,
			'default' => 32,
		],
		'canvasSize' => [
			'tab' => 'content',
			'group' => 'hx_shader',
			'label' => 'Canvas size',
			'description' => 'Size (px) of the central transitioning canvas panel on desktop - mobile/tablet sizes scale proportionally.',
			'type' => 'number',
			'step' => 1,
			'min' => 200,
			'max' => 900,
			'inline' => true,
			'default' => 599,
		],
	],
	'props' => [
		'bgColor' => [
			'kind' => 'color',
		],
		'gridSize' => [
			'kind' => 'number',
		],
		'numSlices' => [
			'kind' => 'number',
		],
		'canvasSize' => [
			'kind' => 'number',
		],
	],
];
