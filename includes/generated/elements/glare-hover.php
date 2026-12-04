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
			'name' => 'block',
			'label' => 'Content',
			'children' => [
				[
					'name' => 'text-basic',
					'settings' => [
						'text' => 'Hover me',
					],
				],
			],
		],
	],
	'groups' => [
		'rbbAppearance' => 'Appearance',
		'rbbAnimation' => 'Animation',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'mode' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Mode',
			'description' => 'Sweep on hover, follow the cursor, shine on a timer, or sweep on click.',
			'type' => 'select',
			'options' => [
				'hover' => 'Hover',
				'follow' => 'Follow',
				'loop' => 'Loop',
				'click' => 'Click',
			],
			'inline' => true,
			'default' => 'hover',
		],
		'variant' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Variant',
			'description' => 'Shape of the glare: one bright streak, a double streak like glass, or a soft wide sheen.',
			'type' => 'select',
			'options' => [
				'streak' => 'Streak',
				'twin' => 'Twin',
				'sheen' => 'Sheen',
			],
			'inline' => true,
			'default' => 'streak',
		],
		'glareColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glare color',
			'description' => 'Color of the glare. Any CSS color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'glareOpacity' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glare opacity',
			'description' => 'Brightness of the glare, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'glareSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Glare size',
			'description' => 'Width of the glare as a percentage of the element\'s diagonal.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 30,
		],
		'softness' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Softness',
			'description' => 'How soft the core of the glare is, from 0 to 1.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.6,
		],
		'glareAngle' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Glare angle',
			'description' => 'Direction the glare travels, in degrees.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => -45,
		],
		'blendMode' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Blend mode',
			'description' => 'How the glare mixes with the content: screen, normal, overlay or soft-light.',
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
			'default' => 'screen',
		],
		'rimGlint' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Rim glint',
			'description' => 'Lets the edge catch the light where the glare crosses it.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'transitionDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Transition duration',
			'description' => 'How long one sweep takes, in milliseconds.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 650,
		],
		'interval' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Interval',
			'description' => 'Seconds between shines in loop mode.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 3,
		],
		'playOnce' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Play once',
			'description' => 'In hover mode, sweeps only on the way in instead of again on the way out.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'intro' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Intro',
			'description' => 'Sweeps once when the element first scrolls into view.',
			'type' => 'checkbox',
			'inline' => true,
		],
		'width' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Width',
			'description' => 'Width of the element.',
			'type' => 'text',
			'default' => 'auto',
		],
		'height' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Height',
			'description' => 'Height of the element.',
			'type' => 'text',
			'default' => 'auto',
		],
		'background' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Background',
			'description' => 'Background of the element.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'raw' => 'transparent',
			],
		],
		'borderRadius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Border radius',
			'description' => 'Corner radius of the element.',
			'type' => 'text',
			'default' => '10px',
		],
		'borderColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Border color',
			'description' => 'Border color of the element.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'raw' => 'transparent',
			],
		],
	],
	'props' => [
		'mode' => [
			'kind' => 'select',
		],
		'variant' => [
			'kind' => 'select',
		],
		'glareColor' => [
			'kind' => 'color',
		],
		'glareOpacity' => [
			'kind' => 'number',
		],
		'glareSize' => [
			'kind' => 'number',
		],
		'softness' => [
			'kind' => 'number',
		],
		'glareAngle' => [
			'kind' => 'number',
		],
		'blendMode' => [
			'kind' => 'select',
		],
		'rimGlint' => [
			'kind' => 'bool',
		],
		'transitionDuration' => [
			'kind' => 'number',
		],
		'interval' => [
			'kind' => 'number',
		],
		'playOnce' => [
			'kind' => 'bool',
		],
		'intro' => [
			'kind' => 'bool',
		],
		'width' => [
			'kind' => 'text',
		],
		'height' => [
			'kind' => 'text',
		],
		'background' => [
			'kind' => 'color',
		],
		'borderRadius' => [
			'kind' => 'text',
		],
		'borderColor' => [
			'kind' => 'color',
		],
	],
];
