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
		'quantity' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Quantity',
			'type' => 'number',
			'step' => 1,
			'min' => 1,
			'max' => 999,
			'inline' => true,
			'default' => 1,
		],
		'showQuantity' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Quantity stepper',
			'type' => 'checkbox',
			'inline' => true,
		],
		'label' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Label',
			'description' => 'Empty: WooCommerce wording, in the language of the site.',
			'placeholder' => 'Add to cart',
			'type' => 'text',
		],
		'addedLabel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Added label',
			'placeholder' => 'Added',
			'type' => 'text',
		],
		'optionsLabel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Variable products label',
			'description' => 'Variable products link to their page.',
			'placeholder' => 'Choose options',
			'type' => 'text',
		],
		'icon' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Icon',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'fullWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Full width',
			'type' => 'checkbox',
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
		'quantity' => [
			'kind' => 'number',
		],
		'showQuantity' => [
			'kind' => 'bool',
		],
		'label' => [
			'kind' => 'text',
		],
		'addedLabel' => [
			'kind' => 'text',
		],
		'optionsLabel' => [
			'kind' => 'text',
		],
		'icon' => [
			'kind' => 'bool',
		],
		'fullWidth' => [
			'kind' => 'bool',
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
			'key' => 'button',
			'label' => 'Button',
			'type' => 'box',
		],
	],
];
