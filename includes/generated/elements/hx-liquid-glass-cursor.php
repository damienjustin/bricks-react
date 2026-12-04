<?php
/**
 * GENERATED FILE — do not edit by hand.
 * Source: manifest/components.json + manifest/overrides.mjs (run `npm run generate`).
 *
 * @package BricksReactBits
 */

defined( 'ABSPATH' ) || exit;

return [
	'children' => [
		[
			'name' => 'block',
			'label' => 'Content',
			'children' => [
				[
					'name' => 'text-basic',
					'settings' => [
						'text' => 'Move the pointer over this area',
					],
				],
			],
		],
	],
	'groups' => [
		'hx_size' => 'Size',
		'hx_button' => 'Button Hover',
		'hx_filter' => 'Filter',
		'rbbAppearance' => 'Appearance',
	],
	'controls' => [
		'size' => [
			'tab' => 'content',
			'group' => 'hx_size',
			'label' => 'Size',
			'description' => 'Diameter of the lens in pixels.',
			'type' => 'number',
			'step' => 1,
			'min' => 60,
			'max' => 320,
			'inline' => true,
			'default' => 217,
		],
		'magnification' => [
			'tab' => 'content',
			'group' => 'hx_size',
			'label' => 'Magnification',
			'description' => 'Zoom level applied to the content copy under the lens.',
			'type' => 'number',
			'step' => 0.01,
			'min' => 1,
			'max' => 2,
			'inline' => true,
			'default' => 1.06,
		],
		'textHoverSize' => [
			'tab' => 'content',
			'group' => 'hx_size',
			'label' => 'Text hover size',
			'description' => 'Lens diameter when hovering a data-cursor="text" target.',
			'type' => 'number',
			'step' => 1,
			'min' => 60,
			'max' => 260,
			'inline' => true,
			'default' => 107,
		],
		'maxButtonWidth' => [
			'tab' => 'content',
			'group' => 'hx_button',
			'label' => 'Max button width',
			'description' => 'Lens width when hovering a data-cursor="button" target.',
			'type' => 'number',
			'step' => 1,
			'min' => 80,
			'max' => 420,
			'inline' => true,
			'default' => 260,
		],
		'maxButtonHeight' => [
			'tab' => 'content',
			'group' => 'hx_button',
			'label' => 'Max button height',
			'description' => 'Lens height when hovering a data-cursor="button" target.',
			'type' => 'number',
			'step' => 1,
			'min' => 40,
			'max' => 240,
			'inline' => true,
			'default' => 110,
		],
		'distortion' => [
			'tab' => 'content',
			'group' => 'hx_filter',
			'label' => 'Distortion',
			'description' => 'SVG displacement strength for the glass refraction.',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 150,
			'inline' => true,
			'default' => 36,
		],
		'aberration' => [
			'tab' => 'content',
			'group' => 'hx_filter',
			'label' => 'Aberration',
			'description' => 'Chromatic aberration amount - how far the R/G/B channels split at the rim.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 2,
			'inline' => true,
			'default' => 0.2,
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background color',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#0c0d12',
			],
		],
	],
	'props' => [
		'size' => [
			'kind' => 'number',
		],
		'magnification' => [
			'kind' => 'number',
		],
		'textHoverSize' => [
			'kind' => 'number',
		],
		'maxButtonWidth' => [
			'kind' => 'number',
		],
		'maxButtonHeight' => [
			'kind' => 'number',
		],
		'distortion' => [
			'kind' => 'number',
		],
		'aberration' => [
			'kind' => 'number',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
	],
	'parts' => [
		[
			'key' => 'lens',
			'label' => 'Lens',
			'type' => 'surface',
		],
		[
			'key' => 'lensShadow',
			'label' => 'Lens shadow',
			'type' => 'surface',
		],
	],
];
