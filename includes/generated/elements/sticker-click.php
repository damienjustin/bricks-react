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
					'name' => 'heading',
					'settings' => [
						'text' => 'Click anywhere',
						'tag' => 'h2',
					],
				],
			],
		],
	],
	'groups' => [
		'rbbContent' => 'Content',
		'rbbAppearance' => 'Appearance',
		'rbbAnimation' => 'Animation',
		'rbbInteraction' => 'Interaction',
	],
	'controls' => [
		'images' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Stickers',
			'description' => 'Transparent PNG, WebP or SVG images. Leave empty to use the built-in stickers.',
			'type' => 'image-gallery',
		],
		'order' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Order',
			'type' => 'select',
			'options' => [
				'random' => 'Random',
				'sequence' => 'In order',
			],
			'inline' => true,
			'default' => 'random',
		],
		'initialStickers' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Stickers already placed',
			'description' => 'Stickers shown before any click, so visitors see what happens.',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 20,
			'inline' => true,
			'default' => 3,
		],
		'size' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Size (px)',
			'type' => 'number',
			'step' => 1,
			'min' => 24,
			'max' => 600,
			'inline' => true,
			'default' => 120,
		],
		'sizeVariation' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Size variation (%)',
			'description' => 'Each sticker is up to this much smaller or larger.',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 80,
			'inline' => true,
			'default' => 20,
		],
		'maxRotation' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Max rotation (deg)',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 180,
			'inline' => true,
			'default' => 25,
		],
		'outline' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Sticker outline',
			'description' => 'White die-cut edge around each image.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'outlineWidth' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Outline width (px)',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 20,
			'inline' => true,
			'default' => 4,
		],
		'outlineColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Outline color',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'shadow' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Shadow',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'minHeight' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Min height (px)',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 2000,
			'inline' => true,
			'default' => 360,
		],
		'slapDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Slap duration (s)',
			'description' => 'Time for a sticker to land.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 3,
			'inline' => true,
			'default' => 0.45,
		],
		'lifetime' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Lifetime (s)',
			'description' => 'Stickers peel off after this time. 0 keeps them.',
			'type' => 'number',
			'step' => 0.5,
			'min' => 0,
			'max' => 120,
			'inline' => true,
			'default' => 0,
		],
		'maxStickers' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Max stickers',
			'description' => 'Beyond this number, the oldest sticker peels off.',
			'type' => 'number',
			'step' => 1,
			'min' => 1,
			'max' => 200,
			'inline' => true,
			'default' => 15,
		],
		'area' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Click area',
			'type' => 'select',
			'options' => [
				'element' => 'This element',
				'page' => 'Whole page',
			],
			'inline' => true,
			'default' => 'element',
		],
		'ignoreLinks' => [
			'tab' => 'content',
			'group' => 'rbbInteraction',
			'label' => 'Not on links and buttons',
			'description' => 'Clicks on links, buttons and form fields do not drop a sticker.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
	],
	'props' => [
		'images' => [
			'kind' => 'images',
		],
		'order' => [
			'kind' => 'select',
		],
		'initialStickers' => [
			'kind' => 'number',
		],
		'size' => [
			'kind' => 'number',
		],
		'sizeVariation' => [
			'kind' => 'number',
		],
		'maxRotation' => [
			'kind' => 'number',
		],
		'outline' => [
			'kind' => 'bool',
		],
		'outlineWidth' => [
			'kind' => 'number',
		],
		'outlineColor' => [
			'kind' => 'color',
		],
		'shadow' => [
			'kind' => 'bool',
		],
		'minHeight' => [
			'kind' => 'number',
		],
		'slapDuration' => [
			'kind' => 'number',
		],
		'lifetime' => [
			'kind' => 'number',
		],
		'maxStickers' => [
			'kind' => 'number',
		],
		'area' => [
			'kind' => 'select',
		],
		'ignoreLinks' => [
			'kind' => 'bool',
		],
	],
	'parts' => [
		[
			'key' => 'sticker',
			'label' => 'Stickers',
			'type' => 'box',
			'selector' => '.bs-sticker-layer img',
		],
	],
];
