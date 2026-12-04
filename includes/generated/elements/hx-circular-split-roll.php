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
		'hx_text' => 'Text',
	],
	'controls' => [
		'radius' => [
			'tab' => 'content',
			'group' => 'hx_layout',
			'label' => 'Radius',
			'description' => 'Radius of both rotating rings.',
			'type' => 'number',
			'step' => 10,
			'min' => 100,
			'max' => 900,
			'inline' => true,
			'default' => 500,
		],
		'cardSize' => [
			'tab' => 'content',
			'group' => 'hx_layout',
			'label' => 'Card size',
			'description' => 'Size of the right-rail image cards.',
			'type' => 'number',
			'step' => 1,
			'min' => 80,
			'max' => 420,
			'inline' => true,
			'default' => 205,
		],
		'textSideScale' => [
			'tab' => 'content',
			'group' => 'hx_text',
			'label' => 'Text side scale',
			'description' => 'Title scale away from the center.',
			'type' => 'number',
			'step' => 0.02,
			'min' => 0.1,
			'max' => 1.5,
			'inline' => true,
			'default' => 0.68,
		],
		'textSideOpacity' => [
			'tab' => 'content',
			'group' => 'hx_text',
			'label' => 'Text side opacity',
			'description' => 'Title opacity away from the center.',
			'type' => 'number',
			'step' => 0.02,
			'min' => 0,
			'max' => 1,
			'inline' => true,
			'default' => 0.18,
		],
	],
	'props' => [
		'radius' => [
			'kind' => 'number',
		],
		'cardSize' => [
			'kind' => 'number',
		],
		'textSideScale' => [
			'kind' => 'number',
		],
		'textSideOpacity' => [
			'kind' => 'number',
		],
	],
];
