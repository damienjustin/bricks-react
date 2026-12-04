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
		'icon' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Icon',
			'type' => 'select',
			'options' => [
				'bag' => 'Bag',
				'cart' => 'Cart',
				'basket' => 'Basket',
			],
			'inline' => true,
			'default' => 'bag',
		],
		'label' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Label',
			'description' => 'Shown next to the icon. Empty: icon only.',
			'type' => 'text',
		],
		'showCount' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Number of items',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'hideZero' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Hide the number when the cart is empty',
			'type' => 'checkbox',
			'inline' => true,
		],
		'showTotal' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Cart total',
			'type' => 'checkbox',
			'inline' => true,
		],
		'action' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click opens',
			'type' => 'select',
			'options' => [
				'auto' => 'Side Cart when on the page',
				'page' => 'Cart page',
			],
			'inline' => true,
			'default' => 'auto',
		],
		'fly' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Added products fly into it',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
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
		'badgeColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Badge color',
			'description' => 'Empty: the accent.',
			'type' => 'color',
			'inline' => true,
		],
		'badgeText' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Badge text color',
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
		'icon' => [
			'kind' => 'select',
		],
		'label' => [
			'kind' => 'text',
		],
		'showCount' => [
			'kind' => 'bool',
		],
		'hideZero' => [
			'kind' => 'bool',
		],
		'showTotal' => [
			'kind' => 'bool',
		],
		'action' => [
			'kind' => 'select',
		],
		'fly' => [
			'kind' => 'bool',
		],
		'size' => [
			'kind' => 'number',
		],
		'badgeColor' => [
			'kind' => 'color',
		],
		'badgeText' => [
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
			'key' => 'icon',
			'label' => 'Icon',
			'type' => 'box',
		],
		[
			'key' => 'badge',
			'label' => 'Badge',
			'type' => 'box',
		],
	],
];
