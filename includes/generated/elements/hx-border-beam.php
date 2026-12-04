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
		'hx_beam' => 'Beam',
		'hx_motion' => 'Motion',
		'hx_style' => 'Style',
	],
	'controls' => [
		'size' => [
			'tab' => 'content',
			'group' => 'hx_beam',
			'label' => 'Size',
			'description' => 'Chooses the beam motion family and sizing preset.',
			'type' => 'select',
			'options' => [
				'md' => 'Rotate MD',
				'sm' => 'Rotate SM',
				'line' => 'Line',
				'pulse-inner' => 'Pulse Inner',
				'pulse-outside' => 'Pulse Outside',
			],
			'inline' => true,
			'default' => 'md',
		],
		'colorVariant' => [
			'tab' => 'content',
			'group' => 'hx_beam',
			'label' => 'Color variant',
			'description' => 'Chooses the color palette used by the beam.',
			'type' => 'select',
			'options' => [
				'colorful' => 'Colorful',
				'mono' => 'Mono',
				'ocean' => 'Ocean',
				'sunset' => 'Sunset',
			],
			'inline' => true,
			'default' => 'colorful',
		],
		'theme' => [
			'tab' => 'content',
			'group' => 'hx_beam',
			'label' => 'Theme',
			'description' => 'Sets the light, dark, or system-aware beam tuning.',
			'type' => 'select',
			'options' => [
				'light' => 'Light',
				'dark' => 'Dark',
				'auto' => 'Auto',
			],
			'inline' => true,
			'default' => 'auto',
		],
		'active' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Active',
			'description' => 'Turns the beam animation on or off.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'strength' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Strength',
			'description' => 'Scales the beam intensity.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.2,
			'max' => 2,
			'inline' => true,
			'default' => 2,
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Duration',
			'description' => 'Time for the beam to complete a loop.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.5,
			'max' => 8,
			'inline' => true,
			'default' => 3.3,
		],
		'beamWidth' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Beam width',
			'description' => 'Thickness of the animated border beam.',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 16,
			'inline' => true,
			'default' => 9,
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Background color',
			'description' => 'Card or container background color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#212121',
			],
		],
	],
	'props' => [
		'size' => [
			'kind' => 'select',
		],
		'colorVariant' => [
			'kind' => 'select',
		],
		'theme' => [
			'kind' => 'select',
		],
		'active' => [
			'kind' => 'bool',
		],
		'strength' => [
			'kind' => 'number',
		],
		'duration' => [
			'kind' => 'number',
		],
		'beamWidth' => [
			'kind' => 'number',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
	],
];
