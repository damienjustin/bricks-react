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
		'rbbContent' => 'Content',
		'rbbAppearance' => 'Appearance',
		'rbbAnimation' => 'Animation',
		'rbbInteraction' => 'Interaction',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'text' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text',
			'description' => 'Text rendered in ASCII.',
			'type' => 'text',
			'default' => 'Hey!',
		],
		'asciiFontSize' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Character cell size',
			'description' => 'Height of each character cell in pixels. Smaller cells give finer detail.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 8,
		],
		'charset' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Charset',
			'description' => 'Characters from darkest to brightest. Any string works, including Unicode blocks.',
			'type' => 'textarea',
			'default' => ' .\'`^",:;Il!i~+_-?][}{1)(|/tfjrxnuvczXYUJCLQ0OZmwqpdbkhao*#MW&8%B@$',
		],
		'colors' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Colors',
			'description' => 'Gradient for the characters, from the center outward. Up to three colors.',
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
						'hex' => '#ff6188',
					],
					'label' => '#ff6188',
				],
				[
					'id' => 'rbb1',
					'color' => [
						'hex' => '#fc9867',
					],
					'label' => '#fc9867',
				],
				[
					'id' => 'rbb2',
					'color' => [
						'hex' => '#ffd866',
					],
					'label' => '#ffd866',
				],
			],
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text color',
			'description' => 'Color of the text behind the characters.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#fdf9f3',
			],
		],
		'fontFamily' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font family',
			'description' => 'Font for the text and the characters.',
			'type' => 'text',
		],
		'fontWeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font weight',
			'description' => 'Weight of the rendered text.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 600,
		],
		'textScale' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text scale',
			'description' => 'Size of the text relative to the container.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'blocks' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Blocks',
			'description' => 'Opacity of the colored pixel blocks under the characters, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.9,
		],
		'waves' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Waves',
			'description' => 'Strength of the wavy motion. 0 keeps the text flat.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'waveSpeed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Wave speed',
			'description' => 'Speed of the wavy motion.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'chroma' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Chroma',
			'description' => 'Amount of color fringing around the letters.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'tilt' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Tilt',
			'description' => 'How far the text turns toward the pointer.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'hueShift' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Hue shift',
			'description' => 'Rotates the hue as the pointer circles the text. 0 keeps the colors fixed.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1,
		],
		'scramble' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Scramble',
			'description' => 'Size and strength of the glitchy scramble under the pointer, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'clickRipple' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click ripple',
			'description' => 'Sends a ring of characters across the canvas from where you click.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Decodes the text out of random characters on load.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'idle' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Idle',
			'description' => 'Sways the text gently when nobody interacts.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'interactive' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Interactive',
			'description' => 'Reacts to the pointer with tilt, hue, scramble and ripples.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'theme' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Theme',
			'description' => 'Light inverts the colors so the effect works on white pages.',
			'type' => 'select',
			'options' => [
				'dark' => 'Dark',
				'light' => 'Light',
			],
			'inline' => true,
			'default' => 'dark',
		],
	],
	'props' => [
		'text' => [
			'kind' => 'text',
		],
		'asciiFontSize' => [
			'kind' => 'number',
		],
		'charset' => [
			'kind' => 'text',
		],
		'colors' => [
			'kind' => 'colors',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'fontFamily' => [
			'kind' => 'text',
		],
		'fontWeight' => [
			'kind' => 'number',
		],
		'textScale' => [
			'kind' => 'number',
		],
		'blocks' => [
			'kind' => 'number',
		],
		'waves' => [
			'kind' => 'number',
		],
		'waveSpeed' => [
			'kind' => 'number',
		],
		'chroma' => [
			'kind' => 'number',
		],
		'tilt' => [
			'kind' => 'number',
		],
		'hueShift' => [
			'kind' => 'number',
		],
		'scramble' => [
			'kind' => 'number',
		],
		'clickRipple' => [
			'kind' => 'bool',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'idle' => [
			'kind' => 'bool',
		],
		'interactive' => [
			'kind' => 'bool',
		],
		'theme' => [
			'kind' => 'select',
		],
	],
];
