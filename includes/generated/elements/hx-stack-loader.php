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
		'hx_controls' => 'Controls',
		'hx_motion' => 'Motion',
		'hx_style' => 'Style',
	],
	'controls' => [
		'imageSize' => [
			'tab' => 'content',
			'group' => 'hx_controls',
			'label' => 'Image size',
			'description' => 'Scale multiplier for the loader image stack.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.5,
			'max' => 2.5,
			'inline' => true,
			'default' => 1,
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Duration',
			'description' => 'Global duration multiplier for the loader animation.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.25,
			'max' => 3,
			'inline' => true,
			'default' => 1,
		],
		'fadeOutDuration' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Fade out duration',
			'description' => 'Duration of the final image and loader fade-out.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.1,
			'max' => 3,
			'inline' => true,
			'default' => 0.8,
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Background color',
			'description' => 'Loader background color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#fcfcfc',
			],
		],
	],
	'props' => [
		'imageSize' => [
			'kind' => 'number',
		],
		'duration' => [
			'kind' => 'number',
		],
		'fadeOutDuration' => [
			'kind' => 'number',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
	],
];
