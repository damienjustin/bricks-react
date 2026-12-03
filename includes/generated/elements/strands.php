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
			'description' => 'Colors of the strands, in order: the red top edge of the bulge, orange, amber, the warm white core, cyan, blue and deep blue. Fewer colors are spread across these roles.',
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
						'hex' => '#d95b56',
					],
					'label' => '#d95b56',
				],
				[
					'id' => 'rbb1',
					'color' => [
						'hex' => '#ba5046',
					],
					'label' => '#ba5046',
				],
				[
					'id' => 'rbb2',
					'color' => [
						'hex' => '#ffa24c',
					],
					'label' => '#ffa24c',
				],
				[
					'id' => 'rbb3',
					'color' => [
						'hex' => '#ffe0b3',
					],
					'label' => '#ffe0b3',
				],
				[
					'id' => 'rbb4',
					'color' => [
						'hex' => '#93f1ff',
					],
					'label' => '#93f1ff',
				],
				[
					'id' => 'rbb5',
					'color' => [
						'hex' => '#3569fa',
					],
					'label' => '#3569fa',
				],
				[
					'id' => 'rbb6',
					'color' => [
						'hex' => '#193d9b',
					],
					'label' => '#193d9b',
				],
			],
		],
		'count' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Count',
			'description' => 'How many strands show inside the bulge of light, from 1 to 3.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 3,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'How fast the light turns. 0 holds it still.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'amplitude' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Amplitude',
			'description' => 'How tall the arch rises and how deeply the ribbon curves.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'waviness' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Waviness',
			'description' => 'How tightly the ribbon twists along its length.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'energy' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Energy',
			'description' => 'How lively the light is on its own, from 0 to 1. 0 rests as a calm white line, 1 keeps the ribbons fully open.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.65,
		],
		'thickness' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Thickness',
			'description' => 'How thick the edges of the light are, and the white core where the ribbon turns edge-on.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'spread' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Spread',
			'description' => 'How wide the ribbon opens, fanning its colors out.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'glow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow',
			'description' => 'Strength of the soft glow around the light.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'taper' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Taper',
			'description' => 'How quickly the light fades toward the sides of the orb.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'intensity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Intensity',
			'description' => 'Overall brightness of the light.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'saturation' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Saturation',
			'description' => 'Color saturation of the light. 0 is greyscale.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'hueShift' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Hue shift',
			'description' => 'Rotates the colors of the light around the color wheel, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'scale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Scale',
			'description' => 'Width of the light.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'glass' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Glass',
			'description' => 'Shows the glass orb. Turn it off for the light on its own.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'glassSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glass size',
			'description' => 'Size of the glass orb.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'refraction' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Refraction',
			'description' => 'How strongly the edge of the glass bends the light, wrapping the colors around its rim.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'rim' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Rim',
			'description' => 'Brightness of the glass rim and the light it catches.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'dispersion' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Dispersion',
			'description' => 'Amount of rainbow color separation along the edge of the glass.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'listening' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Listening',
			'description' => 'Animates the orb as if it were hearing someone speak.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'level' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Level',
			'description' => 'Drives the orb from your own audio level, from 0 to 1, for example a microphone volume. Overrides listening.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'interactive' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Interactive',
			'description' => 'The light tilts toward the cursor and stirs as it gets close.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'clickPulse' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click pulse',
			'description' => 'Clicking sends a burst of motion through the light.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'The orb fades in and the light unfolds from the center when it first appears.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'lightMode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Light mode',
			'description' => 'For light pages. The orb turns into frosted white glass and the strands use deeper colors with a warm core.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'opacity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Opacity',
			'description' => 'Overall opacity.',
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
		'count' => [
			'kind' => 'number',
		],
		'speed' => [
			'kind' => 'number',
		],
		'amplitude' => [
			'kind' => 'number',
		],
		'waviness' => [
			'kind' => 'number',
		],
		'energy' => [
			'kind' => 'number',
		],
		'thickness' => [
			'kind' => 'number',
		],
		'spread' => [
			'kind' => 'number',
		],
		'glow' => [
			'kind' => 'number',
		],
		'taper' => [
			'kind' => 'number',
		],
		'intensity' => [
			'kind' => 'number',
		],
		'saturation' => [
			'kind' => 'number',
		],
		'hueShift' => [
			'kind' => 'number',
		],
		'scale' => [
			'kind' => 'number',
		],
		'glass' => [
			'kind' => 'bool',
		],
		'glassSize' => [
			'kind' => 'number',
		],
		'refraction' => [
			'kind' => 'number',
		],
		'rim' => [
			'kind' => 'number',
		],
		'dispersion' => [
			'kind' => 'number',
		],
		'listening' => [
			'kind' => 'bool',
		],
		'level' => [
			'kind' => 'number',
		],
		'interactive' => [
			'kind' => 'bool',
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
		'maxDevicePixelRatio' => [
			'kind' => 'number',
		],
	],
];
