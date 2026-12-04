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
		'hx_hover' => 'Hover',
		'hx_style' => 'Style',
		'hx_motion' => 'Motion',
	],
	'controls' => [
		'scaleOnHover' => [
			'tab' => 'content',
			'group' => 'hx_hover',
			'label' => 'Scale on hover',
			'description' => 'Enables the image scale-up effect on hover.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'textOnHover' => [
			'tab' => 'content',
			'group' => 'hx_hover',
			'label' => 'Text on hover',
			'description' => 'Enables the hover text reveal above each slide.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'size' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Size',
			'description' => 'Multiplier applied to zoom slider card width and height.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.5,
			'max' => 1.6,
			'inline' => true,
			'default' => 1,
		],
		'easeScrollPercentage' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Zoom Travel',
			'description' => 'Controls how much scroll distance the card uses to grow and shrink. Higher values make the zoom change more gradually.',
			'type' => 'number',
			'step' => 1,
			'min' => 20,
			'max' => 180,
			'inline' => true,
			'default' => 100,
		],
	],
	'props' => [
		'scaleOnHover' => [
			'kind' => 'bool',
		],
		'textOnHover' => [
			'kind' => 'bool',
		],
		'size' => [
			'kind' => 'number',
		],
		'easeScrollPercentage' => [
			'kind' => 'number',
		],
	],
];
