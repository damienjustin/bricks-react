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
		'showLabel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Show the label',
			'type' => 'checkbox',
			'inline' => true,
		],
		'label' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Label',
			'description' => 'Empty: WooCommerce wording, in the language of the site.',
			'placeholder' => 'Add to wishlist',
			'type' => 'text',
		],
		'savedLabel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Saved label',
			'placeholder' => 'Remove from wishlist',
			'type' => 'text',
		],
		'size' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Icon size (px)',
			'type' => 'number',
			'step' => 1,
			'min' => 12,
			'max' => 60,
			'inline' => true,
			'default' => 22,
		],
		'activeColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Saved color',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#e5484d',
			],
		],
	],
	'props' => [
		'product' => [
			'kind' => 'number',
		],
		'showLabel' => [
			'kind' => 'bool',
		],
		'label' => [
			'kind' => 'text',
		],
		'savedLabel' => [
			'kind' => 'text',
		],
		'size' => [
			'kind' => 'number',
		],
		'activeColor' => [
			'kind' => 'color',
		],
	],
	'parts' => [
		[
			'key' => 'button',
			'label' => 'Button',
			'type' => 'box',
		],
	],
];
