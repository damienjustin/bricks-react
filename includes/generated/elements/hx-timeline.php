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
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'textColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Text color',
			'description' => 'Text color used for the timeline title, dates, and milestone descriptions.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#000000',
			],
		],
		'mutedTextColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Muted text color',
			'description' => 'Secondary text color for descriptions and the period label.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#3f3f46',
			],
		],
		'activeColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Active color',
			'description' => 'Accent color shared by the active timeline line, dots, and milestone stems.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ff5f00',
			],
		],
		'backgroundColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Background color',
			'description' => 'Background color of the timeline section.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'title' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Title',
			'type' => 'text',
			'default' => 'Product Storyline',
		],
		'periodLabel' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Period label',
			'type' => 'text',
			'default' => '2020-2026',
		],
		'imageUrl' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Image',
			'type' => 'image',
			'default' => [
				'url' => 'https://picsum.photos/1600/900',
				'external' => true,
			],
		],
		'imageAlt' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Image alt',
			'type' => 'text',
			'default' => 'Modern office workspace',
		],
	],
	'props' => [
		'textColor' => [
			'kind' => 'color',
		],
		'mutedTextColor' => [
			'kind' => 'color',
		],
		'activeColor' => [
			'kind' => 'color',
		],
		'backgroundColor' => [
			'kind' => 'color',
		],
		'title' => [
			'kind' => 'text',
		],
		'periodLabel' => [
			'kind' => 'text',
		],
		'imageUrl' => [
			'kind' => 'image',
		],
		'imageAlt' => [
			'kind' => 'text',
		],
	],
];
