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
		'rbbInteraction' => 'Interaction',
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
			'placeholder' => 'Add to cart',
			'type' => 'text',
		],
		'optionsLabel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Label before options are chosen',
			'placeholder' => 'Choose options',
			'type' => 'text',
		],
		'showImage' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Picture',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'showPrice' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Price',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'position' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Position',
			'type' => 'select',
			'options' => [
				'bottom' => 'Bottom',
				'top' => 'Top',
			],
			'inline' => true,
			'default' => 'bottom',
		],
		'hideOnDesktop' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Phones and tablets only',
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
		'optionsLabel' => [
			'kind' => 'text',
		],
		'showImage' => [
			'kind' => 'bool',
		],
		'showPrice' => [
			'kind' => 'bool',
		],
		'position' => [
			'kind' => 'select',
		],
		'hideOnDesktop' => [
			'kind' => 'bool',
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
			'key' => 'bar',
			'label' => 'Bar',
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
		[
			'key' => 'button',
			'label' => 'Button',
			'type' => 'box',
		],
	],
];
