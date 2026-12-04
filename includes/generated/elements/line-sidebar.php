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
		'rbbContent' => 'Content',
		'rbbAppearance' => 'Appearance',
		'rbbAnimation' => 'Animation',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'items' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Items',
			'description' => 'Labels rendered as the list of sidebar entries.',
			'type' => 'repeater',
			'titleProperty' => 'text',
			'fields' => [
				'text' => [
					'label' => 'Label',
					'type' => 'text',
				],
				'link' => [
					'label' => 'Link',
					'type' => 'link',
				],
				'newTab' => [
					'label' => 'Open in new tab',
					'type' => 'checkbox',
				],
			],
		],
		'accentColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Accent color',
			'description' => 'Color items and markers shift toward as the cursor gets close.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#a855f7',
			],
		],
		'textColor' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text color',
			'description' => 'Resting color of the item labels.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#c4c4c4',
			],
		],
		'markerColor' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Marker color',
			'description' => 'Resting color of the leading marker lines.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#6c6c6c',
			],
		],
		'showIndex' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show index',
			'description' => 'Show the zero-padded index before each label.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'showMarker' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Show marker',
			'description' => 'Show the marker lines (and short ticks) beside each item.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'proximityRadius' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Proximity radius',
			'description' => 'Vertical distance in pixels within which the cursor influences an item.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 100,
		],
		'maxShift' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Max shift',
			'description' => 'Maximum horizontal shift in pixels the label slides at full proximity.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 30,
		],
		'falloff' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Falloff',
			'description' => 'Curve mapping cursor distance to the proximity effect.',
			'type' => 'select',
			'options' => [
				'linear' => 'Linear',
				'smooth' => 'Smooth',
				'sharp' => 'Sharp',
			],
			'inline' => true,
			'default' => 'smooth',
		],
		'markerLength' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Marker length',
			'description' => 'Length in pixels of the marker line; the in-between ticks scale from this too.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 60,
		],
		'markerGap' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Marker gap',
			'description' => 'Gap in pixels between the labels and the markers.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0,
		],
		'tickScale' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Tick scale',
			'description' => 'Length of the in-between ticks as a fraction of markerLength.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 0.5,
		],
		'scaleTick' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Scale tick',
			'description' => 'When true, the in-between ticks also grow with cursor proximity.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'itemGap' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Item gap',
			'description' => 'Vertical gap between items in pixels.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 20,
		],
		'fontSize' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Font size',
			'description' => 'Font size of the labels in rem.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
			'default' => 1.1,
		],
		'smoothing' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Smoothing',
			'description' => 'Transition duration in milliseconds for the proximity response.',
			'type' => 'number',
			'step' => 1,
			'inline' => true,
			'default' => 100,
		],
		'defaultActive' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Default active',
			'description' => 'Index of the item selected on mount.',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'menu' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'WordPress menu',
			'description' => 'Its items replace the items below.',
			'type' => 'select',
			'options' => [],
			'rbbMenus' => true,
			'placeholder' => '—',
		],
	],
	'props' => [
		'items' => [
			'kind' => 'items',
			'fields' => [
				'text' => [
					'type' => 'text',
				],
				'link' => [
					'type' => 'link',
				],
				'newTab' => [
					'type' => 'checkbox',
				],
			],
		],
		'accentColor' => [
			'kind' => 'color',
		],
		'textColor' => [
			'kind' => 'color',
		],
		'markerColor' => [
			'kind' => 'color',
		],
		'showIndex' => [
			'kind' => 'bool',
		],
		'showMarker' => [
			'kind' => 'bool',
		],
		'proximityRadius' => [
			'kind' => 'number',
		],
		'maxShift' => [
			'kind' => 'number',
		],
		'falloff' => [
			'kind' => 'select',
		],
		'markerLength' => [
			'kind' => 'number',
		],
		'markerGap' => [
			'kind' => 'number',
		],
		'tickScale' => [
			'kind' => 'number',
		],
		'scaleTick' => [
			'kind' => 'bool',
		],
		'itemGap' => [
			'kind' => 'number',
		],
		'fontSize' => [
			'kind' => 'number',
		],
		'smoothing' => [
			'kind' => 'number',
		],
		'defaultActive' => [
			'kind' => 'number',
		],
		'menu' => [
			'kind' => 'menu',
		],
	],
	'parts' => [
		[
			'key' => 'label',
			'label' => 'Items',
			'type' => 'box',
			'selector' => '.line-sidebar__label',
		],
		[
			'key' => 'activeLabel',
			'label' => 'Current item',
			'type' => 'box',
			'selector' => '.line-sidebar__item[aria-current] .line-sidebar__label',
		],
		[
			'key' => 'index',
			'label' => 'Numbers',
			'type' => 'text',
			'selector' => '.line-sidebar__index',
		],
		[
			'key' => 'marker',
			'label' => 'Markers',
			'type' => 'surface',
			'selector' => '.line-sidebar__marker',
		],
	],
];
