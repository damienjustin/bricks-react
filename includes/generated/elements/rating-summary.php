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
		'showBars' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Bars per star',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'linkReviews' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Link to the reviews',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'hideEmpty' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Hide without reviews',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'starColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Star color',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5a524',
			],
		],
		'barColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Bar color',
			'description' => 'Empty: the star color.',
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
		'showBars' => [
			'kind' => 'bool',
		],
		'linkReviews' => [
			'kind' => 'bool',
		],
		'hideEmpty' => [
			'kind' => 'bool',
		],
		'starColor' => [
			'kind' => 'color',
		],
		'barColor' => [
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
			'key' => 'average',
			'label' => 'Average',
			'type' => 'text',
		],
		[
			'key' => 'bar',
			'label' => 'Bars',
			'type' => 'surface',
		],
	],
];
