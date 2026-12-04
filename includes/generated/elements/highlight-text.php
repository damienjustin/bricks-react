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
	],
	'controls' => [
		'text' => [
			'tab' => 'content',
			'group' => 'rbbContent',
			'label' => 'Text',
			'description' => 'Put the words to highlight between == ==.',
			'type' => 'textarea',
			'default' => 'Websites that look like ==you==, built to ==bring the right clients==.',
		],
		'variant' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Style',
			'type' => 'select',
			'options' => [
				'marker' => 'Marker',
				'underline' => 'Underline',
				'block' => 'Full block',
			],
			'inline' => true,
			'default' => 'marker',
		],
		'color' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Highlight color',
			'type' => 'color',
			'inline' => true,
			'default' => [
				'hex' => '#ffe066',
			],
		],
		'highlightedText' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Highlighted words color',
			'type' => 'color',
			'inline' => true,
		],
		'thickness' => [
			'tab' => 'content',
			'group' => 'rbbAppearance',
			'label' => 'Thickness (%)',
			'description' => 'Height of the stroke, in % of the line (marker and underline).',
			'type' => 'number',
			'step' => 1,
			'min' => 5,
			'max' => 100,
			'inline' => true,
			'default' => 42,
		],
		'duration' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Duration (s)',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0.1,
			'max' => 3,
			'inline' => true,
			'default' => 0.8,
		],
		'stagger' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Stagger (s)',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 2,
			'inline' => true,
			'default' => 0.3,
		],
		'delay' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Delay (s)',
			'type' => 'number',
			'step' => 0.05,
			'min' => 0,
			'max' => 3,
			'inline' => true,
			'default' => 0.1,
		],
		'once' => [
			'tab' => 'content',
			'group' => 'rbbAnimation',
			'label' => 'Only once',
			'type' => 'checkbox',
			'inline' => true,
			'default' => true,
		],
	],
	'props' => [
		'text' => [
			'kind' => 'textarea',
		],
		'variant' => [
			'kind' => 'select',
		],
		'color' => [
			'kind' => 'color',
		],
		'highlightedText' => [
			'kind' => 'color',
		],
		'thickness' => [
			'kind' => 'number',
		],
		'duration' => [
			'kind' => 'number',
		],
		'stagger' => [
			'kind' => 'number',
		],
		'delay' => [
			'kind' => 'number',
		],
		'once' => [
			'kind' => 'bool',
		],
	],
	'parts' => [
		[
			'key' => 'text',
			'label' => 'Text',
			'type' => 'text',
			'selector' => '.hl',
		],
		[
			'key' => 'mark',
			'label' => 'Highlight',
			'type' => 'surface',
			'selector' => '.hl-mark',
		],
	],
];
