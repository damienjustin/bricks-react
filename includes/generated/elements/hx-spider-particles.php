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
		'rbbContent' => 'Content',
		'rbbAppearance' => 'Appearance',
		'rbbAnimation' => 'Animation',
		'rbbSettings' => 'Settings',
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
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background color',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#000000',
			],
		],
		'hideOverlay' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Hide the overlay texts',
			'description' => 'Title, status, numbers and hints drawn over the particles.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'title' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Title',
			'type' => 'text',
			'default' => 'Spider Web',
		],
		'subtitle' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Subtitle',
			'type' => 'text',
			'default' => 'Interactive particle field',
		],
		'trackingLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Status while the pointer moves',
			'type' => 'text',
			'default' => 'Tracking',
		],
		'idleLabel' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Status at rest',
			'type' => 'text',
			'default' => 'Idle',
		],
		'particlesLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Particles label',
			'type' => 'text',
			'default' => 'Particles',
		],
		'radiusLabel' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius label',
			'type' => 'text',
			'default' => 'Radius',
		],
		'reachLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Reach label',
			'type' => 'text',
			'default' => 'Reach',
		],
		'hint' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Hint',
			'type' => 'text',
			'default' => 'Move your cursor to explore',
		],
		'positionLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Position label',
			'type' => 'text',
			'default' => 'Position',
		],
		'mobileTitle' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Mobile notice title',
			'type' => 'text',
			'default' => 'Open on desktop',
		],
		'mobileText' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Mobile notice text',
			'type' => 'textarea',
			'default' => 'This effect is designed to be experienced with a cursor',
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
		'backgroundColor' => [
			'kind' => 'color',
		],
		'hideOverlay' => [
			'kind' => 'bool',
		],
		'title' => [
			'kind' => 'text',
		],
		'subtitle' => [
			'kind' => 'text',
		],
		'trackingLabel' => [
			'kind' => 'text',
		],
		'idleLabel' => [
			'kind' => 'text',
		],
		'particlesLabel' => [
			'kind' => 'text',
		],
		'radiusLabel' => [
			'kind' => 'text',
		],
		'reachLabel' => [
			'kind' => 'text',
		],
		'hint' => [
			'kind' => 'text',
		],
		'positionLabel' => [
			'kind' => 'text',
		],
		'mobileTitle' => [
			'kind' => 'text',
		],
		'mobileText' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'title',
			'label' => 'Title',
			'type' => 'text',
		],
		[
			'key' => 'subtitle',
			'label' => 'Subtitle',
			'type' => 'text',
		],
		[
			'key' => 'status',
			'label' => 'Status',
			'type' => 'text',
		],
		[
			'key' => 'stats',
			'label' => 'Numbers',
			'type' => 'surface',
		],
		[
			'key' => 'statLabel',
			'label' => 'Number labels',
			'type' => 'text',
			'selector' => '[data-rbb-part=stats] span:first-child',
		],
		[
			'key' => 'statValue',
			'label' => 'Number values',
			'type' => 'text',
			'selector' => '[data-rbb-part=stats] span:last-child',
		],
		[
			'key' => 'hint',
			'label' => 'Hint',
			'type' => 'text',
		],
		[
			'key' => 'position',
			'label' => 'Position',
			'type' => 'text',
		],
		[
			'key' => 'mobileTitle',
			'label' => 'Mobile notice title',
			'type' => 'text',
		],
		[
			'key' => 'mobileText',
			'label' => 'Mobile notice text',
			'type' => 'text',
		],
	],
];
