<?php
/**
 * GENERATED FILE — do not edit by hand.
 * Source: manifest/components.json + manifest/overrides.mjs (run `npm run generate`).
 *
 * @package BricksReactBits
 */

defined( 'ABSPATH' ) || exit;

return [
	'children' => [],
	'groups' => [
		'rbbAppearance' => 'Appearance',
		'rbbAnimation' => 'Animation',
		'rbbInteraction' => 'Interaction',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'variant' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Variant',
			'description' => 'A ready-made palette with its own gap and speed. Any prop you pass overrides it.',
			'type' => 'select',
			'options' => [
				'default' => 'Default',
				'blue' => 'Blue',
				'yellow' => 'Yellow',
				'pink' => 'Pink',
			],
			'inline' => true,
			'default' => 'default',
		],
		'colors' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Colors',
			'description' => 'Pixel colors, as an array or a comma-separated string. Each pixel picks one at random.',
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
		'glowColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow color',
			'description' => 'Color of the soft light that follows the cursor across the card.',
			'type' => 'color',
			'inline' => true,
		],
		'gap' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Gap',
			'description' => 'Distance between pixels, in px.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 5,
		],
		'pixelSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Pixel size',
			'description' => 'Largest size a pixel grows to, in px.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 2,
		],
		'speed' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Speed',
			'description' => 'How fast the pixels twinkle, from 0 to 100. 0 holds them still.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 35,
		],
		'shape' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shape',
			'description' => 'Shape of each pixel.',
			'type' => 'select',
			'options' => [
				'square' => 'Square',
				'circle' => 'Circle',
				'diamond' => 'Diamond',
			],
			'inline' => true,
			'default' => 'square',
		],
		'origin' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Origin',
			'description' => 'Where the reveal wave starts: the middle of the card, or wherever the pointer enters.',
			'type' => 'select',
			'options' => [
				'center' => 'Center',
				'pointer' => 'Pointer',
			],
			'inline' => true,
			'default' => 'center',
		],
		'revealDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Reveal duration',
			'description' => 'How long the wave takes to sweep across the card, in ms.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 600,
		],
		'spotlight' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Spotlight',
			'description' => 'How much pixels near the cursor swell and brighten, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'glow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glow',
			'description' => 'Strength of the soft light under the pixels.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'opacity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Opacity',
			'description' => 'Opacity of the pixels and glow. Lower it to keep text on the card easy to read.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.35,
		],
		'fade' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Fade',
			'description' => 'Fades the pixels out toward the middle so they frame your content, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.7,
		],
		'trigger' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Trigger',
			'description' => 'What turns the effect on: hovering or focusing the card, clicking it on and off, or always on.',
			'type' => 'select',
			'options' => [
				'hover' => 'Hover',
				'click' => 'Click',
				'always' => 'Always',
			],
			'inline' => true,
			'default' => 'hover',
		],
		'clickPulse' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click pulse',
			'description' => 'Clicking sends a ripple of brighter pixels out from the click.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Plays the reveal once when the card first scrolls into view.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'introDelay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro delay',
			'description' => 'Wait before the intro, in ms. Stagger it across a row of cards.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'noFocus' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'No focus',
			'description' => 'Stops keyboard focus from triggering the effect.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'theme' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Theme',
			'description' => 'Color theme of the card.',
			'type' => 'select',
			'options' => [
				'dark' => 'Dark',
				'light' => 'Light',
			],
			'inline' => true,
			'default' => 'dark',
		],
		'radius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Radius',
			'description' => 'Corner radius of the card, in px.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 24,
		],
	],
	'props' => [
		'variant' => [
			'kind' => 'select',
		],
		'colors' => [
			'kind' => 'colors',
		],
		'glowColor' => [
			'kind' => 'color',
		],
		'gap' => [
			'kind' => 'number',
		],
		'pixelSize' => [
			'kind' => 'number',
		],
		'speed' => [
			'kind' => 'number',
		],
		'shape' => [
			'kind' => 'select',
		],
		'origin' => [
			'kind' => 'select',
		],
		'revealDuration' => [
			'kind' => 'number',
		],
		'spotlight' => [
			'kind' => 'number',
		],
		'glow' => [
			'kind' => 'number',
		],
		'opacity' => [
			'kind' => 'number',
		],
		'fade' => [
			'kind' => 'number',
		],
		'trigger' => [
			'kind' => 'select',
		],
		'clickPulse' => [
			'kind' => 'bool',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'introDelay' => [
			'kind' => 'number',
		],
		'noFocus' => [
			'kind' => 'bool',
		],
		'theme' => [
			'kind' => 'select',
		],
		'radius' => [
			'kind' => 'number',
		],
	],
	'parts' => [
		[
			'key' => 'card',
			'label' => 'Card',
			'type' => 'box',
			'selector' => '.pixel-card',
		],
	],
];
