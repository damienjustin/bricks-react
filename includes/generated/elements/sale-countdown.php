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
	],
	'controls' => [
		'product' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Product ID',
			'description' => '0: the product of the page, or of the query loop the element sits in.',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 9999999,
			'inline' => true,
			'default' => 0,
		],
		'date' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'End date',
			'description' => 'Empty: the end of the product\'s scheduled sale price.',
			'placeholder' => '2026-12-31 23:59',
			'type' => 'text',
		],
		'label' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Label',
			'description' => 'Empty: WooCommerce wording, in the language of the site.',
			'placeholder' => 'Offer ends in',
			'type' => 'text',
		],
		'variant' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Style',
			'type' => 'select',
			'options' => [
				'boxes' => 'Boxes',
				'inline' => 'Inline',
			],
			'inline' => true,
			'default' => 'boxes',
		],
		'showDays' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Days',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'showSeconds' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Seconds',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'boxColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Box color',
			'type' => 'color',
			'inline' => true,
		],
		'accent' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Accent (buttons)',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#111111',
			],
		],
		'accentText' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Text on accent',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'border' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Border color',
			'description' => 'Empty: a light tint of the text color.',
			'type' => 'color',
			'inline' => true,
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Corner radius (px)',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 40,
			'inline' => true,
			'default' => 12,
		],
	],
	'props' => [
		'product' => [
			'kind' => 'number',
		],
		'date' => [
			'kind' => 'text',
		],
		'label' => [
			'kind' => 'text',
		],
		'variant' => [
			'kind' => 'select',
		],
		'showDays' => [
			'kind' => 'bool',
		],
		'showSeconds' => [
			'kind' => 'bool',
		],
		'boxColor' => [
			'kind' => 'color',
		],
		'accent' => [
			'kind' => 'color',
		],
		'accentText' => [
			'kind' => 'color',
		],
		'border' => [
			'kind' => 'color',
		],
		'radius' => [
			'kind' => 'number',
		],
	],
	'parts' => [
		[
			'key' => 'label',
			'label' => 'Label',
			'type' => 'text',
		],
		[
			'key' => 'box',
			'label' => 'Boxes',
			'type' => 'surface',
		],
	],
];
