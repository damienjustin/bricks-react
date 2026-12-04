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
		'particleCount' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Particle count',
			'description' => 'How many particles there are.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 200,
		],
		'particleSpread' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Particle spread',
			'description' => 'How far the particles spread out from the center.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 10,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'Speed of the floating motion, twinkle and rotation.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.1,
		],
		'particleColors' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Particle colors',
			'description' => 'Colors the particles are picked from.',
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
						'hex' => '#ffffff',
					],
					'label' => '#ffffff',
				],
			],
		],
		'particleBaseSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Particle base size',
			'description' => 'Base size of the particles. Nearer particles are drawn larger.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 100,
		],
		'sizeRandomness' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Size randomness',
			'description' => 'How much particle sizes vary. 0 draws every particle at the base size in px.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'shape' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shape',
			'description' => 'Shape of each particle.',
			'type' => 'select',
			'options' => [
				'circle' => 'Circle',
				'square' => 'Square',
				'ring' => 'Ring',
				'sparkle' => 'Sparkle',
			],
			'inline' => true,
			'default' => 'circle',
		],
		'glow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow',
			'description' => 'Soft glow around each particle.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'twinkle' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Twinkle',
			'description' => 'How much the particles flicker, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.3,
		],
		'depthOfField' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Depth of field',
			'description' => 'Blurs the nearest particles into soft bokeh, like a camera lens.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'connections' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Connections',
			'description' => 'Joins nearby particles with thin lines, like a constellation.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'connectionDistance' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Connection distance',
			'description' => 'How close particles need to be to connect, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 110,
		],
		'drift' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Drift',
			'description' => 'Sends the particles drifting up like embers, down like snow, or toward you like a starfield.',
			'type' => 'select',
			'options' => [
				'none' => 'None',
				'up' => 'Up',
				'down' => 'Down',
				'forward' => 'Forward',
			],
			'inline' => true,
			'default' => 'none',
		],
		'driftSpeed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Drift speed',
			'description' => 'How fast the particles drift.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'moveParticlesOnHover' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Move particles on hover',
			'description' => 'Lets the cursor move the particles.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'hoverEffect' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Hover effect',
			'description' => 'Parallax shifts the whole field away from the cursor. Repel and attract push or pull nearby particles.',
			'type' => 'select',
			'options' => [
				'parallax' => 'Parallax',
				'repel' => 'Repel',
				'attract' => 'Attract',
			],
			'inline' => true,
			'default' => 'parallax',
		],
		'particleHoverFactor' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Particle hover factor',
			'description' => 'Strength of the hover effect.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'hoverRadius' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Hover radius',
			'description' => 'Radius around the cursor that repel and attract reach, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 140,
		],
		'clickBurst' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click burst',
			'description' => 'Clicking sends a burst of light rippling through the particles.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'alphaParticles' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Alpha particles',
			'description' => 'Draws softer, slightly see-through particles.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'cameraDistance' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Camera distance',
			'description' => 'Distance from the camera to the particles. Lower values feel closer and deeper.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 20,
		],
		'disableRotation' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Disable rotation',
			'description' => 'Stops the slow rotation of the whole field.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'variation' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Variation',
			'description' => 'Picks a different particle layout.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Flies the particles in from the distance on mount.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'opacity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Opacity',
			'description' => 'Opacity of the whole effect.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'lightMode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Light mode',
			'description' => 'Draws the particles as ink for light backgrounds.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'paused' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Paused',
			'description' => 'Freezes the animation.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'pixelRatio' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Pixel ratio',
			'description' => 'Maximum device pixel ratio. Defaults to the screen\'s, capped at 2.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
	],
	'props' => [
		'particleCount' => [
			'kind' => 'number',
		],
		'particleSpread' => [
			'kind' => 'number',
		],
		'speed' => [
			'kind' => 'number',
		],
		'particleColors' => [
			'kind' => 'colors',
		],
		'particleBaseSize' => [
			'kind' => 'number',
		],
		'sizeRandomness' => [
			'kind' => 'number',
		],
		'shape' => [
			'kind' => 'select',
		],
		'glow' => [
			'kind' => 'number',
		],
		'twinkle' => [
			'kind' => 'number',
		],
		'depthOfField' => [
			'kind' => 'number',
		],
		'connections' => [
			'kind' => 'bool',
		],
		'connectionDistance' => [
			'kind' => 'number',
		],
		'drift' => [
			'kind' => 'select',
		],
		'driftSpeed' => [
			'kind' => 'number',
		],
		'moveParticlesOnHover' => [
			'kind' => 'bool',
		],
		'hoverEffect' => [
			'kind' => 'select',
		],
		'particleHoverFactor' => [
			'kind' => 'number',
		],
		'hoverRadius' => [
			'kind' => 'number',
		],
		'clickBurst' => [
			'kind' => 'bool',
		],
		'alphaParticles' => [
			'kind' => 'bool',
		],
		'cameraDistance' => [
			'kind' => 'number',
		],
		'disableRotation' => [
			'kind' => 'bool',
		],
		'variation' => [
			'kind' => 'number',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'opacity' => [
			'kind' => 'number',
		],
		'lightMode' => [
			'kind' => 'bool',
		],
		'paused' => [
			'kind' => 'bool',
		],
		'pixelRatio' => [
			'kind' => 'number',
		],
	],
];
