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
		'hx_behavior' => 'Behavior',
		'hx_style' => 'Style',
		'rbbAnimation' => 'Animation',
	],
	'controls' => [
		'infinite' => [
			'tab' => 'content',
			'group' => 'hx_behavior',
			'label' => 'Infinite',
			'description' => 'Wraps from the last item back to the first (and vice versa) instead of clamping and disabling the prev/next buttons at the ends.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'direction' => [
			'tab' => 'content',
			'group' => 'hx_behavior',
			'label' => 'Direction',
			'description' => 'Axis the card flips around - horizontal flips on Y with text sliding/tilting left-right, vertical flips on X with text sliding/tilting up-down.',
			'type' => 'select',
			'options' => [
				'horizontal' => 'Horizontal',
				'vertical' => 'Vertical',
			],
			'inline' => true,
			'default' => 'horizontal',
		],
		'autoplay' => [
			'tab' => 'content',
			'group' => 'hx_behavior',
			'label' => 'Autoplay',
			'description' => 'Automatically advances to the next slide on a timer.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'autoplayDelay' => [
			'tab' => 'content',
			'group' => 'hx_behavior',
			'label' => 'Autoplay delay',
			'description' => 'Time between automatic slide changes in milliseconds.',
			'type' => 'number',
			'step' => 100,
			'min' => 1200,
			'max' => 6000,
			'inline' => true,
			'default' => 2600,
		],
		'ease' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Ease',
			'description' => 'CSS cubic-bezier(...) string or a plain GSAP ease name - drives the card flip and both text tweens.',
			'type' => 'text',
			'default' => 'cubic-bezier(1, -0.001, 0.159, 0.838)',
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Text color',
			'description' => 'Color applied to the slide text.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'textSize' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Text size',
			'description' => 'Font size of the slide text. Numbers are treated as pixels; strings can use any CSS length.',
			'type' => 'number',
			'step' => 1,
			'min' => 32,
			'max' => 160,
			'inline' => true,
			'default' => 84,
		],
		'cardWidth' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Card width',
			'description' => 'Width of the card. Numbers are treated as pixels; strings can use any CSS length.',
			'type' => 'number',
			'step' => 10,
			'min' => 280,
			'max' => 1000,
			'inline' => true,
			'default' => 680,
		],
		'cardHeight' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Card height',
			'description' => 'Height of the card. Numbers are treated as pixels; strings can use any CSS length.',
			'type' => 'number',
			'step' => 10,
			'min' => 220,
			'max' => 720,
			'inline' => true,
			'default' => 460,
		],
		'cardBorderRadius' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Card border radius',
			'description' => 'Border radius applied to both card faces. Numbers are treated as pixels; strings can use any CSS length.',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 80,
			'inline' => true,
			'default' => 16,
		],
	],
	'props' => [
		'infinite' => [
			'kind' => 'bool',
		],
		'direction' => [
			'kind' => 'select',
		],
		'autoplay' => [
			'kind' => 'bool',
		],
		'autoplayDelay' => [
			'kind' => 'number',
		],
		'ease' => [
			'kind' => 'text',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'textSize' => [
			'kind' => 'number',
		],
		'cardWidth' => [
			'kind' => 'number',
		],
		'cardHeight' => [
			'kind' => 'number',
		],
		'cardBorderRadius' => [
			'kind' => 'number',
		],
	],
];
