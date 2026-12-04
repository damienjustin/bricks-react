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
		'label' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Button label',
			'description' => 'Empty: WooCommerce wording, in the language of the site.',
			'placeholder' => 'Quick view',
			'type' => 'text',
		],
		'style' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Button style',
			'type' => 'select',
			'options' => [
				'button' => 'Button',
				'icon' => 'Icon',
			],
			'inline' => true,
			'default' => 'button',
		],
		'addLabel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Add to cart label',
			'placeholder' => 'Add to cart',
			'type' => 'text',
		],
		'detailsLabel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Product page link',
			'placeholder' => 'View details',
			'type' => 'text',
		],
		'overlayColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Page overlay',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'rgb' => 'rgba(0, 0, 0, 0.45)',
			],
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
		'background' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Text color',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#111111',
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
		'label' => [
			'kind' => 'text',
		],
		'style' => [
			'kind' => 'select',
		],
		'addLabel' => [
			'kind' => 'text',
		],
		'detailsLabel' => [
			'kind' => 'text',
		],
		'overlayColor' => [
			'kind' => 'color',
		],
		'accent' => [
			'kind' => 'color',
		],
		'accentText' => [
			'kind' => 'color',
		],
		'background' => [
			'kind' => 'color',
		],
		'color' => [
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
		[
			'key' => 'dialog',
			'label' => 'Window',
			'type' => 'surface',
		],
		[
			'key' => 'name',
			'label' => 'Product name',
			'type' => 'text',
		],
		[
			'key' => 'price',
			'label' => 'Price',
			'type' => 'text',
		],
	],
];
