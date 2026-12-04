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
		'bgColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Bg color',
			'description' => 'Background color of the section.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Text color',
			'description' => 'Color of the section text.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#000000',
			],
		],
		'translateX' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Translate x',
			'description' => 'Image parallax travel as a percentage of the image width. Each image starts at -translateX% and scrolls to +translateX%.',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 50,
			'inline' => true,
			'default' => 30,
		],
		'cardGap' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Card gap',
			'description' => 'Gap between industry cards, in vw.',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 30,
			'inline' => true,
			'default' => 15,
		],
	],
	'props' => [
		'bgColor' => [
			'kind' => 'color',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'translateX' => [
			'kind' => 'number',
		],
		'cardGap' => [
			'kind' => 'number',
		],
	],
];
