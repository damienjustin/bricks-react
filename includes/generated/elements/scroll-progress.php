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
		'rbbAppearance' => 'Appearance',
	],
	'controls' => [
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#111111',
			],
		],
		'track' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Track color',
			'description' => 'Empty: transparent.',
			'type' => 'color',
			'inline' => true,
		],
		'thickness' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Thickness (px)',
			'type' => 'number',
			'step' => 1,
			'min' => 1,
			'max' => 20,
			'inline' => true,
			'default' => 4,
		],
		'rounded' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Rounded end',
			'type' => 'checkbox',
			'inline' => true,
		],
		'position' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Position',
			'type' => 'select',
			'options' => [
				'top' => 'Top of the window',
				'bottom' => 'Bottom of the window',
			],
			'inline' => true,
			'default' => 'top',
		],
	],
	'props' => [
		'color' => [
			'kind' => 'color',
		],
		'track' => [
			'kind' => 'color',
		],
		'thickness' => [
			'kind' => 'number',
		],
		'rounded' => [
			'kind' => 'bool',
		],
		'position' => [
			'kind' => 'select',
		],
	],
	'parts' => [
		[
			'key' => 'track',
			'label' => 'Track',
			'type' => 'surface',
			'selector' => '.bp',
		],
		[
			'key' => 'bar',
			'label' => 'Bar',
			'type' => 'surface',
			'selector' => '.bp-bar',
		],
	],
];
