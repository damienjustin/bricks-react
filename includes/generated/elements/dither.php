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
		'waveColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Wave color',
			'description' => 'Color of the waves. Accepts any CSS color, or a linear RGB array from 0 to 1.',
			'type' => 'color',
			'inline' => true,
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background color',
			'description' => 'Color behind the waves. Use \'transparent\' to dither the waves over your own background.',
			'type' => 'color',
			'inline' => true,
		],
		'ditherMode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Dither mode',
			'description' => 'Pattern used to dither the shades.',
			'type' => 'select',
			'options' => [
				'bayer' => 'Bayer',
				'bayer4' => 'Bayer4',
				'bayer2' => 'Bayer2',
				'halftone' => 'Halftone',
				'lines' => 'Lines',
				'crosshatch' => 'Crosshatch',
				'noise' => 'Noise',
				'none' => 'None',
			],
			'inline' => true,
			'default' => 'bayer',
		],
		'palette' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Palette',
			'description' => 'Two to eight colors from dark to light. Replaces the wave and background colors with an indexed palette.',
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
		],
		'colorNum' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Color num',
			'description' => 'Number of shades per color channel.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 4,
		],
		'pixelSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Pixel size',
			'description' => 'Size of each dither pixel, in px.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2,
		],
		'scale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Scale',
			'description' => 'Size of the wave pattern.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'waveSpeed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Wave speed',
			'description' => 'Speed of the wave animation.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.05,
		],
		'waveFrequency' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Wave frequency',
			'description' => 'How much finer each layer of detail gets.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 3,
		],
		'waveAmplitude' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Wave amplitude',
			'description' => 'How strongly the finer layers of detail show.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.3,
		],
		'contrast' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Contrast',
			'description' => 'Contrast of the waves before dithering.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'brightness' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Brightness',
			'description' => 'Brightens or darkens the waves.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'enableMouseInteraction' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Enable mouse interaction',
			'description' => 'Lets the cursor interact with the waves.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'mouseEffect' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse effect',
			'description' => 'Erase darkens the waves under the cursor, reveal lights them up and ripple bends them.',
			'type' => 'select',
			'options' => [
				'erase' => 'Erase',
				'reveal' => 'Reveal',
				'ripple' => 'Ripple',
			],
			'inline' => true,
			'default' => 'erase',
		],
		'mouseRadius' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse radius',
			'description' => 'Radius of the cursor effect.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'mouseStrength' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Mouse strength',
			'description' => 'Strength of the cursor effect.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'trail' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Trail',
			'description' => 'How long the cursor leaves a fading trail, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'clickRipple' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click ripple',
			'description' => 'Clicking sends a ring through the waves.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Resolves from chunky pixels to full detail on mount.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'disableAnimation' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Disable animation',
			'description' => 'Freezes the wave animation.',
			'type' => 'checkbox',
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
		'waveColor' => [
			'kind' => 'color',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
		'ditherMode' => [
			'kind' => 'select',
		],
		'palette' => [
			'kind' => 'colors',
		],
		'colorNum' => [
			'kind' => 'number',
		],
		'pixelSize' => [
			'kind' => 'number',
		],
		'scale' => [
			'kind' => 'number',
		],
		'waveSpeed' => [
			'kind' => 'number',
		],
		'waveFrequency' => [
			'kind' => 'number',
		],
		'waveAmplitude' => [
			'kind' => 'number',
		],
		'contrast' => [
			'kind' => 'number',
		],
		'brightness' => [
			'kind' => 'number',
		],
		'enableMouseInteraction' => [
			'kind' => 'bool',
		],
		'mouseEffect' => [
			'kind' => 'select',
		],
		'mouseRadius' => [
			'kind' => 'number',
		],
		'mouseStrength' => [
			'kind' => 'number',
		],
		'trail' => [
			'kind' => 'number',
		],
		'clickRipple' => [
			'kind' => 'bool',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'disableAnimation' => [
			'kind' => 'bool',
		],
		'dpr' => [
			'kind' => 'number',
		],
	],
];
