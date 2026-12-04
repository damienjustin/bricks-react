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
		'mode' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Layout',
			'type' => 'select',
			'options' => [
				'steps' => 'Steps',
				'onepage' => 'One page',
			],
			'inline' => true,
			'default' => 'steps',
		],
		'stepDetails' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Step 1',
			'description' => 'Empty: WooCommerce wording, in the language of the site.',
			'placeholder' => 'Details',
			'type' => 'text',
		],
		'stepShipping' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Step 2',
			'description' => 'Skipped when the cart needs no shipping.',
			'placeholder' => 'Shipping',
			'type' => 'text',
		],
		'stepPayment' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Step 3',
			'placeholder' => 'Payment',
			'type' => 'text',
		],
		'nextLabel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Next button',
			'placeholder' => 'Continue',
			'type' => 'text',
		],
		'backLabel' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Back button',
			'placeholder' => 'Back',
			'type' => 'text',
		],
		'summaryTitle' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Summary title',
			'placeholder' => 'Order summary',
			'type' => 'text',
		],
		'stickySummary' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Summary follows the scroll',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'fieldBackground' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Field background',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'summaryBackground' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Summary background',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f5f5f4',
			],
		],
		'fieldHeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Field height (px)',
			'type' => 'number',
			'step' => 1,
			'min' => 36,
			'max' => 80,
			'inline' => true,
			'default' => 50,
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
		'mode' => [
			'kind' => 'select',
		],
		'stepDetails' => [
			'kind' => 'text',
		],
		'stepShipping' => [
			'kind' => 'text',
		],
		'stepPayment' => [
			'kind' => 'text',
		],
		'nextLabel' => [
			'kind' => 'text',
		],
		'backLabel' => [
			'kind' => 'text',
		],
		'summaryTitle' => [
			'kind' => 'text',
		],
		'stickySummary' => [
			'kind' => 'bool',
		],
		'fieldBackground' => [
			'kind' => 'color',
		],
		'summaryBackground' => [
			'kind' => 'color',
		],
		'fieldHeight' => [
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
			'key' => 'steps',
			'label' => 'Steps',
			'type' => 'text',
		],
		[
			'key' => 'summary',
			'label' => 'Summary',
			'type' => 'surface',
		],
		[
			'key' => 'button',
			'label' => 'Continue buttons',
			'type' => 'box',
		],
	],
];
