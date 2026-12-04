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
		'hx_density' => 'Density',
		'hx_interaction' => 'Interactions',
		'hx_appearance' => 'Appearance',
	],
	'controls' => [
		'particleCount' => [
			'tab' => 'content',
			'group' => 'hx_density',
			'label' => 'Particle count',
			'description' => 'Controls how many particles are drawn.',
			'type' => 'number',
			'step' => 1,
			'min' => 20,
			'max' => 1200,
			'inline' => true,
			'default' => 180,
		],
		'gridGap' => [
			'tab' => 'content',
			'group' => 'hx_density',
			'label' => 'Grid gap',
			'description' => 'Switches to a spaced lattice when above zero.',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 80,
			'inline' => true,
			'default' => 0,
		],
		'particleSize' => [
			'tab' => 'content',
			'group' => 'hx_density',
			'label' => 'Particle size',
			'description' => 'Makes each dot larger or smaller.',
			'type' => 'number',
			'step' => 0.5,
			'min' => 1,
			'max' => 60,
			'inline' => true,
			'default' => 20,
		],
		'mouseConnectDist' => [
			'tab' => 'content',
			'group' => 'hx_interaction',
			'label' => 'Mouse connect dist',
			'description' => 'Sets the web connection radius around the cursor.',
			'type' => 'number',
			'step' => 1,
			'min' => 10,
			'max' => 500,
			'inline' => true,
			'default' => 160,
		],
		'spotlightRadius' => [
			'tab' => 'content',
			'group' => 'hx_interaction',
			'label' => 'Spotlight radius',
			'description' => 'Controls the cursor spotlight falloff.',
			'type' => 'number',
			'step' => 1,
			'min' => 20,
			'max' => 700,
			'inline' => true,
			'default' => 300,
		],
		'particleColor' => [
			'tab' => 'content',
			'group' => 'hx_appearance',
			'label' => 'Particle color',
			'description' => 'Colors the particles.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'webColor' => [
			'tab' => 'content',
			'group' => 'hx_appearance',
			'label' => 'Web color',
			'description' => 'Colors the cursor connection lines.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'centerColor' => [
			'tab' => 'content',
			'group' => 'hx_appearance',
			'label' => 'Center color',
			'description' => 'Colors the cursor center point.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'showWeb' => [
			'tab' => 'content',
			'group' => 'hx_appearance',
			'label' => 'Show web',
			'description' => 'Turns the connection lines on or off.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'particlesGlow' => [
			'tab' => 'content',
			'group' => 'hx_appearance',
			'label' => 'Particles glow',
			'description' => 'Enables glow rendering for particles and cursor points.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'glowColor' => [
			'tab' => 'content',
			'group' => 'hx_appearance',
			'label' => 'Glow color',
			'description' => 'Glow color used when particle glow is enabled.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
	],
	'props' => [
		'particleCount' => [
			'kind' => 'number',
		],
		'gridGap' => [
			'kind' => 'number',
		],
		'particleSize' => [
			'kind' => 'number',
		],
		'mouseConnectDist' => [
			'kind' => 'number',
		],
		'spotlightRadius' => [
			'kind' => 'number',
		],
		'particleColor' => [
			'kind' => 'color',
		],
		'webColor' => [
			'kind' => 'color',
		],
		'centerColor' => [
			'kind' => 'color',
		],
		'showWeb' => [
			'kind' => 'bool',
		],
		'particlesGlow' => [
			'kind' => 'bool',
		],
		'glowColor' => [
			'kind' => 'color',
		],
	],
];
