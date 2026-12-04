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
		'hx_style' => 'Style',
		'rbbContent' => 'Content',
	],
	'controls' => [
		'bgColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Bg color',
			'description' => 'Background color of the section.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#111111',
			],
		],
		'text' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text',
			'description' => 'Headline text; word count also sets the scroll section height.',
			'type' => 'textarea',
			'default' => 'Build faster. Animate better. Ship smarter. Hyperiux Vault gives you the tools to create high-performance interfaces that look premium and feel effortless.',
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text color',
			'type' => 'color',
			'inline' => true,
		],
	],
	'props' => [
		'bgColor' => [
			'kind' => 'color',
		],
		'text' => [
			'kind' => 'textarea',
		],
		'textColor' => [
			'kind' => 'color',
		],
	],
];
