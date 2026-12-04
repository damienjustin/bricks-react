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
		'rbbContent' => 'Content',
		'rbbAppearance' => 'Appearance',
		'rbbAnimation' => 'Animation',
	],
	'controls' => [
		'image' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Image',
			'type' => 'image',
		],
		'alt' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Alt text',
			'type' => 'text',
		],
		'strength' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Strength (%)',
			'description' => 'How far the picture drifts inside its frame.',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 60,
			'inline' => true,
			'default' => 20,
		],
		'zoom' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Zoom',
			'type' => 'number',
			'step' => 0.05,
			'min' => 1,
			'max' => 2,
			'inline' => true,
			'default' => 1,
		],
		'ratio' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Aspect ratio',
			'type' => 'select',
			'options' => [
				'16/9' => '16/9',
				'21/9' => '21/9',
				'3/2' => '3/2',
				'4/3' => '4/3',
				'1/1' => '1/1',
				'4/5' => '4/5',
				'3/4' => '3/4',
			],
			'inline' => true,
			'default' => '16/9',
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius (px)',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 200,
			'inline' => true,
			'default' => 12,
		],
	],
	'props' => [
		'image' => [
			'kind' => 'image',
		],
		'alt' => [
			'kind' => 'text',
		],
		'strength' => [
			'kind' => 'number',
		],
		'zoom' => [
			'kind' => 'number',
		],
		'ratio' => [
			'kind' => 'select',
		],
		'radius' => [
			'kind' => 'number',
		],
	],
	'parts' => [
		[
			'key' => 'frame',
			'label' => 'Frame',
			'type' => 'surface',
			'selector' => '.pi',
		],
	],
];
