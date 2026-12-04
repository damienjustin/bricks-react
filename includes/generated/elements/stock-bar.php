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
		'text' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text',
			'description' => '{count} is replaced by the stock.',
			'placeholder' => 'Only {count} left in stock',
			'type' => 'text',
		],
		'threshold' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Show from (items left)',
			'type' => 'number',
			'step' => 1,
			'min' => 1,
			'max' => 1000,
			'inline' => true,
			'default' => 10,
		],
		'max' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Full bar (items)',
			'type' => 'number',
			'step' => 1,
			'min' => 1,
			'max' => 1000,
			'inline' => true,
			'default' => 20,
		],
		'pulse' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Pulsing dot',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'barColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Bar color',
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
		'text' => [
			'kind' => 'text',
		],
		'threshold' => [
			'kind' => 'number',
		],
		'max' => [
			'kind' => 'number',
		],
		'pulse' => [
			'kind' => 'bool',
		],
		'barColor' => [
			'kind' => 'color',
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
