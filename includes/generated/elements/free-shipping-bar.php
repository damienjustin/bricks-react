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
			'description' => '{amount} is replaced by what is left to spend.',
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
		'icon' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Icon',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'hideEmpty' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Hide when the cart is empty',
			'type' => 'checkbox',
			'inline' => true,
		],
		'barColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Bar color',
			'description' => 'Empty: the accent.',
			'type' => 'color',
			'inline' => true,
		],
		'trackColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Track color',
			'type' => 'color',
			'inline' => true,
		],
		'height' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Bar height (px)',
			'type' => 'number',
			'step' => 1,
			'min' => 2,
			'max' => 30,
			'inline' => true,
			'default' => 6,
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
		'threshold' => [
			'kind' => 'number',
		],
		'freeLeft' => [
			'kind' => 'text',
		],
		'freeDone' => [
			'kind' => 'text',
		],
		'icon' => [
			'kind' => 'bool',
		],
		'hideEmpty' => [
			'kind' => 'bool',
		],
		'barColor' => [
			'kind' => 'color',
		],
		'trackColor' => [
			'kind' => 'color',
		],
		'height' => [
			'kind' => 'number',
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
			'key' => 'text',
			'label' => 'Text',
			'type' => 'text',
		],
		[
			'key' => 'bar',
			'label' => 'Bar',
			'type' => 'surface',
		],
	],
];
