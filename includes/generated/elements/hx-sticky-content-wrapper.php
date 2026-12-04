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
		'hx_motion' => 'Motion',
		'hx_image' => 'Image',
	],
	'controls' => [
		'bgColor' => [
			'tab' => 'content',
			'group' => 'hx_style',
			'label' => 'Bg color',
			'description' => 'Background color of the sticky section, including the gap between the content and image panes.',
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
			'description' => 'Color of the text content and the scroll indicator.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#000000',
			],
		],
		'contentEnterYPercent' => [
			'tab' => 'content',
			'group' => 'hx_motion',
			'label' => 'Content enter y percent',
			'description' => 'Vertical offset (% of content height) each content block starts from before sliding into place.',
			'type' => 'number',
			'step' => 1,
			'min' => 0,
			'max' => 60,
			'inline' => true,
			'default' => 2,
		],
		'initialImageScale' => [
			'tab' => 'content',
			'group' => 'hx_image',
			'label' => 'Initial image scale',
			'description' => 'Scale of an image before it becomes the active image.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 1,
			'max' => 2.5,
			'inline' => true,
			'default' => 1.5,
		],
		'activeImageScale' => [
			'tab' => 'content',
			'group' => 'hx_image',
			'label' => 'Active image scale',
			'description' => 'Scale of the image while it is active on screen.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 1,
			'max' => 2,
			'inline' => true,
			'default' => 1.2,
		],
		'exitImageScale' => [
			'tab' => 'content',
			'group' => 'hx_image',
			'label' => 'Exit image scale',
			'description' => 'Scale of an image after it has exited.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 1,
			'max' => 1.5,
			'inline' => true,
			'default' => 1,
		],
	],
	'props' => [
		'bgColor' => [
			'kind' => 'color',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'contentEnterYPercent' => [
			'kind' => 'number',
		],
		'initialImageScale' => [
			'kind' => 'number',
		],
		'activeImageScale' => [
			'kind' => 'number',
		],
		'exitImageScale' => [
			'kind' => 'number',
		],
	],
];
