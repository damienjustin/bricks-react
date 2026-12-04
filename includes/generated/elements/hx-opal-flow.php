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
		'hx_colour' => 'Colour',
		'hx_motion' => 'Motion',
		'hx_cursor' => 'Cursor',
	],
	'controls' => [
		'baseColor' => [
			'tab' => 'content',
			'group' => 'hx_colour',
			'label' => 'Ground',
			'description' => 'The periwinkle ground.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#6a6cf6',
			],
		],
		'wispColor' => [
			'tab' => 'content',
			'group' => 'hx_colour',
			'label' => 'Wisps',
			'description' => 'The cyan wisps.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#8de0f1',
			],
		],
		'ribbonColor' => [
			'tab' => 'content',
			'group' => 'hx_colour',
			'label' => 'Ribbon',
			'description' => 'The pink ribbon.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#fb9ce8',
			],
		],
		'highlightColor' => [
			'tab' => 'content',
			'group' => 'hx_colour',
			'label' => 'Highlight',
			'description' => 'The warm centre of the ribbon.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#fccbbf',
			],
		],
		'hue' => [
			'tab' => 'content',
			'group' => 'hx_colour',
			'label' => 'Hue',
			'description' => 'Turns every colour around the colour wheel, in degrees. 0 is the reference palette.',
			'type' => 'number',
			'step' => 1,
			'min' => -180,
			'max' => 180,
			'inline' => true,
			'default' => 0,
		],
		'saturation' => [
			'tab' => 'content',
			'group' => 'hx_colour',
			'label' => 'Saturation',
			'description' => 'Colour strength. 0 is greyscale, 1 matches the reference.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 1.6,
			'inline' => true,
			'default' => 1,
		],
		'grain' => [
			'tab' => 'content',
			'group' => 'hx_colour',
			'label' => 'Grain',
			'description' => 'Film grain strength. 0 turns it off.',
			'type' => 'number',
			'step' => 0.005,
			'min' => 0,
			'max' => 0.15,
			'inline' => true,
			'default' => 0.025,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Speed',
			'description' => 'How fast the paint flows. 0 holds it still.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 4,
			'inline' => true,
			'default' => 1,
		],
		'flow' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Flow',
			'description' => 'How far the paint folds and curls.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 2,
			'inline' => true,
			'default' => 1,
		],
		'detail' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Detail',
			'description' => 'How strongly the cyan wisps are combed into fine streaks.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 2.5,
			'inline' => true,
			'default' => 1,
		],
		'interactive' => [
			'tab' => 'content',
			'group' => 'hx_cursor',
			'label' => 'Smear',
			'description' => 'Let the pointer stir the paint like ink in water.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'smearStrength' => [
			'tab' => 'content',
			'group' => 'hx_cursor',
			'label' => 'Strength',
			'description' => 'How far a stroke drags the paint.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 3,
			'inline' => true,
			'default' => 1,
		],
		'smearRadius' => [
			'tab' => 'content',
			'group' => 'hx_cursor',
			'label' => 'Brush size',
			'description' => 'Width of the stroke, in canvas heights.',
			'type' => 'number',
			'step' => 0.01,
			'min' => 0.04,
			'max' => 0.4,
			'inline' => true,
			'default' => 0.1,
		],
	],
	'props' => [
		'baseColor' => [
			'kind' => 'color',
		],
		'wispColor' => [
			'kind' => 'color',
		],
		'ribbonColor' => [
			'kind' => 'color',
		],
		'highlightColor' => [
			'kind' => 'color',
		],
		'hue' => [
			'kind' => 'number',
		],
		'saturation' => [
			'kind' => 'number',
		],
		'grain' => [
			'kind' => 'number',
		],
		'speed' => [
			'kind' => 'number',
		],
		'flow' => [
			'kind' => 'number',
		],
		'detail' => [
			'kind' => 'number',
		],
		'interactive' => [
			'kind' => 'bool',
		],
		'smearStrength' => [
			'kind' => 'number',
		],
		'smearRadius' => [
			'kind' => 'number',
		],
	],
];
