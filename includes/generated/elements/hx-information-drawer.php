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
		'hx_timing' => 'Timing',
		'hx_style' => 'Style',
		'hx_layout' => 'Layout',
		'rbbAnimation' => 'Animation',
	],
	'controls' => [
		'duration' => [
			'tab' => 'content',
			'group' => 'hx_timing',
			'label' => 'Duration',
			'description' => 'Drawer panel and overlay slide duration in seconds.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.1,
			'max' => 2,
			'inline' => true,
			'default' => 0.65,
		],
		'contentDuration' => [
			'tab' => 'content',
			'group' => 'hx_timing',
			'label' => 'Content duration',
			'description' => 'Duration in seconds of the content fade, staged after the panel opens and before it closes.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.05,
			'max' => 1,
			'inline' => true,
			'default' => 0.25,
		],
		'contentDelay' => [
			'tab' => 'content',
			'group' => 'hx_timing',
			'label' => 'Content delay',
			'description' => 'Delay in seconds before the staged content fades in, measured from when the drawer starts opening.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 2,
			'inline' => true,
			'default' => 0.4,
		],
		'ease' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Ease',
			'description' => 'GSAP easing used by the drawer panel and overlay.',
			'type' => 'text',
			'default' => 'power2.inOut',
		],
		'delay' => [
			'tab' => 'content',
			'group' => 'hx_timing',
			'label' => 'Delay',
			'description' => 'Delay before the drawer animation starts, in seconds.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 1,
			'inline' => true,
			'default' => 0,
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Background color',
			'description' => 'Background color of the drawer panel.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Text color',
			'description' => 'Text and icon color inside the drawer panel.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#111111',
			],
		],
		'sidebarWidth' => [
			'tab' => 'content',
			'group' => 'hx_layout',
			'label' => 'Sidebar width',
			'description' => 'Desktop drawer width. Numbers are treated as viewport-width percentages.',
			'type' => 'number',
			'step' => 1,
			'min' => 40,
			'max' => 90,
			'inline' => true,
			'default' => 60,
		],
		'overlayOpacity' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Overlay opacity',
			'description' => 'Backdrop opacity while the drawer is open.',
			'type' => 'number',
			'step' => 0.01,
			'min' => 0,
			'max' => 0.8,
			'inline' => true,
			'default' => 0.2,
		],
	],
	'props' => [
		'duration' => [
			'kind' => 'number',
		],
		'contentDuration' => [
			'kind' => 'number',
		],
		'contentDelay' => [
			'kind' => 'number',
		],
		'ease' => [
			'kind' => 'text',
		],
		'delay' => [
			'kind' => 'number',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'sidebarWidth' => [
			'kind' => 'number',
		],
		'overlayOpacity' => [
			'kind' => 'number',
		],
	],
];
