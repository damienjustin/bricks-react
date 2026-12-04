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
		'hx_colors' => 'Colors',
		'hx_behavior' => 'Behavior',
		'hx_timing' => 'Timing',
		'rbbContent' => 'Content',
		'rbbAnimation' => 'Animation',
		'rbbSettings' => 'Settings',
	],
	'controls' => [
		'baseColor' => [
			'tab' => 'content',
			'group' => 'hx_colors',
			'label' => 'Base color',
			'description' => 'Base reveal rectangle color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ea580c',
			],
		],
		'overlayColor' => [
			'tab' => 'content',
			'group' => 'hx_colors',
			'label' => 'Overlay color',
			'description' => 'Overlay reveal rectangle color.',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#111111',
			],
		],
		'useOverlay' => [
			'tab' => 'content',
			'group' => 'hx_behavior',
			'label' => 'Use overlay',
			'description' => 'Enables the overlay pass.',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
		'stagger' => [
			'tab' => 'content',
			'group' => 'hx_timing',
			'label' => 'Stagger',
			'description' => 'Delay between line reveals.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 1,
			'inline' => true,
			'default' => 0.2,
		],
		'coverDuration' => [
			'tab' => 'content',
			'group' => 'hx_timing',
			'label' => 'Cover duration',
			'description' => 'Cover animation duration.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.1,
			'max' => 2,
			'inline' => true,
			'default' => 0.34,
		],
		'revealDuration' => [
			'tab' => 'content',
			'group' => 'hx_timing',
			'label' => 'Reveal duration',
			'description' => 'Reveal animation duration.',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.1,
			'max' => 2,
			'inline' => true,
			'default' => 0.42,
		],
		'direction' => [
			'tab' => 'content',
			'group' => 'hx_behavior',
			'label' => 'Direction',
			'description' => 'Reveal direction.',
			'type' => 'select',
			'options' => [
				'left' => 'Left',
				'right' => 'Right',
				'top' => 'Top',
				'bottom' => 'Bottom',
			],
			'inline' => true,
			'default' => 'left',
		],
		'overlayEnterDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Overlay enter duration',
			'description' => 'Overlay rectangle cover duration in seconds.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.24,
		],
		'overlayExitDuration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Overlay exit duration',
			'description' => 'Overlay rectangle uncover duration in seconds.',
			'type' => 'number',
			'step' => 0.01,
			'inline' => true,
			'default' => 0.28,
		],
		'children' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text',
			'type' => 'textarea',
			'default' => 'Rectangular text reveal in motion.',
		],
		'as' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'As',
			'type' => 'select',
			'options' => [
				'div' => 'Div',
				'h1' => 'H1',
				'h2' => 'H2',
				'h3' => 'H3',
				'h4' => 'H4',
				'h5' => 'H5',
				'h6' => 'H6',
				'p' => 'P',
				'span' => 'Span',
			],
			'inline' => true,
		],
		'insetX' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Inset x',
			'type' => 'text',
		],
		'insetY' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Inset y',
			'type' => 'text',
		],
		'triggerStart' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Trigger start',
			'type' => 'text',
		],
		'once' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Once',
			'type' => 'checkbox',
			'inline' => true,
		],
		'delay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Delay',
			'type' => 'number',
			'step' => 0.1,
			'inline' => true,
		],
		'toggleActions' => [
			'tab' => 'content',
			'group' => 'rbbSettings',
			'label' => 'Toggle actions',
			'type' => 'text',
		],
	],
	'props' => [
		'baseColor' => [
			'kind' => 'color',
		],
		'overlayColor' => [
			'kind' => 'color',
		],
		'useOverlay' => [
			'kind' => 'bool',
		],
		'stagger' => [
			'kind' => 'number',
		],
		'coverDuration' => [
			'kind' => 'number',
		],
		'revealDuration' => [
			'kind' => 'number',
		],
		'direction' => [
			'kind' => 'select',
		],
		'overlayEnterDuration' => [
			'kind' => 'number',
		],
		'overlayExitDuration' => [
			'kind' => 'number',
		],
		'children' => [
			'kind' => 'textarea',
		],
		'as' => [
			'kind' => 'select',
		],
		'insetX' => [
			'kind' => 'text',
		],
		'insetY' => [
			'kind' => 'text',
		],
		'triggerStart' => [
			'kind' => 'text',
		],
		'once' => [
			'kind' => 'bool',
		],
		'delay' => [
			'kind' => 'number',
		],
		'toggleActions' => [
			'kind' => 'text',
		],
	],
];
