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
		'color' => [
			'tab' => 'content',
			'group' => 'hx_colour',
			'label' => 'Colour',
			'description' => 'Colour of the light. The arcs keep their shading and take on this hue.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ff5f00',
			],
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'hx_colour',
			'label' => 'Background',
			'description' => 'Canvas colour behind the light.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#07060f',
			],
		],
		'saturation' => [
			'tab' => 'content',
			'group' => 'hx_colour',
			'label' => 'Saturation',
			'description' => 'Colour strength. 0 is greyscale, 1 is the picked colour.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 1.6,
			'inline' => true,
			'default' => 1,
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
			'description' => 'How fast the arcs drift. 0 holds them still.',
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
			'description' => 'How far the arcs sway while they drift.',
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
		'color' => [
			'kind' => 'color',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
		'saturation' => [
			'kind' => 'number',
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
