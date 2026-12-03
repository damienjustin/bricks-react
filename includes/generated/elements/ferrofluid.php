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
			'description' => 'Colors of the studio lights reflected in the fluid: key light, side lights and fill light.',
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
				[
					'id' => 'rbb1',
					'color' => [
						'hex' => '#ffffff',
					],
					'label' => '#ffffff',
				],
				[
					'id' => 'rbb2',
					'color' => [
						'hex' => '#ffffff',
					],
					'label' => '#ffffff',
				],
			],
		],
		'brightness' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Brightness',
			'description' => 'Strength of the reflections.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'scale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Scale',
			'description' => 'Zoom of the fluid. Higher values show bigger, fewer spikes.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.6,
		],
		'spikeHeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Spike height',
			'description' => 'How tall the spikes grow in a strong field.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'sharpness' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Sharpness',
			'description' => 'How peaked the spikes are. Low values give soft mounds, high values taller cones. Tips always stay rounded.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2.5,
		],
		'tilt' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Tilt',
			'description' => 'Viewing angle in degrees. Low values look down from above, high values look across the fluid.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 48,
		],
		'turbulence' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Turbulence',
			'description' => 'How much the spike pattern sways and drifts out of its regular grid.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'fluidity' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Fluidity',
			'description' => 'How loosely the spikes respond, from 0 (thick and slow) to 1 (bouncy).',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'How fast the swells roll across the surface.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'magnetism' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Magnetism',
			'description' => 'Strength of the magnetic field that raises swells of spikes across the surface.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'variation' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Variation',
			'description' => 'Picks a different arrangement of swells.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'flowDirection' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Flow direction',
			'description' => 'Direction the swells roll. None keeps them morphing in place.',
			'type' => 'select',
			'options' => [
				'up' => 'Up',
				'down' => 'Down',
				'left' => 'Left',
				'right' => 'Right',
				'none' => 'None',
			],
			'inline' => true,
			'default' => 'down',
		],
		'mouseInteraction' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse interaction',
			'description' => 'Turns the cursor into a magnet that raises a crown of spikes.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'mouseStrength' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse strength',
			'description' => 'Strength of the cursor magnet.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'mouseRadius' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse radius',
			'description' => 'Reach of the cursor magnet, as a fraction of the height.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.22,
		],
		'mouseDampening' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse dampening',
			'description' => 'Time in seconds the crown takes to catch up with the cursor. 0 follows instantly.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.15,
		],
		'clickPulse' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click pulse',
			'description' => 'Clicking sends a magnetic pulse through the fluid.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Raises the spikes when the field switches on.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'lightMode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Light mode',
			'description' => 'Renders the fluid as glossy white liquid for light backgrounds.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'transparent' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Transparent',
			'description' => 'Lets the page show through. When off, the fluid sits on the color below.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color',
			'description' => 'Background color when transparent is off. Defaults to white in light mode.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#120f17',
			],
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
		'paused' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Paused',
			'description' => 'Freezes the fluid.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'mixBlendMode' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Mix blend mode',
			'description' => 'CSS mix-blend-mode applied to the container.',
			'type' => 'select',
			'options' => [
				'normal' => 'Normal',
				'multiply' => 'Multiply',
				'screen' => 'Screen',
				'overlay' => 'Overlay',
				'darken' => 'Darken',
				'lighten' => 'Lighten',
				'color-dodge' => 'Color dodge',
				'color-burn' => 'Color burn',
				'hard-light' => 'Hard light',
				'soft-light' => 'Soft light',
				'difference' => 'Difference',
				'exclusion' => 'Exclusion',
				'hue' => 'Hue',
				'saturation' => 'Saturation',
				'color' => 'Color',
				'luminosity' => 'Luminosity',
			],
			'inline' => true,
		],
		'dpr' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Dpr',
			'description' => 'Maximum device pixel ratio, capped at 2.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
	],
	'props' => [
		'colors' => [
			'kind' => 'colors',
		],
		'brightness' => [
			'kind' => 'number',
		],
		'scale' => [
			'kind' => 'number',
		],
		'spikeHeight' => [
			'kind' => 'number',
		],
		'sharpness' => [
			'kind' => 'number',
		],
		'tilt' => [
			'kind' => 'number',
		],
		'turbulence' => [
			'kind' => 'number',
		],
		'fluidity' => [
			'kind' => 'number',
		],
		'speed' => [
			'kind' => 'number',
		],
		'magnetism' => [
			'kind' => 'number',
		],
		'variation' => [
			'kind' => 'number',
		],
		'flowDirection' => [
			'kind' => 'select',
		],
		'mouseInteraction' => [
			'kind' => 'bool',
		],
		'mouseStrength' => [
			'kind' => 'number',
		],
		'mouseRadius' => [
			'kind' => 'number',
		],
		'mouseDampening' => [
			'kind' => 'number',
		],
		'clickPulse' => [
			'kind' => 'bool',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'lightMode' => [
			'kind' => 'bool',
		],
		'transparent' => [
			'kind' => 'bool',
		],
		'color' => [
			'kind' => 'color',
		],
		'opacity' => [
			'kind' => 'number',
		],
		'paused' => [
			'kind' => 'bool',
		],
		'mixBlendMode' => [
			'kind' => 'select',
		],
		'dpr' => [
			'kind' => 'number',
		],
	],
];
