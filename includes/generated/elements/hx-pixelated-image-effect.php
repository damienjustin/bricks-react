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
		'rbbContent' => 'Content',
	],
	'controls' => [
		'src' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Image',
			'description' => 'Image source URL.',
			'type' => 'image',
			'default' => [
				'url' => 'https://picsum.photos/seed/v02/1600/1200',
				'external' => true,
			],
		],
		'pixelSize' => [
			'tab' => 'content',
			'group' => 'hx_controls',
			'label' => 'Pixel size',
			'description' => 'Baseline pixel size for the SVG pixelation filter.',
			'type' => 'number',
			'step' => 1,
			'min' => 1,
			'max' => 64,
			'inline' => true,
			'default' => 16,
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Duration',
			'description' => 'Smoothing duration for pixel-size changes.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 2,
			'inline' => true,
			'default' => 0.25,
		],
		'alt' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Alt',
			'type' => 'text',
		],
	],
	'props' => [
		'src' => [
			'kind' => 'image',
		],
		'pixelSize' => [
			'kind' => 'number',
		],
		'duration' => [
			'kind' => 'number',
		],
		'alt' => [
			'kind' => 'text',
		],
	],
];
