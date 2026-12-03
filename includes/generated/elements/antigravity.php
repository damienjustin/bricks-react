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
		'colors' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Colors',
			'description' => 'Palette the particles are colored from. How it is spread depends on colorMode.',
			'type' => 'repeater',
			'titleProperty' => 'label',
			'fields' => [
				'color' => [
					'label' => 'Color',
					'type' => 'color',
				],
				'label' => [
					'label' => 'Name (optional)',
					'type' => 'text',
				],
			],
			'default' => [
				[
					'id' => 'rbb0',
					'color' => [
						'hex' => '#5227ff',
					],
					'label' => '#5227FF',
				],
				[
					'id' => 'rbb1',
					'color' => [
						'hex' => '#ff9ffc',
					],
					'label' => '#FF9FFC',
				],
				[
					'id' => 'rbb2',
					'color' => [
						'hex' => '#b497cf',
					],
					'label' => '#B497CF',
				],
			],
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'A single color for every particle. Overrides colors when set.',
			'type' => 'color',
			'inline' => true,
		],
		'colorMode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color mode',
			'description' => 'Spreads the palette around the cursor, outward from the ring, or gives each particle a random color from it.',
			'type' => 'select',
			'options' => [
				'conic' => 'Conic',
				'radial' => 'Radial',
				'random' => 'Random',
			],
			'inline' => true,
			'default' => 'conic',
		],
		'colorSpeed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Color speed',
			'description' => 'How fast the conic palette turns around the cursor. 0 keeps it still.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.05,
		],
		'particleShape' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Particle shape',
			'description' => 'Shape of the particles. Capsules stretch into dashes that point at the cursor.',
			'type' => 'select',
			'options' => [
				'capsule' => 'Capsule',
				'sphere' => 'Sphere',
				'box' => 'Box',
				'tetrahedron' => 'Tetrahedron',
			],
			'inline' => true,
			'default' => 'capsule',
		],
		'count' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Count',
			'description' => 'Number of particles in the field.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 1500,
		],
		'particleSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Particle size',
			'description' => 'Size of the particles.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.9,
		],
		'particleVariance' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Particle variance',
			'description' => 'How much each particle pulses in size, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'magnetRadius' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Magnet radius',
			'description' => 'Size of the area around the cursor whose particles get pulled into the ring.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 9,
		],
		'ringRadius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Ring radius',
			'description' => 'Radius of the ring the particles form.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 7,
		],
		'fieldStrength' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Field strength',
			'description' => 'How tightly the particles line up on the ring. Lower values spread them into a wider band.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 10,
		],
		'waveAmplitude' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Wave amplitude',
			'description' => 'How much the ring ripples. 0 gives a clean circle.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'waveCount' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Wave count',
			'description' => 'Number of ripples around the ring. Pair with a high waveAmplitude for a flower shape.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 3,
		],
		'waveSpeed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Wave speed',
			'description' => 'How fast the ripples travel around the ring.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.4,
		],
		'rotationSpeed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Rotation speed',
			'description' => 'How fast the particles orbit the cursor. Negative values orbit the other way.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'pulseSpeed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Pulse speed',
			'description' => 'How fast the particles pulse in size.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 3,
		],
		'depthFactor' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Depth factor',
			'description' => 'Strength of the 3D depth. Particles in front grow, particles behind shrink and soften.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'ambient' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Ambient',
			'description' => 'How visible the particles away from the ring are, from 0 to 1.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.25,
		],
		'lerpSpeed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Lerp speed',
			'description' => 'How quickly the particles follow the cursor. Lower values leave longer trails.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.05,
		],
		'autoAnimate' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Auto animate',
			'description' => 'The ring drifts around on its own after a couple of seconds without cursor movement.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'interactive' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Interactive',
			'description' => 'The ring follows the cursor or finger. Turn off for a purely ambient background.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'clickBurst' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click burst',
			'description' => 'Pressing pulls the ring in and spins it faster. Releasing blasts the particles outward.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'The particles float up into place on mount.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'lightMode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Light mode',
			'description' => 'Deepens pale colors so the particles stay visible on light backgrounds.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'opacity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Opacity',
			'description' => 'Overall opacity, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'maxDevicePixelRatio' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Max device pixel ratio',
			'description' => 'Highest pixel ratio the canvas renders at.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2,
		],
	],
	'props' => [
		'colors' => [
			'kind' => 'colors',
		],
		'color' => [
			'kind' => 'color',
		],
		'colorMode' => [
			'kind' => 'select',
		],
		'colorSpeed' => [
			'kind' => 'number',
		],
		'particleShape' => [
			'kind' => 'select',
		],
		'count' => [
			'kind' => 'number',
		],
		'particleSize' => [
			'kind' => 'number',
		],
		'particleVariance' => [
			'kind' => 'number',
		],
		'magnetRadius' => [
			'kind' => 'number',
		],
		'ringRadius' => [
			'kind' => 'number',
		],
		'fieldStrength' => [
			'kind' => 'number',
		],
		'waveAmplitude' => [
			'kind' => 'number',
		],
		'waveCount' => [
			'kind' => 'number',
		],
		'waveSpeed' => [
			'kind' => 'number',
		],
		'rotationSpeed' => [
			'kind' => 'number',
		],
		'pulseSpeed' => [
			'kind' => 'number',
		],
		'depthFactor' => [
			'kind' => 'number',
		],
		'ambient' => [
			'kind' => 'number',
		],
		'lerpSpeed' => [
			'kind' => 'number',
		],
		'autoAnimate' => [
			'kind' => 'bool',
		],
		'interactive' => [
			'kind' => 'bool',
		],
		'clickBurst' => [
			'kind' => 'bool',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'lightMode' => [
			'kind' => 'bool',
		],
		'opacity' => [
			'kind' => 'number',
		],
		'maxDevicePixelRatio' => [
			'kind' => 'number',
		],
	],
];
