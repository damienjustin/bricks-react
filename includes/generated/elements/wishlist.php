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
		'showTitle' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Title',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'title' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Title',
			'description' => 'Empty: WooCommerce wording, in the language of the site.',
			'placeholder' => 'Wishlist',
			'type' => 'text',
		],
		'emptyText' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Empty text',
			'placeholder' => 'Your wishlist is empty.',
			'type' => 'text',
		],
		'shopLabel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Shop link',
			'placeholder' => 'Continue shopping',
			'type' => 'text',
		],
		'addLabel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Add to cart label',
			'placeholder' => 'Add to cart',
			'type' => 'text',
		],
		'columns' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Columns',
			'type' => 'number',
			'step' => 1,
			'min' => 1,
			'max' => 6,
			'inline' => true,
			'default' => 4,
		],
		'gap' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Gap (px)',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 80,
			'inline' => true,
			'default' => 24,
		],
		'ratio' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Picture ratio (width / height)',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.5,
			'max' => 2,
			'inline' => true,
			'default' => 1,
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
		'showTitle' => [
			'kind' => 'bool',
		],
		'title' => [
			'kind' => 'text',
		],
		'emptyText' => [
			'kind' => 'text',
		],
		'shopLabel' => [
			'kind' => 'text',
		],
		'addLabel' => [
			'kind' => 'text',
		],
		'columns' => [
			'kind' => 'number',
		],
		'gap' => [
			'kind' => 'number',
		],
		'ratio' => [
			'kind' => 'number',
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
			'key' => 'title',
			'label' => 'Title',
			'type' => 'text',
		],
		[
			'key' => 'card',
			'label' => 'Card',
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
