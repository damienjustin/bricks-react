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
		'title' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Title',
			'description' => 'Empty: WooCommerce wording, in the language of the site.',
			'placeholder' => 'Your cart',
			'type' => 'text',
		],
		'emptyText' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Empty cart text',
			'placeholder' => 'Your cart is empty.',
			'type' => 'text',
		],
		'continueLabel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Empty cart button',
			'placeholder' => 'Continue shopping',
			'type' => 'text',
		],
		'continueLink' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Empty cart button link',
			'description' => 'Empty: the shop page.',
			'type' => 'link',
		],
		'checkoutLabel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Checkout button',
			'placeholder' => 'Checkout',
			'type' => 'text',
		],
		'showViewCart' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Link to the cart page',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'viewCartLabel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Cart page link',
			'placeholder' => 'View cart',
			'type' => 'text',
		],
		'coupon' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Coupon field',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'note' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Shipping note',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'noteText' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Shipping note text',
			'placeholder' => 'Shipping and taxes calculated at checkout.',
			'type' => 'text',
		],
		'freeShipping' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Free shipping progress',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'threshold' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Free shipping from',
			'description' => '0: the minimum amount of the WooCommerce "Free shipping" method.',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 100000,
			'inline' => true,
			'default' => 0,
		],
		'freeLeft' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Progress text',
			'placeholder' => 'Add {amount} more for free shipping',
			'type' => 'text',
		],
		'freeDone' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Reached text',
			'placeholder' => 'Free shipping unlocked',
			'type' => 'text',
		],
		'openOnAdd' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Open when a product is added',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'side' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Side',
			'type' => 'select',
			'options' => [
				'right' => 'Right',
				'left' => 'Left',
			],
			'inline' => true,
			'default' => 'right',
		],
		'width' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Width (px)',
			'type' => 'number',
			'step' => 1,
			'min' => 280,
			'max' => 800,
			'inline' => true,
			'default' => 420,
		],
		'overlayColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Page overlay',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'rgb' => 'rgba(0, 0, 0, 0.35)',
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
		'title' => [
			'kind' => 'text',
		],
		'emptyText' => [
			'kind' => 'text',
		],
		'continueLabel' => [
			'kind' => 'text',
		],
		'continueLink' => [
			'kind' => 'link',
		],
		'checkoutLabel' => [
			'kind' => 'text',
		],
		'showViewCart' => [
			'kind' => 'bool',
		],
		'viewCartLabel' => [
			'kind' => 'text',
		],
		'coupon' => [
			'kind' => 'bool',
		],
		'note' => [
			'kind' => 'bool',
		],
		'noteText' => [
			'kind' => 'text',
		],
		'freeShipping' => [
			'kind' => 'bool',
		],
		'threshold' => [
			'kind' => 'number',
		],
		'freeLeft' => [
			'kind' => 'text',
		],
		'freeDone' => [
			'kind' => 'text',
		],
		'openOnAdd' => [
			'kind' => 'bool',
		],
		'side' => [
			'kind' => 'select',
		],
		'width' => [
			'kind' => 'number',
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
			'key' => 'panel',
			'label' => 'Panel',
			'type' => 'surface',
		],
		[
			'key' => 'title',
			'label' => 'Title',
			'type' => 'text',
		],
		[
			'key' => 'item',
			'label' => 'Item',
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
			'key' => 'total',
			'label' => 'Total',
			'type' => 'text',
		],
		[
			'key' => 'button',
			'label' => 'Checkout button',
			'type' => 'box',
		],
	],
];
