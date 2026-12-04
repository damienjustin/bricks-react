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
		'hx_motion' => 'Motion',
		'hx_style' => 'Style',
		'hx_text' => 'Text',
		'rbbAnimation' => 'Animation',
	],
	'controls' => [
		'scrollLength' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Scroll length',
			'description' => 'Total scroll distance the spread plays out over, in vh. Sets the section height.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 350,
		],
		'clusterRotation' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Cluster rotation',
			'description' => 'Fan the clustered stack with each card\'s own angle, or start every card flat.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'stackScale' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Stack scale',
			'description' => 'Scale of the cards while clustered, before they spread out to full size.',
			'type' => 'number',
			'step' => 0.02,
			'min' => 0.5,
			'max' => 1,
			'inline' => true,
			'default' => 0.82,
		],
		'cardRadius' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Card radius',
			'description' => 'Corner radius on each card, in px (desktop only - tablet/mobile keep their responsive radius).',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 40,
			'inline' => true,
			'default' => 8,
		],
		'bgColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Bg color',
			'description' => 'Background color of the section behind the cards.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ececeb',
			],
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'hx_text',
			'label' => 'Text color',
			'description' => 'Color of the centre headline and subtitle.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#141414',
			],
		],
		'textFadeStart' => [
			'tab' => 'content',
			'group' => 'hx_text',
			'label' => 'Text fade start',
			'description' => 'Scroll progress (0-1) where the centre text starts fading in.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 0.6,
			'inline' => true,
			'default' => 0.3,
		],
	],
	'props' => [
		'scrollLength' => [
			'kind' => 'number',
		],
		'clusterRotation' => [
			'kind' => 'bool',
		],
		'stackScale' => [
			'kind' => 'number',
		],
		'cardRadius' => [
			'kind' => 'number',
		],
		'bgColor' => [
			'kind' => 'color',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'textFadeStart' => [
			'kind' => 'number',
		],
	],
];
