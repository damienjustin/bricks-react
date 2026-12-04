<?php
/**
 * GENERATED FILE — do not edit by hand.
 * Source: manifest/components.json + manifest/overrides.mjs (run `npm run generate`).
 *
 * @package BricksReactBits
 */

defined( 'ABSPATH' ) || exit;

return [
	'children' => [
		[
			'name' => 'image',
			'label' => 'First content',
			'settings' => [
				'image' => [
					'url' => 'https://picsum.photos/seed/rbb13/800/800',
					'external' => true,
				],
				'_width' => '100%',
			],
		],
		[
			'name' => 'image',
			'label' => 'Second content',
			'settings' => [
				'image' => [
					'url' => 'https://picsum.photos/seed/rbb14/800/800',
					'external' => true,
				],
				'_width' => '100%',
			],
		],
	],
	'groups' => [
		'rbbContent' => 'Content',
		'rbbAppearance' => 'Appearance',
		'rbbAnimation' => 'Animation',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'firstContent' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'First content',
			'description' => 'Content shown by default.',
			'type' => 'textarea',
		],
		'secondContent' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Second content',
			'description' => 'Content revealed by the transition.',
			'type' => 'textarea',
		],
		'gridSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Grid size',
			'description' => 'Number of pixels across the card. Rows follow so every pixel stays square.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 10,
		],
		'pixelColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Pixel color',
			'description' => 'Color of the pixels. Any CSS color works.',
			'type' => 'color',
			'inline' => true,
		],
		'mosaic' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Mosaic',
			'description' => 'Gives each pixel a slightly different tone of the pixel color, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'animationStepDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Animation step duration',
			'description' => 'Seconds the pixels take to cover the card, and again to clear it.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.4,
		],
		'pattern' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Pattern',
			'description' => 'Order the pixels appear in. Ripple spreads from the pointer and wipe sweeps in from the edge it crossed.',
			'type' => 'select',
			'options' => [
				'random' => 'Random',
				'dither' => 'Dither',
				'ripple' => 'Ripple',
				'wipe' => 'Wipe',
			],
			'inline' => true,
			'default' => 'random',
		],
		'randomness' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Randomness',
			'description' => 'Breaks up the ripple and wipe fronts, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.3,
		],
		'pixelAnimation' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Pixel animation',
			'description' => 'How each pixel appears and disappears.',
			'type' => 'select',
			'options' => [
				'pop' => 'Pop',
				'grow' => 'Grow',
				'fade' => 'Fade',
			],
			'inline' => true,
			'default' => 'pop',
		],
		'pixelShape' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Pixel shape',
			'description' => 'Shape of the pixels while the transition runs. They merge into a solid cover at the midpoint.',
			'type' => 'select',
			'options' => [
				'square' => 'Square',
				'rounded' => 'Rounded',
				'circle' => 'Circle',
			],
			'inline' => true,
			'default' => 'square',
		],
		'gap' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Gap',
			'description' => 'Space between pixels in pixels.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'fps' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Frames per second',
			'description' => 'Steps per second of the pixel animation. 0 keeps it smooth.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 0,
		],
		'trigger' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Trigger',
			'description' => 'What starts the transition.',
			'type' => 'select',
			'options' => [
				'hover' => 'Hover',
				'click' => 'Click',
			],
			'inline' => true,
			'default' => 'hover',
		],
		'active' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Active',
			'description' => 'Controls the state from outside. Pair it with onActiveChange.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'once' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Once',
			'description' => 'Keeps the second content once it has been revealed.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'aspectRatio' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Aspect ratio',
			'description' => 'Height of the card. Percentages work like padding-top (\'125%\'), anything else is a CSS ratio (\'4 / 5\').',
			'type' => 'text',
			'default' => '100%',
		],
	],
	'props' => [
		'firstContent' => [
			'kind' => 'html',
		],
		'secondContent' => [
			'kind' => 'html',
		],
		'gridSize' => [
			'kind' => 'number',
		],
		'pixelColor' => [
			'kind' => 'color',
		],
		'mosaic' => [
			'kind' => 'number',
		],
		'animationStepDuration' => [
			'kind' => 'number',
		],
		'pattern' => [
			'kind' => 'select',
		],
		'randomness' => [
			'kind' => 'number',
		],
		'pixelAnimation' => [
			'kind' => 'select',
		],
		'pixelShape' => [
			'kind' => 'select',
		],
		'gap' => [
			'kind' => 'number',
		],
		'fps' => [
			'kind' => 'number',
		],
		'trigger' => [
			'kind' => 'select',
		],
		'active' => [
			'kind' => 'bool',
		],
		'once' => [
			'kind' => 'bool',
		],
		'aspectRatio' => [
			'kind' => 'text',
		],
	],
	'parts' => [
		[
			'key' => 'first',
			'label' => 'First content',
			'type' => 'surface',
			'selector' => '.pixelated-image-card__default',
		],
		[
			'key' => 'second',
			'label' => 'Second content',
			'type' => 'surface',
			'selector' => '.pixelated-image-card__active',
		],
	],
];
