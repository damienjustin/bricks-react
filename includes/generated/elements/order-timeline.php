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
		'latest' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Elsewhere: the visitor\'s latest order',
			'description' => 'On the order received page and on an order in My account, that order is shown.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'title' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Title',
			'description' => 'Empty: WooCommerce wording, in the language of the site.',
			'placeholder' => 'Order #{number}',
			'type' => 'text',
		],
		'showHeader' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Title, status and total',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'placedLabel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Step 1',
			'placeholder' => 'Order placed',
			'type' => 'text',
		],
		'paidLabel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Step 2',
			'placeholder' => 'Payment received',
			'type' => 'text',
		],
		'preparingLabel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Step 3',
			'placeholder' => 'Preparing',
			'type' => 'text',
		],
		'completedLabel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Step 4',
			'placeholder' => 'Completed',
			'type' => 'text',
		],
		'layout' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Layout',
			'type' => 'select',
			'options' => [
				'horizontal' => 'Horizontal',
				'vertical' => 'Vertical',
			],
			'inline' => true,
			'default' => 'horizontal',
		],
		'doneColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Done color',
			'description' => 'Empty: the accent.',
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
		'latest' => [
			'kind' => 'bool',
		],
		'title' => [
			'kind' => 'text',
		],
		'showHeader' => [
			'kind' => 'bool',
		],
		'placedLabel' => [
			'kind' => 'text',
		],
		'paidLabel' => [
			'kind' => 'text',
		],
		'preparingLabel' => [
			'kind' => 'text',
		],
		'completedLabel' => [
			'kind' => 'text',
		],
		'layout' => [
			'kind' => 'select',
		],
		'doneColor' => [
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
			'key' => 'title',
			'label' => 'Title',
			'type' => 'text',
		],
		[
			'key' => 'dot',
			'label' => 'Dots',
			'type' => 'box',
		],
	],
];
