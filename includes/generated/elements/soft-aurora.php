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
		'color1' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color1',
			'description' => 'Tint of the first aurora layer.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#f7f7f7',
			],
		],
		'color2' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Color2',
			'description' => 'Tint of the second aurora layer.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#e100ff',
			],
		],
		'spectrum' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Spectrum',
			'description' => 'How much of the shifting rainbow shows through the tints, from 0 to 1. 0 uses the two colors as they are.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'Overall animation speed.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'colorSpeed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Color speed',
			'description' => 'How fast the colors drift along the band.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'scale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Scale',
			'description' => 'Scale of the noise that shapes the band.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.5,
		],
		'brightness' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Brightness',
			'description' => 'Overall brightness.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'noiseFrequency' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Noise frequency',
			'description' => 'How tightly the band ripples.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2.5,
		],
		'noiseAmplitude' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Noise amplitude',
			'description' => 'How far the band waves up and down.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'bandHeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Band height',
			'description' => 'Vertical position of the band, from 0 at the bottom to 1 at the top.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'bandSpread' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Band spread',
			'description' => 'How tight and bright the band is. Lower values spread it into a wide, soft glow.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'tilt' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Tilt',
			'description' => 'Tilts the band by this many degrees.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'octaveDecay' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Octave decay',
			'description' => 'How much fine ripple sits on top of the large waves.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.1,
		],
		'layerOffset' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Layer offset',
			'description' => 'Shifts the second layer in time so the two separate.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'enableMouseInteraction' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Enable mouse interaction',
			'description' => 'The aurora drifts with the cursor and reaches toward it when it comes close.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'mouseInfluence' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse influence',
			'description' => 'Strength of the cursor drift and reach.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.25,
		],
		'clickPulse' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click pulse',
			'description' => 'Clicking sends a soft pulse of light along the band.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'The band starts as a thin line and blooms in on mount.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'lightMode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Light mode',
			'description' => 'Prints the aurora as soft colored ink so it sits on light pages.',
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
	],
	'props' => [
		'color1' => [
			'kind' => 'color',
		],
		'color2' => [
			'kind' => 'color',
		],
		'spectrum' => [
			'kind' => 'number',
		],
		'speed' => [
			'kind' => 'number',
		],
		'colorSpeed' => [
			'kind' => 'number',
		],
		'scale' => [
			'kind' => 'number',
		],
		'brightness' => [
			'kind' => 'number',
		],
		'noiseFrequency' => [
			'kind' => 'number',
		],
		'noiseAmplitude' => [
			'kind' => 'number',
		],
		'bandHeight' => [
			'kind' => 'number',
		],
		'bandSpread' => [
			'kind' => 'number',
		],
		'tilt' => [
			'kind' => 'number',
		],
		'octaveDecay' => [
			'kind' => 'number',
		],
		'layerOffset' => [
			'kind' => 'number',
		],
		'enableMouseInteraction' => [
			'kind' => 'bool',
		],
		'mouseInfluence' => [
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
		'opacity' => [
			'kind' => 'number',
		],
	],
];
