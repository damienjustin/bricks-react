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
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'hx_colour',
			'label' => 'Background',
			'description' => 'Canvas colour behind the light.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#0c1218',
			],
		],
		'haloColor' => [
			'tab' => 'content',
			'group' => 'hx_colour',
			'label' => 'Halo',
			'description' => 'The wide, dim glow at the ribbon\'s edges.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#13605d',
			],
		],
		'glowColor' => [
			'tab' => 'content',
			'group' => 'hx_colour',
			'label' => 'Glow',
			'description' => 'The soft body of the ribbon.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#73bea1',
			],
		],
		'coreColor' => [
			'tab' => 'content',
			'group' => 'hx_colour',
			'label' => 'Core',
			'description' => 'Light added along the centre line, on top of the glow.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#b8bc5b',
			],
		],
		'intensity' => [
			'tab' => 'content',
			'group' => 'hx_colour',
			'label' => 'Intensity',
			'description' => 'Overall brightness. 1 matches the reference.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.2,
			'max' => 2,
			'inline' => true,
			'default' => 1,
		],
		'softness' => [
			'tab' => 'content',
			'group' => 'hx_colour',
			'label' => 'Softness',
			'description' => 'How diffuse the light is. Above 1 spreads it wider and softer.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.5,
			'max' => 2.5,
			'inline' => true,
			'default' => 1,
		],
		'grain' => [
			'tab' => 'content',
			'group' => 'hx_colour',
			'label' => 'Grain',
			'description' => 'Film grain strength. 0 turns it off.',
			'type' => 'number',
			'step' => 0.01,
			'min' => 0,
			'max' => 0.2,
			'inline' => true,
			'default' => 0.06,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Speed',
			'description' => 'How fast the ribbon drifts. 0 holds it still.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 3,
			'inline' => true,
			'default' => 1,
		],
		'flow' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Flow',
			'description' => 'How far the ribbon sways while it drifts.',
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
			'description' => 'Let the pointer stir the light like ink in water.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'smearStrength' => [
			'tab' => 'content',
			'group' => 'hx_cursor',
			'label' => 'Strength',
			'description' => 'How far a stroke drags the light.',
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
		'backgroundColor' => [
			'kind' => 'color',
		],
		'haloColor' => [
			'kind' => 'color',
		],
		'glowColor' => [
			'kind' => 'color',
		],
		'coreColor' => [
			'kind' => 'color',
		],
		'intensity' => [
			'kind' => 'number',
		],
		'softness' => [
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
