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
		'hx_content' => 'Content',
		'hx_colors' => 'Colors',
		'hx_hover' => 'Hover',
		'rbbContent' => 'Content',
		'rbbAnimation' => 'Animation',
	],
	'controls' => [
		'btnText' => [
			'tab' => 'content',
			'group' => 'hx_content',
			'label' => 'Button text',
			'description' => 'Button label text.',
			'type' => 'text',
			'default' => 'Hover Me',
		],
		'bgColor' => [
			'tab' => 'content',
			'group' => 'hx_colors',
			'label' => 'Bg color',
			'description' => 'Resting button background color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ff5f00',
			],
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'hx_colors',
			'label' => 'Text color',
			'description' => 'Resting label color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'fillBgColor' => [
			'tab' => 'content',
			'group' => 'hx_colors',
			'label' => 'Fill bg color',
			'description' => 'Circle fill color before hover.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'fillTextColor' => [
			'tab' => 'content',
			'group' => 'hx_colors',
			'label' => 'Fill text color',
			'description' => 'Label color inside the fill before hover.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ff5f00',
			],
		],
		'hoverFillBgColor' => [
			'tab' => 'content',
			'group' => 'hx_hover',
			'label' => 'Hover fill bg color',
			'description' => 'Expanded fill color on hover.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffffff',
			],
		],
		'hoverFillTextColor' => [
			'tab' => 'content',
			'group' => 'hx_hover',
			'label' => 'Hover fill text color',
			'description' => 'Label color inside the expanded fill on hover.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ff5f00',
			],
		],
		'arrowColor' => [
			'tab' => 'content',
			'group' => 'hx_hover',
			'label' => 'Arrow color',
			'description' => 'Arrow color before hover. Falls back to fillTextColor when unset.',
			'type' => 'color',
			'inline' => true,
		],
		'hoverArrowColor' => [
			'tab' => 'content',
			'group' => 'hx_hover',
			'label' => 'Hover arrow color',
			'description' => 'Arrow color after hover. Falls back to hoverFillTextColor when unset.',
			'type' => 'color',
			'inline' => true,
		],
		'href' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Link',
			'description' => 'Link destination URL for the anchor.',
			'type' => 'link',
		],
		'icon' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Icon',
			'description' => 'Replaces the arrow.',
			'type' => 'icon',
		],
		'animationDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Animation duration (s)',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.1,
			'max' => 2,
			'inline' => true,
			'default' => 0.45,
		],
	],
	'props' => [
		'btnText' => [
			'kind' => 'text',
		],
		'bgColor' => [
			'kind' => 'color',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'fillBgColor' => [
			'kind' => 'color',
		],
		'fillTextColor' => [
			'kind' => 'color',
		],
		'hoverFillBgColor' => [
			'kind' => 'color',
		],
		'hoverFillTextColor' => [
			'kind' => 'color',
		],
		'arrowColor' => [
			'kind' => 'color',
		],
		'hoverArrowColor' => [
			'kind' => 'color',
		],
		'href' => [
			'kind' => 'link',
		],
		'icon' => [
			'kind' => 'icon',
		],
		'animationDuration' => [
			'kind' => 'number',
		],
	],
	'parts' => [
		[
			'key' => 'button',
			'label' => 'Button',
			'type' => 'box',
		],
		[
			'key' => 'label',
			'label' => 'Label',
			'type' => 'text',
			'selector' => '.pb-px',
		],
		[
			'key' => 'circle',
			'label' => 'Arrow circle',
			'type' => 'button',
		],
	],
];
