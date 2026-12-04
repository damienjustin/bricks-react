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
		'rbbAnimation' => 'Animation',
		'rbbInteraction' => 'Interaction',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'particleSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Particle size',
			'description' => 'Particle and nebula point size multiplier.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2,
		],
		'numberOfParticles' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Number of particles',
			'description' => 'Number of star particles in the galaxy.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 80000,
		],
		'coreColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Core color',
			'description' => 'Bright inner galaxy and starfield color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffbb00',
			],
		],
		'accentColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Accent color',
			'description' => 'Nebula and sparkle accent color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'outerColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Outer color',
			'description' => 'Outer arm and warm sparkle color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#4400ff',
			],
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background color',
			'description' => 'Canvas background color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#000114',
			],
		],
		'rotation' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Rotation',
			'description' => 'How strongly the galaxy tilts with mouse movement.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.6,
		],
		'mouseInfluence' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse influence',
			'description' => 'Enable cursor-driven galaxy tilt.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'rotationSpeed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Rotation speed',
			'description' => 'Speed the particles orbit around the galaxy centre.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.9,
		],
	],
	'props' => [
		'particleSize' => [
			'kind' => 'number',
		],
		'numberOfParticles' => [
			'kind' => 'number',
		],
		'coreColor' => [
			'kind' => 'color',
		],
		'accentColor' => [
			'kind' => 'color',
		],
		'outerColor' => [
			'kind' => 'color',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
		'rotation' => [
			'kind' => 'number',
		],
		'mouseInfluence' => [
			'kind' => 'bool',
		],
		'rotationSpeed' => [
			'kind' => 'number',
		],
	],
];
