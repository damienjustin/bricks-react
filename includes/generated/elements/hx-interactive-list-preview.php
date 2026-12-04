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
		'hx_motion' => 'Motion',
	],
	'controls' => [
		'imageSize' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Image size',
			'description' => 'Scale multiplier for the hover preview image.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.5,
			'max' => 2,
			'inline' => true,
			'default' => 1,
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Duration',
			'description' => 'Preview image reveal and hide duration.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.1,
			'max' => 2,
			'inline' => true,
			'default' => 0.6,
		],
		'smoothness' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Smoothness',
			'description' => 'Highlight and row text transition smoothing duration.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.05,
			'max' => 1.5,
			'inline' => true,
			'default' => 0.35,
		],
		'lerp' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Lerp',
			'description' => 'Pointer-follow smoothing amount; higher values track faster.',
			'type' => 'number',
			'step' => 0.01,
			'min' => 0.02,
			'max' => 1,
			'inline' => true,
			'default' => 0.18,
		],
	],
	'props' => [
		'imageSize' => [
			'kind' => 'number',
		],
		'duration' => [
			'kind' => 'number',
		],
		'smoothness' => [
			'kind' => 'number',
		],
		'lerp' => [
			'kind' => 'number',
		],
	],
];
