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
					'url' => 'https://picsum.photos/seed/rbb11/800/800',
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
					'url' => 'https://picsum.photos/seed/rbb12/800/800',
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
			'description' => 'Content shown at rest.',
			'type' => 'textarea',
		],
		'secondContent' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Second content',
			'description' => 'Content that builds in pixel by pixel.',
			'type' => 'textarea',
		],
		'pattern' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Pattern',
			'description' => 'Order the pixels arrive in. Pointer starts the wave where the cursor enters, leaves or clicks.',
			'type' => 'select',
			'options' => [
				'pointer' => 'Pointer',
				'random' => 'Random',
				'center' => 'Center',
				'edges' => 'Edges',
				'left-to-right' => 'Left to right',
				'right-to-left' => 'Right to left',
				'top-to-bottom' => 'Top to bottom',
				'bottom-to-top' => 'Bottom to top',
				'diagonal' => 'Diagonal',
				'spiral' => 'Spiral',
			],
			'inline' => true,
			'default' => 'pointer',
		],
		'pixelSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Pixel size',
			'description' => 'Edge length of each pixel in px. Grows automatically when the grid would pass 600 pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 48,
		],
		'gap' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Gap',
			'description' => 'Space between pixels in px while they grow.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'pixelRadius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Pixel radius',
			'description' => 'Corner rounding of the pixels while they grow, as a percentage. 50 starts them as dots.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'pixelScale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Pixel scale',
			'description' => 'Size each pixel pops in at, from 0 to grow out of nothing to 0.9 for a hard pop.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'pixelSpin' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Pixel spin',
			'description' => 'Degrees each pixel turns as it grows in.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Duration',
			'description' => 'Time in ms the wave takes to cross the content.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 400,
		],
		'pixelDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Pixel duration',
			'description' => 'Time in ms a single pixel takes to grow.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 350,
		],
		'randomness' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Randomness',
			'description' => 'Noise mixed into the pattern, from 0 for a clean wave to 1 for a scatter.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.2,
		],
		'bounce' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Bounce',
			'description' => 'How far each pixel overshoots before it settles, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.3,
		],
		'trigger' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Trigger',
			'description' => 'What starts the swap. With none, drive it with active.',
			'type' => 'select',
			'options' => [
				'hover' => 'Hover',
				'click' => 'Click',
				'none' => 'None',
			],
			'inline' => true,
			'default' => 'hover',
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Builds the first content in from pixels on mount.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'initialActive' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Initial active',
			'description' => 'Starts on the second content.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'active' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Active',
			'description' => 'Controls which content shows. Pair it with onActiveChange.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'aspectRatio' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Aspect ratio',
			'description' => 'Aspect ratio of the root.',
			'type' => 'text',
			'default' => '16 / 10',
		],
	],
	'props' => [
		'firstContent' => [
			'kind' => 'html',
		],
		'secondContent' => [
			'kind' => 'html',
		],
		'pattern' => [
			'kind' => 'select',
		],
		'pixelSize' => [
			'kind' => 'number',
		],
		'gap' => [
			'kind' => 'number',
		],
		'pixelRadius' => [
			'kind' => 'number',
		],
		'pixelScale' => [
			'kind' => 'number',
		],
		'pixelSpin' => [
			'kind' => 'number',
		],
		'duration' => [
			'kind' => 'number',
		],
		'pixelDuration' => [
			'kind' => 'number',
		],
		'randomness' => [
			'kind' => 'number',
		],
		'bounce' => [
			'kind' => 'number',
		],
		'trigger' => [
			'kind' => 'select',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'initialActive' => [
			'kind' => 'bool',
		],
		'active' => [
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
			'selector' => '.pixel-swap__layer:nth-child(1)',
		],
		[
			'key' => 'second',
			'label' => 'Second content',
			'type' => 'surface',
			'selector' => '.pixel-swap__layer:nth-child(2)',
		],
	],
];
